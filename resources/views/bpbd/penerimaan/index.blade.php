@extends('layouts.app')

@section('title', 'Penerimaan Barang - SISTEM MONITORING STOK LOGISTIK')

@section('content')
<!-- Page Title -->
<div class="mb-6 md:mb-8">
    <h2 class="text-2xl md:text-3xl font-bold text-gray-800">Penerimaan Barang</h2>
    <p class="text-gray-600 mt-2">Kelola penerimaan barang masuk</p>
</div>

<!-- Success/Error Messages -->
@if(session('success'))
<div class="bg-green-50 border border-green-200 rounded-xl p-4 mb-6">
    <div class="flex items-center">
        <i class="fas fa-check-circle text-green-600 mr-3"></i>
        <p class="text-green-800">{{ session('success') }}</p>
    </div>
</div>
@endif

@if(session('error'))
<div class="bg-red-50 border border-red-200 rounded-xl p-4 mb-6">
    <div class="flex items-center">
        <i class="fas fa-exclamation-circle text-red-600 mr-3"></i>
        <p class="text-red-800">{{ session('error') }}</p>
    </div>
</div>
@endif

<!-- Filters Card -->
<div class="bg-white rounded-xl shadow-lg border border-gray-200 p-6 mb-6">
    <div class="flex items-center justify-between mb-4">
        <h3 class="text-lg font-semibold text-gray-800 flex items-center">
            <i class="fas fa-filter text-purple-600 mr-2"></i>
            Filter Data
        </h3>
        <button type="button" id="toggleFilter" class="text-gray-500 hover:text-gray-700">
            <i class="fas fa-chevron-down"></i>
        </button>
    </div>

    <form id="filterForm" action="{{ route('bpbd.penerimaan-barang.index') }}" method="GET" class="space-y-4">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <!-- Filter by Status -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Status</label>
                <select name="status"
                    class="block w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500">
                    <option value="">Semua Status</option>
                    <option value="lengkap" {{ request('status')=='lengkap' ? 'selected' : '' }}>Lengkap</option>
                </select>
            </div>

            <!-- Filter by Tanggal Mulai -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Tanggal Mulai</label>
                <input type="date" name="start_date" value="{{ request('start_date') }}"
                    class="block w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500">
            </div>

            <!-- Filter by Tanggal Selesai -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Tanggal Selesai</label>
                <input type="date" name="end_date" value="{{ request('end_date') }}"
                    class="block w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500">
            </div>
        </div>

        <div class="flex justify-end space-x-3">
            <a href="{{ route('bpbd.penerimaan-barang.index') }}"
                class="px-4 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition-colors">
                <i class="fas fa-redo mr-2"></i>
                Reset
            </a>
            <button type="submit"
                class="px-4 py-2 bg-purple-600 text-white rounded-lg hover:bg-purple-700 transition-colors">
                <i class="fas fa-search mr-2"></i>
                Filter
            </button>
        </div>
    </form>
</div>

<!-- Data Table Card -->
<div class="bg-white rounded-xl shadow-lg border border-gray-200 overflow-hidden">
    <div class="bg-gradient-to-r from-purple-600 to-purple-700 px-6 py-4">
        <div class="flex items-center justify-between">
            <h3 class="text-lg font-semibold text-white flex items-center">
                <i class="fas fa-list mr-2"></i>
                Data Penerimaan Barang
            </h3>
            <div class="flex items-center space-x-4">
                <a href="{{ route('bpbd.penerimaan-barang.create') }}"
                    class="bg-white text-purple-600 px-4 py-2 rounded-lg hover:bg-purple-50 transition-colors flex items-center">
                    <i class="fas fa-plus mr-2"></i>
                    Tambah Penerimaan Barang
                </a>
                <div class="text-white text-sm">
                    Total: {{ $penerimaanBarangs->total() }} data
                </div>
            </div>
        </div>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-gray-50 border-b border-gray-200">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">
                        NO
                    </th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">
                        TANGGAL
                    </th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">
                        NOMOR DOKUMEN
                    </th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">
                        JENIS BARANG
                    </th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">
                        STATUS
                    </th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">
                        TOTAL
                    </th>
                    <th class="px-6 py-3 text-center text-xs font-semibold text-gray-700 uppercase tracking-wider">
                        AKSI
                    </th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse($penerimaanBarangs as $index => $penerimaan)
                <tr class="hover:bg-gray-50 transition-colors">
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                        {{ ($penerimaanBarangs->currentPage() - 1) * $penerimaanBarangs->perPage() + $index + 1 }}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                        {{ $penerimaan->tanggal_penerimaan_formatted }}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="flex items-center">
                            <div class="flex-shrink-0 h-8 w-8">
                                <div class="h-8 w-8 rounded-full bg-purple-100 flex items-center justify-center">
                                    <i class="fas fa-file-alt text-purple-600 text-xs"></i>
                                </div>
                            </div>
                            <div class="ml-3">
                                <div class="text-sm font-medium text-gray-900">
                                    {{ $penerimaan->nomor_dokumen }}
                                </div>
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-900">
                        <div class="space-y-1">
                            @foreach($penerimaan->detailPenerimaanBarangs->take(3) as $detail)
                            <div class="flex items-center">
                                <div class="w-2 h-2 bg-purple-400 rounded-full mr-2"></div>
                                <span>{{ $detail->barangBantuan->nama_barang }} ({{ $detail->jumlah_diterima }} {{
                                    $detail->barangBantuan->satuan }})</span>
                            </div>
                            @endforeach
                            @if($penerimaan->detailPenerimaanBarangs->count() > 3)
                            <div class="text-xs text-gray-500 italic">
                                +{{ $penerimaan->detailPenerimaanBarangs->count() - 3 }} jenis barang lainnya
                            </div>
                            @endif
                        </div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        {!! $penerimaan->status_badge !!}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold text-gray-900">
                        {{ $penerimaan->formatted_total_diterima }}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-center text-sm font-medium">
                        <div class="flex items-center justify-center space-x-2">
                            <a href="{{ route('bpbd.penerimaan-barang.show', $penerimaan->id) }}"
                                class="text-blue-600 hover:text-blue-800" title="Detail">
                                <i class="fas fa-eye"></i>
                            </a>
                            <a href="{{ route('bpbd.penerimaan-barang.edit', $penerimaan->id) }}"
                                class="text-yellow-600 hover:text-yellow-800" title="Edit">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="{{ route('bpbd.penerimaan-barang.destroy', $penerimaan->id) }}" method="POST"
                                class="inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:text-red-800" title="Hapus">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="px-6 py-12 text-center">
                        <div class="flex flex-col items-center">
                            <i class="fas fa-inbox text-gray-300 text-5xl mb-4"></i>
                            <p class="text-gray-500 text-lg">Belum ada data penerimaan barang</p>
                            <p class="text-gray-400 text-sm mt-2">Tambah penerimaan barang baru untuk memulai</p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    @if($penerimaanBarangs->hasPages())
    <div class="bg-gray-50 px-6 py-3 border-t border-gray-200">
        <div class="flex items-center justify-between">
            <div class="text-sm text-gray-700">
                Menampilkan {{ $penerimaanBarangs->firstItem() }} sampai {{ $penerimaanBarangs->lastItem() }}
                dari {{ $penerimaanBarangs->total() }} data
            </div>
            {{ $penerimaanBarangs->links() }}
        </div>
    </div>
    @endif
</div>
@endsection

@push('scripts')
<script>
    $(document).ready(function() {
    // Toggle filter form
    $('#toggleFilter').click(function() {
        $('#filterForm').slideToggle();
        $(this).find('i').toggleClass('fa-chevron-down fa-chevron-up');
    });

    // Auto-submit filter on change
    $('select[name="status"]').change(function() {
        $('#filterForm').submit();
    });
});
</script>
@endpush