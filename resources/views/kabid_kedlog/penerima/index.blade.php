@extends('layouts.app_kabid_kedlog')

@section('title', 'Data Penerima Bantuan - Kabid Kedlog')

@section('content')
<!-- Page Title -->
<div class="mb-6 md:mb-8">
    <h2 class="text-2xl md:text-3xl font-bold text-gray-800">Data Penerima Bantuan</h2>
    <p class="text-gray-600 mt-2">Kelola data seluruh penerima bantuan dalam sistem</p>
</div>

<!-- Main Card -->
<div class="bg-white rounded-xl shadow-lg border border-gray-200 p-6">
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-6 space-y-4 md:space-y-0">
        <div>
            <h3 class="text-lg font-semibold text-gray-800">Daftar Penerima Bantuan</h3>
            <p class="text-sm text-gray-600">Semua data penerima yang terdaftar dalam sistem</p>
        </div>
        
        <!-- Search Form -->
        <form class="w-full md:w-auto" method="GET" action="{{ route('kabid_kedlog.penerima.index') }}">
            <div class="relative">
                <input type="text" 
                       name="search" 
                       value="{{ request('search') }}" 
                       placeholder="Cari berdasarkan nama, NIK, atau alamat..." 
                       class="w-full md:w-80 px-4 py-2 pl-10 pr-4 text-gray-700 bg-white border border-gray-300 rounded-lg focus:outline-none focus:border-orange-500 focus:ring-2 focus:ring-orange-200 transition-colors">
                <div class="absolute inset-y-0 left-0 flex items-center pl-3">
                    <i class="fas fa-search text-gray-400"></i>
                </div>
                @if(request('search'))
                    <a href="{{ route('kabid_kedlog.penerima.index') }}" 
                       class="absolute inset-y-0 right-0 flex items-center pr-3 text-gray-400 hover:text-gray-600">
                        <i class="fas fa-times"></i>
                    </a>
                @endif
            </div>
        </form>
    </div>

    <div class="space-y-6">
        @if(session('success'))
            <div class="bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-md mb-4 flex justify-between items-center">
                <div class="flex">
                    <i class="fas fa-check-circle mr-2 mt-0.5"></i>
                    {{ session('success') }}
                </div>
                <button onclick="this.parentElement.remove()" class="text-green-600 hover:text-green-800">
                    <i class="fas fa-times"></i>
                </button>
            </div>
        @endif

        <!-- Results Info -->
        @if(request('search'))
            <div class="bg-blue-50 border border-blue-200 text-blue-800 px-4 py-3 rounded-md">
                <div class="flex items-center">
                    <i class="fas fa-info-circle mr-2"></i>
                    <span>Menampilkan {{ $penerimaBantuans->count() }} hasil pencarian untuk "<strong>{{ request('search') }}</strong>"</span>
                </div>
            </div>
        @endif

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">No</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">No. KK</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">NIK</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Alamat</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Telepon</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse ($penerimaBantuans as $index => $penerima)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $penerimaBantuans->firstItem() + $index }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                            @if(request('search'))
                                {!! str_replace(request('search'), '<mark class="bg-yellow-200">' . request('search') . '</mark>', e($penerima->nama)) !!}
                            @else
                                {{ $penerima->nama }}
                            @endif
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $penerima->no_kk }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                            @if(request('search'))
                                {!! str_replace(request('search'), '<mark class="bg-yellow-200">' . request('search') . '</mark>', e($penerima->nik)) !!}
                            @else
                                {{ $penerima->nik }}
                            @endif
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-900 max-w-xs truncate">
                            @if(request('search'))
                                {!! str_replace(request('search'), '<mark class="bg-yellow-200">' . request('search') . '</mark>', e($penerima->alamat)) !!}
                            @else
                                {{ $penerima->alamat }}
                            @endif
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $penerima->telp ?? '-' }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                            <div class="flex space-x-2">
                                <a href="{{ route('kabid_kedlog.penerima.show', $penerima->id) }}" 
                                   class="text-blue-600 hover:text-blue-900 transition-colors duration-200" 
                                   title="Detail">
                                    <i class="fas fa-eye"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="px-6 py-4 text-center text-sm text-gray-500">
                            @if(request('search'))
                                Tidak ada data yang cocok dengan pencarian "<strong>{{ request('search') }}</strong>"
                            @else
                                Tidak ada data penerima bantuan
                            @endif
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($penerimaBantuans->hasPages())
        <div class="mt-6">
            {{ $penerimaBantuans->links() }}
        </div>
        @endif

        <!-- Summary Info -->
        <div class="mt-6 pt-4 border-t border-gray-200">
            <div class="flex flex-col sm:flex-row justify-between items-center text-sm text-gray-600">
                <div>
                    @if(!request('search'))
                        Total Data: {{ $penerimaBantuans->total() }} penerima bantuan
                    @endif
                </div>
                <div class="mt-2 sm:mt-0">
                    Menampilkan {{ $penerimaBantuans->firstItem() }} - {{ $penerimaBantuans->lastItem() }} 
                    @if(request('search'))
                        dari {{ $penerimaBantuans->count() }} hasil pencarian
                    @else
                        dari {{ $penerimaBantuans->total() }} data
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
