<?php

namespace Database\Seeders;

use App\Models\CompanyProfile;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CompanyProfileSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        CompanyProfile::create([
            'name' => 'BPBD Kabupaten Tapin',
            'email' => 'tapinbpbd@gmail.com',
            'phone' => '0811519772',
            'website' => 'https://bpbd.profile.tapinkab.go.id',
            'logo' => '',
            'address' => 'Jl. Contoh No. 123, Jakarta',
            'latitude' => '-2.932664787779193',
            'longitude' => '115.15369606154339',
        ]);
    }
}
