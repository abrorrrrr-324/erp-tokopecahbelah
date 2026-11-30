@extends('layouts.dashboard')

@section('title', 'Pesanan Pembelian')
@section('page_kicker', 'Supplier')
@section('page_title', 'Pesanan Pembelian')

@section('content')
    <section class="space-y-6">
        <div class="rounded-3xl border border-stone-200 bg-white p-6 shadow-sm">
            <div class="mb-5">
                <h2 class="text-xl font-bold text-stone-900">Daftar Pesanan</h2>
                <p class="mt-1 text-sm text-stone-500">Cari dan pantau purchase order yang dikirim admin kepada Anda.</p>
            </div>

            <form action="{{ route('supplier.pesanan') }}" method="GET" class="grid gap-3 sm:grid-cols-[minmax(0,1fr)_12rem_auto_auto]">
                <label class="sr-only" for="search">Cari pesanan</label>
                <input
                    id="search"
                    type="search"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="Cari nomor PO, produk, atau catatan..."
                    class="w-full rounded-xl border border-stone-200 bg-stone-50 px-4 py-2.5 text-sm text-stone-800 outline-none transition placeholder:text-stone-400 focus:border-amber-400 focus:bg-white focus:ring-2 focus:ring-amber-100">

                <label class="sr-only" for="status">Filter status</label>
                <select
                    id="status"
                    name="status"
                    class="w-full rounded-xl border border-stone-200 bg-stone-50 px-4 py-2.5 text-sm text-stone-800 outline-none transition focus:border-amber-400 focus:bg-white focus:ring-2 focus:ring-amber-100">
                    <option value="">Semua status</option>
                    <option value="menunggu" @selected(request('status') === 'menunggu')>Menunggu</option>
                    <option value="dikonfirmasi" @selected(request('status') === 'dikonfirmasi')>Dikonfirmasi</option>
                    <option value="dikirim" @selected(request('status') === 'dikirim')>Dikirim</option>
                    <option value="ditolak" @selected(request('status') === 'ditolak')>Ditolak</option>
                </select>

                <button type="submit" class="rounded-xl bg-stone-900 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-stone-700">
                    Cari
                </button>

                @if (request()->filled('search') || request()->filled('status'))
                    <a href="{{ route('supplier.pesanan') }}" class="inline-flex items-center justify-center rounded-xl border border-stone-200 px-5 py-2.5 text-sm font-semibold text-stone-600 transition hover:bg-stone-100">
                        Reset
                    </a>
                @endif
            </form>

            <p class="mt-4 text-sm text-stone-500">
                {{ $orders->total() }} pesanan ditemukan
            </p>
        </div>

        <div class="overflow-hidden rounded-3xl border border-stone-200 bg-white shadow-sm">
            <div class="overflow-x-auto">
                <table class="min-w-[900px] w-full text-left text-sm text-stone-600">
                    <thead class="bg-stone-50 text-xs uppercase tracking-wide text-stone-500">
                        <tr>
                            <th class="px-5 py-4 font-semibold">Nomor PO</th>
                            <th class="px-5 py-4 font-semibold">Tanggal</th>
                            <th class="px-5 py-4 font-semibold">Produk</th>
                            <th class="px-5 py-4 font-semibold">Total</th>
                            <th class="px-5 py-4 font-semibold">Status</th>
                            <th class="px-5 py-4 text-right font-semibold">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-stone-100">
                        @forelse ($orders as $order)
                            @php
                                $statusClasses = [
                                    'menunggu' => 'bg-amber-100 text-amber-700',
                                    'dikonfirmasi' => 'bg-emerald-100 text-emerald-700',
                                    'dikirim' => 'bg-blue-100 text-blue-700',
                                    'ditolak' => 'bg-red-100 text-red-700',
                                ];
                            @endphp
                            <tr class="align-top transition hover:bg-stone-50/70">
                                <td class="whitespace-nowrap px-5 py-4 font-bold text-stone-900">
                                    PO-{{ str_pad((string) $order->id, 5, '0', STR_PAD_LEFT) }}
                                    <p class="mt-1 text-xs font-normal text-stone-500">Admin: {{ $order->user?->name ?? 'Admin' }}</p>
                                </td>
                                <td class="whitespace-nowrap px-5 py-4">
                                    {{ $order->tanggal_pesanan?->translatedFormat('d M Y, H:i') ?? '-' }}
                                </td>
                                <td class="max-w-sm px-5 py-4">
                                    @forelse ($order->items as $item)
                                        <p class="font-medium text-stone-800">
                                            {{ $item->product?->nama ?? 'Produk dihapus' }}
                                            <span class="font-normal text-stone-500">× {{ $item->jumlah }} {{ $item->product?->satuan }}</span>
                                        </p>
                                    @empty
                                        <span class="text-stone-400">Tidak ada rincian produk</span>
                                    @endforelse
                                </td>
                                <td class="whitespace-nowrap px-5 py-4 font-semibold text-stone-900">
                                    Rp {{ number_format((float) $order->total, 0, ',', '.') }}
                                </td>
                                <td class="px-5 py-4">
                                    <span class="inline-flex whitespace-nowrap rounded-full px-3 py-1 text-xs font-semibold {{ $statusClasses[$order->status] ?? 'bg-stone-100 text-stone-700' }}">
                                        {{ ucfirst($order->status) }}
                                    </span>
                                </td>
                                <td class="whitespace-nowrap px-5 py-4 text-right">
                                    <a href="{{ route('supplier.pesanan.show', $order) }}" class="inline-flex rounded-xl border border-stone-200 px-3 py-2 text-xs font-semibold text-stone-700 transition hover:border-amber-300 hover:bg-amber-50 hover:text-stone-900">
                                        Detail
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-5 py-12 text-center">
                                    <p class="font-semibold text-stone-700">
                                        {{ request()->filled('search') || request()->filled('status') ? 'Pesanan tidak ditemukan' : 'Belum ada pesanan pembelian' }}
                                    </p>
                                    <p class="mt-1 text-sm text-stone-500">
                                        {{ request()->filled('search') || request()->filled('status') ? 'Coba ubah kata kunci atau filter status.' : 'Pesanan dari admin akan tampil di sini.' }}
                                    </p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div>{{ $orders->links() }}</div>
    </section>
@endsection
