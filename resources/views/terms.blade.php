<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>Terms of Service - Aplikasi Perpustakaan</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <style>
        body { background: #f3f4f6; font-family: sans-serif; padding: 20px; }
        .container { max-width: 800px; margin: 0 auto; background: white; padding: 30px; border-radius: 8px; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1); }
        h1 { color: #111827; font-size: 24px; margin-bottom: 20px; }
        h2 { color: #374151; font-size: 18px; margin-top: 20px; margin-bottom: 10px; }
        p { color: #4b5563; line-height: 1.6; margin-bottom: 15px; }
        .btn-back { display: inline-block; padding: 8px 16px; background: #6b7280; color: white; text-decoration: none; border-radius: 4px; margin-top: 20px; }
        .btn-back:hover { background: #4b5563; }
    </style>
</head>
<body>
    <div class="container">
        <h1>Terms of Service</h1>
        <p>Last updated: {{ date('F d, Y') }}</p>

        <h2>1. Introduction</h2>
        <p>Welcome to Aplikasi Perpustakaan. By accessing our website and using our services, you agree to be bound by these Terms of Service.</p>

        <h2>2. Use of Service</h2>
        <p>You agree to use our library services responsibly. Borrowed books must be returned on time and in good condition. Fines may apply for late returns.</p>

        <h2>3. Account Registration</h2>
        <p>You must provide accurate information when registering an account. You are responsible for maintaining the security of your account credentials.</p>

        <h2>4. Termination</h2>
        <p>We reserve the right to suspend or terminate your account if you violate these terms or engage in fraudulent activity.</p>

        <a href="javascript:history.back()" class="btn-back">Go Back</a>
    </div>
</body>
</html>
