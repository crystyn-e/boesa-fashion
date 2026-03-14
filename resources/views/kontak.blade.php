@extends('layouts.app')

@section('title', 'Kontak - Boesa Fashion')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6">
                <h1 class="text-3xl font-bold mb-6">Kontak Kami</h1>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <div>
                        <h3 class="font-bold text-lg mb-4">Alamat</h3>
                        <p class="text-gray-700">Jl. Contoh No. 123, Jakarta</p>
                        
                        <h3 class="font-bold text-lg mt-6 mb-4">Telepon</h3>
                        <p class="text-gray-700">0812-3456-7890</p>
                        
                        <h3 class="font-bold text-lg mt-6 mb-4">Email</h3>
                        <p class="text-gray-700">info@boesafashion.com</p>
                    </div>
                    <div>
                        <h3 class="font-bold text-lg mb-4">Jam Operasional</h3>
                        <p class="text-gray-700">Senin - Sabtu: 09:00 - 21:00</p>
                        <p class="text-gray-700">Minggu: 10:00 - 18:00</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection