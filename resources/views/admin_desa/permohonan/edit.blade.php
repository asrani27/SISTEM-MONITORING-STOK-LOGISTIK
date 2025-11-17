@extends('layouts.app_admin_desa')

@section('title', 'Edit Permohonan Bantuan')

@section('content')
<div class="p-6">
    <div class="bg-white rounded-lg shadow-md">
        <div class="px-6 py-4 border-b border-gray-200">
            <h3 class="text-lg font-semibold text-gray-900">Edit Permohonan Bantuan</h3>
        </div>

        <div class="p-6">
            <form action="{{ route('admin_desa.permohonan.update', $permohonan) }}" method="POST"
                enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="tanggal" class="block text-sm font-medium text-gray-700 mb-2">
                            Tanggal Permohonan <span class="text-red-500">*</span>
                        </label>
                        <input type="date" id="tanggal" name="tanggal"
                            value="{{ old('tanggal', $permohonan->tanggal->format('Y-m-d')) }}"
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('tanggal') border-red-500 @enderror"
                            required>
                        @error('tanggal')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="jumlah_KK" class="block text-sm font-medium text-gray-700 mb-2">
                            Jumlah KK <span class="text-red-500">*</span>
                        </label>
                        <input type="number" id="jumlah_KK" name="jumlah_KK"
                            value="{{ old('jumlah_KK', $permohonan->jumlah_KK) }}" min="1"
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('jumlah_KK') border-red-500 @enderror"
                            required>
                        @error('jumlah_KK')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="jumlah_jiwa" class="block text-sm font-medium text-gray-700 mb-2">
                            Jumlah Jiwa <span class="text-red-500">*</span>
                        </label>
                        <input type="number" id="jumlah_jiwa" name="jumlah_jiwa"
                            value="{{ old('jumlah_jiwa', $permohonan->jumlah_jiwa) }}" min="1"
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('jumlah_jiwa') border-red-500 @enderror"
                            required>
                        @error('jumlah_jiwa')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="prioritas_permohonan" class="block text-sm font-medium text-gray-700 mb-2">
                            Prioritas Permohonan <span class="text-red-500">*</span>
                        </label>
                        <select id="prioritas_permohonan" name="prioritas_permohonan"
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('prioritas_permohonan') border-red-500 @enderror"
                            required>
                            <option value="">Pilih Prioritas</option>
                            <option value="Rendah" {{ old('prioritas_permohonan', $permohonan->prioritas_permohonan) ==
                                'Rendah' ? 'selected' : '' }}>Rendah</option>
                            <option value="Sedang" {{ old('prioritas_permohonan', $permohonan->prioritas_permohonan) ==
                                'Sedang' ? 'selected' : '' }}>Sedang</option>
                            <option value="Tinggi" {{ old('prioritas_permohonan', $permohonan->prioritas_permohonan) ==
                                'Tinggi' ? 'selected' : '' }}>Tinggi</option>
                            <option value="Sangat Tinggi" {{ old('prioritas_permohonan', $permohonan->
                                prioritas_permohonan) == 'Sangat Tinggi' ? 'selected' : '' }}>Sangat Tinggi</option>
                        </select>
                        @error('prioritas_permohonan')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="md:col-span-2">
                        <label for="lampiran_pendukung" class="block text-sm font-medium text-gray-700 mb-2">
                            Lampiran Pendukung
                            <span class="text-gray-400 text-xs">(PDF, DOC, DOCX, JPG, JPEG, PNG - Max 2MB)</span>
                        </label>
                        <input type="file" id="lampiran_pendukung" name="lampiran_pendukung"
                            accept=".pdf,.doc,.docx,.jpg,.jpeg,.png"
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('lampiran_pendukung') border-red-500 @enderror">
                        @error('lampiran_pendukung')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror

                        @if($permohonan->lampiran_pendukung)
                        <div class="mt-2 flex items-center justify-between p-3 bg-gray-50 rounded-md">
                            <div class="flex items-center">
                                <i class="fas fa-file text-gray-400 mr-2"></i>
                                <span class="text-sm text-gray-700">{{ $permohonan->lampiran_pendukung }}</span>
                                <a href="{{ asset('uploads/lampiran/' . $permohonan->lampiran_pendukung) }}"
                                    target="_blank" class="ml-3 text-blue-600 hover:text-blue-800 text-sm">
                                    <i class="fas fa-external-link-alt mr-1"></i> Lihat
                                </a>
                            </div>
                            <span class="text-xs text-gray-500">File saat ini</span>
                        </div>
                        @endif

                        <p class="mt-1 text-xs text-gray-500">
                            <i class="fas fa-info-circle mr-1"></i>
                            Upload file baru untuk mengganti lampiran yang ada. Biarkan kosong jika tidak ingin
                            mengubah.
                        </p>
                    </div>
                </div>

                <div class="flex justify-end space-x-3 mt-8">
                    <a href="{{ route('admin_desa.permohonan.index') }}"
                        class="px-6 py-2 border border-gray-300 rounded-md text-gray-700 hover:bg-gray-50 transition-colors duration-200">
                        Batal
                    </a>
                    <a href="{{ route('admin_desa.permohonan.show', $permohonan) }}"
                        class="px-6 py-2 border border-gray-300 rounded-md text-gray-700 hover:bg-gray-50 transition-colors duration-200">
                        Lihat Detail
                    </a>
                    <button type="submit"
                        class="px-6 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition-colors duration-200">
                        Update
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
    // Format number inputs to prevent negative values
    const numberInputs = ['jumlah_KK', 'jumlah_jiwa'];
    numberInputs.forEach(function(id) {
        const element = document.getElementById(id);
        if (element) {
            element.addEventListener('input', function() {
                if (this.value < 1) {
                    this.value = 1;
                }
            });
        }
    });

    // File size validation
    const fileInput = document.getElementById('lampiran_pendukung');
    if (fileInput) {
        fileInput.addEventListener('change', function() {
            const maxSize = 2 * 1024 * 1024; // 2MB in bytes
            const file = this.files[0];
            
            if (file && file.size > maxSize) {
                alert('File terlalu besar. Maksimal ukuran file adalah 2MB.');
                this.value = '';
            }
        });
    }
});
</script>
@endsection