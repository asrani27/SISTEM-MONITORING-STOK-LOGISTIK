<aside id="sidebar"
    class="sidebar-transition fixed md:relative w-64 bg-white shadow-md min-h-screen z-50 md:z-auto sidebar-hidden md:translate-x-0">
    <nav class="mt-4 md:mt-8">
        <div class="px-4 space-y-1">
            <!-- Menu -->
            <div class="mb-4">
                <h3 class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-2">Menu</h3>
                <a href="{{ route('dashboard.admin_bpbd') }}"
                    class="flex items-center px-4 py-2 text-purple-700 bg-purple-50 rounded-lg text-sm pl-8">
                    <i class="fas fa-dashboard mr-3 text-xs"></i>
                    Dashboard
                </a>
            </div>

            <!-- Manajemen User -->
            <div class="mb-4">
                <h3 class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-2">Manajemen Data</h3>
                <div class="space-y-1">
                    <a href="{{ route('bpbd.user.index') }}"
                        class="flex items-center px-4 py-2 text-gray-700 hover:bg-purple-50 hover:text-purple-700 rounded-lg transition text-sm pl-8">
                        <i class="fas fa-user-shield mr-3 text-xs"></i>
                        Admin BPBD
                    </a>
                    <a href="{{ route('bpbd.desa.index') }}"
                        class="flex items-center px-4 py-2 text-gray-700 hover:bg-purple-50 hover:text-purple-700 rounded-lg transition text-sm pl-8">
                        <i class="fas fa-users mr-3 text-xs"></i>
                        Admin Desa
                    </a>
                    <a href="{{ route('bpbd.barang.index') }}"
                        class="flex items-center px-4 py-2 text-gray-700 hover:bg-purple-50 hover:text-purple-700 rounded-lg transition text-sm pl-8">
                        <i class="fas fa-gift mr-3 text-xs"></i>
                        Barang Bantuan
                    </a>
                </div>
            </div>

            <!-- Manajemen Transaksi -->
            <div class="mb-4">
                <h3 class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-2">Manajemen Transaksi</h3>
                <div class="space-y-1">
                    <a href="{{ route('bpbd.penerimaan-barang.index') }}"
                        class="flex items-center px-4 py-2 text-gray-700 hover:bg-purple-50 hover:text-purple-700 rounded-lg transition text-sm pl-8 {{ request()->routeIs('bpbd.penerimaan-barang.*') ? 'text-purple-700 bg-purple-50' : '' }}">
                        <i class="fas fa-box-open mr-3 text-xs"></i>
                        Penerimaan Barang
                    </a>
                    <a href="{{ route('bpbd.permohonan.index') }}"
                        class="flex items-center px-4 py-2 text-gray-700 hover:bg-purple-50 hover:text-purple-700 rounded-lg transition text-sm pl-8 {{ request()->routeIs('bpbd.permohonan.*') ? 'text-purple-700 bg-purple-50' : '' }}">
                        <i class="fas fa-hand-paper mr-3 text-xs"></i>
                        Permohonan Bantuan
                    </a>
                    <a href="{{ route('penyaluran.index') }}"
                        class="flex items-center px-4 py-2 text-gray-700 hover:bg-purple-50 hover:text-purple-700 rounded-lg transition text-sm pl-8 {{ request()->routeIs('penyaluran.*') ? 'text-purple-700 bg-purple-50' : '' }}">
                        <i class="fas fa-exchange-alt mr-3 text-xs"></i>
                        Penyaluran
                    </a>
                    <a href="{{ route('bpbd.penerima.index') }}"
                        class="flex items-center px-4 py-2 text-gray-700 hover:bg-purple-50 hover:text-purple-700 rounded-lg transition text-sm pl-8 {{ request()->routeIs('bpbd.penerima.*') ? 'text-purple-700 bg-purple-50' : '' }}">
                        <i class="fas fa-users mr-3 text-xs"></i>
                        Penerima Bantuan
                    </a>
                </div>
            </div>

            <!-- Manajemen Laporan -->
            <div class="mb-4">
                <h3 class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-2">Manajemen Laporan</h3>
                <div class="space-y-1">
                    <a href="{{ route('bpbd.laporan.index') }}"
                        class="flex items-center px-4 py-2 text-gray-700 hover:bg-purple-50 hover:text-purple-700 rounded-lg transition text-sm pl-8 {{ request()->routeIs('bpbd.laporan.*') ? 'text-purple-700 bg-purple-50' : '' }}">
                        <i class="fas fa-file-pdf mr-3 text-xs"></i>
                        Laporan PDF
                    </a>
                </div>
            </div>

            <!-- Setting -->
            <div class="mb-4">
                <h3 class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-2">Setting</h3>
                <div class="space-y-1">
                    <button onclick="showLogoutModal()"
                        class="w-full flex items-center px-4 py-2 text-red-600 hover:bg-red-50 hover:text-red-700 rounded-lg transition text-sm pl-8">
                        <i class="fas fa-sign-out-alt mr-3 text-xs"></i>
                        Keluar
                    </button>
                </div>
            </div>
        </div>
    </nav>
</aside>
