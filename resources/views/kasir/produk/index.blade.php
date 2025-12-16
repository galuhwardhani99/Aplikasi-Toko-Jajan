@extends('layouts.app')

@section('title', 'Data Produk')
@section('page-title', 'Data Produk')

@section('content')
<div class="card">
    <div class="card-header">
        <h5 class="mb-0"><i class="fas fa-boxes me-2"></i>Data Produk (Read Only)</h5>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th width="5%">No</th>
                        <th width="30%">Nama Produk</th>
                        <th width="20%">Kategori</th>
                        <th width="20%">Stok</th>
                        <th width="25%">Harga</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($produks as $index => $produk)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="me-2" style="width: 40px; height: 40px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border-radius: 8px; display: flex; align-items: center; justify-content: center; color: white; font-weight: bold;">
                                        {{ strtoupper(substr($produk->nama_produk, 0, 1)) }}
                                    </div>
                                    <span class="fw-semibold">{{ $produk->nama_produk }}</span>
                                </div>
                            </td>
                            <td>
                                <span class="badge" style="background: #f1f5f9; color: #64748b; padding: 6px 12px; border-radius: 6px;">
                                    {{ $produk->kategori->kategori }}
                                </span>
                            </td>
                            <td>
                                @if($produk->stok < 10)
                                    <span class="badge bg-danger">{{ $produk->stok }} unit</span>
                                @elseif($produk->stok < 50)
                                    <span class="badge bg-warning text-dark">{{ $produk->stok }} unit</span>
                                @else
                                    <span class="badge bg-success">{{ $produk->stok }} unit</span>
                                @endif
                            </td>
                            <td><span class="fw-semibold text-success">Rp {{ number_format($produk->harga, 0, ',', '.') }}</span></td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-4">
                                <i class="fas fa-box-open fa-3x text-muted mb-3"></i>
                                <p class="text-muted">Belum ada data produk</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="alert alert-info mt-3">
    <i class="fas fa-info-circle me-2"></i>
    Anda hanya dapat melihat data produk. Untuk mengelola produk, hubungi Admin.
</div>
@endsection