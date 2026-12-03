<?php

namespace App\Filament\Resources\MemberResource\RelationManagers;

use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Infolists;
use Filament\Infolists\Infolist;

class TransactionsRelationManager extends RelationManager
{
    // Sesuaikan nama relasi dengan model Member Anda (misal: 'transactions')
    protected static string $relationship = 'transactions';

    protected static ?string $title = 'Riwayat Transaksi Member';

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('invoice_number')
            // AGAR KLIAN/BARIS TABEL LANGSUNG MEMBUKA MODAL DETAIL (INFOLIST)
            ->recordAction('view')
            ->columns([
                Tables\Columns\TextColumn::make('invoice_number')
                    ->label('No. Invoice')
                    ->searchable()
                    ->weight('bold')
                    ->color('success'),

                // Kolom Jenis Kendaraan
                Tables\Columns\TextColumn::make('vehicle_type')
                    ->label('Kendaraan')
                    ->badge()
                    ->formatStateUsing(fn ($state) => strtoupper($state ?? '-'))
                    ->color(fn (?string $state): string => match (strtolower($state ?? '')) {
                        'mobil' => 'info',
                        'motor' => 'warning',
                        default => 'gray',
                    }),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Tanggal & Waktu')
                    ->dateTime('d M Y, H:i')
                    ->sortable(),

                Tables\Columns\TextColumn::make('paymentMethod.name')
                    ->label('Metode Bayar')
                    ->badge()
                    ->color('primary')
                    ->default('Tunai (Cash)'),

                Tables\Columns\TextColumn::make('total_amount')
                    ->label('Total Bayar')
                    ->money('IDR', true)
                    ->sortable(),

                
            ])
            ->filters([
                //
            ])
            ->headerActions([
                //
            ])
            ->actions([
                // Tombol Aksi Detail Manual di sebelah kanan tabel
                Tables\Actions\ViewAction::make()
                    ->label('Detail')
                    ->modalHeading('Rincian Transaksi Member')
                    ->modalWidth('2xl'),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    // TAMPILAN INFOLIST (DETAIL MODAL) YANG ESTETIK SAMA SEPERTI LAPORAN TRANSAKSI
    public function infolist(Infolist $infolist): Infolist
    {
        return $infolist
            ->schema([
                Infolists\Components\Section::make('Informasi Transaksi')
                    ->description('Detail identitas transaksi dan petugas kasir.')
                    ->icon('heroicon-o-document-text')
                    ->schema([
                        Infolists\Components\Grid::make(2)
                            ->schema([
                                Infolists\Components\TextEntry::make('invoice_number')
                                    ->label('No. Invoice')
                                    ->weight('bold')
                                    ->color('success'),

                                Infolists\Components\TextEntry::make('cashier.name')
                                    ->label('Kasir Bertugas')
                                    ->default('Administrator'),

                                Infolists\Components\TextEntry::make('customer.name')
                                    ->label('Pelanggan / Member')
                                    ->default('Umum (Non-Member)'),

                                Infolists\Components\TextEntry::make('created_at')
                                    ->label('Waktu Transaksi')
                                    ->dateTime('d M Y, H:i'),

                                Infolists\Components\TextEntry::make('vehicle_type')
                                    ->label('Jenis Kendaraan')
                                    ->badge()
                                    ->formatStateUsing(fn ($state) => strtoupper($state ?? '-'))
                                    ->color(fn (?string $state): string => match (strtolower($state ?? '')) {
                                        'mobil' => 'info',
                                        'motor' => 'warning',
                                        default => 'gray',
                                    }),

                                Infolists\Components\TextEntry::make('paymentMethod.name')
                                    ->label('Metode Pembayaran')
                                    ->badge()
                                    ->color('primary')
                                    ->default('Tunai (Cash)'),
                            ]),
                    ])
                    ->collapsible(),

                Infolists\Components\Section::make('Rincian Pembayaran & Loyalitas Poin')
                    ->description('Rincian nominal uang dan perolehan poin pelanggan.')
                    ->icon('heroicon-o-banknotes')
                    ->schema([
                        Infolists\Components\Grid::make(2)
                            ->schema([
                                Infolists\Components\TextEntry::make('total_amount')
                                    ->label('Total Belanja')
                                    ->money('IDR', true)
                                    ->weight('bold'),

                                Infolists\Components\TextEntry::make('paid_amount')
                                    ->label('Uang Diterima')
                                    ->money('IDR', true),

                                Infolists\Components\TextEntry::make('change_amount')
                                    ->label('Uang Kembalian')
                                    ->money('IDR', true),

                                Infolists\Components\TextEntry::make('earned_points')
                                    ->label('Poin Didapat')
                                    ->badge()
                                    ->color('success')
                                    ->formatStateUsing(fn ($state) => "+{$state} Poin"),
                            ]),
                    ])
                    ->collapsible(),
            ]);
    }
}