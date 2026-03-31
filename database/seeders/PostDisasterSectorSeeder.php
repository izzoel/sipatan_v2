<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\PostDisasterSector;
use App\Models\PostDisasterSubsector;
use App\Models\PostDisasterFacility;
use App\Models\PostDisasterInfrastructure;

class PostDisasterSectorSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Seed 5 default sectors as specified
        $sectors = [
            [
                'name' => 'Permukiman',
                'description' => 'Sektor permukiman dan perumahan',
                'subsectors' => [
                    [
                        'name' => 'Rumah Tinggal',
                        'description' => 'Rumah tempat tinggal masyarakat',
                        'facilities' => [
                            [
                                'name' => 'Rumah Permanen',
                                'description' => 'Rumah dengan konstruksi permanen',
                                'infrastructures' => ['Pondasi', 'Dinding', 'Atap', 'Lantai']
                            ],
                            [
                                'name' => 'Rumah Semi Permanen',
                                'description' => 'Rumah dengan konstruksi semi permanen',
                                'infrastructures' => ['Pondasi', 'Dinding', 'Atap', 'Lantai']
                            ],
                        ]
                    ],
                ]
            ],
            [
                'name' => 'Infrastruktur',
                'description' => 'Sektor infrastruktur publik',
                'subsectors' => [
                    [
                        'name' => 'Jalan dan Jembatan',
                        'description' => 'Infrastruktur jalan dan jembatan',
                        'facilities' => [
                            [
                                'name' => 'Jalan Raya',
                                'description' => 'Jalan raya umum',
                                'infrastructures' => ['Aspal', 'Trotoar', 'Drainase']
                            ],
                            [
                                'name' => 'Jembatan',
                                'description' => 'Jembatan penyeberangan',
                                'infrastructures' => ['Struktur Utama', 'Lantai Jembatan', 'Railing']
                            ],
                        ]
                    ],
                    [
                        'name' => 'Irigasi',
                        'description' => 'Sistem irigasi pertanian',
                        'facilities' => [
                            [
                                'name' => 'Saluran Irigasi',
                                'description' => 'Saluran air untuk irigasi',
                                'infrastructures' => ['Saluran Primer', 'Saluran Sekunder', 'Pintu Air']
                            ],
                        ]
                    ],
                ]
            ],
            [
                'name' => 'Ekonomi Produktif',
                'description' => 'Sektor ekonomi dan usaha produktif',
                'subsectors' => [
                    [
                        'name' => 'Pertanian',
                        'description' => 'Sektor pertanian dan perkebunan',
                        'facilities' => [
                            [
                                'name' => 'Lahan Sawah',
                                'description' => 'Lahan untuk pertanian padi',
                                'infrastructures' => ['Pematang', 'Sistem Irigasi', 'Gudang']
                            ],
                        ]
                    ],
                    [
                        'name' => 'Perdagangan',
                        'description' => 'Sektor perdagangan dan jasa',
                        'facilities' => [
                            [
                                'name' => 'Pasar',
                                'description' => 'Tempat perdagangan umum',
                                'infrastructures' => ['Kios', 'Los', 'Fasilitas Umum']
                            ],
                        ]
                    ],
                ]
            ],
            [
                'name' => 'Sosial',
                'description' => 'Sektor sosial dan layanan masyarakat',
                'subsectors' => [
                    [
                        'name' => 'Pendidikan',
                        'description' => 'Fasilitas pendidikan',
                        'facilities' => [
                            [
                                'name' => 'Sekolah',
                                'description' => 'Gedung sekolah',
                                'infrastructures' => ['Ruang Kelas', 'Perpustakaan', 'Lab', 'Kantor']
                            ],
                        ]
                    ],
                    [
                        'name' => 'Kesehatan',
                        'description' => 'Fasilitas kesehatan',
                        'facilities' => [
                            [
                                'name' => 'Puskesmas',
                                'description' => 'Pusat kesehatan masyarakat',
                                'infrastructures' => ['Ruang Periksa', 'Ruang Obat', 'Ruang Tunggu']
                            ],
                        ]
                    ],
                    [
                        'name' => 'Tempat Ibadah',
                        'description' => 'Fasilitas tempat ibadah',
                        'facilities' => [
                            [
                                'name' => 'Masjid',
                                'description' => 'Tempat ibadah umat Islam',
                                'infrastructures' => ['Ruang Sholat', 'Menara', 'Tempat Wudhu']
                            ],
                        ]
                    ],
                ]
            ],
            [
                'name' => 'Lintas Sektor',
                'description' => 'Sektor yang mencakup berbagai bidang',
                'subsectors' => [
                    [
                        'name' => 'Utilitas Umum',
                        'description' => 'Layanan utilitas publik',
                        'facilities' => [
                            [
                                'name' => 'Instalasi Air Bersih',
                                'description' => 'Sistem penyediaan air bersih',
                                'infrastructures' => ['Pipa Distribusi', 'Pompa', 'Reservoir']
                            ],
                            [
                                'name' => 'Instalasi Listrik',
                                'description' => 'Sistem kelistrikan',
                                'infrastructures' => ['Tiang Listrik', 'Kabel', 'Gardu']
                            ],
                        ]
                    ],
                ]
            ],
        ];

        foreach ($sectors as $sectorData) {
            $subsectorsData = $sectorData['subsectors'] ?? [];
            unset($sectorData['subsectors']);

            $sector = PostDisasterSector::create($sectorData);

            foreach ($subsectorsData as $subsectorData) {
                $facilitiesData = $subsectorData['facilities'] ?? [];
                unset($subsectorData['facilities']);

                $subsectorData['sector_id'] = $sector->id;
                $subsector = PostDisasterSubsector::create($subsectorData);

                foreach ($facilitiesData as $facilityData) {
                    $infrastructuresData = $facilityData['infrastructures'] ?? [];
                    unset($facilityData['infrastructures']);

                    $facilityData['subsector_id'] = $subsector->id;
                    $facility = PostDisasterFacility::create($facilityData);

                    foreach ($infrastructuresData as $infrastructureName) {
                        PostDisasterInfrastructure::create([
                            'facility_id' => $facility->id,
                            'name' => $infrastructureName,
                            'description' => 'Prasarana ' . $infrastructureName,
                        ]);
                    }
                }
            }
        }

        $this->command->info('Post disaster sectors, subsectors, facilities, and infrastructures seeded successfully!');
    }
}
