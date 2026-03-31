<?php

namespace Database\Seeders;

use App\Models\DisasterReport;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DisasterReportSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DisasterReport::factory()->count(2)->create();
    }
}
