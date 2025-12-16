<!DOCTYPE html>
<html>
<head>
    <title>Laporan Keuangan</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 12px; }
        .header { text-align: center; margin-bottom: 30px; border-bottom: 3px solid #333; padding-bottom: 10px; }
        .header h2 { margin: 0; color: #333; }
        .header p { margin: 5px 0; color: #666; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        table th, table td { border: 1px solid #ddd; padding: 10px; text-align: left; }
        table th { background-color: #667eea; color: white; font-weight: bold; }
        table tr:nth-child(even) { background-color: #f9f9f9; }
        .summary { margin-top: 20px; padding: 15px; background-color: #f0f0f0; border-radius: 5px; }
        .footer { margin-top: 30px; text-align: right; font-size: 11px; color: #666; }
    </style>
</head>
<body>
    <div class="header">
        <h2>TOKO JAJAN</h2>
        <p>Laporan Keuangan</p>
        {{-- UBAH DI SINI: Menggunakan fungsi helper untuk format tanggal Indonesia (d F Y) --}}
        <p>Periode: {{ Carbon\Carbon::parse($startDate)->locale('id')->isoFormat('D MMMM Y') }} - {{ Carbon\Carbon::parse($endDate)->locale('id')->isoFormat('D MMMM Y') }}</p>
    </div>

    <div class="summary">
        <strong>Ringkasan:</strong><br>
        Total Transaksi: {{ $totalTransaksi }} transaksi<br>
        Total Pendapatan: Rp {{ number_format($totalPendapatan, 0, ',', '.') }}
    </div>

    <table>
        <thead>
            <tr>
                <th width="5%">No</th>
                <th width="20%">Kode Transaksi</th>
                <th width="20%">Tanggal</th>
                <th width="20%">Kasir</th>
                <th width="20%">Total</th>
                <th width="15%">Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($transaksis as $index => $transaksi)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $transaksi->kode_transaksi }}</td>
                    {{-- UBAH DI SINI: Menggunakan Carbon untuk format tanggal & waktu Indonesia (d/m/Y H:i) --}}
                    {{-- Asumsi $transaksi->created_at sudah dalam WIB (timezone 'Asia/Jakarta') --}}
                    <td>{{ $transaksi->created_at->format('d/m/Y H:i') }}</td>
                    <td>{{ $transaksi->user->nama }}</td>
                    <td>Rp {{ number_format($transaksi->total, 0, ',', '.') }}</td>
                    <td>{{ ucfirst($transaksi->status) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        {{-- UBAH DI SINI: Menggunakan Carbon untuk format tanggal dan waktu saat dicetak dalam WIB --}}
        <p>Dicetak pada: {{ \Carbon\Carbon::now('Asia/Jakarta')->locale('id')->isoFormat('D MMMM Y H:mm:ss') }} WIB</p>
    </div>
</body>
</html>