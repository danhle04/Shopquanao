<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

/** Create the first production administrator from private Render environment variables. */
class AdminBootstrapSeeder extends Seeder
{
    public function run(): void
    {
        $email = strtolower(trim((string) env('ADMIN_EMAIL')));
        $password = (string) env('ADMIN_PASSWORD');

        // No configured bootstrap credentials means no production account is created.
        if ($email === '' || $password === '') {
            return;
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($password) < 12) {
            throw new \RuntimeException('ADMIN_EMAIL must be valid and ADMIN_PASSWORD must contain at least 12 characters.');
        }

        User::firstOrCreate(
            ['email' => $email],
            [
                'name' => 'Quản trị viên',
                'password' => Hash::make($password),
                'role' => 'Admin',
                'is_active' => true,
                'email_verified_at' => now(),
            ],
        );
    }
}
