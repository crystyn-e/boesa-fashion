<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Pengguna extends Authenticatable
{
    use Notifiable;

    protected $table = 'PENGGUNA';
    protected $primaryKey = 'ID';
    public $incrementing = true;
    protected $keyType = 'int';
    public $timestamps = true;
    const CREATED_AT = 'CREATED_AT';
    const UPDATED_AT = 'UPDATED_AT';

    protected $fillable = [
        'NAMA_PENGGUNA',
        'KATA_SANDI',
        'EMAIL',
        'NOMOR_TELEPON',
        'NAMA_LENGKAP',
        'PERAN',
        'NOMOR_KTP',
        'ALAMAT',
        'AKTIF',
        'TERAKHIR_MASUK'
    ];

    protected $hidden = [
        'KATA_SANDI',
        'remember_token',
    ];

    /**
     * Override kolom password default.
     */
    public function getAuthPassword()
    {
        return $this->KATA_SANDI;
    }

    /**
     * Override nama kolom username untuk login.
     */
    public function getAuthIdentifierName()
    {
        return 'EMAIL';
    }

    /**
     * Untuk remember token.
     */
    public function getRememberToken()
    {
        return $this->remember_token;
    }

    public function setRememberToken($value)
    {
        $this->remember_token = $value;
    }

    public function getRememberTokenName()
    {
        return 'remember_token';
    }

    /**
     * TAMBAHKAN INI UNTUK MENGATASI MASALAH AKSES PROPERTY
     */
    public function __get($key)
    {
        // Coba ambil dengan huruf besar dulu
        $upperKey = strtoupper($key);
        if (property_exists($this, $upperKey)) {
            return $this->$upperKey;
        }

        // Fallback ke default
        return parent::__get($key);
    }

    public function __set($key, $value)
    {
        // Coba set dengan huruf besar dulu
        $upperKey = strtoupper($key);
        if (property_exists($this, $upperKey)) {
            $this->$upperKey = $value;
        } else {
            parent::__set($key, $value);
        }
    }
}
