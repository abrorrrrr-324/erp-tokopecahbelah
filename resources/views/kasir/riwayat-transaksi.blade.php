@extends('layouts.dashboard')

@section('title', 'Riwayat Transaksi')
@section('page_kicker', 'Kasir')
@section('page_title', 'Riwayat Transaksi')

@section('content')
    <section class="rounded-3xl border border-stone-200 bg-white p-5 shadow-sm sm:p-6">
        <div class="flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
            <div>
                <h2 class="text-lg font-bold text-stone-900">Daftar transaksi</h2>
                <p class="mt-1 text-sm text-stone-500">Cari transaksi berdasarkan kode, nama pembeli, atau tanggal.</p>
            </div>
            <form method="GET" action="{{ route('kasir.transaksi') }}" class="grid gap-3 sm:grid-cols-[minmax(190px,1fr)_170px_auto]">
                <label class="text-xs font-medium text-stone-500">Kode atau nama pembeli
                    <input type="search" name="search" value="{{ $filters['search'] ?? '' }}" placeholder="Cari transaksi" class="mt-1 block w-full rounded-xl border border-stone-200 bg-stone-50 px-3 py-2.5 text-sm text-stone-700">
                </label>
                <label class="text-xs font-medium text-stone-500">Tanggal
                    <input type="date" name="date" value="{{ $filters['date'] ?? '' }}" class="mt-1 block w-full rounded-xl border border-stone-200 bg-stone-50 px-3 py-2.5 text-sm text-stone-700">
                </label>
                <button type="submit" class="self-end rounded-xl bg-stone-900 px-4 py-2.5 text-sm font-semibold text-white hover:bg-stone-800">Cari</button>
            </form>
        </div>

        <div class="mt-5 overflow-x-auto">
            <table class="min-w-full text-left text-sm">
                <thead class="text-xs uppercase tracking-wide text-stone-400">
                    <tr class="border-b border-stone-200">
                        <th class="pb-3 pr-4 font-semibold">Transaksi</th>
                        <th class="pb-3 pr-4 font-semibold">Pelanggan</th>
                        <th class="pb-3 pr-4 font-semibold">Kasir</th>
                        <th class="pb-3 pr-4 font-semibold">Item</th>
                        <th class="pb-3 pr-4 font-semibold">Pembayaran</th>
                        <th class="pb-3 pr-4 font-semibold">Total</th>
                        <th class="pb-3 font-semibold">Nota</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-100">
                    @forelse ($transactions as $transaction)
                        <tr>
                            <td class="whitespace-nowrap py-4 pr-4">
                                <span class="font-semibold text-stone-900">{{ $transaction->kode_transaksi ?? 'TRX-'.$transaction->id }}</span>
                                <span class="mt-1 block text-xs text-stone-500">{{ $transaction->tanggal_pesanan->format('d/m/Y H:i') }}</span>
                            </td>
                            <td class="whitespace-nowrap py-4 pr-4 text-stone-600">{{ $transaction->nama_pelanggan }}</td>
                            <td class="whitespace-nowrap py-4 pr-4 text-stone-600">{{ $transaction->cashier?->name ?? '—' }}</td>
                            <td class="py-4 pr-4 text-stone-600">{{ $transaction->items_count }}</td>
                            <td class="whitespace-nowrap py-4 pr-4 text-stone-600">{{ ucfirst($transaction->metode_pembayaran ?? '—') }}</td>
                            <td class="whitespace-nowrap py-4 pr-4 font-semibold text-stone-900">Rp {{ number_format((float) $transaction->total, 0, ',', '.') }}</td>
                            <td class="whitespace-nowrap py-4"><a href="{{ route('kasir.transaksi.show', $transaction) }}" class="font-semibold text-amber-700 hover:text-amber-900">Detail / Cetak</a></td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="py-10 text-center text-stone-500">Transaksi tidak ditemukan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-5">{{ $transactions->links() }}</div>
    </section>
@endsection