@extends('layouts.app_admin_desa')

@section('title', 'Detail Permohonan Bantuan')

@section('content')
<div class="p-6">
    <div class="bg-white rounded-lg shadow-md">
        <div class="px-6 py-4 border-b border-gray-200 flex justify-between items-center">
            <h3 class="text-lg font-semibold text-gray-900">Detail Permohonan Bantuan</h3>
            <div class="flex space-x-2">
                <a href="{{ route('admin_desa.permohonan.index') }}" 
                   class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded-md text-sm font-medium transition-colors duration-200 inline-flex items-center">
                    <i class="fas fa-arrow-left mr-2"></i> Kembali
                </a>
                <a href="{{ route('admin_desa.permohonan.edit', $permohonan) }}" 
                   class="bg-yellow-600 hover:bg-yellow-700 text-white px-4 py-2 rounded-md text-sm font-medium transition-colors duration-200 inline-flex items-center">
                    <i class="fas fa-edit mr-2"></i> Edit
                </a>
            </div>
        </div>
        
        <div class="p-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                <div class="bg-gray-50 rounded-lg p-4">
                    <h4 class="text-sm font-semibold text-gray-700 mb-3">Informasi Permohonan</h4>
                    <div class="space-y-3">
                        <div class="flex justify-between">
                            <span class="text-sm font-medium text-gray-600">Tanggal Permohonan</span>
                            <span class="text-sm text-gray-900 font-semibold">{{ $permohonan->tanggal->format('d-m-Y') }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-sm font-medium text-gray-600">Jumlah KK</span>
                            <span class="text-sm text-gray-900 font-semibold">{{ $permohonan->jumlah_KK }} KK</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-sm font-medium text-gray-600">Jumlah Jiwa</span>
                            <span class="text-sm text-gray-900 font-semibold">{{ $permohonan->jumlah_jiwa }} Jiwa</span>
                        </div>
                    </div>
                </div>
                
                <div class="bg-gray-50 rounded-lg p-4">
                    <h4 class="text-sm font-semibold text-gray-700 mb-3">Status & Prioritas</h4>
                    <div class="space-y-3">
                        <div class="flex justify-between items-center">
                            <span class="text-sm font-medium text-gray-600">Prioritas</span>
                            @switch($permohonan->prioritas_permohonan)
                                @case('Rendah')
                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                                        {{ $permohonan->prioritas_permohonan }}
                                    </span>
                                    @break
                                @case('Sedang')
                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800">
                                        {{ $permohonan->prioritas_permohonan }}
                                    </span>
                                    @break
                                @case('Tinggi')
                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-orange-100 text-orange-800">
                                        {{ $permohonan->prioritas_permohonan }}
                                    </span>
                                    @break
                                @case('Sangat Tinggi')
                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">
                                        {{ $permohonan->prioritas_permohonan }}
                                    </span>
                                    @break
                            @endswitch
                        </div>
                        <div class="flex justify-between">
                            <span class="text-sm font-medium text-gray-600">Tanggal Dibuat</span>
                            <span class="text-sm text-gray-900 font-semibold">{{ $permohonan->created_at->format('d-m-Y H:i') }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-sm font-medium text-gray-600">Terakhir Update</span>
                            <span class="text-sm text-gray-900 font-semibold">{{ $permohonan->updated_at->format('d-m-Y H:i') }}</span>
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
                                <i class="fas fa-users text-blue-600"></i>
                            </div>
                            <div>
                                <p class="text-sm text-gray-600">Rata-rata per KK</p>
                                <p class="text-lg font-semibold text-gray-900">{{ number_format($permohonan->jumlah_jiwa / $permohonan->jumlah_KK, 1) }} Jiwa</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="bg-white rounded-lg p-4 border border-green-200">
                        <div class="flex items-center">
                            <div class="bg-green-100 rounded-full p-3 mr-3">
                                <i class="fas fa-calendar-check text-green-600"></i>
                            </div>
                            <div>
                                <p class="text-sm text-gray-600">Umur Permohonan</p>
                                <p class="text-lg font-semibold text-gray-900">{{ $permohonan->created_at->diffForHumans() }}</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="bg-white rounded-lg p-4 border border-yellow-200">
                        <div class="flex items-center">
                            <div class="bg-yellow-100 rounded-full p-3 mr-3">
                                <i class="fas fa-file-alt text-yellow-600"></i>
                            </div>
                            <div>
                                <p class="text-sm text-gray-600">Status Lampiran</p>
                                <p class="text-lg font-semibold text-gray-900">
                                    {{ $permohonan->lampiran_pendukung ? 'Tersedia' : 'Tidak Ada' }}
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            @if($permohonan->lampiran_pendukung)
                <div class="bg-gray-50 rounded-lg p-6 mb-8">
                    <h4 class="text-sm font-semibold text-gray-700 mb-4">Lampiran Pendukung</h4>
                    <div class="flex items-center justify-between p-4 bg-white rounded-lg border border-gray-200">
                        <div class="flex items-center">
                            <div class="bg-blue-100 rounded-full p-3 mr-4">
                                <i class="fas fa-file text-blue-600"></i>
                            </div>
                            <div>
                                <p class="text-sm font-medium text-gray-900">{{ $permohonan->lampiran_pendukung }}</p>
                                <p class="text-xs text-gray-500">
                                    @if(file_exists(public_path('uploads/lampiran/' . $permohonan->lampiran_pendukung)))
                                        Ukuran: {{ number_format(filesize(public_path('uploads/lampiran/' . $permohonan->lampiran_pendukung)) / 1024, 2) }} KB
                                    @endif
                                </p>
                            </div>
                        </div>
                        <a href="{{ asset('uploads/lampiran/' . $permohonan->lampiran_pendukung) }}" 
                           target="_blank" 
                           class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-md text-sm font-medium transition-colors duration-200 inline-flex items-center">
                            <i class="fas fa-download mr-2"></i> Download
                        </a>
                    </div>
                </div>
            @endif

            <div class="flex flex-wrap gap-3">
                <a href="{{ route('admin_desa.permohonan.index') }}" 
                   class="bg-gray-300 hover:bg-gray-400 text-gray-800 px-6 py-2 rounded-md text-sm font-medium transition-colors duration-200 inline-flex items-center">
                    <i class="fas fa-arrow-left mr-2"></i> Kembali ke Daftar
                </a>
                <a href="{{ route('admin_desa.permohonan.edit', $permohonan) }}" 
                   class="bg-yellow-600 hover:bg-yellow-700 text-white px-6 py-2 rounded-md text-sm font-medium transition-colors duration-200 inline-flex items-center">
                    <i class="fas fa-edit mr-2"></i> Edit Data
                </a>
                <form action="{{ route('admin_desa.permohonan.destroy', $permohonan) }}" 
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
</div>
@endsection
