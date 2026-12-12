@extends('layouts.dashboard')

@section('title', 'Cetak Nota / Struk')
@section('page_kicker', 'Kasir')
@section('page_title', 'Cetak Nota / Struk')

@section('content')
    @php
        $paymentMethod = $transaction->metode_pembayaran === 'qris'
            ? 'QRIS (Simulasi)'
            : ucfirst($transaction->metode_pembayaran ?? '—');
    @endphp

    <div class="mx-auto max-w-3xl space-y-5">
        <div class="print-notice flex flex-wrap items-center justify-between gap-3 rounded-2xl border border-stone-200 bg-white px-4 py-3 text-sm text-stone-700 shadow-sm">
            <span>Nota transaksi</span>
            <button type="button" onclick="window.print()" class="rounded-xl bg-amber-400 px-4 py-2 text-sm font-bold text-stone-900 transition hover:bg-amber-300">🖨️ Cetak struk</button>
        </div>

        <section class="receipt rounded-3xl border border-stone-200 bg-white p-6 shadow-sm sm:p-10">
            <div class="text-center">
                <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-2xl bg-amber-400 font-black text-stone-900">TP</div>
                <h2 class="mt-3 text-xl font-black text-stone-900">Toko Pecah Belah</h2>
            </div>

            <div class="my-6 border-y border-dashed border-stone-300 py-4 text-sm">
                <div class="flex justify-between gap-4"><span class="text-stone-500">No. transaksi</span><span class="font-semibold text-stone-900">{{ $transaction->kode_transaksi ?? 'TRX-'.$transaction->id }}</span></div>
                <div class="mt-2 flex justify-between gap-4"><span class="text-stone-500">Tanggal</span><span class="text-stone-700">{{ $transaction->tanggal_pesanan?->format('d M Y, H:i') ?? '—' }}</span></div>
                <div class="mt-2 flex justify-between gap-4"><span class="text-stone-500">Kasir</span><span class="text-stone-700">{{ $transaction->cashier?->name ?? '—' }}</span></div>
                <div class="mt-2 flex justify-between gap-4"><span class="text-stone-500">Pelanggan</span><span class="text-stone-700">{{ $transaction->nama_pelanggan }}</span></div>
            </div>

            <div class="space-y-4">
                @foreach ($transaction->items as $item)
                    <div class="flex justify-between gap-4 text-sm">
                        <div>
                            <p class="font-medium text-stone-900">{{ $item->nama_produk ?? $item->product?->nama ?? 'Produk dihapus' }}</p>
                            @if ($item->kode_produk)
                                <p class="mt-1 text-xs text-stone-500">Kode: {{ $item->kode_produk }}</p>
                            @endif
                            <p class="mt-1 text-xs text-stone-500">{{ $item->jumlah }} × Rp {{ number_format((float) $item->harga, 2, ',', '.') }}</p>
                        </div>
                        <span class="whitespace-nowrap font-medium text-stone-800">Rp {{ number_format((float) $item->subtotal, 2, ',', '.') }}</span>
                    </div>
                @endforeach
            </div>

            <div class="mt-6 space-y-2 border-t border-dashed border-stone-300 pt-4 text-sm">
                <div class="flex justify-between pt-2 text-base font-black text-stone-900"><span>Total</span><span>Rp {{ number_format((float) $transaction->total, 2, ',', '.') }}</span></div>
                <div class="flex justify-between text-stone-500"><span>Pembayaran</span><span>{{ $paymentMethod }}</span></div>
                <div class="flex justify-between text-stone-500"><span>Dibayar</span><span>Rp {{ number_format((float) $transaction->jumlah_bayar, 2, ',', '.') }}</span></div>
                <div class="flex justify-between text-stone-500"><span>Kembalian</span><span>Rp {{ number_format((float) $transaction->uang_kembalian, 2, ',', '.') }}</span></div>
            </div>

            <div class="mt-8 border-t border-dashed border-stone-300 pt-5 text-center">
                <p class="font-semibold text-stone-900">Terima kasih telah berbelanja!</p>
                <p class="mt-1 text-xs text-stone-500">Simpan struk ini sebagai bukti transaksi</p>
            </div>
        </section>
    </div>

    <style>
        @media print {
            aside, header, footer, button, .print-notice {
                display: none !important;
            }

            body, main {
                background: white !important;
                padding: 0 !important;
            }

            .receipt {
                max-width: 100% !important;
                border: 0 !important;
                box-shadow: none !important;
            }
        }
    </style>
@endsection