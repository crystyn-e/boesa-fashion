@extends('layouts.app')

@section('title', 'Cara Sewa - Boesa Fashion')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6">
                <h1 class="text-3xl font-bold mb-6">Cara Sewa</h1>
                <div class="space-y-4">
                    <div class="flex items-start">
                        <span class="bg-blue-500 text-white rounded-full w-8 h-8 flex items-center justify-center mr-3">1</span>
                        <p>Pilih barang yang ingin disewa dari katalog</p>
                    </div>
                    <div class="flex items-start">
                        <span class="bg-blue-500 text-white rounded-full w-8 h-8 flex items-center justify-center mr-3">2</span>
                        <p>Datang ke studio untuk fitting</p>
                    </div>
                    <div class="flex items-start">
                        <span class="bg-blue-500 text-white rounded-full w-8 h-8 flex items-center justify-center mr-3">3</span>
                        <p>Lakukan pembayaran 100% + jaminan (KTP/Deposit)</p>
                    </div>
                    <div class="flex items-start">
                        <span class="bg-blue-500 text-white rounded-full w-8 h-8 flex items-center justify-center mr-3">4</span>
                        <p>Barang bisa dibawa pulang</p>
                    </div>
                    <div class="flex items-start">
                        <span class="bg-blue-500 text-white rounded-full w-8 h-8 flex items-center justify-center mr-3">5</span>
                        <p>Kembalikan dalam 3 hari (telat kena denda Rp 50.000/hari)</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection