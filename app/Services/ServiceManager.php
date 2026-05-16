<?php

namespace App\Services;

use App\Models\Service;
use Illuminate\Support\Collection;

/**
 * ServiceManager — Quản lý dịch vụ (bắp, nước, combo, v.v.)
 * 
 * Trách nhiệm:
 *   - Lấy danh sách dịch vụ khả dụng từ DB
 *   - Validate số lượng dịch vụ
 *   - Xử lý discount cho dịch vụ (nếu có)
 *   - Format dữ liệu dịch vụ cho frontend
 */
class ServiceManager
{
    const MAX_QUANTITY_PER_SERVICE = 10;
    const CATEGORY_ICONS = [
        'popcorn' => '🍿',
        'beverage' => '🥤',
        '3d' => '🥽',
        'combo' => '🎁',
        'snack' => '🍫',
        'other' => '🛒',
    ];

    /**
     * Lấy danh sách dịch vụ khả dụng, sắp xếp theo loại
     */
    public function getAvailableServices(): Collection
    {
        return Service::where('status', 'available')
            ->orderByRaw("COALESCE(category, 'other') ASC")
            ->orderBy('name')
            ->get();
    }

    /**
     * Lấy dịch vụ với giá hiện tại
     */
    public function getServiceWithPrice(int $serviceId): ?Service
    {
        return Service::where('id', $serviceId)
            ->where('status', 'available')
            ->first();
    }

    /**
     * Validate dữ liệu dịch vụ từ request
     * 
     * Format input:
     *   [
     *     ['service_id' => 1, 'quantity' => 2],
     *     ['service_id' => 3, 'quantity' => 1],
     *   ]
     */
    public function validateServiceItems(array $serviceItems, Collection $services): array
    {
        $validated = [];
        $seenServices = [];

        foreach ($serviceItems as $item) {
            $serviceId = (int)($item['service_id'] ?? 0);
            $quantity = (int)($item['quantity'] ?? 0);

            // Kiểm tra service ID có hợp lệ
            if (!$service = $services->firstWhere('id', $serviceId)) {
                throw new \Exception("Dịch vụ ID {$serviceId} không tồn tại hoặc không khả dụng.");
            }

            // Kiểm tra không lặp service
            if (isset($seenServices[$serviceId])) {
                throw new \Exception("Dịch vụ {$service->name} được chọn nhiều lần.");
            }

            // Kiểm tra số lượng
            if ($quantity <= 0) {
                throw new \Exception("Số lượng dịch vụ {$service->name} phải lớn hơn 0.");
            }

            if ($quantity > self::MAX_QUANTITY_PER_SERVICE) {
                throw new \Exception(
                    "Mỗi dịch vụ chỉ được chọn tối đa " . self::MAX_QUANTITY_PER_SERVICE . " cái."
                );
            }

            $validated[] = [
                'service_id' => $serviceId,
                'quantity' => $quantity,
                'price_at_booking' => (int)$service->current_price,
            ];

            $seenServices[$serviceId] = true;
        }

        return $validated;
    }

    /**
     * Format dữ liệu dịch vụ cho frontend (Alpine JS)
     */
    public function formatForFrontend(Collection $services): array
    {
        return $services->map(function (Service $service) {
            return [
                'id' => $service->id,
                'name' => $service->name,
                'category' => $service->category ?? 'other',
                'current_price' => $service->current_price,
                'unit' => $service->unit ?? 'cái',
                'description' => $service->description,
                'icon' => $this->getIconForService($service->name, $service->category ?? 'other'),
            ];
        })->toArray();
    }

    /**
     * Lấy icon emoji dựa trên tên hoặc category dịch vụ
     */
    public function getIconForService(string $name, ?string $category = 'other'): string
    {
        // Mặc định category là 'other' nếu null
        $category = $category ?? 'other';
        
        // Ưu tiên category nếu có
        if (isset(self::CATEGORY_ICONS[$category])) {
            return self::CATEGORY_ICONS[$category];
        }

        // Fallback: tìm kiếm từ khóa trong tên
        $nameLower = strtolower($name);
        if (str_contains($nameLower, 'bắp') || str_contains($nameLower, 'popcorn')) {
            return '🍿';
        }
        if (str_contains($nameLower, 'nước') || str_contains($nameLower, 'nước uống') || str_contains($nameLower, 'beverage')) {
            return '🥤';
        }
        if (str_contains($nameLower, 'kính') || str_contains($nameLower, '3d')) {
            return '🥽';
        }
        if (str_contains($nameLower, 'combo')) {
            return '🎁';
        }
        if (str_contains($nameLower, 'snack')) {
            return '🍫';
        }

        return '🛒';
    }

    /**
     * Tính tổng tiền dịch vụ
     */
    public function calculateTotal(array $validatedItems): int
    {
        return array_reduce($validatedItems, function ($sum, $item) {
            return $sum + ($item['price_at_booking'] * $item['quantity']);
        }, 0);
    }

    /**
     * Lấy thông tin chi tiết cho invoice detail
     */
    public function getDetailsForInvoice(array $validatedItems): array
    {
        return array_map(function ($item) {
            return [
                'service_id' => $item['service_id'],
                'quantity' => $item['quantity'],
                'price_at_booking' => $item['price_at_booking'],
                'subtotal' => $item['price_at_booking'] * $item['quantity'],
            ];
        }, $validatedItems);
    }
}
