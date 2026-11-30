<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $email = env('VYDIO_ADMIN_EMAIL', 'admin@vydio.example');
        $password = env('VYDIO_ADMIN_PASSWORD', 'ChangeMeVydio!2026');

        User::query()->updateOrCreate(
            ['email' => $email],
            [
                'name' => 'Vydio Administrator',
                'password' => Hash::make($password),
                'role' => User::ROLE_ADMIN,
                'is_active' => true,
                'email_verified_at' => now(),
            ]
        );
    }
}
