<?php

namespace App\Filament\Widgets;

use App\Models\Transaction;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Carbon;

class IncomeChartWidget extends ChartWidget
{
    protected static ?string $heading = 'Grafik Pendapatan 7 Hari Terakhir';

    protected static ?int $sort = 2; // Tampil di bawah kartu statistik

    protected int | string | array $columnSpan = 'half';

    protected function getExtraAttributes(): array
    {
        return [
            'class' => 'h-full flex flex-col',
        ];
    }

    protected function getData(): array
    {
        $dates = collect();
        $totals = collect();

        // Ambil data 7 hari terakhir (dari 6 hari lalu sampai hari ini)
        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::now()->subDays($i);
            $income = Transaction::whereDate('created_at', $date->toDateString())->sum('total_amount');

            $dates->push($date->translatedFormat('d M'));
            $totals->push($income);
        }

        return [
            'datasets' => [
                [
                    'label' => 'Pendapatan (Rp)',
                    'data' => $totals->toArray(),
                    'fill' => 'start',
                    'borderColor' => '#059669', // Warna Emerald Green
                    'backgroundColor' => 'rgba(5, 150, 105, 0.1)',
                ],
            ],
            'labels' => $dates->toArray(),
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }
}