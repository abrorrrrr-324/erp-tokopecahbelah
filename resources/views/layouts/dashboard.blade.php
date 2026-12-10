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
            ['label' => 'Laporan Stok', 'icon' => '📈', 'route' => 'gudang.laporan-stok'],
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
        $item['active'] = !empty($item['route']) && request()->routeIs($item['route']);

        return $item;
    }, $menu);
@endphp

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body {
            font-family: ui-sans-serif, system-ui, -apple-system, "Segoe UI", sans-serif;
        }
    </style>
</head>

<body class="bg-stone-100 text-stone-800 antialiased">
    <div class="flex min-h-screen">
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
