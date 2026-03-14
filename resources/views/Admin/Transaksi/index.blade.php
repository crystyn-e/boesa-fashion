@extends('layouts.app')

@section('title', 'Manajemen Transaksi - Boesa Fashion')

@section('content')
<!-- Header -->
<div class="relative bg-gradient-to-r from-amber-500 to-pink-500 text-white py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h1 class="text-2xl font-bold">Manajemen Transaksi</h1>
        <p class="text-amber-100 mt-1">Kelola semua transaksi penyewaan</p>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <!-- Filter -->
    <div class="bg-white rounded-2xl shadow-lg p-6 mb-8">
        <form method="GET" action="{{ route('admin.transaksi.index') }}" class="grid grid-cols-1 md:grid-cols-5 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Status</label>
                <select name="status" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500">
                    <option value="">Semua Status</option>
                    <option value="draf" {{ request('status') == 'draf' ? 'selected' : '' }}>Draf</option>
                    <option value="berjalan" {{ request('status') == 'berjalan' ? 'selected' : '' }}>Berjalan</option>
                    <option value="selesai" {{ request('status') == 'selesai' ? 'selected' : '' }}>Selesai</option>
                    <option value="telat" {{ request('status') == 'telat' ? 'selected' : '' }}>Telat</option>
                    <option value="batal" {{ request('status') == 'batal' ? 'selected' : '' }}>Batal</option>
                </select>
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Dari Tanggal</label>
                <input type="date" name="dari_tanggal" value="{{ request('dari_tanggal') }}" 
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500">
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Sampai Tanggal</label>
                <input type="date" name="sampai_tanggal" value="{{ request('sampai_tanggal') }}" 
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500">
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Pencarian</label>
                <input type="text" name="cari" value="{{ request('cari') }}" 
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500"
                       placeholder="No. Faktur / Pelanggan">
            </div>
            
            <div class="flex items-end">
                <button type="submit" class="w-full bg-amber-500 text-white px-4 py-2 rounded-lg hover:bg-amber-600 transition-colors">
                    Filter
                </button>
            </div>
        </form>
    </div>

    <!-- Table -->
    <div class="bg-white rounded-2xl shadow-lg overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">No. Faktur</th>
                        <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Pelanggan</th>
                        <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Total</th>
                        <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                        <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tgl Sewa</th>
                        <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tgl Kembali</th>
                        <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Denda</th>
                        <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($transaksi as $t)
                    <tr class="hover:bg-gray-50 transition-colors">
                        <td class="px-6 py-4 text-sm font-medium text-amber-600">{{ $t->nomor_faktur }}</td>
                        <td class="px-6 py-4 text-sm text-gray-800">{{ $t->pelanggan->nama_lengkap ?? '-' }}</td>
                        <td class="px-6 py-4 text-sm text-gray-600">Rp {{ number_format($t->total_harga, 0, ',', '.') }}</td>
                        <td class="px-6 py-4">
                            @if($t->status == 'selesai')
                                <span class="px-3 py-1 bg-green-100 text-green-600 text-xs rounded-full">Selesai</span>
                            @elseif($t->status == 'berjalan')
                                <span class="px-3 py-1 bg-yellow-100 text-yellow-600 text-xs rounded-full">Berjalan</span>
                            @elseif($t->status == 'telat')
                                <span class="px-3 py-1 bg-red-100 text-red-600 text-xs rounded-full">Telat</span>
                            @elseif($t->status == 'draf')
                                <span class="px-3 py-1 bg-gray-100 text-gray-600 text-xs rounded-full">Draf</span>
                            @else
                                <span class="px-3 py-1 bg-gray-100 text-gray-600 text-xs rounded-full">{{ $t->status }}</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-500">{{ $t->tanggal_sewa ? date('d/m/Y', strtotime($t->tanggal_sewa)) : '-' }}</td>
                        <td class="px-6 py-4 text-sm text-gray-500">{{ $t->tanggal_kembali ? date('d/m/Y', strtotime($t->tanggal_kembali)) : '-' }}</td>
                        <td class="px-6 py-4 text-sm text-gray-600">
                            @if($t->total_denda > 0)
                                <span class="text-red-600 font-semibold">Rp {{ number_format($t->total_denda, 0, ',', '.') }}</span>
                            @else
                                -
                            @endif
                        </td>
                        <td class="px-6 py-4">
                            <a href="{{ route('admin.transaksi.show', $t->id) }}" 
                               class="text-amber-600 hover:text-amber-800 transition-colors"
                               title="Detail">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                </svg>
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="px-6 py-8 text-center text-gray-500">
                            <svg class="w-16 h-16 mx-auto text-gray-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                            </svg>
                            <p class="text-lg">Belum ada transaksi.</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <!-- Pagination -->
        <div class="px-6 py-4 border-t border-gray-200">
            {{ $transaksi->links() }}
        </div>
    </div>
</div>
@endsection