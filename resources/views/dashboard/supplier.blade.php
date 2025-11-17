@extends('layouts.app_supplier')

@section('title', 'Dashboard Supplier - SISTEM MONITORING STOK LOGISTIK')

@section('content')
    <!-- Page Title -->
    <div class="mb-6 md:mb-8">
        <h2 class="text-2xl md:text-3xl font-bold text-gray-800">Dashboard Supplier</h2>
        <p class="text-gray-600 mt-2">Selamat datang di dashboard manajemen supplier</p>
    </div>

    <!-- Supplier Info Card -->
    <div class="bg-gradient-to-r from-orange-500 to-orange-600 rounded-xl shadow-lg p-6 mb-8 text-white">
        <div class="flex items-center justify-between">
            <div>
                <h3 class="text-xl font-semibold mb-2">Informasi Supplier</h3>
                <p class="text-orange-100">PT. Logistik Mandiri Jaya</p>
                <p class="text-orange-100">Jl. Industri No. 123, Jakarta</p>
            </div>
            <div class="bg-white bg-opacity-20 p-4 rounded-full">
                <i class="fas fa-store text-3xl"></i>
            </div>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <div class="bg-white rounded-xl shadow-md p-6 card-hover">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm">Total Produk</p>
                    <p class="text-2xl font-bold text-gray-800 mt-1">156</p>
                    <p class="text-green-600 text-sm mt-2">
                        <i class="fas fa-arrow-up mr-1"></i>12 produk baru
                    </p>
                </div>
                <div class="bg-blue-100 p-3 rounded-full">
                    <i class="fas fa-box text-blue-600 text-xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-md p-6 card-hover">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm">Pesanan Aktif</p>
                    <p class="text-2xl font-bold text-gray-800 mt-1">24</p>
                    <p class="text-orange-600 text-sm mt-2">
                        <i class="fas fa-clock mr-1"></i>8 menunggu konfirmasi
                    </p>
                </div>
                <div class="bg-orange-100 p-3 rounded-full">
                    <i class="fas fa-shopping-cart text-orange-600 text-xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-md p-6 card-hover">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm">Pendapatan Bulan Ini</p>
                    <p class="text-2xl font-bold text-gray-800 mt-1">Rp 45.2M</p>
                    <p class="text-green-600 text-sm mt-2">
                        <i class="fas fa-arrow-up mr-1"></i>23% dari bulan lalu
                    </p>
                </div>
                <div class="bg-green-100 p-3 rounded-full">
                    <i class="fas fa-money-bill-wave text-green-600 text-xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-md p-6 card-hover">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm">Rating Toko</p>
                    <p class="text-2xl font-bold text-gray-800 mt-1">4.8</p>
                    <p class="text-yellow-600 text-sm mt-2">
                        <i class="fas fa-star mr-1"></i>124 ulasan
                    </p>
                </div>
                <div class="bg-yellow-100 p-3 rounded-full">
                    <i class="fas fa-star text-yellow-600 text-xl"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Orders & Quick Actions -->
    <div class="grid grid-cols-1 xl:grid-cols-2 gap-6">
        <!-- Recent Orders -->
        <div class="bg-white rounded-xl shadow-md p-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">Pesanan Terbaru</h3>
            <div class="space-y-4">
                <div class="flex items-start space-x-3">
                    <div class="bg-orange-100 p-2 rounded-full">
                        <i class="fas fa-shopping-bag text-orange-600 text-sm"></i>
                    </div>
                    <div class="flex-1">
                        <p class="text-sm font-medium text-gray-800">Order #ORD-0012 - BPBD Kota</p>
                        <p class="text-xs text-gray-500">50 unit Tenda Darurat</p>
                        <p class="text-xs text-gray-500">2 jam yang lalu</p>
                        <span class="inline-block px-2 py-1 bg-yellow-100 text-yellow-700 text-xs rounded-full mt-1">Menunggu Konfirmasi</span>
                    </div>
                </div>
                <div class="flex items-start space-x-3">
                    <div class="bg-blue-100 p-2 rounded-full">
                        <i class="fas fa-truck text-blue-600 text-sm"></i>
                    </div>
                    <div class="flex-1">
                        <p class="text-sm font-medium text-gray-800">Order #ORD-0011 - Desa Makmur</p>
                        <p class="text-xs text-gray-500">100 unit Selimut</p>
                        <p class="text-xs text-gray-500">5 jam yang lalu</p>
                        <span class="inline-block px-2 py-1 bg-blue-100 text-blue-700 text-xs rounded-full mt-1">Sedang Dikirim</span>
                    </div>
                </div>
                <div class="flex items-start space-x-3">
                    <div class="bg-green-100 p-2 rounded-full">
                        <i class="fas fa-check text-green-600 text-sm"></i>
                    </div>
                    <div class="flex-1">
                        <p class="text-sm font-medium text-gray-800">Order #ORD-0010 - Admin Desa</p>
                        <p class="text-xs text-gray-500">25 unit Alat Masak</p>
                        <p class="text-xs text-gray-500">1 hari yang lalu</p>
                        <span class="inline-block px-2 py-1 bg-green-100 text-green-700 text-xs rounded-full mt-1">Selesai</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="bg-white rounded-xl shadow-md p-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">Aksi Cepat</h3>
            <div class="grid grid-cols-2 gap-4">
                <button class="p-4 bg-orange-50 rounded-lg hover:bg-orange-100 transition text-center">
                    <i class="fas fa-plus-circle text-orange-600 text-2xl mb-2"></i>
                    <p class="text-sm font-medium text-gray-800">Tambah Produk</p>
                </button>
                <button class="p-4 bg-blue-50 rounded-lg hover:bg-blue-100 transition text-center">
                    <i class="fas fa-shopping-cart text-blue-600 text-2xl mb-2"></i>
                    <p class="text-sm font-medium text-gray-800">Lihat Pesanan</p>
                </button>
                <button class="p-4 bg-green-50 rounded-lg hover:bg-green-100 transition text-center">
                    <i class="fas fa-warehouse text-green-600 text-2xl mb-2"></i>
                    <p class="text-sm font-medium text-gray-800">Kelola Stok</p>
                </button>
                <button class="p-4 bg-purple-50 rounded-lg hover:bg-purple-100 transition text-center">
                    <i class="fas fa-chart-line text-purple-600 text-2xl mb-2"></i>
                    <p class="text-sm font-medium text-gray-800">Lihat Laporan</p>
                </button>
            </div>
        </div>
    </div>

    <!-- Product Stock Alert -->
    <div class="mt-8 bg-red-50 border border-red-200 rounded-xl p-6">
        <div class="flex items-start space-x-3">
            <div class="bg-red-100 p-2 rounded-full">
                <i class="fas fa-exclamation-triangle text-red-600"></i>
            </div>
            <div class="flex-1">
                <h4 class="text-lg font-semibold text-gray-800">Peringatan Stok Rendah</h4>
                <p class="text-gray-600 mt-1">3 produk memiliki stok yang rendah dan perlu segera diisi ulang. Segera lakukan pemesanan bahan baku untuk menghindari kehabisan stok.</p>
                <button class="mt-3 px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition text-sm">
                    Lihat Detail Produk
                </button>
            </div>
        </div>
    </div>
@endsection
