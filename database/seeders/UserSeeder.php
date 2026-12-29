<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@kedainoubi.test'],
            [
                'name' => 'Admin Kedai Noubi',
                'role' => 'admin',
                'password' => Hash::make('password123'),
            ]
        );

        User::updateOrCreate(
            ['email' => 'operasional@kedainoubi.test'],
            [
                'name' => 'Asisten Operasional',
                'role' => 'operasional',
                'password' => Hash::make('password123'),
            ]
        );
    }
}
