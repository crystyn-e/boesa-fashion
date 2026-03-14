<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pengguna;
use App\Models\Transaksi;
use Illuminate\Http\Request;

class PenggunaController extends Controller
{
    /**
     * Display a listing of pelanggan.
     */
    public function index(Request $request)
    {
        $query = Pengguna::where('peran', 'pelanggan');

        if ($request->has('cari')) {
            $query->where(function ($q) use ($request) {
                $q->where('nama_lengkap', 'like', '%' . $request->cari . '%')
                    ->orWhere('email', 'like', '%' . $request->cari . '%')
                    ->orWhere('nomor_telepon', 'like', '%' . $request->cari . '%');
            });
        }

        $pelanggan = $query->orderBy('created_at', 'desc')->paginate(10);

        return view('admin.pelanggan.index', compact('pelanggan'));
    }

    /**
     * Display the specified pelanggan.
     */
    public function show($id)
    {
        $pelanggan = Pengguna::where('peran', 'pelanggan')->findOrFail($id);
        $riwayatTransaksi = Transaksi::with('detailTransaksi.barang')
            ->where('id_pelanggan', $id)
            ->orderBy('created_at', 'desc')
            ->get();

        return view('admin.pelanggan.show', compact('pelanggan', 'riwayatTransaksi'));
    }

    /**
     * Remove the specified pelanggan from storage.
     */
    public function destroy($id)
    {
        $pelanggan = Pengguna::where('peran', 'pelanggan')->findOrFail($id);

        // Cek apakah pelanggan memiliki transaksi aktif
        if (Transaksi::where('id_pelanggan', $id)
            ->whereIn('status', ['draf', 'berjalan'])
            ->exists()
        ) {
            return redirect()->route('admin.pelanggan.index')
                ->with('error', 'Pelanggan tidak dapat dihapus karena memiliki transaksi aktif.');
        }

        $pelanggan->delete();

        return redirect()->route('admin.pelanggan.index')
            ->with('success', 'Pelanggan berhasil dihapus.');
    }

    /**
     * Toggle status pelanggan (aktif/nonaktif).
     */
    public function toggleStatus($id)
    {
        $pelanggan = Pengguna::where('peran', 'pelanggan')->findOrFail($id);
        $pelanggan->update([
            'aktif' => !$pelanggan->aktif
        ]);

        $status = $pelanggan->aktif ? 'diaktifkan' : 'dinonaktifkan';

        return redirect()->route('admin.pelanggan.index')
            ->with('success', "Status pelanggan berhasil {$status}.");
    }
}
