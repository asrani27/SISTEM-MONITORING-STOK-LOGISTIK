@extends('layouts.app')

@section('title', 'Edit Penerimaan Barang - SISTEM MONITORING STOK LOGISTIK')

@section('content')
<!-- Page Title -->
<div class="mb-6 md:mb-8">
    <h2 class="text-2xl md:text-3xl font-bold text-gray-800">Edit Penerimaan Barang</h2>
    <p class="text-gray-600 mt-2">Edit penerimaan #{{ $penerimaanBarang->nomor_dokumen }}</p>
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
        <li class="inline-flex items-center">
            <a href="{{ route('bpbd.penerimaan-barang.show', $penerimaanBarang->id) }}"
                class="text-gray-700 hover:text-purple-600 inline-flex items-center ml-3">
                <i class="fas fa-eye mr-2"></i>
                Lihat Detail
            </a>
        </li>
    </ol>
</nav>

<!-- Form Edit Penerimaan -->
<div class="bg-white rounded-xl shadow-lg border border-gray-200 overflow-hidden">
    <div class="bg-gradient-to-r from-purple-600 to-purple-700 px-6 py-4">
        <h3 class="text-lg font-semibold text-white flex items-center">
            <i class="fas fa-edit mr-2"></i>
            Edit Penerimaan Barang
        </h3>
    </div>

    <form action="{{ route('bpbd.penerimaan-barang.update', $penerimaanBarang->id) }}" method="POST" class="p-6">
        @csrf
        @method('PUT')

        <!-- Error Messages -->
        @if ($errors->any())
        <div class="bg-red-50 border border-red-200 rounded-xl p-4 mb-6">
            <div class="flex items-start">
                <i class="fas fa-exclamation-triangle text-red-600 mr-3 mt-1"></i>
                <div>
                    <h4 class="text-red-800 font-medium mb-2">Terjadi kesalahan:</h4>
                    <ul class="text-red-700 text-sm space-y-1">
                        @foreach ($errors->all() as $error)
                        <li>• {{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
        @endif

        <!-- Informasi Penerimaan -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            <!-- Tanggal Penerimaan -->
            <div class="mb-4">
                <label for="tanggal_penerimaan" class="block text-sm font-medium text-gray-700 mb-2">
                    Tanggal Penerimaan <span class="text-red-500">*</span>
                </label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <i class="fas fa-calendar text-gray-400"></i>
                    </div>
                    <input type="date" name="tanggal_penerimaan" id="tanggal_penerimaan"
                        class="block w-full pl-10 pr-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500 transition-colors"
                        value="{{ old('tanggal_penerimaan', $penerimaanBarang->tanggal_penerimaan->format('Y-m-d')) }}" required>
                </div>
                @error('tanggal_penerimaan')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Nomor Dokumen -->
            <div class="mb-4">
                <label for="nomor_dokumen" class="block text-sm font-medium text-gray-700 mb-2">
                    Nomor Dokumen <span class="text-red-500">*</span>
                </label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <i class="fas fa-file-alt text-gray-400"></i>
                    </div>
                    <input type="text" name="nomor_dokumen" id="nomor_dokumen"
                        class="block w-full pl-10 pr-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500 transition-colors"
                        value="{{ old('nomor_dokumen', $penerimaanBarang->nomor_dokumen) }}" required>
                </div>
                @error('nomor_dokumen')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Keterangan -->
            <div class="mb-4">
                <label for="keterangan" class="block text-sm font-medium text-gray-700 mb-2">
                    Keterangan
                </label>
                <div class="relative">
                    <div class="absolute top-3 left-3 flex items-start pointer-events-none">
                        <i class="fas fa-sticky-note text-gray-400 mt-1"></i>
                    </div>
                    <textarea name="keterangan" id="keterangan" rows="1"
                        class="block w-full pl-10 pr-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500 transition-colors"
                        placeholder="Tambahkan keterangan (opsional)">{{ old('keterangan', $penerimaanBarang->keterangan) }}</textarea>
                </div>
                @error('keterangan')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <!-- Detail Barang -->
        <div class="border-t border-gray-200 pt-6">
            <div class="flex items-center justify-between mb-4">
                <h4 class="text-lg font-semibold text-gray-800 flex items-center">
                    <i class="fas fa-boxes text-purple-600 mr-2"></i>
                    Detail Barang Diterima
                </h4>
            </div>

            <div class="bg-gray-50 rounded-xl p-4 overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-white border-b border-gray-200">
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">
                                BARANG
                            </th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">
                                HARGA
                            </th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">
                                JUMLAH DITERIMA
                            </th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">
                                TANGGAL KADALUARSA
                            </th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">
                                KONDISI
                            </th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">
                                KETERANGAN
                            </th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($penerimaanBarang->detailPenerimaanBarangs as $index => $detail)
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-3">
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
                                <input type="hidden" name="detail_id[]" value="{{ $detail->id }}">
                            </td>
                            <td class="px-4 py-3">
                                <input type="number" name="harga[]" 
                                    class="block w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500 transition-colors text-sm"
                                    value="{{ old('harga.' . $index, $detail->harga) }}" 
                                    min="0" step="0.01" required>
                                @error('harga.' . $index)
                                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                                @enderror
                            </td>
                            <td class="px-4 py-3">
                                <input type="number" name="jumlah_diterima[]" 
                                    class="block w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500 transition-colors text-sm"
                                    value="{{ old('jumlah_diterima.' . $index, $detail->jumlah_diterima) }}" 
                                    min="1" required>
                                @error('jumlah_diterima.' . $index)
                                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                                @enderror
                            </td>
                            <td class="px-4 py-3">
                                <input type="date" name="tanggal_kadaluarsa[]" 
                                    class="block w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500 transition-colors text-sm"
                                    value="{{ old('tanggal_kadaluarsa.' . $index, $detail->tanggal_kadaluarsa->format('Y-m-d')) }}" 
                                    min="{{ now()->addDays(1)->format('Y-m-d') }}" required>
                                @error('tanggal_kadaluarsa.' . $index)
                                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                                @enderror
                            </td>
                            <td class="px-4 py-3">
                                <select name="kondisi_barang[]" 
                                    class="block w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500 transition-colors text-sm" required>
                                    <option value="">Pilih Kondisi</option>
                                    <option value="baik" {{ old('kondisi_barang.' . $index, $detail->kondisi_barang) == 'baik' ? 'selected' : '' }}>Baik</option>
                                    <option value="rusak_ringan" {{ old('kondisi_barang.' . $index, $detail->kondisi_barang) == 'rusak_ringan' ? 'selected' : '' }}>Rusak Ringan</option>
                                    <option value="rusak_berat" {{ old('kondisi_barang.' . $index, $detail->kondisi_barang) == 'rusak_berat' ? 'selected' : '' }}>Rusak Berat</option>
                                </select>
                                @error('kondisi_barang.' . $index)
                                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                                @enderror
                            </td>
                            <td class="px-4 py-3">
                                <input type="text" name="keterangan_barang[]" 
                                    class="block w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500 transition-colors text-sm"
                                    placeholder="Opsional" 
                                    value="{{ old('keterangan_barang.' . $index, $detail->keterangan_barang) }}">
                                @error('keterangan_barang.' . $index)
                                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                                @enderror
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Form Actions -->
        <div class="flex justify-end space-x-3 mt-8 pt-6 border-t border-gray-200">
            <a href="{{ route('bpbd.penerimaan-barang.index') }}"
                class="px-6 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition-colors flex items-center">
                <i class="fas fa-times mr-2"></i>
                Batal
            </a>
            <button type="submit"
                class="px-6 py-2 bg-purple-600 text-white rounded-lg hover:bg-purple-700 transition-colors flex items-center">
                <i class="fas fa-save mr-2"></i>
                Simpan Perubahan
            </button>
        </div>
    </form>
</div>
@endsection
