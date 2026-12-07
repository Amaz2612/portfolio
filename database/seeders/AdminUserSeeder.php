<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

/**
 * Maakt het (enige) beheerdersaccount aan met de gegevens uit .env:
 * ADMIN_NAME, ADMIN_EMAIL en ADMIN_PASSWORD.
 */
class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $admin = config('portfolio.admin');

        if (blank($admin['email']) || blank($admin['password'])) {
            $this->command?->warn('ADMIN_EMAIL of ADMIN_PASSWORD ontbreekt in .env: geen admin-account aangemaakt.');

            return;
        }

        // Het wachtwoord wordt automatisch gehasht door de 'hashed' cast op het User-model.
        User::updateOrCreate(
            ['email' => $admin['email']],
            ['name' => $admin['name'], 'password' => $admin['password']],
        );
    }
}
