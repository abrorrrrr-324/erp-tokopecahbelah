@extends('layouts.dashboard')

@section('title', 'Stok')
@section('page_kicker', 'Admin')
@section('page_title', 'Kelola Stok')

@section('content')
    <div class="space-y-6">
        <div class="grid gap-5 md:grid-cols-2 xl:grid-cols-4">
            <div class="rounded-3xl border border-stone-200 bg-white p-5 shadow-sm">
                <p class="text-sm text-stone-500">Total Produk</p>
                <p class="mt-3 text-3xl font-black text-stone-900">{{ number_format($totalProduk, 0, ',', '.') }}</p>
            </div>
            <div class="rounded-3xl border border-stone-200 bg-white p-5 shadow-sm">
                <p class="text-sm text-stone-500">Stok Aman</p>
                <p class="mt-3 text-3xl font-black text-stone-900">{{ number_format($stokAman, 0, ',', '.') }}</p>
            </div>
            <div class="rounded-3xl border border-stone-200 bg-white p-5 shadow-sm">
                <p class="text-sm text-stone-500">Hampir Habis</p>
                <p class="mt-3 text-3xl font-black text-stone-900">{{ number_format($stokMenipis, 0, ',', '.') }}</p>
            </div>
            <div class="rounded-3xl border border-stone-200 bg-white p-5 shadow-sm">
                <p class="text-sm text-stone-500">Barang Keluar</p>
                <p class="mt-3 text-3xl font-black text-stone-900">{{ number_format($barangKeluar, 0, ',', '.') }}</p>
            </div>
        </div>

        <div class="rounded-3xl border border-stone-200 bg-white p-6 shadow-sm">
            <div class="mb-5 flex items-center justify-between">
                <h3 class="text-xl font-bold text-stone-900">Status Stok</h3>
                <a href="{{ route('admin.stok') }}" class="rounded-xl border border-stone-200 px-3 py-1.5 text-sm font-medium text-stone-700 hover:bg-stone-50">
                    Refresh
                </a>
            </div>

            <form action="{{ route('admin.stok') }}" method="GET" class="mb-5 grid gap-3 sm:grid-cols-[minmax(0,1fr)_14rem_auto_auto]">
                <input type="text" name="search" value="{{ request('search') }}"
                    placeholder="Cari nama produk atau SKU..."
                    class="w-full rounded-xl border border-stone-200 bg-stone-50 px-4 py-3 text-sm text-stone-800 outline-none focus:border-amber-400 focus:ring-2 focus:ring-amber-100">

                <select name="stock_status" class="rounded-xl border border-stone-200 bg-stone-50 px-4 py-3 text-sm text-stone-800">
                    <option value="">Semua kondisi stok</option>
                    <option value="aman" @selected(request('stock_status') === 'aman')>Aman</option>
                    <option value="menipis" @selected(request('stock_status') === 'menipis')>Hampir habis</option>
                    <option value="habis" @selected(request('stock_status') === 'habis')>Habis</option>
                </select>

                <button type="submit" class="rounded-xl bg-stone-900 px-5 py-3 text-sm font-semibold text-white hover:bg-stone-700">Cari</button>
                @if (request()->filled('search') || request()->filled('stock_status'))
                    <a href="{{ route('admin.stok') }}" class="inline-flex items-center justify-center rounded-xl border border-stone-200 px-5 py-3 text-sm font-semibold text-stone-600 hover:bg-stone-100">Reset</a>
                @endif
            </form>

            <div class="overflow-x-auto">
                <table class="min-w-full text-left text-sm text-stone-600">
                    <thead>
                        <tr class="border-b border-stone-200 text-stone-500">
                            <th class="pb-3 font-semibold">Produk</th>
                            <th class="pb-3 font-semibold">SKU</th>
                            <th class="pb-3 font-semibold">Stok</th>
                            <th class="pb-3 font-semibold">Stok Minimum</th>
                            <th class="pb-3 font-semibold">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($products as $product)
                            @php
                                $stock = (int) $product->stok;
                                $minimumStock = (int) $product->stok_minimum;
                                $status = $stock <= 0 ? 'Habis' : ($stock <= $minimumStock ? 'Hampir habis' : 'Aman');
                                $statusClass = match ($status) {
                                    'Habis' => 'bg-red-100 text-red-700',
                                    'Hampir habis' => 'bg-amber-100 text-amber-700',
                                    default => 'bg-emerald-100 text-emerald-700',
                                };
                            @endphp
                            <tr class="border-b border-stone-100 last:border-0">
                                <td class="py-3 pr-4 font-semibold text-stone-900">{{ $product->nama }}</td>
                                <td class="py-3 pr-4">{{ $product->sku ?: '-' }}</td>
                                <td class="py-3 pr-4">{{ number_format($stock, 0, ',', '.') }} {{ $product->satuan ?: 'pcs' }}</td>
                                <td class="py-3 pr-4">{{ number_format($minimumStock, 0, ',', '.') }} {{ $product->satuan ?: 'pcs' }}</td>
                                <td class="py-3 pr-4">
                                    <span class="inline-flex rounded-full px-2.5 py-1 text-xs font-semibold {{ $statusClass }}">{{ $status }}</span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="py-8 text-center text-stone-500">Belum ada data stok produk.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="mt-5">{{ $products->links() }}</div>
        </div>
    </div>
@endsection
