@extends('layouts.dashboard')

@section('title', 'Edit Supplier')
@section('page_kicker', 'Admin')
@section('page_title', 'Edit Supplier')

@section('content')
    <div class="mx-auto max-w-2xl rounded-3xl border border-stone-200 bg-white p-6 shadow-sm">
        <div class="mb-6 flex items-center justify-between">
            <div>
                <p class="text-sm text-stone-500">Ubah data supplier</p>
                <h2 class="text-2xl font-bold text-stone-900">{{ $supplier->name }}</h2>
            </div>
        </div>

        <form action="{{ route('admin.supplier.update', $supplier) }}" method="POST" class="space-y-5">
            @csrf
            @method('PUT')

            <div>
                <label class="mb-1 block text-sm font-medium text-stone-700">Nama perusahaan</label>
                <input type="text" name="name" value="{{ old('name', $supplier->name) }}" class="w-full rounded-xl border border-stone-200 bg-stone-50 px-3 py-2.5 text-sm focus:border-amber-500 focus:outline-none" required>
            </div>

            <div>
                <label class="mb-1 block text-sm font-medium text-stone-700">Email</label>
                <input type="email" name="email" value="{{ old('email', $supplier->email) }}" class="w-full rounded-xl border border-stone-200 bg-stone-50 px-3 py-2.5 text-sm focus:border-amber-500 focus:outline-none" required>
            </div>

            @php($supplierProfile = $supplier->supplierProfile)
            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label class="mb-1 block text-sm font-medium text-stone-700">Kontak Person</label>
                    <input type="text" name="kontak_person" value="{{ old('kontak_person', $supplierProfile?->kontak_person) }}" class="w-full rounded-xl border border-stone-200 bg-stone-50 px-3 py-2.5 text-sm focus:border-amber-500 focus:outline-none" placeholder="Nama penanggung jawab">
                </div>
                <div>
                    <label class="mb-1 block text-sm font-medium text-stone-700">Nomor Telepon</label>
                    <input type="text" name="telepon" value="{{ old('telepon', $supplierProfile?->telepon) }}" class="w-full rounded-xl border border-stone-200 bg-stone-50 px-3 py-2.5 text-sm focus:border-amber-500 focus:outline-none" placeholder="08xxxxxxxxxx">
                </div>
            </div>

            <div>
                <label class="mb-1 block text-sm font-medium text-stone-700">Alamat Supplier</label>
                <textarea name="alamat" rows="3" class="w-full rounded-xl border border-stone-200 bg-stone-50 px-3 py-2.5 text-sm focus:border-amber-500 focus:outline-none">{{ old('alamat', $supplierProfile?->alamat) }}</textarea>
            </div>

            <div>
                <label class="mb-1 block text-sm font-medium text-stone-700">Deskripsi / Detail Supplier</label>
                <textarea name="deskripsi" rows="4" class="w-full rounded-xl border border-stone-200 bg-stone-50 px-3 py-2.5 text-sm focus:border-amber-500 focus:outline-none" placeholder="Jenis barang atau jasa yang disediakan">{{ old('deskripsi', $supplierProfile?->deskripsi) }}</textarea>
            </div>

            <div>
                <label class="mb-1 block text-sm font-medium text-stone-700">Password Baru</label>
                <input type="password" name="password" class="w-full rounded-xl border border-stone-200 bg-stone-50 px-3 py-2.5 text-sm focus:border-amber-500 focus:outline-none">
            </div>

            <div>
                <label class="mb-1 block text-sm font-medium text-stone-700">Konfirmasi Password Baru</label>
                <input type="password" name="password_confirmation" class="w-full rounded-xl border border-stone-200 bg-stone-50 px-3 py-2.5 text-sm focus:border-amber-500 focus:outline-none">
            </div>

            <button type="button" onclick="window.history.back()" class="w-full rounded-xl border border-stone-300 px-4 py-2.5 text-sm font-semibold text-stone-700 hover:bg-stone-100">
                Batal
            </button>

            <button type="submit" class="w-full rounded-xl bg-amber-500 px-4 py-2.5 text-sm font-semibold text-stone-900 hover:bg-amber-400">
                Simpan Perubahan
            </button>
        </form>
    </div>
@endsection
