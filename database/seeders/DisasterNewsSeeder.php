<?php

namespace Database\Seeders;

use App\Models\DisasterNews;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DisasterNewsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DisasterNews::factory()->count(5)->create();
    }
}
