<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CatatanAktivitas extends Model
{
    protected $table = 'catatan_aktivitas';
    protected $fillable = [
        'id_pengguna',
        'aktivitas',
        'tabel',
        'id_data',
        'nilai_lama',
        'nilai_baru',
        'alamat_ip',
        'peramban'
    ];
}
