<?php

namespace Database\Seeders;

use App\Models\SiteSetting;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Akun Admin
        $admin = User::create([
            'name' => 'Admin 3D Cafe',
            'email' => 'admin@3dcaffe.id',
            'password' => Hash::make('password123'),
            'role' => 'admin',
        ]);

        // 2. Akun Staff
        User::create([
            'name' => 'Staff 3D Cafe',
            'email' => 'staff@3dcaffe.id',
            'password' => Hash::make('password123'),
            'role' => 'staff',
        ]);

        // 3. Data Menu dari Excel
        $this->call(MenuSeeder::class);

        // 4. Pengaturan Website
        $settings = [
            'cafe_name' => '3D Cafe',
            'closed_day' => 'Selasa',
        ];

        foreach ($settings as $key => $value) {
            SiteSetting::create([
                'setting_key' => $key,
                'setting_value' => $value,
                'updated_by' => $admin->id,
            ]);
        }
    }
}