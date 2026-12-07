@extends('layouts.dashboard')

@section('title', 'Laporan Penjualan')
@section('page_kicker', 'Kasir')
@section('page_title', 'Laporan Penjualan')

@section('content')
    <div class="space-y-6">
        <section class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
            @foreach ([
                ['label' => 'Penjualan hari ini', 'value' => $todayTotal],
                ['label' => 'Transaksi hari ini', 'value' => $todayCount],
                ['label' => 'Rata-rata transaksi', 'value' => $todayAverage],
                ['label' => 'Penjualan bulan ini', 'value' => $monthTotal],
            ] as $stat)
                <article class="rounded-2xl border border-stone-200 bg-white p-5 shadow-sm">
                    <p class="text-sm text-stone-500">{{ $stat['label'] }}</p>
                    <p class="mt-3 text-2xl font-black tracking-tight text-stone-900">
                        {{ is_numeric($stat['value']) && $stat['label'] !== 'Transaksi hari ini' ? 'Rp '.number_format((float) $stat['value'], 0, ',', '.') : number_format((float) $stat['value'], 0, ',', '.') }}
                    </p>
                </article>
            @endforeach
        </section>

        <section class="grid gap-6 xl:grid-cols-[1.2fr_0.8fr]">
            <div class="rounded-3xl border border-stone-200 bg-white p-6 shadow-sm">
                <div>
                    <h2 class="text-lg font-bold text-stone-900">Grafik penjualan</h2>
                    <p class="mt-1 text-sm text-stone-500">Penjualan selama 7 hari terakhir</p>
                </div>
                <div class="mt-8 flex h-60 items-end justify-between gap-3 border-b border-l border-stone-200 px-3">
                    @foreach ($dailySales as $day)
                        <div class="flex h-full flex-1 flex-col items-center justify-end gap-2">
                            <span class="text-[11px] text-stone-500">{{ number_format($day['total'], 0, ',', '.') }}</span>
                            <div class="w-full max-w-10 rounded-t-lg bg-amber-400" style="height: {{ $day['height'] }}%;"></div>
                            <span class="mb-2 text-xs text-stone-500">{{ $day['label'] }}<span class="block text-center">{{ $day['date'] }}</span></span>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="rounded-3xl border border-stone-200 bg-white p-6 shadow-sm">
                <h2 class="text-lg font-bold text-stone-900">Metode pembayaran bulan ini</h2>
                <div class="mt-6 space-y-5">
                    @forelse ($paymentBreakdown as $method)
                        <div>
                            <div class="mb-2 flex justify-between gap-3 text-sm">
                                <span class="font-medium text-stone-700">{{ $method['name'] }} <span class="text-stone-400">({{ $method['count'] }})</span></span>
                                <span class="text-stone-500">{{ $method['percent'] }}% · Rp {{ number_format($method['total'], 0, ',', '.') }}</span>
                            </div>
                            <div class="h-2 overflow-hidden rounded-full bg-stone-100">
                                <div class="h-full rounded-full bg-amber-400" style="width: {{ $method['percent'] }}%;"></div>
                            </div>
                        </div>
                    @empty
                        <p class="text-sm text-stone-500">Belum ada transaksi pada bulan ini.</p>
                    @endforelse
                </div>
            </div>
        </section>

        <section class="rounded-3xl border border-stone-200 bg-white p-6 shadow-sm">
            <h2 class="text-lg font-bold text-stone-900">Produk terlaris bulan ini</h2>
            <div class="mt-4 overflow-x-auto">
                <table class="min-w-full text-left text-sm">
                    <thead class="text-xs uppercase tracking-wide text-stone-400">
                        <tr class="border-b border-stone-200">
                            <th class="pb-3 pr-4 font-semibold">Produk</th>
                            <th class="pb-3 pr-4 font-semibold">Terjual</th>
                            <th class="pb-3 font-semibold">Penjualan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-stone-100">
                        @forelse ($topProducts as $product)
                            <tr>
                                <td class="py-3 pr-4"><span class="font-semibold text-stone-900">{{ $product->nama }}</span><span class="mt-1 block text-xs text-stone-500">{{ $product->sku }}</span></td>
                                <td class="py-3 pr-4 text-stone-600">{{ $product->quantity_sold }} pcs</td>
                                <td class="py-3 font-semibold text-stone-700">Rp {{ number_format((float) $product->sales_total, 0, ',', '.') }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="3" class="py-8 text-center text-stone-500">Belum ada penjualan produk bulan ini.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </div>
@endsection