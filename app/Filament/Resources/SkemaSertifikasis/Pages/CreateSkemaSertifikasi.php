<?php

namespace App\Filament\Resources\SkemaSertifikasis\Pages;

use App\Filament\Resources\SkemaSertifikasis\SkemaSertifikasiResource;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\CreateRecord;

class CreateSkemaSertifikasi extends CreateRecord
{
    protected static string $resource = SkemaSertifikasiResource::class;

    protected function getRedirectUrl(): string
    {
        return SkemaSertifikasiResource::getUrl('index');
    }

    protected function getCreatedNotification(): ?Notification
    {
        return Notification::make()
            ->success()
            ->title('Berhasil')
            ->body('Data skema sertifikasi berhasil ditambahkan.');
    }
}