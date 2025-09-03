@extends('adminlte::page')

@section('title', 'Tambah Layanan')

@section('content_header')
    <h1>Tambah Layanan Baru</h1>
@stop

@section('content')
    <div class="card">
        <div class="card-body">
            <form action="{{ route('layanan.store') }}" method="POST">
                @csrf
                <div class="form-group">
                    <label for="nama">Nama Layanan</label>
                    <input type="text" name="nama" class="form-control" value="{{ old('nama') }}" required>
                </div>

                <div class="form-group">
                    <label for="harga_kg">Harga per Kg</label>
                    <input type="number" name="harga_kg" class="form-control" value="{{ old('harga_kg') }}" required>
                </div>

                <div class="form-group">
                    <label for="waktu_selesai">Waktu Selesai</label>
                    <input type="text" name="waktu_selesai" class="form-control" value="{{ old('waktu_selesai') }}" required>
                </div>

                <button type="submit" class="btn btn-primary">Simpan</button>
                <a href="{{ route('layanan.index') }}" class="btn btn-secondary">Batal</a>
            </form>
        </div>
    </div>
@stop
