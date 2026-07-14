<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat - Ledgify</title>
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
        .card-table { border: none; border-radius: 16px; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05); background-color: #ffffff; }
        .table > :not(caption) > * > * { padding: 16px; border-bottom: 1px solid #f1f5f9; }
        .badge-in { background-color: #dcfce7; color: #166534; font-weight: 600; border-radius: 8px; }
        .badge-out { background-color: #fee2e2; color: #991b1b; font-weight: 600; border-radius: 8px; }
        .btn-back { border-radius: 12px; padding: 10px 20px; font-weight: 600; border: 2px solid #e2e8f0; color: #64748b; background: transparent; text-decoration: none; transition: all 0.2s; }
        .btn-back:hover { border-color: #cbd5e1; color: #334155; background-color: #f1f5f9; }
    </style>
</head>
<body>
    <div class="container py-5" style="max-width: 900px;">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <span class="text-success fw-bold small text-uppercase tracking-wider"><i class="fa-solid fa-chart-pie me-1"></i> ledgify</span>
                <h3 class="fw-bold text-dark mb-0">Jurnal Riwayat Kas</h3>
            </div>
            <a href="{{ url('/') }}" class="btn-back"><i class="fa-solid fa-chevron-left me-2"></i>Dashboard</a>
        </div>

        <div class="card card-table overflow-hidden">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light text-secondary small text-uppercase tracking-wider">
                        <tr>
                            <th>Tanggal</th>
                            <th>Deskripsi Transaksi</th>
                            <th>Tipe Arus</th>
                            <th class="text-end">Nominal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($semuaTransaksi as $item)
                        <tr>
                            <td class="text-muted small">{{ date('d M Y', strtotime($item->tanggal)) }}</td>
                            <td class="fw-semibold text-dark">{{ $item->keterangan }}</td>
                            <td>
                                <span class="badge px-2.5 py-1.5 {{ $item->jenis == 'pemasukan' ? 'badge-in' : 'badge-out' }}">
                                    {{ $item->jenis == 'pemasukan' ? 'Masuk' : 'Keluar' }}
                                </span>
                            </td>
                            <td class="text-end fw-bold fs-5 {{ $item->jenis == 'pemasukan' ? 'text-success' : 'text-danger' }}">
                                {{ $item->jenis == 'pemasukan' ? '+' : '-' }} Rp {{ number_format($item->nominal, 0, ',', '.') }}
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="text-center py-5 text-muted">
                                <i class="fa-regular fa-folder-open display-6 mb-3 d-block opacity-50"></i>
                                Belum ada riwayat transaksi finansial terkini.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    @include('layouts.footer')

</body>
</html>