<?php

namespace App\Http\Controllers;

use App\Models\Transaksi;
use Illuminate\Http\Request;

class TransaksiController extends Controller
{
    // 1. Logika untuk Halaman Dashboard Utama
    public function dashboard()
    {
        // Mengambil total nominal berdasarkan jenisnya
        $totalPemasukan = Transaksi::where('jenis', 'pemasukan')->sum('nominal');
        $totalPengeluaran = Transaksi::where('jenis', 'pengeluaran')->sum('nominal');
        $saldoAkhir = $totalPemasukan - $totalPengeluaran;

        // Mengirim data hitungan ke halaman view dashboard
        return view('dashboard', compact('totalPemasukan', 'totalPengeluaran', 'saldoAkhir'));
    }

    // 2. Logika untuk Halaman Riwayat Transaksi
    public function riwayat()
    {
        // Mengambil semua data transaksi, diurutkan dari yang paling baru
        $semuaTransaksi = Transaksi::latest()->get();

        return view('riwayat', compact('semuaTransaksi'));
    }

    // 3. Logika untuk Menampilkan Form Input Keuangan
    public function create()
    {
        return view('input');
    }

    // 4. Logika untuk Memproses Simpan Data dari Form ke Database
    public function store(Request $request)
    {
        // Validasi inputan agar wajib diisi
        $request->validate([
            'jenis' => 'required|in:pemasukan,pengeluaran',
            'nominal' => 'required|numeric',
            'keterangan' => 'required|string|max:255',
            'tanggal' => 'required|date',
        ]);

        // Perintah Model untuk menyimpan data ke database
        Transaksi::create($request->all());

        // Setelah sukses disimpan, arahkan user ke halaman riwayat
        return redirect('/riwayat');
    }
}