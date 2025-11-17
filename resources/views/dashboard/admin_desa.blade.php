@extends('layouts.app_admin_desa')

@section('title', 'Dashboard Admin Desa - SISTEM MONITORING STOK LOGISTIK')

@section('content')
    <!-- Page Title -->
    <div class="mb-6 md:mb-8">
        <h2 class="text-2xl md:text-3xl font-bold text-gray-800">Dashboard Admin Desa</h2>
        <p class="text-gray-600 mt-2">Selamat datang di dashboard administrasi desa</p>
    </div>

    <!-- Village Info Card -->
    <div class="bg-gradient-to-r from-green-500 to-green-600 rounded-xl shadow-lg p-6 mb-8 text-white">
        <div class="flex items-center justify-between">
            <div>
                <h3 class="text-xl font-semibold mb-2">Informasi Desa</h3>
                <p class="text-green-100">Desa Makmur Jaya</p>
                <p class="text-green-100">Kecamatan Sejahtera</p>
            </div>
            <div class="bg-white bg-opacity-20 p-4 rounded-full">
                <i class="fas fa-map-marked-alt text-3xl"></i>
            </div>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <div class="bg-white rounded-xl shadow-md p-6 card-hover">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm">Total Warga</p>
                    <p class="text-2xl font-bold text-gray-800 mt-1">1,234</p>
                    <p class="text-green-600 text-sm mt-2">
                        <i class="fas fa-arrow-up mr-1"></i>3% dari bulan lalu
                    </p>
                </div>
                <div class="bg-blue-100 p-3 rounded-full">
                    <i class="fas fa-users text-blue-600 text-xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-md p-6 card-hover">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm">Laporan Aktif</p>
                    <p class="text-2xl font-bold text-gray-800 mt-1">8</p>
                    <p class="text-red-600 text-sm mt-2">
                        <i class="fas fa-arrow-up mr-1"></i>2 laporan baru
                    </p>
                </div>
                <div class="bg-red-100 p-3 rounded-full">
                    <i class="fas fa-exclamation-circle text-red-600 text-xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-md p-6 card-hover">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm">Logistik Diterima</p>
                    <p class="text-2xl font-bold text-gray-800 mt-1">45</p>
                    <p class="text-green-600 text-sm mt-2">
                        <i class="fas fa-check mr-1"></i>Semua lengkap
                    </p>
                </div>
                <div class="bg-green-100 p-3 rounded-full">
                    <i class="fas fa-box text-green-600 text-xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-md p-6 card-hover">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm">Relawan Aktif</p>
                    <p class="text-2xl font-bold text-gray-800 mt-1">23</p>
                    <p class="text-yellow-600 text-sm mt-2">
                        <i class="fas fa-minus mr-1"></i>Sama seperti bulan lalu
                    </p>
                </div>
                <div class="bg-purple-100 p-3 rounded-full">
                    <i class="fas fa-hands-helping text-purple-600 text-xl"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Reports & Quick Actions -->
    <div class="grid grid-cols-1 xl:grid-cols-2 gap-6">
        <!-- Recent Reports -->
        <div class="bg-white rounded-xl shadow-md p-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">Laporan Terbaru</h3>
            <div class="space-y-4">
                <div class="flex items-start space-x-3">
                    <div class="bg-red-100 p-2 rounded-full">
                        <i class="fas fa-water text-red-600 text-sm"></i>
                    </div>
                    <div class="flex-1">
                        <p class="text-sm font-medium text-gray-800">Banjir di RT 02/RW 01</p>
                        <p class="text-xs text-gray-500">Dilaporkan 2 jam yang lalu</p>
                        <span class="inline-block px-2 py-1 bg-red-100 text-red-700 text-xs rounded-full mt-1">Darurat</span>
                    </div>
                </div>
                <div class="flex items-start space-x-3">
                    <div class="bg-yellow-100 p-2 rounded-full">
                        <i class="fas fa-tree text-yellow-600 text-sm"></i>
                    </div>
                    <div class="flex-1">
                        <p class="text-sm font-medium text-gray-800">Pohon tumbang di jalan utama</p>
                        <p class="text-xs text-gray-500">Dilaporkan 5 jam yang lalu</p>
                        <span class="inline-block px-2 py-1 bg-yellow-100 text-yellow-700 text-xs rounded-full mt-1">Sedang</span>
                    </div>
                </div>
                <div class="flex items-start space-x-3">
                    <div class="bg-blue-100 p-2 rounded-full">
                        <i class="fas fa-wind text-blue-600 text-sm"></i>
                    </div>
                    <div class="flex-1">
                        <p class="text-sm font-medium text-gray-800">Angin kencang merusak atap</p>
                        <p class="text-xs text-gray-500">Dilaporkan 1 hari yang lalu</p>
                        <span class="inline-block px-2 py-1 bg-green-100 text-green-700 text-xs rounded-full mt-1">Selesai</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="bg-white rounded-xl shadow-md p-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">Aksi Cepat</h3>
            <div class="grid grid-cols-2 gap-4">
                <button class="p-4 bg-red-50 rounded-lg hover:bg-red-100 transition text-center">
                    <i class="fas fa-plus-circle text-red-600 text-2xl mb-2"></i>
                    <p class="text-sm font-medium text-gray-800">Laporkan Bencana</p>
                </button>
                <button class="p-4 bg-blue-50 rounded-lg hover:bg-blue-100 transition text-center">
                    <i class="fas fa-box-open text-blue-600 text-2xl mb-2"></i>
                    <p class="text-sm font-medium text-gray-800">Permintaan Logistik</p>
                </button>
                <button class="p-4 bg-green-50 rounded-lg hover:bg-green-100 transition text-center">
                    <i class="fas fa-user-plus text-green-600 text-2xl mb-2"></i>
                    <p class="text-sm font-medium text-gray-800">Tambah Warga</p>
                </button>
                <button class="p-4 bg-purple-50 rounded-lg hover:bg-purple-100 transition text-center">
                    <i class="fas fa-phone text-purple-600 text-2xl mb-2"></i>
                    <p class="text-sm font-medium text-gray-800">Kontak Darurat</p>
                </button>
            </div>
        </div>
    </div>

    <!-- Alert Section -->
    <div class="mt-8 bg-yellow-50 border border-yellow-200 rounded-xl p-6">
        <div class="flex items-start space-x-3">
            <div class="bg-yellow-100 p-2 rounded-full">
                <i class="fas fa-bell text-yellow-600"></i>
            </div>
            <div class="flex-1">
                <h4 class="text-lg font-semibold text-gray-800">Peringatan Cuaca</h4>
                <p class="text-gray-600 mt-1">BMKG mengeluarkan peringatan dini potensi hujan lebat disertai angin kencang di wilayah desa untuk 3 hari ke depan. Mohon waspada dan siapkan langkah antisipasi.</p>
                <button class="mt-3 px-4 py-2 bg-yellow-600 text-white rounded-lg hover:bg-yellow-700 transition text-sm">
                    Lihat Detail
                </button>
            </div>
        </div>
    </div>
@endsection
