@extends('layouts.app')

@section('title', 'Detail Penerimaan Barang - SISTEM MONITORING STOK LOGISTIK')

@section('content')
<!-- Page Title -->
<div class="mb-6 md:mb-8">
    <h2 class="text-2xl md:text-3xl font-bold text-gray-800">Detail Penerimaan Barang</h2>
    <p class="text-gray-600 mt-2">Lihat detail penerimaan #{{ str_pad($penerimaanBarang->id, 6, '0', STR_PAD_LEFT) }}</p>
</div>

<!-- Breadcrumb -->
<nav class="flex mb-6" aria-label="Breadcrumb">
    <ol class="inline-flex items-center space-x-1 md:space-x-3">
        <li class="inline-flex items-center">
            <a href="{{ route('bpbd.penerimaan-barang.index') }}"
                class="text-gray-700 hover:text-purple-600 inline-flex items-center">
                <i class="fas fa-arrow-left mr-2"></i>
                Kembali
            </a>
        </li>
    </ol>
</nav>

<!-- Success/Error Messages -->
@if(session('success'))
<div class="bg-green-50 border border-green-200 rounded-xl p-4 mb-6">
    <div class="flex items-center">
        <i class="fas fa-check-circle text-green-600 mr-3"></i>
        <p class="text-green-800">{{ session('success') }}</p>
    </div>
</div>
@endif

@if(session('error'))
<div class="bg-red-50 border border-red-200 rounded-xl p-4 mb-6">
    <div class="flex items-center">
        <i class="fas fa-exclamation-circle text-red-600 mr-3"></i>
        <p class="text-red-800">{{ session('error') }}</p>
    </div>
</div>
@endif

<!-- Main Content -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
    <!-- Informasi Penerimaan -->
    <div class="bg-white rounded-xl shadow-lg border border-gray-200 overflow-hidden">
        <div class="bg-gradient-to-r from-purple-600 to-purple-700 px-6 py-4">
            <h3 class="text-lg font-semibold text-white flex items-center">
                <i class="fas fa-info-circle mr-2"></i>
                Informasi Penerimaan
            </h3>
        </div>
        <div class="p-6">
            <div class="space-y-4">
                <!-- Nomor Penerimaan -->
                <div class="flex items-center justify-between py-3 border-b border-gray-100">
                    <span class="text-sm font-medium text-gray-600">Nomor Penerimaan</span>
                    <span
                        class="text-sm font-semibold text-gray-900 bg-purple-100 text-purple-800 px-3 py-1 rounded-full">
                        {{ $penerimaanBarang->nomor_dokumen }}
                    </span>
                </div>

                <!-- Tanggal Penerimaan -->
                <div class="flex items-center justify-between py-3 border-b border-gray-100">
                    <span class="text-sm font-medium text-gray-600 flex items-center">
                        <i class="fas fa-calendar text-gray-400 mr-2"></i>
                        Tanggal Penerimaan
                    </span>
                    <span class="text-sm text-gray-900">{{ $penerimaanBarang->tanggal_penerimaan_formatted }}</span>
                </div>

                <!-- Status -->
                <div class="flex items-center justify-between py-3">
                    <span class="text-sm font-medium text-gray-600">Status</span>
                    {!! $penerimaanBarang->status_badge !!}
                </div>
            </div>
        </div>
    </div>

    <!-- Total & Informasi -->
    <div class="bg-white rounded-xl shadow-lg border border-gray-200 overflow-hidden">
        <div class="bg-gradient-to-r from-green-600 to-green-700 px-6 py-4">
            <h3 class="text-lg font-semibold text-white flex items-center">
                <i class="fas fa-chart-line mr-2"></i>
                Total & Informasi
            </h3>
        </div>
        <div class="p-6">
            <div class="space-y-4">
                <!-- Total Diterima -->
                <div class="flex items-center justify-between py-3 border-b border-gray-100">
                    <span class="text-sm font-medium text-gray-600 flex items-center">
                        <i class="fas fa-money-bill-wave text-gray-400 mr-2"></i>
                        Total Diterima
                    </span>
                    <span class="text-lg font-bold text-green-600">{{ $penerimaanBarang->formatted_total_diterima }}</span>
                </div>

                <!-- Jumlah Item -->
                <div class="flex items-center justify-between py-3 border-b border-gray-100">
                    <span class="text-sm font-medium text-gray-600 flex items-center">
                        <i class="fas fa-box text-gray-400 mr-2"></i>
                        Jumlah Item Diterima
                    </span>
                    <span class="text-sm text-gray-900">{{ $penerimaanBarang->detailPenerimaanBarangs->count() }} item</span>
                </div>

                <!-- Total Quantity -->
                <div class="flex items-center justify-between py-3 border-b border-gray-100">
                    <span class="text-sm font-medium text-gray-600 flex items-center">
                        <i class="fas fa-cubes text-gray-400 mr-2"></i>
                        Total Quantity
                    </span>
                    <span class="text-sm text-gray-900">{{ $penerimaanBarang->detailPenerimaanBarangs->sum('jumlah_diterima') }} unit</span>
                </div>

                <!-- Tanggal Dibuat -->
                <div class="flex items-center justify-between py-3">
                    <span class="text-sm font-medium text-gray-600 flex items-center">
                        <i class="fas fa-history text-gray-400 mr-2"></i>
                        Tanggal Dibuat
                    </span>
                    <span class="text-sm text-gray-900">{{ $penerimaanBarang->created_at->format('d/m/Y H:i') }}</span>
                </div>
            </div>

            <!-- Keterangan -->
            @if($penerimaanBarang->keterangan)
            <div class="mt-6 pt-6 border-t border-gray-200">
                <h4 class="text-sm font-semibold text-gray-700 mb-3 flex items-center">
                    <i class="fas fa-sticky-note text-purple-600 mr-2"></i>
                    Keterangan
                </h4>
                <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                    <p class="text-sm text-blue-800">{{ $penerimaanBarang->keterangan }}</p>
                </div>
            </div>
            @endif
        </div>
    </div>
</div>

<!-- Detail Barang Diterima -->
<div class="bg-white rounded-xl shadow-lg border border-gray-200 overflow-hidden">
    <div class="bg-gradient-to-r from-blue-600 to-blue-700 px-6 py-4">
        <h3 class="text-lg font-semibold text-white flex items-center">
            <i class="fas fa-boxes mr-2"></i>
            Detail Barang Diterima
        </h3>
    </div>

    <div class="p-6">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50 border-b-2 border-gray-200">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">
                            NO
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">
                            NAMA BARANG
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">
                            JUMLAH DITERIMA
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">
                            TANGGAL KADALUARSA
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">
                            KONDISI
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">
                            HARGA
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">
                            SUBTOTAL
                        </th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach($penerimaanBarang->detailPenerimaanBarangs as $index => $detail)
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                            {{ $index + 1 }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center">
                                <div class="flex-shrink-0 h-8 w-8">
                                    <div class="h-8 w-8 rounded-full bg-purple-100 flex items-center justify-center">
                                        <i class="fas fa-box text-purple-600 text-xs"></i>
                                    </div>
                                </div>
                                <div class="ml-3">
                                    <div class="text-sm font-medium text-gray-900">
                                        {{ $detail->barangBantuan->nama }}
                                    </div>
                                    <div class="text-xs text-gray-500">{{ $detail->barangBantuan->satuan }}</div>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm text-gray-900 font-medium">{{ $detail->jumlah_diterima }} {{ $detail->barangBantuan->satuan }}</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm text-gray-900">{{ $detail->tanggal_kadaluarsa_formatted }}</div>
                            {!! $detail->kadaluarsa_status !!}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            {!! $detail->kondisi_badge !!}
                            @if($detail->keterangan_barang)
                            <div class="text-xs text-gray-500 mt-1">{{ $detail->keterangan_barang }}</div>
                            @endif
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                            {{ $detail->formatted_harga }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold text-gray-900">
                            {{ $detail->formatted_subtotal }}
                        </td>
                    </tr>
                    @endforeach
                </tbody>
                <tfoot class="bg-gray-50 border-t-2 border-gray-200">
                    <tr>
                        <td colspan="6" class="px-6 py-4 text-sm font-semibold text-gray-700 text-right">
                            Total
                        </td>
                        <td class="px-6 py-4 text-lg font-bold text-green-600">
                            {{ $penerimaanBarang->formatted_total_diterima }}
                        </td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</div>

<!-- Action Buttons -->
<div class="flex justify-end space-x-3 mt-6">
    <a href="{{ route('bpbd.penerimaan-barang.index') }}"
        class="px-6 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition-colors flex items-center">
        <i class="fas fa-arrow-left mr-2"></i>
        Kembali
    </a>
    <a href="{{ route('bpbd.penerimaan-barang.edit', $penerimaanBarang->id) }}"
        class="px-6 py-2 bg-purple-600 text-white rounded-lg hover:bg-purple-700 transition-colors flex items-center">
        <i class="fas fa-edit mr-2"></i>
        Edit Penerimaan
    </a>
</div>
@endsection
