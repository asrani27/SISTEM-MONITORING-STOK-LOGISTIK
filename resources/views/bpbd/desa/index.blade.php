@extends('layouts.app')

@section('title', 'Admin Desa - SISTEM MONITORING STOK LOGISTIK')

@section('content')
    <!-- Page Title -->
    <div class="mb-6 md:mb-8">
        <h2 class="text-2xl md:text-3xl font-bold text-gray-800">Admin Desa</h2>
        <p class="text-gray-600 mt-2">Kelola data Admin Desa</p>
    </div>

    <!-- Success Message -->
    @if(session('success'))
        <div class="bg-green-50 border border-green-200 rounded-xl p-4 mb-6">
            <div class="flex items-center">
                <i class="fas fa-check-circle text-green-600 mr-3"></i>
                <p class="text-green-800">{{ session('success') }}</p>
            </div>
        </div>
    @endif

    <!-- Add Admin Desa Button -->
    <div class="mb-6">
        <a href="{{ route('bpbd.desa.create') }}" class="inline-flex items-center px-4 py-2 bg-purple-600 text-white rounded-lg hover:bg-purple-700 transition">
            <i class="fas fa-plus mr-2"></i>
            Tambah Admin Desa
        </a>
    </div>

    <!-- Admin Desas Table -->
    <div class="bg-white rounded-xl shadow-lg border border-gray-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-purple-50 border-b-2 border-purple-200">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-purple-700 uppercase tracking-wider">
                            NO
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-purple-700 uppercase tracking-wider">
                            NAMA LENGKAP
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-purple-700 uppercase tracking-wider">
                            JABATAN
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-purple-700 uppercase tracking-wider">
                            DESA
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-purple-700 uppercase tracking-wider">
                            EMAIL
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-purple-700 uppercase tracking-wider">
                            USERNAME
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-purple-700 uppercase tracking-wider">
                            ACTION
                        </th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($adminDesas as $index => $adminDesa)
                        <tr class="hover:bg-gray-50 transition">
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                {{ ($adminDesas->currentPage() - 1) * $adminDesas->perPage() + $index + 1 }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center">
                                    <div class="flex-shrink-0 h-10 w-10">
                                        <div class="h-10 w-10 rounded-full bg-purple-100 flex items-center justify-center">
                                            <i class="fas fa-user-tie text-purple-600"></i>
                                        </div>
                                    </div>
                                    <div class="ml-4">
                                        <div class="text-sm font-medium text-gray-900">
                                            {{ $adminDesa->nama }}
                                        </div>
                                        <div class="text-sm text-gray-500">
                                            {{ $adminDesa->user->name }}
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                <div class="flex items-center">
                                    <i class="fas fa-briefcase text-gray-400 mr-2"></i>
                                    {{ $adminDesa->jabatan }}
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                <div class="flex items-center">
                                    <i class="fas fa-map-marker-alt text-gray-400 mr-2"></i>
                                    {{ $adminDesa->desa }}
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                <div class="flex items-center">
                                    <i class="fas fa-envelope text-gray-400 mr-2"></i>
                                    {{ $adminDesa->user->email }}
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                <div class="flex items-center">
                                    <i class="fas fa-at text-gray-400 mr-2"></i>
                                    {{ $adminDesa->user->username }}
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                <div class="flex space-x-2">
                                    <a href="{{ route('bpbd.desa.edit', $adminDesa->id) }}" class="text-blue-600 hover:text-blue-900 transition">
                                        <i class="fas fa-edit"></i>
                                        Edit
                                    </a>
                                    <form action="{{ route('bpbd.desa.destroy', $adminDesa->id) }}" method="POST" class="inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus admin desa ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:text-red-900 transition">
                                            <i class="fas fa-trash"></i>
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-4 text-center text-gray-500">
                                <div class="flex flex-col items-center">
                                    <i class="fas fa-user-tie text-4xl text-gray-300 mb-3"></i>
                                    <p>Belum ada data Admin Desa</p>
                                    <a href="{{ route('bpbd.desa.create') }}" class="mt-3 text-purple-600 hover:text-purple-700 transition">
                                        Tambah admin desa pertama
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Pagination -->
    @if($adminDesas->hasPages())
        <div class="mt-6">
                            {{ $adminDesas->links() }}
                        </div>
                    @endif

    <!-- Empty State (when no admin desas) -->
    @if($adminDesas->isEmpty())
        <div class="bg-white rounded-xl shadow-md p-12 text-center">
            <i class="fas fa-user-tie text-6xl text-gray-300 mb-4"></i>
            <h3 class="text-lg font-medium text-gray-900 mb-2">Belum ada Admin Desa</h3>
            <p class="text-gray-500 mb-6">Mulai dengan menambahkan Admin Desa pertama</p>
            <a href="{{ route('bpbd.desa.create') }}" class="inline-flex items-center px-4 py-2 bg-purple-600 text-white rounded-lg hover:bg-purple-700 transition">
                <i class="fas fa-plus mr-2"></i>
                Tambah Admin Desa
            </a>
        </div>
    @endif
@endsection
