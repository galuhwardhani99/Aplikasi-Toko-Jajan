@extends('layouts.app')

@section('title', 'Dashboard Kasir')
@section('page-title', 'Dashboard Kasir')

@section('content')
<div class="row g-4">
    <!-- Stat Cards -->
    <div class="col-md-4">
        <div class="stat-card">
            <div class="stat-icon" style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);">
                <i class="fas fa-receipt"></i>
            </div>
            <div class="stat-info">
                <h6>Transaksi Hari Ini</h6>
                <h3>{{ $totalTransaksiHariIni }}</h3>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="stat-card">
            <div class="stat-icon" style="background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%);">
                <i class="fas fa-money-bill-wave"></i>
            </div>
            <div class="stat-info">
                <h6>Pendapatan Hari Ini</h6>
                <h3>Rp {{ number_format($pendapatanHariIni, 0, ',', '.') }}</h3>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="stat-card">
            <div class="stat-icon" style="background: linear-gradient(135deg, #fa709a 0%, #fee140 100%);">
                <i class="fas fa-exclamation-triangle"></i>
            </div>
            <div class="stat-info">
                <h6>Produk Stok Rendah</h6>
                <h3>{{ $produkStokRendah }}</h3>
            </div>
        </div>
    </div>
</div>

<div class="row g-4 mt-2">
    <!-- Quick Actions -->
    <div class="col-md-4">
        <div class="card">
            <div class="card-body text-center py-4">
                <i class="fas fa-cash-register fa-3x text-primary mb-3"></i>
                <h5>Transaksi Baru</h5>
                <p class="text-muted">Buat transaksi penjualan baru</p>
                <a href="{{ route('transaksi.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus me-1"></i>Mulai Transaksi
                </a>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card">
            <div class="card-body text-center py-4">
                <i class="fas fa-history fa-3x text-info mb-3"></i>
                <h5>Riwayat Transaksi</h5>
                <p class="text-muted">Lihat semua transaksi</p>
                <a href="{{ route('transaksi.index') }}" class="btn btn-info">
                    <i class="fas fa-list me-1"></i>Lihat Riwayat
                </a>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card">
            <div class="card-body text-center py-4">
                <i class="fas fa-boxes fa-3x text-success mb-3"></i>
                <h5>Data Produk</h5>
                <p class="text-muted">Lihat katalog produk</p>
                <a href="{{ route('view.produk') }}" class="btn btn-success">
                    <i class="fas fa-eye me-1"></i>Lihat Produk
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Transaksi Terbaru -->
<div class="row g-4 mt-2">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-clock me-2"></i>Transaksi Terbaru Saya</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead>
                            <tr>
                                <th>Kode Transaksi</th>
                                <th>Tanggal</th>
                                <th>Total</th>
                                <th>Status</th>
                                <th class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($transaksiTerbaru as $transaksi)
                                <tr>
                                    <td><span class="badge bg-primary">{{ $transaksi->kode_transaksi }}</span></td>
                                    <td>{{ $transaksi->created_at->setTimezone('Asia/Jakarta')->format('d/m/Y H:i') }}</td>
                                    <td><span class="fw-bold text-success">Rp {{ number_format($transaksi->total, 0, ',', '.') }}</span></td>
                                    <td>
                                        <span class="badge bg-{{ $transaksi->status == 'selesai' ? 'success' : 'danger' }}">
                                            {{ ucfirst($transaksi->status) }}
                                        </span>
                                    </td>
                                    <td class="text-center">
                                        <a href="{{ route('transaksi.show', $transaksi) }}" class="btn btn-info btn-sm">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center py-4">
                                        <i class="fas fa-receipt fa-3x text-muted mb-3"></i>
                                        <p class="text-muted">Belum ada transaksi</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection