<!doctype html>
<html>
<head>
  <meta charset="utf-8">
</head>
<body style="font-family: Arial, sans-serif; line-height: 1.6; color: #333;">
  <h3>Halo {{ $name }},</h3>
  <p>Terima kasih telah mendaftar. Untuk mengaktifkan akun Anda, silakan klik tombol di bawah ini:</p>
  
  <p style="text-align: center; margin: 30px 0;">
      <span style="display: block; font-size: 14px; margin-bottom: 10px; color: #666;">Kode Verifikasi Anda:</span>
      <span style="background-color: #f3f4f6; color: #1f2937; padding: 12px 24px; border: 1px solid #e5e7eb; border-radius: 8px; font-weight: bold; font-size: 24px; letter-spacing: 5px; display: inline-block;">{{ $token }}</span>
  </p>
  
  <p style="text-align: center; margin-bottom: 30px;">
      <a href="{{ url('/activate/'.$token) }}" style="color: #2563eb; text-decoration: none; font-size: 14px;">Atau klik untuk verifikasi otomatis</a>
  </p>
  
  <br>
  <p>Salam,<br/>Tim Perpustakaan</p>
</body>
</html>
