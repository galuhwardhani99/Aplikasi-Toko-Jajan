@extends('layouts.app')

@section('title', 'Daftar Produk')
@section('page-title', 'Daftar Produk')

@section('content')
<div class="container">
    <h3 class="mb-4">Daftar Produk</h3>

    <a href="{{ route('produk.create') }}" class="btn btn-primary mb-3">
        <i class="fas fa-plus"></i> Tambah Produk
    </a>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div id="table-container">
        @include('admin.produk.table', ['produks' => $produks])
    </div>
</div>

<style>
    #search-result {
        z-index: 1050;
        max-height: 200px;
        overflow-y: auto;
    }
     /* ✅ RAPATKAN TOMBOL TAMBAH PRODUK KE SHOW ENTRIES */
    a.btn.btn-primary {
        margin-bottom: 8px !important;
    }

    /* ✅ RAPATKAN SHOW ENTRIES KE ATAS */
    div.dataTables_length {
        margin-top: 8px;
    }
</style>
@endsection
