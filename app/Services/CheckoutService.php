<?php

namespace App\Services;

use App\Models\Invoice;
use App\Models\Service;
use App\Models\Showtime;
use App\Models\TicketSeat;
use App\Models\User;
use App\Models\Voucher;
use App\Repositories\InvoiceRepository;
use App\Repositories\SeatRepository;
use App\Repositories\ShowtimeRepository;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Collection;
use Illuminate\Database\QueryException;

class CheckoutService
{
    public function __construct(
        private readonly SeatRepository        $seatRepo,
        private readonly InvoiceRepository     $invoiceRepo,
        private readonly ShowtimeRepository    $showtimeRepo,
        private readonly PriceCalculationService $priceService,
        private readonly ServiceManager        $serviceManager,
    ) {}

    /**
     * Xử lý luồng checkout: Đóng vai trò là Orchestrator điều phối các dịch vụ con.
     * 
     * Cách B (Option B) - Lazy Generation:
     *   1. Validate & fetch seat objects
     *   2. Calculate base price (showtime.base_price × seat_tier.multiplier × (1 + surcharge.rate))
     *   3. Create ticket_seats rows (status=holding) — TRY INSERT with unique constraint as lock
     *   4. If duplicate → throw exception "Ghế vừa được đặt"
     *   5. Create invoice & invoice_details (with ticket_seat_id)
     *   6. Create transaction
     *   7. Update available_seats counter
     */
    public function process(array $data, int $userId): Invoice
    {
        // ✅ Tối ưu: Kiểm tra User trước khi mở Transaction để áp dụng Fail-fast
        $user = User::with('role')->find($userId);
        if (!$user) {
            throw new \Exception('User không tồn tại hoặc session đã hết hạn.');
        }

        return DB::transaction(function () use ($data, $user) {
            // 1. Validate seat IDs exist & belong to this showtime's room
            $seatIds = $data['seat_ids'];
            $showtimeId = $data['showtime_id'];
            $showtime = Showtime::with(['room.branch'])->find($showtimeId);
            if (!$showtime) {
                throw new \Exception('Suất chiếu không tồn tại.');
            }

            $seats = $this->seatRepo->validateSeats($seatIds, $showtimeId);
            if ($seats->count() !== count($seatIds)) {
                throw new \Exception('Một số ghế không tồn tại.');
            }

            // 2. Calculate pricing: base_price × seat_tier.multiplier × (1 + surcharge.rate)
            // First, create ticket_seats rows (this locks with unique constraint)
            $ticketSeats = $this->createTicketSeats($seats, $showtime, $user);

            // 3. Calculate pricing based on created ticket_seats
            $serviceItems = $data['service_items'] ?? [];
            [$services, $voucher, $pricing] = $this->calculatePricing($ticketSeats, $serviceItems, $data['voucher_code'] ?? null);

            // 4. Create invoice
            $branchId = $showtime->room->branch_id;
            $invoice = $this->createInvoice($user, $voucher, $pricing, $branchId);

            // 5. Save invoice details
            $this->saveInvoiceDetails($invoice->id, $ticketSeats, $serviceItems, $services);

            // 6. Finalize: create transaction, update available_seats
            $txStatus = $this->finalizeTransaction($invoice->id, $user, $ticketSeats, $data);

            // 7. Log revenue if transaction successful
            if ($txStatus === 'success') {
                DB::table('daily_revenue')->upsert(
                    [
                        'branch_id'     => $branchId,
                        'date'          => today()->toDateString(),
                        'total_revenue' => $pricing['grand_total'],
                        'invoice_count' => 1,
                        'ticket_count'  => count($data['seat_ids']),
                    ],
                    ['branch_id', 'date'],
                    [
                        'total_revenue' => DB::raw('total_revenue + ' . $pricing['grand_total']),
                        'invoice_count' => DB::raw('invoice_count + 1'),
                        'ticket_count'  => DB::raw('ticket_count + ' . count($data['seat_ids'])),
                    ]
                );
                DB::table('cinema_branches')
                    ->where('id', $branchId)
                    ->increment('total_revenue', $pricing['grand_total']);
            }

            return $invoice;
        });
    }

    /**
     * Create ticket_seat rows for selected seats
     * This is where the race condition lock happens via UNIQUE(showtime_id, seat_id)
     */
    private function createTicketSeats(Collection $seats, Showtime $showtime, User $user): Collection
    {
        // Determine holding_until time (e.g., 1 hour for customers, no hold for staff)
        $isCustomer = !($user->isStaff() || $user->isAdmin());
        $holdingUntil = $isCustomer ? now()->addMinutes(60) : null;

        $ticketSeats = [];
        $failedSeats = [];

        foreach ($seats as $seat) {
            try {
                // Try to INSERT with unique constraint lock
                $ticketSeat = TicketSeat::create([
                    'showtime_id'      => $showtime->id,
                    'seat_id'          => $seat->id,
                    'room_id'          => $showtime->room_id,
                    'status'           => 'holding',
                    'price_at_booking' => $this->calculateSeatPrice($seat, $showtime),
                    'holding_until'    => $holdingUntil,
                ]);
                $ticketSeats[] = $ticketSeat;
            } catch (QueryException $e) {
                // If UNIQUE constraint fails → seat already taken
                if ($e->getCode() === '23000') {  // MySQL unique constraint error
                    $failedSeats[] = $seat->getFullLabelAttribute();
                } else {
                    throw $e;
                }
            }
        }

        if (!empty($failedSeats)) {
            throw new \Exception('Ghế ' . implode(', ', $failedSeats) . ' vừa được người khác đặt. Vui lòng chọn lại.');
        }

        return collect($ticketSeats);
    }

    /**
     * Calculate seat price = base_price × seat_tier.multiplier × (1 + surcharge.rate)
     * For now, simplified version without surcharge
     */
    private function calculateSeatPrice($seat, Showtime $showtime): int
    {
        // Assuming seat has seatTier relation loaded
        $multiplier = $seat->seatTier?->price_multiplier ?? 1.0;
        $basePrice = $showtime->base_price;
        
        // TODO: Add surcharge calculation if needed
        return (int) ($basePrice * $multiplier);
    }

    private function calculatePricing(Collection $ticketSeats, array $serviceItems, ?string $voucherCode): array
    {
        $services = Service::whereIn('id', collect($serviceItems)->pluck('service_id')->filter())
            ->get()->keyBy('id');

        // Validate service items using ServiceManager
        if (!empty($serviceItems)) {
            try {
                $serviceItems = $this->serviceManager->validateServiceItems($serviceItems, $services);
            } catch (\Exception $e) {
                throw new \Exception('Lỗi dịch vụ: ' . $e->getMessage());
            }
        }

        $voucher = null;
        if (!empty($voucherCode)) {
            $voucher = Voucher::where('code', $voucherCode)->first();
            if ($voucher?->isValid()) {
                $voucher->increment('used_count');
            }
        }

        $pricing = $this->priceService->breakdown($ticketSeats, $serviceItems, $services, $voucher);

        return [$services, $voucher, $pricing];
    }

    private function createInvoice(User $user, ?Voucher $voucher, array $pricing, int $branchId): Invoice
    {
        $invoiceData = [
            'user_id'          => $user->id,
            'voucher_id'       => $voucher?->id,
            'sub_total'        => $pricing['sub_total'],
            'voucher_discount' => $pricing['voucher_discount'],
            'grand_total'      => $pricing['grand_total'],
            'staff_id'         => ($user->isStaff() || $user->isAdmin()) ? $user->id : null,
            'branch_id'        => $branchId,
        ];

        return $this->invoiceRepo->create($invoiceData);
    }

    private function saveInvoiceDetails(int $invoiceId, Collection $ticketSeats, array $serviceItems, Collection $services): void
    {
        // Chi tiết vé ghế (ticket_seat_id thay vì showtime_seat_id)
        // unit_price là giá snapshot từ ticket_seat.price_at_booking
        $seatDetails = $ticketSeats->map(fn($ticketSeat) => [
            'invoice_id'     => $invoiceId,
            'ticket_seat_id' => $ticketSeat->id,
            'service_id'     => null,
            'quantity'       => 1,
            'unit_price'     => $ticketSeat->price_at_booking,
        ])->toArray();

        $this->invoiceRepo->insertDetails($seatDetails);

        // Chi tiết dịch vụ đi kèm (bắp/nước)
        if (!empty($serviceItems)) {
            $serviceDetails = array_map(fn($item) => [
                'invoice_id'     => $invoiceId,
                'ticket_seat_id' => null,
                'service_id'     => $item['service_id'],
                'quantity'       => (int) $item['quantity'],
                'unit_price'     => $services[$item['service_id']]?->current_price ?? 0,
            ], $serviceItems);

            $this->invoiceRepo->insertDetails($serviceDetails);
        }
    }

    private function finalizeTransaction(int $invoiceId, User $user, Collection $ticketSeats, array $data): string
    {
        // 1. Create transaction
        $isCustomer = !($user->isStaff() || $user->isAdmin());
        $txStatus = ($isCustomer && $data['payment_method'] === 'cash') ? 'pending' : 'success';
        $this->invoiceRepo->createTransaction($invoiceId, $data['payment_method'], $txStatus);

        // 2. Update ticket_seats status (holding → sold or keep holding based on payment)
        // Mark as sold if: transfer payment OR user is admin/staff
        $shouldMarkSold = $data['payment_method'] === 'transfer' 
                       || $user->isAdmin() 
                       || $user->isStaff();
        if ($shouldMarkSold) {
            TicketSeat::whereIn('id', $ticketSeats->pluck('id'))
                ->update(['status' => 'sold', 'holding_until' => null]);
        }
        
        // 3. Decrement available_seats counter
        $this->showtimeRepo->decrementAvailableSeats($data['showtime_id'], $ticketSeats->count());
        
        return $txStatus;
    }
}