<?php

namespace App\Filament\Widgets;

use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;
use App\Models\Transaction;
use App\Filament\Resources\TransactionResource;

class RecentTransactions extends BaseWidget
{
    protected static ?string $heading = 'Transaksi Terbaru';

    protected int | string | array $columnSpan = 'half';

    protected function getExtraAttributes(): array
    {
        return [
            'class' => 'h-full flex flex-col',
        ];
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('invoice_number')
            // AGAR KLIAN/BARIS TABEL LANGSUNG MEMBUKA MODAL DETAIL (INFOLIST)
            ->recordAction('view')
            ->query(
                Transaction::query()->latest()->limit(5) // Menampilkan 5 transaksi terakhir
            )
            ->columns([
                Tables\Columns\TextColumn::make('invoice_number')
                    ->label('No. Invoice')
                    ->weight('bold'),

                // Tables\Columns\TextColumn::make('created_at')
                //     ->label('Tanggal & Waktu')
                //     ->dateTime('d M Y, H:i')
                //     ->sortable(),

                Tables\Columns\TextColumn::make('vehicle_type')
                    ->label('Kendaraan')
                    ->formatStateUsing(fn($state) => strtoupper($state ?? '-'))
                    ->badge()
                    ->color(fn(?string $state): string => match (strtolower($state ?? '')) {
                        'mobil' => 'info',
                        'motor' => 'warning',
                        default => 'gray',
                    }),

                // Tables\Columns\TextColumn::make('total_amount')
                //     ->label('Total Bayar')
                //     ->money('IDR', true),
            ])
            ->actions([
                // Tombol aksi yang mengarah ke halaman Laporan Transaksi
                Tables\Actions\Action::make('detail')
                    ->label('Lihat')
                    ->icon('heroicon-o-arrow-top-right-on-square')
                    ->color('gray')
                    ->url(fn(): string => TransactionResource::getUrl('index')),
            ])
            ->paginated(false); // Tanpa pagination agar ringkas
    }
}
