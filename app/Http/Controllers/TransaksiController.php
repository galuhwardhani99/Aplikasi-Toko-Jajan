<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transaksi;
use App\Models\Produk;
use App\Models\TransaksiDetail;

class TransaksiController extends Controller
{
    public function index()
    {
        $transaksis = Transaksi::where('user_id', auth()->id())
            ->latest()
            ->paginate(10);

        return view('kasir.transaksi.index', compact('transaksis'));
    }

    public function create()
    {
        $produks = Produk::all();
        return view('kasir.transaksi.create', compact('produks'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'produk_id' => 'required|array',
            'jumlah'    => 'required|array',
        ]);

        $total = 0;

        foreach ($request->produk_id as $index => $produkId) {
            $produk = Produk::findOrFail($produkId);
            $qty    = (int) $request->jumlah[$index];
            $total += $produk->harga * $qty;
        }

        $transaksi = Transaksi::create([
            'kode_transaksi' => 'TRX-' . time(),
            'user_id'        => auth()->id(),
            'total'          => $total,
            'status'         => 'selesai',
        ]);

        foreach ($request->produk_id as $index => $produkId) {
            $produk = Produk::findOrFail($produkId);
            $qty    = (int) $request->jumlah[$index];

            if ($produk->stok < $qty) {
                return back()->with('error', 'Stok "' . $produk->nama_produk . '" tidak cukup!');
            }

            $produk->stok -= $qty;
            $produk->save();

            TransaksiDetail::create([
                'transaksi_id' => $transaksi->id,
                'produk_id'    => $produkId,
                'harga'        => $produk->harga,
                'jumlah'       => $qty,
                'subtotal'     => $produk->harga * $qty,
            ]);
        }

        return redirect()->route('transaksi.index')
            ->with('success', 'Transaksi berhasil disimpan!');
    }

    public function show(Transaksi $transaksi)
    {
        if ($transaksi->user_id !== auth()->id()) {
            abort(403);
        }

        return view('kasir.transaksi.show', compact('transaksi'));
    }

    // ==============================
    // 🟥 BATALKAN TRANSAKSI
    // ==============================
    public function batal($id)
    {
        $transaksi = Transaksi::findOrFail($id);

        if ($transaksi->user_id !== auth()->id()) {
            abort(403);
        }

        // Kembalikan stok
        foreach ($transaksi->details as $detail) {
            $produk = Produk::find($detail->produk_id);
            if ($produk) {
                $produk->stok += $detail->jumlah;
                $produk->save();
            }
        }

        // Ubah status
        $transaksi->status = 'dibatalkan';
        $transaksi->save();

        return redirect()->route('transaksi.index')
            ->with('success', 'Transaksi berhasil dibatalkan.');
    }
}
