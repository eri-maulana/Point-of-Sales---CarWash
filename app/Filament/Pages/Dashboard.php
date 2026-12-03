<?php

namespace App\Filament\Pages;

use Filament\Pages\Dashboard as BaseDashboard;

class Dashboard extends BaseDashboard
{
    protected static ?string $navigationLabel = 'Dashboard';
    protected static ?string $title = 'Dashboard';

    // Mengatur total kolom grid dashboard menjadi 2 kolom
    public function getColumns(): int | string | array
    {
        return 2;
    }

    public function getWidgets(): array
    {
        return [
            // 1. Widget Sambutan / Akun (Full Width di atas)
            \App\Filament\Widgets\StatsOverviewWidget::class,
            
            // 2. Widget Statistik Pendapatan / Ringkasan (Full Width / Kartu Statistik)
            // (Jika widget statistik Anda berupa StatsOverviewWidget bawaan, biarkan di sini)

            // 3. POSISI BERDAMPINGAN DI BARIS BAWAH:
            // Tabel Transaksi Terbaru (Kiri) & Grafik Pendapatan (Kanan)
            // Keduanya harus berurutan di sini agar sistem merendernya berdampingan
            \App\Filament\Widgets\RecentTransactions::class,
            \App\Filament\Widgets\IncomeChartWidget::class, // Sesuaikan dengan nama kelas widget grafik Anda
        ];
    }
}