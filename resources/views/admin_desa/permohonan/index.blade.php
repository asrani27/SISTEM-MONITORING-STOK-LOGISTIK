@extends('layouts.app_admin_desa')

@section('title', 'Daftar Permohonan Bantuan')

@section('content')
<div class="p-6">
    <div class="bg-white rounded-lg shadow-md">
        <div class="px-6 py-4 border-b border-gray-200 flex justify-between items-center">
            <h3 class="text-lg font-semibold text-gray-900">Daftar Permohonan Bantuan</h3>
            <a href="{{ route('admin_desa.permohonan.create') }}" 
               class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-md text-sm font-medium transition-colors duration-200 inline-flex items-center">
                <i class="fas fa-plus mr-2"></i> Tambah Permohonan
            </a>
        </div>
        
        <div class="p-6">
            @if (session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4 flex justify-between items-center">
                    <span class="block sm:inline">{{ session('success') }}</span>
                    <button onclick="this.parentElement.style.display='none'" class="text-green-700 hover:text-green-900">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
            @endif

            @if (session('error'))
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4 flex justify-between items-center">
                    <span class="block sm:inline">{{ session('error') }}</span>
                    <button onclick="this.parentElement.style.display='none'" class="text-red-700 hover:text-red-900">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
            @endif

            <!-- Form Pencarian dan Filter -->
            <form method="GET" action="{{ route('admin_desa.permohonan.index') }}" class="mb-6 bg-gray-50 p-4 rounded-lg">
                <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    <!-- Pencarian Jumlah KK/Jiwa -->
                    <div>
                        <label for="search" class="block text-sm font-medium text-gray-700 mb-1">
                            <i class="fas fa-search mr-1"></i> Cari Data
                        </label>
                        <input type="text" 
                               id="search" 
                               name="search" 
                               value="{{ request('search') }}" 
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent"
                               placeholder="Masukkan jumlah KK atau jiwa...">
                    </div>

                    <!-- Filter Prioritas -->
                    <div>
                        <label for="prioritas" class="block text-sm font-medium text-gray-700 mb-1">
                            <i class="fas fa-flag mr-1"></i> Prioritas
                        </label>
                        <select id="prioritas" 
                                name="prioritas" 
                                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent">
                            <option value="">Semua Prioritas</option>
                            <option value="Rendah" {{ request('prioritas') == 'Rendah' ? 'selected' : '' }}>Rendah</option>
                            <option value="Sedang" {{ request('prioritas') == 'Sedang' ? 'selected' : '' }}>Sedang</option>
                            <option value="Tinggi" {{ request('prioritas') == 'Tinggi' ? 'selected' : '' }}>Tinggi</option>
                            <option value="Sangat Tinggi" {{ request('prioritas') == 'Sangat Tinggi' ? 'selected' : '' }}>Sangat Tinggi</option>
                        </select>
                    </div>

                    <!-- Filter Tanggal Awal -->
                    <div>
                        <label for="tanggal_awal" class="block text-sm font-medium text-gray-700 mb-1">
                            <i class="fas fa-calendar-alt mr-1"></i> Tanggal Awal
                        </label>
                        <input type="date" 
                               id="tanggal_awal" 
                               name="tanggal_awal" 
                               value="{{ request('tanggal_awal') }}" 
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent">
                    </div>

                    <!-- Filter Tanggal Akhir -->
                    <div>
                        <label for="tanggal_akhir" class="block text-sm font-medium text-gray-700 mb-1">
                            <i class="fas fa-calendar-alt mr-1"></i> Tanggal Akhir
                        </label>
                        <input type="date" 
                               id="tanggal_akhir" 
                               name="tanggal_akhir" 
                               value="{{ request('tanggal_akhir') }}" 
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent">
                    </div>
                </div>

                <!-- Tombol Aksi -->
                <div class="flex justify-between items-center mt-4">
                    <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded-md hover:bg-green-700 transition-colors duration-200">
                        <i class="fas fa-search mr-2"></i> Cari Data
                    </button>
                    
                    <a href="{{ route('admin_desa.permohonan.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded-md hover:bg-gray-600 transition-colors duration-200">
                        <i class="fas fa-redo mr-2"></i> Reset
                    </a>
                </div>
            </form>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Jumlah KK</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Jumlah Jiwa</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Prioritas</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Lampiran</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse ($permohonans as $permohonan)
                            <tr class="hover:bg-gray-50 transition-colors duration-150">
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                    {{ $permohonan->tanggal->format('d-m-Y') }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                    {{ $permohonan->jumlah_KK }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                    {{ $permohonan->jumlah_jiwa }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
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
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                    @if($permohonan->lampiran_pendukung)
                                        <a href="{{ asset('uploads/lampiran/' . $permohonan->lampiran_pendukung) }}" 
                                           target="_blank" 
                                           class="text-blue-600 hover:text-blue-900 text-sm">
                                            <i class="fas fa-file-download mr-1"></i> Lihat
                                        </a>
                                    @else
                                        <span class="text-gray-400">-</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                    <div class="flex space-x-2">
                                        <a href="{{ route('admin_desa.permohonan.show', $permohonan) }}" 
                                           class="text-indigo-600 hover:text-indigo-900 transition-colors duration-150">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="{{ route('admin_desa.permohonan.edit', $permohonan) }}" 
                                           class="text-yellow-600 hover:text-yellow-900 transition-colors duration-150">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <form action="{{ route('admin_desa.permohonan.destroy', $permohonan) }}" 
                                              method="POST" class="inline" 
                                              onsubmit="return confirm('Apakah Anda yakin ingin menghapus data ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" 
                                                    class="text-red-600 hover:text-red-900 transition-colors duration-150">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-4 text-center text-gray-500">
                                    <div class="py-8">
                                        <i class="fas fa-inbox text-4xl text-gray-300 mb-4"></i>
                                        <p class="text-gray-500">Belum ada data permohonan bantuan</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($permohonans->hasPages())
                <div class="mt-6">
                    {{ $permohonans->links() }}
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
