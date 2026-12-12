<?php

namespace Tests\Feature;

use App\Models\CustomerProfile;
use App\Models\Product;
use App\Models\SalesTransaction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CashierSalesTest extends TestCase
{
    use RefreshDatabase;

    public function test_cashier_can_complete_general_customer_sale_and_print_receipt(): void
    {
        $cashier = User::factory()->create(['role' => 'kasir']);
        $firstProduct = $this->createProduct('POS-001', 'Piring Keramik', '1250.50', 10);
        $secondProduct = $this->createProduct('POS-002', 'Gelas Kaca', '10.25', 8);

        $response = $this->actingAs($cashier)->post(route('kasir.pos.store'), [
            'customer_type' => 'umum',
            'items' => [
                ['product_id' => $firstProduct->id, 'quantity' => 2],
                ['product_id' => $secondProduct->id, 'quantity' => 3],
            ],
            'payment_method' => 'tunai',
            'amount_paid' => '2600',
        ]);

        $transaction = SalesTransaction::query()->firstOrFail();
        $response->assertRedirect(route('kasir.transaksi.show', $transaction));
        $response->assertSessionHas('success');

        $this->assertMatchesRegularExpression('/^TRX-\d{8}-\d{6}$/', $transaction->kode_transaksi);
        $this->assertSame('umum', $transaction->jenis_pelanggan);
        $this->assertSame('Pembeli Umum', $transaction->nama_pelanggan);
        $this->assertSame('2531.75', $transaction->total);
        $this->assertSame('2600.00', $transaction->jumlah_bayar);
        $this->assertSame('68.25', $transaction->uang_kembalian);
        $this->assertSame(8, (int) $firstProduct->fresh()->stok);
        $this->assertSame(5, (int) $secondProduct->fresh()->stok);

        $this->assertDatabaseHas('detail_penjualan', [
            'sales_order_id' => $transaction->id,
            'produk_id' => $firstProduct->id,
            'kode_produk' => 'POS-001',
            'nama_produk' => 'Piring Keramik',
            'jumlah' => 2,
            'harga' => '1250.50',
            'subtotal' => '2501.00',
        ]);
        $this->assertDatabaseCount('pergerakan_stok', 2);

        $this->actingAs($cashier)
            ->get(route('kasir.transaksi.show', $transaction))
            ->assertOk()
            ->assertSee($transaction->kode_transaksi)
            ->assertSee('Piring Keramik')
            ->assertSee('POS-001')
            ->assertSee('Rp 2.531,75')
            ->assertSee('Rp 2.600,00')
            ->assertSee('Rp 68,25')
            ->assertSee('Cetak struk')
            ->assertDontSee('Gelas Kaca Set 6');
    }

    public function test_cashier_can_search_products_by_code_or_name_on_pos_form(): void
    {
        $cashier = User::factory()->create(['role' => 'kasir']);
        $product = $this->createProduct('POS-007', 'Piring Motif Bunga', '7500', 4);

        $this->actingAs($cashier)
            ->get(route('kasir.pos.create'))
            ->assertSee('data-product-search', false)
            ->assertSee('list="product-search-options"', false)
            ->assertSee('value="'.$product->sku.'"', false)
            ->assertSee('value="'.$product->nama.'"', false);
    }

    public function test_cashier_can_record_member_customer_and_non_cash_payment(): void
    {
        $cashier = User::factory()->create(['role' => 'kasir']);
        $member = User::factory()->create([
            'name' => 'Rina Member',
            'role' => 'customer_member',
        ]);
        $profile = CustomerProfile::query()->create([
            'user_id' => $member->id,
            'nama' => 'Rina Member',
            'status' => 'aktif',
        ]);
        $product = $this->createProduct('POS-003', 'Teko Kaca', '15000', 4);

        $response = $this->actingAs($cashier)->post(route('kasir.pos.store'), [
            'customer_type' => 'member',
            'customer_id' => $profile->id,
            'items' => [
                ['product_id' => $product->id, 'quantity' => 2],
            ],
            'payment_method' => 'qris',
            'amount_paid' => '30000',
        ]);

        $transaction = SalesTransaction::query()->firstOrFail();
        $response->assertRedirect(route('kasir.transaksi.show', $transaction));
        $this->assertSame($profile->id, $transaction->customer_id);
        $this->assertSame('member', $transaction->jenis_pelanggan);
        $this->assertSame('Rina Member', $transaction->nama_pelanggan);
        $this->assertSame('0.00', $transaction->uang_kembalian);
        $this->assertSame(2, (int) $product->fresh()->stok);

        $this->actingAs($cashier)
            ->get(route('kasir.transaksi.show', $transaction))
            ->assertSee('QRIS (Simulasi)')
            ->assertSee('Rp 30.000,00')
            ->assertSee('Teko Kaca');
    }

    public function test_cashier_can_sell_a_promo_product(): void
    {
        $cashier = User::factory()->create(['role' => 'kasir']);
        $product = $this->createProduct('POS-006', 'Gelas Promo', '5000', 3, 'promo');

        $response = $this->actingAs($cashier)->post(route('kasir.pos.store'), [
            'customer_type' => 'umum',
            'items' => [['product_id' => $product->id, 'quantity' => 1]],
            'payment_method' => 'tunai',
            'amount_paid' => '5000',
        ]);

        $response->assertRedirect(route('kasir.transaksi.show', SalesTransaction::query()->firstOrFail()));
        $this->assertSame(2, (int) $product->fresh()->stok);
    }

    public function test_cashier_cannot_complete_sale_with_insufficient_payment_or_stock(): void
    {
        $cashier = User::factory()->create(['role' => 'kasir']);
        $product = $this->createProduct('POS-004', 'Mangkuk Saji', '12500', 2);

        $this->actingAs($cashier)
            ->from(route('kasir.pos.create'))
            ->post(route('kasir.pos.store'), [
                'customer_type' => 'umum',
                'items' => [['product_id' => $product->id, 'quantity' => 2]],
                'payment_method' => 'tunai',
                'amount_paid' => '20000',
            ])
            ->assertRedirect(route('kasir.pos.create'))
            ->assertSessionHasErrors('amount_paid');

        $this->assertDatabaseCount('pesanan_penjualan', 0);
        $this->assertSame(2, (int) $product->fresh()->stok);

        $this->actingAs($cashier)
            ->from(route('kasir.pos.create'))
            ->post(route('kasir.pos.store'), [
                'customer_type' => 'umum',
                'items' => [['product_id' => $product->id, 'quantity' => 3]],
                'payment_method' => 'tunai',
                'amount_paid' => '50000',
            ])
            ->assertRedirect(route('kasir.pos.create'))
            ->assertSessionHasErrors('items');

        $this->assertDatabaseCount('pesanan_penjualan', 0);
        $this->assertSame(2, (int) $product->fresh()->stok);
    }

    public function test_non_cashier_cannot_create_a_pos_transaction(): void
    {
        $product = $this->createProduct('POS-005', 'Piring Saji', '9000', 5);
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->post(route('kasir.pos.store'), [
                'customer_type' => 'umum',
                'items' => [['product_id' => $product->id, 'quantity' => 1]],
                'payment_method' => 'tunai',
                'amount_paid' => '9000',
            ])
            ->assertRedirect(route('login'));

        $this->assertDatabaseCount('pesanan_penjualan', 0);
        $this->assertSame(5, (int) $product->fresh()->stok);
    }

    private function createProduct(string $sku, string $name, string $price, int $stock, string $status = 'aktif'): Product
    {
        return Product::query()->create([
            'sku' => $sku,
            'nama' => $name,
            'harga_beli' => '0.00',
            'harga_jual' => $price,
            'stok' => $stock,
            'stok_minimum' => 1,
            'satuan' => 'pcs',
            'status' => $status,
        ]);
    }
}
