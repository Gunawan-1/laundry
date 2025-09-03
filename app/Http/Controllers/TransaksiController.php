<?php

namespace App\Http\Controllers;

use App\Models\Transaksi;
use App\Models\Pelanggan;
use App\Models\Layanan;
use Illuminate\Http\Request;

class TransaksiController extends Controller
{
    public function index()
    {
        $transaksis = Transaksi::with(['pelanggan', 'layanan'])->latest()->paginate(10);
        return view('transaksi.index', compact('transaksis'));
    }

    public function create()
    {
        $pelanggans = Pelanggan::all();
        $layanans   = Layanan::all();
        return view('transaksi.create', compact('pelanggans', 'layanans'));
    }

    public function store(Request $request)
{
    $request->validate([
        'pelanggan_id' => 'required',
        'layanan_id'   => 'required',
        'berat'        => 'required|numeric|min:1',
    ]);

    $layanan = Layanan::findOrFail($request->layanan_id);
    $total = $request->berat * $layanan->harga_kg;


    // Hitung diskon
    $diskon = 0;
    if ($request->berat >= 10) {
        $diskon = 0.1 * $total; // 10%
    }

    $total_setelah_diskon = $total - $diskon;

    Transaksi::create([
        'pelanggan_id' => $request->pelanggan_id,
        'layanan_id'   => $request->layanan_id,
        'berat'        => $request->berat,
        'total_biaya'  => $total,
        'diskon'       => $diskon,
        'total_setelah_diskon' => $total_setelah_diskon,
        'status'       => 'Masuk',
    ]);

    return redirect()->route('transaksi.index')->with('success', 'Transaksi berhasil ditambahkan!');
}


    public function edit(Transaksi $transaksi)
    {
        $pelanggans = Pelanggan::all();
        $layanans   = Layanan::all();
        return view('transaksi.edit', compact('transaksi', 'pelanggans', 'layanans'));
    }

    public function update(Request $request, Transaksi $transaksi)
    {
        $request->validate([
            'pelanggan_id' => 'required|exists:pelanggans,id',
            'layanan_id'   => 'required|exists:layanans,id',
            'berat'        => 'required|numeric|min:0.1',
            'status'       => 'required|in:Masuk,Proses,Selesai,Diambil',
        ]);

        $layanan = Layanan::findOrFail($request->layanan_id);
        $totalBiaya = $layanan->harga_kg * $request->berat;

        $transaksi->update([
            'pelanggan_id' => $request->pelanggan_id,
            'layanan_id'   => $request->layanan_id,
            'berat'        => $request->berat,
            'total_biaya'  => $totalBiaya,
            'status'       => $request->status,
        ]);

        return redirect()->route('transaksi.index')->with('success', 'Transaksi berhasil diperbarui.');
    }

    public function destroy(Transaksi $transaksi)
    {
        $transaksi->delete();
        return redirect()->route('transaksi.index')->with('success', 'Transaksi berhasil dihapus.');
    }
}
