@extends('layouts.dashboard')

@section('title', 'Penjualan POS')
@section('page_kicker', 'Kasir')
@section('page_title', 'Penjualan POS')

@section('content')
    <div class="space-y-6">
        <section class="flex flex-col gap-4 rounded-3xl bg-stone-900 p-6 text-white shadow-sm sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="text-xl font-bold">Transaksi penjualan</h2>
                <p class="mt-1 text-sm text-stone-300">Mulai transaksi baru atau buka transaksi yang sudah tersimpan.</p>
            </div>
            <a href="{{ route('kasir.pos.create') }}" class="inline-flex shrink-0 items-center justify-center gap-2 rounded-xl bg-amber-400 px-5 py-3 text-sm font-bold text-stone-900 transition hover:bg-amber-300">
                <span>＋</span> Tambah Transaksi POS
            </a>
        </section>

        <section class="grid gap-4 sm:grid-cols-2">
            <article class="rounded-2xl border border-stone-200 bg-white p-5 shadow-sm">
                <p class="text-sm text-stone-500">Transaksi hari ini</p>
                <p class="mt-2 text-2xl font-black text-stone-900">{{ $todayCount }}</p>
            </article>
            <article class="rounded-2xl border border-stone-200 bg-white p-5 shadow-sm">
                <p class="text-sm text-stone-500">Penjualan hari ini</p>
                <p class="mt-2 text-2xl font-black text-stone-900">Rp {{ number_format($todayTotal, 0, ',', '.') }}</p>
            </article>
        </section>

        <section class="rounded-3xl border border-stone-200 bg-white p-5 shadow-sm sm:p-6">
            <div class="flex items-center justify-between gap-3">
                <div>
                    <h3 class="text-lg font-bold text-stone-900">Transaksi terbaru</h3>
                    <p class="mt-1 text-sm text-stone-500">Transaksi pada hari ini</p>
                </div>
                <a href="{{ route('kasir.transaksi') }}" class="text-sm font-semibold text-amber-700 hover:text-amber-900">Semua riwayat</a>
            </div>

            <div class="mt-5 overflow-x-auto">
                <table class="min-w-full text-left text-sm">
                    <thead class="text-xs uppercase tracking-wide text-stone-400">
                        <tr class="border-b border-stone-200">
                            <th class="pb-3 pr-4 font-semibold">Kode transaksi</th>
                            <th class="pb-3 pr-4 font-semibold">Pelanggan</th>
                            <th class="pb-3 pr-4 font-semibold">Waktu</th>
                            <th class="pb-3 pr-4 font-semibold">Produk</th>
                            <th class="pb-3 pr-4 font-semibold">Total</th>
                            <th class="pb-3 font-semibold">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-stone-100">
                        @forelse ($transactions as $transaction)
                            <tr>
                                <td class="whitespace-nowrap py-4 pr-4 font-semibold text-stone-900">{{ $transaction->kode_transaksi }}</td>
                                <td class="whitespace-nowrap py-4 pr-4 text-stone-600">{{ $transaction->nama_pelanggan }}</td>
                                <td class="whitespace-nowrap py-4 pr-4 text-stone-600">{{ $transaction->tanggal_pesanan->format('H:i') }}</td>
                                <td class="py-4 pr-4 text-stone-600">{{ $transaction->items_count }} item</td>
                                <td class="whitespace-nowrap py-4 pr-4 font-semibold text-stone-900">Rp {{ number_format((float) $transaction->total, 0, ',', '.') }}</td>
                                <td class="whitespace-nowrap py-4"><a href="{{ route('kasir.transaksi.show', $transaction) }}" class="font-semibold text-amber-700 hover:text-amber-900">Detail</a></td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="py-8 text-center text-stone-500">Belum ada transaksi hari ini.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="mt-5">{{ $transactions->links() }}</div>
        </section>
    </div>
@endsection
