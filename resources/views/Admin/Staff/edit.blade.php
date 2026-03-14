@extends('layouts.app')

@section('title', 'Edit Staff - Boesa Fashion')

@section('content')
<!-- Header -->
<div class="relative bg-gradient-to-r from-amber-500 to-pink-500 text-white py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h1 class="text-2xl font-bold">Edit Staff</h1>
        <p class="text-amber-100 mt-1">Perbarui data karyawan</p>
    </div>
</div>

<div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="bg-white rounded-2xl shadow-lg p-8">
        <!-- Form -->
        <form method="POST" action="{{ route('admin.staff.update', $staff->id) }}" class="space-y-6">
            @csrf
            @method('PUT')
            
            <!-- Username (Readonly) -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Username</label>
                <input type="text" value="{{ $staff->nama_pengguna }}" 
                       class="w-full px-4 py-3 border border-gray-200 rounded-xl bg-gray-50 text-gray-500"
                       readonly disabled>
            </div>

            <!-- Nama Lengkap -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Nama Lengkap <span class="text-red-500">*</span></label>
                <input type="text" name="nama_lengkap" value="{{ old('nama_lengkap', $staff->nama_lengkap) }}" 
                       class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-amber-500 focus:border-amber-500 transition-all"
                       required>
                @error('nama_lengkap')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Email -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Email <span class="text-red-500">*</span></label>
                <input type="email" name="email" value="{{ old('email', $staff->email) }}" 
                       class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-amber-500 focus:border-amber-500 transition-all"
                       required>
                @error('email')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Nomor Telepon -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Nomor Telepon</label>
                <input type="text" name="nomor_telepon" value="{{ old('nomor_telepon', $staff->nomor_telepon) }}" 
                       class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-amber-500 focus:border-amber-500 transition-all"
                       placeholder="08xxxxxxxxxx">
                @error('nomor_telepon')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Status Aktif -->
            <div>
                <label class="flex items-center space-x-3">
                    <input type="checkbox" name="aktif" value="1" {{ $staff->aktif ? 'checked' : '' }} 
                           class="w-5 h-5 text-amber-600 focus:ring-amber-500 border-gray-300 rounded">
                    <span class="text-gray-700">Akun Aktif</span>
                </label>
            </div>

            <!-- Password Baru (Opsional) -->
            <div class="border-t border-gray-200 pt-6 mt-4">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">Reset Password (Opsional)</h3>
                
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Password Baru</label>
                    <input type="password" name="password" 
                           class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-amber-500 focus:border-amber-500 transition-all"
                           placeholder="Kosongkan jika tidak ingin mengubah">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Konfirmasi Password Baru</label>
                    <input type="password" name="password_confirmation" 
                           class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-amber-500 focus:border-amber-500 transition-all"
                           placeholder="Ulangi password baru">
                </div>
            </div>

            <!-- Submit Button -->
            <div class="pt-6">
                <button type="submit" 
                        class="w-full bg-gradient-to-r from-amber-500 to-pink-500 text-white font-bold py-4 rounded-xl hover:from-amber-600 hover:to-pink-600 transition-all transform hover:scale-105 shadow-lg">
                    Update Staff
                </button>
            </div>
        </form>
    </div>
</div>
@endsection