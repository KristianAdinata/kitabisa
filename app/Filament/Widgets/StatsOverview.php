<?php

namespace App\Filament\Widgets;

use App\Models\Campaign;
use App\Models\Donation;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverview extends BaseWidget
{
    protected function getStats(): array
    {
        // Hitung total donasi yang statusnya 'paid'
        $totalDonasi = Donation::where('status', 'paid')->sum('amount');
        
        // Hitung jumlah campaign
        $jumlahCampaign = Campaign::count();
        
        // Hitung jumlah transaksi donasi yang berhasil
        $jumlahTransaksi = Donation::where('status', 'paid')->count();

        return [
            Stat::make('Total Donasi Terkumpul', 'Rp ' . number_format($totalDonasi, 0, ',', '.'))
                ->description('Uang masuk yang sudah diverifikasi')
                ->descriptionIcon('heroicon-m-banknotes')
                ->color('success'), // Warna hijau

            Stat::make('Campaign Aktif', $jumlahCampaign)
                ->description('Program galang dana yang terdaftar')
                ->descriptionIcon('heroicon-m-megaphone')
                ->color('warning'), // Warna kuning

            Stat::make('Transaksi Berhasil', $jumlahTransaksi)
                ->description('Jumlah kali orang berdonasi')
                ->descriptionIcon('heroicon-m-check-circle')
                ->color('primary'), // Warna biru
        ];
    }
}