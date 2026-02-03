<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Verifikasi Email - Perpustakaan</title>
  <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body class="login-body">
  <div class="login-wrapper">
    <div class="login-box">
      <h2 style="margin-bottom: 16px;">Registrasi Berhasil!</h2>
      <div style="font-size: 50px; margin-bottom: 20px; color: var(--color-success);">
        <svg style="width: 64px; height: 64px; margin: 0 auto; display: block;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 19v-8.93a2 2 0 01.89-1.664l7-4.666a2 2 0 012.22 0l7 4.666A2 2 0 0121 10.07V19M3 19a2 2 0 002 2h14a2 2 0 002-2M3 19l6.75-4.5M21 19l-6.75-4.5M3 10l6.75 4.5M21 10l-6.75 4.5m0 0l-1.14.76a2 2 0 01-2.22 0l-1.14-.76"></path></svg>
      </div>
      
      <p style="color: var(--text-secondary); margin-bottom: 24px; line-height: 1.6;">
        Link verifikasi telah dikirim ke <strong>{{ $email ?? 'email Anda' }}</strong>.<br>
        Silakan cek kotak masuk (atau folder spam) dan klik tombol <strong>Verifikasi Akun Saya</strong> untuk mengaktifkan akun.
      </p>

      <div style="background: rgba(37, 99, 235, 0.05); padding: 16px; border-radius: 8px; border: 1px solid rgba(37, 99, 235, 0.1); margin-bottom: 24px;">
        <p style="font-size: 0.9rem; margin-bottom: 10px; color: var(--text-muted);">Tidak menerima email?</p>
        <form method="POST" action="{{ route('activation.resend') }}">
            @csrf
            <input type="hidden" name="email" value="{{ $email ?? '' }}">
            <button type="submit" class="btn-custom btn-primary-custom" style="width: 100%;">Kirim Ulang Link</button>
        </form>
      </div>

      <p class="text-center" style="margin-top: 16px;">
        <a href="{{ route('login') }}" style="color: var(--text-muted); font-size: 0.9rem;">Kembali ke Login</a>
      </p>
    </div>
  </div>
</body>
</html>