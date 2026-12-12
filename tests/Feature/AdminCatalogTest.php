<?php

namespace Tests\Feature;

use App\Models\PergerakanStok;
use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\SalesTransaction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminCatalogTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_catalog_page_loads_products_from_database_and_shows_logged_in_user(): void
    {
        $admin = User::factory()->create([
            'name' => 'Admin Toko',
            'email' => 'admin@toko.test',
            'password' => bcrypt('admin123'),
            'role' => 'admin',
        ]);

        Product::create([
            'sku' => 'PRD-TEST-001',
            'name' => 'Kursi Kayu Minimalis',
            'category_id' => $this->categoryId('Furniture'),
            'stock' => 32,
            'price' => 1250000,
            'status' => 'aktif',
            'created_by' => $admin->id,
        ]);

        $this->actingAs($admin)
            ->get(route('admin.katalog'))
            ->assertOk()
            ->assertSee('Kursi Kayu Minimalis')
            ->assertSee('Admin Toko')
            ->assertSee('Master Katalog');
    }

    public function test_admin_can_create_product_with_photo(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
        ]);

        Storage::fake('public');

        $file = UploadedFile::fake()->image('product.jpg');

        $this->actingAs($admin)
            ->post(route('admin.katalog.store'), [
                'name' => 'Lampu Led',
                'category' => 'Elektronik',
                'stock' => 15,
                'price' => 200000,
                'status' => 'promo',
                'photo' => $file,
            ])
            ->assertRedirect(route('admin.katalog'))
            ->assertSessionHas('success', 'Produk berhasil ditambahkan.');

        $category = ProductCategory::query()->where('nama', 'Elektronik')->firstOrFail();

        $this->assertDatabaseHas('produk', [
            'nama' => 'Lampu Led',
            'category_id' => $category->id,
            'status' => 'promo',
        ]);

        $product = Product::query()->where('nama', 'Lampu Led')->firstOrFail();
        $this->assertNotNull($product->photo);
        Storage::disk('public')->assertExists($product->photo);
    }

    public function test_admin_can_update_product_and_its_category(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $product = Product::query()->create([
            'sku' => 'PRD-TEST-002',
            'name' => 'Lampu Lama',
            'category_id' => $this->categoryId('Elektronik'),
            'stock' => 5,
            'price' => 10000,
            'status' => 'aktif',
            'created_by' => $admin->id,
        ]);
        $newCategoryId = $this->categoryId('Peralatan');

        $this->actingAs($admin)
            ->put(route('admin.katalog.update', $product), [
                'sku' => $product->sku,
                'name' => 'Lampu Baru',
                'category' => 'Peralatan',
                'stock' => 12,
                'price' => 25000,
                'buy_price' => 15000,
                'unit' => 'pcs',
                'minimum_stock' => 3,
                'status' => 'promo',
            ])
            ->assertRedirect(route('admin.katalog'))
            ->assertSessionHas('success', 'Produk berhasil diperbarui.');

        $this->assertDatabaseHas('produk', [
            'id' => $product->id,
            'nama' => 'Lampu Baru',
            'category_id' => $newCategoryId,
            'stok' => 12,
            'harga_jual' => 25000,
            'harga_beli' => 15000,
            'status' => 'promo',
        ]);
    }

    public function test_admin_can_delete_a_product_without_inventory_history(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        Storage::fake('public');
        Storage::disk('public')->put('products/lampu.jpg', 'photo');

        $product = Product::query()->create([
            'sku' => 'PRD-TEST-003',
            'name' => 'Lampu Hapus',
            'category_id' => $this->categoryId('Elektronik'),
            'stock' => 1,
            'price' => 10000,
            'photo' => 'products/lampu.jpg',
            'created_by' => $admin->id,
        ]);

        $this->actingAs($admin)
            ->delete(route('admin.katalog.destroy', $product))
            ->assertRedirect(route('admin.katalog'))
            ->assertSessionHas('success', 'Produk berhasil dihapus.');

        $this->assertDatabaseMissing('produk', ['id' => $product->id]);
        Storage::disk('public')->assertMissing('products/lampu.jpg');
    }

    public function test_admin_cannot_delete_a_product_with_inventory_history(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $product = Product::query()->create([
            'sku' => 'PRD-TEST-008',
            'name' => 'Lampu Berhistori',
            'category_id' => $this->categoryId('Elektronik'),
            'stock' => 1,
            'price' => 10000,
        ]);
        PergerakanStok::query()->create([
            'produk_id' => $product->id,
            'jenis' => 'masuk',
            'jumlah' => 1,
            'user_id' => $admin->id,
        ]);

        $this->actingAs($admin)
            ->delete(route('admin.katalog.destroy', $product))
            ->assertRedirect(route('admin.katalog'))
            ->assertSessionHas('error', 'Produk yang sudah memiliki riwayat transaksi atau stok tidak dapat dihapus.');

        $this->assertDatabaseHas('produk', ['id' => $product->id]);
    }

    public function test_admin_stock_page_uses_product_and_inventory_data(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $safeProduct = Product::create([
            'sku' => 'STK-SAFE-001',
            'name' => 'Meja Aman',
            'stock' => 20,
            'minimum_stock' => 5,
            'price' => 500000,
            'status' => 'aktif',
            'created_by' => $admin->id,
        ]);

        Product::create([
            'sku' => 'STK-LOW-001',
            'name' => 'Lampu Menipis',
            'stock' => 3,
            'minimum_stock' => 5,
            'price' => 100000,
            'status' => 'aktif',
            'created_by' => $admin->id,
        ]);

        PergerakanStok::query()->create([
            'produk_id' => $safeProduct->id,
            'jenis' => 'keluar',
            'jumlah' => 7,
            'user_id' => $admin->id,
        ]);

        $this->actingAs($admin)
            ->get(route('admin.stok'))
            ->assertOk()
            ->assertSee('Meja Aman')
            ->assertSee('Lampu Menipis')
            ->assertSee('STK-SAFE-001')
            ->assertSee('Aman')
            ->assertSee('Hampir habis')
            ->assertSee('7');

        $this->actingAs($admin)
            ->get(route('admin.stok', ['search' => 'STK-LOW-001']))
            ->assertOk()
            ->assertSee('Lampu Menipis')
            ->assertDontSee('Meja Aman');
    }

    public function test_admin_can_view_and_print_monthly_and_yearly_sales_reports(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        SalesTransaction::query()->create([
            'user_id' => $admin->id,
            'kode_transaksi' => 'TRX-REPORT-001',
            'tanggal_pesanan' => '2026-12-05 10:00:00',
            'nama_pelanggan' => 'Pelanggan Bulanan',
            'total' => 250000,
            'status' => 'selesai',
            'metode_pembayaran' => 'tunai',
        ]);
        SalesTransaction::query()->create([
            'user_id' => $admin->id,
            'kode_transaksi' => 'TRX-REPORT-002',
            'tanggal_pesanan' => '2026-03-05 10:00:00',
            'nama_pelanggan' => 'Pelanggan Tahunan',
            'total' => 750000,
            'status' => 'selesai',
            'metode_pembayaran' => 'qris',
        ]);

        $this->actingAs($admin)
            ->get(route('admin.laporan', ['period' => 'month', 'month' => '2026-12']))
            ->assertOk()
            ->assertSee('Desember 2026')
            ->assertSee('TRX-REPORT-001')
            ->assertDontSee('TRX-REPORT-002');

        $this->actingAs($admin)
            ->get(route('admin.laporan', ['period' => 'year', 'year' => '2026']))
            ->assertOk()
            ->assertSee('Tahun 2026')
            ->assertSee('TRX-REPORT-001')
            ->assertSee('TRX-REPORT-002');

        $this->actingAs($admin)
            ->get(route('admin.laporan.print', ['period' => 'month', 'month' => '2026-12']))
            ->assertOk()
            ->assertSee('Cetak / Simpan PDF')
            ->assertSee('TRX-REPORT-001');
    }

    public function test_admin_sales_transactions_match_cashier_sales_data(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $cashier = User::factory()->create(['role' => 'kasir', 'name' => 'Kasir Test']);

        $transaction = SalesTransaction::query()->create([
            'user_id' => $cashier->id,
            'kode_transaksi' => 'TRX-ADMIN-CASHIER-001',
            'tanggal_pesanan' => now()->startOfDay(),
            'nama_pelanggan' => 'Pembeli Admin',
            'total' => 175000,
            'status' => 'selesai',
            'metode_pembayaran' => 'tunai',
            'jumlah_bayar' => 200000,
            'uang_kembalian' => 25000,
        ]);

        $this->actingAs($admin)
            ->get(route('admin.transaksi'))
            ->assertOk()
            ->assertSee('TRX-ADMIN-CASHIER-001')
            ->assertSee('Pembeli Admin')
            ->assertSee('Kasir Test');

        $this->actingAs($admin)
            ->get(route('admin.transaksi', ['search' => 'Pembeli Admin']))
            ->assertOk()
            ->assertSee('TRX-ADMIN-CASHIER-001');

        $this->actingAs($admin)
            ->get(route('admin.transaksi.show', $transaction))
            ->assertOk()
            ->assertSee('TRX-ADMIN-CASHIER-001')
            ->assertSee('Cetak struk');
    }

    public function test_admin_can_manage_cashiers_and_supplier_details(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->post(route('admin.kasir.store'), [
                'name' => 'Kasir Baru',
                'email' => 'kasir.baru@toko.test',
                'password' => 'password123',
                'password_confirmation' => 'password123',
            ])
            ->assertRedirect(route('admin.kasir'))
            ->assertSessionHas('success', 'Kasir berhasil ditambahkan.');

        $cashier = User::query()->where('email', 'kasir.baru@toko.test')->firstOrFail();
        $this->assertSame('kasir', $cashier->role);

        $this->actingAs($admin)
            ->get(route('admin.kasir.show', $cashier))
            ->assertOk()
            ->assertSee('Kasir Baru');

        $this->actingAs($admin)
            ->put(route('admin.kasir.update', $cashier), [
                'name' => 'Kasir Diperbarui',
                'email' => 'kasir.baru@toko.test',
            ])
            ->assertRedirect(route('admin.kasir'))
            ->assertSessionHas('success', 'Data kasir berhasil diperbarui.');

        $this->assertSame('Kasir Diperbarui', $cashier->fresh()->name);

        $this->actingAs($admin)
            ->post(route('admin.supplier.store'), [
                'name' => 'Supplier Lengkap',
                'email' => 'supplier.lengkap@toko.test',
                'password' => 'password123',
                'password_confirmation' => 'password123',
                'kontak_person' => 'Budi',
                'telepon' => '081234567890',
                'alamat' => 'Jl. Industri No. 10',
                'deskripsi' => 'Menyediakan furnitur dan peralatan dapur',
            ])
            ->assertRedirect(route('admin.supplier'))
            ->assertSessionHas('success', 'Supplier berhasil ditambahkan.');

        $supplier = User::query()->where('email', 'supplier.lengkap@toko.test')->firstOrFail();
        $this->assertDatabaseHas('supplier', [
            'user_id' => $supplier->id,
            'kontak_person' => 'Budi',
            'telepon' => '081234567890',
            'alamat' => 'Jl. Industri No. 10',
            'deskripsi' => 'Menyediakan furnitur dan peralatan dapur',
        ]);

        $this->actingAs($admin)
            ->get(route('admin.supplier.show', $supplier))
            ->assertOk()
            ->assertSee('Menyediakan furnitur dan peralatan dapur')
            ->assertSee('Jl. Industri No. 10');

        $this->actingAs($admin)
            ->delete(route('admin.kasir.destroy', $cashier))
            ->assertRedirect(route('admin.kasir'))
            ->assertSessionHas('success', 'Kasir berhasil dihapus.');

        $this->assertModelMissing($cashier);
    }

    public function test_gudang_and_customer_can_view_catalog_pages(): void
    {
        Product::create([
            'sku' => 'PRD-TEST-004',
            'name' => 'Lemari Minimalis',
            'category_id' => $this->categoryId('Furniture'),
            'stock' => 12,
            'price' => 2450000,
            'status' => 'aktif',
            'created_by' => User::factory()->create(['role' => 'admin'])->id,
        ]);

        $gudang = User::factory()->create([
            'name' => 'Kepala Gudang',
            'email' => 'gudang@toko.test',
            'role' => 'kepala_gudang',
        ]);

        $customer = User::factory()->create([
            'name' => 'Customer',
            'email' => 'customer@toko.test',
            'role' => 'customer_member',
        ]);

        $this->actingAs($gudang)
            ->get(route('gudang.katalog'))
            ->assertOk()
            ->assertSee('Lemari Minimalis')
            ->assertSee('Katalog Barang');

        $this->actingAs($customer)
            ->get(route('customer.katalog'))
            ->assertOk()
            ->assertSee('Lemari Minimalis')
            ->assertSee('Katalog Barang');
    }

    public function test_warehouse_stock_list_can_search_and_filter_products(): void
    {
        $warehouseUser = User::factory()->create(['role' => 'kepala_gudang']);
        $glassCategoryId = $this->categoryId('Gelas');
        $plateCategoryId = $this->categoryId('Piring');

        Product::query()->create([
            'sku' => 'STOCK-LOW-001',
            'name' => 'Vas Bening',
            'category_id' => $glassCategoryId,
            'stock' => 3,
            'minimum_stock' => 5,
            'price' => 10000,
            'status' => 'aktif',
        ]);
        Product::query()->create([
            'sku' => 'STOCK-LOW-002',
            'name' => 'Vas Piring',
            'category_id' => $plateCategoryId,
            'stock' => 3,
            'minimum_stock' => 5,
            'price' => 10000,
            'status' => 'aktif',
        ]);
        Product::query()->create([
            'sku' => 'STOCK-EMPTY-001',
            'name' => 'Vas Habis',
            'category_id' => $glassCategoryId,
            'stock' => 0,
            'minimum_stock' => 5,
            'price' => 10000,
            'status' => 'aktif',
        ]);
        Product::query()->create([
            'sku' => 'STOCK-SAFE-001',
            'name' => 'Vas Aman',
            'category_id' => $glassCategoryId,
            'stock' => 10,
            'minimum_stock' => 5,
            'price' => 10000,
            'status' => 'aktif',
        ]);

        $this->actingAs($warehouseUser)
            ->get(route('gudang.cek-stok', [
                'search' => 'Vas',
                'category_id' => $glassCategoryId,
                'stock_status' => 'menipis',
            ]))
            ->assertOk()
            ->assertSee('Vas Bening')
            ->assertDontSee('Vas Piring')
            ->assertDontSee('Vas Habis')
            ->assertDontSee('Vas Aman');

        $this->actingAs($warehouseUser)
            ->get(route('gudang.cek-stok', ['stock_status' => 'habis']))
            ->assertSee('Vas Habis')
            ->assertDontSee('Vas Bening');

        $this->actingAs($warehouseUser)
            ->get(route('gudang.cek-stok', ['stock_status' => 'aman']))
            ->assertSee('Vas Aman')
            ->assertDontSee('Vas Habis');
    }

    public function test_admin_catalog_confirmation_messages_use_logout_style_copy(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
        ]);

        $product = Product::create([
            'sku' => 'PRD-TEST-005',
            'name' => 'Kursi Kayu Minimalis',
            'category_id' => $this->categoryId('Furniture'),
            'stock' => 32,
            'price' => 1250000,
            'status' => 'aktif',
            'created_by' => $admin->id,
        ]);

        $this->actingAs($admin)
            ->get(route('admin.katalog'))
            ->assertOk()
            ->assertSee('Apakah anda yakin ingin menghapus produk Kursi Kayu Minimalis?');

        $this->actingAs($admin)
            ->get(route('admin.katalog.edit', $product))
            ->assertOk()
            ->assertSee('Apakah anda yakin ingin mengubah data produk ini?');
    }

    public function test_admin_can_search_products_by_name_category_or_status(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
        ]);

        Product::create([
            'sku' => 'PRD-TEST-006',
            'name' => 'Kursi Kayu Minimalis',
            'category_id' => $this->categoryId('Furniture'),
            'stock' => 12,
            'price' => 800000,
            'status' => 'aktif',
            'created_by' => $admin->id,
        ]);

        Product::create([
            'sku' => 'PRD-TEST-007',
            'name' => 'Lemari Kayu Besar',
            'category_id' => $this->categoryId('Furniture'),
            'stock' => 9,
            'price' => 1200000,
            'status' => 'nonaktif',
            'created_by' => $admin->id,
        ]);

        $this->actingAs($admin)
            ->get(route('admin.katalog', ['search' => 'Kursi']))
            ->assertOk()
            ->assertSee('Kursi Kayu Minimalis')
            ->assertDontSee('Lemari Kayu Besar');

        $this->actingAs($admin)
            ->get(route('admin.katalog', ['search' => 'nonaktif']))
            ->assertOk()
            ->assertSee('Lemari Kayu Besar');
    }

    private function categoryId(string $name): int
    {
        return ProductCategory::query()->firstOrCreate(
            ['nama' => $name],
            ['status' => 'aktif'],
        )->id;
    }

    public function test_admin_can_manage_customer_and_supplier_records(): void
    {
        $admin = User::factory()->create([
            'name' => 'Admin Toko',
            'email' => 'admin@toko.test',
            'role' => 'admin',
        ]);

        $this->actingAs($admin)
            ->post(route('admin.customer.store'), [
                'name' => 'Budi Customer',
                'email' => 'budi@customer.test',
                'password' => 'password123',
                'password_confirmation' => 'password123',
            ])
            ->assertRedirect(route('admin.customer'))
            ->assertSessionHas('success', 'Customer berhasil ditambahkan.');

        $this->assertDatabaseHas('users', [
            'name' => 'Budi Customer',
            'email' => 'budi@customer.test',
            'role' => 'customer_member',
        ]);

        $customer = User::query()->where('email', 'budi@customer.test')->firstOrFail();
        $this->assertTrue(Hash::check('password123', $customer->password));
        $this->assertDatabaseHas('pelanggan', [
            'user_id' => $customer->id,
            'nama' => 'Budi Customer',
            'status' => 'aktif',
        ]);

        $this->actingAs($admin)
            ->post(route('admin.supplier.store'), [
                'name' => 'PT Supplier Baru',
                'email' => 'supplier@toko.test',
                'password' => 'supplier123',
                'password_confirmation' => 'supplier123',
            ])
            ->assertRedirect(route('admin.supplier'))
            ->assertSessionHas('success', 'Supplier berhasil ditambahkan.');

        $this->assertDatabaseHas('users', [
            'name' => 'PT Supplier Baru',
            'email' => 'supplier@toko.test',
            'role' => 'supplier',
        ]);
    }

    public function test_admin_update_for_customer_and_supplier_uses_catalog_style_redirects(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
        ]);

        $customer = User::factory()->create([
            'name' => 'Customer Lama',
            'email' => 'lama@customer.test',
            'role' => 'customer_member',
        ]);

        $supplier = User::factory()->create([
            'name' => 'Supplier Lama',
            'email' => 'lama@supplier.test',
            'role' => 'supplier',
        ]);

        $this->actingAs($admin)
            ->put(route('admin.customer.update', $customer), [
                'name' => 'Customer Baru',
                'email' => 'baru@customer.test',
                'password' => 'newpassword123',
                'password_confirmation' => 'newpassword123',
            ])
            ->assertRedirect(route('admin.customer'))
            ->assertSessionHas('success', 'Data customer berhasil diperbarui.');

        $this->assertTrue(Hash::check('newpassword123', $customer->fresh()->password));

        $this->actingAs($admin)
            ->put(route('admin.supplier.update', $supplier), [
                'name' => 'Supplier Baru',
                'email' => 'baru@supplier.test',
                'password' => 'newsupplier123',
                'password_confirmation' => 'newsupplier123',
            ])
            ->assertRedirect(route('admin.supplier'))
            ->assertSessionHas('success', 'Data supplier berhasil diperbarui.');

        $this->assertTrue(Hash::check('newsupplier123', $supplier->fresh()->password));
    }
}
