@extends('layouts.app')

@section('title', 'Detail Transaksi - Boesa Fashion')

@section('content')
<!-- Header -->
<div class="relative bg-gradient-to-r from-amber-500 to-pink-500 text-white py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center">
            <div>
                <h1 class="text-2xl font-bold">Detail Transaksi</h1>
                <p class="text-amber-100 mt-1">{{ $transaksi->nomor_faktur }}</p>
            </div>
            <a href="{{ route('admin.transaksi.index') }}" 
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
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Info Transaksi -->
        <div class="lg:col-span-2">
            <div class="bg-white rounded-2xl shadow-lg p-6 mb-8">
                <h2 class="text-xl font-bold text-amber-800 mb-4">Informasi Transaksi</h2>
                
                <div class="grid grid-cols-2 gap-6 mb-6">
                    <div>
                        <p class="text-sm text-gray-500">Nomor Faktur</p>
                        <p class="text-lg font-semibold">{{ $transaksi->nomor_faktur }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Status</p>
                        <p class="text-lg">
                            @if($transaksi->status == 'selesai')
                                <span class="px-3 py-1 bg-green-100 text-green-600 text-sm rounded-full">Selesai</span>
                            @elseif($transaksi->status == 'berjalan')
                                <span class="px-3 py-1 bg-yellow-100 text-yellow-600 text-sm rounded-full">Berjalan</span>
                            @elseif($transaksi->status == 'telat')
                                <span class="px-3 py-1 bg-red-100 text-red-600 text-sm rounded-full">Telat</span>
                            @else
                                <span class="px-3 py-1 bg-gray-100 text-gray-600 text-sm rounded-full">{{ $transaksi->status }}</span>
                            @endif
                        </p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Tanggal Sewa</p>
                        <p class="text-lg">{{ date('d/m/Y', strtotime($transaksi->tanggal_sewa)) }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Tanggal Kembali</p>
                        <p class="text-lg">{{ date('d/m/Y', strtotime($transaksi->tanggal_kembali)) }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Tanggal Dikembalikan</p>
                        <p class="text-lg">{{ $transaksi->tanggal_dikembalikan ? date('d/m/Y', strtotime($transaksi->tanggal_dikembalikan)) : '-' }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Keterlambatan</p>
                        <p class="text-lg">{{ $transaksi->hari_telat > 0 ? $transaksi->hari_telat . ' hari' : '-' }}</p>
                    </div>
                </div>

                <!-- Detail Barang -->
                <h3 class="text-lg font-semibold text-gray-800 mb-3">Detail Barang</h3>
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-2 text-left text-xs font-medium text-gray-500">Barang</th>
                                <th class="px-4 py-2 text-left text-xs font-medium text-gray-500">Ukuran</th>
                                <th class="px-4 py-2 text-left text-xs font-medium text-gray-500">Harga</th>
                                <th class="px-4 py-2 text-left text-xs font-medium text-gray-500">Jumlah</th>
                                <th class="px-4 py-2 text-left text-xs font-medium text-gray-500">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @foreach($transaksi->detailTransaksi as $detail)
                            <tr>
                                <td class="px-4 py-3 text-sm">{{ $detail->barang->nama_barang }}</td>
                                <td class="px-4 py-3 text-sm">{{ $detail->barang->ukuran ?? '-' }}</td>
                                <td class="px-4 py-3 text-sm">Rp {{ number_format($detail->harga, 0, ',', '.') }}</td>
                                <td class="px-4 py-3 text-sm">{{ $detail->jumlah }}</td>
                                <td class="px-4 py-3 text-sm">Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                        <tfoot class="bg-gray-50">
                            <tr>
                                <td colspan="4" class="px-4 py-3 text-right font-semibold">Total</td>
                                <td class="px-4 py-3 font-semibold">Rp {{ number_format($transaksi->total_harga, 0, ',', '.') }}</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>

        <!-- Sidebar -->
        <div class="lg:col-span-1">
            <!-- Info Pelanggan -->
            <div class="bg-white rounded-2xl shadow-lg p-6 mb-6">
                <h2 class="text-xl font-bold text-amber-800 mb-4">Pelanggan</h2>
                <div class="space-y-3">
                    <p class="font-semibold">{{ $transaksi->pelanggan->nama_lengkap ?? '-' }}</p>
                    <p class="text-sm text-gray-600">{{ $transaksi->pelanggan->email ?? '-' }}</p>
                    <p class="text-sm text-gray-600">{{ $transaksi->pelanggan->nomor_telepon ?? '-' }}</p>
                </div>
            </div>

            <!-- Info Karyawan -->
            <div class="bg-white rounded-2xl shadow-lg p-6 mb-6">
                <h2 class="text-xl font-bold text-amber-800 mb-4">Dilayani Oleh</h2>
                <p class="font-semibold">{{ $transaksi->karyawan->nama_lengkap ?? '-' }}</p>
            </div>

            <!-- Info Jaminan -->
            <div class="bg-white rounded-2xl shadow-lg p-6 mb-6">
                <h2 class="text-xl font-bold text-amber-800 mb-4">Jaminan</h2>
                <div class="space-y-3">
                    <div>
                        <p class="text-sm text-gray-500">Jenis</p>
                        <p class="font-semibold">{{ $transaksi->jenis_jaminan == 'ktp' ? 'KTP' : 'Deposit' }}</p>
                    </div>
                    @if($transaksi->jenis_jaminan == 'ktp')
                    <div>
                        <p class="text-sm text-gray-500">Nomor KTP</p>
                        <p class="font-semibold">{{ $transaksi->nomor_ktp_jaminan ?? '-' }}</p>
                    </div>
                    @else
                    <div>
                        <p class="text-sm text-gray-500">Nilai Deposit</p>
                        <p class="font-semibold">Rp {{ number_format($transaksi->nilai_jaminan, 0, ',', '.') }}</p>
                    </div>
                    @endif
                </div>
            </div>

            <!-- Info Denda -->
            @if($transaksi->total_denda > 0)
            <div class="bg-white rounded-2xl shadow-lg p-6">
                <h2 class="text-xl font-bold text-red-600 mb-4">Denda</h2>
                <div class="space-y-3">
                    <div>
                        <p class="text-sm text-gray-500">Total Denda</p>
                        <p class="text-2xl font-bold text-red-600">Rp {{ number_format($transaksi->total_denda, 0, ',', '.') }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Status</p>
                        <p class="font-semibold">{{ $transaksi->denda_dibayar ? 'Sudah Dibayar' : 'Belum Dibayar' }}</p>
                    </div>
                </div>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection