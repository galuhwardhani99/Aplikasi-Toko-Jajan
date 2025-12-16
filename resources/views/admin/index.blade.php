@extends('layouts.app')

@section('title', 'Data Produk')
@section('page-title', 'Data Produk')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0"><i class="fas fa-box me-2"></i>Data Produk</h5>
        <div>
            <div class="btn-group me-2">
                <a href="{{ route('produk.export.pdf') }}" class="btn btn-danger btn-sm" target="_blank">
                    <i class="fas fa-file-pdf me-1"></i>Export PDF
                </a>
                <a href="{{ route('produk.export.excel') }}" class="btn btn-success btn-sm">
                    <i class="fas fa-file-excel me-1"></i>Export Excel
                </a>
            </div>
            <a href="{{ route('produk.create') }}" class="btn btn-primary btn-sm">
                <i class="fas fa-plus me-1"></i>Tambah Produk
            </a>
        </div>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle" id="produkTable">
                <thead>
                    <tr>
                        <th width="5%">No</th>
                        <th width="25%">Nama Produk</th>
                        <th width="20%">Kategori</th>
                        <th width="15%">Stok</th>
                        <th width="20%">Harga</th>
                        <th width="15%" class="text-center">Aksi</th>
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
                                    <div>
                                        <div class="fw-semibold">{{ $produk->nama_produk }}</div>
                                    </div>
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
                            <td>
                                <span class="fw-semibold text-success">Rp {{ number_format($produk->harga, 0, ',', '.') }}</span>
                            </td>
                            <td class="text-center">
                                <div class="btn-group btn-group-sm">
                                    <a href="{{ route('produk.edit', $produk) }}" class="btn btn-warning">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form action="{{ route('produk.destroy', $produk) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus produk ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-4">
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

<div class="mt-3">
    <div class="alert alert-info">
        <i class="fas fa-info-circle me-2"></i>
        <strong>Total Produk:</strong> {{ $produks->count() }} produk
    </div>
</div>
@endsection