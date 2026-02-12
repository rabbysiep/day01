<?php

namespace App\Filament\Resources\BerandaResource\Pages;

use App\Filament\Resources\BerandaResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;
use App\Models\Beranda; 
use Illuminate\Support\Facades\Storage; 

class EditBeranda extends EditRecord
{
    protected static string $resource = BerandaResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make()->after(
                // Pastikan menggunakan Beranda $record untuk type hinting
                function (Beranda $record) { 
                    if ($record->photo) {
                        // Hapus file dari storage disk 'public'
                        Storage::disk('public')->delete($record->photo);
                    }
                }
            ),
        ];
    }
}