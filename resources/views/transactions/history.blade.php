<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://fonts.googleapis.com/icon?family=Material+Icons">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <title>Riwayat Transaksi - Ara Book Store</title>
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
            .no-print {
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
                padding: 0 !important;
            }

            .print-table-wrapper {
                overflow: visible !important;
                border: 1px solid #e2e8f0 !important;
            }

            .print-table {
                width: 100% !important;
                min-width: 0 !important;
                font-size: 9pt !important;
            }

            .print-table thead { display: table-header-group; }
            .print-table tr { break-inside: avoid; }
        }
    </style>
</head>
<body class="bg-slate-50 text-slate-800 antialiased min-h-screen">
    <main class="print-container w-full max-w-6xl mx-auto p-4 sm:p-6 lg:p-8">
        
        <!-- Navbar -->
        <div class="mb-6 no-print">
            @include('navbar')
        </div>

        <!-- Header Halaman & Tombol Cetak -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
            <div>
                <p class="print-only text-xs font-bold uppercase tracking-wider text-pink-600 mb-1">Ara Book Store</p>
                <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Riwayat Transaksi</h1>
                <p class="text-sm text-slate-500 mt-1">Daftar transaksi dan total pendapatan yang tercatat.</p>
                <p class="print-only text-xs text-slate-500 mt-1.5">Dicetak pada {{ now()->timezone('Asia/Jakarta')->format('d-m-Y H:i') }} WIB</p>
            </div>

            <button type="button" onclick="window.print()"
                    class="no-print w-full sm:w-auto inline-flex items-center justify-center gap-2 bg-pink-600 hover:bg-pink-700 text-white font-medium text-sm py-2.5 px-4 rounded-xl shadow-sm shadow-pink-600/20 transition-all duration-200">
                <span class="material-icons text-[18px]">print</span>
                Cetak Laporan
            </button>
        </div>

        <!-- Kartu Ringkasan -->
        @if ($transactions->isNotEmpty())
            @php
                $totalTransaksi = $transactions->count();
                $totalItemTerjual = $transactions->sum(fn($t) => $t->details->sum('quantity'));
                $totalPendapatan = $transactions->sum('total_harga');
            @endphp
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
                <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-5 flex items-center gap-4">
                    <div class="w-11 h-11 rounded-xl bg-pink-50 text-pink-600 flex items-center justify-center shrink-0">
                        <span class="material-icons text-[22px]">receipt_long</span>
                    </div>
                    <div>
                        <p class="text-xs font-medium uppercase tracking-wider text-slate-500">Total Transaksi</p>
                        <p class="text-xl font-bold text-slate-900 mt-0.5">{{ number_format($totalTransaksi, 0, ',', '.') }}</p>
                    </div>
                </div>

                <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-5 flex items-center gap-4">
                    <div class="w-11 h-11 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center shrink-0">
                        <span class="material-icons text-[22px]">menu_book</span>
                    </div>
                    <div>
                        <p class="text-xs font-medium uppercase tracking-wider text-slate-500">Item Terjual</p>
                        <p class="text-xl font-bold text-slate-900 mt-0.5">{{ number_format($totalItemTerjual, 0, ',', '.') }} pcs</p>
                    </div>
                </div>

                <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-5 flex items-center gap-4">
                    <div class="w-11 h-11 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0">
                        <span class="material-icons text-[22px]">payments</span>
                    </div>
                    <div>
                        <p class="text-xs font-medium uppercase tracking-wider text-slate-500">Total Pendapatan</p>
                        <p class="text-xl font-bold text-slate-900 mt-0.5">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</p>
                    </div>
                </div>
            </div>
        @endif

        <!-- Tabel Riwayat -->
        <section class="print-card bg-white rounded-2xl shadow-sm border border-slate-200/80 overflow-hidden">
            @if ($transactions->isEmpty())
                <div class="py-14 px-6 text-center">
                    <div class="w-14 h-14 rounded-2xl bg-slate-100 text-slate-400 flex items-center justify-center mx-auto mb-3">
                        <span class="material-icons text-3xl">receipt_long</span>
                    </div>
                    <p class="font-semibold text-slate-700">Belum ada transaksi</p>
                    <p class="mt-1 text-sm text-slate-500 mb-5">Transaksi yang berhasil disimpan akan muncul di sini.</p>
                    <a href="{{ route('transactions.index') }}" class="no-print inline-flex items-center gap-1.5 text-sm font-medium text-pink-600 hover:text-pink-700 bg-pink-50 hover:bg-pink-100 px-4 py-2 rounded-xl transition-colors">
                        <span class="material-icons text-[18px]">add_shopping_cart</span>
                        Buat Transaksi Baru
                    </a>
                </div>
            @else
                <div class="print-table-wrapper overflow-x-auto">
                    <table class="print-table w-full min-w-[720px] border-collapse text-sm">
                        <thead>
                            <tr class="bg-slate-50/80 border-b border-slate-200 text-xs font-semibold uppercase tracking-wider text-slate-500">
                                <th class="py-3.5 px-5 text-left">Waktu Transaksi</th>
                                <th class="py-3.5 px-5 text-left">Nomor Nota</th>
                                <th class="py-3.5 px-5 text-left">Daftar Item &amp; Kuantitas</th>
                                <th class="py-3.5 px-5 text-right">Total Pendapatan</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach ($transactions as $transaction)
                                <tr class="hover:bg-slate-50/80 transition-colors duration-150">
                                    <td class="whitespace-nowrap py-4 px-5 text-slate-600 align-top">
                                        <div class="font-medium text-slate-800">{{ $transaction->created_at->timezone('Asia/Jakarta')->format('d M Y') }}</div>
                                        <div class="text-xs text-slate-500 mt-0.5">{{ $transaction->created_at->timezone('Asia/Jakarta')->format('H:i') }} WIB</div>
                                    </td>
                                    <td class="whitespace-nowrap py-4 px-5 align-top">
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-mono font-semibold bg-pink-50 text-pink-700 border border-pink-100">
                                            {{ $transaction->nomor_nota }}
                                        </span>
                                    </td>
                                    <td class="py-4 px-5 text-slate-600 align-top">
                                        <ul class="space-y-1.5">
                                            @foreach ($transaction->details as $detail)
                                                <li class="flex flex-wrap items-center gap-x-2 gap-y-0.5">
                                                    <span class="font-medium text-slate-900">{{ $detail->product?->nama_produk ?? 'Produk dihapus' }}</span>
                                                    <span class="inline-flex items-center px-2 py-0.5 rounded-md text-xs font-medium bg-slate-100 text-slate-600">
                                                        {{ $detail->quantity }} × Rp {{ number_format($detail->harga_satuan, 0, ',', '.') }}
                                                    </span>
                                                </li>
                                            @endforeach
                                        </ul>
                                    </td>
                                    <td class="whitespace-nowrap py-4 px-5 text-right font-bold text-slate-900 align-top">
                                        Rp {{ number_format($transaction->total_harga, 0, ',', '.') }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr class="bg-slate-50/80 border-t border-slate-200">
                                <td colspan="3" class="py-3.5 px-5 text-right text-xs font-semibold uppercase tracking-wider text-slate-500">
                                    Grand Total Pendapatan
                                </td>
                                <td class="whitespace-nowrap py-3.5 px-5 text-right text-base font-bold text-pink-600">
                                    Rp {{ number_format($totalPendapatan, 0, ',', '.') }}
                                </td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            @endif
        </section>
    </main>
</body>
</html>