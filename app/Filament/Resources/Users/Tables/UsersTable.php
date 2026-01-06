<?php

namespace App\Filament\Resources\Users\Tables;

// FIX 1: Gunakan Actions biasa
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class UsersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->searchable(),
                TextColumn::make('email')
                    ->label('Email address')
                    ->searchable(),
                
                // FIX 2: Paksa format tanggal manual agar tidak butuh 'intl'
                TextColumn::make('email_verified_at')
                    ->formatStateUsing(fn ($state) => $state ? date('d M Y H:i', strtotime($state)) : '-'),

                TextColumn::make('role')
                    ->badge(),
                
                TextColumn::make('created_at')
                    ->formatStateUsing(fn ($state) => date('d M Y H:i', strtotime($state)))
                    ->sortable(),
                    
                TextColumn::make('updated_at')
                    ->formatStateUsing(fn ($state) => date('d M Y H:i', strtotime($state)))
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->actions([
                EditAction::make(),
            ])
            ->bulkActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}