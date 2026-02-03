@php
    use App\Http\Controllers\MyController;
    $companyName = MyController::getSetting('company_name', 'Perpustakaan Digital');
    $companyAddress = MyController::getSetting('company_address', 'Alamat belum diatur');
    $companyPhone = MyController::getSetting('company_phone', '08123456789');
    $companyEmail = MyController::getSetting('company_email', 'admin@perpustakaan.com');
    // PDF vs Print logic
    $logo = MyController::getSetting('logo_path');
    // We check if $isPdf is set (passed from controller for PDF generation)
    // For PDF (DOMPDF), we need absolute local path (public_path)
    // For Browser Print, we need URL (asset)
    $logoPath = $logo ? (isset($isPdf) ? public_path('storage/'.$logo) : asset('storage/'.$logo)) : null;
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Perpustakaan</title>
    <style>
        /* Reset & Page Setup */
        @page { size: A4; margin: 15mm 20mm; }
        body { font-family: 'Times New Roman', Times, serif; font-size: 12pt; color: #000; margin: 0; padding: 20px; }
        
        /* Header / Kop Surat */
        .header-table { width: 100%; border-bottom: 3px double #000; margin-bottom: 15px; }
        .header-table td { border: none; vertical-align: middle; padding: 5px 0; }
        .logo-col { width: 15%; text-align: center; }
        .info-col { width: 70%; text-align: center; }
        .empty-col { width: 15%; }
        
        .logo { width: 80px; height: auto; }
        
        .company-name { font-size: 16pt; font-weight: bold; text-transform: uppercase; margin: 0 0 2px 0; letter-spacing: 1px; }
        .company-address { font-size: 11pt; line-height: 1.2; margin: 0; }
        .company-contact { font-size: 10pt; margin-top: 2px; }

        /* Titles */
        .main-title { text-align: center; margin-bottom: 15px; }
        .main-title h3 { font-size: 13pt; margin: 0; text-transform: uppercase; text-decoration: underline; font-weight: bold; }

        /* Data Table */
        table.data-table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        table.data-table th { border: 1px solid #000; padding: 8px 5px; background-color: #e0e0e0; font-weight: bold; text-align: center; font-size: 11pt; vertical-align: middle; }
        table.data-table td { border: 1px solid #000; padding: 6px 5px; vertical-align: top; font-size: 11pt; }
        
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
<body onload="window.print()">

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

    <!-- Judul -->
    <div class="main-title">
        <h3>Laporan Buku Masuk</h3>
        @if(isset($from) && isset($to) && $from && $to)
            <div class="period-text" style="font-size: 11pt; margin-top: 3px; font-style: italic;">Periode: {{ date('d F Y', strtotime($from)) }} - {{ date('d F Y', strtotime($to)) }}</div>
        @elseif(isset($from) && $from)
            <div class="period-text" style="font-size: 11pt; margin-top: 3px; font-style: italic;">Periode: Dari {{ date('d F Y', strtotime($from)) }}</div>
        @elseif(isset($to) && $to)
            <div class="period-text" style="font-size: 11pt; margin-top: 3px; font-style: italic;">Periode: Sampai {{ date('d F Y', strtotime($to)) }}</div>
        @else
            <div class="period-text" style="font-size: 11pt; margin-top: 3px; font-style: italic;">Semua Periode</div>
        @endif
    </div>

    <!-- Tabel -->
    <table class="data-table">
        <thead>
            <tr>
                <th style="width: 5%;">No</th>
                <th style="width: 35%;">Judul Buku</th>
                <th style="width: 25%;">Pengarang</th>
                <th style="width: 20%;">Tanggal Masuk</th>
                <th style="width: 15%;">Jumlah</th>
            </tr>
        </thead>
        <tbody>
            @foreach($laporan as $l)
            <tr>
                <td class="text-center">{{ $loop->iteration }}</td>
                <td>{{ $l->judul }}</td>
                <td>{{ $l->nama_penulis }}</td>
                <td class="text-center">{{ date('d/m/Y', strtotime($l->tanggal_masuk)) }}</td>
                <td class="text-center">{{ $l->jumlah }}</td>
            </tr>
            @endforeach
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
