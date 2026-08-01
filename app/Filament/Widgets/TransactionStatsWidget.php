<?php

namespace App\Filament\Widgets;

use App\Models\Transaction;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class TransactionStatsWidget extends StatsOverviewWidget
{
    protected static ?int $sort = 1;
    protected function getStats(): array
    {
        $todayTotal = Transaction::whereDate('created_at', today())->sum('total');
        $todayCount = Transaction::whereDate('created_at', today())->count();  
        $monthTotal = Transaction::whereMonth('created_at', now()->month)->sum('total');  
        $monthCount = Transaction::whereMonth('created_at', now()->month)->count();  
        return [
            Stat::make('Omset hari ini', 'Rp '. number_format($todayTotal, 0, ',', '.'))
                ->description($todayCount. ' transaksi')
                ->icon('heroicon-o-banknotes'),

            Stat::make('Omset Bulan Ini', 'Rp ' . number_format($monthTotal, 0, ',', '.'))
                ->description($monthCount. ' transaksi bulan ini')
                ->icon('heroicon-o-chart-bar'),

            Stat::make('Rata-rata / Transaksi Hari ini', 'Rp ' . number_format($todayCount ? $todayTotal / $todayCount : 0, 0, ',', '.'))
                ->description('Berdasarkan '. $todayCount . ' transaksi')
                ->icon('heroicon-o-calculator'),
        ];
    }
}
