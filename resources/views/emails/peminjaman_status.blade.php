<!DOCTYPE html>
<html>
<head>
    <title>Status Peminjaman</title>
</head>
<body style="font-family: Arial, sans-serif;">
    <h2>Halo, {{ $loan->user_name }}</h2>
    
    <p>Ini adalah notifikasi mengenai status peminjaman buku Anda:</p>
    
    <table style="width: 100%; max-width: 600px; border-collapse: collapse; margin-bottom: 20px;">
        <tr>
            <td style="padding: 8px; border-bottom: 1px solid #ddd;"><strong>Judul Buku:</strong></td>
            <td style="padding: 8px; border-bottom: 1px solid #ddd;">{{ $loan->judul }}</td>
        </tr>
        <tr>
            <td style="padding: 8px; border-bottom: 1px solid #ddd;"><strong>Status:</strong></td>
            <td style="padding: 8px; border-bottom: 1px solid #ddd;">
                @if($loan->status == 'dipinjam')
                    <span style="color: green; font-weight: bold;">DISETUJUI</span>
                @elseif($loan->status == 'ditolak')
                    <span style="color: red; font-weight: bold;">DITOLAK</span>
                @else
                    {{ strtoupper($loan->status) }}
                @endif
            </td>
        </tr>
        <tr>
            <td style="padding: 8px; border-bottom: 1px solid #ddd;"><strong>Tanggal Update:</strong></td>
            <td style="padding: 8px; border-bottom: 1px solid #ddd;">{{ now()->format('d M Y H:i') }}</td>
        </tr>
    </table>

    @if($loan->status == 'dipinjam')
        <p>Silakan ambil buku di perpustakaan jika belum diambil, atau nikmati bacaan Anda!</p>
        <p>Harap kembalikan buku tepat waktu untuk menghindari denda.</p>
    @elseif($loan->status == 'ditolak')
        <p>Maaf, permintaan peminjaman Anda ditolak. Silakan hubungi petugas untuk informasi lebih lanjut.</p>
    @endif

    <p>Terima kasih,<br>Perpustakaan Kami</p>
</body>
</html>
