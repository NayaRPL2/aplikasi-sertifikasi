<?php

namespace App\Filament\Resources\SkemaSertifikasis\Pages;

use App\Filament\Resources\SkemaSertifikasis\SkemaSertifikasiResource;
use Filament\Actions\ViewAction;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\EditRecord;

class EditSkemaSertifikasi extends EditRecord
{
    protected static string $resource = SkemaSertifikasiResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
        ];
    }

    protected function getRedirectUrl(): string
    {
        return SkemaSertifikasiResource::getUrl('index');
    }

    protected function getSavedNotification(): ?Notification
    {
        return Notification::make()
            ->success()
            ->title('Berhasil')
            ->body('Data skema sertifikasi berhasil disimpan.');
    }
}