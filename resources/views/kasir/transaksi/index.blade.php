@extends('layouts.app')

@section('title', 'Riwayat Transaksi')
@section('page-title', 'Riwayat Transaksi')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">
            <i class="fas fa-history me-2"></i>Riwayat Transaksi
        </h5>
        <a href="{{ route('transaksi.create') }}" class="btn btn-primary btn-sm">
            <i class="fas fa-plus me-1"></i>Transaksi Baru
        </a>
    </div>

    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th width="5%">No</th>
                        <th width="15%">Kode Transaksi</th>
                        <th width="15%">Tanggal (WIB)</th>
                        <th width="15%">Kasir</th>
                        <th width="20%">Total</th>
                        <th width="15%">Status</th>
                        <th width="15%" class="text-center">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($transaksis as $index => $transaksi)
                        <tr>
                            <td>{{ $index + 1 }}</td>

                            <td>
                                <span class="badge bg-primary">
                                    {{ $transaksi->kode_transaksi }}
                                </span>
                            </td>

                            {{-- ⏰ WAKTU WIB --}}
                            <td>
                                {{ $transaksi->created_at
                                    ->timezone('Asia/Jakarta')
                                    ->format('d/m/Y H:i') }}
                                <small class="text-muted">WIB</small>
                            </td>

                            <td>{{ $transaksi->user->nama }}</td>

                            <td>
                                <span class="fw-bold text-success">
                                    Rp {{ number_format($transaksi->total, 0, ',', '.') }}
                                </span>
                            </td>

                            <td>
                                <span class="badge bg-{{ $transaksi->status == 'selesai' ? 'success' : 'danger' }}">
                                    {{ ucfirst($transaksi->status) }}
                                </span>
                            </td>

                            <td class="text-center">
                                <div class="btn-group btn-group-sm">

                                    {{-- Detail --}}
                                    <a href="{{ route('transaksi.show', $transaksi) }}" class="btn btn-info">
                                        <i class="fas fa-eye"></i>
                                    </a>

                                    {{-- Batalkan (hanya jika selesai) --}}
                                    @if($transaksi->status == 'selesai')
                                        <button class="btn btn-danger"
                                                data-bs-toggle="modal"
                                                data-bs-target="#modalCancel-{{ $transaksi->id }}">
                                            <i class="fas fa-ban"></i>
                                        </button>
                                    @endif
                                </div>
                            </td>
                        </tr>

                        {{-- MODAL KONFIRMASI --}}
                        <div class="modal fade" id="modalCancel-{{ $transaksi->id }}" tabindex="-1">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content">

                                    <div class="modal-header">
                                        <h5 class="modal-title">Konfirmasi Pembatalan</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>

                                    <div class="modal-body">
                                        <p class="mb-0">
                                            Yakin ingin membatalkan transaksi
                                            <strong>{{ $transaksi->kode_transaksi }}</strong>?
                                        </p>
                                    </div>

                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                                            Tidak
                                        </button>

                                        <form action="{{ route('transaksi.cancel', $transaksi) }}" method="POST">
                                            @csrf
                                            <button type="submit" class="btn btn-danger">
                                                Ya, Batalkan
                                            </button>
                                        </form>
                                    </div>

                                </div>
                            </div>
                        </div>
                        {{-- END MODAL --}}

                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-4">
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
@endsection
