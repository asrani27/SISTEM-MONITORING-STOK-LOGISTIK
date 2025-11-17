@extends('layouts.app')

@section('title', 'Tambah Barang Bantuan - SISTEM MONITORING STOK LOGISTIK')

@section('content')
    <!-- Page Title -->
    <div class="mb-6 md:mb-8">
        <h2 class="text-2xl md:text-3xl font-bold text-gray-800">Tambah Barang Bantuan</h2>
        <p class="text-gray-600 mt-2">Form tambah barang bantuan baru</p>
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
                    <span class="text-gray-500">Tambah Barang</span>
                </div>
            </li>
        </ol>
    </nav>

    <!-- Form Card -->
    <div class="bg-white rounded-xl shadow-lg border border-gray-200 overflow-hidden">
        <div class="bg-gradient-to-r from-purple-600 to-purple-700 px-6 py-4">
            <h3 class="text-lg font-semibold text-white">Form Barang Bantuan</h3>
        </div>
        
        <form action="{{ route('bpbd.barang.store') }}" method="POST" class="p-6 md:p-8">
            @csrf
            
            <!-- Error Messages -->
            @if($errors->any())
                <div class="bg-red-50 border border-red-200 rounded-xl p-4 mb-6">
                    <div class="flex items-center mb-2">
                        <i class="fas fa-exclamation-circle text-red-600 mr-2"></i>
                        <h4 class="text-red-800 font-medium">Terjadi kesalahan:</h4>
                    </div>
                    <ul class="text-red-700 text-sm space-y-1">
                        @foreach($errors->all() as $error)
                            <li>• {{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <!-- Left Column - Basic Information -->
                <div class="space-y-6">
                    <div class="bg-gray-50 rounded-lg p-4">
                        <h4 class="text-lg font-semibold text-gray-800 mb-4 flex items-center">
                            <i class="fas fa-info-circle text-purple-600 mr-2"></i>
                            Informasi Dasar
                        </h4>
                        
                        <!-- Nama Barang -->
                        <div class="mb-4">
                            <label for="nama_barang" class="block text-sm font-medium text-gray-700 mb-2">
                                Nama Barang <span class="text-red-500">*</span>
                            </label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <i class="fas fa-box text-gray-400"></i>
                                </div>
                                <input type="text" 
                                       name="nama_barang" 
                                       id="nama_barang" 
                                       class="block w-full pl-10 pr-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500 transition-colors"
                                       placeholder="Masukkan nama barang"
                                       value="{{ old('nama_barang') }}"
                                       required>
                            </div>
                        </div>

                        <!-- Satuan -->
                        <div class="mb-4">
                            <label for="satuan" class="block text-sm font-medium text-gray-700 mb-2">
                                Satuan <span class="text-red-500">*</span>
                            </label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <i class="fas fa-weight text-gray-400"></i>
                                </div>
                                <select name="satuan" 
                                        id="satuan" 
                                        class="block w-full pl-10 pr-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500 transition-colors"
                                        required>
                                    <option value="">Pilih Satuan</option>
                                    <option value="pcs" {{ old('satuan') == 'pcs' ? 'selected' : '' }}>Pcs</option>
                                    <option value="box" {{ old('satuan') == 'box' ? 'selected' : '' }}>Box</option>
                                    <option value="karton" {{ old('satuan') == 'karton' ? 'selected' : '' }}>Karton</option>
                                    <option value="sak" {{ old('satuan') == 'sak' ? 'selected' : '' }}>Sak</option>
                                    <option value="liter" {{ old('satuan') == 'liter' ? 'selected' : '' }}>Liter</option>
                                    <option value="kg" {{ old('satuan') == 'kg' ? 'selected' : '' }}>Kilogram</option>
                                    <option value="meter" {{ old('satuan') == 'meter' ? 'selected' : '' }}>Meter</option>
                                    <option value="roll" {{ old('satuan') == 'roll' ? 'selected' : '' }}>Roll</option>
                                </select>
                            </div>
                        </div>

                        <!-- Stok -->
                        <div class="mb-4">
                            <label for="stok" class="block text-sm font-medium text-gray-700 mb-2">
                                Stok Awal <span class="text-red-500">*</span>
                            </label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <i class="fas fa-cubes text-gray-400"></i>
                                </div>
                                <input type="number" 
                                       name="stok" 
                                       id="stok" 
                                       class="block w-full pl-10 pr-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500 transition-colors"
                                       placeholder="0"
                                       value="{{ old('stok') }}"
                                       min="0"
                                       required>
                            </div>
                            <p class="mt-1 text-xs text-gray-500">Masukkan jumlah stok awal barang</p>
                        </div>

                        <!-- Harga -->
                        <div class="mb-4">
                            <label for="harga" class="block text-sm font-medium text-gray-700 mb-2">
                                Harga <span class="text-red-500">*</span>
                            </label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <i class="fas fa-tag text-gray-400"></i>
                                </div>
                                <input type="number" 
                                       name="harga" 
                                       id="harga" 
                                       class="block w-full pl-10 pr-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500 transition-colors"
                                       placeholder="0"
                                       value="{{ old('harga') }}"
                                       min="0"
                                       step="0.01"
                                       required>
                            </div>
                            <p class="mt-1 text-xs text-gray-500">Masukkan harga per satuan barang</p>
                        </div>
                    </div>
                </div>

                <!-- Right Column - Additional Information -->
                <div class="space-y-6">
                    <div class="bg-gray-50 rounded-lg p-4">
                        <h4 class="text-lg font-semibold text-gray-800 mb-4 flex items-center">
                            <i class="fas fa-file-alt text-purple-600 mr-2"></i>
                            Informasi Tambahan
                        </h4>

                        <!-- Deskripsi -->
                        <div class="mb-4">
                            <label for="deskripsi" class="block text-sm font-medium text-gray-700 mb-2">
                                Deskripsi
                            </label>
                            <textarea name="deskripsi" 
                                      id="deskripsi" 
                                      rows="6"
                                      class="block w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500 transition-colors"
                                      placeholder="Masukkan deskripsi barang (opsional)">{{ old('deskripsi') }}</textarea>
                            <p class="mt-1 text-xs text-gray-500">Deskripsi detail tentang barang, spesifikasi, dll.</p>
                        </div>
                    </div>

                    <!-- Quick Tips -->
                    <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                        <h4 class="text-sm font-semibold text-blue-800 mb-2 flex items-center">
                            <i class="fas fa-lightbulb text-blue-600 mr-2"></i>
                            Tips
                        </h4>
                        <ul class="text-sm text-blue-700 space-y-1">
                            <li>• Gunakan nama barang yang jelas dan mudah dikenali</li>
                            <li>• Pilih satuan yang sesuai dengan jenis barang</li>
                            <li>• Isi stok awal dengan jumlah yang akurat</li>
                            <li>• Masukkan harga per satuan barang dengan benar</li>
                            <li>• Tambahkan deskripsi untuk informasi detail</li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Form Actions -->
            <div class="flex justify-end space-x-3 mt-8 pt-6 border-t border-gray-200">
                <a href="{{ route('bpbd.barang.index') }}" 
                   class="px-6 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition-colors flex items-center">
                    <i class="fas fa-times mr-2"></i>
                    Batal
                </a>
                <button type="submit" 
                        class="px-6 py-2 bg-purple-600 text-white rounded-lg hover:bg-purple-700 transition-colors flex items-center">
                    <i class="fas fa-save mr-2"></i>
                    Simpan
                </button>
            </div>
        </form>
    </div>
@endsection

@push('scripts')
<script>
    // Auto-format stok input
    document.getElementById('stok').addEventListener('input', function(e) {
        if (e.target.value < 0) {
            e.target.value = 0;
        }
    });

    // Auto-format harga input
    document.getElementById('harga').addEventListener('input', function(e) {
        if (e.target.value < 0) {
            e.target.value = 0;
        }
    });

    // Auto-capitalize nama barang
    document.getElementById('nama_barang').addEventListener('input', function(e) {
        e.target.value = e.target.value.replace(/\b\w/g, function(l) {
            return l.toUpperCase();
        });
    });
</script>
@endpush
