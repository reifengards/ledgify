<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Ledgify</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { background-color: #f8fafc; font-family: 'Inter', sans-serif; color: #1e293b; background:
        linear-gradient(
            rgba(248,250,252,0.60),
            rgba(248,250,252,0.60)
        ),
        url("{{ asset('images/background.png') }}");

    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;
    background-attachment: fixed;}
        .brand-name { font-weight: 800; tracking: -0.5px; }
        .card-main { background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%); border: none; border-radius: 20px; box-shadow: 0 10px 25px -5px rgba(15, 23, 42, 0.15); }
        .card-stat { border: none; border-radius: 16px; background-color: #ffffff; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05); transition: transform 0.2s; }
        .card-stat:hover { transform: translateY(-4px); }
        .icon-box-masuk { width: 48px; height: 48px; border-radius: 12px; background-color: #dcfce7; color: #15803d; display: flex; align-items: center; justify-content: center; }
        .icon-box-keluar { width: 48px; height: 48px; border-radius: 12px; background-color: #fee2e2; color: #b91c1c; display: flex; align-items: center; justify-content: center; }
        .btn-main { border-radius: 12px; padding: 12px 24px; font-weight: 600; transition: all 0.2s; }
        .btn-main-dark { background-color: #0f172a; color: #ffffff; border: none; }
        .btn-main-dark:hover { background-color: #1e293b; color: #ffffff; }
        .btn-main-outline { border: 2px solid #e2e8f0; color: #64748b; background: transparent; }
        .btn-main-outline:hover { border-color: #cbd5e1; color: #334155; background-color: #f1f5f9; }
    </style>
</head>
<body>
    <div class="container py-5" style="max-width: 900px;">
        <div class="text-center mb-5">
            <h2 class="brand-name text-dark mb-1"><i class="fa-solid fa-chart-pie text-success me-2"></i>ledgify.</h2>
            <p class="text-secondary small text-uppercase fw-semibold tracking-wider">Papan Transparansi Dana Komunitas</p>
        </div>
        
        <div class="card card-main text-white p-4 p-md-5 text-center mb-4">
            <span class="text-uppercase small fw-bold tracking-widest text-success">Sisa Saldo Kas Bersih</span>
            <h1 class="display-4 fw-bold my-3">Rp {{ number_format($saldoAkhir, 0, ',', '.') }}</h1>
            <p class="mb-0 text-secondary small"><i class="fa-solid fa-circle-check text-success me-1"></i> Data diperbarui secara berkala dan terbuka untuk umum</p>
        </div>

        <div class="row g-4 mb-5">
            <div class="col-md-6">
                <div class="card card-stat p-4">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <span class="text-muted small fw-semibold d-block mb-1">Total Pemasukan</span>
                            <h3 class="fw-bold text-dark mb-0">Rp {{ number_format($totalPemasukan, 0, ',', '.') }}</h3>
                        </div>
                        <div class="icon-box-masuk fs-4"><i class="fa-solid fa-arrow-down-left"></i></div>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card card-stat p-4">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <span class="text-muted small fw-semibold d-block mb-1">Total Pengeluaran</span>
                            <h3 class="fw-bold text-dark mb-0">Rp {{ number_format($totalPengeluaran, 0, ',', '.') }}</h3>
                        </div>
                        <div class="icon-box-keluar fs-4"><i class="fa-solid fa-arrow-up-right"></i></div>
                    </div>
                </div>
            </div>
        </div>

        <div class="d-flex flex-column flex-sm-row justify-content-center gap-3">
            <a href="{{ url('/riwayat') }}" class="btn btn-main btn-main-dark shadow-sm">
                <i class="fa-solid fa-receipt me-2"></i>Buka Jurnal Riwayat
            </a>
            <a href="{{ url('/input-transaksi-rahasia') }}" class="btn btn-main btn-main-outline">
                <i class="fa-solid fa-plus me-2"></i>Catat Transaksi Baru
            </a>
        </div>
    </div>

    @include('layouts.footer')

</body>
</html>