<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SalesTransaction extends Model
{
    protected $table = 'pesanan_penjualan';

    protected $fillable = [
        'customer_id',
        'user_id',
        'tanggal_pesanan',
        'total',
        'status',
        'catatan',
        'kode_transaksi',
        'jenis_pelanggan',
        'nama_pelanggan',
        'metode_pembayaran',
        'jumlah_bayar',
        'uang_kembalian',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_pesanan' => 'datetime',
            'total' => 'decimal:2',
            'jumlah_bayar' => 'decimal:2',
            'uang_kembalian' => 'decimal:2',
        ];
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(CustomerProfile::class, 'customer_id');
    }

    public function cashier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function items(): HasMany
    {
        return $this->hasMany(SalesTransactionItem::class, 'sales_order_id');
    }
}
