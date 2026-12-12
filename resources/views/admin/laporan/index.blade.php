@extends('layouts.dashboard')

@section('title', 'Laporan')
@section('page_kicker', 'Admin')
@section('page_title', 'Laporan dan Analisis')

@section('content')
    <div class="space-y-6">
        <div class="rounded-3xl border border-stone-200 bg-white p-5 shadow-sm sm:p-6">
            <form action="{{ route('admin.laporan') }}" method="GET" class="grid gap-3 sm:grid-cols-2 xl:grid-cols-[12rem_12rem_12rem_auto_auto]">
                <select name="period" class="rounded-xl border border-stone-200 bg-stone-50 px-4 py-3 text-sm font-medium text-stone-800">
                    <option value="month" @selected($period === 'month')>Per Bulan</option>
                    <option value="year" @selected($period === 'year')>Per Tahun</option>
                </select>
                <input type="month" name="month" value="{{ $selectedMonth }}"
                    class="rounded-xl border border-stone-200 bg-stone-50 px-4 py-3 text-sm text-stone-800">
                <input type="number" name="year" value="{{ $selectedYear }}" min="2000" max="{{ now()->year + 1 }}"
                    class="rounded-xl border border-stone-200 bg-stone-50 px-4 py-3 text-sm text-stone-800">
                <button type="submit" class="rounded-xl bg-stone-900 px-5 py-3 text-sm font-semibold text-white hover:bg-stone-700">Tampilkan</button>
                <a href="{{ route('admin.laporan.print', ['period' => $period, 'month' => $selectedMonth, 'year' => $selectedYear]) }}"
                    target="_blank"
                    class="inline-flex items-center justify-center rounded-xl border border-amber-300 bg-amber-50 px-5 py-3 text-sm font-semibold text-amber-800 hover:bg-amber-100">
                    Cetak Laporan
                </a>
            </form>
        </div>

        <div>
            <p class="text-sm text-stone-500">Periode laporan</p>
            <h2 class="mt-1 text-2xl font-black text-stone-900">{{ $periodLabel }}</h2>
        </div>

        <div class="grid gap-5 md:grid-cols-2 xl:grid-cols-4">
            <div class="rounded-3xl border border-stone-200 bg-white p-5 shadow-sm">
                <p class="text-sm text-stone-500">Total Penjualan</p>
                <p class="mt-3 text-2xl font-black text-stone-900">Rp {{ number_format($salesTotal, 0, ',', '.') }}</p>
            </div>
            <div class="rounded-3xl border border-stone-200 bg-white p-5 shadow-sm">
                <p class="text-sm text-stone-500">Jumlah Transaksi</p>
                <p class="mt-3 text-2xl font-black text-stone-900">{{ number_format($transactionCount, 0, ',', '.') }}</p>
            </div>
            <div class="rounded-3xl border border-stone-200 bg-white p-5 shadow-sm">
                <p class="text-sm text-stone-500">Rata-rata Transaksi</p>
                <p class="mt-3 text-2xl font-black text-stone-900">Rp {{ number_format($averageSale, 0, ',', '.') }}</p>
            </div>
            <div class="rounded-3xl border border-stone-200 bg-white p-5 shadow-sm">
                <p class="text-sm text-stone-500">Barang Terjual</p>
                <p class="mt-3 text-2xl font-black text-stone-900">{{ number_format($itemsSold, 0, ',', '.') }} unit</p>
            </div>
        </div>

        <div class="grid gap-5 md:grid-cols-2 xl:grid-cols-4">
            <div class="rounded-3xl border border-stone-200 bg-white p-5 shadow-sm">
                <p class="text-sm text-stone-500">Total Pembelian</p>
                <p class="mt-3 text-2xl font-black text-stone-900">Rp {{ number_format($purchaseTotal, 0, ',', '.') }}</p>
            </div>
            <div class="rounded-3xl border border-stone-200 bg-white p-5 shadow-sm">
                <p class="text-sm text-stone-500">Pesanan Pembelian</p>
                <p class="mt-3 text-2xl font-black text-stone-900">{{ number_format($purchaseCount, 0, ',', '.') }}</p>
            </div>
            <div class="rounded-3xl border border-stone-200 bg-white p-5 shadow-sm">
                <p class="text-sm text-stone-500">Stok Masuk / Keluar</p>
                <p class="mt-3 text-2xl font-black text-stone-900">{{ number_format($stockIn, 0, ',', '.') }} / {{ number_format($stockOut, 0, ',', '.') }}</p>
            </div>
            <div class="rounded-3xl border border-stone-200 bg-white p-5 shadow-sm">
                <p class="text-sm text-stone-500">Total Persediaan</p>
                <p class="mt-3 text-2xl font-black text-stone-900">{{ number_format($totalStock, 0, ',', '.') }} unit</p>
            </div>
        </div>

        <div class="grid gap-6 xl:grid-cols-[0.8fr_1.2fr]">
            <section class="rounded-3xl border border-stone-200 bg-white p-6 shadow-sm">
                <h3 class="text-xl font-bold text-stone-900">Ringkasan Periode</h3>
                <div class="mt-5 max-h-96 space-y-3 overflow-y-auto">
                    @foreach ($breakdown as $row)
                        <div class="flex items-center justify-between rounded-2xl bg-stone-50 px-4 py-3 text-sm">
                            <div>
                                <p class="font-semibold text-stone-900">{{ $row['label'] }}</p>
                                <p class="text-xs text-stone-500">{{ $row['count'] }} transaksi</p>
                            </div>
                            <p class="font-bold text-stone-800">Rp {{ number_format($row['total'], 0, ',', '.') }}</p>
                        </div>
                    @endforeach
                </div>
            </section>

            <section class="rounded-3xl border border-stone-200 bg-white p-6 shadow-sm">
                <h3 class="text-xl font-bold text-stone-900">Rincian Transaksi</h3>
                <div class="mt-5 overflow-x-auto">
                    <table class="min-w-full text-left text-sm text-stone-600">
                        <thead class="text-xs uppercase tracking-wide text-stone-400">
                            <tr class="border-b border-stone-200">
                                <th class="pb-3 pr-4">Tanggal</th>
                                <th class="pb-3 pr-4">Kode</th>
                                <th class="pb-3 pr-4">Customer</th>
                                <th class="pb-3 text-right">Total</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-stone-100">
                            @forelse ($transactions as $transaction)
                                <tr>
                                    <td class="py-3 pr-4 whitespace-nowrap">{{ $transaction->tanggal_pesanan->translatedFormat('d M Y') }}</td>
                                    <td class="py-3 pr-4 font-semibold text-stone-900">{{ $transaction->kode_transaksi }}</td>
                                    <td class="py-3 pr-4">{{ $transaction->nama_pelanggan ?: '-' }}</td>
                                    <td class="py-3 text-right font-semibold text-stone-900">Rp {{ number_format((float) $transaction->total, 0, ',', '.') }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="4" class="py-8 text-center text-stone-500">Tidak ada transaksi pada periode ini.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>
        </div>

        <section class="rounded-3xl border border-stone-200 bg-white p-6 shadow-sm">
            <div>
                <h3 class="text-xl font-bold text-stone-900">Laporan Pembelian</h3>
                <p class="mt-1 text-sm text-stone-500">Pesanan pembelian dan supplier pada periode ini.</p>
            </div>
            <div class="mt-5 overflow-x-auto">
                <table class="min-w-full text-left text-sm text-stone-600">
                    <thead class="text-xs uppercase tracking-wide text-stone-400">
                        <tr class="border-b border-stone-200">
                            <th class="pb-3 pr-4">Tanggal</th>
                            <th class="pb-3 pr-4">Supplier</th>
                            <th class="pb-3 pr-4">Status</th>
                            <th class="pb-3 pr-4">Pembayaran</th>
                            <th class="pb-3 text-right">Total</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-stone-100">
                        @forelse ($purchaseOrders as $order)
                            <tr>
                                <td class="py-3 pr-4 whitespace-nowrap">{{ $order->tanggal_pesanan->translatedFormat('d M Y') }}</td>
                                <td class="py-3 pr-4 font-semibold text-stone-900">{{ $order->supplier?->nama ?: '-' }}</td>
                                <td class="py-3 pr-4">{{ ucfirst(str_replace('_', ' ', $order->status)) }}</td>
                                <td class="py-3 pr-4">{{ ucfirst(str_replace('_', ' ', $order->status_pembayaran ?: '-')) }}</td>
                                <td class="py-3 text-right font-semibold text-stone-900">Rp {{ number_format((float) $order->total, 0, ',', '.') }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="py-8 text-center text-stone-500">Tidak ada pembelian pada periode ini.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        <div class="grid gap-6 xl:grid-cols-2">
            <section class="rounded-3xl border border-stone-200 bg-white p-6 shadow-sm">
                <h3 class="text-xl font-bold text-stone-900">Mutasi Stok</h3>
                <div class="mt-5 max-h-96 overflow-y-auto">
                    <table class="min-w-full text-left text-sm text-stone-600">
                        <thead class="text-xs uppercase tracking-wide text-stone-400">
                            <tr class="border-b border-stone-200"><th class="pb-3 pr-3">Tanggal</th><th class="pb-3 pr-3">Produk</th><th class="pb-3 pr-3">Jenis</th><th class="pb-3 text-right">Jumlah</th></tr>
                        </thead>
                        <tbody class="divide-y divide-stone-100">
                            @forelse ($stockMovements as $movement)
                                <tr>
                                    <td class="py-3 pr-3 whitespace-nowrap">{{ \Carbon\Carbon::parse($movement->created_at)->translatedFormat('d M Y') }}</td>
                                    <td class="py-3 pr-3 font-semibold text-stone-900">{{ $movement->produk?->nama ?: '-' }}</td>
                                    <td class="py-3 pr-3">{{ ucfirst($movement->jenis) }}</td>
                                    <td class="py-3 text-right">{{ number_format((int) $movement->jumlah, 0, ',', '.') }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="4" class="py-8 text-center text-stone-500">Tidak ada mutasi stok pada periode ini.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>

            <section class="rounded-3xl border border-stone-200 bg-white p-6 shadow-sm">
                <h3 class="text-xl font-bold text-stone-900">Persediaan Saat Ini</h3>
                <div class="mt-3 flex gap-3 text-sm">
                    <span class="rounded-full bg-amber-100 px-3 py-1 text-amber-700">{{ $lowStockCount }} menipis</span>
                    <span class="rounded-full bg-red-100 px-3 py-1 text-red-700">{{ $outOfStockCount }} habis</span>
                </div>
                <div class="mt-4 max-h-96 overflow-y-auto">
                    <table class="min-w-full text-left text-sm text-stone-600">
                        <thead class="text-xs uppercase tracking-wide text-stone-400">
                            <tr class="border-b border-stone-200"><th class="pb-3 pr-3">Produk</th><th class="pb-3 pr-3">SKU</th><th class="pb-3 text-right">Stok</th></tr>
                        </thead>
                        <tbody class="divide-y divide-stone-100">
                            @foreach ($products as $product)
                                <tr>
                                    <td class="py-3 pr-3 font-semibold text-stone-900">{{ $product->nama }}</td>
                                    <td class="py-3 pr-3">{{ $product->sku ?: '-' }}</td>
                                    <td class="py-3 text-right">{{ number_format((int) $product->stok, 0, ',', '.') }} {{ $product->satuan ?: 'unit' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </section>
        </div>

        <section class="grid gap-5 md:grid-cols-3">
            <div class="rounded-3xl border border-stone-200 bg-white p-5 shadow-sm">
                <p class="text-sm text-stone-500">Customer Baru</p>
                <p class="mt-3 text-2xl font-black text-stone-900">{{ number_format($customerCount, 0, ',', '.') }} orang</p>
            </div>
            <div class="rounded-3xl border border-stone-200 bg-white p-5 shadow-sm">
                <p class="text-sm text-stone-500">Kasir Baru</p>
                <p class="mt-3 text-2xl font-black text-stone-900">{{ number_format($cashierCount, 0, ',', '.') }} orang</p>
            </div>
            <div class="rounded-3xl border border-stone-200 bg-white p-5 shadow-sm">
                <p class="text-sm text-stone-500">Supplier Baru</p>
                <p class="mt-3 text-2xl font-black text-stone-900">{{ number_format($supplierCount, 0, ',', '.') }} perusahaan</p>
            </div>
        </section>
    </div>
@endsection
