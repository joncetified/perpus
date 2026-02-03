<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>Privacy Policy - Aplikasi Perpustakaan</title>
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
        <h1>Privacy Policy</h1>
        <p>Last updated: {{ date('F d, Y') }}</p>

        <h2>1. Information We Collect</h2>
        <p>We collect information you provide directly to us, such as your name, email address, and phone number when you register for an account.</p>

        <h2>2. How We Use Your Information</h2>
        <p>We use your information to provide and improve our library services, manage your loans, and communicate with you about your account.</p>

        <h2>3. Data Security</h2>
        <p>We implement reasonable security measures to protect your personal information from unauthorized access or disclosure.</p>

        <h2>4. Contact Us</h2>
        <p>If you have any questions about this Privacy Policy, please contact our library administration.</p>

        <a href="javascript:history.back()" class="btn-back">Go Back</a>
    </div>
</body>
</html>
