@extends('layouts.app')

@section('title', 'Laporan Keuangan')
@section('page-title', 'Laporan Keuangan')

@section('content')
<div class="card mb-3">
    <div class="card-body">
        <form action="{{ route('laporan.index') }}" method="GET" class="row g-3">
            <div class="col-md-4">
                <label class="form-label fw-semibold">Tanggal Mulai</label>
                <input type="date" class="form-control" name="start_date" value="{{ $startDate }}">
            </div>
            <div class="col-md-4">
                <label class="form-label fw-semibold">Tanggal Selesai</label>
                <input type="date" class="form-control" name="end_date" value="{{ $endDate }}">
            </div>
            <div class="col-md-4">
                <label class="form-label d-block">&nbsp;</label>
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-filter me-1"></i>Filter
                </button>
            </div>
        </form>
    </div>
</div>

<div class="row g-3 mb-3">
    <div class="col-md-6">
        <div class="stat-card">
            <div class="stat-icon" style="background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%);">
                <i class="fas fa-money-bill-wave"></i>
            </div>
            <div class="stat-info">
                <h6>Total Pendapatan</h6>
                <h3>Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</h3>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="stat-card">
            <div class="stat-icon" style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);">
                <i class="fas fa-receipt"></i>
            </div>
            <div class="stat-info">
                <h6>Total Transaksi</h6>
                <h3>{{ $totalTransaksi }}</h3>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0"><i class="fas fa-chart-line me-2"></i>Riwayat Transaksi</h5>
        <div>
            <a href="{{ route('laporan.export.pdf') }}?start_date={{ $startDate }}&end_date={{ $endDate }}" class="btn btn-danger btn-sm" target="_blank">
                <i class="fas fa-file-pdf me-1"></i>Export PDF
            </a>
            <a href="{{ route('laporan.export.excel') }}?start_date={{ $startDate }}&end_date={{ $endDate }}" class="btn btn-success btn-sm">
                <i class="fas fa-file-excel me-1"></i>Export Excel
            </a>
        </div>
    </div>

    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th width="5%">No</th>
                        <th width="15%">Kode Transaksi</th>
                        <th width="15%">Tanggal</th>
                        <th width="15%">Kasir</th>
                        <th width="20%">Total</th>
                        <th width="15%">Status</th>
                        <th width="15%" class="text-center">Detail</th>
                    </tr>
                </thead>

                <tbody>
                @forelse($transaksis as $index => $transaksi)

                    <!-- ROW UTAMA -->
                    <tr data-bs-toggle="collapse" data-bs-target="#row{{ $transaksi->id }}" style="cursor:pointer;">
                        <td>{{ $loop->iteration }}</td>
                        <td><span class="badge bg-primary">{{ $transaksi->kode_transaksi }}</span></td>
                        <td>{{ $transaksi->created_at->timezone('Asia/Jakarta')->format('d/m/Y H:i') }} WIB</td>
                        <td>{{ $transaksi->user->nama }}</td>
                        <td class="text-success fw-bold">Rp {{ number_format($transaksi->total, 0, ',', '.') }}</td>
                        <td>
                            <span class="badge bg-{{ $transaksi->status == 'selesai' ? 'success' : 'danger' }}">
                                {{ ucfirst($transaksi->status) }}
                            </span>
                        </td>
                        <td class="text-center">
                            <button class="btn btn-info btn-sm" data-bs-toggle="collapse" data-bs-target="#row{{ $transaksi->id }}">
                                <i class="fas fa-eye"></i> Lihat
                            </button>
                        </td>
                    </tr>

                    <!-- ROW DETAIL -->
                    <tr class="collapse bg-light" id="row{{ $transaksi->id }}">
                        <td colspan="7">
                            <div class="p-3">
                                <h6 class="fw-bold">Detail Transaksi</h6>

                                <table class="table table-bordered mb-2">
                                    <thead class="table-secondary">
                                        <tr>
                                            <th>Produk</th>
                                            <th>Harga</th>
                                            <th>Jumlah</th>
                                            <th>Subtotal</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($transaksi->details as $detail)
                                        <tr>
                                            <td>{{ $detail->produk->nama_produk }}</td>
                                            <td>Rp {{ number_format($detail->harga, 0, ',', '.') }}</td>
                                            <td>{{ $detail->jumlah }}</td>
                                            <td>Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                    <tfoot>
                                        <tr>
                                            <th colspan="3" class="text-end">Total</th>
                                            <th>Rp {{ number_format($transaksi->total, 0, ',', '.') }}</th>
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>
                        </td>
                    </tr>

                @empty
                    <tr>
                        <td colspan="7" class="text-center py-4">
                            <i class="fas fa-receipt fa-3x text-muted mb-3"></i>
                            <p class="text-muted">Belum ada transaksi pada periode ini</p>
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection