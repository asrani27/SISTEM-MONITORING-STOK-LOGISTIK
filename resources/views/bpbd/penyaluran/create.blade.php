@extends('layouts.app')

@section('title', 'Tambah Penyaluran - SISTEM MONITORING STOK LOGISTIK')

@section('content')
<!-- Page Title -->
<div class="mb-6 md:mb-8">
    <h2 class="text-2xl md:text-3xl font-bold text-gray-800">Tambah Penyaluran</h2>
    <p class="text-gray-600 mt-2">Formulir penambahan data penyaluran barang bantuan</p>
</div>

<!-- Breadcrumb -->
<div class="flex items-center space-x-2 text-sm text-gray-600 mb-6">
    <a href="{{ route('penyaluran.index') }}" class="hover:text-purple-600 transition-colors">
        <i class="fas fa-arrow-left mr-1"></i>
        Kembali ke Daftar Penyaluran
    </a>
</div>

<!-- Form Card -->
<div class="bg-white rounded-xl shadow-lg border border-gray-200">
  
    <div class="p-6">
        <form action="{{ route('penyaluran.store') }}" method="POST" id="penyaluranForm">
  
                    @csrf
                    
                    <!-- Informasi Utama - Redesigned -->
                    <div class="bg-gradient-to-r from-blue-50 to-indigo-50 p-6 rounded-xl mb-6 border border-blue-200">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">
                            <i class="fas fa-info-circle mr-2 text-blue-600"></i>
                            Informasi Utama Penyaluran
                        </h3>
                        <div class="grid grid-cols-1 gap-y-4 gap-x-6 sm:grid-cols-2">
                            <div>
                                <label for="nomor" class="block text-sm font-medium text-gray-700 mb-2">
                                    <i class="fas fa-hashtag mr-1 text-blue-600"></i>
                                    Nomor Penyaluran <span class="text-red-500">*</span>
                                </label>
                                <input type="text" 
                                       id="nomor" 
                                       name="nomor" 
                                       value="{{ old('nomor') }}" 
                                       placeholder="Kosongkan untuk nomor otomatis"
                                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all duration-200 hover:border-gray-400 shadow-sm @error('nomor') border-red-500 @enderror">
                                @error('nomor')
                                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="tanggal" class="block text-sm font-medium text-gray-700 mb-2">
                                    <i class="fas fa-calendar-alt mr-1 text-blue-600"></i>
                                    Tanggal <span class="text-red-500">*</span>
                                </label>
                                <input type="date" 
                                       id="tanggal" 
                                       name="tanggal" 
                                       value="{{ old('tanggal', date('Y-m-d')) }}" 
                                       required
                                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all duration-200 hover:border-gray-400 shadow-sm @error('tanggal') border-red-500 @enderror">
                                @error('tanggal')
                                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <div class="mt-4">
                            <label for="permohonan_id" class="block text-sm font-medium text-gray-700 mb-2">
                                <i class="fas fa-file-alt mr-1 text-blue-600"></i>
                                Permohonan <span class="text-red-500">*</span>
                            </label>
                            <select id="permohonan_id" 
                                    name="permohonan_id" 
                                    required
                                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all duration-200 hover:border-gray-400 shadow-sm @error('permohonan_id') border-red-500 @enderror">
                                <option value="">Pilih Permohonan</option>
                                @foreach($permohonans as $permohonan)
                                    <option value="{{ $permohonan->id }}" 
                                            {{ old('permohonan_id') == $permohonan->id ? 'selected' : '' }}>
                                        {{ $permohonan->nomor ?? 'No. ' . $permohonan->id }} - 
                                        {{ $permohonan->adminDesa->desa ?? 'Desa Tidak Diketahui' }} 
                                        ({{ \Carbon\Carbon::parse($permohonan->tanggal)->format('d/m/Y') }})
                                    </option>
                                @endforeach
                            </select>
                            @error('permohonan_id')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <!-- Detail Barang Penyaluran - Redesigned -->
                    <div class="bg-gradient-to-r from-green-50 to-emerald-50 p-6 rounded-xl mb-6 border border-green-200">
                        <div class="flex justify-between items-center mb-4">
                            <h3 class="text-lg font-semibold text-gray-900">
                                <i class="fas fa-boxes mr-2 text-green-600"></i>
                                Detail Barang Penyaluran
                            </h3>
                            <button type="button" 
                                    onclick="addDetail()"
                                    class="inline-flex items-center px-4 py-2 bg-gradient-to-r from-green-600 to-emerald-600 text-white rounded-lg hover:from-green-700 hover:to-emerald-700 focus:ring-2 focus:ring-green-500 focus:ring-offset-2 transition-all duration-200 transform hover:scale-105 shadow-lg font-medium">
                                <i class="fas fa-plus mr-2"></i>
                                Tambah Barang
                            </button>
                        </div>
                        
                        <!-- Detail Container -->
                        <div id="detailContainer" class="space-y-4">
                            <div class="detail-row bg-white p-4 rounded-lg shadow-sm border border-gray-200">
                                <div class="grid grid-cols-1 gap-y-4 gap-x-4 lg:grid-cols-12 items-end">
                                    <div class="lg:col-span-5">
                                        <label class="block text-sm font-medium text-gray-700 mb-2">
                                            <i class="fas fa-cube mr-1 text-green-600"></i>
                                            Barang Bantuan <span class="text-red-500">*</span>
                                        </label>
                                        <select class="barang-select w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all duration-200 hover:border-gray-400 shadow-sm" 
                                                name="barang_bantuan_id[]" required>
                                            <option value="">Pilih Barang</option>
                                            @foreach($barangBantuans as $barang)
                                                <option value="{{ $barang->id }}" 
                                                        data-stok="{{ $barang->stok }}" 
                                                        data-satuan="{{ $barang->satuan }}">
                                                    {{ $barang->nama_barang }} (Stok: {{ $barang->stok }} {{ $barang->satuan }})
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    
                                    <div class="lg:col-span-2">
                                        <label class="block text-sm font-medium text-gray-700 mb-2">
                                            <i class="fas fa-sort-numeric-up mr-1 text-green-600"></i>
                                            Jumlah <span class="text-red-500">*</span>
                                        </label>
                                        <input type="number" 
                                               class="jumlah-input w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all duration-200 hover:border-gray-400 shadow-sm" 
                                               name="jumlah[]" 
                                               min="1" 
                                               placeholder="0">
                                        <p class="mt-1 text-xs text-gray-500 stok-info"></p>
                                    </div>
                                    
                                    <div class="lg:col-span-4">
                                        <label class="block text-sm font-medium text-gray-700 mb-2">
                                            <i class="fas fa-user-check mr-1 text-green-600"></i>
                                            Penerima Bantuan <span class="text-red-500">*</span>
                                        </label>
                                        <select class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all duration-200 hover:border-gray-400 shadow-sm" 
                                                name="penerima_bantuan_id[]" required>
                                            <option value="">Pilih Penerima</option>
                                            @foreach($penerimaBantuans as $penerima)
                                                <option value="{{ $penerima->id }}">
                                                    {{ $penerima->nama }} - {{ $penerima->no_kk }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    
                                    <div class="lg:col-span-1">
                                        <button type="button" 
                                                onclick="removeDetail(this)"
                                                class="w-full inline-flex justify-center items-center px-4 py-3 bg-gradient-to-r from-red-600 to-red-700 text-white rounded-lg hover:from-red-700 hover:to-red-800 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2 transition-all duration-200 transform hover:scale-105 shadow-lg">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Action Buttons - Redesigned -->
                    <div class="flex justify-end space-x-4">
                        <a href="{{ route('penyaluran.index') }}" 
                           class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-gray-500 to-gray-600 text-white rounded-lg hover:from-gray-600 hover:to-gray-700 focus:ring-2 focus:ring-gray-500 focus:ring-offset-2 transition-all duration-200 transform hover:scale-105 shadow-lg font-medium">
                            <i class="fas fa-times mr-2"></i>
                            Batal
                        </a>
                        <button type="submit" 
                                class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-indigo-600 to-blue-600 text-white rounded-lg hover:from-indigo-700 hover:to-blue-700 focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition-all duration-200 transform hover:scale-105 shadow-lg font-medium">
                            <i class="fas fa-save mr-2"></i>
                            Simpan Penyaluran
                        </button>
                    </div>
                </form>
    </div>
</div>
@endsection
  

@push('scripts')
<script>
    let detailIndex = 1;

    function addDetail() {
        const detailContainer = document.getElementById('detailContainer');
        const newDetail = document.createElement('div');
        newDetail.className = 'detail-row bg-white p-4 rounded-lg shadow-sm border border-gray-200';
        newDetail.innerHTML = `
            <div class="grid grid-cols-1 gap-y-4 gap-x-4 lg:grid-cols-12 items-end">
                <div class="lg:col-span-5">
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        <i class="fas fa-cube mr-1 text-green-600"></i>
                        Barang Bantuan <span class="text-red-500">*</span>
                    </label>
                    <select class="barang-select w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all duration-200 hover:border-gray-400 shadow-sm" 
                            name="barang_bantuan_id[]" required>
                        <option value="">Pilih Barang</option>
                        @foreach($barangBantuans as $barang)
                            <option value="{{ $barang->id }}" data-stok="{{ $barang->stok }}" data-satuan="{{ $barang->satuan }}">
                                {{ $barang->nama_barang }} (Stok: {{ $barang->stok }} {{ $barang->satuan }})
                            </option>
                        @endforeach
                    </select>
                </div>
                
                <div class="lg:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        <i class="fas fa-sort-numeric-up mr-1 text-green-600"></i>
                        Jumlah <span class="text-red-500">*</span>
                    </label>
                    <input type="number" 
                           class="jumlah-input w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all duration-200 hover:border-gray-400 shadow-sm" 
                           name="jumlah[]" 
                           min="1" 
                           placeholder="0">
                    <p class="mt-1 text-xs text-gray-500 stok-info"></p>
                </div>
                
                <div class="lg:col-span-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        <i class="fas fa-user-check mr-1 text-green-600"></i>
                        Penerima Bantuan <span class="text-red-500">*</span>
                    </label>
                    <select class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all duration-200 hover:border-gray-400 shadow-sm" 
                            name="penerima_bantuan_id[]" required>
                        <option value="">Pilih Penerima</option>
                        @foreach($penerimaBantuans as $penerima)
                            <option value="{{ $penerima->id }}">
                                {{ $penerima->nama }} - {{ $penerima->no_kk }}
                            </option>
                        @endforeach
                    </select>
                </div>
                
                <div class="lg:col-span-1">
                    <button type="button" 
                            onclick="removeDetail(this)"
                            class="w-full inline-flex justify-center items-center px-4 py-3 bg-gradient-to-r from-red-600 to-red-700 text-white rounded-lg hover:from-red-700 hover:to-red-800 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2 transition-all duration-200 transform hover:scale-105 shadow-lg">
                        <i class="fas fa-trash"></i>
                    </button>
                </div>
            </div>
        `;
        detailContainer.appendChild(newDetail);
        attachBarangChangeListeners();
    }

    function removeDetail(button) {
        const detailRows = document.querySelectorAll('.detail-row');
        if (detailRows.length > 1) {
            button.closest('.detail-row').remove();
        } else {
            alert('Minimal harus ada satu detail barang');
        }
    }

    function attachBarangChangeListeners() {
        document.querySelectorAll('.barang-select').forEach(select => {
            select.removeEventListener('change', handleBarangChange);
            select.addEventListener('change', handleBarangChange);
        });
    }

    function handleBarangChange(e) {
        const selectedOption = e.target.options[e.target.selectedIndex];
        const stok = selectedOption.dataset.stok;
        const satuan = selectedOption.dataset.satuan;
        const jumlahInput = e.target.closest('.detail-row').querySelector('.jumlah-input');
        const stokInfo = e.target.closest('.detail-row').querySelector('.stok-info');
        
        if (stok && satuan) {
            jumlahInput.max = stok;
            stokInfo.textContent = `Maks: ${stok} ${satuan}`;
            stokInfo.className = 'mt-1 text-xs text-green-600 font-medium stok-info';
        } else {
            jumlahInput.removeAttribute('max');
            stokInfo.textContent = '';
        }
        
        // Reset jumlah jika melebihi stok
        if (jumlahInput.value && stok && parseInt(jumlahInput.value) > parseInt(stok)) {
            jumlahInput.value = stok;
        }
    }

    // Form validation dengan tampilan yang lebih baik
    document.getElementById('penyaluranForm').addEventListener('submit', function(e) {
        const barangSelects = document.querySelectorAll('select[name="barang_bantuan_id[]"]');
        const jumlahInputs = document.querySelectorAll('input[name="jumlah[]"]');
        const penerimaSelects = document.querySelectorAll('select[name="penerima_bantuan_id[]"]');
        
        let isValid = true;
        let errorMessage = '';
        
        for (let i = 0; i < barangSelects.length; i++) {
            if (!barangSelects[i].value) {
                errorMessage = 'Silakan pilih barang bantuan untuk semua baris';
                isValid = false;
                break;
            }
            
            if (!jumlahInputs[i].value || jumlahInputs[i].value < 1) {
                errorMessage = 'Silakan masukkan jumlah yang valid untuk semua baris';
                isValid = false;
                break;
            }
            
            if (!penerimaSelects[i].value) {
                errorMessage = 'Silakan pilih penerima bantuan untuk semua baris';
                isValid = false;
                break;
            }
        }
        
        if (!isValid) {
            e.preventDefault();
            // Tampilkan pesan error yang lebih baik
            const errorDiv = document.createElement('div');
            errorDiv.className = 'fixed top-4 right-4 bg-red-50 border border-red-200 text-red-700 px-6 py-4 rounded-lg shadow-lg z-50 max-w-md';
            errorDiv.innerHTML = `
                <div class="flex items-start">
                    <i class="fas fa-exclamation-triangle mr-3 text-red-500 mt-0.5"></i>
                    <div>
                        <h4 class="font-semibold text-red-800">Validasi Gagal</h4>
                        <p class="text-sm mt-1">${errorMessage}</p>
                    </div>
                    <button onclick="this.parentElement.parentElement.remove()" class="ml-3 text-red-400 hover:text-red-600">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
            `;
            document.body.appendChild(errorDiv);
            
            // Auto remove setelah 5 detik
            setTimeout(() => {
                if (errorDiv.parentElement) {
                    errorDiv.remove();
                }
            }, 5000);
        }
    });

    // Initialize
    document.addEventListener('DOMContentLoaded', function() {
        attachBarangChangeListeners();
    });
</script>
@endpush
