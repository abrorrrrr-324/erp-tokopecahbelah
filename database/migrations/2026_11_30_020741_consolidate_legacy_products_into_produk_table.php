<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('produk', function (Blueprint $table): void {
            if (! Schema::hasColumn('produk', 'photo')) {
                $table->string('photo')->nullable();
            }

            if (! Schema::hasColumn('produk', 'created_by')) {
                $table->foreignId('created_by')
                    ->nullable()
                    ->constrained('users')
                    ->nullOnDelete();
            }
        });

        if (Schema::hasTable('products')) {
            foreach (DB::table('products')->orderBy('id')->get() as $legacyProduct) {
                $name = trim((string) $legacyProduct->name);
                $categoryName = trim((string) $legacyProduct->category);
                $sku = trim((string) ($legacyProduct->sku ?? ''));

                if ($name === '' || mb_strlen($name) > 150) {
                    throw new RuntimeException("Produk lama {$legacyProduct->id} memiliki nama yang tidak valid.");
                }

                if ($categoryName === '' || mb_strlen($categoryName) > 100) {
                    throw new RuntimeException("Produk lama {$legacyProduct->id} memiliki kategori yang tidak valid.");
                }

                if ($sku === '') {
                    $sku = 'LEGACY-'.$legacyProduct->id;
                }

                if (mb_strlen($sku) > 50) {
                    throw new RuntimeException("Produk lama {$legacyProduct->id} memiliki SKU yang terlalu panjang.");
                }

                $categoryId = $this->categoryId($categoryName);
                $legacyStatus = mb_strtolower(trim((string) $legacyProduct->status));
                $status = match ($legacyStatus) {
                    'promo' => 'promo',
                    'nonaktif', 'tidak aktif' => 'nonaktif',
                    default => 'aktif',
                };

                DB::table('produk')->insert([
                    'supplier_id' => null,
                    'sku' => $sku,
                    'nama' => $name,
                    'deskripsi' => $legacyProduct->description,
                    'harga_beli' => $legacyProduct->buy_price,
                    'harga_jual' => $legacyProduct->price,
                    'satuan' => $legacyProduct->unit ?: 'pcs',
                    'stok' => $legacyProduct->stock,
                    'stok_minimum' => $legacyProduct->minimum_stock,
                    'status' => $status,
                    'category_id' => $categoryId,
                    'created_by' => $legacyProduct->created_by,
                    'photo' => $legacyProduct->photo ?? null,
                    'created_at' => $legacyProduct->created_at,
                    'updated_at' => $legacyProduct->updated_at,
                ]);
            }

            Schema::drop('products');
        }
    }

    public function down(): void
    {
        if (! Schema::hasTable('products')) {
            Schema::create('products', function (Blueprint $table): void {
                $table->id();
                $table->string('sku')->nullable();
                $table->string('name');
                $table->text('description')->nullable();
                $table->string('category');
                $table->integer('buy_price')->default(0);
                $table->integer('price')->default(0);
                $table->string('unit')->default('pcs');
                $table->integer('stock')->default(0);
                $table->integer('minimum_stock')->default(0);
                $table->string('status')->default('Aktif');
                $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
                $table->string('photo')->nullable();
                $table->timestamps();
            });
        }

        foreach (DB::table('produk')->whereNull('supplier_id')->orderBy('id')->get() as $product) {
            $categoryName = $product->category_id
                ? DB::table('kategori_produk')->where('id', $product->category_id)->value('nama')
                : 'Umum';

            DB::table('products')->insert([
                'sku' => $product->sku,
                'name' => $product->nama,
                'description' => $product->deskripsi,
                'category' => $categoryName ?? 'Umum',
                'buy_price' => $product->harga_beli,
                'price' => $product->harga_jual,
                'unit' => $product->satuan,
                'stock' => $product->stok,
                'minimum_stock' => $product->stok_minimum,
                'status' => $product->status,
                'created_by' => $product->created_by,
                'photo' => $product->photo,
                'created_at' => $product->created_at,
                'updated_at' => $product->updated_at,
            ]);
        }

        if (Schema::hasColumn('produk', 'created_by')) {
            Schema::table('produk', function (Blueprint $table): void {
                $table->dropConstrainedForeignId('created_by');
            });
        }

        if (Schema::hasColumn('produk', 'photo')) {
            Schema::table('produk', function (Blueprint $table): void {
                $table->dropColumn('photo');
            });
        }
    }

    private function categoryId(string $name): int
    {
        $category = DB::table('kategori_produk')
            ->whereRaw('LOWER(nama) = ?', [mb_strtolower($name)])
            ->first();

        if ($category) {
            return (int) $category->id;
        }

        return (int) DB::table('kategori_produk')->insertGetId([
            'nama' => $name,
            'status' => 'aktif',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
};
