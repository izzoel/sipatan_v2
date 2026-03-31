<?php

namespace Database\Seeders;

use App\Models\Subdistrict;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SubdistrictSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $subdistricts = [
            ['name' => 'Binuang'],
            ['name' => 'Tapin Selatan'],
            ['name' => 'Tapin Tengah'],
            ['name' => 'Tapin Utara'],
            ['name' => 'Candi Laras Selatan'],
            ['name' => 'Candi Laras Utara'],
            ['name' => 'Bakarangan'],
            ['name' => 'Piani'],
            ['name' => 'Bungur'],
            ['name' => 'Lokpaikat'],
            ['name' => 'Salam Babaris'],
            ['name' => 'Hatungun'],
        ];

        foreach ($subdistricts as $subdistrict) {
            Subdistrict::create($subdistrict);
        }
    }
}
