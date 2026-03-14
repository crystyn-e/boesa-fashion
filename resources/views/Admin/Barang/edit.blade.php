@extends('layouts.app')

@section('title', 'Edit Barang - Boesa Fashion')

@section('content')
<!-- Header -->
<div class="relative bg-gradient-to-r from-amber-500 to-pink-500 text-white py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h1 class="text-2xl font-bold">Edit Barang</h1>
        <p class="text-amber-100 mt-1">Perbarui data barang</p>
    </div>
</div>

<div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="bg-white rounded-2xl shadow-lg p-8">
        <!-- Form -->
        <form method="POST" action="{{ route('admin.barang.update', $barang->id) }}" enctype="multipart/form-data" class="space-y-6">
            @csrf
            @method('PUT')
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Kode Barang -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Kode Barang <span class="text-red-500">*</span></label>
                    <input type="text" name="kode_barang" value="{{ old('kode_barang', $barang->kode_barang) }}" 
                           class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-amber-500 focus:border-amber-500 transition-all"
                           required>
                    @error('kode_barang')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Nama Barang -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Nama Barang <span class="text-red-500">*</span></label>
                    <input type="text" name="nama_barang" value="{{ old('nama_barang', $barang->nama_barang) }}" 
                           class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-amber-500 focus:border-amber-500 transition-all"
                           required>
                    @error('nama_barang')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Kategori -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Kategori <span class="text-red-500">*</span></label>
                    <select name="id_kategori" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-amber-500 focus:border-amber-500" required>
                        <option value="">Pilih Kategori</option>
                        @foreach($kategori as $kat)
                            <option value="{{ $kat->id }}" {{ old('id_kategori', $barang->id_kategori) == $kat->id ? 'selected' : '' }}>
                                {{ $kat->nama_kategori }}
                            </option>
                        @endforeach
                    </select>
                    @error('id_kategori')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Ukuran -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Ukuran</label>
                    <input type="text" name="ukuran" value="{{ old('ukuran', $barang->ukuran) }}" 
                           class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-amber-500 focus:border-amber-500 transition-all">
                    @error('ukuran')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Warna -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Warna</label>
                    <input type="text" name="warna" value="{{ old('warna', $barang->warna) }}" 
                           class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-amber-500 focus:border-amber-500 transition-all">
                    @error('warna')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Bahan -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Bahan</label>
                    <input type="text" name="bahan" value="{{ old('bahan', $barang->bahan) }}" 
                           class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-amber-500 focus:border-amber-500 transition-all">
                    @error('bahan')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Harga Sewa -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Harga Sewa <span class="text-red-500">*</span></label>
                    <input type="number" name="harga_sewa" value="{{ old('harga_sewa', $barang->harga_sewa) }}" 
                           class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-amber-500 focus:border-amber-500 transition-all"
                           required>
                    @error('harga_sewa')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Harga Deposit -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Harga Deposit <span class="text-red-500">*</span></label>
                    <input type="number" name="harga_deposit" value="{{ old('harga_deposit', $barang->harga_deposit) }}" 
                           class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-amber-500 focus:border-amber-500 transition-all"
                           required>
                    @error('harga_deposit')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Kondisi -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Kondisi <span class="text-red-500">*</span></label>
                    <select name="kondisi" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-amber-500 focus:border-amber-500" required>
                        <option value="">Pilih Kondisi</option>
                        <option value="sangat_baik" {{ old('kondisi', $barang->kondisi) == 'sangat_baik' ? 'selected' : '' }}>Sangat Baik</option>
                        <option value="baik" {{ old('kondisi', $barang->kondisi) == 'baik' ? 'selected' : '' }}>Baik</option>
                        <option value="cukup" {{ old('kondisi', $barang->kondisi) == 'cukup' ? 'selected' : '' }}>Cukup</option>
                        <option value="buruk" {{ old('kondisi', $barang->kondisi) == 'buruk' ? 'selected' : '' }}>Buruk</option>
                    </select>
                    @error('kondisi')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Status -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Status</label>
                    <select name="status" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-amber-500 focus:border-amber-500">
                        <option value="tersedia" {{ old('status', $barang->status) == 'tersedia' ? 'selected' : '' }}>Tersedia</option>
                        <option value="disewa" {{ old('status', $barang->status) == 'disewa' ? 'selected' : '' }}>Disewa</option>
                        <option value="perawatan" {{ old('status', $barang->status) == 'perawatan' ? 'selected' : '' }}>Perawatan</option>
                        <option value="hilang" {{ old('status', $barang->status) == 'hilang' ? 'selected' : '' }}>Hilang</option>
                    </select>
                </div>
            </div>

            <!-- Deskripsi -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Deskripsi</label>
                <textarea name="deskripsi" rows="4" 
                          class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-amber-500 focus:border-amber-500 transition-all">{{ old('deskripsi', $barang->deskripsi) }}</textarea>
                @error('deskripsi')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Foto -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Foto Barang</label>
                
                @if($barang->foto)
                    <div class="mb-4 grid grid-cols-4 gap-4">
                        @foreach(json_decode($barang->foto, true) as $foto)
                            <div class="relative">
                                <img src="{{ asset('storage/'.$foto) }}" class="w-full h-24 object-cover rounded-lg">
                            </div>
                        @endforeach
                    </div>
                @endif
                
                <input type="file" name="foto[]" multiple accept="image/*"
                       class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-amber-500 focus:border-amber-500 transition-all">
                <p class="text-xs text-gray-500 mt-1">Upload foto baru akan mengganti foto lama. Bisa upload lebih dari 1 foto.</p>
                @error('foto.*')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Submit Button -->
            <div class="pt-6">
                <button type="submit" 
                        class="w-full bg-gradient-to-r from-amber-500 to-pink-500 text-white font-bold py-4 rounded-xl hover:from-amber-600 hover:to-pink-600 transition-all transform hover:scale-105 shadow-lg">
                    Update Barang
                </button>
            </div>
        </form>
    </div>
</div>
@endsection