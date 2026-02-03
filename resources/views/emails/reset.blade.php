<!DOCTYPE html>
<html>
<head>
    <title>Reset Password</title>
</head>
<body style="font-family: Arial, sans-serif;">
    <h2>Halo, {{ $name }}</h2>
    <p>Kami menerima permintaan untuk mereset password akun Anda.</p>
    <p>Silakan klik link di bawah ini untuk mereset password Anda:</p>
    <p>
        <a href="{{ $link }}" style="background-color: #4CAF50; color: white; padding: 10px 20px; text-align: center; text-decoration: none; display: inline-block; border-radius: 4px;">Reset Password</a>
    </p>
    <p>Link ini akan kadaluarsa dalam 60 menit.</p>
    <p>Jika Anda tidak meminta reset password, abaikan email ini.</p>
</body>
</html>
