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
            <section class="space-y-5">
                <div class="rounded-3xl border border-stone-200 bg-white p-5 shadow-sm sm:p-6">
                    <div class="flex items-center justify-between gap-3">
                        <div>
                            <h2 class="text-lg font-bold text-stone-900">Pelanggan</h2>
                            <p class="mt-1 text-sm text-stone-500">Pilih pembeli umum atau anggota customer member.</p>
                        </div>
                    </div>

                    <div class="mt-5 grid gap-3 sm:grid-cols-2">
                        <label class="flex cursor-pointer items-center gap-3 rounded-2xl border border-stone-200 p-4 has-[:checked]:border-amber-400 has-[:checked]:bg-amber-50">
                            <input type="radio" name="customer_type" value="umum" class="accent-amber-500" @checked(old('customer_type', 'umum') === 'umum')>
                            <span><span class="block font-semibold text-stone-900">Pembeli Umum</span><span class="mt-1 block text-xs text-stone-500">Pembelian tanpa akun</span></span>
                        </label>
                        <label class="flex cursor-pointer items-center gap-3 rounded-2xl border border-stone-200 p-4 has-[:checked]:border-amber-400 has-[:checked]:bg-amber-50">
                            <input type="radio" name="customer_type" value="member" class="accent-amber-500" @checked(old('customer_type') === 'member')>
                            <span><span class="block font-semibold text-stone-900">Customer Member</span><span class="mt-1 block text-xs text-stone-500">Pelanggan terdaftar</span></span>
                        </label>
                    </div>

                    <div id="member-select-wrap" class="{{ old('customer_type') === 'member' ? '' : 'hidden' }} mt-4">
                        <label for="customer_id" class="mb-1.5 block text-sm font-medium text-stone-700">Pilih member</label>
                        <select name="customer_id" id="customer_id" class="w-full rounded-xl border border-stone-200 bg-stone-50 px-3 py-2.5 text-sm focus:border-amber-400 focus:outline-none">
                            <option value="">Pilih customer member</option>
                            @foreach ($members as $member)
                                <option value="{{ $member->id }}" @selected((string) old('customer_id') === (string) $member->id)>{{ $member->nama }}{{ $member->user?->email ? ' · '.$member->user->email : '' }}</option>
                            @endforeach
                        </select>
                        @if ($members->isEmpty())
                            <p class="mt-2 text-xs text-stone-500">Belum ada customer member aktif.</p>
                        @endif
                    </div>
                </div>

                <div class="rounded-3xl border border-stone-200 bg-white p-5 shadow-sm sm:p-6">
                    <div class="flex flex-wrap items-center justify-between gap-3">
                        <div>
                            <h2 class="text-lg font-bold text-stone-900">Produk yang dibeli</h2>
                            <p class="mt-1 text-sm text-stone-500">Harga dan stok diambil dari katalog saat transaksi disimpan.</p>
                        </div>
                        <button type="button" id="add-item" class="rounded-xl border border-stone-300 px-4 py-2 text-sm font-semibold text-stone-700 transition hover:bg-stone-50">＋ Tambah produk</button>
                    </div>

                    <div id="item-rows" class="mt-5 space-y-4">
                        @php($oldItems = old('items', [['product_id' => '', 'quantity' => 1]]))
                        @foreach ($oldItems as $index => $oldItem)
                            <div data-item-row class="grid gap-3 rounded-2xl border border-stone-200 bg-stone-50 p-4 sm:grid-cols-[minmax(0,1fr)_120px_140px_auto] sm:items-end">
                                <div>
                                    <label class="mb-1.5 block text-xs font-semibold text-stone-600">Produk</label>
                                    <select name="items[{{ $index }}][product_id]" data-product-select required class="w-full rounded-xl border border-stone-200 bg-white px-3 py-2.5 text-sm">
                                        <option value="">Pilih produk</option>
                                        @foreach ($products as $product)
                                            <option
                                                value="{{ $product->id }}"
                                                data-code="{{ $product->sku }}"
                                                data-price="{{ $product->getRawOriginal('harga_jual') }}"
                                                data-stock="{{ $product->stok }}"
                                                @disabled((int) $product->stok < 1)
                                                @selected((string) ($oldItem['product_id'] ?? '') === (string) $product->id)
                                            >
                                                {{ $product->sku }} · {{ $product->nama }} · Rp {{ number_format((float) $product->getRawOriginal('harga_jual'), 0, ',', '.') }} · Stok {{ $product->stok }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <p data-product-info class="mt-1.5 text-xs text-stone-500">Kode, harga jual, dan stok tersedia ditampilkan setelah produk dipilih.</p>
                                </div>
                                <div>
                                    <label class="mb-1.5 block text-xs font-semibold text-stone-600">Kuantitas</label>
                                    <input type="number" name="items[{{ $index }}][quantity]" data-quantity min="1" value="{{ $oldItem['quantity'] ?? 1 }}" required class="w-full rounded-xl border border-stone-200 bg-white px-3 py-2.5 text-sm">
                                </div>
                                <div>
                                    <span class="mb-1.5 block text-xs font-semibold text-stone-600">Subtotal</span>
                                    <p data-subtotal class="rounded-xl bg-white px-3 py-2.5 text-sm font-bold text-stone-900">Rp 0</p>
                                </div>
                                <button type="button" data-remove-item class="rounded-xl border border-stone-200 px-3 py-2.5 text-sm font-semibold text-rose-700 hover:bg-rose-50" aria-label="Hapus produk">Hapus</button>
                            </div>
                        @endforeach
                    </div>
                    @if ($products->isEmpty())
                        <p class="mt-4 rounded-xl bg-amber-50 p-3 text-sm text-amber-800">Belum ada produk aktif untuk dijual.</p>
                    @endif
                </div>
            </section>

            <aside class="space-y-5 xl:sticky xl:top-5">
                <div class="rounded-3xl border border-stone-200 bg-white p-5 shadow-sm">
                    <h2 class="text-lg font-bold text-stone-900">Pembayaran</h2>

                    <label for="payment_method" class="mb-1.5 mt-5 block text-sm font-medium text-stone-700">Metode pembayaran</label>
                    <select name="payment_method" id="payment_method" required class="w-full rounded-xl border border-stone-200 bg-stone-50 px-3 py-2.5 text-sm">
                        <option value="tunai" @selected(old('payment_method', 'tunai') === 'tunai')>Tunai</option>
                        <option value="qris" @selected(old('payment_method') === 'qris')>QRIS</option>
                        <option value="transfer" @selected(old('payment_method') === 'transfer')>Transfer</option>
                    </select>

                    <label for="amount_paid" class="mb-1.5 mt-5 block text-sm font-medium text-stone-700">Jumlah pembayaran</label>
                    <input type="number" name="amount_paid" id="amount_paid" min="0" step="0.01" value="{{ old('amount_paid', '0') }}" required class="w-full rounded-xl border border-stone-200 bg-stone-50 px-3 py-2.5 text-sm">

                    <div class="mt-5 space-y-3 border-t border-stone-200 pt-4">
                        <div class="flex justify-between text-sm text-stone-500"><span>Total belanja</span><span id="grand-total" data-cents="0">Rp 0</span></div>
                        <div class="flex justify-between text-sm text-stone-500"><span>Uang kembalian</span><span id="change-due">Rp 0</span></div>
                    </div>

                    <button type="submit" class="mt-5 w-full rounded-xl bg-amber-400 px-4 py-3 text-sm font-bold text-stone-900 transition hover:bg-amber-300">
                        Simpan dan Bayar
                    </button>
                    <a href="{{ route('kasir.pos') }}" class="mt-3 block text-center text-sm font-semibold text-stone-500 hover:text-stone-800">Kembali ke Penjualan POS</a>
                </div>
            </aside>
        </div>
    </form>

    <template id="product-options-template">
        <option value="">Pilih produk</option>
        @foreach ($products as $product)
            <option value="{{ $product->id }}" data-code="{{ $product->sku }}" data-price="{{ $product->getRawOriginal('harga_jual') }}" data-stock="{{ $product->stok }}" @disabled((int) $product->stok < 1)>
                {{ $product->sku }} · {{ $product->nama }} · Rp {{ number_format((float) $product->getRawOriginal('harga_jual'), 0, ',', '.') }} · Stok {{ $product->stok }}
            </option>
        @endforeach
    </template>

    <template id="item-row-template">
        <div data-item-row class="grid gap-3 rounded-2xl border border-stone-200 bg-stone-50 p-4 sm:grid-cols-[minmax(0,1fr)_120px_140px_auto] sm:items-end">
            <div>
                <label class="mb-1.5 block text-xs font-semibold text-stone-600">Produk</label>
                <select name="items[__INDEX__][product_id]" data-product-select required class="w-full rounded-xl border border-stone-200 bg-white px-3 py-2.5 text-sm"></select>
                <p data-product-info class="mt-1.5 text-xs text-stone-500">Kode, harga jual, dan stok tersedia ditampilkan setelah produk dipilih.</p>
            </div>
            <div>
                <label class="mb-1.5 block text-xs font-semibold text-stone-600">Kuantitas</label>
                <input type="number" name="items[__INDEX__][quantity]" data-quantity min="1" value="1" required class="w-full rounded-xl border border-stone-200 bg-white px-3 py-2.5 text-sm">
            </div>
            <div><span class="mb-1.5 block text-xs font-semibold text-stone-600">Subtotal</span><p data-subtotal class="rounded-xl bg-white px-3 py-2.5 text-sm font-bold text-stone-900">Rp 0</p></div>
            <button type="button" data-remove-item class="rounded-xl border border-stone-200 px-3 py-2.5 text-sm font-semibold text-rose-700 hover:bg-rose-50" aria-label="Hapus produk">Hapus</button>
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
            const memberSelectWrap = document.getElementById('member-select-wrap');
            const memberSelect = document.getElementById('customer_id');
            const formatter = new Intl.NumberFormat('id-ID', { maximumFractionDigits: 0 });

            function rupiah(value) {
                return 'Rp ' + formatter.format(value);
            }

            function selectedPaymentType() {
                return document.querySelector('input[name="customer_type"]:checked')?.value ?? 'umum';
            }

            function updateRow(row) {
                const productSelect = row.querySelector('[data-product-select]');
                const quantityInput = row.querySelector('[data-quantity]');
                const option = productSelect.selectedOptions[0];
                const info = row.querySelector('[data-product-info]');
                const quantity = Math.max(1, Number.parseInt(quantityInput.value || '1', 10));

                if (!option || !option.value) {
                    quantityInput.removeAttribute('max');
                    info.textContent = 'Kode, harga jual, dan stok tersedia ditampilkan setelah produk dipilih.';
                    row.querySelector('[data-subtotal]').textContent = rupiah(0);
                    return 0;
                }

                const price = Number.parseFloat(option.dataset.price || '0');
                const stock = Number.parseInt(option.dataset.stock || '0', 10);
                quantityInput.max = stock;
                info.textContent = 'Kode: ' + option.dataset.code + ' · Harga jual: ' + rupiah(price) + ' · Stok tersedia: ' + stock;
                row.querySelector('[data-subtotal]').textContent = rupiah(price * quantity);

                return price * quantity;
            }

            function updateTotals() {
                let total = 0;
                rows.querySelectorAll('[data-item-row]').forEach(function (row) {
                    total += updateRow(row);
                });

                grandTotal.dataset.cents = String(Math.round(total * 100));
                grandTotal.textContent = rupiah(total);

                if (paymentMethod.value !== 'tunai') {
                    amountPaid.value = total.toFixed(2);
                }

                const paid = Number.parseFloat(amountPaid.value || '0');
                changeDue.textContent = rupiah(paymentMethod.value === 'tunai' ? Math.max(0, paid - total) : 0);
            }

            rows.addEventListener('change', updateTotals);
            rows.addEventListener('input', updateTotals);
            paymentMethod.addEventListener('change', updateTotals);
            amountPaid.addEventListener('input', updateTotals);

            document.querySelectorAll('input[name="customer_type"]').forEach(function (input) {
                input.addEventListener('change', function () {
                    const isMember = selectedPaymentType() === 'member';
                    memberSelectWrap.classList.toggle('hidden', !isMember);
                    memberSelect.required = isMember;
                    if (!isMember) memberSelect.value = '';
                });
            });

            addItemButton.addEventListener('click', function () {
                const currentRows = rows.querySelectorAll('[data-item-row]');
                if (currentRows.length >= 50) return;

                const index = Date.now().toString() + currentRows.length;
                const fragment = rowTemplate.content.cloneNode(true);
                const row = fragment.querySelector('[data-item-row]');
                const productSelect = row.querySelector('[data-product-select]');
                productSelect.name = 'items[' + index + '][product_id]';
                productSelect.innerHTML = optionsTemplate.innerHTML;
                row.querySelector('[data-quantity]').name = 'items[' + index + '][quantity]';
                rows.appendChild(fragment);
            });

            rows.addEventListener('click', function (event) {
                const removeButton = event.target.closest('[data-remove-item]');
                if (!removeButton) return;

                const itemRows = rows.querySelectorAll('[data-item-row]');
                const row = removeButton.closest('[data-item-row]');

                if (itemRows.length === 1) {
                    row.querySelector('[data-product-select]').value = '';
                    row.querySelector('[data-quantity]').value = 1;
                } else {
                    row.remove();
                }

                updateTotals();
            });

            memberSelect.required = selectedPaymentType() === 'member';
            updateTotals();
        });
    </script>
@endsection
