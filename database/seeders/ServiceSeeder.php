<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ServiceSeeder extends Seeder
{
    public function run(): void
    {
        $services = [
            // ══ Bắp & Snack (popcorn) ══════════════════════════════════
            [
                'name' => 'Bắp rang mặn',
                'category' => 'popcorn',
                'current_price' => 45000,
                'unit' => 'khay',
                'description' => 'Bắp rang vàng giòn, vị mặn chuẩn',
                'image_url' => null,
                'status' => 'available',
            ],
            [
                'name' => 'Bắp rang bơ',
                'category' => 'popcorn',
                'current_price' => 50000,
                'unit' => 'khay',
                'description' => 'Bắp phủ lớp bơ thơm ngon',
                'image_url' => null,
                'status' => 'available',
            ],
            [
                'name' => 'Bắp rang caramel',
                'category' => 'popcorn',
                'current_price' => 55000,
                'unit' => 'khay',
                'description' => 'Bắp trang caramel ngọt vừa',
                'image_url' => null,
                'status' => 'available',
            ],
            [
                'name' => 'Khoai tây chiên',
                'category' => 'popcorn',
                'current_price' => 40000,
                'unit' => 'túi',
                'description' => 'Khoai tây chiên vàng giòn',
                'image_url' => null,
                'status' => 'available',
            ],
            [
                'name' => 'Lạc rang',
                'category' => 'popcorn',
                'current_price' => 35000,
                'unit' => 'túi',
                'description' => 'Lạc rang muối tự nhiên',
                'image_url' => null,
                'status' => 'available',
            ],

            // ══ Thức Uống (beverage) ═══════════════════════════════════
            [
                'name' => 'Nước ngọt có gas',
                'category' => 'beverage',
                'current_price' => 30000,
                'unit' => 'li',
                'description' => 'Coca, Pepsi, Sprite... lạnh mát',
                'image_url' => null,
                'status' => 'available',
            ],
            [
                'name' => 'Nước ngọt không gas',
                'category' => 'beverage',
                'current_price' => 25000,
                'unit' => 'li',
                'description' => 'Nước cam, táo, quất... tươi mát',
                'image_url' => null,
                'status' => 'available',
            ],
            [
                'name' => 'Nước lọc',
                'category' => 'beverage',
                'current_price' => 15000,
                'unit' => 'li',
                'description' => 'Nước lọc sạch, uống mát',
                'image_url' => null,
                'status' => 'available',
            ],
            [
                'name' => 'Trà iced latte',
                'category' => 'beverage',
                'current_price' => 35000,
                'unit' => 'cốc',
                'description' => 'Trà đen, sữa, đá mát lạnh',
                'image_url' => null,
                'status' => 'available',
            ],
            [
                'name' => 'Cà phê iced',
                'category' => 'beverage',
                'current_price' => 40000,
                'unit' => 'cốc',
                'description' => 'Cà phê đen hoặc sữa, mát lạnh',
                'image_url' => null,
                'status' => 'available',
            ],

            // ══ Kính 3D ═════════════════════════════════════════════════
            [
                'name' => 'Kính 3D',
                'category' => '3d',
                'current_price' => 20000,
                'unit' => 'cái',
                'description' => 'Kính xem phim 3D, có tính năng chống chói',
                'image_url' => null,
                'status' => 'available',
            ],

            // ══ Combo ════════════════════════════════════════════════════
            [
                'name' => 'Combo Standard',
                'category' => 'combo',
                'current_price' => 85000,
                'unit' => 'combo',
                'description' => 'Bắp + Nước + Snack (2 người)',
                'image_url' => null,
                'status' => 'available',
            ],
            [
                'name' => 'Combo Premium',
                'category' => 'combo',
                'current_price' => 120000,
                'unit' => 'combo',
                'description' => 'Bắp + Nước Premium + Snack + Kẹo (2 người)',
                'image_url' => null,
                'status' => 'available',
            ],
            [
                'name' => 'Combo Family',
                'category' => 'combo',
                'current_price' => 200000,
                'unit' => 'combo',
                'description' => 'Bắp 2 khay + Nước 3 li + Snack + Kẹo (4 người)',
                'image_url' => null,
                'status' => 'available',
            ],

            // ══ Khác (other) ════════════════════════════════════════════
            [
                'name' => 'Kẹo nhai',
                'category' => 'other',
                'current_price' => 25000,
                'unit' => 'túi',
                'description' => 'Kẹo nhai mềm, nhiều vị',
                'image_url' => null,
                'status' => 'available',
            ],
            [
                'name' => 'Socola',
                'category' => 'other',
                'current_price' => 30000,
                'unit' => 'thanh',
                'description' => 'Socola đen, sữa hoặc hỗn hợp',
                'image_url' => null,
                'status' => 'available',
            ],
            [
                'name' => 'Kem',
                'category' => 'other',
                'current_price' => 35000,
                'unit' => 'cái',
                'description' => 'Kem vanilla, chocolate, strawberry',
                'image_url' => null,
                'status' => 'available',
            ],
        ];

        $now = now();
        foreach ($services as &$service) {
            $service['created_at'] = $now;
            $service['updated_at'] = $now;
        }
        unset($service);

        DB::table('services')->insert($services);
        $this->command->info('✅ Services seeding done! (' . count($services) . ' items)');
    }
}
