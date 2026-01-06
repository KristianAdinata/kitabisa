<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Pastikan akun Admin tetap ada
        User::updateOrCreate(
            ['email' => 'admin@kitabisa.com'],
            [
                'name' => 'Admin Kitabisa',
                'password' => Hash::make('password'),
                'role' => 'admin',
            ]
        );

        // Buat Akun User Biasa (Donatur)
        User::updateOrCreate(
            ['email' => 'donatur@gmail.com'],
            [
                'name' => 'Budi Donatur',
                'password' => Hash::make('password'),
                'role' => 'user', // Role user biasa
            ]
        );
    }
}