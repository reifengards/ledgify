<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TransaksiSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('transaksis')->insert([
            [
                'jenis' => 'pemasukan',
                'nominal' => 500000,
                'keterangan' => 'Iuran Anggota Januari',
                'tanggal' => '2026-01-05',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'jenis' => 'pengeluaran',
                'nominal' => 150000,
                'keterangan' => 'Beli ATK',
                'tanggal' => '2026-01-08',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'jenis' => 'pemasukan',
                'nominal' => 300000,
                'keterangan' => 'Donasi',
                'tanggal' => '2026-01-10',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'jenis' => 'pengeluaran',
                'nominal' => 200000,
                'keterangan' => 'Konsumsi Rapat',
                'tanggal' => '2026-01-12',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}