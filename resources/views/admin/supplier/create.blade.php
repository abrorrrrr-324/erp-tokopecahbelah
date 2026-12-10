@extends('layouts.dashboard')

@section('title', 'Tambah Supplier')
@section('page_kicker', 'Admin')
@section('page_title', 'Tambah Supplier')

@section('content')
    <div class="mx-auto max-w-2xl rounded-3xl border border-stone-200 bg-white p-6 shadow-sm">
        <div class="mb-6 flex items-center justify-between">
            <div>
                <p class="text-sm text-stone-500">Form supplier baru</p>
                <h2 class="text-2xl font-bold text-stone-900">Data Baru</h2>
            </div>
            <a href="{{ route('admin.supplier') }}" class="rounded-xl border border-stone-200 px-4 py-2.5 text-sm font-semibold text-stone-700 hover:bg-stone-50">
                Kembali
            </a>
        </div>

        <form action="{{ route('admin.supplier.store') }}" method="POST" class="space-y-5">
            @csrf

            <div>
                <label class="mb-1 block text-sm font-medium text-stone-700">Nama perusahaan</label>
                <input type="text" name="name" value="{{ old('name') }}" class="w-full rounded-xl border border-stone-200 bg-stone-50 px-3 py-2.5 text-sm focus:border-amber-500 focus:outline-none" placeholder="Masukkan nama supplier" required>
            </div>

            <div>
                <label class="mb-1 block text-sm font-medium text-stone-700">Email</label>
                <input type="email" name="email" value="{{ old('email') }}" class="w-full rounded-xl border border-stone-200 bg-stone-50 px-3 py-2.5 text-sm focus:border-amber-500 focus:outline-none" placeholder="supplier@email.com" required>
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label class="mb-1 block text-sm font-medium text-stone-700">Kontak Person</label>
                    <input type="text" name="kontak_person" value="{{ old('kontak_person') }}" class="w-full rounded-xl border border-stone-200 bg-stone-50 px-3 py-2.5 text-sm focus:border-amber-500 focus:outline-none" placeholder="Nama penanggung jawab">
                </div>
                <div>
                    <label class="mb-1 block text-sm font-medium text-stone-700">Nomor Telepon</label>
                    <input type="text" name="telepon" value="{{ old('telepon') }}" class="w-full rounded-xl border border-stone-200 bg-stone-50 px-3 py-2.5 text-sm focus:border-amber-500 focus:outline-none" placeholder="08xxxxxxxxxx">
                </div>
            </div>

            <div>
                <label class="mb-1 block text-sm font-medium text-stone-700">Alamat Supplier</label>
                <textarea name="alamat" rows="3" class="w-full rounded-xl border border-stone-200 bg-stone-50 px-3 py-2.5 text-sm focus:border-amber-500 focus:outline-none" placeholder="Alamat lengkap supplier">{{ old('alamat') }}</textarea>
            </div>

            <div>
                <label class="mb-1 block text-sm font-medium text-stone-700">Deskripsi / Detail Supplier</label>
                <textarea name="deskripsi" rows="4" class="w-full rounded-xl border border-stone-200 bg-stone-50 px-3 py-2.5 text-sm focus:border-amber-500 focus:outline-none" placeholder="Contoh: Menyediakan barang elektronik, furnitur, atau bahan baku">{{ old('deskripsi') }}</textarea>
            </div>

            <div>
                <label class="mb-1 block text-sm font-medium text-stone-700">Password</label>
                <input type="password" name="password" class="w-full rounded-xl border border-stone-200 bg-stone-50 px-3 py-2.5 text-sm focus:border-amber-500 focus:outline-none" required>
            </div>

            <div>
                <label class="mb-1 block text-sm font-medium text-stone-700">Konfirmasi Password</label>
                <input type="password" name="password_confirmation" class="w-full rounded-xl border border-stone-200 bg-stone-50 px-3 py-2.5 text-sm focus:border-amber-500 focus:outline-none" required>
            </div>

            <button type="submit" class="w-full rounded-xl bg-amber-500 px-4 py-2.5 text-sm font-semibold text-stone-900 hover:bg-amber-400">
                Simpan Supplier
            </button>
        </form>
    </div>
@endsection
