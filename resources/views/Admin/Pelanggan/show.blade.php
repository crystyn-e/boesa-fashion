@extends('layouts.app')

@section('title', 'Detail Pelanggan - Boesa Fashion')

@section('content')
<!-- Header -->
<div class="relative bg-gradient-to-r from-amber-500 to-pink-500 text-white py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center">
            <div>
                <h1 class="text-2xl font-bold">Detail Pelanggan</h1>
                <p class="text-amber-100 mt-1">Informasi lengkap pelanggan</p>
            </div>
            <a href="{{ route('admin.pelanggan.index') }}" 
               class="bg-white text-amber-600 px-5 py-2.5 rounded-lg font-semibold hover:bg-amber-50 transition-all flex items-center gap-2 shadow-lg">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
                Kembali
            </a>
        </div>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <!-- Info Pelanggan -->
    <div class="bg-white rounded-2xl shadow-lg p-6 mb-8">
        <h2 class="text-xl font-bold text-amber-800 mb-4">Data Pelanggan</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <p class="text-sm text-gray-500">Nama Lengkap</p>
                <p class="text-lg font-semibold">{{ $pelanggan->nama_lengkap }}</p>
            </div>
            <div>
                <p class="text-sm text-gray-500">Email</p>
                <p class="text-lg">{{ $pelanggan->email }}</p>
            </div>
            <div>
                <p class="text-sm text-gray-500">Nomor Telepon</p>
                <p class="text-lg">{{ $pelanggan->nomor_telepon ?? '-' }}</p>
            </div>
            <div>
                <p class="text-sm text-gray-500">Nomor KTP</p>
                <p class="text-lg">{{ $pelanggan->nomor_ktp ?? '-' }}</p>
            </div>
            <div>
                <p class="text-sm text-gray-500">Alamat</p>
                <p class="text-lg">{{ $pelanggan->alamat ?? '-' }}</p>
            </div>
            <div>
                <p class="text-sm text-gray-500">Status</p>
                <p class="text-lg">
                    @if($pelanggan->aktif)
                        <span class="px-3 py-1 bg-green-100 text-green-600 text-sm rounded-full">Aktif</span>
                    @else
                        <span class="px-3 py-1 bg-red-100 text-red-600 text-sm rounded-full">Nonaktif</span>
                    @endif
                </p>
            </div>
            <div>
                <p class="text-sm text-gray-500">Terdaftar Sejak</p>
                <p class="text-lg">{{ $pelanggan->created_at ? date('d M Y', strtotime($pelanggan->created_at)) : '-' }}</p>
            </div>
        </div>
    </div>

    <!-- Riwayat Transaksi -->
    <div class="bg-white rounded-2xl shadow-lg p-6">
        <h2 class="text-xl font-bold text-amber-800 mb-4">Riwayat Transaksi</h2>
        
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">No. Faktur</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Tanggal</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Barang</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Total</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($riwayatTransaksi as $transaksi)
                    <tr>
                        <td class="px-4 py-3 text-sm text-amber-600">{{ $transaksi->nomor_faktur }}</td>
                        <td class="px-4 py-3 text-sm text-gray-600">{{ date('d/m/Y', strtotime($transaksi->created_at)) }}</td>
                        <td class="px-4 py-3 text-sm text-gray-600">
                            @foreach($transaksi->detailTransaksi as $detail)
                                {{ $detail->barang->nama_barang }}@if(!$loop->last), @endif
                            @endforeach
                        </td>
                        <td class="px-4 py-3 text-sm text-gray-600">Rp {{ number_format($transaksi->total_harga, 0, ',', '.') }}</td>
                        <td class="px-4 py-3">
                            @if($transaksi->status == 'selesai')
                                <span class="px-2 py-1 bg-green-100 text-green-600 text-xs rounded-full">Selesai</span>
                            @elseif($transaksi->status == 'berjalan')
                                <span class="px-2 py-1 bg-yellow-100 text-yellow-600 text-xs rounded-full">Berjalan</span>
                            @elseif($transaksi->status == 'telat')
                                <span class="px-2 py-1 bg-red-100 text-red-600 text-xs rounded-full">Telat</span>
                            @else
                                <span class="px-2 py-1 bg-gray-100 text-gray-600 text-xs rounded-full">{{ $transaksi->status }}</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-4 py-6 text-center text-gray-500">
                            Belum ada transaksi
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection