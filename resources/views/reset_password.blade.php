<!DOCTYPE html>
<html lang="id">
<head>
    <title>Reset Password - Aplikasi Perpustakaan</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>
<body class="login-body">

    @if(session('error'))
    <script>alert("{{ session('error') }}");</script>
    @endif

    <div class="login-wrapper">
        <div class="login-box">
            <form method="POST" action="{{ url('/reset-password') }}">
                @csrf
                <input type="hidden" name="token" value="{{ $token }}">
                
                <h2>Reset Password</h2>
                <p style="margin-bottom: 20px; font-size: 14px; text-align: center; color: #666;">
                    Buat password baru untuk akun Anda.
                </p>

                <input type="email" name="email" value="{{ request()->email }}" placeholder="Email" required readonly style="background: #e9ecef;">
                <input type="password" name="password" placeholder="Password Baru" required>
                <input type="password" name="password_confirmation" placeholder="Konfirmasi Password Baru" required>

                <button type="submit" class="btn-login">Simpan Password</button>
            </form>
        </div>
    </div>
</body>
</html>
