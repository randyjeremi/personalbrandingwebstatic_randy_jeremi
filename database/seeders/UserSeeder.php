<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

/**
 * Akun admin untuk masuk ke halaman pengelolaan (/admin).
 * Email & password diambil dari .env (ADMIN_EMAIL, ADMIN_PASSWORD).
 */
class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::query()->updateOrCreate(
            ['email' => env('ADMIN_EMAIL', 'admin@randyjeremi.test')],
            ['name' => 'Randy Jeremi', 'password' => env('ADMIN_PASSWORD', 'password')],
        );
    }
}
