
@extends('layouts.dashboard')

@section('title', 'Dashboard Kasir')
@section('page_kicker', 'Kasir')
@section('page_title', 'Dashboard Kasir')

@section('content')
    <div class="space-y-6">


        {{-- Statistik Dashboard --}}
        <section class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">

            @foreach ([
                ['label' => 'Penjualan hari ini', 'value' => $stats[0]['value'], 'note' => 'Total penjualan hari ini', 'icon' => '💰', 'color' => 'bg-emerald-50 text-emerald-700'],
                ['label' => 'Transaksi hari ini', 'value' => $stats[1]['value'], 'note' => 'Transaksi tercatat hari ini', 'icon' => '🧾', 'color' => 'bg-sky-50 text-sky-700'],
                ['label' => 'Rata-rata transaksi', 'value' => $stats[2]['value'], 'note' => 'Rata-rata nilai transaksi', 'icon' => '📊', 'color' => 'bg-violet-50 text-violet-700'],
                ['label' => 'Stok perlu perhatian', 'value' => $stats[3]['value'], 'note' => 'Produk dengan stok terbatas', 'icon' => '📦', 'color' => 'bg-amber-50 text-amber-700'],
            ] as $stat)

                <article class="rounded-2xl border border-stone-200 bg-white p-5 shadow-sm">
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <p class="text-sm text-stone-500">{{ $stat['label'] }}</p>
                            <p class="mt-3 text-2xl font-black tracking-tight text-stone-900">
                                {{ $stat['value'] }}
                            </p>
                        </div>

                        <span class="flex h-10 w-10 items-center justify-center rounded-xl {{ $stat['color'] }}">
                            {{ $stat['icon'] }}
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

                        <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-amber-100 text-xl">
                            🛒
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

                        <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-sky-100 text-xl">
                            📦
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

                        <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-violet-100 text-xl">
                            📈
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
