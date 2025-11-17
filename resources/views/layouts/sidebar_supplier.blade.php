<aside id="sidebar" class="sidebar-transition fixed md:relative w-64 bg-white shadow-md min-h-screen z-50 md:z-auto sidebar-hidden md:translate-x-0">
    <nav class="mt-4 md:mt-8">
        <div class="px-4 space-y-1">
            <!-- Menu -->
            <div class="mb-4">
                <h3 class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-2">Menu</h3>
                <a href="{{ route('dashboard.supplier') }}" class="flex items-center px-4 py-2 text-orange-700 bg-orange-50 rounded-lg text-sm pl-8">
                    <i class="fas fa-dashboard mr-3 text-xs"></i>
                    Dashboard
                </a>
            </div>

            <!-- Manajemen Produk -->
            <div class="mb-4">
                <h3 class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-2">Manajemen Produk</h3>
                <div class="space-y-1">
                    <a href="#" class="flex items-center px-4 py-2 text-gray-700 hover:bg-orange-50 hover:text-orange-700 rounded-lg transition text-sm pl-8">
                        <i class="fas fa-box mr-3 text-xs"></i>
                        Daftar Produk
                    </a>
                    <a href="#" class="flex items-center px-4 py-2 text-gray-700 hover:bg-orange-50 hover:text-orange-700 rounded-lg transition text-sm pl-8">
                        <i class="fas fa-plus-circle mr-3 text-xs"></i>
                        Tambah Produk
                    </a>
                    <a href="#" class="flex items-center px-4 py-2 text-gray-700 hover:bg-orange-50 hover:text-orange-700 rounded-lg transition text-sm pl-8">
                        <i class="fas fa-warehouse mr-3 text-xs"></i>
                        Stok Gudang
                    </a>
                </div>
            </div>

            <!-- Manajemen Pesanan -->
            <div class="mb-4">
                <h3 class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-2">Manajemen Pesanan</h3>
                <div class="space-y-1">
                    <a href="#" class="flex items-center px-4 py-2 text-gray-700 hover:bg-orange-50 hover:text-orange-700 rounded-lg transition text-sm pl-8">
                        <i class="fas fa-shopping-cart mr-3 text-xs"></i>
                        Pesanan Masuk
                    </a>
                    <a href="#" class="flex items-center px-4 py-2 text-gray-700 hover:bg-orange-50 hover:text-orange-700 rounded-lg transition text-sm pl-8">
                        <i class="fas fa-truck mr-3 text-xs"></i>
                        Pengiriman
                    </a>
                    <a href="#" class="flex items-center px-4 py-2 text-gray-700 hover:bg-orange-50 hover:text-orange-700 rounded-lg transition text-sm pl-8">
                        <i class="fas fa-check-circle mr-3 text-xs"></i>
                        Pesanan Selesai
                    </a>
                </div>
            </div>

            <!-- Keuangan -->
            <div class="mb-4">
                <h3 class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-2">Keuangan</h3>
                <div class="space-y-1">
                    <a href="#" class="flex items-center px-4 py-2 text-gray-700 hover:bg-orange-50 hover:text-orange-700 rounded-lg transition text-sm pl-8">
                        <i class="fas fa-money-bill-wave mr-3 text-xs"></i>
                        Transaksi
                    </a>
                    <a href="#" class="flex items-center px-4 py-2 text-gray-700 hover:bg-orange-50 hover:text-orange-700 rounded-lg transition text-sm pl-8">
                        <i class="fas fa-file-invoice mr-3 text-xs"></i>
                        Invoice
                    </a>
                    <a href="#" class="flex items-center px-4 py-2 text-gray-700 hover:bg-orange-50 hover:text-orange-700 rounded-lg transition text-sm pl-8">
                        <i class="fas fa-chart-line mr-3 text-xs"></i>
                        Laporan Penjualan
                    </a>
                </div>
            </div>

            <!-- Laporan -->
            <div class="mb-4">
                <h3 class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-2">Laporan</h3>
                <div class="space-y-1">
                    <a href="#" class="flex items-center px-4 py-2 text-gray-700 hover:bg-orange-50 hover:text-orange-700 rounded-lg transition text-sm pl-8">
                        <i class="fas fa-chart-bar mr-3 text-xs"></i>
                        Statistik
                    </a>
                    <a href="#" class="flex items-center px-4 py-2 text-gray-700 hover:bg-orange-50 hover:text-orange-700 rounded-lg transition text-sm pl-8">
                        <i class="fas fa-file-pdf mr-3 text-xs"></i>
                        Laporan PDF
                    </a>
                </div>
            </div>

            <!-- Setting -->
            <div class="mb-4">
                <h3 class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-2">Setting</h3>
                <div class="space-y-1">
                    <a href="#" class="flex items-center px-4 py-2 text-gray-700 hover:bg-orange-50 hover:text-orange-700 rounded-lg transition text-sm pl-8">
                        <i class="fas fa-store mr-3 text-xs"></i>
                        Profil Toko
                    </a>
                    <a href="#" class="flex items-center px-4 py-2 text-gray-700 hover:bg-orange-50 hover:text-orange-700 rounded-lg transition text-sm pl-8">
                        <i class="fas fa-cog mr-3 text-xs"></i>
                        Pengaturan
                    </a>
                    <button onclick="showLogoutModal()" class="w-full flex items-center px-4 py-2 text-red-600 hover:bg-red-50 hover:text-red-700 rounded-lg transition text-sm pl-8">
                        <i class="fas fa-sign-out-alt mr-3 text-xs"></i>
                        Keluar
                    </button>
                </div>
            </div>
        </div>
    </nav>
</aside>
