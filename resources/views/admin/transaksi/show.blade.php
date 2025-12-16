@extends('layouts.app')

@section('title', 'Detail Transaksi')
@section('page-title', 'Detail Transaksi')

@section('content')
<div class="card">
    <div class="card-header">
        <h5><i class="fas fa-file-invoice me-2"></i>Detail Transaksi</h5>
    </div>

    <div class="card-body">

        <p><strong>Kode Transaksi:</strong> {{ $transaksi->kode_transaksi }}</p>
        <p><strong>Kasir:</strong> {{ $transaksi->user->nama }}</p>
        <p><strong>Tanggal:</strong> {{ $transaksi->created_at->timezone('Asia/Jakarta')->format('d M Y H:i') }}</p>
        <p><strong>Status:</strong> {{ ucfirst($transaksi->status) }}</p>

        <hr>

        <h6>Detail Item</h6>
        <table class="table table-bordered">
            <thead class="table-light">
                <tr>
                    <th>No</th>
                    <th>Produk</th>
                    <th>Qty</th>
                    <th>Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($transaksi->details as $i => $d)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ $d->produk->nama_produk }}</td>
                    <td>{{ $d->qty }}</td>
                    <td>Rp {{ number_format($d->subtotal, 0, ',', '.') }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <h5 class="text-end mt-3">
            Total: <strong>Rp {{ number_format($transaksi->total, 0, ',', '.') }}</strong>
        </h5>

    </div>
</div>
@endsection
