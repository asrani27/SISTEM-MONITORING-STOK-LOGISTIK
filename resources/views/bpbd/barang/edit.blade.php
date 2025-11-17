@extends('layouts.app')

@section('title', 'Edit Barang Bantuan - SISTEM MONITORING STOK LOGISTIK')

@section('content')
    <!-- Page Title -->
    <div class="mb-6 md:mb-8">
        <h2 class="text-2xl md:text-3xl font-bold text-gray-800">Edit Barang Bantuan</h2>
        <p class="text-gray-600 mt-2">Form edit data barang bantuan</p>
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
                    <span class="text-gray-500">Edit Barang</span>
                </div>
            </li>
        </ol>
    </nav>

    <!-- Barang Info Card -->
    <div class="bg-purple-50 border border-purple-200 rounded-xl p-4 mb-6">
        <div class="flex items-center">
            <div class="flex-shrink-0 h-12 w-12">
                <div class="h-12 w-12 rounded-full bg-purple-100 flex items-center justify-center">
                    <i class="fas fa-box text-purple-600 text-lg"></i>
                </div>
            </div>
            <div class="ml-4">
                <h3 class="text-lg font-medium text-purple-900">{{ $barang->nama_barang }}</h3>
                <p class="text-sm text-purple-700">{{ $barang->satuan }} • Stok: {{ number_format($barang->stok) }}</p>
            </div>
        </div>
    </div>

    <!-- Form Card -->
    <div class="bg-white rounded-xl shadow-lg border border-gray-200 overflow-hidden">
        <div class="bg-gradient-to-r from-purple-600 to-purple-700 px-6 py-4">
            <h3 class="text-lg font-semibold text-white">Form Barang Bantuan</h3>
        </div>
        
        <form action="{{ route('bpbd.barang.update', $barang) }}" method="POST" class="p-6 md:p-8">
            @csrf
            @method('PUT')
            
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
                                       value="{{ old('nama_barang', $barang->nama_barang) }}"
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
                                    <option value="pcs" {{ old('satuan', $barang->satuan) == 'pcs' ? 'selected' : '' }}>Pcs</option>
                                    <option value="box" {{ old('satuan', $barang->satuan) == 'box' ? 'selected' : '' }}>Box</option>
                                    <option value="karton" {{ old('satuan', $barang->satuan) == 'karton' ? 'selected' : '' }}>Karton</option>
                                    <option value="sak" {{ old('satuan', $barang->satuan) == 'sak' ? 'selected' : '' }}>Sak</option>
                                    <option value="liter" {{ old('satuan', $barang->satuan) == 'liter' ? 'selected' : '' }}>Liter</option>
                                    <option value="kg" {{ old('satuan', $barang->satuan) == 'kg' ? 'selected' : '' }}>Kilogram</option>
                                    <option value="meter" {{ old('satuan', $barang->satuan) == 'meter' ? 'selected' : '' }}>Meter</option>
                                    <option value="roll" {{ old('satuan', $barang->satuan) == 'roll' ? 'selected' : '' }}>Roll</option>
                                </select>
                            </div>
                        </div>

                        <!-- Stok -->
                        <div class="mb-4">
                            <label for="stok" class="block text-sm font-medium text-gray-700 mb-2">
                                Stok <span class="text-red-500">*</span>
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
                                       value="{{ old('stok', $barang->stok) }}"
                                       min="0"
                                       required>
                            </div>
                            <p class="mt-1 text-xs text-gray-500">Perbarui jumlah stok barang</p>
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
                                       value="{{ old('harga', $barang->harga) }}"
                                       min="0"
                                       step="0.01"
                                       required>
                            </div>
                            <p class="mt-1 text-xs text-gray-500">Perbarui harga per satuan barang</p>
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
                                      placeholder="Masukkan deskripsi barang (opsional)">{{ old('deskripsi', $barang->deskripsi) }}</textarea>
                            <p class="mt-1 text-xs text-gray-500">Deskripsi detail tentang barang, spesifikasi, dll.</p>
                        </div>
                    </div>

                    <!-- Barang Info -->
                    <div class="bg-gray-50 rounded-lg p-4">
                        <h4 class="text-sm font-semibold text-gray-800 mb-3 flex items-center">
                            <i class="fas fa-info text-purple-600 mr-2"></i>
                            Informasi Barang
                        </h4>
                        <div class="grid grid-cols-1 gap-2 text-sm">
                            <div>
                                <span class="text-gray-500">ID Barang:</span>
                                <span class="ml-2 font-medium text-gray-900">#{{ $barang->id }}</span>
                            </div>
                            <div>
                                <span class="text-gray-500">Status Stok:</span>
                                @if($barang->stok > 50)
                                    <span class="ml-2 font-medium text-green-600">Aman</span>
                                @elseif($barang->stok > 10)
                                    <span class="ml-2 font-medium text-yellow-600">Sedang</span>
                                @else
                                    <span class="ml-2 font-medium text-red-600">Menipis</span>
                                @endif
                            </div>
                            <div>
                                <span class="text-gray-500">Dibuat:</span>
                                <span class="ml-2 font-medium text-gray-900">{{ $barang->created_at->format('d M Y, H:i') }}</span>
                            </div>
                            <div>
                                <span class="text-gray-500">Terakhir Update:</span>
                                <span class="ml-2 font-medium text-gray-900">{{ $barang->updated_at->format('d M Y, H:i') }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Warning Info -->
            <div class="mt-6 p-4 bg-yellow-50 border border-yellow-200 rounded-lg">
                <div class="flex items-center">
                    <i class="fas fa-exclamation-triangle text-yellow-600 mr-2"></i>
                    <p class="text-sm text-yellow-800">
                        <strong>Perhatian:</strong> Mengubah data barang akan memengaruhi sistem monitoring stok logistik.
                    </p>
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
                    Update Barang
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
