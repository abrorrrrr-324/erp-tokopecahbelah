@extends('layouts.dashboard')

@section('title', 'Edit Kasir')
@section('page_kicker', 'Admin')
@section('page_title', 'Edit Kasir')

@section('content')
    <div class="mx-auto max-w-2xl rounded-3xl border border-stone-200 bg-white p-6 shadow-sm">
        <div class="mb-6"><p class="text-sm text-stone-500">Ubah data kasir</p><h2 class="text-2xl font-bold text-stone-900">{{ $cashier->name }}</h2></div>
        <form action="{{ route('admin.kasir.update', $cashier) }}" method="POST" class="space-y-5">
            @csrf
            @method('PUT')
            @if ($errors->any())
                <div class="rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">
                    <ul class="list-inside list-disc">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
                </div>
            @endif
            <div><label class="mb-1 block text-sm font-medium text-stone-700">Nama lengkap</label><input type="text" name="name" value="{{ old('name', $cashier->name) }}" class="w-full rounded-xl border border-stone-200 bg-stone-50 px-3 py-2.5 text-sm focus:border-amber-500 focus:outline-none" required></div>
            <div><label class="mb-1 block text-sm font-medium text-stone-700">Email</label><input type="email" name="email" value="{{ old('email', $cashier->email) }}" class="w-full rounded-xl border border-stone-200 bg-stone-50 px-3 py-2.5 text-sm focus:border-amber-500 focus:outline-none" required></div>
            <div><label class="mb-1 block text-sm font-medium text-stone-700">Password Baru</label><input type="password" name="password" class="w-full rounded-xl border border-stone-200 bg-stone-50 px-3 py-2.5 text-sm focus:border-amber-500 focus:outline-none"><p class="mt-1 text-xs text-stone-500">Kosongkan jika tidak ingin mengubah password.</p></div>
            <div><label class="mb-1 block text-sm font-medium text-stone-700">Konfirmasi Password Baru</label><input type="password" name="password_confirmation" class="w-full rounded-xl border border-stone-200 bg-stone-50 px-3 py-2.5 text-sm focus:border-amber-500 focus:outline-none"></div>
            <button type="button" onclick="window.history.back()" class="w-full rounded-xl border border-stone-300 px-4 py-2.5 text-sm font-semibold text-stone-700 hover:bg-stone-100">Batal</button>
            <button type="submit" class="w-full rounded-xl bg-amber-500 px-4 py-2.5 text-sm font-semibold text-stone-900 hover:bg-amber-400">Simpan Perubahan</button>
        </form>
    </div>
@endsection
