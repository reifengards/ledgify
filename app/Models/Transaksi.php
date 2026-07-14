<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaksi extends Model
{
    // Mendaftarkan kolom agar bisa diinput secara massal
    protected $fillable = ['jenis', 'nominal', 'keterangan', 'tanggal'];
}