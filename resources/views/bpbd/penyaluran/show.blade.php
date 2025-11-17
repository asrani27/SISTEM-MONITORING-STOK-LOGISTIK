@extends('layouts.app')

@section('title', 'Detail Penyaluran - SISTEM MONITORING STOK LOGISTIK')

@section('content')
<!-- Page Title -->
<div class="mb-6 md:mb-8">
    <h2 class="text-2xl md:text-3xl font-bold text-gray-800">Detail Penyaluran</h2>
    <p class="text-gray-600 mt-2">Informasi lengkap penyaluran barang bantuan</p>
</div>

<!-- Breadcrumb -->
<div class="flex items-center justify-between mb-6">
    <div class="flex items-center space-x-2 text-sm text-gray-600">
        <a href="{{ route('penyaluran.index') }}" class="hover:text-purple-600 transition-colors">
            <i class="fas fa-arrow-left mr-1"></i>
            Kembali ke Daftar Penyaluran
        </a>
    </div>
    <div class="flex space-x-3">
        <a href="{{ route('penyaluran.edit', $penyaluran->id) }}"
            class="inline-flex items-center px-4 py-2 bg-yellow-600 text-white rounded-lg hover:bg-yellow-700 transition-colors">
            <i class="fas fa-edit mr-2"></i>
            Edit
        </a>
    </div>
</div>


<!-- Main Information Card -->
<div class="bg-white rounded-xl shadow-lg border border-gray-200 p-6 mb-6">
    <div class="mb-4">
        <h3 class="text-lg font-semibold text-gray-800">Informasi Penyaluran.</h3>
        <p class="text-sm text-gray-600">Data utama penyaluran barang bantuan</p>
    </div>

    <div class="grid grid-cols-1 gap-y-6 gap-x-4 sm:grid-cols-2">
        <div>
            <h4 class="text-sm font-medium text-gray-500">Nomor Penyaluran</h4>
            <p class="mt-1 text-lg text-gray-900">{{ $penyaluran->nomor }}</p>
        </div>
        <div>
            <h4 class="text-sm font-medium text-gray-500">Tanggal</h4>
            <p class="mt-1 text-lg text-gray-900">{{ \Carbon\Carbon::parse($penyaluran->tanggal)->format('d/m/Y') }}</p>
        </div>
        <div>
            <h4 class="text-sm font-medium text-gray-500">Desa</h4>
            <p class="mt-1 text-lg text-gray-900">{{ $penyaluran->permohonan->adminDesa->nama_desa ?? '-' }}</p>
        </div>
        <div>
            <h4 class="text-sm font-medium text-gray-500">Permohonan</h4>
            <p class="mt-1 text-lg text-gray-900">{{ $penyaluran->permohonan->nomor ?? 'No. ' .
                $penyaluran->permohonan->id }}</p>
        </div>
    </div>
</div>


<!-- Detail Barang Card -->
<div class="bg-white rounded-xl shadow-lg border border-gray-200 p-6 mb-6">
    <div class="mb-4">
        <h3 class="text-lg font-semibold text-gray-800">Detail Barang yang Disalurkan</h3>
        <p class="text-sm text-gray-600">Daftar barang bantuan yang telah disalurkan</p>
    </div>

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
                        Barang Bantuan
                    </th>
                    <th scope="col"
                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                        Jumlah
                    </th>
                    <th scope="col"
                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                        Satuan
                    </th>
                    <th scope="col"
                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                        Penerima
                    </th>
                    <th scope="col"
                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                        No. KK
                    </th>
                    <th scope="col"
                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                        Alamat
                    </th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @foreach($penyaluran->detailPenyalurans as $index => $detail)
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                        {{ $index + 1 }}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                        {{ $detail->barangBantuan->nama_barang ?? '-' }}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                        {{ $detail->jumlah }}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                        {{ $detail->barangBantuan->satuan ?? '-' }}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                        {{ $detail->penerimaBantuan->nama ?? '-' }}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                        {{ $detail->penerimaBantuan->no_kk ?? '-' }}
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-900">
                        {{ $detail->penerimaBantuan->alamat ?? '-' }}
                    </td>
                </tr>
                @endforeach
            </tbody>
            <tfoot class="bg-gray-50">
                <tr>
                    <td colspan="2" class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                        Total
                    </td>
                    <td colspan="5" class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                        {{ $penyaluran->detailPenyalurans->count() }} Jenis Barang
                    </td>
                </tr>
            </tfoot>
        </table>
    </div>
</div>

<!-- Ringkasan Penerima Card -->
<div class="bg-white rounded-xl shadow-lg border border-gray-200 p-6 mb-6">
    <div class="mb-4">
        <h3 class="text-lg font-semibold text-gray-800">Ringkasan Penerima</h3>
        <p class="text-sm text-gray-600">Informasi lengkap penerima bantuan</p>
    </div>

    <div class="mb-6">
        <div class="overflow-hidden shadow ring-1 ring-black ring-opacity-5 md:rounded-lg">
            +++++++ REPLACE
            <table class="min-w-full divide-y divide-gray-300">
                <thead class="bg-gray-50">
                    <tr>
                        <th scope="col"
                            class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            No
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
                            Alamat
                        </th>
                        <th scope="col"
                            class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Barang yang Diterima
                        </th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @php
                    $penerimaGrouped = $penyaluran->detailPenyalurans->groupBy('penerima_bantuan_id');
                    @endphp
                    @foreach($penerimaGrouped as $penerimaId => $details)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                            {{ $loop->index + 1 }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                            {{ $details->first()->penerimaBantuan->nama ?? '-' }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                            {{ $details->first()->penerimaBantuan->no_kk ?? '-' }}
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-900">
                            {{ $details->first()->penerimaBantuan->alamat ?? '-' }}
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex flex-wrap gap-1">
                                @foreach($details as $detail)
                                <span
                                    class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-indigo-100 text-indigo-800">
                                    {{ $detail->barangBantuan->nama_barang ?? '-' }} ({{ $detail->jumlah }})
                                </span>
                                @endforeach
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- Summary Cards -->
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
        <div class="bg-blue-50 overflow-hidden rounded-lg">
            <div class="p-4">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <i class="fas fa-users text-blue-400 text-2xl"></i>
                    </div>
                    <div class="ml-4">
                        <h4 class="text-lg font-medium text-blue-900">Total Penerima</h4>
                        <p class="text-2xl font-bold text-blue-600">{{ $penerimaGrouped->count() }} Orang</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="bg-green-50 overflow-hidden rounded-lg">
            <div class="p-4">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <i class="fas fa-box text-green-400 text-2xl"></i>
                    </div>
                    <div class="ml-4">
                        <h4 class="text-lg font-medium text-green-900">Total Jenis Barang</h4>
                        <p class="text-2xl font-bold text-green-600">{{ $penyaluran->detailPenyalurans->count() }} Jenis
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <div class="bg-yellow-50 overflow-hidden rounded-lg">
            <div class="p-4">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <i class="fas fa-cubes text-yellow-400 text-2xl"></i>
                    </div>
                    <div class="ml-4">
                        <h4 class="text-lg font-medium text-yellow-900">Total Unit Barang</h4>
                        <p class="text-2xl font-bold text-yellow-600">{{ $penyaluran->detailPenyalurans->sum('jumlah')
                            }} Unit</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Action Card -->
<div class="bg-white rounded-xl shadow-lg border border-gray-200 p-6">
    <div class="flex justify-center space-x-4">
        <a href="{{ route('penyaluran.edit', $penyaluran->id) }}"
            class="inline-flex items-center px-6 py-3 bg-yellow-600 text-white rounded-lg hover:bg-yellow-700 transition-colors">
            <i class="fas fa-edit mr-2"></i>
            Edit Penyaluran
        </a>

        <form action="{{ route('penyaluran.destroy', $penyaluran->id) }}" method="POST" class="inline">
            @csrf
            @method('DELETE')
            <button type="submit"
                class="inline-flex items-center px-6 py-3 bg-red-600 text-white rounded-lg hover:bg-red-700 transition-colors"
                onclick="return confirm('Apakah Anda yakin ingin menghapus data penyaluran ini? Stok barang akan dikembalikan.')">
                <i class="fas fa-trash mr-2"></i>
                Hapus Penyaluran
            </button>
        </form>

        <a href="{{ route('penyaluran.index') }}"
            class="inline-flex items-center px-6 py-3 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition-colors">
            <i class="fas fa-arrow-left mr-2"></i>
            Kembali ke Daftar
        </a>
    </div>
</div>

@endsection

@push('scripts')
<script>
    // Tambahkan interaktivitas jika diperlukan
    $(document).ready(function() {
        // Print functionality
        $('#printBtn').on('click', function() {
            window.print();
        });
    });
</script>
@endpush