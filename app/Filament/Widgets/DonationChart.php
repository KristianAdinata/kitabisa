<?php

namespace App\Filament\Widgets;

use App\Models\Donation;
use Filament\Widgets\ChartWidget;

class DonationChart extends ChartWidget
{
    // PERBAIKAN: Hapus kata 'static'
    protected ?string $heading = 'Tren Donasi Bulanan';

    protected function getData(): array
    {
        // Pengolahan data (Data Processing) sesuai ketentuan PDF 
        $data = Donation::selectRaw('SUM(amount) as total, MONTH(created_at) as month')
            ->whereYear('created_at', date('Y'))
            ->groupBy('month')
            ->orderBy('month')
            ->pluck('total', 'month')
            ->toArray();

        $months = collect(range(1, 12))->map(fn($m) => $data[$m] ?? 0)->toArray();

        return [
            'datasets' => [
                [
                    'label' => 'Total Donasi (Rp)',
                    'data' => $months,
                    'backgroundColor' => '#fbbf24',
                    'borderColor' => '#fbbf24',
                ],
            ],
            'labels' => ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'],
        ];
    }

    protected function getType(): string
    {
        return 'bar'; // Menampilkan Grafik Batang [cite: 32, 33]
    }
}