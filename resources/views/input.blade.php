<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Input - Ledgify</title>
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
        .card-form { border: none; border-radius: 20px; box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.05); background-color: #ffffff; }
        .form-control, .form-select { border-radius: 12px; padding: 12px; border: 1px solid #e2e8f0; font-size: 0.95rem; }
        .form-control:focus, .form-select:focus { border-color: #0f172a; box-shadow: 0 0 0 4px rgba(15, 23, 42, 0.08); }
        .btn-action { border-radius: 12px; padding: 14px; font-weight: 600; }
        .btn-save { background-color: #0f172a; color: #ffffff; border: none; }
        .btn-save:hover { background-color: #1e293b; color: #ffffff; }
    </style>
</head>
<body>
    <div class="container py-5" style="max-width: 550px;">
        <div class="card card-form p-4 p-md-5">
            <div class="text-center mb-4">
                <span class="text-success fw-bold small text-uppercase tracking-wider">ledgify.</span>
                <h4 class="fw-bold text-dark mt-1">Catat Transaksi Baru</h4>
                <p class="text-muted small">Input data kas dengan akurat untuk validitas data laporan.</p>
            </div>

            <form action="{{ url('/input-transaksi-rahasia') }}" method="POST">
                @csrf
                
                <div class="mb-3">
                    <label class="form-label small fw-bold text-secondary">Tipe Aliran Dana</label>
                    <select name="jenis" class="form-select" required>
                        <option value="pemasukan">Pemasukan (Uang Masuk / Iuran)</option>
                        <option value="pengeluaran">Pengeluaran (Uang Keluar / Biaya)</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-bold text-secondary">Jumlah Nominal (Rp)</label>
                    <input type="number" name="nominal" class="form-control" placeholder="Contoh: 150000" required>
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-bold text-secondary">Keterangan Catatan</label>
                    <input type="text" name="keterangan" class="form-control" placeholder="Contoh: Iuran Agustusan Warga" required>
                </div>

                <div class="mb-4">
                    <label class="form-label small fw-bold text-secondary">Tanggal Transaksi</label>
                    <input type="date" name="tanggal" class="form-control" required>
                </div>

                <div class="d-grid gap-3">
                    <button type="submit" class="btn btn-action btn-save shadow-sm">
                        <i class="fa-solid fa-circle-check me-2"></i>Simpan Catatan
                    </button>
                    <a href="{{ url('/') }}" class="btn btn-action btn-light border fw-semibold text-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>

    @include('layouts.footer')

</body>
</html>