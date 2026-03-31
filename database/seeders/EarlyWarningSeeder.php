<?php

namespace Database\Seeders;

use App\Models\EarlyWarning;
use App\Models\Subdistrict;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class EarlyWarningSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        EarlyWarning::factory()->count(5)->create()->each(function ($earlyWarning) {
            // Ambil subdistrict secara acak untuk relasi
            $subdistricts = Subdistrict::inRandomOrder()->limit(3)->pluck('id');
            $earlyWarning->subdistricts()->attach($subdistricts);
        });
    }
}
