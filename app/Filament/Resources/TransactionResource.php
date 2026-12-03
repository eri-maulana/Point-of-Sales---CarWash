<?php

namespace App\Filament\Resources;

use App\Filament\Resources\TransactionResource\Pages;
use App\Models\Transaction;
use App\Models\User;
use Filament\Forms;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Illuminate\Database\Eloquent\Builder;
use Filament\Infolists\Infolist;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Components\Section;
use Filament\Infolists;

class TransactionResource extends Resource
{
    protected static ?string $model = Transaction::class;
    protected static ?string $navigationIcon = 'heroicon-o-document-text';
    protected static ?string $navigationGroup = 'Transaksi';
    protected static ?string $navigationLabel = 'Laporan Transaksi';
    protected static ?int $navigationSort = 2;
    protected static ?string $pluralModelLabel = 'Laporan Transaksi';

    // Matikan tombol "Create New" karena transaksi dilakukan dari halaman Kasir (POS)
    public static function canCreate(): bool
    {
        return false;
    }

    // TAMBAHKAN METHOD INI AGAR TOMBOL DETAIL BISA DI-VIEW DENGAN NORMAL

    public static function infolist(Infolist $infolist): Infolist
    {
        return $infolist
            ->schema([
                // Bagian 1: Informasi Umum Transaksi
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

                                Infolists\Components\TextEntry::make('member.name')
                                    ->label('Pelanggan / Member')
                                    ->default('Umum (Non-Member)'),

                                Infolists\Components\TextEntry::make('created_at')
                                    ->label('Waktu Transaksi')
                                    ->dateTime('d M Y, H:i'),

                                Infolists\Components\TextEntry::make('vehicle_type')
                                    ->label('Jenis Kendaraan')
                                    ->badge()
                                    ->formatStateUsing(fn($state) => strtoupper($state ?? '-'))
                                    ->color(fn(?string $state): string => match (strtolower($state ?? '')) {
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

                // Bagian 2: Rincian Keuangan & Poin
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
                                    ->formatStateUsing(fn($state) => "+{$state} Poin"),
                            ]),
                    ])
                    ->collapsible(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('invoice_number')
                    ->label('No. Invoice')
                    ->searchable()
                    ->sortable()
                    ->weight('bold')
                    ->color('success'),


                // Kolom Kendaraan dengan Badge Estetik
                Tables\Columns\TextColumn::make('vehicle_type')
                    ->label('Kendaraan')
                    ->badge()
                    ->formatStateUsing(fn($state) => strtoupper($state ?? '-'))
                    ->color(fn(?string $state): string => match (strtolower($state ?? '')) {
                        'mobil' => 'info',
                        'motor' => 'warning',
                        default => 'gray',
                    }),

                Tables\Columns\TextColumn::make('total_amount')
                    ->label('Total Belanja')
                    ->money('IDR', true)
                    ->sortable(),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Waktu Transaksi')
                    ->dateTime('d M Y, H:i')
                    ->sortable(),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                Filter::make('created_at')
                    ->form([
                        DatePicker::make('from')->label('Dari Tanggal'),
                        DatePicker::make('until')->label('Sampai Tanggal'),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when(
                                $data['from'],
                                fn(Builder $query, $date): Builder => $query->whereDate('created_at', '>=', $date),
                            )
                            ->when(
                                $data['until'],
                                fn(Builder $query, $date): Builder => $query->whereDate('created_at', '<=', $date),
                            );
                    })
            ])
            ->headerActions([
                // Tombol Ekspor PDF yang Membuka Tab Baru
                Tables\Actions\Action::make('exportPdf')
                    ->label('Cetak / Ekspor PDF')
                    ->icon('heroicon-o-printer')
                    ->color('success')
                    ->form([
                        Forms\Components\DatePicker::make('from')
                            ->label('Dari Tanggal')
                            ->required(),
                        Forms\Components\DatePicker::make('until')
                            ->label('Sampai Tanggal')
                            ->required(),
                    ])
                    ->action(function (array $data, Tables\Actions\Action $action) {
                        // Buat URL route PDF beserta parameter tanggalnya
                        $url = route('transactions.pdf', [
                            'from' => $data['from'],
                            'until' => $data['until']
                        ]);

                        // Perintahkan browser membuka URL tersebut di tab baru via JavaScript
                        $action->getLivewire()->js("window.open('{$url}', '_blank');");
                    }),
            ])
            ->actions([
                Tables\Actions\ViewAction::make()
                    ->label('Detail')
                    ->modalHeading('Rincian Transaksi')
                    ->modalWidth('2xl'),
                Tables\Actions\Action::make('send_whatsapp')
                    ->label('Kirim WA')
                    ->icon('heroicon-m-chat-bubble-left-right')
                    ->color('success')
                    ->visible(fn(Transaction $record) => !is_null($record->member_id) && $record->member && !empty($record->member->phone))
                    ->url(function (Transaction $record) {
                        $phone = $record->member->phone;

                        // Format nomor HP ke standar internasional (ubah awalan 0 menjadi 62)
                        $targetPhone = preg_replace('/[^0-9]/', '', $phone);
                        if (str_starts_with($targetPhone, '0')) {
                            $targetPhone = '62' . substr($targetPhone, 1);
                        }

                        // Ambil nama metode bayar
                        $waPaymentName = 'TUNAI (CASH)';
                        if ($record->payment_method_id) {
                            $methodData = \App\Models\PaymentMethod::find($record->payment_method_id);
                            if ($methodData) {
                                $waPaymentName = strtoupper($methodData->name . ' (' . $methodData->type . ')');
                            }
                        }

                        // Catatan: Jika transaksi Anda memiliki relasi items/details, sesuaikan bagian ini. 
                        // Jika transaksi dicatat sebagai ringkasan langsung, kita ambil jenis kendaraannya atau info layanan.
                        $vehicleType = strtoupper($record->vehicle_type ?? 'mobil');
                        $itemsList = "• *Cuci Kendaraan (" . $vehicleType . ")* (x1) - Rp " . number_format($record->total_amount, 0, ',', '.') . "\n";

                        $memberPoints = $record->member->points;
                        $earnedPoints = $record->earned_points ?? 10;

                        $pointsNeeded = max(0, 100 - $memberPoints);
                        $progressPercent = min(100, round(($memberPoints / 100) * 100));

                        if ($memberPoints >= 100) {
                            $loyaltyMessage = " *SELAMAT! Poin Anda Sudah Mencapai 100 Poin!*\nAnda berhak mendapatkan *1x GRATIS CUCI* pada kunjungan berikutnya! Yuk, cuci kendaraan Anda lagi di tempat kami! ";
                        } else {
                            $loyaltyMessage = " *Progress Poin Loyalitas Anda: {$progressPercent}%*\nKumpulkan *{$pointsNeeded} poin lagi* untuk mengklaim *GRATIS CUCI* pilihan Anda! Terus rawat kendaraan Anda bersama kami. ";
                        }

                        $message = " *STRUK PEMBAYARAN - SISI UTARA CAR WASH* \n"
                            . "----------------------------------------\n"
                            . " *No. Invoice:* `{$record->invoice_number}`\n"
                            . " *Tanggal:* " . $record->created_at->format('d-m-Y H:i') . " WIB\n"
                            . " *Pelanggan:* {$record->member->name}\n"
                            . " *Metode Bayar:* " . $waPaymentName . "\n"
                            . "----------------------------------------\n"
                            . "*DETAIL CUCI:*\n"
                            . $itemsList
                            . "----------------------------------------\n"
                            . " *Total Bayar:* *Rp " . number_format($record->total_amount, 0, ',', '.') . "*\n"
                            . " *Dibayar:* Rp " . number_format($record->paid_amount ?? $record->total_amount, 0, ',', '.') . "\n"
                            . " *Kembalian:* Rp " . number_format($record->change_amount ?? 0, 0, ',', '.') . "\n"
                            . "----------------------------------------\n"
                            . " *POIN LOYALITAS HARIAN:*\n"
                            . "• Poin Didapat: *+{$earnedPoints} Poin*\n"
                            . "• Total Poin Sekarang: *{$memberPoints} Poin*\n\n"
                            . $loyaltyMessage . "\n\n"
                            . " *Sisi Utara Car Wash Selabintana*\n"
                            . "_Kebersihan & Kenyamanan Kendaraan Anda Adalah Prioritas Kami! Sampai Jumpa Lagi!_ ";

                        return 'https://wa.me/' . $targetPhone . '?text=' . urlencode($message);
                    }, shouldOpenInNewTab: true),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListTransactions::route('/'),
        ];
    }
}
