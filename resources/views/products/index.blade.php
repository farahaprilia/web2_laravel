<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://fonts.googleapis.com/icon?family=Material+Icons">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <title>Ara Store - Manajemen Produk</title>
    <style>
        body { font-family: 'Inter', sans-serif; }

        .print-only { display: none; }

        @media print {
            @page { margin: 14mm; }

            body {
                background: #fff !important;
                color: #0f172a !important;
                print-color-adjust: exact;
                -webkit-print-color-adjust: exact;
            }

            nav,
            .no-print,
            #modal-tambah-item,
            #modal-edit-item,
            .print-hide {
                display: none !important;
            }

            .print-only { display: block; }

            .print-container {
                max-width: none !important;
                padding: 0 !important;
            }

            .print-card {
                border: 0 !important;
                border-radius: 0 !important;
                box-shadow: none !important;
                overflow: visible !important;
            }

            .print-table-wrapper { overflow: visible !important; }

            .print-table {
                width: 100% !important;
                font-size: 10pt !important;
            }

            .print-table thead { display: table-header-group; }
            .print-table tr { break-inside: avoid; }
        }
    </style>
</head>
<body class="bg-slate-50 text-slate-800 antialiased min-h-screen">

    <div class="print-container w-full max-w-6xl mx-auto p-4 sm:p-6 lg:p-8">

        <!-- Header & Navbar -->
        <div class="mb-6">
            @include('navbar')
        </div>

        <!-- Judul Halaman & Tombol Aksi -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
            <div>
                <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Daftar Produk</h1>
                <p class="text-sm text-slate-500 mt-1">Kelola stok, harga, dan informasi barang toko Anda.</p>
                <p class="print-only text-xs text-slate-500 mt-2">Dicetak pada {{ now()->timezone('Asia/Jakarta')->format('d-m-Y H:i') }} WIB</p>
            </div>
            <div class="no-print flex flex-col sm:flex-row gap-2.5">
                <button type="button" onclick="window.print()" class="w-full sm:w-auto inline-flex items-center justify-center gap-2 bg-white hover:bg-slate-100 text-slate-700 border border-slate-200 font-medium text-sm py-2.5 px-4 rounded-xl shadow-sm transition-all duration-200">
                    <span class="material-icons text-[18px]">print</span>
                    Cetak
                </button>
                <button onclick="toggle_modal()" class="w-full sm:w-auto inline-flex items-center justify-center gap-2 bg-emerald-600 hover:bg-emerald-700 text-white font-medium text-sm py-2.5 px-4 rounded-xl shadow-sm shadow-emerald-600/20 transition-all duration-200">
                    <span class="material-icons text-[18px]">add</span>
                    Tambah Barang
                </button>
            </div>
        </div>

        <!-- Alert Error -->
        @if ($errors->any())
            <div class="bg-red-50 border-l-4 border-red-500 text-red-800 p-4 rounded-r-xl mb-6 shadow-sm">
                <div class="flex items-center gap-2 font-semibold text-sm mb-1">
                    <span class="material-icons text-red-500 text-[20px]">error_outline</span>
                    Terjadi Kesalahan
                </div>
                <ul class="list-disc pl-7 text-sm space-y-0.5 text-red-700">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Tabel Card -->
        <div class="print-card bg-white rounded-2xl shadow-sm border border-slate-200/80 overflow-hidden">
            <div class="print-table-wrapper w-full overflow-x-auto">
                <table class="print-table w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-50/80 border-b border-slate-200 text-xs font-semibold uppercase tracking-wider text-slate-500">
                            <th class="py-3.5 px-5">Nama Barang</th>
                            <th class="py-3.5 px-5">Stok</th>
                            <th class="py-3.5 px-5">Harga</th>
                            <th class="py-3.5 px-5">Deskripsi</th>
                            <th class="print-hide py-3.5 px-5 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-sm">
                        @forelse ($products as $product)
                            <tr class="hover:bg-slate-50/80 transition-colors duration-150">
                                <td class="py-4 px-5 font-medium text-slate-900">
                                    {{ $product->nama_produk }}
                                </td>
                                <td class="py-4 px-5">
                                    @if($product->stok <= 5)
                                        <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-medium bg-red-50 text-red-700 border border-red-100">
                                            <span class="w-1.5 h-1.5 rounded-full bg-red-500"></span>
                                            {{ $product->stok }} pcs
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-medium bg-emerald-50 text-emerald-700 border border-emerald-100">
                                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                            {{ $product->stok }} pcs
                                        </span>
                                    @endif
                                </td>
                                <td class="py-4 px-5 font-semibold text-slate-700 whitespace-nowrap">
                                    Rp {{ number_format($product->harga, 0, ',', '.') }}
                                </td>
                                <td class="py-4 px-5 text-slate-500 max-w-xs truncate">
                                    {{ $product->deskripsi ?: '-' }}
                                </td>
                                <td class="print-hide py-4 px-5 text-center">
                                    <div class="inline-flex items-center justify-center gap-1.5">
                                        <button onclick='toggle_edit(@json($product))' title="Edit Barang" class="p-2 text-blue-600 bg-blue-50 hover:bg-blue-100 rounded-lg transition-colors">
                                            <span class="material-icons text-[18px] block">edit</span>
                                        </button>
                                        <button onclick="if(confirm('Yakin ingin menghapus {{ $product->nama_produk }}?')) { document.getElementById('form-hapus{{ $product->id }}').submit(); }" title="Hapus Barang" class="p-2 text-red-600 bg-red-50 hover:bg-red-100 rounded-lg transition-colors">
                                            <span class="material-icons text-[18px] block">delete</span>
                                        </button>
                                        <form id="form-hapus{{ $product->id }}" action="{{ route('products.destroy', $product->id) }}" method="POST" class="hidden">
                                            @csrf
                                            @method('DELETE')
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="py-12 text-center text-slate-400">
                                    <span class="material-icons text-4xl mb-2 block text-slate-300">inventory_2</span>
                                    <p class="font-medium text-slate-600">Belum ada produk</p>
                                    <p class="text-xs mt-1">Klik tombol "Tambah Barang" untuk mulai menambahkan data.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Modal Tambah Item -->
    <div id="modal-tambah-item" class="fixed inset-0 bg-slate-900/50 backdrop-blur-sm hidden items-center justify-center p-4 z-50 transition-opacity">
        <div class="bg-white rounded-2xl shadow-xl w-full max-w-md overflow-hidden">
            <div class="flex items-center justify-between px-6 py-4 border-b border-slate-100">
                <h2 class="text-lg font-bold text-slate-900">Tambah Item Baru</h2>
                <button type="button" onclick="toggle_modal()" class="text-slate-400 hover:text-slate-600 p-1 rounded-lg hover:bg-slate-100 transition-colors">
                    <span class="material-icons text-[20px] block">close</span>
                </button>
            </div>
            <form action="{{ route('products.store') }}" method="POST" class="p-6 space-y-4">
                @csrf
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Nama Barang</label>
                    <input type="text" name="nama_produk" required placeholder="Contoh: Kopi Arabika 250g" class="w-full border border-slate-300 rounded-xl px-3.5 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition-all">
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Stok</label>
                        <input type="number" name="stok" required min="0" placeholder="0" class="w-full border border-slate-300 rounded-xl px-3.5 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition-all">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Harga (Rp)</label>
                        <input type="number" name="harga" required min="0" placeholder="0" class="w-full border border-slate-300 rounded-xl px-3.5 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition-all">
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Deskripsi</label>
                    <textarea name="deskripsi" rows="3" placeholder="Tulis deskripsi singkat barang..." class="w-full border border-slate-300 rounded-xl px-3.5 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition-all resize-none"></textarea>
                </div>
                <div class="flex flex-col-reverse sm:flex-row justify-end gap-2 pt-2">
                    <button type="button" onclick="toggle_modal()" class="w-full sm:w-auto px-4 py-2 text-sm font-medium text-slate-700 bg-slate-100 hover:bg-slate-200 rounded-xl transition-colors">Batal</button>
                    <button type="submit" class="w-full sm:w-auto px-5 py-2 text-sm font-medium text-white bg-emerald-600 hover:bg-emerald-700 rounded-xl shadow-sm transition-colors">Simpan Barang</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Edit Item -->
    <div id="modal-edit-item" class="fixed inset-0 bg-slate-900/50 backdrop-blur-sm hidden items-center justify-center p-4 z-50 transition-opacity">
        <div class="bg-white rounded-2xl shadow-xl w-full max-w-md overflow-hidden">
            <div class="flex items-center justify-between px-6 py-4 border-b border-slate-100">
                <h2 class="text-lg font-bold text-slate-900">Edit Item</h2>
                <button type="button" onclick="close_edit_modal()" class="text-slate-400 hover:text-slate-600 p-1 rounded-lg hover:bg-slate-100 transition-colors">
                    <span class="material-icons text-[20px] block">close</span>
                </button>
            </div>
            <form id="edit-item-form" action="" method="POST" class="p-6 space-y-4">
                @csrf
                @method('PUT')
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Nama Barang</label>
                    <input type="text" name="nama_produk" id="edit-nama_produk" required class="w-full border border-slate-300 rounded-xl px-3.5 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all">
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Stok</label>
                        <input type="number" name="stok" id="edit-stok" required min="0" class="w-full border border-slate-300 rounded-xl px-3.5 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Harga (Rp)</label>
                        <input type="number" name="harga" id="edit-harga" required min="0" class="w-full border border-slate-300 rounded-xl px-3.5 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all">
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Deskripsi</label>
                    <textarea name="deskripsi" id="edit-deskripsi" rows="3" class="w-full border border-slate-300 rounded-xl px-3.5 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all resize-none"></textarea>
                </div>
                <div class="flex flex-col-reverse sm:flex-row justify-end gap-2 pt-2">
                    <button type="button" onclick="close_edit_modal()" class="w-full sm:w-auto px-4 py-2 text-sm font-medium text-slate-700 bg-slate-100 hover:bg-slate-200 rounded-xl transition-colors">Batal</button>
                    <button type="submit" class="w-full sm:w-auto px-5 py-2 text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 rounded-xl shadow-sm transition-colors">Update Barang</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function toggle_modal() {
            const modal = document.getElementById('modal-tambah-item');
            modal.classList.toggle('hidden');
            modal.classList.toggle('flex');
        }

        function toggle_edit(item) {
            const modal = document.getElementById('modal-edit-item');
            document.getElementById('edit-item-form').action = '/products/' + item.id;
            document.getElementById('edit-nama_produk').value = item.nama_produk;
            document.getElementById('edit-stok').value = item.stok;
            document.getElementById('edit-harga').value = item.harga;
            document.getElementById('edit-deskripsi').value = item.deskripsi ?? '';
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function close_edit_modal() {
            const modal = document.getElementById('modal-edit-item');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }
    </script>
</body>
</html>