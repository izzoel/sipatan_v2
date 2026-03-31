<?php

namespace Database\Seeders;

use App\Models\SakuBook;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SakuBookSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        SakuBook::factory()->count(2)->create();
    }
}
