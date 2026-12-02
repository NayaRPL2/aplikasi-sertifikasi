<?php

namespace App\Filament\Widgets;

use App\Models\Peserta;
use App\Models\SkemaSertifikasi;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatistikDashboard extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make(
                'Total Skema Sertifikasi',
                SkemaSertifikasi::count()
            )
                ->description('Jumlah skema sertifikasi')
                ->color('warning'),

            Stat::make(
                'Total Peserta Terdaftar',
                Peserta::count()
            )
                ->description('Jumlah peserta terdaftar')
                ->color('success'),
        ];
    }
}