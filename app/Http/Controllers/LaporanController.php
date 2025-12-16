<?php

namespace App\Http\Controllers;

use App\Models\Transaksi;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $startDate = $request->start_date ?? date('Y-m-01');
        $endDate = $request->end_date ?? date('Y-m-d');
        
        $transaksis = Transaksi::with(['user', 'details.produk'])
            ->whereBetween('created_at', [$startDate . ' 00:00:00', $endDate . ' 23:59:59'])
            ->where('status', 'selesai')
            ->latest()
            ->get();
        
        $totalPendapatan = $transaksis->sum('total');
        $totalTransaksi = $transaksis->count();
        
        return view('admin.laporan.index', compact(
            'transaksis', 
            'totalPendapatan', 
            'totalTransaksi',
            'startDate',
            'endDate'
        ));
    }
    
    public function exportPDF(Request $request)
    {
        $startDate = $request->start_date ?? date('Y-m-01');
        $endDate = $request->end_date ?? date('Y-m-d');
        
        $transaksis = Transaksi::with(['user', 'details.produk'])
            ->whereBetween('created_at', [$startDate . ' 00:00:00', $endDate . ' 23:59:59'])
            ->where('status', 'selesai')
            ->latest()
            ->get();
        
        $totalPendapatan = $transaksis->sum('total');
        $totalTransaksi = $transaksis->count();
        
        $pdf = Pdf::loadView('admin.laporan.pdf', compact(
            'transaksis',
            'totalPendapatan',
            'totalTransaksi',
            'startDate',
            'endDate'
        ));
        
        return $pdf->download('laporan-keuangan-' . $startDate . '-' . $endDate . '.pdf');
    }
    
    public function exportExcel(Request $request)
    {
        $startDate = $request->start_date ?? date('Y-m-01');
        $endDate = $request->end_date ?? date('Y-m-d');
        
        $transaksis = Transaksi::with(['user', 'details.produk'])
            ->whereBetween('created_at', [$startDate . ' 00:00:00', $endDate . ' 23:59:59'])
            ->where('status', 'selesai')
            ->latest()
            ->get();
        
        $filename = 'laporan-keuangan-' . $startDate . '-' . $endDate . '.csv';
        
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"$filename\"",
        ];

        $callback = function() use ($transaksis) {
            $file = fopen('php://output', 'w');
            fputcsv($file, ['No', 'Kode Transaksi', 'Tanggal', 'Kasir', 'Total', 'Status']);

            $no = 1;
            foreach ($transaksis as $transaksi) {
                fputcsv($file, [
                    $no++,
                    $transaksi->kode_transaksi,
                    $transaksi->created_at->format('d/m/Y H:i'),
                    $transaksi->user->nama,
                    'Rp ' . number_format($transaksi->total, 0, ',', '.'),
                    ucfirst($transaksi->status)
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}