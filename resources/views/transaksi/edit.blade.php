@extends('adminlte::page')

@section('title', 'Edit Transaksi')

@section('content_header')
    <h1>Edit Transaksi</h1>
@stop
@section('js')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const beratInput = document.getElementById('berat');
    const layananSelect = document.getElementById('layanan_id');
    const totalInput = document.getElementById('total_biaya');
    const diskonInput = document.getElementById('diskon');
    const totalAkhirInput = document.getElementById('total_setelah_diskon');

    layananSelect.addEventListener('change', hitungTotal);
    beratInput.addEventListener('input', hitungTotal);

    function hitungTotal() {
        let harga = layananSelect.options[layananSelect.selectedIndex]?.dataset.harga || 0;
        let berat = parseFloat(beratInput.value) || 0;
        let total = harga * berat;
        let diskon = 0;

        if (berat >= 10) {
            diskon = 0.1 * total;
        }

        let totalAkhir = total - diskon;

        totalInput.value = total;
        diskonInput.value = diskon;
        totalAkhirInput.value = totalAkhir;
    }

    hitungTotal(); // hitung otomatis saat load edit
});
</script>

@section('content')
<div class="card">
    <div class="card-body">
        <form action="{{ route('transaksi.update', $transaksi->id) }}" method="POST">
            @csrf
            @method('PUT')

            {{-- Pilih Pelanggan --}}
            <div class="form-group">
                <label for="pelanggan_id">Pelanggan</label>
                <select name="pelanggan_id" class="form-control" required>
                    @foreach($pelanggans as $pelanggan)
                        <option value="{{ $pelanggan->id }}" {{ $pelanggan->id == $transaksi->pelanggan_id ? 'selected' : '' }}>
                            {{ $pelanggan->nama }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- Pilih Layanan --}}
            <div class="form-group">
                <label for="layanan_id">Layanan</label>
                <select name="layanan_id" id="layanan_id" class="form-control" required>
                    @foreach($layanans as $layanan)
                        <option value="{{ $layanan->id }}" data-harga="{{ $layanan->harga_kg }}" 
                            {{ $layanan->id == $transaksi->layanan_id ? 'selected' : '' }}>
                            {{ $layanan->nama }} - Rp {{ number_format($layanan->harga_kg,0,',','.') }}/Kg
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- Berat Cucian --}}
            <div class="form-group">
                <label for="berat">Berat Cucian (Kg)</label>
                <input type="number" name="berat" id="berat" value="{{ $transaksi->berat }}" class="form-control" required>
            </div>

            {{-- Total Biaya --}}
            <div class="form-group">
                <label for="total_biaya">Total Biaya</label>
                <input type="text" id="total_biaya" name="total_biaya" value="{{ $transaksi->total_biaya }}" class="form-control" readonly>
            </div>

            {{-- Diskon --}}
            <div class="form-group">
                <label for="diskon">Diskon</label>
                <input type="text" id="diskon" name="diskon" value="{{ $transaksi->diskon }}" class="form-control" readonly>
            </div>

            {{-- Total Setelah Diskon --}}
            <div class="form-group">
                <label for="total_setelah_diskon">Total Setelah Diskon</label>
                <input type="text" id="total_setelah_diskon" name="total_setelah_diskon" value="{{ $transaksi->total_setelah_diskon }}" class="form-control" readonly>
            </div>

            {{-- Status --}}
            <div class="form-group">
                <label for="status">Status</label>
                <select name="status" class="form-control" required>
                    <option value="Masuk" {{ $transaksi->status == 'Masuk' ? 'selected' : '' }}>Masuk</option>
                    <option value="Proses" {{ $transaksi->status == 'Proses' ? 'selected' : '' }}>Proses</option>
                    <option value="Selesai" {{ $transaksi->status == 'Selesai' ? 'selected' : '' }}>Selesai</option>
                    <option value="Diambil" {{ $transaksi->status == 'Diambil' ? 'selected' : '' }}>Diambil</option>
                </select>
            </div>

            <button type="submit" class="btn btn-primary">Update</button>
            <a href="{{ route('transaksi.index') }}" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>


@stop
