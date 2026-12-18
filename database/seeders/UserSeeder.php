<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Comptes de prova (dades i contrasenyes FICTÍCIES).
     */
    public function run(): void
    {
        // Administrador de prova
        User::updateOrCreate(
            ['email' => 'admin@labrasa.test'],
            [
                'name' => 'Anna',
                'surname' => 'Admin Prova',
                'phone' => '600 000 001',
                'role' => User::ROLE_ADMIN,
                'password' => Hash::make('Admin1234!'),
                'email_verified_at' => now(),
            ]
        );

        // Client de prova
        User::updateOrCreate(
            ['email' => 'client@labrasa.test'],
            [
                'name' => 'Joan',
                'surname' => 'Client Prova',
                'phone' => '600 000 002',
                'role' => User::ROLE_CLIENT,
                'password' => Hash::make('Client1234!'),
                'email_verified_at' => now(),
            ]
        );

        // Uns quants clients més, generats amb la factory
        User::factory()->count(8)->create();
    }
}
