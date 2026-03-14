<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Barang;
use App\Models\Kategori;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;

class BarangController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Barang::with('kategori');

        // Filter berdasarkan kategori
        if ($request->has('kategori') && $request->kategori != '') {
            $query->where('ID_KATEGORI', $request->kategori); // HURUF BESAR
        }

        // Filter berdasarkan status
        if ($request->has('status') && $request->status != '') {
            $query->where('STATUS', $request->status); // HURUF BESAR
        }

        // Pencarian
        if ($request->has('cari') && $request->cari != '') {
            $query->where('NAMA_BARANG', 'like', '%' . $request->cari . '%'); // HURUF BESAR
        }

        $barang = $query->orderBy('CREATED_AT', 'desc')->paginate(10); // HURUF BESAR
        $kategori = Kategori::all();

        return view('admin.barang.index', compact('barang', 'kategori'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $kategori = Kategori::all();
        return view('admin.barang.create', compact('kategori'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Validasi dengan nama tabel Oracle
        $request->validate([
            'kode_barang' => 'required|string|max:20|unique:BARANG,KODE_BARANG', // HURUF BESAR
            'nama_barang' => 'required|string|max:100',
            'id_kategori' => 'required|exists:KATEGORI,ID', // HURUF BESAR
            'ukuran' => 'nullable|string|max:20',
            'warna' => 'nullable|string|max:50',
            'bahan' => 'nullable|string|max:100',
            'harga_sewa' => 'required|numeric|min:0',
            'harga_deposit' => 'required|numeric|min:0',
            'deskripsi' => 'nullable|string',
            'kondisi' => 'required|in:sangat_baik,baik,cukup,buruk',
            'foto.*' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        // Data dengan HURUF BESAR untuk Oracle
        $data = [
            'KODE_BARANG' => $request->kode_barang,
            'NAMA_BARANG' => $request->nama_barang,
            'ID_KATEGORI' => $request->id_kategori,
            'UKURAN' => $request->ukuran,
            'WARNA' => $request->warna,
            'BAHAN' => $request->bahan,
            'HARGA_SEWA' => $request->harga_sewa,
            'HARGA_DEPOSIT' => $request->harga_deposit,
            'DESKRIPSI' => $request->deskripsi,
            'KONDISI' => $request->kondisi,
            'STATUS' => 'tersedia', // Default status
            'DIBUAT_OLEH' => auth()->id(),
        ];

        // Handle upload multiple photos
        if ($request->hasFile('foto')) {
            $fotoPaths = [];
            foreach ($request->file('foto') as $foto) {
                $path = $foto->store('barang', 'public');
                $fotoPaths[] = $path;
            }
            $data['FOTO'] = json_encode($fotoPaths); // HURUF BESAR
        }

        try {
            // Log untuk debugging
            Log::info('Menyimpan barang:', $data);

            Barang::create($data);

            return redirect()->route('admin.barang.index')
                ->with('success', 'Barang berhasil ditambahkan.');
        } catch (\Exception $e) {
            Log::error('Error menambah barang: ' . $e->getMessage());

            return redirect()->back()
                ->withInput()
                ->with('error', 'Gagal menambahkan barang: ' . $e->getMessage());
        }
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $barang = Barang::with('kategori')->findOrFail($id);
        return view('admin.barang.show', compact('barang'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $barang = Barang::findOrFail($id);
        $kategori = Kategori::all();
        return view('admin.barang.edit', compact('barang', 'kategori'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $barang = Barang::findOrFail($id);

        $request->validate([
            'kode_barang' => 'required|string|max:20|unique:BARANG,KODE_BARANG,' . $id,
            'nama_barang' => 'required|string|max:100',
            'id_kategori' => 'required|exists:KATEGORI,ID',
            'ukuran' => 'nullable|string|max:20',
            'warna' => 'nullable|string|max:50',
            'bahan' => 'nullable|string|max:100',
            'harga_sewa' => 'required|numeric|min:0',
            'harga_deposit' => 'required|numeric|min:0',
            'deskripsi' => 'nullable|string',
            'kondisi' => 'required|in:sangat_baik,baik,cukup,buruk',
            'status' => 'required|in:tersedia,disewa,perawatan,hilang',
            'foto.*' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $data = [
            'KODE_BARANG' => $request->kode_barang,
            'NAMA_BARANG' => $request->nama_barang,
            'ID_KATEGORI' => $request->id_kategori,
            'UKURAN' => $request->ukuran,
            'WARNA' => $request->warna,
            'BAHAN' => $request->bahan,
            'HARGA_SEWA' => $request->harga_sewa,
            'HARGA_DEPOSIT' => $request->harga_deposit,
            'DESKRIPSI' => $request->deskripsi,
            'KONDISI' => $request->kondisi,
            'STATUS' => $request->status,
        ];

        // Handle upload photos baru
        if ($request->hasFile('foto')) {
            // Hapus foto lama
            if ($barang->FOTO) {
                $oldPhotos = json_decode($barang->FOTO, true);
                foreach ($oldPhotos as $oldPhoto) {
                    Storage::disk('public')->delete($oldPhoto);
                }
            }

            $fotoPaths = [];
            foreach ($request->file('foto') as $foto) {
                $path = $foto->store('barang', 'public');
                $fotoPaths[] = $path;
            }
            $data['FOTO'] = json_encode($fotoPaths);
        }

        try {
            $barang->update($data);

            return redirect()->route('admin.barang.index')
                ->with('success', 'Barang berhasil diperbarui.');
        } catch (\Exception $e) {
            Log::error('Error update barang: ' . $e->getMessage());

            return redirect()->back()
                ->withInput()
                ->with('error', 'Gagal memperbarui barang: ' . $e->getMessage());
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $barang = Barang::findOrFail($id);

        // Cek apakah barang sedang disewa
        if ($barang->STATUS === 'disewa') {
            return redirect()->route('admin.barang.index')
                ->with('error', 'Barang tidak dapat dihapus karena sedang disewa.');
        }

        // Hapus foto
        if ($barang->FOTO) {
            $photos = json_decode($barang->FOTO, true);
            foreach ($photos as $photo) {
                Storage::disk('public')->delete($photo);
            }
        }

        $barang->delete();

        return redirect()->route('admin.barang.index')
            ->with('success', 'Barang berhasil dihapus.');
    }

    /**
     * Update status barang.
     */
    public function updateStatus(Request $request, $id)
    {
        $barang = Barang::findOrFail($id);

        $request->validate([
            'status' => 'required|in:tersedia,disewa,perawatan,hilang',
        ]);

        $barang->update([
            'STATUS' => $request->status,
        ]);

        return response()->json(['success' => true]);
    }
}
