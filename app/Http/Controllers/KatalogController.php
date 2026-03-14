<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Kategori;
use Illuminate\Http\Request;

class KatalogController extends Controller
{
    public function index(Request $request)
    {
        $query = Barang::with('kategori');

        // Filter berdasarkan kategori
        if ($request->has('kategori') && $request->kategori != '') {
            $query->where('id_kategori', $request->kategori);
        }

        // Filter berdasarkan pencarian
        if ($request->has('cari') && $request->cari != '') {
            $query->where('nama_barang', 'like', '%' . $request->cari . '%');
        }

        $barang = $query->paginate(12);
        $kategori = Kategori::all();

        return view('katalog', compact('barang', 'kategori'));
    }

    public function show($id)
    {
        $barang = Barang::with('kategori')->findOrFail($id);
        return view('katalog-detail', compact('barang'));
    }
}
