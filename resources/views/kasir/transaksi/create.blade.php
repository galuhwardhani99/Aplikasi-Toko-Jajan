@extends('layouts.app')

@section('title', 'Tambah Transaksi')
@section('page-title', 'Tambah Transaksi Baru')

@section('content')
<div class="card">
    <div class="card-header">
        <h5 class="mb-0"><i class="fas fa-cash-register me-2"></i>Tambah Transaksi Baru</h5>
    </div>
    <div class="card-body">
        <form action="{{ route('transaksi.store') }}" method="POST" id="transaksiForm">
            @csrf
            
            <div class="row mb-4">
                <div class="col-md-12">
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle me-2"></i>
                        Pilih produk dan masukkan jumlah pembelian. Klik <strong>Tambah Produk</strong> untuk menambah item.
                    </div>
                </div>
            </div>

            {{-- ============= PRODUK ============= --}}
            <div id="produkContainer">
                <div class="produk-item mb-3">
                    <div class="row align-items-end">
                        <div class="col-md-5">
                            <label class="form-label fw-semibold">Produk</label>
                            <select class="form-select produk-select" name="produk_id[]" required>
                                <option value="">Pilih Produk</option>
                                @foreach($produks as $produk)
                                    <option value="{{ $produk->id }}"
                                            data-harga="{{ $produk->harga }}"
                                            data-stok="{{ $produk->stok }}">
                                        {{ $produk->nama_produk }} - {{ $produk->kategori->kategori }} (Stok: {{ $produk->stok }})
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-2">
                            <label class="form-label fw-semibold">Jumlah</label>
                            <input type="number" class="form-control jumlah-input" name="jumlah[]" min="1" value="1" required>
                        </div>

                        <div class="col-md-3">
                            <label class="form-label fw-semibold">Subtotal</label>
                            <input type="text" class="form-control subtotal-display" readonly value="Rp 0">
                        </div>

                        <div class="col-md-2">
                            <button type="button" class="btn btn-danger w-100 remove-produk" disabled>
                                <i class="fas fa-trash"></i> Hapus
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            {{-- TAMBAH PRODUK --}}
            <div class="row mb-4 mt-3">
                <div class="col-md-12">
                    <button type="button" class="btn btn-success" id="addProduk">
                        <i class="fas fa-plus me-1"></i>Tambah Produk
                    </button>
                </div>
            </div>

            {{-- TOTAL --}}
            <div class="row">
                <div class="col-md-12">
                    <div class="card bg-light">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <h4 class="mb-0">Total Pembayaran:</h4>
                                <h3 class="mb-0 text-success" id="totalBayar">Rp 0</h3>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- TOMBOL --}}
            <div class="d-flex justify-content-between align-items-center pt-3 border-top mt-4">

                <a href="{{ route('transaksi.index') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left me-1"></i> Kembali
                </a>

                <button type="submit" class="btn btn-primary btn-lg">
                    <i class="fas fa-save me-1"></i> Proses Transaksi
                </button>
            </div>
        </form>
    </div>
</div>

{{-- MODAL STOK --}}
<div class="modal fade" id="stokModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title">
                    <i class="fas fa-exclamation-triangle me-2"></i>Stok Tidak Cukup
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body fs-5" id="stokModalMessage">Pesan stok.</div>
            <div class="modal-footer">
                <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Mengerti</button>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
let produkCount = 1;

function showStokModal(message) {
    document.getElementById('stokModalMessage').textContent = message;
    new bootstrap.Modal('#stokModal').show();
}

function formatRupiah(angka) {
    return 'Rp ' + angka.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
}

function calculateSubtotal(item) {
    const select = item.querySelector('.produk-select');
    const jumlah = item.querySelector('.jumlah-input').value;
    const selectedOption = select.options[select.selectedIndex];

    if (selectedOption.value) {
        const harga = parseFloat(selectedOption.dataset.harga);
        const stok = parseInt(selectedOption.dataset.stok);
        const jumlahInt = parseInt(jumlah);

        if (jumlahInt > stok) {
            showStokModal("Jumlah melebihi stok! Stok tersedia: " + stok);
            item.querySelector('.jumlah-input').value = stok;
            return calculateSubtotal(item);
        }

        const subtotal = harga * jumlahInt;
        item.querySelector('.subtotal-display').value = formatRupiah(subtotal);
    }

    calculateTotal();
}

function calculateTotal() {
    let total = 0;
    document.querySelectorAll('.produk-item').forEach(item => {
        const select = item.querySelector('.produk-select');
        const jumlah = item.querySelector('.jumlah-input').value;
        const selectedOption = select.options[select.selectedIndex];

        if (selectedOption.value) {
            const harga = parseFloat(selectedOption.dataset.harga);
            total += harga * parseInt(jumlah);
        }
    });

    document.getElementById('totalBayar').textContent = formatRupiah(total);
}

document.getElementById('addProduk').addEventListener('click', function() {
    produkCount++;
    const container = document.getElementById('produkContainer');
    const newItem = document.querySelector('.produk-item').cloneNode(true);

    newItem.querySelector('.produk-select').value = '';
    newItem.querySelector('.jumlah-input').value = 1;
    newItem.querySelector('.subtotal-display').value = 'Rp 0';
    newItem.querySelector('.remove-produk').disabled = false;

    container.appendChild(newItem);
    attachEvents(newItem);
    updateRemoveButtons();
});

function attachEvents(item) {
    item.querySelector('.produk-select').addEventListener('change', function() {
        calculateSubtotal(item);
    });

    item.querySelector('.jumlah-input').addEventListener('input', function() {
        calculateSubtotal(item);
    });

    item.querySelector('.remove-produk').addEventListener('click', function() {
        if (document.querySelectorAll('.produk-item').length > 1) {
            item.remove();
            produkCount--;
            calculateTotal();
            updateRemoveButtons();
        }
    });
}

function updateRemoveButtons() {
    const items = document.querySelectorAll('.produk-item');
    items.forEach(item => {
        item.querySelector('.remove-produk').disabled = items.length === 1;
    });
}

document.querySelectorAll('.produk-item').forEach(item => {
    attachEvents(item);
});
</script>
@endpush
@endsection
