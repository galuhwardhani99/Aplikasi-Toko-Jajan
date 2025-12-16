@extends('layouts.app')

@section('title', 'Riwayat Transaksi')
@section('page-title', 'Riwayat Transaksi')

@section('content')
<div class="card">
    <div class="card-header">
        <h5 class="mb-0"><i class="fas fa-history me-2"></i> Riwayat Transaksi</h5>
    </div>

    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Kode Transaksi</th>
                        <th>Tanggal</th>
                        <th>Kasir</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($transaksis as $index => $t)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $t->kode_transaksi }}</td>
                            <td>{{ $t->created_at->setTimezone('Asia/Jakarta')->format('d M Y H:i') }}</td>
                            <td>{{ $t->user->name }}</td>
                            <td>Rp {{ number_format($t->total, 0, ',', '.') }}</td>
                            <td>
                                <span class="badge 
                                    @if($t->status === 'selesai') bg-success 
                                    @elseif($t->status === 'batal') bg-danger 
                                    @else bg-secondary @endif">
                                    {{ ucfirst($t->status) }}
                                </span>
                            </td>
                            <td>
                                <a href="{{ route('admin.transaksi.show', $t->id) }}" class="btn btn-sm btn-info">
                                    <i class="fas fa-eye"></i> Detail
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-4">
                                <i class="fas fa-clipboard-list fa-2x text-muted"></i>
                                <p class="text-muted mt-2">Belum ada transaksi</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $transaksis->links() }}
    </div>
</div>
@endsection
