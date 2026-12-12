<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Laporan {{ $periodLabel }}</title>
    <style>
        body { font-family: Arial, sans-serif; color: #1c1917; margin: 24px; font-size: 12px; }
        header { text-align: center; border-bottom: 2px solid #292524; padding-bottom: 12px; margin-bottom: 18px; }
        h1, h2 { margin: 0; }
        .period { margin-top: 5px; color: #57534e; }
        .summary { display: grid; grid-template-columns: repeat(4, 1fr); gap: 10px; margin-bottom: 18px; }
        .card { border: 1px solid #d6d3d1; padding: 10px; }
        .card span { display: block; color: #57534e; margin-bottom: 5px; }
        .card strong { font-size: 15px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #d6d3d1; padding: 7px; text-align: left; }
        th { background: #f5f5f4; }
        td.number, th.number { text-align: right; }
        .actions { margin-bottom: 16px; }
        button { background: #292524; color: white; border: 0; border-radius: 6px; padding: 9px 14px; cursor: pointer; }
        @media print { body { margin: 0; } .actions { display: none; } }
    </style>
</head>
<body>
    <div class="actions"><button type="button" onclick="window.print()">Cetak / Simpan PDF</button></div>
    <header><h1>Laporan Penjualan</h1><p class="period">{{ $periodLabel }}</p></header>

    <div class="summary">
        <div class="card"><span>Total Penjualan</span><strong>Rp {{ number_format($salesTotal, 0, ',', '.') }}</strong></div>
        <div class="card"><span>Jumlah Transaksi</span><strong>{{ number_format($transactionCount, 0, ',', '.') }}</strong></div>
        <div class="card"><span>Rata-rata Transaksi</span><strong>Rp {{ number_format($averageSale, 0, ',', '.') }}</strong></div>
        <div class="card"><span>Barang Terjual</span><strong>{{ number_format($itemsSold, 0, ',', '.') }} unit</strong></div>
    </div>

    <div class="summary">
        <div class="card"><span>Total Pembelian</span><strong>Rp {{ number_format($purchaseTotal, 0, ',', '.') }}</strong></div>
        <div class="card"><span>Pesanan Pembelian</span><strong>{{ number_format($purchaseCount, 0, ',', '.') }}</strong></div>
        <div class="card"><span>Stok Masuk</span><strong>{{ number_format($stockIn, 0, ',', '.') }} unit</strong></div>
        <div class="card"><span>Stok Keluar</span><strong>{{ number_format($stockOut, 0, ',', '.') }} unit</strong></div>
    </div>

    <table style="margin-bottom: 18px;">
        <thead><tr><th>Ringkasan Periode</th><th class="number">Transaksi</th><th class="number">Penjualan</th></tr></thead>
        <tbody>
            @foreach ($breakdown as $row)
                <tr>
                    <td>{{ $row['label'] }}</td>
                    <td class="number">{{ $row['count'] }}</td>
                    <td class="number">Rp {{ number_format($row['total'], 0, ',', '.') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <h2 style="margin: 14px 0 8px;">Rincian Transaksi</h2>
    <table>
        <thead><tr><th>Tanggal</th><th>Kode Transaksi</th><th>Customer</th><th>Kasir</th><th class="number">Total</th></tr></thead>
        <tbody>
            @forelse ($transactions as $transaction)
                <tr>
                    <td>{{ $transaction->tanggal_pesanan->translatedFormat('d/m/Y H:i') }}</td>
                    <td>{{ $transaction->kode_transaksi }}</td>
                    <td>{{ $transaction->nama_pelanggan ?: '-' }}</td>
                    <td>{{ $transaction->cashier?->name ?: '-' }}</td>
                    <td class="number">Rp {{ number_format((float) $transaction->total, 0, ',', '.') }}</td>
                </tr>
            @empty
                <tr><td colspan="5" style="text-align: center;">Tidak ada transaksi pada periode ini.</td></tr>
            @endforelse
        </tbody>
    </table>

    <h2 style="margin: 14px 0 8px;">Laporan Pembelian</h2>
    <table>
        <thead><tr><th>Tanggal</th><th>Supplier</th><th>Status</th><th>Pembayaran</th><th class="number">Total</th></tr></thead>
        <tbody>
            @forelse ($purchaseOrders as $order)
                <tr>
                    <td>{{ $order->tanggal_pesanan->translatedFormat('d/m/Y') }}</td>
                    <td>{{ $order->supplier?->nama ?: '-' }}</td>
                    <td>{{ ucfirst(str_replace('_', ' ', $order->status)) }}</td>
                    <td>{{ ucfirst(str_replace('_', ' ', $order->status_pembayaran ?: '-')) }}</td>
                    <td class="number">Rp {{ number_format((float) $order->total, 0, ',', '.') }}</td>
                </tr>
            @empty
                <tr><td colspan="5" style="text-align: center;">Tidak ada pembelian pada periode ini.</td></tr>
            @endforelse
        </tbody>
    </table>

    <h2 style="margin: 14px 0 8px;">Mutasi Stok</h2>
    <table>
        <thead><tr><th>Tanggal</th><th>Produk</th><th>Jenis</th><th class="number">Jumlah</th></tr></thead>
        <tbody>
            @forelse ($stockMovements as $movement)
                <tr>
                    <td>{{ \Carbon\Carbon::parse($movement->created_at)->translatedFormat('d/m/Y') }}</td>
                    <td>{{ $movement->produk?->nama ?: '-' }}</td>
                    <td>{{ ucfirst($movement->jenis) }}</td>
                    <td class="number">{{ number_format((int) $movement->jumlah, 0, ',', '.') }}</td>
                </tr>
            @empty
                <tr><td colspan="4" style="text-align: center;">Tidak ada mutasi stok pada periode ini.</td></tr>
            @endforelse
        </tbody>
    </table>

    <h2 style="margin: 14px 0 8px;">Persediaan Saat Ini</h2>
    <table>
        <thead><tr><th>Produk</th><th>SKU</th><th class="number">Stok</th></tr></thead>
        <tbody>
            @foreach ($products as $product)
                <tr>
                    <td>{{ $product->nama }}</td>
                    <td>{{ $product->sku ?: '-' }}</td>
                    <td class="number">{{ number_format((int) $product->stok, 0, ',', '.') }} {{ $product->satuan ?: 'unit' }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <h2 style="margin: 14px 0 8px;">Pertambahan Data Master</h2>
    <table>
        <thead><tr><th>Customer Baru</th><th>Kasir Baru</th><th>Supplier Baru</th></tr></thead>
        <tbody><tr><td>{{ $customerCount }} orang</td><td>{{ $cashierCount }} orang</td><td>{{ $supplierCount }} perusahaan</td></tr></tbody>
    </table>
</body>
</html>
