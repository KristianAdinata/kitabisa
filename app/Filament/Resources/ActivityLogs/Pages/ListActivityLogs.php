<?php

namespace App\Filament\Resources\ActivityLogs\Pages;

use App\Filament\Resources\ActivityLogs\ActivityLogResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListActivityLogs extends ListRecords
{
    protected static string $resource = ActivityLogResource::class;

    protected function getHeaderActions(): array
    {
        // Kosongkan array ini untuk menghapus tombol "New Activity" secara paksa
        return [
            // Actions\CreateAction::make(), <--- Hapus atau komentari baris ini
        ];
    }
}