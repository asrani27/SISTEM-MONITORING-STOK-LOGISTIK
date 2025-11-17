@extends('layouts.app')

@section('title', 'Data Penyaluran')

@section('content')
<!-- Page Title -->
<div class="mb-6 md:mb-8">
    <h2 class="text-2xl md:text-3xl font-bold text-gray-800">Data Penyaluran</h2>
    <p class="text-gray-600 mt-2">Daftar penyaluran barang bantuan</p>
</div>

<!-- Main Card -->
<div class="bg-white rounded-xl shadow-lg border border-gray-200 overflow-hidden">
    <div class="bg-gradient-to-r from-indigo-600 to-blue-600 px-6 py-4">
        <div class="flex items-center justify-between">
            <div>
                <h3 class="text-lg font-semibold text-white">Daftar Penyaluran Barang Bantuan</h3>
                <p class="text-indigo-100 text-sm mt-1">Kelola data penyaluran barang bantuan ke masyarakat</p>
            </div>
            <a href="{{ route('penyaluran.create') }}"
                class="bg-white text-indigo-600 px-4 py-2 rounded-lg hover:bg-indigo-50 transition-colors flex items-center">
                <i class="fas fa-plus mr-2"></i>
                Tambah Penyaluran
            </a>
        </div>
    </div>

            <div class="px-4 py-5 sm:p-6">
                <!-- Search Form - Redesigned -->
                <div class="bg-gradient-to-r from-blue-50 to-indigo-50 p-6 rounded-xl mb-6 border border-blue-200">
                    <form method="GET" action="{{ route('penyaluran.index') }}">
                        <div class="flex flex-wrap gap-4 items-end">
                            <!-- Search Input -->
                            <div class="flex-1 min-w-[250px]">
                                <label for="search" class="block text-sm font-medium text-gray-700 mb-2">
                                    <i class="fas fa-search mr-1 text-blue-600"></i>
                                    Cari Nomor Penyaluran
                                </label>
                                <input type="text" id="search" name="search" value="{{ request('search') }}"
                                    placeholder="Masukkan nomor penyaluran..."
                                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all duration-200 hover:border-gray-400 shadow-sm">
                            </div>

                            <!-- Date Range -->
                            <div class="min-w-[160px]">
                                <label for="tanggal_awal" class="block text-sm font-medium text-gray-700 mb-2">
                                    <i class="fas fa-calendar-alt mr-1 text-blue-600"></i>
                                    Tanggal Awal
                                </label>
                                <input type="date" id="tanggal_awal" name="tanggal_awal"
                                    value="{{ request('tanggal_awal') }}"
                                    class="w-full px-3 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all duration-200 hover:border-gray-400 shadow-sm">
                            </div>

                            <div class="min-w-[160px]">
                                <label for="tanggal_akhir" class="block text-sm font-medium text-gray-700 mb-2">
                                    <i class="fas fa-calendar-alt mr-1 text-blue-600"></i>
                                    Tanggal Akhir
                                </label>
                                <input type="date" id="tanggal_akhir" name="tanggal_akhir"
                                    value="{{ request('tanggal_akhir') }}"
                                    class="w-full px-3 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all duration-200 hover:border-gray-400 shadow-sm">
                            </div>

                            <!-- Desa Filter -->
                            <div class="min-w-[200px]">
                                <label for="desa" class="block text-sm font-medium text-gray-700 mb-2">
                                    <i class="fas fa-map-marker-alt mr-1 text-blue-600"></i>
                                    Desa
                                </label>
                                <select id="desa" name="desa"
                                    class="w-full px-3 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all duration-200 hover:border-gray-400 shadow-sm">
                                    <option value="">Semua Desa</option>
                                    @if(isset($adminDesas))
                                    @foreach($adminDesas as $key => $desa)
                                    <option value="{{ $key }}" {{ request('desa')==$key ? 'selected' : '' }}>
                                        {{ $desa }}
                                    </option>
                                    @endforeach
                                    @endif
                                </select>
                            </div>

                            <!-- Buttons -->
                            <div class="flex gap-3">
                                <button type="submit"
                                    class="px-6 py-3 bg-gradient-to-r from-indigo-600 to-blue-600 text-white rounded-lg hover:from-indigo-700 hover:to-blue-700 focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition-all duration-200 transform hover:scale-105 shadow-lg font-medium">
                                    <i class="fas fa-search mr-2"></i>
                                    Cari
                                </button>
                                <a href="{{ route('penyaluran.index') }}"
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
                                    Tanggal
                                </th>
                                <th scope="col"
                                    class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Desa
                                </th>
                                <th scope="col"
                                    class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Total Barang
                                </th>
                                <th scope="col"
                                    class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Total Penerima
                                </th>
                                <th scope="col" class="relative px-6 py-3">
                                    <span class="sr-only">Aksi</span>
                                </th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse ($penyalurans as $index => $penyaluran)
                            <tr class="hover:bg-gray-50 transition-colors duration-150">
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                    {{ $penyalurans->firstItem() + $index }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                    {{ $penyaluran->nomor }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                    {{ \Carbon\Carbon::parse($penyaluran->tanggal)->format('d/m/Y') }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                    {{ $penyaluran->permohonan->adminDesa->desa ?? '-' }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span
                                        class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                        {{ $penyaluran->detailPenyalurans->count() }} Jenis
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span
                                        class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                        {{
                                        $penyaluran->detailPenyalurans->pluck('penerima_bantuan_id')->unique()->count()
                                        }} Orang
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                    <div class="flex justify-end space-x-2">
                                        <a href="{{ route('penyaluran.show', $penyaluran) }}"
                                            class="inline-flex items-center px-3 py-1 border border-transparent text-xs leading-4 font-medium rounded text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors duration-200"
                                            title="Detail">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="{{ route('penyaluran.edit', $penyaluran) }}"
                                            class="inline-flex items-center px-3 py-1 border border-transparent text-xs leading-4 font-medium rounded text-white bg-yellow-600 hover:bg-yellow-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-yellow-500 transition-colors duration-200"
                                            title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <form action="{{ route('penyaluran.destroy', $penyaluran) }}" method="POST"
                                            onsubmit="return confirm('Apakah Anda yakin ingin menghapus data ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                class="inline-flex items-center px-3 py-1 border border-transparent text-xs leading-4 font-medium rounded text-white bg-red-600 hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500 transition-colors duration-200"
                                                title="Hapus">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="7" class="px-6 py-4 whitespace-nowrap text-center text-sm text-gray-500">
                                    Tidak ada data penyaluran
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div class="mt-6 flex items-center justify-between">
                    <div class="text-sm text-gray-700">
                        Menampilkan <span class="font-medium">{{ $penyalurans->firstItem() }}</span>
                        hingga <span class="font-medium">{{ $penyalurans->lastItem() }}</span>
                        dari <span class="font-medium">{{ $penyalurans->total() }}</span> data
                    </div>
                    <div class="flex items-center space-x-2">
                        {{ $penyalurans->links() }}
                    </div>
                </div>
            </div>
        </div>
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
