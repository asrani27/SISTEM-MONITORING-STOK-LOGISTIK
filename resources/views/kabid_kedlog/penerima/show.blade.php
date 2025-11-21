@extends('layouts.app_kabid_kedlog')

@section('title', 'Detail Penerima Bantuan - Kabid Kedlog')

@section('content')
<!-- Page Title -->
<div class="mb-6 md:mb-8">
    <div class="flex items-center space-x-4">
        <a href="{{ route('kabid_kedlog.penerima.index') }}" 
           class="text-gray-600 hover:text-gray-900 transition-colors">
            <i class="fas fa-arrow-left mr-2"></i>Kembali
        </a>
        <div class="h-6 w-px bg-gray-300"></div>
        <h2 class="text-2xl md:text-3xl font-bold text-gray-800">Detail Penerima Bantuan</h2>
    </div>
</div>

<!-- Main Card -->
<div class="bg-white rounded-xl shadow-lg border border-gray-200 p-6">
    <div class="mb-6">
        <h3 class="text-lg font-semibold text-gray-800">Informasi Penerima</h3>
        <p class="text-sm text-gray-600">Data lengkap penerima bantuan</p>
    </div>

    @if(session('success'))
        <div class="bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-md mb-6 flex justify-between items-center">
            <div class="flex">
                <i class="fas fa-check-circle mr-2 mt-0.5"></i>
                {{ session('success') }}
            </div>
            <button onclick="this.parentElement.remove()" class="text-green-600 hover:text-green-800">
                <i class="fas fa-times"></i>
            </button>
        </div>
    @endif

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <!-- Informasi Pribadi -->
        <div class="space-y-4">
            <h4 class="text-md font-semibold text-gray-800 border-b border-gray-200 pb-2">Informasi Pribadi</h4>
            
            <div class="space-y-3">
                <div class="flex">
                    <span class="text-sm font-medium text-gray-500 w-32">Nama Lengkap</span>
                    <span class="text-sm text-gray-900">: {{ $penerimaBantuan->nama }}</span>
                </div>
                
                <div class="flex">
                    <span class="text-sm font-medium text-gray-500 w-32">NIK</span>
                    <span class="text-sm text-gray-900">: {{ $penerimaBantuan->nik }}</span>
                </div>
                
                <div class="flex">
                    <span class="text-sm font-medium text-gray-500 w-32">No. KK</span>
                    <span class="text-sm text-gray-900">: {{ $penerimaBantuan->no_kk }}</span>
                </div>
                
                <div class="flex">
                    <span class="text-sm font-medium text-gray-500 w-32">Tempat Lahir</span>
                    <span class="text-sm text-gray-900">: {{ $penerimaBantuan->tempat_lahir ?? '-' }}</span>
                </div>
                
                <div class="flex">
                    <span class="text-sm font-medium text-gray-500 w-32">Tanggal Lahir</span>
                    <span class="text-sm text-gray-900">: {{ $penerimaBantuan->tanggal_lahir ? \Carbon\Carbon::parse($penerimaBantuan->tanggal_lahir)->format('d/m/Y') : '-' }}</span>
                </div>
                
                <div class="flex">
                    <span class="text-sm font-medium text-gray-500 w-32">Jenis Kelamin</span>
                    <span class="text-sm text-gray-900">: {{ $penerimaBantuan->jenis_kelamin ?? '-' }}</span>
                </div>
            </div>
        </div>

        <!-- Informasi Kontak & Alamat -->
        <div class="space-y-4">
            <h4 class="text-md font-semibold text-gray-800 border-b border-gray-200 pb-2">Informasi Kontak & Alamat</h4>
            
            <div class="space-y-3">
                <div class="flex">
                    <span class="text-sm font-medium text-gray-500 w-32">Telepon</span>
                    <span class="text-sm text-gray-900">: {{ $penerimaBantuan->telp ?? '-' }}</span>
                </div>
                
                <div class="flex">
                    <span class="text-sm font-medium text-gray-500 w-32">Email</span>
                    <span class="text-sm text-gray-900">: {{ $penerimaBantuan->email ?? '-' }}</span>
                </div>
                
                <div class="flex">
                    <span class="text-sm font-medium text-gray-500 w-32">Alamat</span>
                    <span class="text-sm text-gray-900 flex-1">: {{ $penerimaBantuan->alamat }}</span>
                </div>
                
                <div class="flex">
                    <span class="text-sm font-medium text-gray-500 w-32">RT/RW</span>
                    <span class="text-sm text-gray-900">: {{ $penerimaBantuan->rt ?? '-' }}/{{ $penerimaBantuan->rw ?? '-' }}</span>
                </div>
                
                <div class="flex">
                    <span class="text-sm font-medium text-gray-500 w-32">Kelurahan</span>
                    <span class="text-sm text-gray-900">: {{ $penerimaBantuan->kelurahan ?? '-' }}</span>
                </div>
                
                <div class="flex">
                    <span class="text-sm font-medium text-gray-500 w-32">Kecamatan</span>
                    <span class="text-sm text-gray-900">: {{ $penerimaBantuan->kecamatan ?? '-' }}</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Informasi Tambahan -->
    <div class="mt-6 pt-6 border-t border-gray-200">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="space-y-4">
                <h4 class="text-md font-semibold text-gray-800 border-b border-gray-200 pb-2">Informasi Tambahan</h4>
                
                <div class="space-y-3">
                    <div class="flex">
                        <span class="text-sm font-medium text-gray-500 w-32">Pekerjaan</span>
                        <span class="text-sm text-gray-900">: {{ $penerimaBantuan->pekerjaan ?? '-' }}</span>
                    </div>
                    
                    <div class="flex">
                        <span class="text-sm font-medium text-gray-500 w-32">Pendidikan</span>
                        <span class="text-sm text-gray-900">: {{ $penerimaBantuan->pendidikan ?? '-' }}</span>
                    </div>
                    
                    <div class="flex">
                        <span class="text-sm font-medium text-gray-500 w-32">Status Kawin</span>
                        <span class="text-sm text-gray-900">: {{ $penerimaBantuan->status_kawin ?? '-' }}</span>
                    </div>
                </div>
            </div>

            <div class="space-y-4">
                <h4 class="text-md font-semibold text-gray-800 border-b border-gray-200 pb-2">Informasi Sistem</h4>
                
                <div class="space-y-3">
                    <div class="flex">
                        <span class="text-sm font-medium text-gray-500 w-32">ID Penerima</span>
                        <span class="text-sm text-gray-900">: {{ $penerimaBantuan->id }}</span>
                    </div>
                    
                    <div class="flex">
                        <span class="text-sm font-medium text-gray-500 w-32">Dibuat</span>
                        <span class="text-sm text-gray-900">: {{ $penerimaBantuan->created_at ? \Carbon\Carbon::parse($penerimaBantuan->created_at)->format('d/m/Y H:i') : '-' }}</span>
                    </div>
                    
                    <div class="flex">
                        <span class="text-sm font-medium text-gray-500 w-32">Diperbarui</span>
                        <span class="text-sm text-gray-900">: {{ $penerimaBantuan->updated_at ? \Carbon\Carbon::parse($penerimaBantuan->updated_at)->format('d/m/Y H:i') : '-' }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Action Buttons -->
    <div class="mt-8 pt-6 border-t border-gray-200">
        <div class="flex justify-end space-x-3">
            <a href="{{ route('kabid_kedlog.penerima.index') }}" 
               class="px-4 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition-colors">
                <i class="fas fa-arrow-left mr-2"></i>Kembali ke Daftar
            </a>
        </div>
    </div>
</div>
@endsection
