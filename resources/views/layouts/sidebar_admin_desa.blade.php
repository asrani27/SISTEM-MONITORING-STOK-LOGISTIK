<aside id="sidebar"
    class="sidebar-transition fixed md:relative w-64 bg-white shadow-md min-h-screen z-50 md:z-auto sidebar-hidden md:translate-x-0">
    <nav class="mt-4 md:mt-8">
        <div class="px-4 space-y-1">
            <!-- Menu -->
            <div class="mb-4">
                <h3 class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-2">Menu</h3>
                <a href="{{ route('dashboard.admin_desa') }}"
                    class="flex items-center px-4 py-2 text-green-700 bg-green-50 rounded-lg text-sm pl-8">
                    <i class="fas fa-dashboard mr-3 text-xs"></i>
                    Dashboard
                </a>
                <a href="{{ route('admin_desa.penerima.index') }}"
                    class="flex items-center px-4 py-2 text-gray-700 hover:bg-gray-50 hover:text-gray-900 rounded-lg transition text-sm pl-8">
                    <i class="fas fa-users mr-3 text-xs"></i>
                    Penerima Bantuan
                </a>
                <a href="{{ route('admin_desa.permohonan.index') }}"
                    class="flex items-center px-4 py-2 text-gray-700 hover:bg-gray-50 hover:text-gray-900 rounded-lg transition text-sm pl-8">
                    <i class="fas fa-file-alt mr-3 text-xs"></i>
                    Permohonan Bantuan
                </a>
                <a href="{{ route('admin_desa.penyaluran.index') }}"
                    class="flex items-center px-4 py-2 text-gray-700 hover:bg-gray-50 hover:text-gray-900 rounded-lg transition text-sm pl-8 {{ request()->routeIs('admin_desa.penyaluran.*') ? 'text-green-700 bg-green-50' : '' }}">
                    <i class="fas fa-exchange-alt mr-3 text-xs"></i>
                    Penyaluran
                </a>

                <button onclick="showLogoutModal()"
                    class="w-full flex items-center px-4 py-2 text-red-600 hover:bg-red-50 hover:text-red-700 rounded-lg transition text-sm pl-8">
                    <i class="fas fa-sign-out-alt mr-3 text-xs"></i>
                    Keluar
                </button>
            </div>
        </div>
    </nav>
</aside>