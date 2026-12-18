<nav class="bg-white rounded-2xl shadow-sm border border-slate-200/80">
    <div class="px-5 py-3.5 flex items-center justify-between gap-4">
        
        <!-- Logo & Menu Desktop -->
        <div class="flex items-center gap-8">
            <a href="{{ route('products.index') }}" class="flex items-center gap-2.5">
                <div class="w-9 h-9 rounded-xl bg-pink-600 text-white flex items-center justify-center shadow-sm shadow-pink-600/20">
                    <span class="material-icons text-[20px]">menu_book</span>
                </div>
                <span class="font-bold text-lg text-slate-900 tracking-tight">
                    Ara <span class="text-pink-600">Book Store</span>
                </span>
            </a>

            <!-- Links (Desktop) -->
            <div class="hidden md:flex items-center gap-1.5 text-sm font-medium">
                <a href="{{ route('products.index') }}"
                   class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl transition-all duration-150 {{ request()->routeIs('products.*') ? 'bg-pink-50 text-pink-600' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                    <span class="material-icons text-[18px]">inventory_2</span>
                    Produk
                </a>

                <a href="{{ route('transactions.index') }}"
                   class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl transition-all duration-150 {{ request()->routeIs('transactions.index', 'transactions.store') ? 'bg-pink-50 text-pink-600' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                    <span class="material-icons text-[18px]">receipt_long</span>
                    Transaksi
                </a>

                <a href="{{ route('transactions.history') }}"
                   class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl transition-all duration-150 {{ request()->routeIs('transactions.history') ? 'bg-pink-50 text-pink-600' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                    <span class="material-icons text-[18px]">history</span>
                    Riwayat
                </a>
            </div>
        </div>

        <!-- Tombol Logout (Desktop) -->
        <div class="hidden md:flex items-center">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit"
                        class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl text-sm font-medium text-slate-600 hover:text-red-600 hover:bg-red-50 transition-all duration-150">
                    <span class="material-icons text-[18px]">logout</span>
                    Logout
                </button>
            </form>
        </div>

        <!-- Tombol Hamburger (Mobile) -->
        <button type="button" onclick="toggle_nav_menu()"
                class="md:hidden p-2 rounded-xl text-slate-600 hover:bg-slate-100 transition-colors"
                aria-label="Toggle Menu">
            <span class="material-icons block">menu</span>
        </button>
    </div>

    <!-- Menu Dropdown (Mobile) -->
    <div id="mobile-nav-menu" class="hidden md:hidden border-t border-slate-100 px-4 py-3 space-y-1">
        <a href="{{ route('products.index') }}"
           class="flex items-center gap-2 px-3 py-2.5 rounded-xl text-sm font-medium transition-colors {{ request()->routeIs('products.*') ? 'bg-pink-50 text-pink-600' : 'text-slate-600 hover:bg-slate-50' }}">
            <span class="material-icons text-[18px]">inventory_2</span>
            Produk
        </a>
        <a href="{{ route('transactions.index') }}"
           class="flex items-center gap-2 px-3 py-2.5 rounded-xl text-sm font-medium transition-colors {{ request()->routeIs('transactions.index', 'transactions.store') ? 'bg-pink-50 text-pink-600' : 'text-slate-600 hover:bg-slate-50' }}">
            <span class="material-icons text-[18px]">receipt_long</span>
            Transaksi
        </a>
        <a href="{{ route('transactions.history') }}"
           class="flex items-center gap-2 px-3 py-2.5 rounded-xl text-sm font-medium transition-colors {{ request()->routeIs('transactions.history') ? 'bg-pink-50 text-pink-600' : 'text-slate-600 hover:bg-slate-50' }}">
            <span class="material-icons text-[18px]">history</span>
            Riwayat
        </a>
        <div class="border-t border-slate-100 pt-2 mt-2">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit"
                        class="w-full flex items-center gap-2 px-3 py-2.5 rounded-xl text-sm font-medium text-red-600 hover:bg-red-50 transition-colors">
                    <span class="material-icons text-[18px]">logout</span>
                    Logout
                </button>
            </form>
        </div>
    </div>
</nav>

<script>
    function toggle_nav_menu() {
        document.getElementById('mobile-nav-menu').classList.toggle('hidden');
    }
</script>