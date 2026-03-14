@extends('layouts.app')

@section('title', 'Katalog Barang - Boesa Fashion Studio')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6">
                <h1 class="text-3xl font-bold mb-8">Katalog Barang</h1>
                
                <!-- Filter Kategori -->
                <div class="mb-6 flex gap-2">
                    <a href="{{ route('katalog') }}" class="px-4 py-2 bg-gray-200 rounded hover:bg-gray-300 {{ !request('kategori') ? 'bg-blue-500 text-white' : '' }}">
                        Semua
                    </a>
                    @foreach($kategori as $kat)
                        <a href="{{ route('katalog', ['kategori' => $kat->id]) }}" 
                           class="px-4 py-2 bg-gray-200 rounded hover:bg-gray-300 {{ request('kategori') == $kat->id ? 'bg-blue-500 text-white' : '' }}">
                            {{ $kat->nama_kategori }}
                        </a>
                    @endforeach
                </div>
                
                <!-- Grid Barang -->
                <div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-4 gap-6">
                    @forelse($barang as $item)
                        <div class="border rounded-lg p-4 shadow hover:shadow-lg transition">
                            @if($item->foto && count($item->foto) > 0)
                                <div class="h-48 bg-gray-200 mb-4 rounded">
                                    <img src="{{ asset('storage/'.$item->foto[0]) }}" class="w-full h-full object-cover rounded">
                                </div>
                            @else
                                <div class="h-48 bg-gray-200 mb-4 rounded flex items-center justify-center text-gray-500">
                                    No Image
                                </div>
                            @endif
                            
                            <h3 class="font-bold text-lg">{{ $item->nama_barang }}</h3>
                            <p class="text-sm text-gray-600">{{ $item->kategori->nama_kategori ?? '-' }} | {{ $item->ukuran ?? 'Free' }}</p>
                            <p class="text-blue-600 font-bold text-xl my-2">
                                Rp {{ number_format($item->harga_sewa, 0, ',', '.') }}
                            </p>
                            
                            @if($item->status == 'tersedia')
                                <span class="inline-block bg-green-100 text-green-800 text-xs px-2 py-1 rounded mb-2">Tersedia</span>
                            @else
                                <span class="inline-block bg-red-100 text-red-800 text-xs px-2 py-1 rounded mb-2">Disewa</span>
                            @endif
                            
                            <a href="{{ route('katalog.detail', $item->id) }}" 
                               class="block text-center bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600 mt-2">
                                Lihat Detail
                            </a>
                        </div>
                    @empty
                        <div class="col-span-full text-center py-8 text-gray-500">
                            Tidak ada barang ditemukan
                        </div>
                    @endforelse
                </div>
                
                <!-- Pagination -->
                <div class="mt-8">
                    {{ $barang->links() }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection