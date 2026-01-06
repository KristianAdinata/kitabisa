<?php

namespace App\Filament\Widgets;

use App\Models\Donation;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;

class LatestDonations extends BaseWidget
{
    protected static ?int $sort = 2; // Muncul setelah grafik statistik
    protected int | string | array $columnSpan = 'full';
    protected static ?string $heading = 'Donasi Terbaru Masuk';

    public function table(Table $table): Table
    {
        return $table
            ->query(Donation::query()->latest()->limit(5))
            ->columns([
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Waktu')
                    ->dateTime()
                    ->color('gray'),
                Tables\Columns\TextColumn::make('user.name')
                    ->label('Donatur')
                    ->icon('heroicon-m-user'),
                Tables\Columns\TextColumn::make('campaign.title')
                    ->label('Campaign')
                    ->limit(30),
                Tables\Columns\TextColumn::make('amount')
                    ->label('Jumlah')
                    ->money('IDR') // Format Rupiah otomatis
                    ->color('success')
                    ->weight('bold'),
            ]);
    }
}