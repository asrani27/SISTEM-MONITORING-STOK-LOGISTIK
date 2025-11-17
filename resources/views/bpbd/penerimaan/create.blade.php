@extends('layouts.app')

@section('title', 'Buat Penerimaan Barang - SISTEM MONITORING STOK LOGISTIK')

@section('content')
<!-- Page Title -->
<div class="mb-6 md:mb-8">
    <h2 class="text-2xl md:text-3xl font-bold text-gray-800">Buat Penerimaan Barang</h2>
    <p class="text-gray-600 mt-2">Tambah penerimaan barang baru ke sistem</p>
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

<!-- Form Penerimaan -->
<div class="bg-white rounded-xl shadow-lg border border-gray-200 overflow-hidden">
    <div class="bg-gradient-to-r from-purple-600 to-purple-700 px-6 py-4">
        <h3 class="text-lg font-semibold text-white flex items-center">
            <i class="fas fa-plus-circle mr-2"></i>
            Form Penerimaan Barang
        </h3>
    </div>

    <form action="{{ route('bpbd.penerimaan-barang.store') }}" method="POST" class="p-6">
        @csrf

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
                        value="{{ old('tanggal_penerimaan', now()->format('Y-m-d')) }}" required>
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
                        value="{{ old('nomor_dokumen', $nomorDokumen) }}" required>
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
                        placeholder="Tambahkan keterangan (opsional)">{{ old('keterangan') }}</textarea>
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
                <button type="button" onclick="addBarang()"
                    class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition-colors text-sm flex items-center">
                    <i class="fas fa-plus mr-2"></i>
                    Tambah Barang
                </button>
            </div>

            <div class="bg-gray-50 rounded-xl p-4">
                <div id="barang-container">
                    <!-- Initial Barang Row -->
                    <div class="barang-row bg-white rounded-lg p-4 mb-3 border border-gray-200">
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-4">
                            <!-- Barang -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Barang <span
                                        class="text-red-500">*</span></label>
                                <select name="barang_id[]"
                                    class="barang-select block w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500 transition-colors text-sm"
                                    required>
                                    <option value="">Pilih Barang</option>
                                    @foreach($barangBantuans as $barang)
                                    <option value="{{ $barang->id }}" {{ old('barang_id.0')==$barang->id ? 'selected' :
                                        '' }} data-satuan="{{ $barang->satuan }}">
                                        {{ $barang->nama_barang }}
                                    </option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- Jumlah Diterima -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Jumlah <span
                                        class="text-red-500">*</span></label>
                                <input type="number" name="jumlah_diterima[]"
                                    class="block w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500 transition-colors text-sm"
                                    value="{{ old('jumlah_diterima.0') }}" min="1" required>
                            </div>

                            <!-- Harga -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Harga <span
                                        class="text-red-500">*</span></label>
                                <input type="number" name="harga[]"
                                    class="harga-input block w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500 transition-colors text-sm"
                                    value="{{ old('harga.0') }}" min="0" step="0.01" required>
                            </div>

                            <!-- Tanggal Kadaluarsa -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Kadaluarsa <span
                                        class="text-red-500">*</span></label>
                                <input type="date" name="tanggal_kadaluarsa[]"
                                    class="block w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500 transition-colors text-sm"
                                    value="{{ old('tanggal_kadaluarsa.0') }}"
                                    min="{{ now()->addDays(1)->format('Y-m-d') }}" required>
                            </div>

                            <!-- Kondisi Barang -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Kondisi <span
                                        class="text-red-500">*</span></label>
                                <select name="kondisi_barang[]"
                                    class="block w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500 transition-colors text-sm"
                                    required>
                                    <option value="">Pilih Kondisi</option>
                                    <option value="baik" {{ old('kondisi_barang.0')=='baik' ? 'selected' : '' }}>Baik
                                    </option>
                                    <option value="rusak_ringan" {{ old('kondisi_barang.0')=='rusak_ringan' ? 'selected'
                                        : '' }}>Rusak Ringan</option>
                                    <option value="rusak_berat" {{ old('kondisi_barang.0')=='rusak_berat' ? 'selected'
                                        : '' }}>Rusak Berat</option>
                                </select>
                            </div>

                            <!-- Keterangan Barang -->
                            <div class="lg:col-span-5">
                                <label class="block text-sm font-medium text-gray-700 mb-1">Keterangan</label>
                                <input type="text" name="keterangan_barang[]"
                                    class="block w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500 transition-colors text-sm"
                                    placeholder="Opsional" value="{{ old('keterangan_barang.0') }}">
                            </div>

                            <!-- Remove Button -->
                            <div class="lg:col-span-5">
                                <button type="button" onclick="removeBarang(this)"
                                    class="px-3 py-1 bg-red-600 text-white rounded-lg hover:bg-red-700 transition-colors text-sm">
                                    <i class="fas fa-trash mr-1"></i>
                                    Hapus
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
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
                Simpan Penerimaan
            </button>
        </div>
    </form>
</div>

<script>
    let barangIndex = 1;

function addBarang() {
    const container = document.getElementById('barang-container');
    const newRow = document.createElement('div');
    newRow.className = 'barang-row bg-white rounded-lg p-4 mb-3 border border-gray-200';
    
    const barangOptions = `@foreach($barangBantuans as $barang)<option value="{{ $barang->id }}" data-satuan="{{ $barang->satuan }}">{{ $barang->nama_barang }}</option>@endforeach`;
    
    newRow.innerHTML = `
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Barang <span class="text-red-500">*</span></label>
                <select name="barang_id[]" class="barang-select block w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500 transition-colors text-sm" required>
                    <option value="">Pilih Barang</option>
                    ${barangOptions}
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Jumlah <span class="text-red-500">*</span></label>
                <input type="number" name="jumlah_diterima[]" class="block w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500 transition-colors text-sm" min="1" required>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Harga <span class="text-red-500">*</span></label>
                <input type="number" name="harga[]" class="harga-input block w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500 transition-colors text-sm" min="0" step="0.01" required>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Kadaluarsa <span class="text-red-500">*</span></label>
                <input type="date" name="tanggal_kadaluarsa[]" class="block w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500 transition-colors text-sm" min="{{ now()->addDays(1)->format('Y-m-d') }}" required>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Kondisi <span class="text-red-500">*</span></label>
                <select name="kondisi_barang[]" class="block w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500 transition-colors text-sm" required>
                    <option value="">Pilih Kondisi</option>
                    <option value="baik">Baik</option>
                    <option value="rusak_ringan">Rusak Ringan</option>
                    <option value="rusak_berat">Rusak Berat</option>
                </select>
            </div>
            <div class="lg:col-span-5">
                <label class="block text-sm font-medium text-gray-700 mb-1">Keterangan</label>
                <input type="text" name="keterangan_barang[]" class="block w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500 transition-colors text-sm" placeholder="Opsional">
            </div>
            <div class="lg:col-span-5">
                <button type="button" onclick="removeBarang(this)" class="px-3 py-1 bg-red-600 text-white rounded-lg hover:bg-red-700 transition-colors text-sm">
                    <i class="fas fa-trash mr-1"></i>
                    Hapus
                </button>
            </div>
        </div>
    `;
    
    container.appendChild(newRow);
    barangIndex++;
}

function removeBarang(button) {
    const rows = document.querySelectorAll('.barang-row');
    if (rows.length > 1) {
        button.closest('.barang-row').remove();
    } else {
        alert('Minimal harus ada satu barang');
    }
}
</script>
@endsection