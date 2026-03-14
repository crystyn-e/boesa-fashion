<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaksi extends Model
{
    protected $table = 'transaksi';
    protected $fillable = [
        'nomor_faktur',
        'id_pelanggan',
        'id_karyawan',
        'total_harga',
        'jumlah_dibayar',
        'cara_bayar',
        'status_bayar',
        'jenis_jaminan',
        'nilai_jaminan',
        'nomor_ktp_jaminan',
        'jaminan_diterima',
        'jaminan_dikembalikan',
        'tanggal_sewa',
        'tanggal_kembali',
        'tanggal_dikembalikan',
        'hari_telat',
        'total_denda',
        'denda_dibayar',
        'denda_dibayar_tanggal',
        'status',
        'catatan',
        'lokasi_kwitansi'
    ];
}
