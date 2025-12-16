@extends('layouts.app')

@section('title', 'Dashboard Admin')
@section('page-title', 'Dashboard Admin')

@section('content')
<div class="row g-4">
    <!-- Stat Cards -->
    <div class="col-md-3">
        <div class="stat-card">
            <div class="stat-icon" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                <i class="fas fa-box"></i>
            </div>
            <div class="stat-info">
                <h6>Total Produk</h6>
                <h3>{{ $totalProduk }}</h3>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="stat-card">
            <div class="stat-icon" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);">
                <i class="fas fa-tags"></i>
            </div>
            <div class="stat-info">
                <h6>Total Kategori</h6>
                <h3>{{ $totalKategori }}</h3>
            </div>
        </div>
    </div>

    <div class="col-md-3">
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

    <div class="col-md-3">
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
</div>

<div class="row g-4 mt-2">
    <!-- Chart Stok Terbanyak -->
    <div class="col-md-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0"><i class="fas fa-chart-bar me-2"></i>Grafik 10 Produk Stok Terbanyak</h5>
            </div>
            <div class="card-body">
                <canvas id="chartStok" style="max-height: 400px;"></canvas>
            </div>
        </div>
    </div>

    <!-- Transaksi Terbaru -->
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-clock me-2"></i>Transaksi Terbaru</h5>
            </div>
            <div class="card-body" style="max-height: 450px; overflow-y: auto;">
                @forelse($transaksiTerbaru as $transaksi)
                    <div class="d-flex justify-content-between align-items-center mb-3 pb-3 border-bottom">
                        <div>
                            <div class="fw-semibold">{{ $transaksi->kode_transaksi }}</div>
                            <small class="text-muted">{{ $transaksi->user->nama }}</small><br>
                            <small class="text-muted">{{ $transaksi->created_at->setTimezone('Asia/Jakarta')->format('d/m/Y H:i') }}</small>
                        </div>
                        <div class="text-end">
                            <div class="fw-bold text-success">
                                Rp {{ number_format($transaksi->total, 0, ',', '.') }}
                            </div>
                            <small class="badge bg-{{ $transaksi->status == 'selesai' ? 'success' : 'danger' }}">
                                {{ ucfirst($transaksi->status) }}
                            </small>
                        </div>
                    </div>
                @empty
                    <p>Tidak ada transaksi terbaru.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>

<!-- Info Cards -->
<div class="row g-4 mt-2">
    <div class="col-md-12">
        <div class="card">
            <div class="card-body text-center py-5">
                <i class="fas fa-store" style="font-size: 60px; color: #667eea; margin-bottom: 20px;"></i>
                <h4>Selamat Datang di Dashboard Admin Toko Jajan!</h4>
                <p class="text-muted mb-0">Kelola produk, kategori, dan transaksi dengan mudah.</p>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    // Data untuk chart (dikirim dari controller)
    const chartData = @json($chartData);

    const ctx = document.getElementById('chartStok').getContext('2d');
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: chartData.map(item => item.nama),
            datasets: [{
                label: 'Jumlah Stok',
                data: chartData.map(item => item.stok),
                backgroundColor: 'rgba(102, 126, 234, 0.8)',
                borderColor: 'rgba(102, 126, 234, 1)',
                borderWidth: 2,
                borderRadius: 8,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: true,
            plugins: {
                legend: { display: false },
                tooltip: {
                    backgroundColor: 'rgba(0, 0, 0, 0.8)',
                    padding: 12,
                    borderRadius: 8,
                    callbacks: {
                        label: function(context) {
                            return 'Stok: ' + context.parsed.y + ' unit';
                        }
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: { precision: 0 },
                    grid: {
                        drawBorder: false,
                        color: 'rgba(0, 0, 0, 0.05)'
                    }
                },
                x: {
                    grid: { display: false },
                    ticks: {
                        maxRotation: 45,
                        minRotation: 45
                    }
                }
            }
        }
    });
</script>
@endpush
@endsection
