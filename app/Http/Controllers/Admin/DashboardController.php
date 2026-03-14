<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pengguna;
use App\Models\Barang;
use App\Models\Kategori;
use App\Models\Transaksi;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $data = [
            'total_staff' => Pengguna::where('peran', 'karyawan')->count(),
            'total_pelanggan' => Pengguna::where('peran', 'pelanggan')->count(),
            'total_barang' => Barang::count(),
            'total_kategori' => Kategori::count(),
            'transaksi_aktif' => Transaksi::where('status', 'berjalan')->count(),
            'transaksi_selesai' => Transaksi::where('status', 'selesai')->count(),
            'barang_tersedia' => Barang::where('status', 'tersedia')->count(),
            'barang_disewa' => Barang::where('status', 'disewa')->count(),
        ];

        $transaksi_terbaru = Transaksi::with('pelanggan')->latest()->take(5)->get();

        return view('admin.dashboard', compact('data', 'transaksi_terbaru'));
    }
}
