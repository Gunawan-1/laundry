@extends('adminlte::page')

@section('title', 'Laporan Transaksi')

@section('content_header')
    <h1>Laporan Transaksi</h1>
@stop

@section('content')
<div class="card">
    <div class="card-body">

        {{-- Filter & Tombol Cetak --}}
        <form method="GET" action="{{ route('laporan.index') }}" class="form-inline mb-3 no-print">
            <div class="form-group mr-2">
                <label>Tanggal Awal:</label>
                <input type="date" name="tanggal_awal" class="form-control ml-2" value="{{ request('tanggal_awal') }}">
            </div>
            <div class="form-group mr-2">
                <label>Tanggal Akhir:</label>
                <input type="date" name="tanggal_akhir" class="form-control ml-2" value="{{ request('tanggal_akhir') }}">
            </div>
            <button type="submit" class="btn btn-primary mr-2">Filter</button>
            <a href="{{ route('laporan.cetak', request()->all()) }}" target="_blank" class="btn btn-success">
                <i class="fa fa-file-pdf"></i> Cetak PDF
            </a>
            <a href="#" onclick="window.print();" class="btn btn-secondary ml-2">
                <i class="fa fa-print"></i> Print Halaman
            </a>
        </form>

        {{-- Tabel Laporan --}}
        <div id="print-area">
            <table id="tabel-laporan" class="table table-bordered table-hover">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Tanggal</th>
                        <th>Pelanggan</th>
                        <th>Layanan</th>
                        <th>Berat (Kg)</th>
                        <th>Total Biaya</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($transaksis as $trx)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $trx->created_at->format('d-m-Y') }}</td>
                            <td>{{ $trx->pelanggan->nama }}</td>
                            <td>{{ $trx->layanan->nama }}</td>
                            <td>{{ $trx->berat }}</td>
                            <td>Rp {{ number_format($trx->total_biaya, 0, ',', '.') }}</td>
                            <td>{{ $trx->status }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-danger">Tidak ada transaksi</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

        </div>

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
        $(document).ready(function () {
            $('#tabel-laporan').DataTable({
                responsive: true,
                language: {
                    url: "//cdn.datatables.net/plug-ins/1.13.6/i18n/id.json"
                }
            });
        });
    </script>

    {{-- Print Styling --}}
    <style>
        @media print {
            body * {
                visibility: hidden !important;
            }

            #print-area, #print-area * {
                visibility: visible !important;
            }

            #print-area {
                position: absolute;
                top: 0;
                left: 0;
                width: 100%;
            }

            .no-print {
                display: none !important;
            }

            /* Hilangkan DataTables control saat print */
            .dataTables_filter,
            .dataTables_info,
            .dataTables_length,
            .dataTables_paginate {
                display: none !important;
            }
        }
    </style>
@endsection
