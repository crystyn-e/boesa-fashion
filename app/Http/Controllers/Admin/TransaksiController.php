<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Transaksi;
use App\Models\Pengguna;
use App\Models\Barang;
use Illuminate\Http\Request;

class TransaksiController extends Controller
{
    /**
     * Display a listing of transactions.
     */
    public function index(Request $request)
    {
        $query = Transaksi::with('pelanggan', 'karyawan');

        // Filter berdasarkan status
        if ($request->has('status') && $request->status != '') {
            $query->where('status', $request->status);
        }

        // Filter berdasarkan tanggal
        if ($request->has('dari_tanggal') && $request->dari_tanggal != '') {
            $query->whereDate('created_at', '>=', $request->dari_tanggal);
        }

        if ($request->has('sampai_tanggal') && $request->sampai_tanggal != '') {
            $query->whereDate('created_at', '<=', $request->sampai_tanggal);
        }

        // Pencarian
        if ($request->has('cari') && $request->cari != '') {
            $query->where(function ($q) use ($request) {
                $q->where('nomor_faktur', 'like', '%' . $request->cari . '%')
                    ->orWhereHas('pelanggan', function ($pelanggan) use ($request) {
                        $pelanggan->where('nama_lengkap', 'like', '%' . $request->cari . '%');
                    });
            });
        }

        $transaksi = $query->orderBy('created_at', 'desc')->paginate(15);

        return view('admin.transaksi.index', compact('transaksi'));
    }

    /**
     * Display the specified transaction.
     */
    public function show($id)
    {
        $transaksi = Transaksi::with('pelanggan', 'karyawan', 'detailTransaksi.barang')
            ->findOrFail($id);

        return view('admin.transaksi.show', compact('transaksi'));
    }

    /**
     * Update transaction status.
     */
    public function updateStatus(Request $request, $id)
    {
        $transaksi = Transaksi::findOrFail($id);

        $request->validate([
            'status' => 'required|in:draf,berjalan,selesai,telat,batal',
        ]);

        $transaksi->update([
            'status' => $request->status,
        ]);

        return redirect()->route('admin.transaksi.show', $id)
            ->with('success', 'Status transaksi berhasil diperbarui.');
    }

    /**
     * Generate report.
     */
    public function report(Request $request)
    {
        $dari = $request->get('dari', now()->startOfMonth()->toDateString());
        $sampai = $request->get('sampai', now()->toDateString());

        $transaksi = Transaksi::whereBetween('created_at', [$dari, $sampai])
            ->orderBy('created_at', 'desc')
            ->get();

        $totalPendapatan = $transaksi->sum('total_harga');
        $totalDenda = $transaksi->sum('total_denda');
        $jumlahTransaksi = $transaksi->count();

        return view('admin.transaksi.report', compact(
            'transaksi',
            'dari',
            'sampai',
            'totalPendapatan',
            'totalDenda',
            'jumlahTransaksi'
        ));
    }
}
