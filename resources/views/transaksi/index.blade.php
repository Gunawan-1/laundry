@extends('adminlte::page')

@section('title', 'Manajemen Transaksi')

@section('content_header')
    <h1>Manajemen Transaksi</h1>
@stop

@section('content')
<div class="card">
    <div class="card-header">
        <a href="{{ route('transaksi.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> Tambah Transaksi
        </a>
    </div>
    <div class="card-body">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        @endif

        <table id="tabel-transaksi" class="table table-bordered table-hover">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Pelanggan</th>
                    <th>Layanan</th>
                    <th>Berat (Kg)</th>
                    <th>Total Biaya</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($transaksis as $trx)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $trx->pelanggan->nama ?? '-' }}</td>
                        <td>{{ $trx->layanan->nama ?? '-' }}</td>
                        <td>{{ $trx->berat }} Kg</td>
                        <td>Rp {{ number_format($trx->total_biaya, 0, ',', '.') }}</td>
                        <td>
                            <span class="badge badge-{{ 
                                $trx->status == 'Masuk' ? 'secondary' :
                                ($trx->status == 'Proses' ? 'warning' :
                                ($trx->status == 'Selesai' ? 'info' :
                                ($trx->status == 'Diambil' ? 'success' : 'dark')))
                            }}">
                                {{ $trx->status }}
                            </span>
                        </td>
                        <td>
                            <form action="{{ route('transaksi.destroy', $trx->id) }}" method="POST" onsubmit="return confirm('Yakin hapus?');">
                                <a href="{{ route('transaksi.edit', $trx->id) }}" class="btn btn-sm btn-warning">
                                    <i class="fas fa-edit"></i>
                                </a>
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-danger">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center text-danger">Belum ada transaksi.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@stop

@section('js')
    {{-- jQuery --}}
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    {{-- DataTables Core + Bootstrap4 Theme --}}
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap4.min.js"></script>

    {{-- DataTables Bootstrap CSS --}}
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap4.min.css">

    <script>
        $(document).ready(function() {
            $('#tabel-transaksi').DataTable({
                responsive: true,
                language: {
                    url: "//cdn.datatables.net/plug-ins/1.13.6/i18n/id.json"
                }
            });
        });
    </script>
@endsection
