<?php

namespace App\Filament\Widgets;

use App\Models\Transaction;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Support\Carbon;

class StatsOverviewWidget extends BaseWidget
{
    protected static ?int $sort = 1; // Tampil paling atas

    protected function getStats(): array
    {
        // 1. Total Pendapatan Hari Ini
        $todayIncome = Transaction::whereDate('created_at', Carbon::today())->sum('total_amount');

        // 2. Total Pendapatan Bulan Ini
        $monthIncome = Transaction::whereMonth('created_at', Carbon::now()->month)
            ->whereYear('created_at', Carbon::now()->year)
            ->sum('total_amount');

        // 3. Total Transaksi Selesai
        $totalTransactions = Transaction::count();

        return [
            Stat::make('Pendapatan Hari Ini', 'Rp ' . number_format($todayIncome, 0, ',', '.'))
                ->description('Total transaksi masuk hari ini')
                ->descriptionIcon('heroicon-m-arrow-trending-up')
                ->color('success'),

            Stat::make('Pendapatan Bulan Ini', 'Rp ' . number_format($monthIncome, 0, ',', '.'))
                ->description('Akumulasi bulan ' . Carbon::now()->translatedFormat('F Y'))
                ->descriptionIcon('heroicon-m-calendar')
                ->color('emerald'),

            Stat::make('Total Transaksi Selesai', $totalTransactions . ' Transaksi')
                ->description('Keseluruhan transaksi tercatat')
                ->descriptionIcon('heroicon-m-check-circle')
                ->color('primary'),
        ];
    }
}