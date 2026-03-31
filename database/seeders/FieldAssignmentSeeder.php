<?php

namespace Database\Seeders;

use App\Models\FieldAssignment;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class FieldAssignmentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        FieldAssignment::factory()->count(2)->create();
    }
}
