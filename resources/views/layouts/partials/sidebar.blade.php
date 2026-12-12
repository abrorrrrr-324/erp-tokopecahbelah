@props(['menu' => [], 'config' => []])

<aside id="app-sidebar"
    class="app-sidebar {{ $config['sidebar_class'] ?? 'bg-slate-950 text-slate-200' }}"
    aria-label="Navigasi utama">
    <div class="sidebar-brand">
        <div class="store-logo" aria-hidden="true">
            <img class="store-logo-full" src="{{ asset('store-logo-full.png') }}" alt="Toko Pecah Belah">
            <img class="store-logo-icon" src="{{ asset('store-logo-icon.png') }}" alt="">
        </div>
    </div>

    <button id="sidebar-collapse" type="button" class="sidebar-collapse" aria-label="Tutup sidebar" title="Tutup sidebar">
        <svg class="collapse-icon" viewBox="0 0 24 24" fill="none" aria-hidden="true">
            <path d="M15 18L9 12L15 6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
        </svg>
    </button>

    <nav class="sidebar-nav">
        @foreach ($menu as $item)
            @php
                $href = $item['route'] ? route($item['route']) : '#';
                $active = $item['active'] ?? false;
                $icon = $item['route'] ?? '';
                $label = strtolower($item['label']);
                $iconName = match (true) {
                    str_ends_with($icon, '.dashboard') => 'dashboard',
                    str_contains($icon, '.katalog') || str_contains($icon, '.cek-stok') => 'catalog',
                    str_contains($icon, '.customer') || str_contains($label, 'customer') => 'users',
                    str_contains($icon, '.supplier') || str_contains($label, 'supplier') => 'truck',
                    str_contains($icon, '.kasir') || str_contains($label, 'kasir') => 'cashier',
                    str_contains($icon, '.transaksi') || str_contains($icon, '.pos') || str_contains($label, 'transaksi') => 'receipt',
                    str_contains($icon, '.pembelian') || str_contains($icon, '.pesanan') => 'cart',
                    str_contains($icon, '.stok') || str_contains($label, 'stok') || str_contains($label, 'pengecekan') || str_contains($label, 'update qty') || str_contains($label, 'mutasi') => 'box',
                    str_contains($icon, '.laporan') || str_contains($label, 'laporan') => 'chart',
                    str_contains($icon, '.audit') || str_contains($icon, '.penerimaan') || str_contains($label, 'audit') || str_contains($label, 'penerimaan') => 'document',
                    str_contains($icon, '.transaksi') && str_contains($label, 'riwayat') => 'history',
                    str_contains($label, 'riwayat') || str_contains($label, 'informasi') || str_contains($label, 'status') => 'history',
                    str_contains($label, 'pesanan') => 'receipt',
                    str_contains($label, 'katalog') => 'catalog',
                    default => 'circle',
                };
            @endphp
            <a href="{{ $href }}"
                class="sidebar-link {{ $active ? 'is-active' : '' }}"
                title="{{ $item['label'] }}"
                @if (!$item['route']) aria-disabled="true" @endif>
                <span class="sidebar-icon" aria-hidden="true">
                    @switch($iconName)
                        @case('dashboard')
                            <svg viewBox="0 0 24 24" fill="none"><rect x="3" y="3" width="7" height="7" rx="1.5" fill="currentColor"/><rect x="14" y="3" width="7" height="7" rx="1.5" fill="currentColor"/><rect x="3" y="14" width="7" height="7" rx="1.5" fill="currentColor"/><rect x="14" y="14" width="7" height="7" rx="1.5" fill="currentColor"/></svg>
                            @break
                        @case('catalog')
                        @case('box')
                            <svg viewBox="0 0 24 24" fill="none"><path d="M4 7L12 3L20 7V17L12 21L4 17V7Z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/><path d="M4 7L12 11L20 7M12 11V21" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/></svg>
                            @break
                        @case('users')
                            <svg viewBox="0 0 24 24" fill="none"><circle cx="9" cy="8" r="3" stroke="currentColor" stroke-width="1.8"/><circle cx="17" cy="9" r="2.5" stroke="currentColor" stroke-width="1.8"/><path d="M3 19C3 15.7 5.7 13 9 13C12.3 13 15 15.7 15 19M14 14C15 13.4 16.1 13 17.4 13C19.9 13 22 15.1 22 17.6V19" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>
                            @break
                        @case('truck')
                            <svg viewBox="0 0 24 24" fill="none"><path d="M3 6H15V16H3V6ZM15 10H18L21 13V16H15V10Z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/><circle cx="7" cy="17" r="2" fill="white" stroke="currentColor" stroke-width="1.8"/><circle cx="18" cy="17" r="2" fill="white" stroke="currentColor" stroke-width="1.8"/></svg>
                            @break
                        @case('cashier')
                            <svg viewBox="0 0 24 24" fill="none"><circle cx="12" cy="7" r="4" stroke="currentColor" stroke-width="1.8"/><path d="M4 21V19C4 15.7 7.6 13 12 13C16.4 13 20 15.7 20 19V21" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/><path d="M12 14V21" stroke="currentColor" stroke-width="1.8"/></svg>
                            @break
                        @case('receipt')
                        @case('document')
                            <svg viewBox="0 0 24 24" fill="none"><path d="M6 3H18V21L15.5 19L13 21L10.5 19L8 21L6 19V3Z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/><path d="M9 8H15M9 12H15M9 16H13" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>
                            @break
                        @case('cart')
                            <svg viewBox="0 0 24 24" fill="none"><path d="M3 4H5L7 16H18L21 7H7" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/><circle cx="9" cy="20" r="1.5" fill="currentColor"/><circle cx="17" cy="20" r="1.5" fill="currentColor"/></svg>
                            @break
                        @case('chart')
                            <svg viewBox="0 0 24 24" fill="none"><path d="M4 20V10M10 20V4M16 20V13M22 20H2" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>
                            @break
                        @case('history')
                            <svg viewBox="0 0 24 24" fill="none"><path d="M3 12A9 9 0 1 0 6 5.3L3 8" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/><path d="M3 3V8H8M12 7V12L16 14" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
                            @break
                        @default
                            <svg viewBox="0 0 24 24" fill="none"><circle cx="12" cy="12" r="8" stroke="currentColor" stroke-width="1.8"/></svg>
                    @endswitch
                </span>
                <span class="sidebar-label">{{ $item['label'] }}</span>
            </a>
        @endforeach
    </nav>

    <div class="sidebar-footer">
        <form id="logout-form" action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="button" id="logout-trigger" class="sidebar-link sidebar-logout" title="Logout">
                <span class="sidebar-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none"><path d="M14 8V5H4V19H14V16M10 12H21M18 9L21 12L18 15" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
                </span>
                <span class="sidebar-label">Logout</span>
            </button>
        </form>
    </div>
</aside>

<button id="sidebar-backdrop" type="button" class="sidebar-backdrop" aria-label="Tutup menu"></button>

<div id="logout-modal" class="fixed inset-0 z-[70] hidden items-center justify-center bg-slate-950/60 p-4" role="dialog" aria-modal="true">
    <div class="w-full max-w-sm rounded-2xl bg-white p-6 shadow-2xl">
        <p class="text-lg font-semibold text-slate-900">Apakah anda yakin ingin logout?</p>
        <div class="mt-6 flex justify-end gap-3">
            <button type="button" id="cancel-logout" class="rounded-xl border border-slate-300 px-4 py-2 text-sm font-medium text-slate-700">Tidak</button>
            <button type="button" id="confirm-logout" class="rounded-xl bg-amber-500 px-4 py-2 text-sm font-semibold text-slate-900">Yakin</button>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const sidebar = document.getElementById('app-sidebar');
        const shell = document.querySelector('[data-dashboard-shell]');
        const collapseButton = document.getElementById('sidebar-collapse');
        const backdrop = document.getElementById('sidebar-backdrop');
        const mobileTrigger = document.getElementById('sidebar-mobile-trigger');

        function setCollapsed(collapsed) {
            sidebar.classList.toggle('is-collapsed', collapsed);
            shell?.classList.toggle('sidebar-collapsed', collapsed);
            localStorage.setItem('dashboard-sidebar-collapsed', collapsed ? '1' : '0');
            collapseButton?.setAttribute('aria-label', collapsed ? 'Buka sidebar' : 'Tutup sidebar');
            collapseButton?.setAttribute('title', collapsed ? 'Buka sidebar' : 'Tutup sidebar');
        }

        if (window.innerWidth >= 1024) {
            setCollapsed(localStorage.getItem('dashboard-sidebar-collapsed') === '1');
        }

        collapseButton?.addEventListener('click', function () {
            if (window.innerWidth < 1024) {
                sidebar.classList.remove('is-mobile-open');
                backdrop.classList.remove('is-visible');
                return;
            }
            setCollapsed(!sidebar.classList.contains('is-collapsed'));
        });

        mobileTrigger?.addEventListener('click', function () {
            sidebar.classList.add('is-mobile-open');
            backdrop.classList.add('is-visible');
        });

        backdrop?.addEventListener('click', function () {
            sidebar.classList.remove('is-mobile-open');
            backdrop.classList.remove('is-visible');
        });

        const modal = document.getElementById('logout-modal');
        const trigger = document.getElementById('logout-trigger');
        const cancelBtn = document.getElementById('cancel-logout');
        const confirmBtn = document.getElementById('confirm-logout');
        const form = document.getElementById('logout-form');

        trigger?.addEventListener('click', function (event) {
            event.preventDefault();
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        });
        cancelBtn?.addEventListener('click', function () {
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        });
        confirmBtn?.addEventListener('click', function () {
            form.submit();
        });
        modal?.addEventListener('click', function (event) {
            if (event.target === modal) {
                modal.classList.add('hidden');
                modal.classList.remove('flex');
            }
        });
    });
</script>
