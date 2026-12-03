<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PaymentMethod extends Model
{
    use HasFactory;

    // Tentukan nama tabel jika tidak menggunakan bentuk plural standar (opsional)
    protected $table = 'payment_methods';

    // Daftar kolom yang diizinkan untuk diisi melalui form Filament
    protected $fillable = [
        'name',           // Nama metode (contoh: QRIS Utama, Bank BCA)
        'type',           // Tipe pembayaran ('qris' atau 'transfer')
        'account_number', // Nomor rekening bank
        'account_name',   // Nama pemilik rekening (atas nama)
        'image_path',     // Path penyimpanan file gambar QRIS
        'is_active',      // Status aktif (true/false) untuk ditampilkan di kasir
    ];

    // Casting tipe data agar 'is_active' otomatis terbaca sebagai boolean (true/false)
    protected $casts = [
        'is_active' => 'boolean',
    ];
}