<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Produk;
use App\Models\Kategori;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\ProdukExport;
use PDF;

class ProdukController extends Controller
{
    /**
     * Tampilkan daftar produk dengan pencarian biasa (pagination)
     */
      public function index(Request $request)
    {
        $query = Produk::with('kategori');

        if ($request->has('search') && $request->search != '') {
            $query->where('nama_produk', 'LIKE', $request->search . '%');
        }

        $produks = $query->latest()->get();

        return view('admin.produk.index', compact('produks'));
    }

    public function search(Request $request)
    {
        $search = $request->get('query');

        $produks = Produk::with('kategori')
            ->where('nama_produk', 'LIKE', $search . '%')
            ->limit(5)
            ->get();

        return response()->json($produks);
    }


    public function create()
    {
        $kategoris = Kategori::all();
        return view('admin.produk.create', compact('kategoris'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_produk'        => 'required|string|max:255',
            'stok'               => 'required|integer|min:0',
            'harga'              => 'required|numeric|min:0',
            'kategori_id'        => 'required|exists:kategoris,id',
        ]);

        Produk::create($request->all());

        return redirect()->route('produk.index')->with('success', 'Produk berhasil ditambahkan.');
    }

    public function edit(Produk $produk)
    {
        $kategoris = Kategori::all();
        return view('admin.produk.edit', compact('produk', 'kategoris'));
    }

    public function update(Request $request, Produk $produk)
    {
        $request->validate([
            'nama_produk'        => 'required|string|max:255',
            'stok'               => 'required|integer|min:0',
            'harga'              => 'required|numeric|min:0',
            'kategori_id'        => 'required|exists:kategoris,id',
        ]);

        $produk->update($request->all());

        return redirect()->route('produk.index')->with('success', 'Produk berhasil diperbarui.');
    }

    public function destroy(Produk $produk)
    {
        $produk->delete();
        return redirect()->route('produk.index')->with('success', 'Produk berhasil dihapus.');
    }

    public function exportPDF()
    {
        $produks = Produk::with('kategori')->get();
        $pdf = PDF::loadView('admin.produk.pdf', compact('produks'));
        return $pdf->download('produk.pdf');
    }

    public function exportExcel()
    {
        return Excel::download(new ProdukExport, 'produk.xlsx');
    }
}
