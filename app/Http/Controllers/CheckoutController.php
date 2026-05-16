<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreInvoiceRequest;
use App\Mail\InvoiceConfirmedMail;
use App\Models\Invoice;
use App\Services\CheckoutService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class CheckoutController extends Controller
{
    public function __construct(
        private readonly CheckoutService $checkoutService,
    ) {}

    /**
     * Luồng xử lý thanh toán chính
     */
    public function process(StoreInvoiceRequest $request, string $slug): RedirectResponse
    {
        try {
            $invoice = $this->checkoutService->process($request->validated(), Auth::id());
            
            $this->loadInvoiceRelations($invoice);
            $qrUrl = $this->generateVietQrUrl($invoice, $request->payment_method);
            
            $this->sendConfirmationEmail($invoice, $request->payment_method, $qrUrl);

            return redirect()
                ->route('checkout.success', $invoice->id)
                ->with('payment_method', $request->payment_method);

        } catch (\Exception $e) {
            Log::error('Checkout failed', [
                'user_id' => Auth::id(),
                'message' => $e->getMessage(),
            ]);

            return back()->withInput()->with('checkout_error', $e->getMessage());
        }
    }

    /**
     * Luồng hiển thị trang thành công
     */
    public function success(Invoice $invoice): View
    {
        if ($invoice->user_id !== Auth::id()) {
            abort(403, 'Bạn không có quyền xem hóa đơn này.');
        }

        $this->loadInvoiceRelations($invoice);
        
        $paymentMethod = session('payment_method', $invoice->transaction?->payment_method);
        $qrUrl = $this->generateVietQrUrl($invoice, $paymentMethod);
        
        $ticketDetail = $invoice->invoiceDetails->first(fn($d) => $d->isTicket());
        $showtime     = $ticketDetail?->ticketSeat?->showtime;

        return view('movies.success', compact('invoice', 'paymentMethod', 'qrUrl', 'showtime'));
    }

    // ─── CÁC HÀM HỖ TRỢ (PRIVATE METHODS) ───

    private function loadInvoiceRelations(Invoice $invoice): void
    {
        $invoice->loadMissing([
            'customer',
            'invoiceDetails.ticketSeat.seat.seatTier',
            'invoiceDetails.ticketSeat.showtime.movie',
            'invoiceDetails.ticketSeat.showtime.room.branch',
            'invoiceDetails.service',
            'transaction',
            'voucher',
        ]);
    }

    private function generateVietQrUrl(Invoice $invoice, ?string $paymentMethod): ?string
    {
        if ($paymentMethod !== 'transfer') {
            return null;
        }

        return sprintf(
            'https://img.vietqr.io/image/vietcombank-1044579329-compact2.png?amount=%d&addInfo=%s&accountName=%s',
            $invoice->grand_total,
            rawurlencode('THANH TOAN HOA DON ' . str_pad($invoice->id, 6, '0', STR_PAD_LEFT)),
            rawurlencode('PHAM QUANG HUNG')
        );
    }

    private function sendConfirmationEmail(Invoice $invoice, string $paymentMethod, ?string $qrUrl): void
    {
        Mail::to($invoice->customer->email)->send(
            new InvoiceConfirmedMail(
                invoice:       $invoice,
                paymentMethod: $paymentMethod,
                qrUrl:         $qrUrl,
            )
        );
    }
}