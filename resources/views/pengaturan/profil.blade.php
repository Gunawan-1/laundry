@extends('adminlte::page')

@section('title', 'Profil Website')

@section('content_header')
    <h1>Profil Website</h1>
@stop

@section('content')

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <form method="POST" action="{{ route('profil.website.update') }}" enctype="multipart/form-data">
        @csrf

        <div class="form-group">
            <label>Nama Website</label>
            <input type="text" name="nama" class="form-control" value="{{ old('nama', $profil->nama ?? '') }}" required>
        </div>

        <div class="form-group">
            <label>Alamat</label>
            <input type="text" name="alamat" class="form-control" value="{{ old('alamat', $profil->alamat ?? '') }}" required>
        </div>

        <div class="form-group">
            <label>Email Kontak</label>
            <input type="email" name="email" class="form-control" value="{{ old('email', $profil->email ?? '') }}" required>
        </div>

        <div class="form-group">
            <label>Deskripsi</label>
            <textarea name="deskripsi" class="form-control" rows="4" required>{{ old('deskripsi', $profil->deskripsi ?? '') }}</textarea>
        </div>

        <div class="form-group">
            <label>Logo Website (Opsional)</label><br>
            @if (!empty($profil->logo))
                <img src="{{ asset('storage/' . $profil->logo) }}" alt="Logo" height="100"><br><br>
            @endif
            <input type="file" name="logo" class="form-control-file">
        </div>

        <button type="submit" class="btn btn-primary">Simpan</button>
    </form>
@stop
