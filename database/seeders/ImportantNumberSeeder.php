<?php

namespace Database\Seeders;

use App\Models\ImportantNumber;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ImportantNumberSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        ImportantNumber::factory()->count(5)->create();
    }
}
