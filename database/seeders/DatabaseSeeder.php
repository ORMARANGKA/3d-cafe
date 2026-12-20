<?php

namespace Database\Seeders;

use App\Models\SiteSetting;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $isProduction = app()->environment('production');
        $adminPassword = config('seeding.users.admin_password');
        $staffPassword = config('seeding.users.staff_password');

        if ($isProduction && (blank($adminPassword) || blank($staffPassword))) {
            throw new \RuntimeException('SEED_ADMIN_PASSWORD and SEED_STAFF_PASSWORD must be set when seeding production.');
        }

        if ($isProduction && (strlen((string) $adminPassword) < 12 || strlen((string) $staffPassword) < 12)) {
            throw new \RuntimeException('Production seed passwords must be at least 12 characters.');
        }

        $admin = $this->seedUser(
            'Admin 3D Cafe',
            'admin@3dcaffe.id',
            'admin',
            $adminPassword
        );

        $this->seedUser(
            'Staff 3D Cafe',
            'staff@3dcaffe.id',
            'staff',
            $staffPassword
        );

        $this->call(MenuSeeder::class);

        foreach ([
            'cafe_name' => '3D Cafe',
            'closed_day' => 'Selasa',
        ] as $key => $value) {
            SiteSetting::firstOrCreate(
                ['setting_key' => $key],
                [
                    'setting_value' => $value,
                    'updated_by' => $admin->id,
                ]
            );
        }
    }

    private function seedUser(string $name, string $email, string $role, ?string $configuredPassword): User
    {
        $user = User::where('email', $email)->first();

        if ($user) {
            return $user;
        }

        $password = filled($configuredPassword)
            ? $configuredPassword
            : Str::random(32);

        $user = User::create([
            'name' => $name,
            'email' => $email,
            'password' => Hash::make($password),
            'role' => $role,
        ]);

        if (blank($configuredPassword) && ! app()->environment('production')) {
            $this->command?->warn("Development seed credential for {$email}: {$password}");
        }

        return $user;
    }
}
