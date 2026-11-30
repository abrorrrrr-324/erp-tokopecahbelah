@extends('layouts.dashboard')

@section('title', 'Cek Stok')
@section('page_kicker', 'Kepala Gudang')
@section('page_title', 'Cek Stok')

@section('content')

    {{-- Statistik Stok --}}
    <section class="mt-8 grid gap-4 sm:grid-cols-2 xl:grid-cols-4">

        <div class="rounded-2xl border border-stone-200 bg-white p-5 shadow-sm">
            <p class="text-sm text-stone-500">Total Produk</p>
            <h3 class="mt-2 text-2xl font-bold text-stone-900">
                {{ $totalProduk }}
            </h3>
            <p class="mt-1 text-xs text-stone-500">Jenis barang terdaftar</p>
        </div>

        <div class="rounded-2xl border border-stone-200 bg-white p-5 shadow-sm">
            <p class="text-sm text-stone-500">Total Stok</p>
            <h3 class="mt-2 text-2xl font-bold text-stone-900">
                {{ number_format($totalStok, 0, ',', '.') }}
            </h3>
            <p class="mt-1 text-xs text-stone-500">Seluruh unit barang</p>
        </div>

        <div class="rounded-2xl border border-stone-200 bg-white p-5 shadow-sm">
            <p class="text-sm text-stone-500">Stok Menipis</p>
            <h3 class="mt-2 text-2xl font-bold text-amber-600">
                {{ $stokMenipis }}
            </h3>
            <p class="mt-1 text-xs text-stone-500">Perlu perhatian</p>
        </div>

        <div class="rounded-2xl border border-stone-200 bg-white p-5 shadow-sm">
            <p class="text-sm text-stone-500">Stok Habis</p>
            <h3 class="mt-2 text-2xl font-bold text-red-600">
                {{ $stokHabis }}
            </h3>
            <p class="mt-1 text-xs text-stone-500">Barang tidak tersedia</p>
        </div>

    </section>

    {{-- Daftar Produk --}}
    <section class="mt-6 rounded-3xl border border-stone-200 bg-white p-6 shadow-sm">

        <div class="mb-5">
            <h2 class="text-xl font-bold text-stone-900">
                Daftar Stok Barang
            </h2>
            <p class="text-sm text-stone-500">
                Pantau ketersediaan stok seluruh produk di gudang
            </p>
        </div>

        <form action="{{ route('gudang.cek-stok') }}" method="GET" class="mb-5 grid gap-3 sm:grid-cols-2 xl:grid-cols-[minmax(0,1fr)_14rem_14rem_auto_auto]">

            <div class="relative flex-1">
                <svg class="absolute left-3 top-1/2 h-5 w-5 -translate-y-1/2 text-stone-400"
                    xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                        d="m21 21-4.35-4.35m1.85-5.15a7 7 0 1 1-14 0 7 7 0 0 1 14 0Z" />
                </svg>

                <input type="text" name="search" value="{{ request('search') }}"
                    placeholder="Cari nama produk atau kategori..."
                    class="w-full rounded-xl border border-stone-200 bg-stone-50 py-3 pl-10 pr-4 text-sm text-stone-800 outline-none transition placeholder:text-stone-400 focus:border-amber-400 focus:bg-white focus:ring-2 focus:ring-amber-100">
            </div>

            <label class="sr-only" for="category_id">Filter kategori</label>
            <select id="category_id" name="category_id"
                class="w-full rounded-xl border border-stone-200 bg-stone-50 px-4 py-3 text-sm text-stone-800 outline-none transition focus:border-amber-400 focus:bg-white focus:ring-2 focus:ring-amber-100">
                <option value="">Semua kategori</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" @selected((string) request('category_id') === (string) $category->id)>
                        {{ $category->nama }}
                    </option>
                @endforeach
            </select>

            <label class="sr-only" for="stock_status">Filter status stok</label>
            <select id="stock_status" name="stock_status"
                class="w-full rounded-xl border border-stone-200 bg-stone-50 px-4 py-3 text-sm text-stone-800 outline-none transition focus:border-amber-400 focus:bg-white focus:ring-2 focus:ring-amber-100">
                <option value="">Semua kondisi stok</option>
                <option value="aman" @selected(request('stock_status') === 'aman')>Aman</option>
                <option value="menipis" @selected(request('stock_status') === 'menipis')>Menipis</option>
                <option value="habis" @selected(request('stock_status') === 'habis')>Habis</option>
            </select>

            <button type="submit"
                class="rounded-xl bg-stone-900 px-5 py-3 text-sm font-semibold text-white transition hover:bg-stone-700">
                Cari
            </button>

            @if (request()->filled('search') || request()->filled('category_id') || request()->filled('stock_status'))
                <a href="{{ route('gudang.cek-stok') }}"
                    class="inline-flex items-center justify-center rounded-xl border border-stone-200 px-5 py-3 text-sm font-semibold text-stone-600 hover:bg-stone-100">
                    Reset
                </a>
            @endif

        </form>

        <p class="mb-3 text-sm text-stone-500">{{ $products->total() }} produk ditemukan</p>

        <div class="overflow-hidden rounded-2xl border border-stone-200">
            <div class="overflow-x-auto">
                <table class="min-w-[760px] w-full text-left text-sm text-stone-600">
                    <thead class="bg-stone-50 text-xs uppercase tracking-wide text-stone-500">
                        <tr>
                            <th class="px-5 py-4 font-semibold">Produk</th>
                            <th class="px-5 py-4 font-semibold">Kategori</th>
                            <th class="px-5 py-4 text-right font-semibold">Stok tersedia</th>
                            <th class="px-5 py-4 text-right font-semibold">Batas minimum</th>
                            <th class="px-5 py-4 font-semibold">Kondisi</th>
                            <th class="px-5 py-4 text-right font-semibold">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-stone-100">
                        @forelse ($products as $product)
                            @php
                                $minimumStock = $product->minimum_stock;

                                if ($product->stock <= 0) {
                                    $status = 'Habis';
                                    $statusClass = 'bg-red-100 text-red-700';
                                } elseif ($product->stock <= $minimumStock) {
                                    $status = 'Menipis';
                                    $statusClass = 'bg-amber-100 text-amber-700';
                                } else {
                                    $status = 'Aman';
                                    $statusClass = 'bg-green-100 text-green-700';
                                }
                            @endphp
                            <tr class="transition hover:bg-stone-50/70">
                                <td class="px-5 py-4">
                                    <p class="font-semibold text-stone-900">{{ $product->name }}</p>
                                    <p class="mt-1 text-xs text-stone-500">{{ $product->sku ?: 'Tanpa SKU' }}</p>
                                </td>
                                <td class="px-5 py-4">{{ $product->categoryRecord?->nama ?? 'Tanpa kategori' }}</td>
                                <td class="whitespace-nowrap px-5 py-4 text-right font-semibold text-stone-900">
                                    {{ number_format($product->stock, 0, ',', '.') }} {{ $product->unit ?: 'unit' }}
                                </td>
                                <td class="whitespace-nowrap px-5 py-4 text-right">
                                    {{ number_format($minimumStock, 0, ',', '.') }} {{ $product->unit ?: 'unit' }}
                                </td>
                                <td class="px-5 py-4">
                                    <span class="inline-flex rounded-full px-3 py-1 text-xs font-semibold {{ $statusClass }}">
                                        {{ $status }}
                                    </span>
                                </td>
                                <td class="whitespace-nowrap px-5 py-4 text-right">
                                    <a href="{{ route('gudang.katalog.show', $product) }}"
                                        class="inline-flex rounded-xl border border-stone-200 px-3 py-2 text-xs font-semibold text-stone-700 transition hover:border-amber-300 hover:bg-amber-50">
                                        Detail
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-5 py-12 text-center">
                                    <p class="font-semibold text-stone-700">
                                        {{ request()->filled('search') || request()->filled('category_id') || request()->filled('stock_status') ? 'Produk tidak ditemukan' : 'Belum ada produk' }}
                                    </p>
                                    <p class="mt-1 text-sm text-stone-500">
                                        {{ request()->filled('search') || request()->filled('category_id') || request()->filled('stock_status') ? 'Coba ubah kata kunci atau filter yang dipilih.' : 'Produk yang terdaftar akan tampil di sini.' }}
                                    </p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="mt-5">{{ $products->links() }}</div>

    </section>

@endsection
