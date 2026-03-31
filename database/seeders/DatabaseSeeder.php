<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            SubdistrictSeeder::class,
            VillageSeeder::class,
            UserSeeder::class,
            BannerSeeder::class,
            ImportantNumberSeeder::class,
            DisasterNewsSeeder::class,
            SakuBookSeeder::class,
            DisasterCategorySeeder::class,
            EarlyWarningSeeder::class,
            DisasterReportSeeder::class,
            FieldAssignmentSeeder::class,
            CompanyProfileSeeder::class,

            // Seeders untuk fitur Post Disaster Report & Assessment
            PostDisasterSectorSeeder::class,
            DamageIndicatorSeeder::class,
            DamageSubIndicatorSeeder::class,

            // Seeder untuk fitur Logistik
            LogisticsItemSeeder::class,
        ]);
    }
}
