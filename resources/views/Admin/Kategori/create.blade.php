@extends('layouts.app')

@section('title', 'Tambah Kategori - Boesa Fashion')

@section('content')
<!-- Header -->
<div class="relative bg-gradient-to-r from-amber-500 to-pink-500 text-white py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h1 class="text-2xl font-bold">Tambah Kategori Baru</h1>
        <p class="text-amber-100 mt-1">Buat kategori untuk mengelompokkan barang</p>
    </div>
</div>

<div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="bg-white rounded-2xl shadow-lg p-8">
        <!-- Form -->
        <form method="POST" action="{{ route('admin.kategori.store') }}" class="space-y-6">
            @csrf
            
            <!-- Nama Kategori -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Nama Kategori <span class="text-red-500">*</span></label>
                <input type="text" name="nama_kategori" value="{{ old('nama_kategori') }}" 
                       class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-amber-500 focus:border-amber-500 transition-all @error('nama_kategori') border-red-500 @enderror"
                       placeholder="Contoh: Jas, Gaun, Sepatu" required>
                @error('nama_kategori')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Keterangan -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Keterangan</label>
                <textarea name="keterangan" rows="4" 
                          class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-amber-500 focus:border-amber-500 transition-all"
                          placeholder="Deskripsi kategori (opsional)">{{ old('keterangan') }}</textarea>
                @error('keterangan')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Submit Button -->
            <div class="pt-4">
                <button type="submit" 
                        class="w-full bg-gradient-to-r from-amber-500 to-pink-500 text-white font-bold py-4 rounded-xl hover:from-amber-600 hover:to-pink-600 transition-all transform hover:scale-105 shadow-lg">
                    Simpan Kategori
                </button>
            </div>
        </form>
    </div>
</div>
@endsection