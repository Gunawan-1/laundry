@extends('adminlte::page')

@section('title', 'Detail Pelanggan')

@section('content_header')
    <h1>Detail Pelanggan</h1>
@stop

@section('content')
   {{-- Informasi Utama --}}
<div class="card mb-4">
    <div class="card-header">
        <h5 class="mb-0">Informasi Pelanggan</h5>
    </div>
    <div class="card-body">
        <div class="row">
            {{-- Kolom Foto --}}
            <div class="col-md-3 text-center">
                <img src="{{ $pelanggan->foto ? asset('storage/' . $pelanggan->foto) : asset('images/default-user.png') }}"
                     alt="Foto Pelanggan"
                     class="img-thumbnail rounded"
                     style="width: 150px; height: 150px; object-fit: cover;">
            </div>

            {{-- Kolom Informasi --}}
            <div class="col-md-9">
                <table class="table table-borderless mb-0">
                    <tr>
                        <th>Nama</th>
                        <td>: {{ $pelanggan->nama }}</td>
                    </tr>
                    <tr>
                        <th>Alamat</th>
                        <td>: {{ $pelanggan->alamat }}</td>
                    </tr>
                    <tr>
                        <th>No. Telepon</th>
                        <td>: {{ $pelanggan->nomor_telepon }}</td>
                    </tr>
                    <tr>
                        <th>Terdaftar</th>
                        <td>: {{ $pelanggan->created_at->format('d M Y, H:i') }}</td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
</div>


    {{-- Layanan yang Dipilih --}}
    <div class="card mb-4">
        <div class="card-header">
            <h5 class="mb-0">Layanan yang Dipilih</h5>
        </div>
        <div class="card-body">
            @if ($pelanggan->layanans && $pelanggan->layanans->count())
                <ul class="list-group">
                    @foreach ($pelanggan->layanans as $layanan)
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            {{ $layanan->nama }}
                            <span class="badge bg-primary">{{ $layanan->harga }} / {{ $layanan->satuan }}</span>
                        </li>
                    @endforeach
                </ul>
            @else
                <div class="alert alert-info mb-0 text-center">
                    Pelanggan ini belum memilih layanan.
                </div>
            @endif
        </div>
    </div>

    {{-- Riwayat Transaksi --}}
    <div class="card mb-4">
        <div class="card-header">
            <h5 class="mb-0">Riwayat Transaksi</h5>
        </div>
        <div class="card-body">
            @if ($pelanggan->transaksis && $pelanggan->transaksis->count())
                <div class="table-responsive">
                    <table class="table table-bordered table-sm">
                        <thead>
                            <tr>
                                <th>Tanggal</th>
                                <th>Layanan</th>
                                <th>Jumlah</th>
                                <th>Total</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($pelanggan->transaksis as $transaksi)
                                <tr>
                                    <td>{{ $transaksi->created_at->format('d-m-Y') }}</td>
                                    <td>{{ $transaksi->layanan->nama ?? '-' }}</td>
                                    <td>{{ $transaksi->jumlah }}</td>
                                    <td>Rp {{ number_format($transaksi->total, 0, ',', '.') }}</td>
                                    <td>
                                        <span class="badge bg-{{ $transaksi->status === 'selesai' ? 'success' : 'warning' }}">
                                            {{ ucfirst($transaksi->status) }}
                                        </span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="alert alert-info mb-0 text-center">
                    Belum ada transaksi.
                </div>
            @endif
        </div>
    </div>

    {{-- Tombol Kembali --}}
    <a href="{{ route('pelanggan.index') }}" class="btn btn-secondary">
        <i class="fas fa-arrow-left"></i> Kembali
    </a>
@stop
