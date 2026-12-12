@extends('layouts.dashboard')

@section('title', 'Dashboard Kepala Gudang')
@section('page_kicker', 'Gudang')
@section('page_title', 'Kepala Gudang')

@section('content')
    @php
        $stats = [
            ['title' => 'Stok Real', 'value' => '1.248', 'icon' => 'box'],
            ['title' => 'Barang keluar', 'value' => '36', 'icon' => 'arrow'],
            ['title' => 'Butuh cek', 'value' => '9', 'icon' => 'check'],
            ['title' => 'Audit log', 'value' => '128', 'icon' => 'document'],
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
                            @case('arrow')
                                <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M12 4V19M6 13L12 19L18 13" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/><path d="M5 4H19" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>
                                @break
                            @case('check')
                                <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" aria-hidden="true"><circle cx="12" cy="12" r="9" stroke="currentColor" stroke-width="1.8"/><path d="M8 12L10.5 14.5L16 9" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                @break
                            @default
                                <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M6 3H18V21L15 19L12 21L9 19L6 21V3Z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/><path d="M9 8H15M9 12H15M9 16H13" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>
                        @endswitch
                    </span>
                </div>
            </div>
        @endforeach
    </section>

    <section class="mt-8 grid gap-6 xl:grid-cols-[1.2fr_0.8fr]">
        <div class="rounded-3xl border border-stone-200 bg-white p-6 shadow-sm">
            <div class="mb-5 flex items-center justify-between">
                <h2 class="text-xl font-bold text-stone-900">Monitoring stok</h2>
                <span class="rounded-full bg-emerald-100 px-2.5 py-1 text-xs font-semibold text-emerald-700">Live</span>
            </div>

            <div class="space-y-4">
                <div class="flex items-center justify-between rounded-2xl bg-stone-50 p-4">
                    <div>
                        <p class="font-semibold text-stone-900">Stok barang utama</p>
                        <p class="text-sm text-stone-500">Jumlah real time sesuai rak gudang</p>
                    </div>
                    <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-amber-100 text-amber-700">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M4 7L12 3L20 7V17L12 21L4 17V7Z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/><path d="M4 7L12 11L20 7M12 11V21" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/></svg>
                    </span>
                </div>
                <div class="flex items-center justify-between rounded-2xl bg-stone-50 p-4">
                    <div>
                        <p class="font-semibold text-stone-900">Pengecekan stok</p>
                        <p class="text-sm text-stone-500">9 item perlu validasi fisik</p>
                    </div>
                    <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-amber-100 text-amber-700">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" aria-hidden="true"><circle cx="10.8" cy="10.8" r="6.8" stroke="currentColor" stroke-width="1.8"/><path d="M16 16L21 21" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/><path d="M8 11L10 13L14 9" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    </span>
                </div>
                <div class="flex items-center justify-between rounded-2xl bg-stone-50 p-4">
                    <div>
                        <p class="font-semibold text-stone-900">Mutasi barang keluar</p>
                        <p class="text-sm text-stone-500">36 permintaan hari ini</p>
                    </div>
                    <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-amber-100 text-amber-700">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M3 6H15V16H3V6ZM15 10H18L21 13V16H15V10Z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/><circle cx="7" cy="17" r="2" fill="white" stroke="currentColor" stroke-width="1.8"/><circle cx="18" cy="17" r="2" fill="white" stroke="currentColor" stroke-width="1.8"/></svg>
                    </span>
                </div>
            </div>
        </div>

        <div class="rounded-3xl border border-stone-200 bg-white p-6 shadow-sm">
            <h2 class="text-xl font-bold text-stone-900">Tugas prioritas</h2>
            <ul class="mt-5 space-y-3 text-sm text-stone-600">
                <li class="flex gap-3"><span class="mt-1 text-emerald-500">●</span> Verifikasi stok fisik dan audit log</li>
                <li class="flex gap-3"><span class="mt-1 text-emerald-500">●</span> Update kuantitas barang yang masuk/keluar</li>
                <li class="flex gap-3"><span class="mt-1 text-emerald-500">●</span> Menyelesaikan pengecekan supplier</li>
                <li class="flex gap-3"><span class="mt-1 text-emerald-500">●</span> Menyusun laporan mutasi dan stok</li>
            </ul>
        </div>
    </section>
@endsection
