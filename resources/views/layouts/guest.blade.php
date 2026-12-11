<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Masuk') &middot; Sistem Inventaris Sekolah</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
</head>
<body class="guest-body">
    <main class="guest-wrapper">
        <div class="guest-brand">
            <span class="guest-brand-icon"><i class="bi bi-box-seam"></i></span>
            <div>
                <span class="guest-brand-title">INVENTARIS</span>
                <span class="guest-brand-subtitle">Sistem Inventaris Sekolah</span>
            </div>
        </div>

        <div class="guest-card">
            @if (session('success'))
                <div class="alert alert-success d-flex align-items-start gap-2" role="alert">
                    <i class="bi bi-check-circle-fill mt-1"></i>
                    <div>{{ session('success') }}</div>
                </div>
            @endif

            @if (session('error'))
                <div class="alert alert-danger d-flex align-items-start gap-2" role="alert">
                    <i class="bi bi-x-circle-fill mt-1"></i>
                    <div>{{ session('error') }}</div>
                </div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger d-flex align-items-start gap-2" role="alert">
                    <i class="bi bi-exclamation-triangle-fill mt-1"></i>
                    <div>Periksa kembali isian Anda. Beberapa kolom belum sesuai.</div>
                </div>
            @endif

            @yield('content')
        </div>

        <p class="guest-footer">&copy; {{ date('Y') }} Sistem Inventaris Sekolah</p>
    </main>
</body>
</html>
