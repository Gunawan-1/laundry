@extends('adminlte::page')

@section('title', 'Dashboard')

@section('content_header')
    <h1>Dashboard</h1>
@stop

@section('content')
    <div class="alert alert-info">
        Selamat datang di Dashboard Aplikasi Laundry!
    </div>

    {{-- Statistik utama --}}
    <div class="row">
        <div class="col-lg-3 col-6">
            <div class="small-box bg-info">
                <div class="inner">
                    <h3>{{ $totalPelanggan }}</h3>
                    <p>Total Pelanggan</p>
                </div>
                <div class="icon">
                    <i class="fas fa-users"></i>
                </div>
            </div>
        </div>

        <div class="col-lg-3 col-6">
            <div class="small-box bg-success">
                <div class="inner">
                    <h3>{{ $totalLayanan }}</h3>
                    <p>Total Layanan</p>
                </div>
                <div class="icon">
                    <i class="fas fa-cogs"></i>
                </div>
            </div>
        </div>

        <div class="col-lg-3 col-6">
            <div class="small-box bg-warning">
                <div class="inner">
                    <h3>{{ $totalTransaksi }}</h3>
                    <p>Total Transaksi</p>
                </div>
                <div class="icon">
                    <i class="fas fa-exchange-alt"></i>
                </div>
            </div>
        </div>

        <div class="col-lg-3 col-6">
            <div class="small-box bg-danger">
                <div class="inner">
                    <h3>Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</h3>
                    <p>Total Pendapatan</p>
                </div>
                <div class="icon">
                    <i class="fas fa-money-bill-wave"></i>
                </div>
            </div>
        </div>
    </div>

    {{-- Statistik Status Transaksi --}}
    <div class="row">
        <div class="col-lg-3 col-6">
            <div class="small-box bg-primary">
                <div class="inner">
                    <h3>{{ $transaksiMasuk }}</h3>
                    <p>Transaksi Masuk</p>
                </div>
                <div class="icon">
                    <i class="fas fa-inbox"></i>
                </div>
            </div>
        </div>

        <div class="col-lg-3 col-6">
            <div class="small-box bg-warning">
                <div class="inner">
                    <h3>{{ $transaksiProses }}</h3>
                    <p>Diproses</p>
                </div>
                <div class="icon">
                    <i class="fas fa-sync-alt"></i>
                </div>
            </div>
        </div>

        <div class="col-lg-3 col-6">
            <div class="small-box bg-success">
                <div class="inner">
                    <h3>{{ $transaksiSelesai }}</h3>
                    <p>Selesai</p>
                </div>
                <div class="icon">
                    <i class="fas fa-check-circle"></i>
                </div>
            </div>
        </div>

        <div class="col-lg-3 col-6">
            <div class="small-box bg-dark">
                <div class="inner">
                    <h3>{{ $transaksiDiambil }}</h3>
                    <p>Sudah Diambil</p>
                </div>
                <div class="icon">
                    <i class="fas fa-box-open"></i>
                </div>
            </div>
        </div>
    </div>

    {{-- Tabel Transaksi Terbaru --}}
    <div class="card mt-4">
        <div class="card-header">
            <h5 class="mb-0"><i class="fas fa-clock"></i> Transaksi Terbaru</h5>
        </div>
        <div class="card-body">
            @forelse($latestTransaksi as $trx)
                <div class="media mb-3 border-bottom pb-2">
                    <div class="mr-3">
                        <i class="fas fa-user-circle fa-2x text-primary"></i>
                    </div>
                    <div class="media-body">
                        <h6 class="mt-0 mb-1">{{ $trx->pelanggan->nama ?? '-' }} 
                            <span class="badge badge-{{ 
                                $trx->status == 'Masuk' ? 'secondary' :
                                ($trx->status == 'Proses' ? 'warning' :
                                ($trx->status == 'Selesai' ? 'info' :
                                ($trx->status == 'Diambil' ? 'success' : 'dark')))
                            }} ml-2">
                                {{ $trx->status }}
                            </span>
                        </h6>
                        <div class="text-muted small">
                            Total: Rp {{ number_format($trx->total_biaya, 0, ',', '.') }} • 
                            Tanggal: {{ \Carbon\Carbon::parse($trx->created_at)->format('d-m-Y') }}
                        </div>
                    </div>
                </div>
            @empty
                <div class="text-muted text-center">Belum ada transaksi.</div>
            @endforelse
        </div>
    </div>

    {{-- Grafik Transaksi Bulanan --}}
    <div class="card mt-4">
        <div class="card-header">
            <h5><i class="fas fa-chart-line"></i> Grafik Transaksi Bulanan</h5>
        </div>
        <div class="card-body">
            <canvas id="transaksiChart" height="100"></canvas>
        </div>
    </div>

    {{-- Chart.js CDN --}}
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    {{-- Script Chart.js --}}
    <script>
        const ctx = document.getElementById('transaksiChart').getContext('2d');
        const transaksiChart = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: {!! json_encode($chartLabels) !!}, // ['Jan', 'Feb', ...]
                datasets: [{
                    label: 'Jumlah Transaksi',
                    data: {!! json_encode($chartData) !!},   // [5, 8, 2, ...]
                    backgroundColor: 'rgba(54, 162, 235, 0.6)',
                    borderColor: 'rgba(54, 162, 235, 1)',
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            precision: 0
                        }
                    }
                }
            }
        });
    </script>
@stop
