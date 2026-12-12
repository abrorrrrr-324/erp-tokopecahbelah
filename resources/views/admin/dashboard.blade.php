@extends('layouts.dashboard')

@section('title', 'Dashboard Admin Toko')
@section('page_kicker', 'Dashboard')
@section('page_title', 'Admin Toko')

@section('content')
    @php
        $stats = [
            ['title' => 'Total Produk', 'value' => $totalProduk ?? 0, 'icon' => 'box'],
            ['title' => 'Customer', 'value' => $customerCount ?? 0, 'icon' => 'users'],
            ['title' => 'Supplier', 'value' => $supplierCount ?? 0, 'icon' => 'truck'],
        ];
    @endphp

    <section class="grid gap-5 md:grid-cols-2 xl:grid-cols-4">
        @foreach ($stats as $stat)
            <div class="rounded-3xl border border-stone-200 bg-white p-5 shadow-sm">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <p class="text-sm text-stone-500">{{ $stat['title'] }}</p>
                        <p class="mt-3 text-3xl font-black text-stone-900">{{ $stat['value'] }}</p>
                    </div>
                    <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-amber-50 text-amber-600">
                        @switch($stat['icon'])
                            @case('box')
                                <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M4 7L12 3L20 7V17L12 21L4 17V7Z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/><path d="M4 7L12 11L20 7M12 11V21" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/></svg>
                                @break
                            @case('users')
                                <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" aria-hidden="true"><circle cx="9" cy="8" r="3" stroke="currentColor" stroke-width="1.8"/><circle cx="17" cy="9" r="2.5" stroke="currentColor" stroke-width="1.8"/><path d="M3 19C3 15.7 5.7 13 9 13C12.3 13 15 15.7 15 19M14 14C15 13.4 16.1 13 17.4 13C19.9 13 22 15.1 22 17.6V19" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>
                                @break
                            @default
                                <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M3 7H15V17H3V7ZM15 10H18L21 13V17H15V10Z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/><circle cx="7" cy="18" r="2" fill="white" stroke="currentColor" stroke-width="1.8"/><circle cx="18" cy="18" r="2" fill="white" stroke="currentColor" stroke-width="1.8"/></svg>
                        @endswitch
                    </span>
                </div>
            </div>
        @endforeach
    </section>

    <section class="mt-8 grid gap-6 xl:grid-cols-[1.2fr_0.8fr]">
        <div class="rounded-3xl border border-stone-200 bg-white p-6 shadow-sm">
            <div class="mb-5 flex items-center justify-between">
                <h2 class="text-xl font-bold text-stone-900">Aktivitas utama</h2>
                <span class="rounded-full bg-amber-100 px-2.5 py-1 text-xs font-semibold text-amber-700">Hari ini</span>
            </div>

            <div class="space-y-4">
                <div class="flex items-center justify-between rounded-2xl bg-stone-50 p-4">
                    <div>
                        <p class="font-semibold text-stone-900">Mengecek katalog produk</p>
                        <p class="text-sm text-stone-500">Produk baru masuk</p>
                    </div>
                    <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-amber-100 text-amber-700">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M4 7L12 3L20 7V17L12 21L4 17V7Z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/><path d="M4 7L12 11L20 7M12 11V21" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/></svg>
                    </span>
                </div>
                <div class="flex items-center justify-between rounded-2xl bg-stone-50 p-4">
                    <div>
                        <p class="font-semibold text-stone-900">Mengelola customer</p>
                        <p class="text-sm text-stone-500">Pembaruan data pelanggan</p>
                    </div>
                    <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-amber-100 text-amber-700">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" aria-hidden="true"><circle cx="9" cy="8" r="3" stroke="currentColor" stroke-width="1.8"/><circle cx="17" cy="9" r="2.5" stroke="currentColor" stroke-width="1.8"/><path d="M3 19C3 15.7 5.7 13 9 13C12.3 13 15 15.7 15 19M14 14C15 13.4 16.1 13 17.4 13C19.9 13 22 15.1 22 17.6V19" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>
                    </span>
                </div>
                <div class="flex items-center justify-between rounded-2xl bg-stone-50 p-4">
                    <div>
                        <p class="font-semibold text-stone-900">Memproses penjualan</p>
                        <p class="text-sm text-stone-500">Pesanan menunggu konfirmasi</p>
                    </div>
                    <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-amber-100 text-amber-700">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M6 3H18V21L15 19L12 21L9 19L6 21V3Z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/><path d="M9 8H15M9 12H15M9 16H13" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>
                    </span>
                </div>
            </div>
        </div>

        <div class="rounded-3xl border border-stone-200 bg-white p-6 shadow-sm">
            <h2 class="text-xl font-bold text-stone-900">Prioritas tugas</h2>
            <ul class="mt-5 space-y-3 text-sm text-stone-600">
                <li class="flex gap-3"><span class="mt-1 text-amber-500">●</span> Mengelola katalog produk dan promo</li>
                <li class="flex gap-3"><span class="mt-1 text-amber-500">●</span> Menyelesaikan pesanan customer</li>
                <li class="flex gap-3"><span class="mt-1 text-amber-500">●</span> Mengecek laporan penjualan harian</li>
                <li class="flex gap-3"><span class="mt-1 text-amber-500">●</span> Memantau status stok dan mutasi</li>
            </ul>
        </div>
    </section>
@endsection
