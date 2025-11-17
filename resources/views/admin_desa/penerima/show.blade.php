@extends('layouts.app_admin_desa')

@section('title', 'Detail Penerima Bantuan')

@section('content')
<!-- Page Title -->
<div class="mb-6 md:mb-8">
    <h2 class="text-2xl md:text-3xl font-bold text-gray-800">Detail Penerima Bantuan</h2>
    <p class="text-gray-600 mt-2">Lihat informasi lengkap penerima bantuan</p>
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
        <h3 class="text-lg font-semibold text-gray-800">Informasi Penerima Bantuan</h3>
        <p class="text-sm text-gray-600">Data lengkap penerima bantuan</p>
    </div>

    <div class="space-y-6">
  
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                <div class="bg-gray-50 rounded-lg p-4">
                    <h4 class="text-sm font-semibold text-gray-700 mb-3">Informasi Pribadi</h4>
                    <div class="space-y-3">
                        <div class="flex justify-between">
                            <span class="text-sm font-medium text-gray-600">Nama Lengkap</span>
                            <span class="text-sm text-gray-900 font-semibold">{{ $penerimaBantuan->nama }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-sm font-medium text-gray-600">Nomor KK</span>
                            <span class="text-sm text-gray-900 font-semibold">{{ $penerimaBantuan->no_kk }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-sm font-medium text-gray-600">NIK</span>
                            <span class="text-sm text-gray-900 font-semibold">{{ $penerimaBantuan->nik }}</span>
                        </div>
                    </div>
                </div>
                
                <div class="bg-gray-50 rounded-lg p-4">
                    <h4 class="text-sm font-semibold text-gray-700 mb-3">Informasi Kontak</h4>
                    <div class="space-y-3">
                        <div class="flex justify-between">
                            <span class="text-sm font-medium text-gray-600">Nomor Telepon</span>
                            <span class="text-sm text-gray-900 font-semibold">{{ $penerimaBantuan->telp ?? '-' }}</span>
                        </div>
                        <div class="flex flex-col">
                            <span class="text-sm font-medium text-gray-600 mb-1">Alamat</span>
                            <span class="text-sm text-gray-900">{{ $penerimaBantuan->alamat }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-sm font-medium text-gray-600">Tanggal Dibuat</span>
                            <span class="text-sm text-gray-900 font-semibold">{{ $penerimaBantuan->created_at->format('d-m-Y H:i') }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="bg-blue-50 rounded-lg p-6 mb-8">
                <h4 class="text-sm font-semibold text-gray-700 mb-4">Informasi Tambahan</h4>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div class="bg-white rounded-lg p-4 border border-blue-200">
                        <div class="flex items-center">
                            <div class="bg-blue-100 rounded-full p-3 mr-3">
                                <i class="fas fa-user text-blue-600"></i>
                            </div>
                            <div>
                                <p class="text-sm text-gray-600">Status</p>
                                <p class="text-lg font-semibold text-gray-900">Aktif</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="bg-white rounded-lg p-4 border border-green-200">
                        <div class="flex items-center">
                            <div class="bg-green-100 rounded-full p-3 mr-3">
                                <i class="fas fa-check text-green-600"></i>
                            </div>
                            <div>
                                <p class="text-sm text-gray-600">Verifikasi</p>
                                <p class="text-lg font-semibold text-gray-900">Terverifikasi</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="bg-white rounded-lg p-4 border border-yellow-200">
                        <div class="flex items-center">
                            <div class="bg-yellow-100 rounded-full p-3 mr-3">
                                <i class="fas fa-clock text-yellow-600"></i>
                            </div>
                            <div>
                                <p class="text-sm text-gray-600">Terakhir Update</p>
                                <p class="text-lg font-semibold text-gray-900">{{ $penerimaBantuan->updated_at->format('d-m-Y') }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="flex flex-wrap gap-3">
                <a href="{{ route('admin_desa.penerima.index') }}" 
                   class="bg-gray-300 hover:bg-gray-400 text-gray-800 px-6 py-2 rounded-md text-sm font-medium transition-colors duration-200 inline-flex items-center">
                    <i class="fas fa-arrow-left mr-2"></i> Kembali ke Daftar
                </a>
                <a href="{{ route('admin_desa.penerima.edit', $penerimaBantuan->id) }}" 
                   class="bg-yellow-600 hover:bg-yellow-700 text-white px-6 py-2 rounded-md text-sm font-medium transition-colors duration-200 inline-flex items-center">
                    <i class="fas fa-edit mr-2"></i> Edit Data
                </a>
                <form action="{{ route('admin_desa.penerima.destroy', $penerimaBantuan->id) }}" 
                      method="POST" class="inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data ini?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" 
                            class="bg-red-600 hover:bg-red-700 text-white px-6 py-2 rounded-md text-sm font-medium transition-colors duration-200 inline-flex items-center">
                        <i class="fas fa-trash mr-2"></i> Hapus Data
                    </button>
                </form>
            </div>
    </div>
</div>
  
@endsection
