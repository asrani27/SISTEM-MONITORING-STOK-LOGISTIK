@extends('layouts.app')

@section('title', 'Dashboard Admin BPBD - SISTEM MONITORING STOK LOGISTIK')

@section('content')
    <!-- Page Title -->
    <div class="mb-6 md:mb-8">
        <h2 class="text-2xl md:text-3xl font-bold text-gray-800">Dashboard Admin BPBD</h2>
        <p class="text-gray-600 mt-2">Selamat datang di dashboard Badan Penanggulangan Bencana Daerah</p>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <div class="bg-white rounded-xl shadow-md p-6 card-hover">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm">Total Laporan</p>
                    <p class="text-2xl font-bold text-gray-800 mt-1">24</p>
                    <p class="text-green-600 text-sm mt-2">
                        <i class="fas fa-arrow-up mr-1"></i>12% dari bulan lalu
                    </p>
                </div>
                <div class="bg-blue-100 p-3 rounded-full">
                    <i class="fas fa-file-alt text-blue-600 text-xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-md p-6 card-hover">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm">Desa Terdaftar</p>
                    <p class="text-2xl font-bold text-gray-800 mt-1">12</p>
                    <p class="text-green-600 text-sm mt-2">
                        <i class="fas fa-arrow-up mr-1"></i>2 desa baru
                    </p>
                </div>
                <div class="bg-green-100 p-3 rounded-full">
                    <i class="fas fa-map-marker-alt text-green-600 text-xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-md p-6 card-hover">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm">Supplier Aktif</p>
                    <p class="text-2xl font-bold text-gray-800 mt-1">8</p>
                    <p class="text-yellow-600 text-sm mt-2">
                        <i class="fas fa-minus mr-1"></i>Sama seperti bulan lalu
                    </p>
                </div>
                <div class="bg-purple-100 p-3 rounded-full">
                    <i class="fas fa-truck text-purple-600 text-xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-md p-6 card-hover">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm">Logistik Tersedia</p>
                    <p class="text-2xl font-bold text-gray-800 mt-1">156</p>
                    <p class="text-red-600 text-sm mt-2">
                        <i class="fas fa-arrow-down mr-1"></i>5% dari bulan lalu
                    </p>
                </div>
                <div class="bg-orange-100 p-3 rounded-full">
                    <i class="fas fa-box text-orange-600 text-xl"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Activities & Charts -->
    <div class="grid grid-cols-1 xl:grid-cols-2 gap-6">
        <!-- Recent Activities -->
        <div class="bg-white rounded-xl shadow-md p-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">Aktivitas Terbaru</h3>
            <div class="space-y-4">
                <div class="flex items-start space-x-3">
                    <div class="bg-red-100 p-2 rounded-full">
                        <i class="fas fa-exclamation-triangle text-red-600 text-sm"></i>
                    </div>
                    <div class="flex-1">
                        <p class="text-sm font-medium text-gray-800">Laporan bencana banjir di Desa Sukamaju</p>
                        <p class="text-xs text-gray-500">2 jam yang lalu</p>
                    </div>
                </div>
                <div class="flex items-start space-x-3">
                    <div class="bg-green-100 p-2 rounded-full">
                        <i class="fas fa-check text-green-600 text-sm"></i>
                    </div>
                    <div class="flex-1">
                        <p class="text-sm font-medium text-gray-800">Logistik berhasil dikirim ke Desa Makmur</p>
                        <p class="text-xs text-gray-500">5 jam yang lalu</p>
                    </div>
                </div>
                <div class="flex items-start space-x-3">
                    <div class="bg-blue-100 p-2 rounded-full">
                        <i class="fas fa-user-plus text-blue-600 text-sm"></i>
                    </div>
                    <div class="flex-1">
                        <p class="text-sm font-medium text-gray-800">Admin Desa baru terdaftar</p>
                        <p class="text-xs text-gray-500">1 hari yang lalu</p>
                    </div>
                </div>
                <div class="flex items-start space-x-3">
                    <div class="bg-purple-100 p-2 rounded-full">
                        <i class="fas fa-truck text-purple-600 text-sm"></i>
                    </div>
                    <div class="flex-1">
                        <p class="text-sm font-medium text-gray-800">Supplier baru bergabung</p>
                        <p class="text-xs text-gray-500">2 hari yang lalu</p>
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
                    <p class="text-sm font-medium text-gray-800">Tambah Laporan</p>
                </button>
                <button class="p-4 bg-blue-50 rounded-lg hover:bg-blue-100 transition text-center">
                    <i class="fas fa-user-plus text-blue-600 text-2xl mb-2"></i>
                    <p class="text-sm font-medium text-gray-800">Tambah User</p>
                </button>
                <button class="p-4 bg-green-50 rounded-lg hover:bg-green-100 transition text-center">
                    <i class="fas fa-box text-green-600 text-2xl mb-2"></i>
                    <p class="text-sm font-medium text-gray-800">Kelola Logistik</p>
                </button>
                <button class="p-4 bg-purple-50 rounded-lg hover:bg-purple-100 transition text-center">
                    <i class="fas fa-chart-line text-purple-600 text-2xl mb-2"></i>
                    <p class="text-sm font-medium text-gray-800">Lihat Laporan</p>
                </button>
            </div>
        </div>
    </div>
@endsection
