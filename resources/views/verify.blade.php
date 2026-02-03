<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Aktivasi Akun - Perpustakaan</title>
  <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body class="login-body">

  @if(session('success'))
  <!-- Success handled by modal via js below, or simple alert -->
  @endif

  <div class="login-wrapper">
    <div class="login-box">
      <h2 style="margin-bottom: 24px;">Aktivasi Akun</h2>

      @if(session('error'))
        <div style="background:#fee2e2;padding:10px;border-radius:6px;margin-bottom:16px;color:#b91c1c;font-size:0.9rem;">
          {{ session('error') }}
        </div>
      @endif
      
      @if(session('success'))
        <div style="background:#d1fae5;padding:10px;border-radius:6px;margin-bottom:16px;color:#047857;font-size:0.9rem;">
          {{ session('success') }}
        </div>
      @endif

      <form method="POST" action="{{ route('verification.post') }}">
        @csrf
        
        <div style="text-align: left; margin-bottom: 12px;">
            <label style="font-size: 0.9rem; font-weight: 600; color: var(--text-secondary);">Email</label>
            <input type="email" name="email" placeholder="Contoh: user@email.com" required class="form-input">
        </div>

        <div style="text-align: left; margin-bottom: 20px;">
            <label style="font-size: 0.9rem; font-weight: 600; color: var(--text-secondary);">Kode Aktivasi</label>
            <input type="text" name="token" placeholder="Masukkan kode dari email" required class="form-input" style="letter-spacing: 1px; font-family: monospace;">
        </div>

        <button type="submit" class="btn-login">Aktifkan Akun</button>
      </form>

      <hr style="border: 0; border-top: 1px solid var(--border-light); margin: 24px 0;">

      <h4 style="font-size: 1rem; margin-bottom: 12px; color: var(--text-secondary);">Belum terima kode?</h4>
      <form method="POST" action="{{ route('activation.resend') }}">
        @csrf
        <div style="display: flex; gap: 8px;">
            <input type="email" name="email" placeholder="Email Anda" required class="form-input" style="margin: 0;">
            <button type="submit" class="btn-custom btn-secondary-custom" style="white-space: nowrap;">Kirim Ulang</button>
        </div>
      </form>

      <p class="text-center" style="margin-top: 24px;">
        <a href="{{ route('login') }}" style="color: var(--text-muted); font-size: 0.9rem;">Kembali ke Login</a>
      </p>
    </div>
  </div>
</body>
</html>