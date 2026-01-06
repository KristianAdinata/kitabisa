<?php

namespace App\Filament\Resources\Donations;

use App\Filament\Resources\Donations\Pages;
use App\Models\Donation;
use Filament\Forms;
use Filament\Schemas\Schema;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

// PERHATIKAN: Namespace Filament\Actions
use Filament\Actions\EditAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\BulkActionGroup;

class DonationResource extends Resource
{
    protected static ?string $model = Donation::class;

    protected static string | \BackedEnum | null $navigationIcon = 'heroicon-o-banknotes';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->schema([
                Forms\Components\TextInput::make('invoice_code')
                    ->default('INV-' . rand(1000, 9999))
                    ->readOnly(),
                
                // Form: numeric aman
                Forms\Components\TextInput::make('amount')
                    ->numeric()
                    ->required()
                    ->prefix('Rp'),

                Forms\Components\Select::make('status')
                    ->options([
                        'pending' => 'Pending',
                        'paid' => 'Paid (Berhasil)',
                    ])
                    ->required(),
                    
                Forms\Components\Select::make('campaign_id')
                    ->relationship('campaign', 'title')
                    ->required(),
                    
                Forms\Components\Select::make('user_id')
                    ->relationship('user', 'name')
                    ->required()
                    ->label('Donatur'),
            ]);
    }

   public static function table(Table $table): Table
{
    return $table
        ->columns([
            // Menampilkan kode invoice agar terlihat profesional
            Tables\Columns\TextColumn::make('invoice_code')
                ->label('Invoice')
                ->searchable(),

            // Menampilkan nama Donatur (Relasi ke User)
            Tables\Columns\TextColumn::make('user.name')
                ->label('Donatur')
                ->icon('heroicon-m-user')
                ->searchable(),
            
            // Menampilkan judul Campaign
            Tables\Columns\TextColumn::make('campaign.title')
                ->label('Campaign')
                ->limit(20)
                ->searchable(),

            // Format Rupiah Manual (Anti Error Intl)
            Tables\Columns\TextColumn::make('amount')
                ->label('Jumlah Donasi')
                ->formatStateUsing(fn ($state) => 'Rp ' . number_format((float)$state, 0, ',', '.'))
                ->color('success')
                ->weight('bold')
                ->sortable(),
                
            // Status dengan Badge dan Ikon
            Tables\Columns\TextColumn::make('status')
                ->badge()
                ->color(fn (string $state): string => match ($state) {
                    'paid' => 'success',
                    'pending' => 'warning',
                    'failed' => 'danger',
                    default => 'gray',
                })
                ->icon(fn (string $state): string => match ($state) {
                    'paid' => 'heroicon-m-check-circle',
                    'pending' => 'heroicon-m-clock',
                    'failed' => 'heroicon-m-x-circle',
                    default => 'heroicon-m-minus-circle',
                }),
        ])
        ->actions([
            // Gunakan \Filament\Actions agar kompatibel dengan Filament v4
            \Filament\Actions\EditAction::make(),
        ])
        ->bulkActions([
            \Filament\Actions\BulkActionGroup::make([
                \Filament\Actions\DeleteBulkAction::make(),
            ]),
        ]);
}

    public static function getRelations(): array { return []; }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListDonations::route('/'),
            'create' => Pages\CreateDonation::route('/create'),
            'edit' => Pages\EditDonation::route('/{record}/edit'),
        ];
    }
}