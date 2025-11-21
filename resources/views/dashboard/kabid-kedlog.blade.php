@extends('layouts.app_kabid_kedlog')

@section('title', 'Dashboard Kabid Kedlog - SISTEM MONITORING STOK LOGISTIK')

@section('content')
<!-- Page Title -->
<div class="mb-6 md:mb-8">
    <h2 class="text-2xl md:text-3xl font-bold text-gray-800">Dashboard Kabid Kedlog</h2>
    <p class="text-gray-600 mt-2">Monitoring dan manajemen logistik bantuan</p>
</div>

<!-- Welcome Card -->
<div class="bg-gradient-to-r from-orange-500 to-red-600 rounded-xl shadow-lg p-6 mb-8 text-white">
    <div class="flex items-center justify-between">
        <div>
            <h3 class="text-xl font-semibold mb-2">Selamat Datang, Kepala Bidang Kedlog</h3>
            <p class="text-orange-100">Pantau dan kelola penyaluran bantuan logistik secara efektif</p>
        </div>
        <div class="bg-white bg-opacity-20 p-4 rounded-full">
            <i class="fas fa-warehouse text-3xl"></i>
        </div>
    </div>
</div>

<!-- Stats Cards -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <div class="bg-white rounded-xl shadow-md p-6 card-hover">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-500 text-sm">Total Penerima</p>
                <p class="text-2xl font-bold text-gray-800 mt-1">{{ App\Models\PenerimaBantuan::count() }}</p>
                <p class="text-green-600 text-sm mt-2">
                    <i class="fas fa-users mr-1"></i>Semua Desa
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
                <p class="text-gray-500 text-sm">Permohonan Aktif</p>
                <p class="text-2xl font-bold text-gray-800 mt-1">{{ App\Models\Permohonan::whereNotIn('id', function($query) { $query->select('permohonan_id')->from('penyalurans'); })->count() }}</p>
                <p class="text-orange-600 text-sm mt-2">
                    <i class="fas fa-clock mr-1"></i>Menunggu Proses
                </p>
            </div>
            <div class="bg-orange-100 p-3 rounded-full">
                <i class="fas fa-file-alt text-orange-600 text-xl"></i>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow-md p-6 card-hover">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-500 text-sm">Penyaluran Bulan Ini</p>
                <p class="text-2xl font-bold text-gray-800 mt-1">{{ App\Models\Penyaluran::whereMonth('tanggal', now()->month)->count() }}</p>
                <p class="text-green-600 text-sm mt-2">
                    <i class="fas fa-exchange-alt mr-1"></i>{{ date('F') }} 2025
                </p>
            </div>
            <div class="bg-green-100 p-3 rounded-full">
                <i class="fas fa-exchange-alt text-green-600 text-xl"></i>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow-md p-6 card-hover">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-500 text-sm">Total Desa</p>
                <p class="text-2xl font-bold text-gray-800 mt-1">{{ App\Models\AdminDesa::count() }}</p>
                <p class="text-purple-600 text-sm mt-2">
                    <i class="fas fa-map-marker-alt mr-1"></i>Wilayah
                </p>
            </div>
            <div class="bg-purple-100 p-3 rounded-full">
                <i class="fas fa-map-marked-alt text-purple-600 text-xl"></i>
            </div>
        </div>
    </div>
</div>

<!-- Recent Activities & Quick Actions -->
<div class="grid grid-cols-1 xl:grid-cols-2 gap-6">
    <!-- Recent Activities -->
    <div class="bg-white rounded-xl shadow-md p-6">
        <h3 class="text-lg font-semibold text-gray-800 mb-4">Aktivitas Terbaru</h3>
        <div class="space-y-4">
            @php
                $recentPenyaluran = App\Models\Penyaluran::with(['permohonan.adminDesa'])->latest()->take(3)->get();
            @endphp
            @forelse ($recentPenyaluran as $penyaluran)
            <div class="flex items-start space-x-3">
                <div class="bg-green-100 p-2 rounded-full">
                    <i class="fas fa-check text-green-600 text-sm"></i>
                </div>
                <div class="flex-1">
                    <p class="text-sm font-medium text-gray-800">Penyaluran #{{ $penyaluran->nomor }}</p>
                    <p class="text-xs text-gray-500">Desa: {{ $penyaluran->permohonan->adminDesa->desa ?? 'Unknown' }}</p>
                    <p class="text-xs text-gray-500">{{ \Carbon\Carbon::parse($penyaluran->tanggal)->format('d/m/Y') }}</p>
                    <span class="inline-block px-2 py-1 bg-green-100 text-green-700 text-xs rounded-full mt-1">
                        Selesai
                    </span>
                </div>
            </div>
            @empty
            <div class="text-center text-gray-500 py-4">
                <i class="fas fa-inbox text-3xl text-gray-300 mb-2"></i>
                <p class="text-sm">Belum ada aktivitas penyaluran</p>
            </div>
            @endforelse
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="bg-white rounded-xl shadow-md p-6">
        <h3 class="text-lg font-semibold text-gray-800 mb-4">Akses Cepat</h3>
        <div class="grid grid-cols-2 gap-4">
            <a href="{{ route('kabid_kedlog.penerima.index') }}" 
               class="p-4 bg-blue-50 rounded-lg hover:bg-blue-100 transition text-center block">
                <i class="fas fa-users text-blue-600 text-2xl mb-2"></i>
                <p class="text-sm font-medium text-gray-800">Data Penerima</p>
            </a>
            <a href="{{ route('kabid_kedlog.permohonan.index') }}" 
               class="p-4 bg-orange-50 rounded-lg hover:bg-orange-100 transition text-center block">
                <i class="fas fa-file-alt text-orange-600 text-2xl mb-2"></i>
                <p class="text-sm font-medium text-gray-800">Permohonan</p>
            </a>
            <a href="{{ route('kabid_kedlog.penyaluran.index') }}" 
               class="p-4 bg-green-50 rounded-lg hover:bg-green-100 transition text-center block">
                <i class="fas fa-exchange-alt text-green-600 text-2xl mb-2"></i>
                <p class="text-sm font-medium text-gray-800">Penyaluran</p>
            </a>
            <a href="{{ route('dashboard.kabid_kedlog') }}" 
               class="p-4 bg-purple-50 rounded-lg hover:bg-purple-100 transition text-center block">
                <i class="fas fa-chart-line text-purple-600 text-2xl mb-2"></i>
                <p class="text-sm font-medium text-gray-800">Dashboard</p>
            </a>
        </div>
    </div>
</div>

<!-- Pending Requests Alert -->
@php
    $pendingCount = App\Models\Permohonan::whereNotIn('id', function($query) { $query->select('permohonan_id')->from('penyalurans'); })->count();
@endphp
@if ($pendingCount > 0)
<div class="mt-8 bg-orange-50 border border-orange-200 rounded-xl p-6">
    <div class="flex items-start space-x-3">
        <div class="bg-orange-100 p-2 rounded-full">
            <i class="fas fa-exclamation-triangle text-orange-600"></i>
        </div>
        <div class="flex-1">
            <h4 class="text-lg font-semibold text-gray-800">Permohonan Menunggu Proses</h4>
            <p class="text-gray-600 mt-1">Ada {{ $pendingCount }} permohonan bantuan yang menunggu proses. Segera tinjau dan verifikasi permohonan tersebut.</p>
            <a href="{{ route('kabid_kedlog.permohonan.index') }}" class="mt-3 inline-block px-4 py-2 bg-orange-600 text-white rounded-lg hover:bg-orange-700 transition text-sm">
                Lihat Permohonan
            </a>
        </div>
    </div>
</div>
@endif
@endsection
