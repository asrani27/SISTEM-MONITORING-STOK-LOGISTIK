@extends('layouts.app_kabid_kedlog')

@section('title', 'Detail Penyaluran')

@section('content')
<!-- Page Title -->
<div class="mb-6 md:mb-8">
    <div class="flex items-center justify-between">
        <div>
            <h2 class="text-2xl md:text-3xl font-bold text-gray-800">Detail Penyaluran</h2>
            <p class="text-gray-600 mt-2">Informasi lengkap penyaluran barang bantuan</p>
        </div>
        <a href="{{ route('kabid_kedlog.penyaluran.index') }}" 
            class="inline-flex items-center px-4 py-2 bg-gray-600 text-white rounded-lg hover:bg-gray-700 transition-colors duration-200">
            <i class="fas fa-arrow-left mr-2"></i>
            Kembali
        </a>
    </div>
</div>

<!-- Main Card -->
<div class="bg-white rounded-xl shadow-lg border border-gray-200 overflow-hidden">
    <div class="bg-gradient-to-r from-orange-600 to-red-600 px-6 py-4">
        <div class="flex items-center justify-between">
            <div>
                <h3 class="text-lg font-semibold text-white">Detail Penyaluran</h3>
                <p class="text-orange-100 text-sm mt-1">Nomor: {{ $penyaluran->nomor }}</p>
            </div>
            <div class="flex items-center space-x-2">
                <div class="bg-white bg-opacity-20 px-3 py-1 rounded-full">
                    <i class="fas fa-calendar text-white mr-1"></i>
                    <span class="text-white text-sm">{{ \Carbon\Carbon::parse($penyaluran->tanggal)->format('d/m/Y') }}</span>
                </div>
            </div>
        </div>
    </div>

    <div class="px-4 py-5 sm:p-6">
        <!-- Informasi Penyaluran -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
            <div class="bg-gradient-to-r from-orange-50 to-red-50 p-6 rounded-xl border border-orange-200">
                <h4 class="text-lg font-semibold text-gray-800 mb-4">
                    <i class="fas fa-info-circle text-orange-600 mr-2"></i>
                    Informasi Penyaluran
                </h4>
                <div class="space-y-3">
                    <div class="flex justify-between items-center">
                        <span class="text-sm font-medium text-gray-600">Nomor Penyaluran:</span>
                        <span class="text-sm font-bold text-gray-900">{{ $penyaluran->nomor }}</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-sm font-medium text-gray-600">Tanggal:</span>
                        <span class="text-sm font-bold text-gray-900">{{ \Carbon\Carbon::parse($penyaluran->tanggal)->format('d/m/Y') }}</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-sm font-medium text-gray-600">Desa:</span>
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-purple-100 text-purple-800">
                            {{ $penyaluran->permohonan->adminDesa->desa ?? '-' }}
                        </span>
                    </div>
                </div>
            </div>

            <div class="bg-gradient-to-r from-blue-50 to-indigo-50 p-6 rounded-xl border border-blue-200">
                <h4 class="text-lg font-semibold text-gray-800 mb-4">
                    <i class="fas fa-chart-bar text-blue-600 mr-2"></i>
                    Ringkasan
                </h4>
                <div class="space-y-3">
                    <div class="flex justify-between items-center">
                        <span class="text-sm font-medium text-gray-600">Total Jenis Barang:</span>
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                            {{ $penyaluran->detailPenyalurans->count() }} Jenis
                        </span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-sm font-medium text-gray-600">Total Penerima:</span>
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                            {{ $penyaluran->detailPenyalurans->pluck('penerima_bantuan_id')->unique()->count() }} Orang
                        </span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Detail Barang -->
        <div class="mb-8">
            <h4 class="text-lg font-semibold text-gray-800 mb-4">
                <i class="fas fa-box text-orange-600 mr-2"></i>
                Detail Barang yang Disalurkan
            </h4>
            <div class="overflow-hidden shadow ring-1 ring-black ring-opacity-5 md:rounded-lg">
                <table class="min-w-full divide-y divide-gray-300">
                    <thead class="bg-gray-50">
                        <tr>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                No
                            </th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Nama Barang
                            </th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Jumlah
                            </th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Satuan
                            </th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Penerima
                            </th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse ($penyaluran->detailPenyalurans as $index => $detail)
                        <tr class="hover:bg-gray-50 transition-colors duration-150">
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                {{ $index + 1 }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                {{ $detail->barangBantuan->nama_barang ?? '-' }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                    {{ $detail->jumlah }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                {{ $detail->barangBantuan->satuan ?? '-' }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                    {{ $detail->penerimaBantuan->nama ?? '-' }}
                                </span>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="px-6 py-4 whitespace-nowrap text-center text-sm text-gray-500">
                                Tidak ada detail barang
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Daftar Penerima -->
        <div>
            <h4 class="text-lg font-semibold text-gray-800 mb-4">
                <i class="fas fa-users text-orange-600 mr-2"></i>
                Daftar Penerima Bantuan
            </h4>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                @php
                    $uniquePenerima = $penyaluran->detailPenyalurans->pluck('penerimaBantuan')->unique('id');
                @endphp
                @forelse ($uniquePenerima as $penerima)
                <div class="bg-gradient-to-r from-green-50 to-teal-50 p-4 rounded-lg border border-green-200">
                    <div class="flex items-center mb-2">
                        <i class="fas fa-user-circle text-green-600 mr-2 text-lg"></i>
                        <h5 class="font-semibold text-gray-800">{{ $penerima->nama ?? '-' }}</h5>
                    </div>
                    <div class="space-y-1 text-sm text-gray-600">
                        <p><i class="fas fa-id-card mr-1 text-gray-400"></i> {{ $penerima->nik ?? '-' }}</p>
                        <p><i class="fas fa-phone mr-1 text-gray-400"></i> {{ $penerima->no_telepon ?? '-' }}</p>
                        <p><i class="fas fa-map-marker-alt mr-1 text-gray-400"></i> {{ $penerima->alamat ?? '-' }}</p>
                    </div>
                </div>
                @empty
                <div class="col-span-full text-center text-gray-500 py-8">
                    <i class="fas fa-users-slash text-4xl text-gray-300 mb-2"></i>
                    <p>Tidak ada data penerima</p>
                </div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Initialize DataTable jika diperlukan
    $(document).ready(function() {
        // Tambahkan interaktivitas jika diperlukan
    });
</script>
@endpush
