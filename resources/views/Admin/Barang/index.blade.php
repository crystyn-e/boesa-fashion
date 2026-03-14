@extends('layouts.app')

@section('title', 'Manajemen Barang - Boesa Fashion')

@section('content')
<!-- Header -->
<div class="relative bg-gradient-to-r from-amber-500 to-pink-500 text-white py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center">
            <div>
                <h1 class="text-2xl font-bold">Manajemen Barang</h1>
                <p class="text-amber-100 mt-1">Kelola inventaris barang sewa</p>
            </div>
            <a href="{{ route('admin.barang.create') }}" 
               class="bg-white text-amber-600 px-5 py-2.5 rounded-lg font-semibold hover:bg-amber-50 transition-all flex items-center gap-2 shadow-lg">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                </svg>
                Tambah Barang
            </a>
        </div>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <!-- Filter & Search -->
    <div class="bg-white rounded-2xl shadow-lg p-6 mb-8">
        <form method="GET" action="{{ route('admin.barang.index') }}" class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Kategori</label>
                <select name="kategori" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500">
                    <option value="">Semua Kategori</option>
                    @foreach($kategori as $kat)
                        <option value="{{ $kat->ID }}" {{ request('kategori') == $kat->ID ? 'selected' : '' }}>
                            {{ $kat->NAMA_KATEGORI }}
                        </option>
                    @endforeach
                </select>
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Status</label>
                <select name="status" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500">
                    <option value="">Semua Status</option>
                    <option value="tersedia" {{ request('status') == 'tersedia' ? 'selected' : '' }}>Tersedia</option>
                    <option value="disewa" {{ request('status') == 'disewa' ? 'selected' : '' }}>Disewa</option>
                    <option value="perawatan" {{ request('status') == 'perawatan' ? 'selected' : '' }}>Perawatan</option>
                    <option value="hilang" {{ request('status') == 'hilang' ? 'selected' : '' }}>Hilang</option>
                </select>
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Pencarian</label>
                <input type="text" name="cari" value="{{ request('cari') }}" 
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500"
                       placeholder="Cari nama barang...">
            </div>
            
            <div class="flex items-end">
                <button type="submit" class="w-full bg-amber-500 text-white px-4 py-2 rounded-lg hover:bg-amber-600 transition-colors">
                    Filter
                </button>
            </div>
        </form>
    </div>

    <!-- Success/Error Messages -->
    @if(session('success'))
        <div class="mb-6 bg-green-100 border-l-4 border-green-500 text-green-700 px-4 py-3 rounded-lg">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="mb-6 bg-red-100 border-l-4 border-red-500 text-red-700 px-4 py-3 rounded-lg">
            {{ session('error') }}
        </div>
    @endif

    <!-- Table -->
    <div class="bg-white rounded-2xl shadow-lg overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">No</th>
                        <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kode</th>
                        <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama Barang</th>
                        <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kategori</th>
                        <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Ukuran</th>
                        <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Harga Sewa</th>
                        <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                        <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kondisi</th>
                        <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($barang as $index => $b)
                    <tr class="hover:bg-gray-50 transition-colors">
                        <td class="px-6 py-4 text-sm text-gray-600">{{ $barang->firstItem() + $index }}</td>
                        <td class="px-6 py-4 text-sm font-medium text-amber-600">{{ $b->KODE_BARANG }}</td>
                        <td class="px-6 py-4 text-sm text-gray-800">{{ $b->NAMA_BARANG }}</td>
                        <td class="px-6 py-4 text-sm text-gray-600">{{ optional($b->kategori)->NAMA_KATEGORI ?? '-' }}</td>
                        <td class="px-6 py-4 text-sm text-gray-600">{{ $b->UKURAN ?? '-' }}</td>
                        <td class="px-6 py-4 text-sm text-gray-600">Rp {{ number_format($b->HARGA_SEWA, 0, ',', '.') }}</td>
                        <td class="px-6 py-4">
                            @if($b->STATUS == 'tersedia')
                                <span class="px-3 py-1 bg-green-100 text-green-600 text-xs rounded-full">Tersedia</span>
                            @elseif($b->STATUS == 'disewa')
                                <span class="px-3 py-1 bg-yellow-100 text-yellow-600 text-xs rounded-full">Disewa</span>
                            @elseif($b->STATUS == 'perawatan')
                                <span class="px-3 py-1 bg-orange-100 text-orange-600 text-xs rounded-full">Perawatan</span>
                            @elseif($b->STATUS == 'hilang')
                                <span class="px-3 py-1 bg-red-100 text-red-600 text-xs rounded-full">Hilang</span>
                            @else
                                <span class="px-3 py-1 bg-gray-100 text-gray-600 text-xs rounded-full">{{ $b->STATUS }}</span>
                            @endif
                        </td>
                        <td class="px-6 py-4">
                            @if($b->KONDISI == 'sangat_baik')
                                <span class="px-3 py-1 bg-green-100 text-green-600 text-xs rounded-full">Sangat Baik</span>
                            @elseif($b->KONDISI == 'baik')
                                <span class="px-3 py-1 bg-blue-100 text-blue-600 text-xs rounded-full">Baik</span>
                            @elseif($b->KONDISI == 'cukup')
                                <span class="px-3 py-1 bg-yellow-100 text-yellow-600 text-xs rounded-full">Cukup</span>
                            @elseif($b->KONDISI == 'buruk')
                                <span class="px-3 py-1 bg-red-100 text-red-600 text-xs rounded-full">Buruk</span>
                            @else
                                <span class="px-3 py-1 bg-gray-100 text-gray-600 text-xs rounded-full">{{ $b->KONDISI }}</span>
                            @endif
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex items-center space-x-3">
                                <!-- Link Edit -->
                                <a href="{{ route('admin.barang.edit', ['barang' => $b->ID]) }}" 
                                   class="text-amber-600 hover:text-amber-800 transition-colors"
                                   title="Edit">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                    </svg>
                                </a>
                                
                                <!-- Link Detail -->
                                <a href="{{ route('admin.barang.show', ['barang' => $b->ID]) }}" 
                                   class="text-blue-600 hover:text-blue-800 transition-colors"
                                   title="Detail">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                    </svg>
                                </a>
                                
                                <!-- Form Delete -->
                                <form action="{{ route('admin.barang.destroy', ['barang' => $b->ID]) }}" method="POST" 
                                      onsubmit="return confirm('Yakin ingin menghapus barang ini?')"
                                      class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-800 transition-colors" title="Hapus">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                        </svg>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="9" class="px-6 py-8 text-center text-gray-500">
                            <svg class="w-16 h-16 mx-auto text-gray-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                            </svg>
                            <p class="text-lg">Belum ada barang.</p>
                            <a href="{{ route('admin.barang.create') }}" class="text-amber-600 hover:text-amber-800 mt-2 inline-block">
                                Tambah barang sekarang
                            </a>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <!-- Pagination -->
        @if($barang->hasPages())
        <div class="px-6 py-4 border-t border-gray-200">
            {{ $barang->links() }}
        </div>
        @endif
    </div>
</div>
@endsection