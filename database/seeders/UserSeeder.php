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
            ['email' => 'admin@inventaris.test'],
            [
                'name' => 'Administrator Lab',
                'password' => Hash::make('password'),
                'role' => User::ROLE_ADMIN,
                'is_active' => true,
                'email_verified_at' => now(),
            ]
        );

        User::updateOrCreate(
            ['email' => 'laboran@inventaris.test'],
            [
                'name' => 'Petugas Laboran',
                'password' => Hash::make('password'),
                'role' => User::ROLE_LABORAN,
                'is_active' => true,
                'email_verified_at' => now(),
            ]
        );
    }
}
