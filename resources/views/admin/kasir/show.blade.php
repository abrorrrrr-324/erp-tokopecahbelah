@extends('layouts.dashboard')

@section('title', 'Detail Kasir')
@section('page_kicker', 'Admin')
@section('page_title', 'Detail Kasir')

@section('content')
    <div class="mx-auto max-w-3xl rounded-3xl border border-stone-200 bg-white p-6 shadow-sm">
        <div class="mb-6 flex items-center justify-between">
            <div><p class="text-sm text-stone-500">Informasi akun kasir</p><h2 class="text-2xl font-bold text-stone-900">{{ $cashier->name }}</h2></div>
            <a href="{{ route('admin.kasir') }}" class="rounded-xl border border-stone-200 px-4 py-2.5 text-sm font-semibold text-stone-700 hover:bg-stone-50">Kembali</a>
        </div>
        <div class="grid gap-4 md:grid-cols-2">
            <div class="rounded-2xl bg-stone-50 p-4"><p class="text-sm text-stone-500">Nama</p><p class="mt-2 text-lg font-bold text-stone-900">{{ $cashier->name }}</p></div>
            <div class="rounded-2xl bg-stone-50 p-4"><p class="text-sm text-stone-500">Email</p><p class="mt-2 text-lg font-bold text-stone-900">{{ $cashier->email }}</p></div>
            <div class="rounded-2xl bg-stone-50 p-4"><p class="text-sm text-stone-500">Role</p><p class="mt-2 text-lg font-bold text-stone-900">Kasir</p></div>
            <div class="rounded-2xl bg-stone-50 p-4"><p class="text-sm text-stone-500">Dibuat</p><p class="mt-2 text-lg font-bold text-stone-900">{{ $cashier->created_at?->translatedFormat('d M Y') ?? '-' }}</p></div>
        </div>
        <div class="mt-6 flex justify-end">
            <a href="{{ route('admin.kasir.edit', $cashier) }}" class="rounded-xl bg-amber-500 px-4 py-2.5 text-sm font-semibold text-stone-900 hover:bg-amber-400">Edit Kasir</a>
        </div>
    </div>
@endsection
