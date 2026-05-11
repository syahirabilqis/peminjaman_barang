@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
    <!-- Card User -->
    <div class="bg-white rounded-2xl p-6 shadow-[0_0_20px_rgba(0,0,0,0.03)] border border-gray-100 flex items-center justify-between group hover:-translate-y-1 transition-transform duration-300">
        <div>
            <p class="text-sm font-medium text-gray-500 mb-1">Total Users</p>
            <h3 class="text-3xl font-bold text-gray-800">{{ $totalUser }}</h3>
        </div>
        <div class="w-14 h-14 rounded-full bg-blue-50 flex items-center justify-center text-blue-600 text-2xl group-hover:bg-blue-600 group-hover:text-white transition-colors duration-300">
            <i class="fas fa-users"></i>
        </div>
    </div>

    <!-- Card Barang -->
    <div class="bg-white rounded-2xl p-6 shadow-[0_0_20px_rgba(0,0,0,0.03)] border border-gray-100 flex items-center justify-between group hover:-translate-y-1 transition-transform duration-300">
        <div>
            <p class="text-sm font-medium text-gray-500 mb-1">Total Barang</p>
            <h3 class="text-3xl font-bold text-gray-800">{{ $totalBarang }}</h3>
        </div>
        <div class="w-14 h-14 rounded-full bg-indigo-50 flex items-center justify-center text-indigo-600 text-2xl group-hover:bg-indigo-600 group-hover:text-white transition-colors duration-300">
            <i class="fas fa-cubes"></i>
        </div>
    </div>

    <!-- Card Peminjaman -->
    <div class="bg-white rounded-2xl p-6 shadow-[0_0_20px_rgba(0,0,0,0.03)] border border-gray-100 flex items-center justify-between group hover:-translate-y-1 transition-transform duration-300">
        <div>
            <p class="text-sm font-medium text-gray-500 mb-1">Total Peminjaman</p>
            <h3 class="text-3xl font-bold text-gray-800">{{ $totalPeminjaman }}</h3>
        </div>
        <div class="w-14 h-14 rounded-full bg-purple-50 flex items-center justify-center text-purple-600 text-2xl group-hover:bg-purple-600 group-hover:text-white transition-colors duration-300">
            <i class="fas fa-clipboard-list"></i>
        </div>
    </div>

    <!-- Card Dipinjam -->
    <div class="bg-white rounded-2xl p-6 shadow-[0_0_20px_rgba(0,0,0,0.03)] border border-gray-100 flex items-center justify-between group hover:-translate-y-1 transition-transform duration-300">
        <div>
            <p class="text-sm font-medium text-gray-500 mb-1">Barang Dipinjam</p>
            <h3 class="text-3xl font-bold text-gray-800">{{ $barangDipinjam }}</h3>
        </div>
        <div class="w-14 h-14 rounded-full bg-orange-50 flex items-center justify-center text-orange-500 text-2xl group-hover:bg-orange-500 group-hover:text-white transition-colors duration-300">
            <i class="fas fa-hand-holding"></i>
        </div>
    </div>
</div>

<div class="mt-8 bg-gradient-to-r from-blue-600 to-indigo-600 rounded-2xl p-8 text-white shadow-lg shadow-blue-200 relative overflow-hidden">
    <div class="relative z-10">
        <h2 class="text-2xl font-bold mb-2">Selamat Datang di Sistem POS Peminjaman!</h2>
        <p class="text-blue-100 max-w-2xl text-lg">Kelola sirkulasi barang dengan mudah, cepat, dan modern. Gunakan navigasi di sebelah kiri untuk mengelola data master dan transaksi.</p>
    </div>
    <i class="fas fa-box-open absolute -right-10 -bottom-10 text-9xl text-white opacity-10"></i>
</div>
@endsection
