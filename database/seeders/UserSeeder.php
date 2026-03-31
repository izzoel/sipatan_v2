<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // User role
        User::factory()->create([
            'name' => 'Regular User',
            'email' => 'user@user.com',
            'username' => 'user123',
            'password' => Hash::make('12345678'),
            'nik' => '1234567890123456',
            'phone' => '081234567890',
            'address' => 'Jl. User No.1',
            'rt' => '001',
            'rw' => '002',
            'subdistrict_id' => 1,
            'village_id' => 1,
            'status' => 'people',
            'latlong' => '-6.200000,106.816666',
            'roles' => 'user',
            'fcm_id' => null,
            'image' => null,
        ]);

        // Super Admin role
        User::factory()->create([
            'name' => 'Super Admin',
            'email' => 'superadmin@superadmin.com',
            'username' => 'superadmin123',
            'password' => Hash::make('12345678'),
            'nik' => '2345678901234567',
            'phone' => '081234567891',
            'address' => 'Jl. Super Admin No.1',
            'rt' => '002',
            'rw' => '003',
            'subdistrict_id' => 2,
            'village_id' => 2,
            'status' => 'leader',
            'latlong' => '-6.210000,106.826666',
            'roles' => 'super_admin',
            'fcm_id' => null,
            'image' => null,
        ]);

        // Admin role
        User::factory()->create([
            'name' => 'Admin User',
            'email' => 'admin@admin.com',
            'username' => 'admin123',
            'password' => Hash::make('12345678'),
            'nik' => '3456789012345678',
            'phone' => '081234567892',
            'address' => 'Jl. Admin No.1',
            'rt' => '003',
            'rw' => '004',
            'subdistrict_id' => 3,
            'village_id' => 3,
            'status' => 'leader',
            'latlong' => '-6.220000,106.836666',
            'roles' => 'admin',
            'fcm_id' => null,
            'image' => null,
        ]);

        // Tim role
        User::factory()->create([
            'name' => 'Team Member',
            'email' => 'tim@tim.com',
            'username' => 'tim123',
            'password' => Hash::make('12345678'),
            'nik' => '4567890123456789',
            'phone' => '081234567893',
            'address' => 'Jl. Tim No.1',
            'rt' => '004',
            'rw' => '005',
            'subdistrict_id' => 4,
            'village_id' => 4,
            'status' => 'member',
            'latlong' => '-6.230000,106.846666',
            'roles' => 'tim',
            'fcm_id' => null,
            'image' => null,
        ]);

        //User::factory(10)->create();
    }
}
