<table id="tabel-produk" class="table table-bordered table-striped">
    <thead class="table-dark">
        <tr>
            <th>No</th>
            <th>Nama Produk</th>
            <th>Kategori</th>
            <th>Stok</th>
            <th>Harga</th>
            <th>Aksi</th>
        </tr>
    </thead>

    <tbody>
        @forelse($produks as $produk)
            <tr>
                <td class="text-center"></td>
                <td>{{ $produk->nama_produk }}</td>
                <td>{{ $produk->kategori->kategori ?? '-' }}</td>
                <td>{{ $produk->stok }}</td>
                <td>Rp {{ number_format($produk->harga, 0, ',', '.') }}</td>
                <td>
                    <a href="{{ route('produk.edit', $produk->id) }}" class="btn btn-sm btn-warning">
                        <i class="fas fa-edit"></i> Edit
                    </a>

                    <!-- tombol buka modal hapus -->
                    <button 
                        class="btn btn-sm btn-danger"
                        data-bs-toggle="modal"
                        data-bs-target="#modalHapusProduk"
                        data-id="{{ $produk->id }}"
                        data-nama="{{ $produk->nama_produk }}">
                        <i class="fas fa-trash"></i> Hapus
                    </button>

                </td>
            </tr>
        @empty
            <tr>
                <td colspan="6" class="text-center">Belum ada produk.</td>
            </tr>
        @endforelse
    </tbody>
</table>


<!-- ===================================================== -->
<!-- Modal Hapus Produk -->
<!-- ===================================================== -->
<div class="modal fade" id="modalHapusProduk" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">

            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title">
                    <i class="fas fa-exclamation-triangle me-2"></i>Konfirmasi Hapus
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">
                <p>Apakah Anda yakin ingin menghapus produk berikut?</p>
                <h6 class="fw-bold text-danger" id="namaProdukHapus"></h6>
            </div>

            <div class="modal-footer">
                <form id="formHapusProduk" method="POST">
                    @csrf
                    @method('DELETE')

                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-danger">Hapus</button>
                </form>
            </div>

        </div>
    </div>
</div>


<!-- ===================================================== -->
<!-- Script: Isi Modal Hapus Produk -->
<!-- ===================================================== -->
<script>
document.getElementById('modalHapusProduk').addEventListener('show.bs.modal', function(event) {
    let button = event.relatedTarget;

    let id = button.getAttribute('data-id');
    let nama = button.getAttribute('data-nama');

    // Set nama produk ke modal
    document.getElementById('namaProdukHapus').textContent = nama;

    // Set action form
    let form = document.getElementById('formHapusProduk');
    form.action = "/produk/" + id;  // route resource: produk.destroy
});
</script>
