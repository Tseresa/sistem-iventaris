<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Barang;
use App\Models\transaksi;
use App\Exports\StokBarangExport;
use App\Exports\TransaksiExport;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;

class LaporanController extends Controller
{
    //
    public function index()
    {
        $totalBarang    = Barang::count();
        $totalStok      = Barang::sum('stok');
        $totalTransaksi = Transaksi::count();
        $totalMasuk     = Transaksi::where('tipe', 'masuk')->sum('jumlah');
        $totalKeluar    = Transaksi::where('tipe', 'keluar')->sum('jumlah');

        return view('laporan.index', compact(
            'totalBarang',
            'totalStok',
            'totalTransaksi',
            'totalMasuk',
            'totalKeluar'
        ));
    }
    //
     public function exportStokPdf()
    {
        $barangs = Barang::with('kategori')->get();
        $pdf = Pdf::loadView('laporan.stok-pdf', compact('barangs'));
        $pdf->setPaper('A4', 'landscape');
        return $pdf->download('laporan-stok-' . date('Y-m-d') . '.pdf');
    }
    //
    public function exportStokExcel()
    {
        return Excel::download(
            new StokBarangExport,
            'laporan-stok-' . date('Y-m-d') . '.xlsx'
        );
    }
    //
    public function exportTransaksiPdf()
    {
        $transaksis = Transaksi::with(['barang', 'supplier'])->latest()->get();
        $pdf = Pdf::loadView('laporan.transaksi-pdf', compact('transaksis'));
        $pdf->setPaper('A4', 'landscape');
        return $pdf->download('laporan-transaksi-' . date('Y-m-d') . '.pdf');
    }
    //
    public function exportTransaksiExcel()
    {
        return Excel::download(
            new TransaksiExport,
            'laporan-transaksi-' . date('Y-m-d') . '.xlsx'
        );
    }
}
