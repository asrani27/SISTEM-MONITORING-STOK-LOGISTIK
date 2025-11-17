@extends('layouts.app_admin_desa')

@section('title', 'Tambah Permohonan Bantuan')

@section('content')
<div class="p-6">
    <div class="bg-white rounded-lg shadow-md">
        <div class="px-6 py-4 border-b border-gray-200">
            <h3 class="text-lg font-semibold text-gray-900">Tambah Permohonan Bantuan</h3>
        </div>

        <div class="p-6">
            <form action="{{ route('admin_desa.permohonan.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="tanggal" class="block text-sm font-medium text-gray-700 mb-2">
                            Tanggal Permohonan <span class="text-red-500">*</span>
                        </label>
                        <input type="date" id="tanggal" name="tanggal"
                            value="{{ old('tanggal', now()->format('Y-m-d')) }}"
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
                        <input type="number" id="jumlah_KK" name="jumlah_KK" value="{{ old('jumlah_KK') }}" min="1"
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
                        <input type="number" id="jumlah_jiwa" name="jumlah_jiwa" value="{{ old('jumlah_jiwa') }}"
                            min="1"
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
                            <option value="Rendah" {{ old('prioritas_permohonan')=='Rendah' ? 'selected' : '' }}>Rendah
                            </option>
                            <option value="Sedang" {{ old('prioritas_permohonan')=='Sedang' ? 'selected' : '' }}>Sedang
                            </option>
                            <option value="Tinggi" {{ old('prioritas_permohonan')=='Tinggi' ? 'selected' : '' }}>Tinggi
                            </option>
                            <option value="Sangat Tinggi" {{ old('prioritas_permohonan')=='Sangat Tinggi' ? 'selected'
                                : '' }}>Sangat Tinggi</option>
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
                        <p class="mt-1 text-xs text-gray-500">
                            <i class="fas fa-info-circle mr-1"></i>
                            Upload file pendukung seperti surat keterangan, foto kondisi, dll.
                        </p>
                    </div>
                </div>

                <div class="flex justify-end space-x-3 mt-8">
                    <a href="{{ route('admin_desa.permohonan.index') }}"
                        class="px-6 py-2 border border-gray-300 rounded-md text-gray-700 hover:bg-gray-50 transition-colors duration-200">
                        Batal
                    </a>
                    <button type="submit"
                        class="px-6 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition-colors duration-200">
                        Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
@section('scripts')
<script>
    // Auto-convert input to uppercase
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