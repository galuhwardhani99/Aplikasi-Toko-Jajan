<?php

namespace App\Http\Controllers;

use App\Models\Transaksi;

class AdminTransaksiController extends Controller
{
    public function index()
    {
        $transaksis = Transaksi::with('user')
            ->latest()
            ->paginate(10);

        // kirim $transaksis ke view
        return view('admin.transaksi.index', compact('transaksis'));
    }

    public function show(Transaksi $transaksi)
    {
        $transaksi->load('details.produk', 'user');

        return view('admin.transaksi.show', compact('transaksi'));
    }
}
