<?php

namespace App\Filament\Resources\Campaigns;

use App\Filament\Resources\Campaigns\Pages;
use App\Models\Campaign;
use Filament\Forms;
use Filament\Schemas\Schema;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Str;

class CampaignResource extends Resource
{
    protected static ?string $model = Campaign::class;

    protected static string | \BackedEnum | null $navigationIcon = 'heroicon-o-megaphone';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->schema([
                Forms\Components\TextInput::make('title')
                    ->required()
                    ->live(onBlur: true)
                    ->afterStateUpdated(fn ($set, ?string $state) => $set('slug', Str::slug($state))),

                Forms\Components\TextInput::make('slug')
                    ->required()
                    ->readOnly(),

                Forms\Components\RichEditor::make('description')
                    ->required()
                    ->columnSpanFull()
                    ->label('Deskripsi Campaign'),

                Forms\Components\TextInput::make('target_amount')
                    ->numeric()
                    ->required()
                    ->prefix('Rp')
                    ->label('Target Donasi'),

                Forms\Components\DatePicker::make('deadline')
                    ->required()
                    ->label('Batas Waktu Donasi')
                    ->native(false)
                    ->displayFormat('d/m/Y'),

                Forms\Components\Select::make('user_id')
                    ->relationship('user', 'name')
                    ->required()
                    ->label('Pemilik Campaign'),

                Forms\Components\FileUpload::make('image')
                    ->image()
                    ->directory('campaigns')
                    ->label('Foto Campaign')
                    ->columnSpanFull(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('image')
                    ->label('Foto'),
                
                Tables\Columns\TextColumn::make('title')
                    ->label('Nama Campaign')
                    ->searchable(),
                
                Tables\Columns\TextColumn::make('target_amount')
                    ->label('Target')
                    ->formatStateUsing(fn ($state) => 'Rp ' . number_format((float)$state, 0, ',', '.')),
                
                Tables\Columns\TextColumn::make('user.name')
                    ->label('Pemilik'),
                
                Tables\Columns\TextColumn::make('total_collected')
                    ->label('Terkumpul')
                    ->getStateUsing(fn ($record) => 'Rp ' . number_format($record->total_collected, 0, ',', '.'))
                    ->badge()
                    ->color('success'),
            ])
            ->actions([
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
            'index' => Pages\ListCampaigns::route('/'),
            'create' => Pages\CreateCampaign::route('/create'),
            'edit' => Pages\EditCampaign::route('/{record}/edit'),
        ];
    }

    public static function canCreate(): bool
{
    return auth()->user()?->role === 'admin';
}

public static function canEdit($record): bool
{
    return auth()->user()?->role === 'admin';
}

public static function canDelete($record): bool
{
    return auth()->user()?->role === 'admin';
}

}