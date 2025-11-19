@extends('layouts.app')

@section('title', 'Dashboard Admin BPBD - SISTEM MONITORING STOK LOGISTIK')

@section('content')
    <!-- Page Title -->
    <div class="mb-6 md:mb-8">
        <h2 class="text-2xl md:text-3xl font-bold text-gray-800">Dashboard Admin BPBD</h2>
        <p class="text-gray-600 mt-2">Sistem Monitoring dan Manajemen Logistik Penanggulangan Bencana Daerah</p>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <!-- Total Admin BPBD -->
        <div class="bg-white rounded-xl shadow-md p-6 card-hover">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm">Admin BPBD</p>
                    <p class="text-2xl font-bold text-gray-800 mt-1">{{ App\Models\User::where('role', 'admin_bpbd')->count() }}</p>
                    <p class="text-blue-600 text-sm mt-2">
                        <i class="fas fa-users mr-1"></i>Pengelola Sistem
                    </p>
                </div>
                <div class="bg-blue-100 p-3 rounded-full">
                    <i class="fas fa-user-shield text-blue-600 text-xl"></i>
                </div>
            </div>
        </div>

        <!-- Total Admin Desa -->
        <div class="bg-white rounded-xl shadow-md p-6 card-hover">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm">Admin Desa</p>
                    <p class="text-2xl font-bold text-gray-800 mt-1">{{ App\Models\AdminDesa::count() }}</p>
                    <p class="text-green-600 text-sm mt-2">
                        <i class="fas fa-map-marker-alt mr-1"></i>Desa Terdaftar
                    </p>
                </div>
                <div class="bg-green-100 p-3 rounded-full">
                    <i class="fas fa-users text-green-600 text-xl"></i>
                </div>
            </div>
        </div>

        <!-- Total Barang Bantuan -->
        <div class="bg-white rounded-xl shadow-md p-6 card-hover">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm">Barang Bantuan</p>
                    <p class="text-2xl font-bold text-gray-800 mt-1">{{ App\Models\BarangBantuan::count() }}</p>
                    <p class="text-purple-600 text-sm mt-2">
                        <i class="fas fa-gift mr-1"></i>Jenis Barang
                    </p>
                </div>
                <div class="bg-purple-100 p-3 rounded-full">
                    <i class="fas fa-box text-purple-600 text-xl"></i>
                </div>
            </div>
        </div>

        <!-- Total Penerima Bantuan -->
        <div class="bg-white rounded-xl shadow-md p-6 card-hover">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm">Penerima Bantuan</p>
                    <p class="text-2xl font-bold text-gray-800 mt-1">{{ App\Models\PenerimaBantuan::count() }}</p>
                    <p class="text-orange-600 text-sm mt-2">
                        <i class="fas fa-hands-helping mr-1"></i>Warga Terbantu
                    </p>
                </div>
                <div class="bg-orange-100 p-3 rounded-full">
                    <i class="fas fa-users text-orange-600 text-xl"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Transaction Stats -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <!-- Penerimaan Barang -->
        <div class="bg-white rounded-xl shadow-md p-6 card-hover">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm">Penerimaan Barang</p>
                    <p class="text-2xl font-bold text-gray-800 mt-1">{{ App\Models\PenerimaanBarang::count() }}</p>
                    <p class="text-teal-600 text-sm mt-2">
                        <i class="fas fa-box-open mr-1"></i>Transaksi Masuk
                    </p>
                </div>
                <div class="bg-teal-100 p-3 rounded-full">
                    <i class="fas fa-arrow-down text-teal-600 text-xl"></i>
                </div>
            </div>
        </div>

        <!-- Permohonan Bantuan -->
        <div class="bg-white rounded-xl shadow-md p-6 card-hover">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm">Permohonan</p>
                    <p class="text-2xl font-bold text-gray-800 mt-1">{{ App\Models\Permohonan::count() }}</p>
                    <p class="text-yellow-600 text-sm mt-2">
                        <i class="fas fa-hand-paper mr-1"></i>Usulan Bantuan
                    </p>
                </div>
                <div class="bg-yellow-100 p-3 rounded-full">
                    <i class="fas fa-file-alt text-yellow-600 text-xl"></i>
                </div>
            </div>
        </div>

        <!-- Penyaluran -->
        <div class="bg-white rounded-xl shadow-md p-6 card-hover">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm">Penyaluran</p>
                    <p class="text-2xl font-bold text-gray-800 mt-1">{{ App\Models\Penyaluran::count() }}</p>
                    <p class="text-red-600 text-sm mt-2">
                        <i class="fas fa-exchange-alt mr-1"></i>Distribusi Barang
                    </p>
                </div>
                <div class="bg-red-100 p-3 rounded-full">
                    <i class="fas fa-arrow-up text-red-600 text-xl"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions & Recent Activities -->
    <div class="grid grid-cols-1 xl:grid-cols-2 gap-6">
        <!-- Quick Actions -->
        <div class="bg-white rounded-xl shadow-md p-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">Akses Cepat</h3>
            <div class="grid grid-cols-2 gap-4">
                <a href="{{ route('bpbd.penerimaan-barang.create') }}" class="block p-4 bg-teal-50 rounded-lg hover:bg-teal-100 transition text-center">
                    <i class="fas fa-plus-circle text-teal-600 text-2xl mb-2"></i>
                    <p class="text-sm font-medium text-gray-800">Penerimaan Barang</p>
                </a>
                <a href="{{ route('penyaluran.create') }}" class="block p-4 bg-red-50 rounded-lg hover:bg-red-100 transition text-center">
                    <i class="fas fa-truck text-red-600 text-2xl mb-2"></i>
                    <p class="text-sm font-medium text-gray-800">Penyaluran</p>
                </a>
                <a href="{{ route('bpbd.user.create') }}" class="block p-4 bg-blue-50 rounded-lg hover:bg-blue-100 transition text-center">
                    <i class="fas fa-user-plus text-blue-600 text-2xl mb-2"></i>
                    <p class="text-sm font-medium text-gray-800">Tambah User</p>
                </a>
                <a href="{{ route('bpbd.barang.create') }}" class="block p-4 bg-purple-50 rounded-lg hover:bg-purple-100 transition text-center">
                    <i class="fas fa-box text-purple-600 text-2xl mb-2"></i>
                    <p class="text-sm font-medium text-gray-800">Barang Baru</p>
                </a>
                <a href="{{ route('bpbd.laporan.index') }}" class="block p-4 bg-orange-50 rounded-lg hover:bg-orange-100 transition text-center">
                    <i class="fas fa-file-pdf text-orange-600 text-2xl mb-2"></i>
                    <p class="text-sm font-medium text-gray-800">Laporan PDF</p>
                </a>
                <a href="{{ route('bpbd.desa.create') }}" class="block p-4 bg-green-50 rounded-lg hover:bg-green-100 transition text-center">
                    <i class="fas fa-map-pin text-green-600 text-2xl mb-2"></i>
                    <p class="text-sm font-medium text-gray-800">Tambah Desa</p>
                </a>
            </div>
        </div>

        <!-- System Overview -->
        <div class="bg-white rounded-xl shadow-md p-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">Ringkasan Sistem</h3>
            <div class="space-y-4">
                <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                    <div class="flex items-center">
                        <div class="bg-blue-100 p-2 rounded-full mr-3">
                            <i class="fas fa-users text-blue-600 text-sm"></i>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-gray-800">Manajemen Data</p>
                            <p class="text-xs text-gray-500">User, Desa, Barang</p>
                        </div>
                    </div>
                    <i class="fas fa-chevron-right text-gray-400"></i>
                </div>
                
                <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                    <div class="flex items-center">
                        <div class="bg-teal-100 p-2 rounded-full mr-3">
                            <i class="fas fa-exchange-alt text-teal-600 text-sm"></i>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-gray-800">Manajemen Transaksi</p>
                            <p class="text-xs text-gray-500">Penerimaan, Permohonan, Penyaluran</p>
                        </div>
                    </div>
                    <i class="fas fa-chevron-right text-gray-400"></i>
                </div>
                
                <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                    <div class="flex items-center">
                        <div class="bg-orange-100 p-2 rounded-full mr-3">
                            <i class="fas fa-file-pdf text-orange-600 text-sm"></i>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-gray-800">Manajemen Laporan</p>
                            <p class="text-xs text-gray-500">Rekapitulasi dan Export PDF</p>
                        </div>
                    </div>
                    <i class="fas fa-chevron-right text-gray-400"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Additional Info -->
    <div class="mt-8 bg-gradient-to-r from-purple-500 to-blue-500 rounded-xl shadow-md p-6 text-white">
        <div class="flex items-center justify-between">
            <div>
                <h4 class="text-lg font-semibold mb-2">Sistem Monitoring Stok Logistik</h4>
                <p class="text-sm opacity-90">Kelola dan pantau seluruh alur logistik penanggulangan bencana dari penerimaan hingga penyaluran ke masyarakat.</p>
            </div>
            <div class="bg-white bg-opacity-20 p-4 rounded-lg">
                <i class="fas fa-chart-line text-3xl"></i>
            </div>
        </div>
    </div>
@endsection
