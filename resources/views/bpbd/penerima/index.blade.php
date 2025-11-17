@extends('layouts.app')

@section('title', 'Data Penerima Bantuan')

@section('content')
<!-- Page Title -->
<div class="mb-6 md:mb-8">
    <h2 class="text-2xl md:text-3xl font-bold text-gray-800">Data Penerima Bantuan</h2>
    <p class="text-gray-600 mt-2">Daftar penerima yang telah mendapatkan bantuan</p>
</div>

<!-- Main Card -->
<div class="bg-white rounded-xl shadow-lg border border-gray-200 p-6">
    <div class="mb-6">
        <h3 class="text-lg font-semibold text-gray-800">Daftar Penerima Bantuan</h3>
        <p class="text-sm text-gray-600">Data penerima yang telah menerima penyaluran barang bantuan</p>
    </div>

    <div class="space-y-6">
  
                <!-- Search Form -->
                <div class="bg-gradient-to-r from-green-50 to-blue-50 p-6 rounded-xl mb-6 border border-green-200">
                    <form method="GET" action="{{ route('bpbd.penerima.index') }}">
                        <div class="flex flex-wrap gap-4 items-end">
                            <!-- Search Input -->
                            <div class="flex-1 min-w-[250px]">
                                <label for="search" class="block text-sm font-medium text-gray-700 mb-2">
                                    <i class="fas fa-search mr-1 text-green-600"></i>
                                    Cari Nama atau NIK
                                </label>
                                <input type="text" 
                                       id="search" 
                                       name="search" 
                                       value="{{ request('search') }}" 
                                       placeholder="Masukkan nama atau NIK..."
                                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 transition-all duration-200 hover:border-gray-400 shadow-sm">
                            </div>
                            
                            <!-- Nomor Penyaluran -->
                            <div class="min-w-[200px]">
                                <label for="nomor_penyaluran" class="block text-sm font-medium text-gray-700 mb-2">
                                    <i class="fas fa-file-alt mr-1 text-green-600"></i>
                                    Nomor Penyaluran
                                </label>
                                <input type="text" 
                                       id="nomor_penyaluran" 
                                       name="nomor_penyaluran" 
                                       value="{{ request('nomor_penyaluran') }}"
                                       placeholder="Nomor penyaluran..."
                                       class="w-full px-3 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 transition-all duration-200 hover:border-gray-400 shadow-sm">
                            </div>
                            
                            <!-- Date Range -->
                            <div class="min-w-[160px]">
                                <label for="tanggal_awal" class="block text-sm font-medium text-gray-700 mb-2">
                                    <i class="fas fa-calendar-alt mr-1 text-green-600"></i>
                                    Tanggal Awal
                                </label>
                                <input type="date" 
                                       id="tanggal_awal" 
                                       name="tanggal_awal" 
                                       value="{{ request('tanggal_awal') }}"
                                       class="w-full px-3 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 transition-all duration-200 hover:border-gray-400 shadow-sm">
                            </div>
                            
                            <div class="min-w-[160px]">
                                <label for="tanggal_akhir" class="block text-sm font-medium text-gray-700 mb-2">
                                    <i class="fas fa-calendar-alt mr-1 text-green-600"></i>
                                    Tanggal Akhir
                                </label>
                                <input type="date" 
                                       id="tanggal_akhir" 
                                       name="tanggal_akhir" 
                                       value="{{ request('tanggal_akhir') }}"
                                       class="w-full px-3 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 transition-all duration-200 hover:border-gray-400 shadow-sm">
                            </div>
                            
                            <!-- Buttons -->
                            <div class="flex gap-3">
                                <button type="submit" 
                                        class="px-6 py-3 bg-gradient-to-r from-green-600 to-blue-600 text-white rounded-lg hover:from-green-700 hover:to-blue-700 focus:ring-2 focus:ring-green-500 focus:ring-offset-2 transition-all duration-200 transform hover:scale-105 shadow-lg font-medium">
                                    <i class="fas fa-search mr-2"></i>
                                    Cari
                                </button>
                                <a href="{{ route('bpbd.penerima.index') }}" 
                                   class="px-4 py-3 bg-gradient-to-r from-gray-500 to-gray-600 text-white rounded-lg hover:from-gray-600 hover:to-gray-700 focus:ring-2 focus:ring-gray-500 focus:ring-offset-2 transition-all duration-200 transform hover:scale-105 shadow-lg font-medium">
                                    <i class="fas fa-redo mr-2"></i>
                                    Reset
                                </a>
                            </div>
                        </div>
                    </form>
                </div>

                <!-- Table -->
                <div class="overflow-hidden shadow ring-1 ring-black ring-opacity-5 md:rounded-lg">
                    <table class="min-w-full divide-y divide-gray-300">
                        <thead class="bg-gray-50">
                            <tr>
                                <th scope="col"
                                    class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    No
                                </th>
                                <th scope="col"
                                    class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Nomor Penyaluran
                                </th>
                                <th scope="col"
                                    class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Nama Penerima
                                </th>
                                <th scope="col"
                                    class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    No. KK
                                </th>
                                <th scope="col"
                                    class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    NIK
                                </th>
                                <th scope="col"
                                    class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Alamat
                                </th>
                                <th scope="col"
                                    class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Tanggal
                                </th>
                                <th scope="col" class="relative px-6 py-3">
                                    <span class="sr-only">Aksi</span>
                                </th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse ($penerimas as $index => $penerima)
                            <tr class="hover:bg-gray-50 transition-colors duration-150">
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                    {{ $penerimas->firstItem() + $index }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                        {{ $penerima->penyaluran->nomor ?? '-' }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center">
                                        <div class="flex-shrink-0 h-8 w-8">
                                            <div class="h-8 w-8 rounded-full bg-green-100 flex items-center justify-center">
                                                <i class="fas fa-user text-green-600 text-xs"></i>
                                            </div>
                                        </div>
                                        <div class="ml-3">
                                            <div class="text-sm font-medium text-gray-900">
                                                {{ $penerima->penerimaBantuan->nama ?? '-' }}
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                    <div class="flex items-center">
                                        <i class="fas fa-id-card text-gray-400 mr-2"></i>
                                        {{ $penerima->penerimaBantuan->no_kk ?? '-' }}
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                    <div class="flex items-center">
                                        <i class="fas fa-fingerprint text-gray-400 mr-2"></i>
                                        {{ $penerima->penerimaBantuan->nik ?? '-' }}
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-900">
                                    <div class="max-w-xs truncate" title="{{ $penerima->penerimaBantuan->alamat ?? '-' }}">
                                        <i class="fas fa-map-marker-alt text-gray-400 mr-2"></i>
                                        {{ $penerima->penerimaBantuan->alamat ?? '-' }}
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                    {{ \Carbon\Carbon::parse($penerima->penyaluran->tanggal)->format('d/m/Y') }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                    <div class="flex justify-end space-x-2">
                                        <a href="{{ route('penyaluran.show', $penerima->penyaluran) }}"
                                           class="inline-flex items-center px-3 py-1 border border-transparent text-xs leading-4 font-medium rounded text-white bg-green-600 hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500 transition-colors duration-200"
                                           title="Lihat Detail Penyaluran">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="8" class="px-6 py-4 text-center text-gray-500">
                                    <div class="flex flex-col items-center">
                                        <i class="fas fa-users text-4xl text-gray-300 mb-3"></i>
                                        <p>Belum ada data penerima bantuan</p>
                                    </div>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                @if($penerimas->hasPages())
                <div class="mt-6 flex items-center justify-between">
                    <div class="text-sm text-gray-700">
                        Menampilkan <span class="font-medium">{{ $penerimas->firstItem() }}</span>
                        hingga <span class="font-medium">{{ $penerimas->lastItem() }}</span>
                        dari <span class="font-medium">{{ $penerimas->total() }}</span> data
                    </div>
                    <div class="flex items-center space-x-2">
                        {{ $penerimas->links() }}
                    </div>
                </div>
                @endif
    </div>
</div>
  
@endsection

@push('scripts')
<script>
    // Initialize DataTable jika diperlukan
    $(document).ready(function() {
        // Tambahkan interaktivitas jika diperlukan
    });
</script>
@endpush
