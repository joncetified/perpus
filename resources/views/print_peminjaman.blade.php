@php
    use App\Http\Controllers\MyController;
    $companyName = MyController::getSetting('company_name', 'Perpustakaan Digital');
    $companyAddress = MyController::getSetting('company_address', 'Alamat belum diatur');
    $companyPhone = MyController::getSetting('company_phone', '08123456789');
    $companyEmail = MyController::getSetting('company_email', 'admin@perpustakaan.com');
    // For PDF, we need absolute path for images usually, but asset() might work if configured. 
    // Best to use public_path() for local file read in DOMPDF if possible, or standard asset URL for browser print.
    $logo = MyController::getSetting('logo_path');
    $logoPath = $logo ? (isset($isPdf) ? public_path('storage/'.$logo) : asset('storage/'.$logo)) : null;
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Peminjaman Buku</title>
    <style>
        /* Reset & Page Setup */
        @page { size: A4; margin: 10mm 15mm; }
        body { font-family: 'Times New Roman', Times, serif; font-size: 11pt; color: #000; margin: 0; padding: 0; }
        
        /* Header / Kop Surat */
        .header-table { width: 100%; border-bottom: 3px double #000; margin-bottom: 20px; padding-bottom: 10px; }
        .header-table td { border: none; vertical-align: middle; }
        .logo-col { width: 15%; text-align: center; }
        .info-col { width: 70%; text-align: center; }
        .empty-col { width: 15%; }
        
        .logo { width: 90px; height: auto; object-fit: contain; }
        
        .company-name { font-size: 18pt; font-weight: bold; text-transform: uppercase; margin-bottom: 5px; letter-spacing: 1px; }
        .company-address { font-size: 11pt; margin-bottom: 2px; }
        .company-contact { font-size: 10pt; }

        /* Titles */
        .main-title { text-align: center; margin-bottom: 25px; }
        .main-title h3 { font-size: 14pt; margin: 0; text-transform: uppercase; font-weight: bold; text-decoration: underline; }
        .period-text { font-size: 11pt; margin-top: 5px; font-weight: normal; }

        /* Data Table */
        table.data-table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        table.data-table th { 
            border: 1px solid #000; 
            padding: 10px 5px; 
            background-color: #f2f2f2; 
            font-weight: bold; 
            text-align: center; 
            font-size: 10pt; 
            text-transform: uppercase;
        }
        table.data-table td { 
            border: 1px solid #000; 
            padding: 8px 5px; 
            vertical-align: top; 
            font-size: 10pt; 
        }
        
        /* Utilities */
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        
        /* Signature */
        .signature-container { float: right; width: 250px; text-align: center; margin-top: 30px; }
        .sign-date { margin-bottom: 5px; }
        .sign-title { font-weight: bold; margin-bottom: 70px; } /* Space for sign */
        .sign-name { font-weight: bold; text-decoration: underline; }
    </style>
</head>
<body onload="{{ !isset($isPdf) ? 'window.print()' : '' }}">

    <!-- Kop Surat -->
    <table class="header-table">
        <tr>
            <td class="logo-col">
                @if($logoPath)
                    <img src="{{ $logoPath }}" class="logo" alt="Logo">
                @endif
            </td>
            <td class="info-col">
                <div class="company-name">{{ $companyName }}</div>
                <div class="company-address">{{ $companyAddress }}</div>
                <div class="company-contact">
                    Email: {{ $companyEmail }} | Telp: {{ $companyPhone }}
                </div>
            </td>
            <td class="empty-col"></td>
        </tr>
    </table>

    <!-- Judul Laporan -->
    <div class="main-title">
        <h3>Laporan Peminjaman Buku</h3>
        @if(isset($from) && isset($to) && $from && $to)
            <div class="period-text">Periode: {{ date('d F Y', strtotime($from)) }} - {{ date('d F Y', strtotime($to)) }}</div>
        @elseif(isset($from) && $from)
            <div class="period-text">Periode: Dari {{ date('d F Y', strtotime($from)) }}</div>
        @elseif(isset($to) && $to)
            <div class="period-text">Periode: Sampai {{ date('d F Y', strtotime($to)) }}</div>
        @else
            <div class="period-text">Semua Periode</div>
        @endif
        
        @if(isset($status) && $status)
            <div class="period-text" style="font-weight: bold; margin-top: 5px;">
                Status: {{ ucfirst($status) }}
            </div>
        @endif
    </div>

    <!-- Ringkasan Statistik -->
    @php
        $totalTransaksi = count($laporan);
        $totalPinjam = $laporan->filter(function ($value) { return strtolower($value->status) == 'dipinjam'; })->count();
        $totalKembali = $laporan->filter(function ($value) { return strtolower($value->status) == 'dikembalikan'; })->count();
    @endphp
    <div style="margin-bottom: 20px; border: 1px solid #000; padding: 10px; width: 60%; margin-left: auto; margin-right: auto; text-align: center;">
        <table style="width: 100%; border: none;">
            <tr>
                <td style="border: none; text-align: center;">
                    <strong>Total Transaksi</strong><br>
                    <span style="font-size: 14pt;">{{ $totalTransaksi }}</span>
                </td>
                <td style="border: none; text-align: center; border-left: 1px dashed #999;">
                    <strong>Sedang Dipinjam</strong><br>
                    <span style="font-size: 14pt;">{{ $totalPinjam }}</span>
                </td>
                <td style="border: none; text-align: center; border-left: 1px dashed #999;">
                    <strong>Dikembalikan</strong><br>
                    <span style="font-size: 14pt;">{{ $totalKembali }}</span>
                </td>
            </tr>
        </table>
    </div>

    <!-- Tabel Data -->
    <table class="data-table">
        <thead>
            <tr>
                <th style="width: 5%;">No</th>
                <th style="width: 20%;">Nama Peminjam</th>
                <th style="width: 20%;">Judul Buku</th>
                <th style="width: 15%;">Kategori</th>
                <th style="width: 10%;">Tgl. Pinjam</th>
                <th style="width: 10%;">Tgl. Kembali</th>
                <th style="width: 10%;">Status</th>
                <th style="width: 10%;">Keterangan</th>
            </tr>
        </thead>
        <tbody>
            @forelse($laporan as $data)
            @php
                // Logic Telat (Default 7 Hari)
                $tglPinjam = strtotime($data->tanggal_pinjam);
                $dueDate = strtotime('+7 days', $tglPinjam);
                
                $tglKembali = $data->tanggal_kembali ? strtotime($data->tanggal_kembali) : time();
                $isLate = false;
                $lateDays = 0;
                $statusLower = strtolower($data->status);

                // Jika status dipinjam dan sekarang > duedate OR jika dikembalikan dan tgl_kembali > duedate
                if ( ($statusLower == 'dipinjam' && time() > $dueDate) || 
                     ($statusLower == 'dikembalikan' && $tglKembali > $dueDate) ) {
                    $isLate = true;
                    $diff = $tglKembali - $dueDate;
                    $lateDays = ceil($diff / (60 * 60 * 24));
                }
            @endphp
            <tr style="{{ $isLate ? 'background-color: #ffe6e6;' : '' }}">
                <td class="text-center">{{ $loop->iteration }}</td>
                <td>{{ $data->nama_peminjam }}</td>
                <td>{{ $data->judul_buku }}</td>
                <td>{{ $data->kategori ?? '-' }}</td>
                <td class="text-center">{{ date('d/m/Y', $tglPinjam) }}</td>
                <td class="text-center">{{ (strtolower($data->status) == 'dikembalikan' && $data->tanggal_kembali) ? date('d/m/Y', $tglKembali) : '-' }}</td>
                <td class="text-center" style="font-weight: bold; color: {{ $statusLower == 'dipinjam' ? '#d32f2f' : '#388e3c' }}">
                    {{ ucfirst($data->status) }}
                </td>
                <td class="text-center" style="font-size: 9pt; color: #d32f2f;">
                    @if($isLate)
                        <strong>Telat {{ $lateDays }} Hari</strong>
                    @else
                        -
                    @endif
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="8" class="text-center">Data tidak ditemukan.</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <!-- Tanda Tangan -->
    <div class="signature-container">
        <div class="sign-date">{{ MyController::getSetting('company_city', 'Jakarta') }}, {{ date('d F Y') }}</div>
        <div class="sign-title">Mengetahui,</div>
        <div class="sign-name">( Admin Perpustakaan )</div>
    </div>

</body>
</html>
