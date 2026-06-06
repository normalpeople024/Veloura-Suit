<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>403 — Akses Ditolak</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            background: #f8f9fa;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', sans-serif;
        }
        .error-code {
            font-size: 7rem;
            font-weight: 900;
            line-height: 1;
            color: #dee2e6;
            letter-spacing: -4px;
            user-select: none;
        }
        .icon-wrap {
            width: 80px;
            height: 80px;
            background: #fff3cd;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1.5rem;
        }
        .card-error {
            border: none;
            border-radius: 16px;
            box-shadow: 0 4px 24px rgba(0,0,0,0.07);
            max-width: 480px;
            width: 100%;
        }
    </style>
</head>
<body>
    <div class="card card-error p-5 text-center">
        <div class="error-code mb-2">403</div>

        <div class="icon-wrap">
            <i class="bi bi-shield-lock-fill text-warning fs-2"></i>
        </div>

        <h4 class="fw-bold text-dark mb-2">Akses Ditolak</h4>
        <p class="text-muted mb-4">
            Anda tidak memiliki izin untuk mengakses halaman ini.
            Silakan hubungi administrator jika Anda merasa ini adalah kesalahan.
        </p>

        <div class="d-flex justify-content-center gap-2">
            <a href="{{ url()->previous() }}" class="btn btn-outline-secondary px-4">
                <i class="bi bi-arrow-left me-1"></i> Kembali
            </a>
            <a href="{{ route('dashboard') }}" class="btn btn-primary px-4">
                <i class="bi bi-house me-1"></i> Dashboard
            </a>
        </div>

        <hr class="my-4 opacity-25">
        <p class="text-muted mb-0" style="font-size: 12px;">
            Login sebagai:
            <strong>{{ auth()->user()->name ?? 'Tamu' }}</strong>
            ({{ auth()->user()->role ?? '-' }})
        </p>
    </div>
</body>
</html>