<?php

namespace App\Models;

use Database\Factories\ProductFactory;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Product extends Model
{
    protected $table = 'produk';

    /** @use HasFactory<ProductFactory> */
    use HasFactory;

    protected $fillable = [
        'sku',
        'name',
        'category_id',
        'stock',
        'price',
        'buy_price',
        'description',
        'unit',
        'minimum_stock',
        'photo',
        'status',
        'created_by',
        'nama',
        'deskripsi',
        'harga_jual',
        'harga_beli',
        'stok',
        'satuan',
        'stok_minimum',
    ];

    protected $casts = [
        'stok' => 'integer',
        'harga_jual' => 'integer',
        'harga_beli' => 'integer',
        'stok_minimum' => 'integer',
    ];

    protected function name(): Attribute
    {
        return Attribute::make(
            get: fn (mixed $value, array $attributes): ?string => $attributes['nama'] ?? null,
            set: fn (string $value): array => ['nama' => $value],
        );
    }

    protected function description(): Attribute
    {
        return Attribute::make(
            get: fn (mixed $value, array $attributes): ?string => $attributes['deskripsi'] ?? null,
            set: fn (?string $value): array => ['deskripsi' => $value],
        );
    }

    protected function buyPrice(): Attribute
    {
        return Attribute::make(
            get: fn (mixed $value, array $attributes): int => (int) ($attributes['harga_beli'] ?? 0),
            set: fn (int|string|null $value): array => ['harga_beli' => $value ?? 0],
        );
    }

    protected function price(): Attribute
    {
        return Attribute::make(
            get: fn (mixed $value, array $attributes): int => (int) ($attributes['harga_jual'] ?? 0),
            set: fn (int|string $value): array => ['harga_jual' => $value],
        );
    }

    protected function stock(): Attribute
    {
        return Attribute::make(
            get: fn (mixed $value, array $attributes): int => (int) ($attributes['stok'] ?? 0),
            set: fn (int|string $value): array => ['stok' => $value],
        );
    }

    protected function unit(): Attribute
    {
        return Attribute::make(
            get: fn (mixed $value, array $attributes): ?string => $attributes['satuan'] ?? null,
            set: fn (?string $value): array => ['satuan' => $value ?? 'pcs'],
        );
    }

    protected function minimumStock(): Attribute
    {
        return Attribute::make(
            get: fn (mixed $value, array $attributes): int => (int) ($attributes['stok_minimum'] ?? 0),
            set: fn (int|string|null $value): array => ['stok_minimum' => $value ?? 0],
        );
    }

    protected function category(): Attribute
    {
        return Attribute::get(
            fn (mixed $value, array $attributes): ?string => $this->categoryRecord?->nama,
        );
    }

    public function categoryRecord(): BelongsTo
    {
        return $this->belongsTo(ProductCategory::class, 'category_id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
