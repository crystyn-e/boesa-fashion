@extends('layouts.app')

@section('title', 'Dashboard Admin - Boesa Fashion')

@section('content')
<!-- Hero Section dengan Gradient -->
<div class="relative bg-gradient-to-r from-amber-500 to-pink-500 text-white overflow-hidden">
    <!-- Background Pattern -->
    <div class="absolute inset-0 opacity-10">
        <svg class="w-full h-full" viewBox="0 0 100 100" preserveAspectRatio="none">
            <defs>
                <pattern id="grid" width="10" height="10" patternUnits="userSpaceOnUse">
                    <path d="M 10 0 L 0 0 0 10" fill="none" stroke="white" stroke-width="0.5"/>
                </pattern>
            </defs>
            <rect width="100%" height="100%" fill="url(#grid)" />
        </svg>
    </div>
    
    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="flex justify-between items-center">
            <div>
                <h1 class="text-3xl font-bold">Dashboard Admin</h1>
                <p class="text-amber-100 mt-1">Selamat datang kembali, <span class="font-semibold">{{ Auth::user()->nama_lengkap }}</span>!</p>
            </div>
            <div class="bg-white/20 backdrop-blur-sm px-4 py-2 rounded-lg">
                <span class="text-sm">{{ now()->format('l, d F Y') }}</span>
            </div>
        </div>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <!-- Stats Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <!-- Total Staff -->
        <div class="bg-white rounded-2xl shadow-lg p-6 border-l-4 border-amber-500 hover:shadow-xl transition-shadow">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-500 uppercase">Total Staff</p>
                    <p class="text-3xl font-bold text-amber-600 mt-1">8</p>
                </div>
                <div class="bg-amber-100 p-3 rounded-xl">
                    <svg class="w-8 h-8 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                    </svg>
                </div>
            </div>
            <div class="mt-4 flex items-center text-sm text-gray-500">
                <span class="text-green-600 font-semibold">2 aktif</span>
                <span class="mx-2">·</span>
                <span class="text-gray-400">1 cuti</span>
            </div>
        </div>

        <!-- Total Pelanggan -->
        <div class="bg-white rounded-2xl shadow-lg p-6 border-l-4 border-pink-500 hover:shadow-xl transition-shadow">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-500 uppercase">Pelanggan</p>
                    <p class="text-3xl font-bold text-pink-600 mt-1">156</p>
                </div>
                <div class="bg-pink-100 p-3 rounded-xl">
                    <svg class="w-8 h-8 text-pink-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                    </svg>
                </div>
            </div>
            <div class="mt-4 flex items-center text-sm text-gray-500">
                <span class="text-green-600 font-semibold">12 baru</span>
                <span class="mx-2">·</span>
                <span class="text-gray-400">bulan ini</span>
            </div>
        </div>

        <!-- Total Barang -->
        <div class="bg-white rounded-2xl shadow-lg p-6 border-l-4 border-amber-500 hover:shadow-xl transition-shadow">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-500 uppercase">Total Barang</p>
                    <p class="text-3xl font-bold text-amber-600 mt-1">342</p>
                </div>
                <div class="bg-amber-100 p-3 rounded-xl">
                    <svg class="w-8 h-8 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                    </svg>
                </div>
            </div>
            <div class="mt-4 flex items-center gap-3 text-sm">
                <span class="text-green-600 font-semibold">245 tersedia</span>
                <span class="text-gray-300">|</span>
                <span class="text-amber-600 font-semibold">97 disewa</span>
            </div>
        </div>

        <!-- Transaksi Aktif -->
        <div class="bg-white rounded-2xl shadow-lg p-6 border-l-4 border-pink-500 hover:shadow-xl transition-shadow">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-500 uppercase">Transaksi Aktif</p>
                    <p class="text-3xl font-bold text-pink-600 mt-1">23</p>
                </div>
                <div class="bg-pink-100 p-3 rounded-xl">
                    <svg class="w-8 h-8 text-pink-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                    </svg>
                </div>
            </div>
            <div class="mt-4 flex items-center text-sm text-gray-500">
                <span class="text-amber-600 font-semibold">5 akan kembali</span>
                <span class="mx-2">·</span>
                <span class="text-gray-400">hari ini</span>
            </div>
        </div>
    </div>

    <!-- Main Content Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 mb-8">
        <!-- Quick Actions -->
        <div class="lg:col-span-1">
            <div class="bg-white rounded-2xl shadow-lg p-6">
                <h2 class="text-xl font-bold text-amber-800 mb-4 flex items-center">
                    <svg class="w-6 h-6 mr-2 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                    </svg>
                    Aksi Cepat
                </h2>
                <div class="space-y-3">
                    <a href="{{ route('admin.barang.create') }}" 
                       class="flex items-center p-4 bg-gradient-to-r from-amber-50 to-pink-50 rounded-xl hover:from-amber-100 hover:to-pink-100 transition-all group">
                        <div class="bg-white p-3 rounded-xl shadow-sm mr-4 group-hover:scale-110 transition-transform">
                            <svg class="w-6 h-6 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                            </svg>
                        </div>
                        <div>
                            <h3 class="font-semibold text-gray-800">Tambah Barang Baru</h3>
                            <p class="text-sm text-gray-500">Tambahkan produk ke katalog</p>
                        </div>
                    </a>
                    
                    <a href="{{ route('admin.staff.create') }}" 
                       class="flex items-center p-4 bg-gradient-to-r from-amber-50 to-pink-50 rounded-xl hover:from-amber-100 hover:to-pink-100 transition-all group">
                        <div class="bg-white p-3 rounded-xl shadow-sm mr-4 group-hover:scale-110 transition-transform">
                            <svg class="w-6 h-6 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/>
                            </svg>
                        </div>
                        <div>
                            <h3 class="font-semibold text-gray-800">Tambah Staff Baru</h3>
                            <p class="text-sm text-gray-500">Rekrut karyawan baru</p>
                        </div>
                    </a>
                    
                    <a href="{{ route('admin.kategori.create') }}" 
                       class="flex items-center p-4 bg-gradient-to-r from-amber-50 to-pink-50 rounded-xl hover:from-amber-100 hover:to-pink-100 transition-all group">
                        <div class="bg-white p-3 rounded-xl shadow-sm mr-4 group-hover:scale-110 transition-transform">
                            <svg class="w-6 h-6 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l5 5a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-5-5A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
                            </svg>
                        </div>
                        <div>
                            <h3 class="font-semibold text-gray-800">Tambah Kategori</h3>
                            <p class="text-sm text-gray-500">Kelola kategori barang</p>
                        </div>
                    </a>
                </div>
            </div>
        </div>

        <!-- Recent Activity -->
        <div class="lg:col-span-2">
            <div class="bg-white rounded-2xl shadow-lg p-6">
                <h2 class="text-xl font-bold text-amber-800 mb-4 flex items-center">
                    <svg class="w-6 h-6 mr-2 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    Aktivitas Terbaru
                </h2>
                <div class="space-y-4">
                    <div class="flex items-center p-4 bg-gray-50 rounded-xl hover:bg-gray-100 transition-colors">
                        <div class="bg-amber-100 p-3 rounded-full mr-4">
                            <svg class="w-5 h-5 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                            </svg>
                        </div>
                        <div class="flex-1">
                            <p class="font-medium text-gray-800">Transaksi baru #INV-001 telah dibuat</p>
                            <p class="text-sm text-gray-500">5 menit yang lalu</p>
                        </div>
                        <span class="bg-green-100 text-green-600 text-xs px-3 py-1 rounded-full">Baru</span>
                    </div>
                    
                    <div class="flex items-center p-4 bg-gray-50 rounded-xl hover:bg-gray-100 transition-colors">
                        <div class="bg-amber-100 p-3 rounded-full mr-4">
                            <svg class="w-5 h-5 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                            </svg>
                        </div>
                        <div class="flex-1">
                            <p class="font-medium text-gray-800">Staff baru: Rina Karyawan</p>
                            <p class="text-sm text-gray-500">2 jam yang lalu</p>
                        </div>
                        <span class="bg-blue-100 text-blue-600 text-xs px-3 py-1 rounded-full">HR</span>
                    </div>
                    
                    <div class="flex items-center p-4 bg-gray-50 rounded-xl hover:bg-gray-100 transition-colors">
                        <div class="bg-amber-100 p-3 rounded-full mr-4">
                            <svg class="w-5 h-5 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                            </svg>
                        </div>
                        <div class="flex-1">
                            <p class="font-medium text-gray-800">Barang baru: Jas Formal Hitam</p>
                            <p class="text-sm text-gray-500">5 jam yang lalu</p>
                        </div>
                        <span class="bg-purple-100 text-purple-600 text-xs px-3 py-1 rounded-full">Produk</span>
                    </div>
                </div>
                
                <div class="mt-4 text-center">
                    <a href="#" class="text-amber-600 hover:text-amber-800 text-sm font-medium">Lihat semua aktivitas →</a>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Transactions Table -->
    <div class="bg-white rounded-2xl shadow-lg p-6">
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-xl font-bold text-amber-800 flex items-center">
                <svg class="w-6 h-6 mr-2 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                </svg>
                Transaksi Terbaru
            </h2>
            <a href="{{ route('admin.transaksi.index') }}" class="bg-gradient-to-r from-amber-500 to-pink-500 text-white px-4 py-2 rounded-lg text-sm font-medium hover:from-amber-600 hover:to-pink-600 transition-colors flex items-center">
                Lihat Semua
                <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                </svg>
            </a>
        </div>
        
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">ID Transaksi</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Pelanggan</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Total</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    <tr class="hover:bg-gray-50 transition-colors">
                        <td class="px-6 py-4 text-sm font-medium text-amber-600">#INV-001</td>
                        <td class="px-6 py-4 text-sm text-gray-800">Budi Santoso</td>
                        <td class="px-6 py-4 text-sm text-gray-600">Rp 450.000</td>
                        <td class="px-6 py-4">
                            <span class="px-3 py-1 bg-green-100 text-green-600 text-xs rounded-full">Selesai</span>
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-500">13 Mar 2026</td>
                        <td class="px-6 py-4">
                            <a href="#" class="text-amber-600 hover:text-amber-800 mr-3">Detail</a>
                        </td>
                    </tr>
                    <tr class="hover:bg-gray-50 transition-colors">
                        <td class="px-6 py-4 text-sm font-medium text-amber-600">#INV-002</td>
                        <td class="px-6 py-4 text-sm text-gray-800">Ani Wijaya</td>
                        <td class="px-6 py-4 text-sm text-gray-600">Rp 750.000</td>
                        <td class="px-6 py-4">
                            <span class="px-3 py-1 bg-yellow-100 text-yellow-600 text-xs rounded-full">Berjalan</span>
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-500">13 Mar 2026</td>
                        <td class="px-6 py-4">
                            <a href="#" class="text-amber-600 hover:text-amber-800 mr-3">Detail</a>
                        </td>
                    </tr>
                    <tr class="hover:bg-gray-50 transition-colors">
                        <td class="px-6 py-4 text-sm font-medium text-amber-600">#INV-003</td>
                        <td class="px-6 py-4 text-sm text-gray-800">Citra Dewi</td>
                        <td class="px-6 py-4 text-sm text-gray-600">Rp 320.000</td>
                        <td class="px-6 py-4">
                            <span class="px-3 py-1 bg-yellow-100 text-yellow-600 text-xs rounded-full">Berjalan</span>
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-500">12 Mar 2026</td>
                        <td class="px-6 py-4">
                            <a href="#" class="text-amber-600 hover:text-amber-800 mr-3">Detail</a>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection