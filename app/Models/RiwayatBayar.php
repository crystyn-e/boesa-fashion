<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RiwayatBayar extends Model
{
    protected $table = 'riwayat_bayar';
    protected $fillable = [
        'id_transaksi',
        'jenis_bayar',
        'jumlah_bayar',
        'cara_bayar',
        'nomor_kwitansi',
        'keterangan',
        'tanggal_bayar',
        'diverifikasi_oleh'
    ];
}
