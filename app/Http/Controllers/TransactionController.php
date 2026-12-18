<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TransactionController extends Controller
{
    public function index()
    {
        $products = Product::query()
            ->where('stok', '>', 0)
            ->orderBy('nama_produk')
            ->get();

        return view('transactions.index', compact('products'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|numeric|integer|min:1',
        ]);

        $quantity = (int) $validated['quantity'];

        return DB::transaction(function () use ($validated, $quantity) {
            $product = Product::query()
                ->lockForUpdate()
                ->findOrFail($validated['product_id']);

            if ((int) $product->stok < $quantity) {
                return back()->withErrors([
                    'quantity_error' => 'Stok tidak mencukupi',
                ]);
            }

            $subtotal = (int) $product->harga * $quantity;
            $transaction = Transaction::create([
                'nomor_nota' => 'TRX' . strtoupper(uniqid()),
                'total_harga' => $subtotal,
            ]);

            $transaction->details()->create([
                'product_id' => $product->id,
                'quantity' => $quantity,
                'harga_satuan' => $product->harga,
                'subtotal' => $subtotal,
            ]);

            $product->decrement('stok', $quantity);

            return redirect()
                ->route('transactions.index')
                ->with('success', 'Transaksi berhasil disimpan');
        });
    }

    public function history()
    {
        $transactions = Transaction::with('details.product')
            ->latest()
            ->get();

        return view('transactions.history', compact('transactions'));
    }
}
