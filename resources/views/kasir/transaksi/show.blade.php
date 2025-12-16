@extends('layouts.app')

@section('title', 'Detail Transaksi')
@section('page-title', 'Detail Transaksi')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0"><i class="fas fa-receipt me-2"></i>Detail Transaksi</h5>
            </div>
            <div class="card-body">
                <!-- Info Transaksi -->
                <div class="row mb-4">
                    <div class="col-md-6">
                        <h6 class="text-muted mb-2">Kode Transaksi</h6>
                        <h4>{{ $transaksi->kode_transaksi }}</h4>
                    </div>
                    <div class="col-md-6 text-end">
                        <h6 class="text-muted mb-2">Status</h6>
                        <span class="badge bg-{{ $transaksi->status == 'selesai' ? 'success' : 'danger' }} fs-6">
                            {{ ucfirst($transaksi->status) }}
                        </span>
                    </div>
                </div>

                <div class="row mb-4">
                    <div class="col-md-6">
                        <p class="mb-1"><strong>Kasir:</strong> {{ $transaksi->user->nama }}</p>
                        <p class="mb-1"><strong>Tanggal:</strong> {{ $transaksi->created_at->format('d F Y H:i') }}</p>
                    </div>
                </div>

                <!-- Detail Produk -->
                <hr>
                <h6 class="mb-3">Detail Produk</h6>
                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead class="table-light">
                            <tr>
                                <th width="40%">Produk</th>
                                <th width="20%">Harga</th>
                                <th width="15%">Jumlah</th>
                                <th width="25%">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($transaksi->details as $detail)
                                <tr>
                                    <td>{{ $detail->produk->nama_produk }}</td>
                                    <td>Rp {{ number_format($detail->harga, 0, ',', '.') }}</td>
                                    <td>{{ $detail->jumlah }}</td>
                                    <td class="fw-bold">Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot class="table-light">
                            <tr>
                                <th colspan="3" class="text-end">Total Pembayaran:</th>
                                <th class="text-success fs-5">Rp {{ number_format($transaksi->total, 0, ',', '.') }}</th>
                            </tr>
                        </tfoot>
                    </table>
                </div>

                <!-- Actions -->
                <div class="d-flex justify-content-between align-items-center pt-3 border-top">
                    <a href="{{ route('transaksi.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left me-1"></i>Kembali
                    </a>
                    @if($transaksi->status == 'selesai')
                        <form action="{{ route('transaksi.cancel', $transaksi) }}" method="POST" onsubmit="return confirm('Yakin ingin membatalkan transaksi ini? Stok produk akan dikembalikan.')">
                            @csrf
                            <button type="submit" class="btn btn-danger">
                                <i class="fas fa-ban me-1"></i>Batalkan Transaksi
                            </button>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection