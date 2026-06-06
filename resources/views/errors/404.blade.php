<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>404 — Halaman Tidak Ditemukan</title>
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
            background: #cfe2ff;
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
        .url-box {
            background: #f1f3f5;
            border-radius: 8px;
            padding: 8px 16px;
            font-size: 13px;
            color: #868e96;
            word-break: break-all;
        }
    </style>
</head>
<body>
    <div class="card card-error p-5 text-center">
        <div class="error-code mb-2">404</div>

        <div class="icon-wrap">
            <i class="bi bi-map-fill text-primary fs-2"></i>
        </div>

        <h4 class="fw-bold text-dark mb-2">Halaman Tidak Ditemukan</h4>
        <p class="text-muted mb-3">
            Halaman yang Anda cari tidak ada atau mungkin telah dipindahkan.
        </p>

        <div class="url-box mb-4">
            {{ request()->url() }}
        </div>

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
            Jika Anda yakin halaman ini seharusnya ada, silakan hubungi administrator.
        </p>
    </div>
</body>
</html>