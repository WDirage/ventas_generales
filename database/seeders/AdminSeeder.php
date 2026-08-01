<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@therestaurant.com'],
            [
                'name' => 'Administrador',
                'dni' => '12345678',
                'phone' => '999999999',
                'address' => 'Av. Javier Prado 1234, Lima',
                'role' => 'admin',
                'password' => Hash::make('Admin12345'),
            ]
        );
    }
}
