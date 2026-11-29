@extends('layouts.dashboard')

@section('title', 'Status Stok')
@section('page_kicker', 'Kasir')
@section('page_title', 'Status Stok')

@section('content')
    <div class="space-y-5">
        <section class="grid gap-4 sm:grid-cols-3">
            @foreach ([
                ['label' => 'Stok tersedia', 'value' => $availableCount, 'color' => 'text-emerald-700'],
                ['label' => 'Stok menipis', 'value' => $lowStockCount, 'color' => 'text-amber-700'],
                ['label' => 'Stok habis', 'value' => $outOfStockCount, 'color' => 'text-rose-700'],
            ] as $stat)
                <article class="rounded-2xl border border-stone-200 bg-white p-5 shadow-sm">
                    <p class="text-sm text-stone-500">{{ $stat['label'] }}</p>
                    <p class="mt-2 text-2xl font-black {{ $stat['color'] }}">{{ $stat['value'] }} <span class="text-sm font-medium text-stone-500">produk</span></p>
                </article>
            @endforeach
        </section>

        <section class="rounded-3xl border border-stone-200 bg-white p-5 shadow-sm sm:p-6">
            <div>
                <h2 class="text-lg font-bold text-stone-900">Ketersediaan produk</h2>
                <p class="mt-1 text-sm text-stone-500">Informasi stok katalog untuk membantu pelayanan penjualan.</p>
            </div>

            <div class="mt-5 overflow-x-auto">
                <table class="min-w-full text-left text-sm">
                    <thead class="text-xs uppercase tracking-wide text-stone-400">
                        <tr class="border-b border-stone-200">
                            <th class="pb-3 pr-4 font-semibold">Produk</th>
                            <th class="pb-3 pr-4 font-semibold">Jumlah stok</th>
                            <th class="pb-3 pr-4 font-semibold">Stok minimum</th>
                            <th class="pb-3 font-semibold">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-stone-100">
                        @forelse ($products as $product)
                            @php
                                $status = (int) $product->stok <= 0
                                    ? 'Stok habis'
                                    : ((int) $product->stok <= (int) $product->stok_minimum ? 'Stok menipis' : 'Tersedia');
                                $statusClass = match ($status) {
                                    'Stok habis' => 'bg-rose-50 text-rose-700',
                                    'Stok menipis' => 'bg-amber-50 text-amber-700',
                                    default => 'bg-emerald-50 text-emerald-700',
                                };
                            @endphp
                            <tr>
                                <td class="whitespace-nowrap py-4 pr-4">
                                    <span class="font-semibold text-stone-900">{{ $product->nama }}</span>
                                    <span class="mt-1 block text-xs text-stone-500">{{ $product->sku }}</span>
                                </td>
                                <td class="py-4 pr-4 font-semibold text-stone-800">{{ $product->stok }} {{ $product->satuan }}</td>
                                <td class="py-4 pr-4 text-stone-600">{{ $product->stok_minimum }} {{ $product->satuan }}</td>
                                <td class="py-4"><span class="rounded-full px-2.5 py-1 text-xs font-semibold {{ $statusClass }}">{{ $status }}</span></td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="py-8 text-center text-stone-500">Belum ada produk dalam katalog.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="mt-5">{{ $products->links() }}</div>
        </section>
    </div>
@endsection
