<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('pesanan_penjualan', function (Blueprint $table) {
            $table->string('kode_transaksi', 40)->nullable()->unique();
            $table->string('jenis_pelanggan', 20)->default('umum');
            $table->string('nama_pelanggan', 150)->default('Pembeli Umum');
            $table->string('metode_pembayaran', 30)->nullable();
            $table->decimal('jumlah_bayar', 15, 2)->default(0);
            $table->decimal('uang_kembalian', 15, 2)->default(0);
        });

        Schema::table('detail_penjualan', function (Blueprint $table) {
            $table->string('kode_produk', 50)->nullable();
            $table->string('nama_produk', 150)->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pesanan_penjualan', function (Blueprint $table) {
            $table->dropUnique(['kode_transaksi']);
            $table->dropColumn([
                'kode_transaksi',
                'jenis_pelanggan',
                'nama_pelanggan',
                'metode_pembayaran',
                'jumlah_bayar',
                'uang_kembalian',
            ]);
        });

        Schema::table('detail_penjualan', function (Blueprint $table) {
            $table->dropColumn(['kode_produk', 'nama_produk']);
        });
    }
};
