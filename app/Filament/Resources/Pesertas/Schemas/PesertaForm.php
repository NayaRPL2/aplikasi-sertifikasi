<?php

namespace App\Filament\Resources\Pesertas\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;
use Filament\Schemas\Schema;

class PesertaForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('nama')
                    ->label('Nama Peserta')
                    ->required()
                    ->maxLength(50),

                TextInput::make('nik')
                    ->label('NIK')
                    ->maxLength(5),

                TextInput::make('email')
                    ->label('Email')
                    ->email()
                    ->required()
                    ->maxLength(200),

                TextInput::make('no_hp')
                    ->label('Nomor HP')
                    ->tel()
                    ->maxLength(13),

                Select::make('skema_sertifikasi_id')
                    ->label('Skema Sertifikasi')
                    ->relationship('skemaSertifikasi', 'nama')
                    ->required()
                    ->searchable()
                    ->preload(),
            ]);
    }
}