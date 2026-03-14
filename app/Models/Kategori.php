<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kategori extends Model
{
    protected $table = 'KATEGORI'; // Sesuaikan dengan nama tabel di Oracle
    protected $primaryKey = 'ID';

    protected $fillable = [
        'NAMA_KATEGORI',
        'KETERANGAN'
    ];

    // Relasi ke Barang
    public function barang()
    {
        return $this->hasMany(Barang::class, 'ID_KATEGORI', 'ID');
    }

    // Helper untuk menghitung jumlah barang
    public function getJumlahBarangAttribute()
    {
        return $this->barang()->count();
    }
}
