@extends('layouts.dashboard')

@section('title', 'Cetak Nota / Struk')
@section('page_kicker', 'Kasir')
@section('page_title', 'Cetak Nota / Struk')

@section('content')
    <section class="rounded-3xl border border-stone-200 bg-white p-5 shadow-sm sm:p-6">
        <h2 class="text-lg font-bold text-stone-900">Pilih transaksi</h2>
        <p class="mt-1 text-sm text-stone-500">Buka detail transaksi untuk mencetak nota.</p>

        <div class="mt-5 overflow-x-auto">
            <table class="min-w-full text-left text-sm">
                <thead class="text-xs uppercase tracking-wide text-stone-400">
                    <tr class="border-b border-stone-200">
                        <th class="pb-3 pr-4 font-semibold">Kode transaksi</th>
                        <th class="pb-3 pr-4 font-semibold">Tanggal</th>
                        <th class="pb-3 pr-4 font-semibold">Pelanggan</th>
                        <th class="pb-3 pr-4 font-semibold">Jumlah item</th>
                        <th class="pb-3 pr-4 font-semibold">Total</th>
                        <th class="pb-3 font-semibold">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-100">
                    @forelse ($transactions as $transaction)
                        <tr>
                            <td class="whitespace-nowrap py-4 pr-4 font-semibold text-stone-900">{{ $transaction->kode_transaksi ?? 'TRX-'.$transaction->id }}</td>
                            <td class="whitespace-nowrap py-4 pr-4 text-stone-600">{{ $transaction->tanggal_pesanan->format('d/m/Y H:i') }}</td>
                            <td class="whitespace-nowrap py-4 pr-4 text-stone-600">{{ $transaction->nama_pelanggan }}</td>
                            <td class="py-4 pr-4 text-stone-600">{{ $transaction->items_count }}</td>
                            <td class="whitespace-nowrap py-4 pr-4 font-semibold text-stone-900">Rp {{ number_format((float) $transaction->total, 0, ',', '.') }}</td>
                            <td class="whitespace-nowrap py-4"><a href="{{ route('kasir.transaksi.show', $transaction) }}" class="font-semibold text-amber-700 hover:text-amber-900">Buka nota</a></td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="py-10 text-center text-stone-500">Belum ada transaksi yang dapat dicetak.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-5">{{ $transactions->links() }}</div>
    </section>
@endsection
