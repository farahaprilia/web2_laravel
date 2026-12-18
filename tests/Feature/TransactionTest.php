<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TransactionTest extends TestCase
{
    use RefreshDatabase;

    public function test_transaction_reduces_product_stock_and_appears_in_history(): void
    {
        $this->actingAs(User::factory()->create());
        $product = Product::create([
            'nama_produk' => 'Mawar',
            'stok' => 5,
            'harga' => 12000,
            'deskripsi' => 'Bunga segar',
        ]);

        $response = $this->post(route('transactions.store'), [
            'product_id' => $product->id,
            'quantity' => 2,
        ]);

        $response->assertRedirect(route('transactions.index'))
            ->assertSessionHas('success', 'Transaksi berhasil disimpan');
        $this->assertSame(3, (int) $product->fresh()->stok);
        $this->assertDatabaseHas('transactions', ['total_harga' => 24000]);
        $this->assertDatabaseHas('transaction_details', [
            'product_id' => $product->id,
            'quantity' => 2,
            'harga_satuan' => 12000,
            'subtotal' => 24000,
        ]);

        $this->get(route('transactions.history'))
            ->assertOk()
            ->assertSee('Mawar')
            ->assertSee('Rp 24.000');
    }

    public function test_transaction_is_rejected_when_quantity_exceeds_stock(): void
    {
        $this->actingAs(User::factory()->create());
        $product = Product::create([
            'nama_produk' => 'Tulip',
            'stok' => 1,
            'harga' => 15000,
            'deskripsi' => 'Bunga',
        ]);

        $this->from(route('transactions.index'))
            ->post(route('transactions.store'), [
                'product_id' => $product->id,
                'quantity' => 2,
            ])
            ->assertRedirect(route('transactions.index'))
            ->assertSessionHasErrors(['quantity_error' => 'Stok tidak mencukupi']);

        $this->assertSame(1, (int) $product->fresh()->stok);
        $this->assertDatabaseCount('transactions', 0);
    }

    public function test_products_pdf_download_is_available_to_authenticated_users(): void
    {
        $this->actingAs(User::factory()->create());
        Product::create([
            'nama_produk' => 'Anggrek',
            'stok' => 3,
            'harga' => 25000,
            'deskripsi' => 'Bunga ungu',
        ]);

        $this->get(route('products.pdf'))
            ->assertOk()
            ->assertHeader('content-type', 'application/pdf')
            ->assertHeader('content-disposition', 'attachment; filename=laporan-data-produk.pdf');
    }

    public function test_products_and_history_pages_offer_browser_printing(): void
    {
        $this->actingAs(User::factory()->create());
        $product = Product::create([
            'nama_produk' => 'Melati',
            'stok' => 4,
            'harga' => 10000,
            'deskripsi' => 'Bunga putih',
        ]);
        $transaction = Transaction::create([
            'nomor_nota' => 'TRX-PRINT-001',
            'total_harga' => 10000,
        ]);
        $transaction->details()->create([
            'product_id' => $product->id,
            'quantity' => 1,
            'harga_satuan' => 10000,
            'subtotal' => 10000,
        ]);

        $this->get(route('products.index'))
            ->assertOk()
            ->assertSee('Cetak')
            ->assertSee('onclick="window.print()"', false)
            ->assertSee('Melati')
            ->assertDontSee('Export PDF');

        $this->get(route('transactions.history'))
            ->assertOk()
            ->assertSee('Cetak')
            ->assertSee('onclick="window.print()"', false)
            ->assertSee('TRX-PRINT-001')
            ->assertSee('Melati');
    }
}
