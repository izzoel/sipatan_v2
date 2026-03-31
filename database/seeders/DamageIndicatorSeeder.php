<?php

namespace Database\Seeders;

use App\Models\DamageIndicator;
use App\Models\PostDisasterSector;
use App\Models\PostDisasterSubsector;
use Illuminate\Database\Seeder;

/**
 * Seeder untuk membuat data indikator kerusakan contoh
 *
 * Berdasarkan standar BNPB No. 5 Tahun 2017
 * Data ini adalah contoh untuk sektor Permukiman dan Pendidikan
 */
class DamageIndicatorSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Ambil sector Permukiman dan Sosial (sesuaikan dengan ID di database Anda)
        $sectorPermukiman = PostDisasterSector::where('name', 'like', '%Permukiman%')->first();
        $sectorSosial = PostDisasterSector::where('name', 'like', '%Sosial%')->first();

        if (!$sectorPermukiman && !$sectorSosial) {
            $this->command->warn('Sektor Permukiman atau Sosial tidak ditemukan. Pastikan seeder PostDisasterSector sudah dijalankan.');
            return;
        }

        // ===== INDIKATOR UNTUK SEKTOR PERMUKIMAN =====
        if ($sectorPermukiman) {
            $indicatorsPermukiman = [
                [
                    'sector_id' => $sectorPermukiman->id,
                    'component' => 'Pondasi',
                    'description' => 'Kerusakan pada struktur pondasi rumah akibat pergeseran tanah, retakan, atau patah',
                    'measurement_type' => 'kerusakan',
                    'has_sub_indicators' => true,
                    'weight' => 30,
                ],
                [
                    'sector_id' => $sectorPermukiman->id,
                    'component' => 'Dinding',
                    'description' => 'Kerusakan pada dinding rumah berupa retakan, roboh sebagian, atau roboh total',
                    'measurement_type' => 'kerusakan',
                    'has_sub_indicators' => true,
                    'weight' => 25,
                ],
                [
                    'sector_id' => $sectorPermukiman->id,
                    'component' => 'Atap',
                    'description' => 'Kerusakan pada atap rumah berupa bocor, genteng pecah, atau roboh',
                    'measurement_type' => 'kerusakan',
                    'has_sub_indicators' => true,
                    'weight' => 20,
                ],
                [
                    'sector_id' => $sectorPermukiman->id,
                    'component' => 'Lantai',
                    'description' => 'Kerusakan pada lantai rumah berupa retak, ambles, atau patah',
                    'measurement_type' => 'kerusakan',
                    'has_sub_indicators' => false,
                    'weight' => 10,
                ],
                [
                    'sector_id' => $sectorPermukiman->id,
                    'component' => 'Kusen dan Pintu',
                    'description' => 'Kerusakan pada kusen jendela dan pintu berupa lepas, patah, atau tidak berfungsi',
                    'measurement_type' => 'kerusakan',
                    'has_sub_indicators' => false,
                    'weight' => 5,
                ],
                [
                    'sector_id' => $sectorPermukiman->id,
                    'component' => 'Instalasi Listrik',
                    'description' => 'Kerusakan pada instalasi listrik rumah berupa putus, korsleting, atau tidak berfungsi',
                    'measurement_type' => 'kerusakan',
                    'has_sub_indicators' => false,
                    'weight' => 5,
                ],
                [
                    'sector_id' => $sectorPermukiman->id,
                    'component' => 'Instalasi Air',
                    'description' => 'Kerusakan pada sistem air bersih rumah berupa pipa bocor, sumur rusak, atau tidak berfungsi',
                    'measurement_type' => 'kerusakan',
                    'has_sub_indicators' => false,
                    'weight' => 5,
                ],
            ];

            foreach ($indicatorsPermukiman as $indicator) {
                DamageIndicator::create($indicator);
            }

            $this->command->info('✓ Berhasil membuat ' . count($indicatorsPermukiman) . ' indikator untuk sektor Permukiman');
        }

        // ===== INDIKATOR UNTUK SEKTOR PENDIDIKAN =====
        if ($sectorSosial) {
            $indicatorsSosial = [
                [
                    'sector_id' => $sectorSosial->id,
                    'component' => 'Bangunan Ruang Kelas',
                    'description' => 'Kerusakan struktur bangunan ruang kelas berupa retakan dinding, atap bocor, atau roboh',
                    'measurement_type' => 'kerusakan',
                    'has_sub_indicators' => true,
                    'weight' => 35,
                ],
                [
                    'sector_id' => $sectorSosial->id,
                    'component' => 'Furniture Kelas',
                    'description' => 'Kerusakan pada meja, kursi, papan tulis, dan furniture kelas lainnya',
                    'measurement_type' => 'kerusakan',
                    'has_sub_indicators' => false,
                    'weight' => 15,
                ],
                [
                    'sector_id' => $sectorSosial->id,
                    'component' => 'Perpustakaan',
                    'description' => 'Kerusakan pada ruang perpustakaan dan koleksi buku',
                    'measurement_type' => 'kerugian',
                    'has_sub_indicators' => false,
                    'weight' => 15,
                ],
                [
                    'sector_id' => $sectorSosial->id,
                    'component' => 'Laboratorium',
                    'description' => 'Kerusakan pada ruang laboratorium dan peralatan praktikum',
                    'measurement_type' => 'kerugian',
                    'has_sub_indicators' => true,
                    'weight' => 20,
                ],
                [
                    'sector_id' => $sectorSosial->id,
                    'component' => 'Toilet',
                    'description' => 'Kerusakan pada fasilitas toilet sekolah',
                    'measurement_type' => 'kerusakan',
                    'has_sub_indicators' => false,
                    'weight' => 5,
                ],
                [
                    'sector_id' => $sectorSosial->id,
                    'component' => 'Halaman dan Pagar',
                    'description' => 'Kerusakan pada halaman sekolah dan pagar pembatas',
                    'measurement_type' => 'kerusakan',
                    'has_sub_indicators' => false,
                    'weight' => 5,
                ],
                [
                    'sector_id' => $sectorSosial->id,
                    'component' => 'Instalasi Listrik dan Air',
                    'description' => 'Kerusakan pada sistem listrik dan air bersih sekolah',
                    'measurement_type' => 'kerusakan',
                    'has_sub_indicators' => false,
                    'weight' => 5,
                ],
            ];

            foreach ($indicatorsSosial as $indicator) {
                DamageIndicator::create($indicator);
            }

            $this->command->info('✓ Berhasil membuat ' . count($indicatorsSosial) . ' indikator untuk sektor Pendidikan');
        }

        // ===== INDIKATOR UMUM (Jika ada sektor lain) =====
        // Tambahkan indikator untuk sektor lain sesuai kebutuhan

        $this->command->info('========================================');
        $this->command->info('Seeder DamageIndicator selesai dijalankan!');
        $this->command->info('========================================');
        $this->command->warn('CATATAN: Sesuaikan ID sector_id dengan data di database Anda jika diperlukan.');
    }
}
