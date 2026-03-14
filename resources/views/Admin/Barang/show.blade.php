@extends('layouts.app')

@section('title', 'Detail Barang - Boesa Fashion')

@section('content')
<!-- Header -->
<div class="relative bg-gradient-to-r from-amber-500 to-pink-500 text-white py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center">
            <div>
                <h1 class="text-2xl font-bold">Detail Barang</h1>
                <p class="text-amber-100 mt-1">{{ $barang->NAMA_BARANG }}</p>
            </div>
            <div class="flex space-x-3">
                <a href="{{ route('admin.barang.edit', $barang->ID) }}" 
                   class="bg-white text-amber-600 px-5 py-2.5 rounded-lg font-semibold hover:bg-amber-50 transition-all flex items-center gap-2 shadow-lg">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                    </svg>
                    Edit
                </a>
                <a href="{{ route('admin.barang.index') }}" 
                   class="bg-white text-gray-600 px-5 py-2.5 rounded-lg font-semibold hover:bg-gray-50 transition-all flex items-center gap-2 shadow-lg">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                    </svg>
                    Kembali
                </a>
            </div>
        </div>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="bg-white rounded-2xl shadow-lg overflow-hidden">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 p-8">
            <!-- Foto Barang -->
            <div class="lg:col-span-1">
                <div class="bg-gray-50 rounded-xl p-4">
                    @if($barang->FOTO && json_decode($barang->FOTO))
                        <div class="grid grid-cols-2 gap-2">
                            @foreach(json_decode($barang->FOTO) as $foto)
                                <img src="{{ asset('storage/'.$foto) }}" 
                                     alt="{{ $barang->NAMA_BARANG }}"
                                     class="w-full h-32 object-cover rounded-lg shadow-md hover:scale-105 transition-transform cursor-pointer"
                                     onclick="showImageModal('{{ asset('storage/'.$foto) }}')">
                            @endforeach
                        </div>
                    @else
                        <div class="w-full h-48 bg-gray-200 rounded-lg flex items-center justify-center">
                            <svg class="w-16 h-16 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Detail Barang -->
            <div class="lg:col-span-2">
                <h2 class="text-2xl font-bold text-gray-800 mb-6">Informasi Barang</h2>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <p class="text-sm text-gray-500">Kode Barang</p>
                        <p class="text-lg font-semibold text-amber-600">{{ $barang->KODE_BARANG }}</p>
                    </div>
                    
                    <div>
                        <p class="text-sm text-gray-500">Nama Barang</p>
                        <p class="text-lg font-semibold">{{ $barang->NAMA_BARANG }}</p>
                    </div>
                    
                    <div>
                        <p class="text-sm text-gray-500">Kategori</p>
                        <p class="text-lg">{{ $barang->kategori->NAMA_KATEGORI ?? '-' }}</p>
                    </div>
                    
                    <div>
                        <p class="text-sm text-gray-500">Ukuran</p>
                        <p class="text-lg">{{ $barang->UKURAN ?? '-' }}</p>
                    </div>
                    
                    <div>
                        <p class="text-sm text-gray-500">Warna</p>
                        <p class="text-lg">{{ $barang->WARNA ?? '-' }}</p>
                    </div>
                    
                    <div>
                        <p class="text-sm text-gray-500">Bahan</p>
                        <p class="text-lg">{{ $barang->BAHAN ?? '-' }}</p>
                    </div>
                    
                    <div>
                        <p class="text-sm text-gray-500">Harga Sewa</p>
                        <p class="text-lg font-semibold text-amber-600">Rp {{ number_format($barang->HARGA_SEWA, 0, ',', '.') }}</p>
                    </div>
                    
                    <div>
                        <p class="text-sm text-gray-500">Harga Deposit</p>
                        <p class="text-lg font-semibold text-amber-600">Rp {{ number_format($barang->HARGA_DEPOSIT, 0, ',', '.') }}</p>
                    </div>
                    
                    <div>
                        <p class="text-sm text-gray-500">Status</p>
                        <p class="text-lg">
                            @if($barang->STATUS == 'tersedia')
                                <span class="px-3 py-1 bg-green-100 text-green-600 rounded-full text-sm">Tersedia</span>
                            @elseif($barang->STATUS == 'disewa')
                                <span class="px-3 py-1 bg-yellow-100 text-yellow-600 rounded-full text-sm">Disewa</span>
                            @elseif($barang->STATUS == 'perawatan')
                                <span class="px-3 py-1 bg-orange-100 text-orange-600 rounded-full text-sm">Perawatan</span>
                            @else
                                <span class="px-3 py-1 bg-red-100 text-red-600 rounded-full text-sm">Hilang</span>
                            @endif
                        </p>
                    </div>
                    
                    <div>
                        <p class="text-sm text-gray-500">Kondisi</p>
                        <p class="text-lg">
                            @if($barang->KONDISI == 'sangat_baik')
                                <span class="text-green-600">Sangat Baik</span>
                            @elseif($barang->KONDISI == 'baik')
                                <span class="text-blue-600">Baik</span>
                            @elseif($barang->KONDISI == 'cukup')
                                <span class="text-yellow-600">Cukup</span>
                            @else
                                <span class="text-red-600">Buruk</span>
                            @endif
                        </p>
                    </div>
                    
                    <div>
                        <p class="text-sm text-gray-500">Dibuat Oleh</p>
                        <p class="text-lg">{{ $barang->pembuat->NAMA_LENGKAP ?? '-' }}</p>
                    </div>
                    
                    <div>
                        <p class="text-sm text-gray-500">Tanggal Dibuat</p>
                        <p class="text-lg">{{ $barang->created_at ? date('d/m/Y H:i', strtotime($barang->created_at)) : '-' }}</p>
                    </div>
                </div>
                
                @if($barang->DESKRIPSI)
                <div class="mt-6">
                    <p class="text-sm text-gray-500 mb-2">Deskripsi</p>
                    <div class="bg-gray-50 p-4 rounded-lg">
                        <p class="text-gray-700">{{ $barang->DESKRIPSI }}</p>
                    </div>
                </div>
                @endif
                
                @if($barang->CATATAN)
                <div class="mt-4">
                    <p class="text-sm text-gray-500 mb-2">Catatan</p>
                    <div class="bg-yellow-50 p-4 rounded-lg">
                        <p class="text-yellow-700">{{ $barang->CATATAN }}</p>
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Modal untuk Preview Gambar -->
<div id="imageModal" class="fixed inset-0 z-50 hidden" onclick="closeImageModal()">
    <div class="absolute inset-0 bg-black/70 backdrop-blur-sm"></div>
    <div class="absolute inset-0 flex items-center justify-center p-4">
        <div class="relative max-w-4xl max-h-full">
            <button onclick="closeImageModal()" class="absolute -top-10 right-0 text-white hover:text-amber-300">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
            <img id="modalImage" src="" alt="Preview" class="max-w-full max-h-[80vh] rounded-lg shadow-2xl">
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
function showImageModal(src) {
    document.getElementById('modalImage').src = src;
    document.getElementById('imageModal').classList.remove('hidden');
    document.body.style.overflow = 'hidden';
}

function closeImageModal() {
    document.getElementById('imageModal').classList.add('hidden');
    document.body.style.overflow = 'unset';
}

document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        closeImageModal();
    }
});
</script>
@endpush