<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Produk;
use App\Models\Kategori;
use App\Models\Transaksi;

class DashboardController extends Controller
{
    public function index()
    {
        $role = auth()->user()->usertype;

        if ($role === 'admin') {
            // Hitung statistik
            $totalProduk     = Produk::count();
            $totalKategori   = Kategori::count();
            $totalTransaksi  = Transaksi::count();
            $totalPendapatan = Transaksi::sum('total'); // kolom 'total' di tabel transaksis

            // Ambil 5 transaksi terbaru dengan relasi user
            $transaksiTerbaru = Transaksi::with('user')
                ->latest()
                ->take(5)
                ->get();

            // Ambil 10 produk stok terbanyak untuk chart
            $chartData = Produk::select('nama_produk as nama', 'stok')
                ->orderByDesc('stok')
                ->take(10)
                ->get();

            return view('admin.dashboard', compact(
                'totalProduk',
                'totalKategori',
                'totalTransaksi',
                'totalPendapatan',
                'transaksiTerbaru',
                'chartData'
            ));
        } elseif ($role === 'kasir') {

            $today = now()->toDateString();

            // Total transaksi hari ini
            $totalTransaksiHariIni = Transaksi::whereDate('created_at', $today)
                ->where('user_id', auth()->id())
                ->count();

            // Pendapatan hari ini
            $pendapatanHariIni = Transaksi::whereDate('created_at', $today)
                ->where('user_id', auth()->id())
                ->sum('total');

            // Produk stok rendah (misal <= 5)
            $produkStokRendah = Produk::where('stok', '<=', 5)->count();

            // Transaksi terbaru kasir tersebut
            $transaksiTerbaru = Transaksi::where('user_id', auth()->id())
                ->latest()
                ->take(5)
                ->get();

            return view('kasir.dashboard', compact(
                'totalTransaksiHariIni',
                'pendapatanHariIni',
                'produkStokRendah',
                'transaksiTerbaru'
            ));
        }

    }
}
