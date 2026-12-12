@php
    $user = auth()->user();
    $roleKey = strtolower(trim((string) ($user?->role ?? 'customer_member')));

    $roleKey = match ($roleKey) {
        'gudang', 'kepala_gudang', 'kepala gudang' => 'kepala_gudang',
        'customer', 'costumer' => 'customer_member',
        'suplier' => 'supplier',
        default => $roleKey,
    };

    $menuByRole = [
        'admin' => [
            ['label' => 'Dashboard', 'icon' => '🏠', 'route' => 'admin.dashboard'],
            ['label' => 'Master Katalog', 'icon' => '📦', 'route' => 'admin.katalog'],
            ['label' => 'Master Customer', 'icon' => '👥', 'route' => 'admin.customer'],
            ['label' => 'Master Supplier', 'icon' => '🏭', 'route' => 'admin.supplier'],
            ['label' => 'Master Kasir', 'icon' => '🧑‍💼', 'route' => 'admin.kasir'],
            ['label' => 'Transaksi', 'icon' => '🧾', 'route' => 'admin.transaksi'],
            ['label' => 'Pembelian', 'icon' => '🛒', 'route' => 'admin.pembelian'],
            ['label' => 'Stok', 'icon' => '📊', 'route' => 'admin.stok'],
            ['label' => 'Laporan', 'icon' => '📈', 'route' => 'admin.laporan'],
        ],
        'kepala_gudang' => [
            ['label' => 'Dashboard', 'icon' => '🏠', 'route' => 'gudang.dashboard'],
            ['label' => 'Katalog Barang', 'icon' => '📦', 'route' => 'gudang.katalog'],
            ['label' => 'Real Stok', 'icon' => '📊', 'route' => 'gudang.cek-stok'],
            ['label' => 'Kelola Stok', 'icon' => '🧮', 'route' => null],
            ['label' => 'Pengecekan', 'icon' => '🔍', 'route' => null],
            ['label' => 'Update Qty', 'icon' => '✏️', 'route' => null],
            ['label' => 'Audit Log', 'icon' => '📝', 'route' => 'gudang.log-audit.index'],
            ['label' => 'Mutasi Keluar', 'icon' => '🚚', 'route' => null],
            ['label' => 'Penerimaan Barang', 'icon' => '📥', 'route' => 'gudang.penerimaan'],
            ['label' => 'Laporan Stok dan Mutasi Barang', 'icon' => '📈', 'route' => 'gudang.laporan-stok'],
        ],
        'kasir' => [
            ['label' => 'Dashboard', 'icon' => '🏠', 'route' => 'kasir.dashboard'],
            ['label' => 'Transaksi Penjualan', 'icon' => '🧾', 'route' => 'kasir.pos'],
            ['label' => 'Riwayat Transaksi', 'icon' => '🕘', 'route' => 'kasir.transaksi'],
            ['label' => 'Laporan Penjualan', 'icon' => '📈', 'route' => 'kasir.laporan'],
            ['label' => 'Status Stok', 'icon' => '📦', 'route' => 'kasir.stok'],
        ],
        'supplier' => [
            ['label' => 'Dashboard', 'icon' => '🏠', 'route' => 'supplier.dashboard'],
            ['label' => 'Pesanan Pembelian', 'icon' => '🧾', 'route' => 'supplier.pesanan'],
            ['label' => 'Katalog Saya', 'icon' => '📦', 'route' => 'supplier.katalog'],
        ],
        'customer_member' => [
            ['label' => 'Dashboard', 'icon' => '🏠', 'route' => 'customer.dashboard'],
            ['label' => 'Katalog', 'icon' => '🛍️', 'route' => 'customer.katalog'],
            ['label' => 'Pesanan', 'icon' => '🧾', 'route' => null],
            ['label' => 'Status', 'icon' => '📊', 'route' => null],
            ['label' => 'Riwayat', 'icon' => '🕘', 'route' => null],
            ['label' => 'Informasi', 'icon' => '🔔', 'route' => null],
        ],
    ];

    $roleConfig = [
        'admin' => [
            'label' => 'Admin Toko',
            'sidebar_class' => 'bg-stone-900 text-stone-200',
            'brand_badge_class' => 'bg-amber-400 text-stone-900',
            'nav_active_class' => 'bg-amber-500 text-stone-900',
            'nav_inactive_class' => 'text-stone-300 hover:bg-stone-800 hover:text-white',
            'profile_class' => 'bg-stone-800',
            'profile_label_class' => 'text-stone-400',
            'button_class' => 'bg-amber-500 text-stone-900 hover:bg-amber-400',
            'section_label_class' => 'text-amber-600',
        ],
        'kepala_gudang' => [
            'label' => 'Kepala Gudang',
            'sidebar_class' => 'bg-stone-900 text-stone-200',
            'brand_badge_class' => 'bg-amber-400 text-stone-900',
            'nav_active_class' => 'bg-amber-500 text-stone-900',
            'nav_inactive_class' => 'text-stone-300 hover:bg-stone-800 hover:text-white',
            'profile_class' => 'bg-stone-800',
            'profile_label_class' => 'text-stone-400',
            'button_class' => 'bg-amber-500 text-stone-900 hover:bg-amber-400',
            'section_label_class' => 'text-amber-600',
        ],
        'kasir' => [
            'label' => 'Kasir',
            'sidebar_class' => 'bg-stone-900 text-stone-200',
            'brand_badge_class' => 'bg-amber-400 text-stone-900',
            'nav_active_class' => 'bg-amber-500 text-stone-900',
            'nav_inactive_class' => 'text-stone-300 hover:bg-stone-800 hover:text-white',
            'profile_class' => 'bg-stone-800',
            'profile_label_class' => 'text-stone-400',
            'button_class' => 'bg-amber-500 text-stone-900 hover:bg-amber-400',
            'section_label_class' => 'text-amber-600',
        ],
        'supplier' => [
            'label' => 'Supplier',
            'sidebar_class' => 'bg-stone-900 text-stone-200',
            'brand_badge_class' => 'bg-amber-400 text-stone-900',
            'nav_active_class' => 'bg-amber-500 text-stone-900',
            'nav_inactive_class' => 'text-stone-300 hover:bg-stone-800 hover:text-white',
            'profile_class' => 'bg-stone-800',
            'profile_label_class' => 'text-stone-400',
            'button_class' => 'bg-amber-500 text-stone-900 hover:bg-amber-400',
            'section_label_class' => 'text-amber-600',
        ],
        'customer_member' => [
            'label' => 'Customer Member',
            'sidebar_class' => 'bg-stone-900 text-stone-200',
            'brand_badge_class' => 'bg-amber-400 text-stone-900',
            'nav_active_class' => 'bg-amber-500 text-stone-900',
            'nav_inactive_class' => 'text-stone-300 hover:bg-stone-800 hover:text-white',
            'profile_class' => 'bg-stone-800',
            'profile_label_class' => 'text-stone-400',
            'button_class' => 'bg-amber-500 text-stone-900 hover:bg-amber-400',
            'section_label_class' => 'text-amber-600',
        ],
    ];

    $menu = $menuByRole[$roleKey] ?? $menuByRole['customer_member'];
    $config = $roleConfig[$roleKey] ?? $roleConfig['customer_member'];

    $menu = array_map(function ($item) {
        $item['active'] = !empty($item['route']) && (
            request()->routeIs($item['route']) ||
            request()->routeIs($item['route'].'.*') ||
            request()->routeIs($item['route'].'-*')
        );

        return $item;
    }, $menu);
@endphp

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard')</title>
    <link rel="icon" type="image/png" href="{{ asset('store-logo-icon.png') }}">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body {
            font-family: ui-sans-serif, system-ui, -apple-system, "Segoe UI", sans-serif;
        }
        .dashboard-shell { --sidebar-width: 276px; }
        .dashboard-shell.sidebar-collapsed { --sidebar-width: 86px; }
        .app-sidebar {
            position: sticky; top: 0; z-index: 50;
            width: var(--sidebar-width); height: 100vh; flex: 0 0 var(--sidebar-width);
            overflow: hidden; display: flex; flex-direction: column;
            background: #111827; color: #d1d5db;
            border-right: 1px solid rgba(255,255,255,.08);
            transition: width .25s ease, flex-basis .25s ease, transform .25s ease;
        }
        .app-sidebar.is-collapsed { --sidebar-width: 86px; }
        .sidebar-brand { height: 86px; display: flex; align-items: center; gap: 12px; padding: 14px 20px; border-bottom: 1px solid rgba(255,255,255,.08); }
        .store-logo { height: 58px; flex: 0 0 58px; display: grid; place-items: center; }
        .store-logo-full { display: block; height: 58px; max-width: 210px; object-fit: contain; object-position: left center; }
        .store-logo-icon { display: none; width: 52px; height: 52px; object-fit: contain; }
        .sidebar-brand-copy { display: none; }
        .sidebar-collapse { position: absolute; top: 24px; right: -12px; z-index: 55; width: 28px; height: 28px; border-radius: 9999px; display: grid; place-items: center; color: #e5e7eb; background: #374151; border: 2px solid #111827; box-shadow: 0 4px 12px rgba(15,23,42,.22); }
        .collapse-icon { width: 16px; height: 16px; transition: transform .25s ease; }
        .is-collapsed .collapse-icon { transform: rotate(180deg); }
        .sidebar-nav { flex: 1; min-height: 0; overflow-y: auto; display: flex; flex-direction: column; gap: 4px; padding: 18px 12px; scrollbar-width: thin; }
        .sidebar-link { width: 100%; min-height: 48px; display: flex; align-items: center; gap: 13px; border-radius: 10px; padding: 0 13px; color: #cbd5e1; text-decoration: none; font-size: 14px; font-weight: 650; transition: background .18s ease, color .18s ease, padding .25s ease; }
        .sidebar-link:hover { background: rgba(255,255,255,.07); color: #fff; }
        .sidebar-link.is-active { background: #fbad18; color: #172033; box-shadow: 0 8px 22px rgba(251,173,24,.16); }
        .sidebar-icon { width: 22px; height: 22px; flex: 0 0 22px; display: grid; place-items: center; }
        .sidebar-icon svg { width: 22px; height: 22px; }
        .sidebar-label { white-space: nowrap; overflow: hidden; transition: opacity .16s ease, width .25s ease; }
        .sidebar-footer { padding: 12px; border-top: 1px solid rgba(255,255,255,.08); }
        .sidebar-logout { color: #cbd5e1; background: transparent; border: 0; cursor: pointer; }
        .is-collapsed .sidebar-brand { justify-content: center; padding-inline: 10px; }
        .is-collapsed .store-logo { width: 52px; flex-basis: 52px; }
        .is-collapsed .store-logo-full { display: none; }
        .is-collapsed .store-logo-icon { display: block; }
        .is-collapsed .sidebar-brand-copy, .is-collapsed .sidebar-label { opacity: 0; width: 0; pointer-events: none; }
        .is-collapsed .sidebar-link { justify-content: center; padding-inline: 0; }
        .sidebar-backdrop { display: none; }
        @media (max-width: 1023px) {
            .app-sidebar { position: fixed; left: 0; transform: translateX(-100%); width: 276px; }
            .app-sidebar.is-mobile-open { transform: translateX(0); box-shadow: 18px 0 50px rgba(15,23,42,.28); }
            .sidebar-collapse { right: 10px; top: 29px; }
            .sidebar-collapse .collapse-icon { transform: rotate(180deg); }
            .sidebar-backdrop { position: fixed; inset: 0; z-index: 45; border: 0; background: rgba(15,23,42,.48); }
            .sidebar-backdrop.is-visible { display: block; }
        }
    </style>
</head>

<body class="bg-stone-100 text-stone-800 antialiased">
    <div class="dashboard-shell flex min-h-screen" data-dashboard-shell>
        @include('layouts.partials.sidebar', ['config' => $config, 'menu' => $menu])

        <div class="flex min-h-screen flex-1 flex-col">
            @include('layouts.partials.topbar', ['config' => $config, 'user' => $user])


            @if (session('success'))
                <div id="success-notification"
                    class="mx-6 mt-6 flex items-center justify-between gap-3 rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-700 shadow-sm transition-opacity duration-500 lg:mx-8"
                    role="status">
                    <span>✓ {{ session('success') }}</span>

                    <button type="button" onclick="hideSuccessNotification()"
                        class="text-xl font-bold hover:text-emerald-900" aria-label="Tutup notifikasi">
                        &times;
                    </button>
                </div>

                <script>
                    function hideSuccessNotification() {
                        const notification = document.getElementById('success-notification');

                        if (!notification) return;

                        notification.style.opacity = '0';

                        setTimeout(() => {
                            notification.remove();
                        }, 500);
                    }

                    setTimeout(hideSuccessNotification, 3000);
                </script>
            @endif

            @if (session('error'))
                <div class="mx-6 mt-6 rounded-2xl border border-red-200 bg-red-50 px-4 py-3 text-sm font-medium text-red-700 lg:mx-8"
                    role="alert">
                    {{ session('error') }}
                </div>
            @endif


            <main class="flex-1 p-6 lg:p-8">
                @yield('content')
            </main>

            @include('layouts.partials.footer', ['config' => $config])
        </div>
    </div>
</body>

</html>
