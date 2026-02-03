<!DOCTYPE html>
<html lang="id">
<head>
    <title>Lupa Password - Aplikasi Perpustakaan</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>
<body class="login-body">

    @if(session('error'))
    <script>alert("{{ session('error') }}");</script>
    @endif
    @if(session('success'))
    <script>alert("{{ session('success') }}");</script>
    @endif

    <div class="login-wrapper">
        <div class="login-box">
            <form method="POST" action="{{ url('/forgot-password') }}">
                @csrf
                <h2>Lupa Password</h2>
                <p style="margin-bottom: 20px; font-size: 14px; text-align: center; color: #666;">
                    Masukkan email Anda dan pilih metode reset password.
                </p>

                <input type="email" name="email" placeholder="Email Terdaftar" required>

                <div style="text-align: left; margin: 15px 0;">
                    <label style="display: block; margin-bottom: 8px; font-weight: bold;">Pilih Metode:</label>
                    <label style="display: block; margin-bottom: 5px; cursor: pointer;">
                        <input type="radio" name="method" value="email" checked> Kirim Link ke Email
                    </label>
                    <label style="display: block; cursor: pointer;">
                        <input type="radio" name="method" value="wa"> Hubungi Admin via WhatsApp
                    </label>
                </div>

                <button type="submit" class="btn-login">Proses</button>

                <p class="text-center" style="margin-top:15px;">
                    <a href="{{ route('login') }}">Kembali ke Login</a>
                </p>
            </form>
        </div>
    </div>
</body>
</html>
