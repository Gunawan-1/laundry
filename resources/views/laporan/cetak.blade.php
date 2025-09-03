<!DOCTYPE html>
<html>
<head>
    <title>Laporan Transaksi</title>
    <style>
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        table, th, td { border: 1px solid black; padding: 5px; text-align: left; }
        th { background-color: #f2f2f2; }
    </style>
</head>
<body>
    <h2>Laporan Transaksi</h2>
    @if(request('tanggal_awal') && request('tanggal_akhir'))
        <p>Periode: {{ request('tanggal_awal') }} s/d {{ request('tanggal_akhir') }}</p>
    @endif

    <table>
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
            @foreach($transaksis as $trx)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $trx->created_at->format('d-m-Y') }}</td>
                    <td>{{ $trx->pelanggan->nama }}</td>
                    <td>{{ $trx->layanan->nama }}</td>
                    <td>{{ $trx->berat }}</td>
                    <td>Rp {{ number_format($trx->total_biaya,0,',','.') }}</td>
                    <td>{{ $trx->status }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
  