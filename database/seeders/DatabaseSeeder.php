<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Campaign;
use App\Models\Donation;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Buat Akun ADMIN
        User::create([
            'name' => 'Admin Kitabisa',
            'email' => 'admin@kitabisa.com',
            'password' => Hash::make('password'), // Password: password
            'role' => 'admin',
        ]);

        // 2. Buat Akun USER BIASA (Donatur)
        $user = User::create([
            'name' => 'Donatur Dermawan',
            'email' => 'user@kitabisa.com',
            'password' => Hash::make('password'),
            'role' => 'user',
        ]);

        // 3. Buat Data Campaign (Proyek Donasi)
        $campaign1 = Campaign::create([
            'user_id' => 1, // Milik Admin
            'title' => 'Bantu Sekolah Roboh',
            'slug' => 'bantu-sekolah-roboh',
            'description' => 'Sekolah ini butuh bantuan renovasi segera.',
            'target_amount' => 100000000, // 100 Juta
            'deadline' => '2026-12-31',
            'status' => 'active',
        ]);

        // 4. Buat Data Transaksi (Donasi)
        // Donasi 1: Berhasil (Harus terhitung di Total)
        Donation::create([
            'invoice_code' => 'INV-001',
            'campaign_id' => $campaign1->id,
            'user_id' => $user->id,
            'amount' => 500000,
            'status' => 'paid', // PAID = Masuk hitungan
            'payment_method' => 'bank_transfer',
            'notes' => 'Semoga berkah',
        ]);

        // Donasi 2: Pending (TIDAK boleh terhitung di Total)
        Donation::create([
            'invoice_code' => 'INV-002',
            'campaign_id' => $campaign1->id,
            'user_id' => $user->id,
            'amount' => 1000000,
            'status' => 'pending', // PENDING = Belum masuk hitungan
            'payment_method' => 'ewallet',
        ]);
    }
}