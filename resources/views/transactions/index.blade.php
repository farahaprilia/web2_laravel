<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://fonts.googleapis.com/icon?family=Material+Icons">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <title>Transaksi - Ara Book Store</title>
    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-slate-50 text-slate-800 antialiased min-h-screen">

    <main class="w-full max-w-6xl mx-auto p-4 sm:p-6 lg:p-8">
        <!-- Navbar -->
        <div class="mb-6">
            @include('navbar')
        </div>

        <!-- Card Transaksi -->
        <div class="max-w-xl mx-auto">
            <!-- Header Halaman -->
            <div class="mb-6">
                <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Input Transaksi Kasir</h1>
                <p class="text-sm text-slate-500 mt-1">Pilih produk dan masukkan jumlah pembelian untuk mencatat transaksi.</p>
            </div>

            <!-- Alert Sukses -->
            @if (session('success'))
                <div class="bg-emerald-50 border-l-4 border-emerald-500 text-emerald-800 p-4 rounded-r-xl mb-6 shadow-sm flex items-center gap-3">
                    <span class="material-icons text-emerald-500 text-[20px]">check_circle</span>
                    <span class="text-sm font-medium">{{ session('success') }}</span>
                </div>
            @endif

            <!-- Alert Error -->
            @error('quantity_error')
                <div class="bg-red-50 border-l-4 border-red-500 text-red-800 p-4 rounded-r-xl mb-6 shadow-sm flex items-center gap-3">
                    <span class="material-icons text-red-500 text-[20px]">error_outline</span>
                    <span class="text-sm font-medium">{{ $message }}</span>
                </div>
            @enderror

            <section class="bg-white rounded-2xl shadow-sm border border-slate-200/80 overflow-hidden">
                @if ($products->isEmpty())
                    <div class="py-12 px-6 text-center">
                        <div class="w-14 h-14 rounded-2xl bg-slate-100 text-slate-400 flex items-center justify-center mx-auto mb-3">
                            <span class="material-icons text-3xl">remove_shopping_cart</span>
                        </div>
                        <p class="font-semibold text-slate-700">Stok produk kosong</p>
                        <p class="text-sm text-slate-500 mt-1 mb-5">Tidak ada produk dengan stok tersedia saat ini.</p>
                        <a href="{{ route('products.index') }}" class="inline-flex items-center gap-1.5 text-sm font-medium text-pink-600 hover:text-pink-700 bg-pink-50 hover:bg-pink-100 px-4 py-2 rounded-xl transition-colors">
                            <span class="material-icons text-[18px]">inventory_2</span>
                            Kelola Produk
                        </a>
                    </div>
                @else
                    <form action="{{ route('transactions.store') }}" method="POST" class="p-6 sm:p-7 space-y-5">
                        @csrf

                        <!-- Pilih Produk -->
                        <div>
                            <label for="product_id" class="block text-sm font-medium text-slate-700 mb-1.5">Produk</label>
                            <select id="product_id" name="product_id" required
                                    class="w-full border border-slate-300 rounded-xl px-3.5 py-2.5 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-pink-500/20 focus:border-pink-500 transition-all">
                                <option value="" data-harga="0" data-stok="0">Pilih produk...</option>
                                @foreach ($products as $product)
                                    <option value="{{ $product->id }}"
                                            data-harga="{{ $product->harga }}"
                                            data-stok="{{ $product->stok }}"
                                            @selected(old('product_id') == $product->id)>
                                        {{ $product->nama_produk }} — Stok: {{ $product->stok }} — Rp {{ number_format($product->harga, 0, ',', '.') }}
                                    </option>
                                @endforeach
                            </select>
                            <p id="stok-info" class="hidden text-xs text-slate-500 mt-1.5 flex items-center gap-1">
                                <span class="material-icons text-[14px] text-emerald-500">info</span>
                                Stok tersedia: <strong id="stok-angka" class="text-slate-700">0</strong> pcs
                            </p>
                        </div>

                        <!-- Kuantitas -->
                        <div>
                            <label for="quantity" class="block text-sm font-medium text-slate-700 mb-1.5">Kuantitas</label>
                            <input id="quantity" type="number" name="quantity" min="1" step="1" value="{{ old('quantity', 1) }}" required
                                   class="w-full border border-slate-300 rounded-xl px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-pink-500/20 focus:border-pink-500 transition-all">
                        </div>

                        <!-- Ringkasan Total Otomatis -->
                        <div class="bg-slate-50 border border-slate-200/80 rounded-xl p-4 flex items-center justify-between">
                            <div>
                                <span class="text-xs font-medium uppercase tracking-wider text-slate-500">Estimasi Total</span>
                                <p id="total-harga" class="text-xl font-bold text-slate-900 mt-0.5">Rp 0</p>
                            </div>
                            <div class="w-10 h-10 rounded-xl bg-pink-50 text-pink-600 flex items-center justify-center">
                                <span class="material-icons text-[20px]">payments</span>
                            </div>
                        </div>

                        <!-- Tombol Submit -->
                        <button type="submit"
                                class="w-full inline-flex items-center justify-center gap-2 bg-pink-600 hover:bg-pink-700 text-white font-semibold text-sm px-5 py-3 rounded-xl shadow-sm shadow-pink-600/20 transition-all duration-200">
                            <span class="material-icons text-[18px]">shopping_cart_checkout</span>
                            Simpan Transaksi
                        </button>
                    </form>
                @endif
            </section>
        </div>
    </main>

    <script>
        const selectProduk = document.getElementById('product_id');
        const inputQty = document.getElementById('quantity');
        const totalEl = document.getElementById('total-harga');
        const stokInfo = document.getElementById('stok-info');
        const stokAngka = document.getElementById('stok-angka');

        function updateTotal() {
            if (!selectProduk) return;
            const selectedOption = selectProduk.options[selectProduk.selectedIndex];
            const harga = Number(selectedOption.dataset.harga || 0);
            const stok = Number(selectedOption.dataset.stok || 0);
            const qty = Math.max(0, Number(inputQty.value || 0));

            if (selectProduk.value) {
                stokInfo.classList.remove('hidden');
                stokAngka.textContent = stok;
                inputQty.max = stok;
            } else {
                stokInfo.classList.add('hidden');
                inputQty.removeAttribute('max');
            }

            const total = harga * qty;
            totalEl.textContent = 'Rp ' + total.toLocaleString('id-ID');
        }

        if (selectProduk && inputQty) {
            selectProduk.addEventListener('change', updateTotal);
            inputQty.addEventListener('input', updateTotal);
            updateTotal();
        }
    </script>
</body>
</html>