<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Barang extends Model
{
    protected $table = 'BARANG'; // Sesuaikan dengan nama tabel di Oracle
    protected $primaryKey = 'ID';

    protected $fillable = [
        'KODE_BARANG',
        'NAMA_BARANG',
        'ID_KATEGORI',
        'UKURAN',
        'WARNA',
        'BAHAN',
        'DESKRIPSI',
        'HARGA_SEWA',
        'HARGA_DEPOSIT',
        'STATUS',
        'KONDISI',
        'FOTO',
        'CATATAN',
        'DIBUAT_OLEH'
    ];

    protected $casts = [
        'FOTO' => 'array',
    ];

    // ===== RELASI YANG DIPERLUKAN =====

    /**
     * Relasi ke Kategori
     */
    public function kategori()
    {
        return $this->belongsTo(Kategori::class, 'ID_KATEGORI', 'ID');
    }

    /**
     * Relasi ke pengguna yang membuat barang
     */
    public function pembuat()
    {
        return $this->belongsTo(Pengguna::class, 'DIBUAT_OLEH', 'ID');
    }

    /**
     * Relasi ke detail transaksi
     */
    public function detailTransaksi()
    {
        return $this->hasMany(DetailTransaksi::class, 'ID_BARANG', 'ID');
    }

    // ===== HELPER METHODS =====

    /**
     * Scope untuk barang tersedia
     */
    public function scopeTersedia($query)
    {
        return $query->where('STATUS', 'tersedia');
    }

    /**
     * Format harga ke Rupiah
     */
    public function getHargaSewaFormattedAttribute()
    {
        return 'Rp ' . number_format($this->HARGA_SEWA, 0, ',', '.');
    }
}
