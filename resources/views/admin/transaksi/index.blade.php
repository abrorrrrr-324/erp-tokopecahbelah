@extends('layouts.dashboard')

@section('title', 'Transaksi')
@section('page_kicker', 'Admin')
@section('page_title', 'Transaksi Penjualan')

@section('content')
    <div class="space-y-6">
        <div class="grid gap-5 md:grid-cols-2 xl:grid-cols-4">
            <div class="rounded-3xl border border-stone-200 bg-white p-5 shadow-sm">
                <p class="text-sm text-stone-500">Total Transaksi Selesai</p>
                <p class="mt-3 text-3xl font-black text-stone-900">{{ number_format($totalTransactions, 0, ',', '.') }}</p>
            </div>
            <div class="rounded-3xl border border-stone-200 bg-white p-5 shadow-sm">
                <p class="text-sm text-stone-500">Pendapatan Hari Ini</p>
                <p class="mt-3 text-2xl font-black text-stone-900">Rp {{ number_format($todayTotal, 0, ',', '.') }}</p>
            </div>
            <div class="rounded-3xl border border-stone-200 bg-white p-5 shadow-sm">
                <p class="text-sm text-stone-500">Transaksi Hari Ini</p>
                <p class="mt-3 text-3xl font-black text-stone-900">{{ number_format($todayCount, 0, ',', '.') }}</p>
            </div>
            <div class="rounded-3xl border border-stone-200 bg-white p-5 shadow-sm">
                <p class="text-sm text-stone-500">Menunggu Konfirmasi</p>
                <p class="mt-3 text-3xl font-black text-stone-900">{{ number_format($waitingCount, 0, ',', '.') }}</p>
            </div>
        </div>

        <div class="rounded-3xl border border-stone-200 bg-white p-6 shadow-sm">
            <div class="mb-5">
                <h3 class="text-xl font-bold text-stone-900">Riwayat Transaksi Penjualan</h3>
                <p class="mt-1 text-sm text-stone-500">Data transaksi yang dibuat kasir melalui Penjualan POS.</p>
            </div>

            <form action="{{ route('admin.transaksi') }}" method="GET" class="mb-5 grid gap-3 sm:grid-cols-2 xl:grid-cols-[minmax(0,1fr)_10rem_12rem_12rem_auto_auto]">
                <input type="search" name="search" value="{{ $filters['search'] ?? '' }}" placeholder="Kode atau nama pembeli"
                    class="rounded-xl border border-stone-200 bg-stone-50 px-4 py-3 text-sm text-stone-800">
                <input type="date" name="date" value="{{ $filters['date'] ?? '' }}"
                    class="rounded-xl border border-stone-200 bg-stone-50 px-4 py-3 text-sm text-stone-800">
                <select name="payment_method" class="rounded-xl border border-stone-200 bg-stone-50 px-4 py-3 text-sm text-stone-800">
                    <option value="">Semua pembayaran</option>
                    <option value="tunai" @selected(($filters['payment_method'] ?? '') === 'tunai')>Tunai</option>
                    <option value="qris" @selected(($filters['payment_method'] ?? '') === 'qris')>QRIS</option>
                    <option value="transfer" @selected(($filters['payment_method'] ?? '') === 'transfer')>Transfer</option>
                </select>
                <select name="status" class="rounded-xl border border-stone-200 bg-stone-50 px-4 py-3 text-sm text-stone-800">
                    <option value="">Semua status</option>
                    <option value="menunggu" @selected(($filters['status'] ?? '') === 'menunggu')>Menunggu</option>
                    <option value="diproses" @selected(($filters['status'] ?? '') === 'diproses')>Diproses</option>
                    <option value="selesai" @selected(($filters['status'] ?? '') === 'selesai')>Selesai</option>
                </select>
                <button type="submit" class="rounded-xl bg-stone-900 px-5 py-3 text-sm font-semibold text-white hover:bg-stone-700">Cari</button>
                @if (collect($filters)->filter(fn ($value) => filled($value))->isNotEmpty())
                    <a href="{{ route('admin.transaksi') }}" class="inline-flex items-center justify-center rounded-xl border border-stone-200 px-5 py-3 text-sm font-semibold text-stone-600 hover:bg-stone-100">Reset</a>
                @endif
            </form>

            <div class="overflow-x-auto">
                <table class="min-w-full text-left text-sm text-stone-600">
                    <thead class="text-xs uppercase tracking-wide text-stone-400">
                        <tr class="border-b border-stone-200">
                            <th class="pb-3 pr-4 font-semibold">Kode</th>
                            <th class="pb-3 pr-4 font-semibold">Pelanggan</th>
                            <th class="pb-3 pr-4 font-semibold">Kasir</th>
                            <th class="pb-3 pr-4 font-semibold">Tanggal</th>
                            <th class="pb-3 pr-4 font-semibold">Pembayaran</th>
                            <th class="pb-3 pr-4 text-right font-semibold">Jumlah</th>
                            <th class="pb-3 pr-4 font-semibold">Status</th>
                            <th class="pb-3 text-right font-semibold">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-stone-100">
                        @forelse ($transactions as $transaction)
                            @php
                                $statusClass = match ($transaction->status) {
                                    'selesai' => 'bg-emerald-100 text-emerald-700',
                                    'menunggu' => 'bg-amber-100 text-amber-700',
                                    default => 'bg-stone-100 text-stone-700',
                                };
                            @endphp
                            <tr>
                                <td class="py-4 pr-4 font-semibold text-stone-900">{{ $transaction->kode_transaksi ?: 'TRX-'.$transaction->id }}</td>
                                <td class="py-4 pr-4">{{ $transaction->nama_pelanggan ?: '-' }}</td>
                                <td class="py-4 pr-4">{{ $transaction->cashier?->name ?: '-' }}</td>
                                <td class="whitespace-nowrap py-4 pr-4">{{ $transaction->tanggal_pesanan->translatedFormat('d M Y, H:i') }}</td>
                                <td class="py-4 pr-4">{{ $transaction->metode_pembayaran ? ucfirst($transaction->metode_pembayaran) : '-' }}</td>
                                <td class="whitespace-nowrap py-4 pr-4 text-right font-semibold text-stone-900">Rp {{ number_format((float) $transaction->total, 0, ',', '.') }}</td>
                                <td class="py-4 pr-4">
                                    <span class="inline-flex rounded-full px-2.5 py-1 text-xs font-semibold {{ $statusClass }}">{{ ucfirst($transaction->status) }}</span>
                                </td>
                                <td class="whitespace-nowrap py-4 text-right">
                                    <a href="{{ route('admin.transaksi.show', $transaction) }}" class="font-semibold text-amber-700 hover:text-amber-900">Detail / Cetak</a>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="8" class="py-10 text-center text-stone-500">Transaksi penjualan tidak ditemukan.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="mt-5">{{ $transactions->links() }}</div>
        </div>
    </div>
@endsection
