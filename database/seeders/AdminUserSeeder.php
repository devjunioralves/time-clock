<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Seeder;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@email.com'],
            [
                'name' => 'Admin do Sistema',
                'email' => 'admin@email.com',
                'password' => Hash::make('password'),
                'cpf' => '00000000000',
                'role' => 'administrador',
                'born_at' => '1990-01-01',
                'cep' => '89201001',
                'address' => 'Rua das Palmeiras',
                'number' => '123',
                'neighborhood' => 'Centro',
                'city' => 'Joinville',
                'state' => 'SC',
                'email_verified_at' => now(),
            ]
        );
    }
}
