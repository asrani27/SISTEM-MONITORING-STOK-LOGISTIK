@extends('layouts.app_admin_desa')

@section('title', 'Edit Penerima Bantuan')

@section('content')
<!-- Page Title -->
<div class="mb-6 md:mb-8">
    <h2 class="text-2xl md:text-3xl font-bold text-gray-800">Edit Penerima Bantuan</h2>
    <p class="text-gray-600 mt-2">Perbarui data penerima bantuan</p>
</div>

<!-- Breadcrumb -->
<div class="flex items-center space-x-2 text-sm text-gray-600 mb-6">
    <a href="{{ route('admin_desa.penerima.index') }}" class="hover:text-blue-600 transition-colors">
        <i class="fas fa-arrow-left mr-1"></i>
        Kembali ke Daftar Penerima
    </a>
</div>

<!-- Main Card -->
<div class="bg-white rounded-xl shadow-lg border border-gray-200 p-6">
    <div class="mb-6">
        <h3 class="text-lg font-semibold text-gray-800">Edit Data Penerima Bantuan</h3>
        <p class="text-sm text-gray-600">Perbarui informasi penerima bantuan</p>
    </div>

    <div class="space-y-6">
  
            <form action="{{ route('admin_desa.penerima.update', $penerimaBantuan->id) }}" method="POST" class="space-y-6">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="nama" class="block text-sm font-medium text-gray-700 mb-1">
                            Nama Lengkap <span class="text-red-500">*</span>
                        </label>
                        <input type="text" 
                               id="nama" 
                               name="nama" 
                               value="{{ old('nama', $penerimaBantuan->nama) }}" 
                               required
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('nama') border-red-500 @enderror">
                        @error('nama')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div>
                        <label for="no_kk" class="block text-sm font-medium text-gray-700 mb-1">
                            Nomor Kartu Keluarga <span class="text-red-500">*</span>
                        </label>
                        <input type="text" 
                               id="no_kk" 
                               name="no_kk" 
                               value="{{ old('no_kk', $penerimaBantuan->no_kk) }}" 
                               required
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('no_kk') border-red-500 @enderror">
                        @error('no_kk')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="nik" class="block text-sm font-medium text-gray-700 mb-1">
                            NIK <span class="text-red-500">*</span>
                        </label>
                        <input type="text" 
                               id="nik" 
                               name="nik" 
                               value="{{ old('nik', $penerimaBantuan->nik) }}" 
                               maxlength="16"
                               required
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('nik') border-red-500 @enderror">
                        <p class="mt-1 text-sm text-gray-500">Masukkan 16 digit NIK</p>
                        @error('nik')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div>
                        <label for="telp" class="block text-sm font-medium text-gray-700 mb-1">
                            Nomor Telepon
                        </label>
                        <input type="text" 
                               id="telp" 
                               name="telp" 
                               value="{{ old('telp', $penerimaBantuan->telp) }}"
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('telp') border-red-500 @enderror">
                        @error('telp')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div>
                    <label for="alamat" class="block text-sm font-medium text-gray-700 mb-1">
                        Alamat Lengkap <span class="text-red-500">*</span>
                    </label>
                    <textarea id="alamat" 
                              name="alamat" 
                              rows="3" 
                              required
                              class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('alamat') border-red-500 @enderror">{{ old('alamat', $penerimaBantuan->alamat) }}</textarea>
                    @error('alamat')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex space-x-3">
                    <button type="submit" 
                            class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-md text-sm font-medium transition-colors duration-200 inline-flex items-center">
                        <i class="fas fa-save mr-2"></i> Update
                    </button>
                    <a href="{{ route('admin_desa.penerima.index') }}" 
                       class="bg-gray-300 hover:bg-gray-400 text-gray-800 px-6 py-2 rounded-md text-sm font-medium transition-colors duration-200 inline-flex items-center">
                        <i class="fas fa-times mr-2"></i> Batal
                    </a>
                </div>
            </form>
    </div>
</div>
  
@endsection

@push('scripts')
<script>
    // Format NIK input to only accept numbers
    document.getElementById('nik').addEventListener('input', function(e) {
        this.value = this.value.replace(/[^0-9]/g, '');
    });

    // Format phone input to only accept numbers
    document.getElementById('telp').addEventListener('input', function(e) {
        this.value = this.value.replace(/[^0-9]/g, '');
    });
</script>
@endpush
