<?php

namespace App\Http\Controllers;

use App\Models\Pelanggan;
use App\Models\Layanan;
use App\Models\Transaksi;
use Illuminate\Http\Request;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $totalPelanggan = Pelanggan::count();
        $totalLayanan = Layanan::count();
        $totalTransaksi = Transaksi::count();
        $totalPendapatan = Transaksi::sum('total_biaya');

        // Hitung berdasarkan status
        $transaksiMasuk = Transaksi::where('status', 'Masuk')->count();
        $transaksiProses = Transaksi::where('status', 'Proses')->count();
        $transaksiSelesai = Transaksi::where('status', 'Selesai')->count();
        $transaksiDiambil = Transaksi::where('status', 'Diambil')->count();

        // Ambil 5 transaksi terbaru
        $latestTransaksi = Transaksi::with('pelanggan')->latest()->take(5)->get();

        // === Data Grafik Transaksi Bulanan ===
        $months = collect(range(1, 12))->map(function ($month) {
            return Carbon::create()->month($month)->format('M');
        });

        $transaksiPerBulan = collect(range(1, 12))->map(function ($month) {
            return Transaksi::whereMonth('created_at', $month)->count();
        });

        return view('dashboard', compact(
            'totalPelanggan',
            'totalLayanan',
            'totalTransaksi',
            'totalPendapatan',
            'transaksiMasuk',
            'transaksiProses',
            'transaksiSelesai',
            'transaksiDiambil',
            'latestTransaksi'
        ))->with([
            'chartLabels' => $months,
            'chartData' => $transaksiPerBulan,
        ]);
    }
}
