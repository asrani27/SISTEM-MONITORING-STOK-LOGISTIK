@extends('layouts.app')

@section('title', 'Detail Barang Bantuan - SISTEM MONITORING STOK LOGISTIK')

@section('content')
    <!-- Page Title -->
    <div class="mb-6 md:mb-8">
        <h2 class="text-2xl md:text-3xl font-bold text-gray-800">Detail Barang Bantuan</h2>
        <p class="text-gray-600 mt-2">Informasi lengkap data barang bantuan</p>
    </div>

    <!-- Breadcrumb -->
    <nav class="flex mb-6" aria-label="Breadcrumb">
        <ol class="inline-flex items-center space-x-1 md:space-x-3">
            <li class="inline-flex items-center">
                <a href="{{ route('dashboard.admin_bpbd') }}" class="text-gray-700 hover:text-gray-900">
                    <i class="fas fa-home mr-2"></i>
                    Dashboard
                </a>
            </li>
            <li>
                <div class="flex items-center">
                    <i class="fas fa-chevron-right text-gray-400 mx-2"></i>
                    <a href="{{ route('bpbd.barang.index') }}" class="text-gray-700 hover:text-gray-900">
                        Barang Bantuan
                    </a>
                </div>
            </li>
            <li>
                <div class="flex items-center">
                    <i class="fas fa-chevron-right text-gray-400 mx-2"></i>
                    <span class="text-gray-500">Detail Barang</span>
                </div>
            </li>
        </ol>
    </nav>

    <!-- Main Content -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Left Column - Main Info -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Barang Info Card -->
            <div class="bg-white rounded-xl shadow-lg border border-gray-200 overflow-hidden">
                <div class="bg-gradient-to-r from-purple-600 to-purple-700 px-6 py-4">
                    <div class="flex items-center justify-between">
                        <h3 class="text-lg font-semibold text-white">Informasi Barang</h3>
                        <div class="flex items-center space-x-2">
                            <a href="{{ route('bpbd.barang.edit', $barang) }}" 
                               class="inline-flex items-center px-3 py-1 bg-white bg-opacity-20 text-white rounded-lg hover:bg-opacity-30 transition text-sm">
                                <i class="fas fa-edit mr-1"></i>
                                Edit
                            </a>
                        </div>
                    </div>
                </div>
                
                <div class="p-6">
                    <div class="flex items-start space-x-4">
                        <div class="flex-shrink-0 h-16 w-16 bg-purple-100 rounded-xl flex items-center justify-center">
                            <i class="fas fa-box text-purple-600 text-2xl"></i>
                        </div>
                        <div class="flex-1">
                            <h4 class="text-xl font-bold text-gray-900 mb-2">{{ $barang->nama_barang }}</h4>
                            <div class="flex flex-wrap items-center gap-3 text-sm">
                                <span class="px-3 py-1 bg-blue-100 text-blue-800 rounded-full font-medium">
                                    {{ $barang->satuan }}
                                </span>
                                @if($barang->stok > 50)
                                    <span class="px-3 py-1 bg-green-100 text-green-800 rounded-full font-medium">
                                        Stok Aman
                                    </span>
                                @elseif($barang->stok > 10)
                                    <span class="px-3 py-1 bg-yellow-100 text-yellow-800 rounded-full font-medium">
                                        Stok Sedang
                                    </span>
                                @else
                                    <span class="px-3 py-1 bg-red-100 text-red-800 rounded-full font-medium">
                                        Stok Menipis
                                    </span>
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- Detailed Information -->
                    <div class="mt-6 grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="space-y-4">
                            <div>
                                <h5 class="text-sm font-medium text-gray-500 mb-1">ID Barang</h5>
                                <p class="text-lg font-semibold text-gray-900">#{{ $barang->id }}</p>
                            </div>
                            <div>
                                <h5 class="text-sm font-medium text-gray-500 mb-1">Nama Barang</h5>
                                <p class="text-lg font-semibold text-gray-900">{{ $barang->nama_barang }}</p>
                            </div>
                            <div>
                                <h5 class="text-sm font-medium text-gray-500 mb-1">Satuan</h5>
                                <p class="text-lg font-semibold text-gray-900">{{ $barang->satuan }}</p>
                            </div>
                        </div>
                        <div class="space-y-4">
                            <div>
                                <h5 class="text-sm font-medium text-gray-500 mb-1">Stok Saat Ini</h5>
                                <div class="flex items-center">
                                    <p class="text-2xl font-bold {{ $barang->stok <= 10 ? 'text-red-600' : 'text-gray-900' }}">
                                        {{ number_format($barang->stok) }}
                                    </p>
                                    <span class="ml-2 text-sm text-gray-500">{{ $barang->satuan }}</span>
                                </div>
                            </div>
                            <div>
                                <h5 class="text-sm font-medium text-gray-500 mb-1">Status Stok</h5>
                                @if($barang->stok > 50)
                                    <p class="text-lg font-semibold text-green-600">Aman</p>
                                @elseif($barang->stok > 10)
                                    <p class="text-lg font-semibold text-yellow-600">Sedang</p>
                                @else
                                    <p class="text-lg font-semibold text-red-600">Menipis</p>
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- Description -->
                    @if($barang->deskripsi)
                        <div class="mt-6 pt-6 border-t border-gray-200">
                            <h5 class="text-sm font-medium text-gray-500 mb-2">Deskripsi</h5>
                            <p class="text-gray-700">{{ $barang->deskripsi }}</p>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Stock History Card -->
            <div class="bg-white rounded-xl shadow-lg border border-gray-200 overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h3 class="text-lg font-semibold text-gray-900">Riwayat Stok</h3>
                </div>
                <div class="p-6">
                    <div class="text-center py-8">
                        <i class="fas fa-history text-gray-400 text-4xl mb-4"></i>
                        <p class="text-gray-500">Belum ada riwayat perubahan stok</p>
                        <p class="text-sm text-gray-400 mt-2">Riwayat akan muncul saat ada perubahan stok barang</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Column - Sidebar -->
        <div class="space-y-6">
            <!-- Quick Actions -->
            <div class="bg-white rounded-xl shadow-lg border border-gray-200 overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h3 class="text-lg font-semibold text-gray-900">Aksi Cepat</h3>
                </div>
                <div class="p-6 space-y-3">
                    <a href="{{ route('bpbd.barang.edit', $barang) }}" 
                       class="w-full inline-flex items-center justify-center px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition font-medium">
                        <i class="fas fa-edit mr-2"></i>
                        Edit Barang
                    </a>
                    <form action="{{ route('bpbd.barang.destroy', $barang) }}" method="POST" class="inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" 
                                class="w-full inline-flex items-center justify-center px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition font-medium"
                                onclick="return confirm('Apakah Anda yakin ingin menghapus barang ini?')">
                            <i class="fas fa-trash mr-2"></i>
                            Hapus Barang
                        </button>
                    </form>
                    <a href="{{ route('bpbd.barang.index') }}" 
                       class="w-full inline-flex items-center justify-center px-4 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition font-medium">
                        <i class="fas fa-arrow-left mr-2"></i>
                        Kembali ke Daftar
                    </a>
                </div>
            </div>

            <!-- Information -->
            <div class="bg-white rounded-xl shadow-lg border border-gray-200 overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h3 class="text-lg font-semibold text-gray-900">Informasi Sistem</h3>
                </div>
                <div class="p-6 space-y-4">
                    <div>
                        <h5 class="text-sm font-medium text-gray-500 mb-1">Dibuat pada</h5>
                        <p class="text-sm text-gray-900">{{ $barang->created_at->format('d M Y, H:i') }}</p>
                    </div>
                    <div>
                        <h5 class="text-sm font-medium text-gray-500 mb-1">Terakhir diupdate</h5>
                        <p class="text-sm text-gray-900">{{ $barang->updated_at->format('d M Y, H:i') }}</p>
                    </div>
                    <div>
                        <h5 class="text-sm font-medium text-gray-500 mb-1">ID Unik</h5>
                        <p class="text-sm font-mono text-gray-900">{{ $barang->id }}</p>
                    </div>
                </div>
            </div>

            <!-- Stock Alert -->
            @if($barang->stok <= 10)
                <div class="bg-red-50 border border-red-200 rounded-xl p-4">
                    <div class="flex items-start">
                        <i class="fas fa-exclamation-triangle text-red-600 mr-3 mt-1"></i>
                        <div>
                            <h4 class="text-red-800 font-medium mb-1">Peringatan Stok Menipis</h4>
                            <p class="text-red-700 text-sm">
                                Stok barang ini tersisa {{ number_format($barang->stok) }} {{ $barang->satuan }}. 
                                Segera lakukan pengadaan untuk menghindari kehabisan stok.
                            </p>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>
@endsection
