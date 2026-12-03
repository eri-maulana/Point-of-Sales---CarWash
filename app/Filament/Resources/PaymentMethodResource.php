<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PaymentMethodResource\Pages;
use App\Models\PaymentMethod;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class PaymentMethodResource extends Resource
{
    protected static ?string $model = PaymentMethod::class;
    protected static ?string $navigationIcon = 'heroicon-o-credit-card';
    protected static ?string $navigationGroup = 'Kelola Data Master';
    protected static ?string $navigationLabel = 'Metode Pembayaran';
    protected static ?int $navigationSort = 2;
    protected static ?string $pluralModelLabel = 'Metode Pembayaran';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('name')
                    ->label('Nama Metode Pembayaran')
                    ->placeholder('Contoh: QRIS Toko / Bank BCA')
                    ->required(),

                Forms\Components\Select::make('type')
                    ->label('Tipe Pembayaran')
                    ->options([
                        'qris' => 'QRIS',
                        'transfer' => 'Transfer Bank',
                    ])
                    ->reactive()
                    ->required(),

                Forms\Components\TextInput::make('account_number')
                    ->label('Nomor Rekening')
                    ->placeholder('Contoh: 1234567890')
                    ->visible(fn($get) => $get('type') === 'transfer'),

                Forms\Components\TextInput::make('account_name')
                    ->label('Atas Nama (Pemilik Rekening)')
                    ->placeholder('Contoh: Sisi Utara Car Wash'),

                Forms\Components\FileUpload::make('image_path')
                    ->label('Upload Gambar QRIS')
                    ->image()
                    ->directory('qris-images')
                    ->visible(fn($get) => $get('type') === 'qris'),

                Forms\Components\Toggle::make('is_active')
                    ->label('Tampilkan di Kasir')
                    ->default(true),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')->label('Nama'),
                Tables\Columns\BadgeColumn::make('type')->label('Tipe')
                    ->colors([
                        'primary' => 'qris',
                        'success' => 'transfer',
                    ]),
                Tables\Columns\TextColumn::make('account_number')->label('No. Rekening')->default('-'),
                Tables\Columns\TextColumn::make('account_name')->label('A.n')->default('-'),
                Tables\Columns\ToggleColumn::make('is_active')->label('Status Aktif'),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListPaymentMethods::route('/'),
            'create' => Pages\CreatePaymentMethod::route('/create'),
            'edit' => Pages\EditPaymentMethod::route('/{record}/edit'),
        ];
    }

    public static function getNavigationBadge(): ?string
    {
        return static::$model::count();
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return 'success';
    }
}
