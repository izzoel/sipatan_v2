<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\LogisticsItem;

class LogisticsItemSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $items = [
            [
                'code' => 'LOG-001',
                'name' => 'Air Mineral (Kemasan 600ml)',
                'unit' => 'dus',
                'initial_stock' => 100,
                'current_stock' => 100,
                'min_stock' => 20,
                'expired_date' => now()->addMonths(6),
                'description' => 'Air mineral kemasan untuk distribusi darurat',
            ],
            [
                'code' => 'LOG-002',
                'name' => 'Mi Instan',
                'unit' => 'dus',
                'initial_stock' => 50,
                'current_stock' => 50,
                'min_stock' => 10,
                'expired_date' => now()->addMonths(3),
                'description' => 'Mi instan untuk kebutuhan darurat',
            ],
            [
                'code' => 'LOG-003',
                'name' => 'Selimut',
                'unit' => 'pcs',
                'initial_stock' => 200,
                'current_stock' => 200,
                'min_stock' => 30,
                'expired_date' => null,
                'description' => 'Selimut untuk pengungsi',
            ],
            [
                'code' => 'LOG-004',
                'name' => 'Tenda Pengungsian',
                'unit' => 'pcs',
                'initial_stock' => 30,
                'current_stock' => 30,
                'min_stock' => 5,
                'expired_date' => null,
                'description' => 'Tenda untuk posko dan pengungsian',
            ],
            [
                'code' => 'LOG-005',
                'name' => 'Obat-obatan P3K',
                'unit' => 'box',
                'initial_stock' => 50,
                'current_stock' => 50,
                'min_stock' => 10,
                'expired_date' => now()->addMonths(12),
                'description' => 'Kotak P3K lengkap',
            ],
            [
                'code' => 'LOG-006',
                'name' => 'Masker Medis',
                'unit' => 'box',
                'initial_stock' => 100,
                'current_stock' => 100,
                'min_stock' => 20,
                'expired_date' => now()->addMonths(18),
                'description' => 'Masker medis 3 ply (isi 50 pcs per box)',
            ],
            [
                'code' => 'LOG-007',
                'name' => 'Beras',
                'unit' => 'karung',
                'initial_stock' => 150,
                'current_stock' => 150,
                'min_stock' => 30,
                'expired_date' => now()->addMonths(6),
                'description' => 'Beras premium 25kg per karung',
            ],
            [
                'code' => 'LOG-008',
                'name' => 'Pakaian Layak Pakai',
                'unit' => 'pcs',
                'initial_stock' => 300,
                'current_stock' => 300,
                'min_stock' => 50,
                'expired_date' => null,
                'description' => 'Pakaian layak pakai untuk pengungsi',
            ],
        ];

        foreach ($items as $item) {
            LogisticsItem::create($item);
        }

        $this->command->info('Logistics items seeded successfully!');
    }
}
