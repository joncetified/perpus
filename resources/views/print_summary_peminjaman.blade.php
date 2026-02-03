<!DOCTYPE html>
<html>
<head>
    <title>Laporan Ringkasan Peminjaman</title>
    <style>
        body { font-family: 'Arial', sans-serif; font-size: 14px; color: #333; }
        .header { text-align: center; margin-bottom: 30px; border-bottom: 2px solid #333; padding-bottom: 10px; }
        .header h1 { margin: 0; font-size: 20px; text-transform: uppercase; }
        .header p { margin: 5px 0 0; font-size: 12px; }
        
        .box { border: 1px solid #ccc; padding: 15px; margin-bottom: 20px; break-inside: avoid; }
        .box-title { font-weight: bold; font-size: 16px; margin-bottom: 10px; border-bottom: 1px solid #eee; padding-bottom: 5px; }
        
        .table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        .table th, .table td { border: 1px solid #ccc; padding: 8px; text-align: left; }
        .table th { background-color: #f4f4f4; }
        
        .footer { margin-top: 40px; text-align: right; font-size: 12px; }
        .grid { display: table; width: 100%; }
        .col { display: table-cell; width: 50%; vertical-align: top; padding: 10px; }
    </style>
</head>
<body onload="window.print()">

    <div class="header">
        <h1>Laporan Ringkasan Pembukuan</h1>
        <p>Periode: {{ $from ?? 'Awal' }} s/d {{ $to ?? 'Sekarang' }}</p>
    </div>

    <div class="box">
        <div class="box-title">Ringkasan Keuangan</div>
        <table class="table" style="width: 100%;">
            <tr>
                <td style="width: 50%;">Total Transaksi</td>
                <td style="font-weight: bold;">{{ $laporan->count() }} Transaksi</td>
            </tr>
            <tr>
                <td>Total Pendapatan Denda</td>
                <td style="font-weight: bold; font-size: 1.2em;">Rp {{ number_format($totalDenda ?? 0, 0, ',', '.') }}</td>
            </tr>
        </table>
    </div>

    <div class="box">
        <div class="box-title">Top 5 Peminjam Teraktif</div>
        <table class="table">
            <thead>
                <tr>
                    <th style="width: 50px;">No</th>
                    <th>Nama Anggota</th>
                    <th>Jumlah Buku Dipinjam</th>
                </tr>
            </thead>
            <tbody>
                @forelse($topBorrowers as $idx => $user)
                <tr>
                    <td style="text-align: center;">{{ $idx + 1 }}</td>
                    <td>{{ $user->name }}</td>
                    <td style="font-weight: bold;">{{ $user->total }}</td>
                </tr>
                @empty
                <tr><td colspan="3" style="text-align: center;">Tidak ada data peminjaman.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="footer">
        <p>Dicetak pada: {{ date('d-m-Y H:i') }}</p>
        <br><br><br>
        <p>( Petugas Perpustakaan )</p>
    </div>

</body>
</html>
