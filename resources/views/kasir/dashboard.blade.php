
@extends('layouts.dashboard')

@section('title', 'Dashboard Kasir')
@section('page_kicker', 'Kasir')
@section('page_title', 'Dashboard Kasir')

@section('content')
    <div class="space-y-6">


        {{-- Statistik Dashboard --}}
        <section class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">

            @foreach ([
                ['label' => 'Penjualan hari ini', 'value' => $stats[0]['value'], 'note' => 'Total penjualan hari ini', 'icon' => 'money'],
                ['label' => 'Transaksi hari ini', 'value' => $stats[1]['value'], 'note' => 'Transaksi tercatat hari ini', 'icon' => 'receipt'],
                ['label' => 'Rata-rata transaksi', 'value' => $stats[2]['value'], 'note' => 'Rata-rata nilai transaksi', 'icon' => 'chart'],
                ['label' => 'Stok perlu perhatian', 'value' => $stats[3]['value'], 'note' => 'Produk dengan stok terbatas', 'icon' => 'box'],
            ] as $stat)

                <article class="rounded-2xl border border-stone-200 bg-white p-5 shadow-sm">
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <p class="text-sm text-stone-500">{{ $stat['label'] }}</p>
                            <p class="mt-3 text-2xl font-black tracking-tight text-stone-900">
                                {{ $stat['value'] }}
                            </p>
                        </div>

                        <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-amber-50 text-amber-700">
                            @switch($stat['icon'])
                                @case('money')
                                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M3 7H21V19H3V7Z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/><path d="M7 7V5H19V7M12 10V16M14 11.5C14 10.7 13.1 10 12 10C10.9 10 10 10.7 10 11.5C10 12.3 10.9 13 12 13C13.1 13 14 13.7 14 14.5C14 15.3 13.1 16 12 16" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/></svg>
                                    @break
                                @case('receipt')
                                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M6 3H18V21L15 19L12 21L9 19L6 21V3Z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/><path d="M9 8H15M9 12H15M9 16H13" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>
                                    @break
                                @case('chart')
                                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M4 20V12M10 20V5M16 20V9M22 20H2" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>
                                    @break
                                @default
                                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M4 7L12 3L20 7V17L12 21L4 17V7Z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/><path d="M4 7L12 11L20 7M12 11V21" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/></svg>
                            @endswitch
                        </span>
                    </div>

                    <p class="mt-3 text-xs text-stone-400">
                        {{ $stat['note'] }}
                    </p>
                </article>

            @endforeach

        </section>

        {{-- Transaksi Terbaru dan Akses Cepat --}}
        <section class="grid gap-6 xl:grid-cols-[1.25fr_0.75fr]">

            {{-- Transaksi Terbaru --}}
            <div class="rounded-3xl border border-stone-200 bg-white p-6 shadow-sm">

                <div class="flex flex-wrap items-center justify-between gap-3">
                    <div>
                        <h3 class="text-lg font-bold text-stone-900">
                            Transaksi terbaru
                        </h3>
                        <p class="mt-1 text-sm text-stone-500">
                            Ringkasan transaksi penjualan
                        </p>
                    </div>

                    <a href="{{ route('kasir.transaksi') }}"
                        class="text-sm font-semibold text-amber-700 hover:text-amber-800">
                        Lihat riwayat →
                    </a>
                </div>

                <div class="mt-5 divide-y divide-stone-100">

                    @forelse ($recentTransactions as $transaction)

                        <div class="flex flex-wrap items-center justify-between gap-3 py-4">
                            <div class="flex items-center gap-3">
                                <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-amber-50 text-amber-700">
                                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M6 3H18V21L15 19L12 21L9 19L6 21V3Z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/><path d="M9 8H15M9 12H15M9 16H13" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>
                                </span>
                                <div>
                                <a href="{{ route('kasir.transaksi.show', $transaction) }}"
                                    class="font-semibold text-stone-900 hover:text-amber-700">
                                    {{ $transaction->kode_transaksi ?? 'Transaksi #' . $transaction->id }}
                                </a>

                                <p class="mt-1 text-xs text-stone-500">
                                    {{ $transaction->tanggal_pesanan->format('H:i') }}
                                    ·
                                    {{ $transaction->items_count }} item
                                </p>
                                </div>
                            </div>

                            <p class="font-bold text-stone-900">
                                Rp {{ number_format((float) $transaction->total, 0, ',', '.') }}
                            </p>

                        </div>

                    @empty

                        <p class="py-6 text-sm text-stone-500">
                            Belum ada transaksi penjualan hari ini.
                        </p>

                    @endforelse

                </div>
            </div>

            {{-- Akses Cepat --}}
            <div class="rounded-3xl border border-stone-200 bg-white p-6 shadow-sm">

                <h3 class="text-lg font-bold text-stone-900">
                    Akses cepat
                </h3>

                <div class="mt-5 grid gap-3">

                    <a href="{{ route('kasir.pos.create') }}"
                        class="flex items-center gap-4 rounded-2xl border border-stone-200 p-4 transition hover:border-amber-300 hover:bg-amber-50">

                        <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-amber-100 text-amber-700">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M3 4H5L7 16H18L21 7H7" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/><circle cx="9" cy="20" r="1.5" fill="currentColor"/><circle cx="17" cy="20" r="1.5" fill="currentColor"/></svg>
                        </span>

                        <span>
                            <span class="block font-semibold text-stone-900">
                                Transaksi penjualan
                            </span>
                            <span class="mt-1 block text-xs text-stone-500">
                                Mulai transaksi baru
                            </span>
                        </span>
                    </a>

                    <a href="{{ route('kasir.stok') }}"
                        class="flex items-center gap-4 rounded-2xl border border-stone-200 p-4 transition hover:border-amber-300 hover:bg-amber-50">

                        <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-amber-100 text-amber-700">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M4 7L12 3L20 7V17L12 21L4 17V7Z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/><path d="M4 7L12 11L20 7M12 11V21" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/></svg>
                        </span>

                        <span>
                            <span class="block font-semibold text-stone-900">
                                Lihat status stok
                            </span>
                            <span class="mt-1 block text-xs text-stone-500">
                                Cek ketersediaan produk
                            </span>
                        </span>
                    </a>

                    <a href="{{ route('kasir.laporan') }}"
                        class="flex items-center gap-4 rounded-2xl border border-stone-200 p-4 transition hover:border-amber-300 hover:bg-amber-50">

                        <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-amber-100 text-amber-700">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M4 20V12M10 20V5M16 20V9M22 20H2" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>
                        </span>

                        <span>
                            <span class="block font-semibold text-stone-900">
                                Laporan penjualan
                            </span>
                            <span class="mt-1 block text-xs text-stone-500">
                                Ringkasan performa penjualan
                            </span>
                        </span>
                    </a>

                </div>
            </div>

        </section>

    </div>
@endsection
