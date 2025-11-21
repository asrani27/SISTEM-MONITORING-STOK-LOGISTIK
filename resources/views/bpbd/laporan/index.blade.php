@extends('layouts.app')

@section('title', 'Laporan - SISTEM MONITORING STOK LOGISTIK')

@section('content')
<!-- Page Title -->
<div class="mb-6 md:mb-8">
    <h2 class="text-2xl md:text-3xl font-bold text-gray-800">Laporan</h2>
    <p class="text-gray-600 mt-2">Cetak laporan sistem monitoring stok logistik</p>
</div>

<!-- Main Card -->
<div class="bg-white rounded-xl shadow-lg border border-gray-200 p-6">
    <div class="mb-6">
        <h3 class="text-lg font-semibold text-gray-800">Form Cetak Laporan</h3>
        <p class="text-sm text-gray-600">Pilih periode dan jenis laporan yang ingin dicetak</p>
    </div>

    <div class="space-y-6">
  
                <form action="{{ route('bpbd.laporan.cetak') }}" method="GET" target="_blank">
                    @csrf
                    
                    <!-- Bulan dan Tahun Row -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8" id="periodeFields">
                        <!-- Pilih Bulan -->
                        <div>
                            <label for="bulan" class="block text-sm font-medium text-gray-700 mb-2">
                                <i class="fas fa-calendar-alt mr-2 text-purple-600"></i>
                                Pilih Bulan <span id="bulanRequired" class="text-red-500">*</span>
                            </label>
                            <select id="bulan" name="bulan" required
                                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500 transition-all duration-200 hover:border-gray-400 shadow-sm">
                                <option value="">-- Pilih Bulan --</option>
                                <option value="01" {{ request('bulan') == '01' ? 'selected' : '' }}>Januari</option>
                                <option value="02" {{ request('bulan') == '02' ? 'selected' : '' }}>Februari</option>
                                <option value="03" {{ request('bulan') == '03' ? 'selected' : '' }}>Maret</option>
                                <option value="04" {{ request('bulan') == '04' ? 'selected' : '' }}>April</option>
                                <option value="05" {{ request('bulan') == '05' ? 'selected' : '' }}>Mei</option>
                                <option value="06" {{ request('bulan') == '06' ? 'selected' : '' }}>Juni</option>
                                <option value="07" {{ request('bulan') == '07' ? 'selected' : '' }}>Juli</option>
                                <option value="08" {{ request('bulan') == '08' ? 'selected' : '' }}>Agustus</option>
                                <option value="09" {{ request('bulan') == '09' ? 'selected' : '' }}>September</option>
                                <option value="10" {{ request('bulan') == '10' ? 'selected' : '' }}>Oktober</option>
                                <option value="11" {{ request('bulan') == '11' ? 'selected' : '' }}>November</option>
                                <option value="12" {{ request('bulan') == '12' ? 'selected' : '' }}>Desember</option>
                            </select>
                        </div>

                        <!-- Pilih Tahun -->
                        <div>
                            <label for="tahun" class="block text-sm font-medium text-gray-700 mb-2">
                                <i class="fas fa-calendar mr-2 text-purple-600"></i>
                                Pilih Tahun <span id="tahunRequired" class="text-red-500">*</span>
                            </label>
                            <select id="tahun" name="tahun" required
                                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500 transition-all duration-200 hover:border-gray-400 shadow-sm">
                                <option value="">-- Pilih Tahun --</option>
                                @for($year = date('Y'); $year >= date('Y') - 5; $year--)
                                    <option value="{{ $year }}" {{ request('tahun') == $year ? 'selected' : '' }}>{{ $year }}</option>
                                @endfor
                            </select>
                        </div>
                    </div>

                    <!-- Jenis Laporan -->
                    <div class="mb-8">
                        <label class="block text-sm font-medium text-gray-700 mb-4">
                            <i class="fas fa-file-alt mr-2 text-purple-600"></i>
                            Pilih Jenis Laporan
                        </label>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <!-- Rekap Permohonan -->
                            <label class="relative flex items-center p-4 border-2 border-gray-200 rounded-lg cursor-pointer transition-all duration-200 hover:border-purple-400 hover:bg-purple-50 {{ request('jenis_laporan') == 'rekap_permohonan' ? 'border-purple-600 bg-purple-50' : '' }}">
                                <input type="radio" name="jenis_laporan" value="rekap_permohonan" 
                                       {{ request('jenis_laporan') == 'rekap_permohonan' ? 'checked' : '' }}
                                       class="sr-only peer" required>
                                <div class="flex items-center w-full">
                                    <div class="flex-shrink-0">
                                        <div class="w-10 h-10 rounded-full bg-blue-100 flex items-center justify-center peer-checked:bg-blue-600">
                                            <i class="fas fa-hand-paper text-blue-600 text-sm peer-checked:text-white"></i>
                                        </div>
                                    </div>
                                    <div class="ml-3">
                                        <span class="text-sm font-medium text-gray-900 peer-checked:text-blue-900">
                                            Rekap Permohonan
                                        </span>
                                        <p class="text-xs text-gray-500 peer-checked:text-blue-700">
                                            Laporan data permohonan bantuan
                                        </p>
                                    </div>
                                </div>
                            </label>

                            <!-- Rekap Penyaluran -->
                            <label class="relative flex items-center p-4 border-2 border-gray-200 rounded-lg cursor-pointer transition-all duration-200 hover:border-purple-400 hover:bg-purple-50 {{ request('jenis_laporan') == 'rekap_penyaluran' ? 'border-purple-600 bg-purple-50' : '' }}">
                                <input type="radio" name="jenis_laporan" value="rekap_penyaluran" 
                                       {{ request('jenis_laporan') == 'rekap_penyaluran' ? 'checked' : '' }}
                                       class="sr-only peer">
                                <div class="flex items-center w-full">
                                    <div class="flex-shrink-0">
                                        <div class="w-10 h-10 rounded-full bg-green-100 flex items-center justify-center peer-checked:bg-green-600">
                                            <i class="fas fa-exchange-alt text-green-600 text-sm peer-checked:text-white"></i>
                                        </div>
                                    </div>
                                    <div class="ml-3">
                                        <span class="text-sm font-medium text-gray-900 peer-checked:text-green-900">
                                            Rekap Penyaluran
                                        </span>
                                        <p class="text-xs text-gray-500 peer-checked:text-green-700">
                                            Laporan data penyaluran barang
                                        </p>
                                    </div>
                                </div>
                            </label>

                            <!-- Rekap Penerima Bantuan -->
                            <label class="relative flex items-center p-4 border-2 border-gray-200 rounded-lg cursor-pointer transition-all duration-200 hover:border-purple-400 hover:bg-purple-50 {{ request('jenis_laporan') == 'rekap_penerima' ? 'border-purple-600 bg-purple-50' : '' }}">
                                <input type="radio" name="jenis_laporan" value="rekap_penerima" 
                                       {{ request('jenis_laporan') == 'rekap_penerima' ? 'checked' : '' }}
                                       class="sr-only peer">
                                <div class="flex items-center w-full">
                                    <div class="flex-shrink-0">
                                        <div class="w-10 h-10 rounded-full bg-yellow-100 flex items-center justify-center peer-checked:bg-yellow-600">
                                            <i class="fas fa-users text-yellow-600 text-sm peer-checked:text-white"></i>
                                        </div>
                                    </div>
                                    <div class="ml-3">
                                        <span class="text-sm font-medium text-gray-900 peer-checked:text-yellow-900">
                                            Rekap Penerima Bantuan
                                        </span>
                                        <p class="text-xs text-gray-500 peer-checked:text-yellow-700">
                                            Laporan data penerima bantuan
                                        </p>
                                    </div>
                                </div>
                            </label>

                            <!-- Rekap Barang Bantuan -->
                            <label class="relative flex items-center p-4 border-2 border-gray-200 rounded-lg cursor-pointer transition-all duration-200 hover:border-purple-400 hover:bg-purple-50 {{ request('jenis_laporan') == 'rekap_barang' ? 'border-purple-600 bg-purple-50' : '' }}">
                                <input type="radio" name="jenis_laporan" value="rekap_barang" 
                                       {{ request('jenis_laporan') == 'rekap_barang' ? 'checked' : '' }}
                                       class="sr-only peer">
                                <div class="flex items-center w-full">
                                    <div class="flex-shrink-0">
                                        <div class="w-10 h-10 rounded-full bg-purple-100 flex items-center justify-center peer-checked:bg-purple-600">
                                            <i class="fas fa-gift text-purple-600 text-sm peer-checked:text-white"></i>
                                        </div>
                                    </div>
                                    <div class="ml-3">
                                        <span class="text-sm font-medium text-gray-900 peer-checked:text-purple-900">
                                            Rekap Barang Bantuan
                                        </span>
                                        <p class="text-xs text-gray-500 peer-checked:text-purple-700">
                                            Laporan stok barang bantuan
                                        </p>
                                    </div>
                                </div>
                            </label>
                        </div>
                    </div>

                    <!-- Button Actions -->
                    <div class="flex flex-col sm:flex-row gap-4 justify-end">
                        <!-- Reset Button -->
                        <button type="button" onclick="resetForm()"
                                class="px-6 py-3 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 focus:ring-4 focus:ring-gray-200 transition-all duration-200 font-medium">
                            <i class="fas fa-redo mr-2"></i>
                            Reset
                        </button>
                        
                        <!-- Cetak PDF Button -->
                        <button type="submit"
                                class="px-8 py-3 bg-gradient-to-r from-red-600 to-red-700 text-white rounded-lg hover:from-red-700 hover:to-red-800 focus:ring-4 focus:ring-red-300 transition-all duration-200 font-medium shadow-lg transform hover:scale-105">
                            <i class="fas fa-file-pdf mr-2"></i>
                            Cetak ke PDF
                        </button>
                    </div>
                </form>
            </div>
</div>

<!-- Info Card -->
<div class="bg-blue-50 border border-blue-200 rounded-xl p-6">
    <div class="flex items-start">
        <div class="flex-shrink-0">
            <i class="fas fa-info-circle text-blue-600 text-xl"></i>
        </div>
        <div class="ml-3">
            <h3 class="text-sm font-medium text-blue-900">Informasi Laporan</h3>
            <div class="mt-2 text-sm text-blue-700">
                <ul class="list-disc list-inside space-y-1">
                    <li>Pilih bulan dan tahun periode laporan yang ingin dicetak (kecuali Rekap Barang Bantuan)</li>
                    <li>Rekap Barang Bantuan dapat mencetak semua data tanpa memilih periode</li>
                    <li>Pilih jenis laporan sesuai kebutuhan data yang ingin ditampilkan</li>
                    <li>Laporan akan dibuka dalam tab baru dalam format PDF</li>
                    <li>Pastikan semua field terisi dengan benar sebelum mencetak</li>
                </ul>
            </div>
        </div>
    </div>
</div>
  
@endsection

@push('scripts')
<script>
function resetForm() {
    document.getElementById('bulan').value = '';
    document.getElementById('tahun').value = '';
    const radioButtons = document.querySelectorAll('input[name="jenis_laporan"]');
    radioButtons.forEach(radio => radio.checked = false);
    
    // Reset field requirements to default (show fields and make them required)
    const bulanField = document.getElementById('bulan');
    const tahunField = document.getElementById('tahun');
    const bulanRequired = document.getElementById('bulanRequired');
    const tahunRequired = document.getElementById('tahunRequired');
    const periodeFields = document.getElementById('periodeFields');
    
    bulanField.setAttribute('required', 'required');
    tahunField.setAttribute('required', 'required');
    bulanRequired.style.display = 'inline';
    tahunRequired.style.display = 'inline';
    periodeFields.style.display = 'grid';
    
    // Remove all selected states from radio buttons
    radioButtons.forEach(radio => {
        const label = radio.closest('label');
        label.classList.remove('border-purple-600', 'bg-purple-50');
        label.classList.add('border-gray-200');
    });
}

// Add visual feedback for radio button selection
document.querySelectorAll('input[name="jenis_laporan"]').forEach(radio => {
    radio.addEventListener('change', function() {
        // Remove all selected states
        document.querySelectorAll('input[name="jenis_laporan"]').forEach(r => {
            const label = r.closest('label');
            label.classList.remove('border-purple-600', 'bg-purple-50');
            label.classList.add('border-gray-200');
        });
        
        // Add selected state to checked radio
        if (this.checked) {
            const label = this.closest('label');
            label.classList.remove('border-gray-200');
            label.classList.add('border-purple-600', 'bg-purple-50');
        }
        
        // Handle field requirements based on selected report type
        updateFieldRequirements(this.value);
    });
});

// Function to update field requirements
function updateFieldRequirements(reportType) {
    const bulanField = document.getElementById('bulan');
    const tahunField = document.getElementById('tahun');
    const bulanRequired = document.getElementById('bulanRequired');
    const tahunRequired = document.getElementById('tahunRequired');
    const periodeFields = document.getElementById('periodeFields');
    
    if (reportType === 'rekap_barang') {
        // For Rekap Barang, make fields optional and hide them
        bulanField.removeAttribute('required');
        tahunField.removeAttribute('required');
        bulanRequired.style.display = 'none';
        tahunRequired.style.display = 'none';
        periodeFields.style.display = 'none';
        bulanField.value = '';
        tahunField.value = '';
    } else {
        // For other reports, make fields required and show them
        bulanField.setAttribute('required', 'required');
        tahunField.setAttribute('required', 'required');
        bulanRequired.style.display = 'inline';
        tahunRequired.style.display = 'inline';
        periodeFields.style.display = 'grid';
    }
}

// Initialize field requirements on page load
document.addEventListener('DOMContentLoaded', function() {
    const selectedReport = document.querySelector('input[name="jenis_laporan"]:checked');
    if (selectedReport) {
        updateFieldRequirements(selectedReport.value);
    }
});

// Add animation on form submission
document.querySelector('form').addEventListener('submit', function() {
    const submitBtn = document.querySelector('button[type="submit"]');
    const originalText = submitBtn.innerHTML;
    
    // Show loading state
    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Mencetak...';
    submitBtn.disabled = true;
    
    // Re-enable button after 2 seconds since form opens in new tab
    setTimeout(function() {
        submitBtn.innerHTML = originalText;
        submitBtn.disabled = false;
    }, 2000);
});
</script>
@endpush
