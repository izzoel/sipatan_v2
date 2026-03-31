<?php

namespace Database\Seeders;

use App\Models\DamageIndicator;
use App\Models\DamageSubIndicator;
use Illuminate\Database\Seeder;

class DamageSubIndicatorSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Cari indicator "Pondasi" untuk sub-indicator kerusakan
        $pondasiIndicator = DamageIndicator::where('component', 'Pondasi')
            ->where('measurement_type', 'kerusakan')
            ->first();

        // Cari indicator "Laboratorium" untuk sub-indicator kerugian
        $laboratoriumIndicator = DamageIndicator::where('component', 'Laboratorium')
            ->where('measurement_type', 'kerugian')
            ->first();

        // Sub-indikator untuk kerusakan (Pondasi)
        if ($pondasiIndicator) {
            $kerusakanSubIndicators = [
                [
                    'indicator_id' => $pondasiIndicator->id,
                    'name' => 'Retak Ringan',
                    'description' => 'Kerusakan berupa retakan kecil yang tidak mempengaruhi struktur',
                    'default_weight' => 3.0,
                    'default_duration_unit' => null,
                ],
                [
                    'indicator_id' => $pondasiIndicator->id,
                    'name' => 'Retak Berat',
                    'description' => 'Kerusakan berupa retakan besar yang mempengaruhi struktur',
                    'default_weight' => 7.0,
                    'default_duration_unit' => null,
                ],
                [
                    'indicator_id' => $pondasiIndicator->id,
                    'name' => 'Roboh',
                    'description' => 'Kerusakan berupa robohnya sebagian atau seluruh struktur',
                    'default_weight' => 10.0,
                    'default_duration_unit' => null,
                ],
            ];

            foreach ($kerusakanSubIndicators as $subIndicator) {
                DamageSubIndicator::firstOrCreate(
                    [
                        'indicator_id' => $subIndicator['indicator_id'],
                        'name' => $subIndicator['name'],
                    ],
                    $subIndicator
                );
            }

            $this->command->info('Sub-indikator kerusakan (Pondasi) berhasil di-seed.');
        } else {
            $this->command->warn('Indicator "Pondasi" tidak ditemukan. Skip sub-indicator kerusakan.');
        }

        // Sub-indikator untuk kerugian (Laboratorium)
        if ($laboratoriumIndicator) {
            $kerugianSubIndicators = [
                [
                    'indicator_id' => $laboratoriumIndicator->id,
                    'name' => 'Sewa Alat',
                    'description' => 'Biaya sewa alat berat dan peralatan pemulihan',
                    'default_weight' => null,
                    'default_duration_unit' => 'hari',
                ],
                [
                    'indicator_id' => $laboratoriumIndicator->id,
                    'name' => 'Tenaga Kerja',
                    'description' => 'Biaya tenaga kerja untuk pemulihan dan pembersihan',
                    'default_weight' => null,
                    'default_duration_unit' => 'hari',
                ],
            ];

            foreach ($kerugianSubIndicators as $subIndicator) {
                DamageSubIndicator::firstOrCreate(
                    [
                        'indicator_id' => $subIndicator['indicator_id'],
                        'name' => $subIndicator['name'],
                    ],
                    $subIndicator
                );
            }

            $this->command->info('Sub-indikator kerugian (Laboratorium) berhasil di-seed.');
        } else {
            $this->command->warn('Indicator "Laboratorium" tidak ditemukan. Skip sub-indicator kerugian.');
        }

        $this->command->info('Seeding sub-indikator selesai!');
    }
}
