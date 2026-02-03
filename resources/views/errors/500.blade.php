<!-- resources/views/errors/404.blade.php -->
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>500 Server Error</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body class="bg-dark text-light d-flex justify-content-center align-items-center vh-100">
    <div class="text-center">
        <h1 class="display-1 fw-bold text-danger">500</h1>
        <p class="fs-4">Terjadi Kesalahan pada Server.</p>
        @if($exception->getMessage())
            <p class="text-muted">{{ $exception->getMessage() }}</p>
        @endif
        <a href="{{ url('/home') }}" class="btn-custom btn-danger-custom mt-3">Kembali ke Home</a>
    </div>
</body>
</html>

