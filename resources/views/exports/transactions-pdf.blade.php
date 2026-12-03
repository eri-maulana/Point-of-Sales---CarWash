<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Transaksi - Sisi Utara Car Wash</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 12px; color: #333; margin: 20px; }
        .header { text-align: center; margin-bottom: 25px; border-bottom: 2px solid #333; padding-bottom: 10px; }
        .header h2 { font-size: 18px; text-transform: uppercase; margin: 0; }
        .header p { font-size: 13px; color: #555; margin: 5px 0 0 0; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th, td { border: 1px solid #ccc; padding: 8px 10px; text-align: left; }
        th { background-color: #f4f4f4; font-weight: bold; font-size: 11px; text-transform: uppercase; }
        .text-right { text-align: right; }
        .text-center { text-align: center; }
        .summary { margin-top: 25px; font-size: 14px; background: #f9f9f9; padding: 12px; border: 1px solid #ddd; }
        .summary p { margin: 4px 0; font-weight: bold; }
        @media print {
            .no-print { display: none; }
        }
    </style>
</head>
<body onload="window.print()">
    <div class="header">
        <h2>Sisi Utara Car Wash Selabintana</h2>
        <p>Laporan Rekapitulasi Transaksi Keuangan</p>
        @if($from || $until)
            <p style="font-size: 11px; color: #666; margin-top: 4px;">Periode: {{ $from ?? 'Awal' }} s/d {{ $until ?? 'Sekarang' }}</p>
        @endif
    </div>

    <table>
        <thead>
            <tr>
                <th>No. Invoice</th>
                <th>Tanggal & Waktu</th>
                <th>Pelanggan</th>
                <th>Kendaraan</th>
                <th>Metode Bayar</th>
                <th class="text-right">Total Bayar</th>
                <th class="text-center">Poin</th>
            </tr>
        </thead>
        <tbody>
            @forelse($transactions as $trx)
            <tr>
                <td>{{ $trx->invoice_number }}</td>
                <td>{{ $trx->created_at->format('d/m/Y H:i') }}</td>
                <td>{{ $trx->member->name ?? 'Non-Member' }}</td>
                <td>{{ strtoupper($trx->vehicle_type ?? '-') }}</td>
                <td>{{ $trx->paymentMethod->name ?? 'Tunai (Cash)' }}</td>
                <td class="text-right">Rp {{ number_format($trx->total_amount, 0, ',', '.') }}</td>
                <td class="text-center">+{{ $trx->earned_points }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="7" class="text-center" style="padding: 20px; color: #777;">Tidak ada data transaksi pada periode ini.</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <div class="summary">
        <p>Total Seluruh Transaksi: {{ $transactions->count() }} Data</p>
        <p>Total Pendapatan (Omset): Rp {{ number_format($totalOmset, 0, ',', '.') }}</p>
    </div>
</body>
</html>