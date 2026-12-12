@extends('layouts.dashboard')

@section('title', 'Tambah Transaksi POS')
@section('page_kicker', 'Kasir')
@section('page_title', 'Tambah Transaksi POS')

@section('content')
<form action="{{ route('kasir.pos.store') }}" method="POST" id="pos-form" class="space-y-6">
    @csrf

    @if ($errors->any())
        <div class="rounded-2xl border border-rose-200 bg-rose-50 p-4 text-sm text-rose-800" role="alert">
            <p class="font-semibold">Transaksi belum dapat disimpan:</p>
            <ul class="mt-2 list-inside list-disc space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="grid items-start gap-6 xl:grid-cols-[1fr_360px]">

        {{-- BAGIAN KIRI --}}
        <section class="space-y-5">

            {{-- PELANGGAN --}}
            <div class="rounded-3xl border border-stone-200 bg-white p-5 shadow-sm sm:p-6">
                <h2 class="text-lg font-bold text-stone-900">Pelanggan</h2>
                <p class="mt-1 text-sm text-stone-500">
                    Pilih pembeli umum atau customer member.
                </p>

                <div class="mt-5 grid gap-3 sm:grid-cols-2">
                    <label class="flex cursor-pointer items-center gap-3 rounded-2xl border border-stone-200 p-4 has-[:checked]:border-amber-400 has-[:checked]:bg-amber-50">
                        <input
                            type="radio"
                            name="customer_type"
                            value="umum"
                            class="accent-amber-500"
                            @checked(old('customer_type', 'umum') === 'umum')
                        >
                        <span>
                            <span class="block font-semibold text-stone-900">Pembeli Umum</span>
                            <span class="mt-1 block text-xs text-stone-500">Pembelian tanpa akun</span>
                        </span>
                    </label>

                    <label class="flex cursor-pointer items-center gap-3 rounded-2xl border border-stone-200 p-4 has-[:checked]:border-amber-400 has-[:checked]:bg-amber-50">
                        <input
                            type="radio"
                            name="customer_type"
                            value="member"
                            class="accent-amber-500"
                            @checked(old('customer_type') === 'member')
                        >
                        <span>
                            <span class="block font-semibold text-stone-900">Customer Member</span>
                            <span class="mt-1 block text-xs text-stone-500">Pelanggan terdaftar</span>
                        </span>
                    </label>
                </div>

                <div
                    id="member-select-wrap"
                    class="{{ old('customer_type') === 'member' ? '' : 'hidden' }} mt-4"
                >
                    <label for="customer_id" class="mb-1.5 block text-sm font-medium text-stone-700">
                        Pilih member
                    </label>

                    <select
                        name="customer_id"
                        id="customer_id"
                        class="w-full rounded-xl border border-stone-200 bg-stone-50 px-3 py-2.5 text-sm focus:border-amber-400 focus:outline-none"
                    >
                        <option value="">Pilih customer member</option>

                        @foreach ($members as $member)
                            <option
                                value="{{ $member->id }}"
                                @selected((string) old('customer_id') === (string) $member->id)
                            >
                                {{ $member->nama }}{{ $member->user?->email ? ' · '.$member->user->email : '' }}
                            </option>
                        @endforeach
                    </select>

                    @if ($members->isEmpty())
                        <p class="mt-2 text-xs text-stone-500">
                            Belum ada customer member aktif.
                        </p>
                    @endif
                </div>
            </div>

            {{-- PRODUK --}}
            <div class="rounded-3xl border border-stone-200 bg-white p-5 shadow-sm sm:p-6">

                <div class="flex flex-wrap items-center justify-between gap-3">
                    <div>
                        <h2 class="text-lg font-bold text-stone-900">Produk yang dibeli</h2>
                        <p class="mt-1 text-sm text-stone-500">
                            Cari produk berdasarkan nama atau kode barang.
                        </p>
                    </div>

                    <button
                        type="button"
                        id="add-item"
                        class="rounded-xl border border-stone-300 px-4 py-2 text-sm font-semibold text-stone-700 transition hover:bg-stone-50"
                    >
                        + Tambah produk
                    </button>
                </div>

                <div id="item-rows" class="mt-5 space-y-4">

                    @php
                        $oldItems = old('items', [
                            ['product_id' => '', 'quantity' => 1]
                        ]);
                    @endphp

                    @foreach ($oldItems as $index => $oldItem)
                        @php
                            $selectedProduct = $products->firstWhere(
                                'id',
                                (int) ($oldItem['product_id'] ?? 0)
                            );
                        @endphp

                        <div
                            data-item-row
                            class="rounded-2xl border border-stone-200 bg-stone-50 p-4"
                        >
                            <div class="grid gap-3 sm:grid-cols-[minmax(0,1fr)_120px_140px_auto] sm:items-end">

                                {{-- PENCARIAN PRODUK --}}
                                <div class="relative">
                                    <label class="mb-1.5 block text-xs font-semibold text-stone-600">
                                        Produk
                                    </label>

                                    <input
                                        type="search"
                                        data-product-search
                                        value="{{ $selectedProduct ? $selectedProduct->sku : '' }}"
                                        placeholder="Ketik nama atau kode produk..."
                                        autocomplete="off"
                                        required
                                        class="w-full rounded-xl border border-stone-200 bg-white px-3 py-2.5 text-sm focus:border-amber-400 focus:outline-none"
                                    >

                                    <select
                                        name="items[{{ $index }}][product_id]"
                                        data-product-select
                                        class="hidden"
                                    >
                                        <option value="">Pilih produk</option>

                                        @foreach ($products as $product)
                                            <option
                                                value="{{ $product->id }}"
                                                data-code="{{ $product->sku }}"
                                                data-name="{{ $product->nama }}"
                                                data-price="{{ $product->getRawOriginal('harga_jual') }}"
                                                data-stock="{{ $product->stok }}"
                                                @disabled((int) $product->stok < 1)
                                                @selected((string) ($oldItem['product_id'] ?? '') === (string) $product->id)
                                            >
                                                {{ $product->sku }} · {{ $product->nama }}
                                            </option>
                                        @endforeach
                                    </select>

                                    {{-- HASIL PENCARIAN --}}
                                    <div
                                        data-product-results
                                        class="absolute left-0 right-0 top-full z-30 mt-1 hidden max-h-64 overflow-y-auto rounded-xl border border-stone-200 bg-white shadow-xl"
                                    ></div>

                                    <p data-product-info class="mt-1.5 text-xs text-stone-500">
                                        Ketik untuk mencari produk.
                                    </p>
                                </div>

                                {{-- KUANTITAS --}}
                                <div>
                                    <label class="mb-1.5 block text-xs font-semibold text-stone-600">
                                        Kuantitas
                                    </label>

                                    <input
                                        type="number"
                                        name="items[{{ $index }}][quantity]"
                                        data-quantity
                                        min="1"
                                        value="{{ $oldItem['quantity'] ?? 1 }}"
                                        required
                                        class="w-full rounded-xl border border-stone-200 bg-white px-3 py-2.5 text-sm"
                                    >
                                </div>

                                {{-- SUBTOTAL --}}
                                <div>
                                    <span class="mb-1.5 block text-xs font-semibold text-stone-600">
                                        Subtotal
                                    </span>

                                    <p
                                        data-subtotal
                                        class="rounded-xl bg-white px-3 py-2.5 text-sm font-bold text-stone-900"
                                    >
                                        Rp 0
                                    </p>
                                </div>

                                {{-- HAPUS --}}
                                <button
                                    type="button"
                                    data-remove-item
                                    class="rounded-xl border border-stone-200 px-3 py-2.5 text-sm font-semibold text-rose-700 hover:bg-rose-50"
                                >
                                    Hapus
                                </button>

                            </div>
                        </div>
                    @endforeach
                </div>

                @if ($products->isEmpty())
                    <p class="mt-4 rounded-xl bg-amber-50 p-3 text-sm text-amber-800">
                        Belum ada produk aktif untuk dijual.
                    </p>
                @endif
            </div>
        </section>

        {{-- BAGIAN KANAN: PEMBAYARAN --}}
        <aside class="space-y-5 xl:sticky xl:top-5">
            <div class="rounded-3xl border border-stone-200 bg-white p-5 shadow-sm">

                <h2 class="text-lg font-bold text-stone-900">Pembayaran</h2>

                <label for="payment_method" class="mb-1.5 mt-5 block text-sm font-medium text-stone-700">
                    Metode pembayaran
                </label>

                <select
                    name="payment_method"
                    id="payment_method"
                    required
                    class="w-full rounded-xl border border-stone-200 bg-stone-50 px-3 py-2.5 text-sm"
                >
                    <option value="tunai" @selected(old('payment_method', 'tunai') === 'tunai')>
                        Tunai
                    </option>
                    <option value="qris" @selected(old('payment_method') === 'qris')>
                        QRIS (Simulasi)
                    </option>
                    <option value="transfer" @selected(old('payment_method') === 'transfer')>
                        Transfer
                    </option>
                </select>

                {{-- QRIS --}}
                <div
                    id="qris-simulation"
                    class="{{ old('payment_method') === 'qris' ? '' : 'hidden' }} mt-4 rounded-2xl border border-sky-200 bg-sky-50 p-4 text-sm text-sky-900"
                    role="status"
                >
                    <p class="font-semibold">Pembayaran QRIS simulasi</p>
                    <p class="mt-1 text-xs text-sky-800">
                        Tidak terhubung ke payment gateway. Pembayaran dicatat berhasil saat transaksi disimpan.
                    </p>
                </div>

                {{-- JUMLAH BAYAR --}}
                <label for="amount_paid" class="mb-1.5 mt-5 block text-sm font-medium text-stone-700">
                    Jumlah pembayaran
                </label>

                <input
                    type="number"
                    name="amount_paid"
                    id="amount_paid"
                    min="0"
                    step="0.01"
                    value="{{ old('amount_paid', '0') }}"
                    required
                    class="w-full rounded-xl border border-stone-200 bg-stone-50 px-3 py-2.5 text-sm"
                >

                {{-- TOTAL --}}
                <div class="mt-5 space-y-3 border-t border-stone-200 pt-4">
                    <div class="flex justify-between text-sm text-stone-500">
                        <span>Total belanja</span>
                        <span id="grand-total" data-cents="0">Rp 0</span>
                    </div>

                    <div class="flex justify-between text-sm text-stone-500">
                        <span>Uang kembalian</span>
                        <span id="change-due">Rp 0</span>
                    </div>
                </div>

                {{-- SIMPAN --}}
                <button
                    type="submit"
                    id="submit-sale"
                    class="mt-5 w-full rounded-xl bg-amber-400 px-4 py-3 text-sm font-bold text-stone-900 transition hover:bg-amber-300"
                >
                    <span id="submit-sale-label">Simpan dan Bayar</span>
                </button>

                <a
                    href="{{ route('kasir.pos') }}"
                    class="mt-3 block text-center text-sm font-semibold text-stone-500 hover:text-stone-800"
                >
                    Kembali ke Penjualan POS
                </a>
            </div>
        </aside>
    </div>
</form>

{{-- TEMPLATE PILIHAN PRODUK --}}
<template id="product-options-template">
    <option value="">Pilih produk</option>

    @foreach ($products as $product)
        <option
            value="{{ $product->id }}"
            data-code="{{ $product->sku }}"
            data-name="{{ $product->nama }}"
            data-price="{{ $product->getRawOriginal('harga_jual') }}"
            data-stock="{{ $product->stok }}"
            @disabled((int) $product->stok < 1)
        >
            {{ $product->sku }} · {{ $product->nama }}
        </option>
    @endforeach
</template>

{{-- TEMPLATE BARIS PRODUK --}}
<template id="item-row-template">
    <div data-item-row class="rounded-2xl border border-stone-200 bg-stone-50 p-4">
        <div class="grid gap-3 sm:grid-cols-[minmax(0,1fr)_120px_140px_auto] sm:items-end">

            <div class="relative">
                <label class="mb-1.5 block text-xs font-semibold text-stone-600">
                    Produk
                </label>

                <input
                    type="search"
                    data-product-search
                    placeholder="Ketik nama atau kode produk..."
                    autocomplete="off"
                    required
                    class="w-full rounded-xl border border-stone-200 bg-white px-3 py-2.5 text-sm focus:border-amber-400 focus:outline-none"
                >

                <select
                    name="items[__INDEX__][product_id]"
                    data-product-select
                    class="hidden"
                ></select>

                <div
                    data-product-results
                    class="absolute left-0 right-0 top-full z-30 mt-1 hidden max-h-64 overflow-y-auto rounded-xl border border-stone-200 bg-white shadow-xl"
                ></div>

                <p data-product-info class="mt-1.5 text-xs text-stone-500">
                    Ketik untuk mencari produk.
                </p>
            </div>

            <div>
                <label class="mb-1.5 block text-xs font-semibold text-stone-600">
                    Kuantitas
                </label>

                <input
                    type="number"
                    name="items[__INDEX__][quantity]"
                    data-quantity
                    min="1"
                    value="1"
                    required
                    class="w-full rounded-xl border border-stone-200 bg-white px-3 py-2.5 text-sm"
                >
            </div>

            <div>
                <span class="mb-1.5 block text-xs font-semibold text-stone-600">
                    Subtotal
                </span>

                <p data-subtotal class="rounded-xl bg-white px-3 py-2.5 text-sm font-bold text-stone-900">
                    Rp 0
                </p>
            </div>

            <button
                type="button"
                data-remove-item
                class="rounded-xl border border-stone-200 px-3 py-2.5 text-sm font-semibold text-rose-700 hover:bg-rose-50"
            >
                Hapus
            </button>
        </div>
    </div>
</template>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const rows = document.getElementById('item-rows');
    const addItemButton = document.getElementById('add-item');
    const rowTemplate = document.getElementById('item-row-template');
    const optionsTemplate = document.getElementById('product-options-template');

    const paymentMethod = document.getElementById('payment_method');
    const amountPaid = document.getElementById('amount_paid');
    const grandTotal = document.getElementById('grand-total');
    const changeDue = document.getElementById('change-due');
    const qrisSimulation = document.getElementById('qris-simulation');
    const submitSaleLabel = document.getElementById('submit-sale-label');

    const memberSelectWrap = document.getElementById('member-select-wrap');
    const memberSelect = document.getElementById('customer_id');

    const formatter = new Intl.NumberFormat('id-ID', {
        maximumFractionDigits: 2
    });

    function rupiah(value) {
        return 'Rp ' + formatter.format(value);
    }

    function selectedCustomerType() {
        return document.querySelector('input[name="customer_type"]:checked')?.value ?? 'umum';
    }

    // MENAMPILKAN HASIL PENCARIAN PRODUK
    function renderProductResults(row) {

        const searchInput = row.querySelector('[data-product-search]');
        const productSelect = row.querySelector('[data-product-select]');
        const results = row.querySelector('[data-product-results]');

        const keyword = searchInput.value.trim().toLocaleLowerCase('id-ID');

        results.innerHTML = '';

        if (keyword.length === 0) {
            results.classList.add('hidden');
            return;
        }

        let found = 0;

        Array.from(productSelect.options).forEach(function (option) {

            if (!option.value || option.disabled) {
                return;
            }

            const code = (option.dataset.code || '').toLocaleLowerCase('id-ID');
            const name = (option.dataset.name || '').toLocaleLowerCase('id-ID');

            const match = code.includes(keyword) || name.includes(keyword);

            if (!match) {
                return;
            }

            found++;

            const button = document.createElement('button');

            button.type = 'button';
            button.dataset.selectProduct = option.value;

            button.className =
                'flex w-full items-center justify-between gap-3 border-b border-stone-100 px-4 py-3 text-left transition hover:bg-amber-50';

            const left = document.createElement('div');

            const productName = document.createElement('p');
            productName.className = 'text-sm font-semibold text-stone-900';
            productName.textContent = option.dataset.name;

            const productCode = document.createElement('p');
            productCode.className = 'mt-1 text-xs text-stone-500';
            productCode.textContent = option.dataset.code;

            left.appendChild(productName);
            left.appendChild(productCode);

            const right = document.createElement('div');
            right.className = 'text-right';

            const price = document.createElement('p');
            price.className = 'text-sm font-semibold text-stone-900';
            price.textContent = rupiah(Number(option.dataset.price || 0));

            const stock = document.createElement('p');
            stock.className = 'mt-1 text-xs text-stone-500';
            stock.textContent = 'Stok: ' + option.dataset.stock;

            right.appendChild(price);
            right.appendChild(stock);

            button.appendChild(left);
            button.appendChild(right);

            results.appendChild(button);
        });

        if (found === 0) {
            const empty = document.createElement('p');

            empty.className = 'px-4 py-4 text-sm text-stone-500';
            empty.textContent = 'Produk tidak ditemukan. Coba kata kunci lain.';

            results.appendChild(empty);
        }

        results.classList.remove('hidden');
    }

    // MEMILIH PRODUK DARI HASIL PENCARIAN
    function selectProduct(row, productId) {

        const searchInput = row.querySelector('[data-product-search]');
        const productSelect = row.querySelector('[data-product-select]');
        const results = row.querySelector('[data-product-results]');

        const option = Array.from(productSelect.options).find(function (item) {
            return item.value === String(productId);
        });

        if (!option) {
            return;
        }

        productSelect.value = option.value;

        searchInput.value = option.dataset.code + ' - ' + option.dataset.name;
        searchInput.setCustomValidity('');

        results.classList.add('hidden');

        updateTotals();
    }

    // MENGHITUNG SUBTOTAL SETIAP BARIS
    function updateRow(row) {

        const productSearch = row.querySelector('[data-product-search]');
        const productSelect = row.querySelector('[data-product-select]');
        const quantityInput = row.querySelector('[data-quantity]');
        const info = row.querySelector('[data-product-info]');
        const subtotal = row.querySelector('[data-subtotal]');

        const option = productSelect.selectedOptions[0];

        if (!option || !option.value) {

            productSearch.setCustomValidity(
                productSearch.value.trim()
                    ? 'Pilih produk dari daftar hasil pencarian.'
                    : 'Silakan pilih produk.'
            );

            info.textContent = 'Ketik untuk mencari produk.';
            subtotal.textContent = rupiah(0);

            quantityInput.removeAttribute('max');

            return 0;
        }

        const price = Number(option.dataset.price || 0);
        const stock = Number.parseInt(option.dataset.stock || 0, 10);

        const quantity = Math.max(
            1,
            Number.parseInt(quantityInput.value || '1', 10)
        );

        quantityInput.max = stock;

        productSearch.setCustomValidity('');

        info.textContent =
            option.dataset.code +
            ' · ' +
            option.dataset.name +
            ' · Harga: ' +
            rupiah(price) +
            ' · Stok: ' +
            stock;

        subtotal.textContent = rupiah(price * quantity);

        return price * quantity;
    }

    // MENGHITUNG TOTAL TRANSAKSI
    function updateTotals() {

        let total = 0;

        rows.querySelectorAll('[data-item-row]').forEach(function (row) {
            total += updateRow(row);
        });

        grandTotal.dataset.cents = String(Math.round(total * 100));
        grandTotal.textContent = rupiah(total);

        const isCash = paymentMethod.value === 'tunai';
        const isQris = paymentMethod.value === 'qris';

        amountPaid.readOnly = !isCash;

        qrisSimulation.classList.toggle('hidden', !isQris);

        submitSaleLabel.textContent = isQris
            ? 'Konfirmasi QRIS (Simulasi)'
            : 'Simpan dan Bayar';

        if (!isCash) {
            amountPaid.value = total.toFixed(2);
        }

        const paid = Number.parseFloat(amountPaid.value || '0');

        changeDue.textContent = rupiah(
            isCash ? Math.max(0, paid - total) : 0
        );
    }

    // EVENT PENCARIAN PRODUK
    rows.addEventListener('input', function (event) {

        if (event.target.matches('[data-product-search]')) {

            const row = event.target.closest('[data-item-row]');
            const productSelect = row.querySelector('[data-product-select]');

            // Kosongkan pilihan lama saat kata pencarian berubah.
            productSelect.value = '';

            renderProductResults(row);
            updateTotals();
        }

        if (event.target.matches('[data-quantity]')) {
            updateTotals();
        }
    });

    // KLIK HASIL PENCARIAN
    rows.addEventListener('click', function (event) {

        const productButton = event.target.closest('[data-select-product]');

        if (productButton) {

            const row = productButton.closest('[data-item-row]');

            selectProduct(row, productButton.dataset.selectProduct);

            return;
        }

        const removeButton = event.target.closest('[data-remove-item]');

        if (removeButton) {

            const itemRows = rows.querySelectorAll('[data-item-row]');
            const row = removeButton.closest('[data-item-row]');

            if (itemRows.length === 1) {

                row.querySelector('[data-product-search]').value = '';
                row.querySelector('[data-product-select]').value = '';
                row.querySelector('[data-quantity]').value = 1;

                row.querySelector('[data-product-results]').classList.add('hidden');

            } else {
                row.remove();
            }

            updateTotals();
        }
    });

    // MENUTUP DAFTAR SAAT KLIK DI LUAR KOLOM
    document.addEventListener('click', function (event) {

        rows.querySelectorAll('[data-item-row]').forEach(function (row) {

            if (!row.contains(event.target)) {
                row.querySelector('[data-product-results]').classList.add('hidden');
            }

        });
    });

    // TAMBAH BARIS PRODUK
    addItemButton.addEventListener('click', function () {

        const currentRows = rows.querySelectorAll('[data-item-row]');

        if (currentRows.length >= 50) {
            alert('Maksimal 50 baris produk dalam satu transaksi.');
            return;
        }

        const index = Date.now().toString() + currentRows.length;

        const fragment = rowTemplate.content.cloneNode(true);

        const row = fragment.querySelector('[data-item-row]');
        const productSelect = row.querySelector('[data-product-select]');

        productSelect.name = 'items[' + index + '][product_id]';
        productSelect.innerHTML = optionsTemplate.innerHTML;

        row.querySelector('[data-quantity]').name =
            'items[' + index + '][quantity]';

        rows.appendChild(fragment);

        updateTotals();
    });

    // METODE PEMBAYARAN
    paymentMethod.addEventListener('change', updateTotals);
    amountPaid.addEventListener('input', updateTotals);

    // JENIS PELANGGAN
    document.querySelectorAll('input[name="customer_type"]').forEach(function (input) {

        input.addEventListener('change', function () {

            const isMember = selectedCustomerType() === 'member';

            memberSelectWrap.classList.toggle('hidden', !isMember);

            memberSelect.required = isMember;

            if (!isMember) {
                memberSelect.value = '';
            }
        });
    });

    // VALIDASI MEMBER
    memberSelect.required = selectedCustomerType() === 'member';

    // HITUNG TOTAL AWAL
    updateTotals();

});
</script>
@endsection