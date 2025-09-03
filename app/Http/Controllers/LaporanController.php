<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transaksi;
use Barryvdh\DomPDF\Facade\Pdf;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $query = Transaksi::with(['pelanggan', 'layanan'])->orderBy('created_at', 'desc');

        if ($request->filled('tanggal_awal') && $request->filled('tanggal_akhir')) {
            $query->whereBetween('created_at', [
                $request->tanggal_awal . ' 00:00:00',
                $request->tanggal_akhir . ' 23:59:59'
            ]);
        }

        $transaksis = $query->get();

        return view('laporan.index', compact('transaksis'));
    }

    public function cetak(Request $request)
    {
        $query = Transaksi::with(['pelanggan', 'layanan'])->orderBy('created_at', 'desc');

        if ($request->filled('tanggal_awal') && $request->filled('tanggal_akhir')) {
            $query->whereBetween('created_at', [
                $request->tanggal_awal . ' 00:00:00',
                $request->tanggal_akhir . ' 23:59:59'
            ]);
        }

        $transaksis = $query->get();

        $pdf = Pdf::loadView('laporan.cetak', compact('transaksis'));
        return $pdf->download('laporan_transaksi.pdf');
    }
}
