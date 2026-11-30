<?php

namespace App\Http\Controllers;

use App\Models\CustomerProfile;
use App\Models\PergerakanStok;
use App\Models\Product;
use App\Models\SalesTransaction;
use Illuminate\Database\Query\Builder as QueryBuilder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class CashierSalesController extends Controller
{
    private const AVAILABLE_PRODUCT_STATUSES = ['aktif', 'promo'];

    public function dashboard(): View
    {
        $todaySales = SalesTransaction::query()
            ->where('status', 'selesai')
            ->whereDate('tanggal_pesanan', today());
        $todayTotal = (float) (clone $todaySales)->sum('total');
        $todayCount = (clone $todaySales)->count();

        $stats = [
            ['label' => 'Penjualan hari ini', 'value' => $this->rupiah($todayTotal)],
            ['label' => 'Transaksi hari ini', 'value' => (string) $todayCount],
            ['label' => 'Rata-rata transaksi', 'value' => $this->rupiah($todayCount > 0 ? $todayTotal / $todayCount : 0)],
            ['label' => 'Stok perlu perhatian', 'value' => (string) Product::query()
                ->whereIn('status', self::AVAILABLE_PRODUCT_STATUSES)
                ->whereColumn('stok', '<=', 'stok_minimum')
                ->count().' produk'],
        ];

        $recentTransactions = SalesTransaction::query()
            ->withCount('items')
            ->where('status', 'selesai')
            ->latest('tanggal_pesanan')
            ->latest('id')
            ->limit(5)
            ->get();

        return view('kasir.dashboard', compact('stats', 'recentTransactions'));
    }

    public function index(): View
    {
        $todaySales = SalesTransaction::query()
            ->where('status', 'selesai')
            ->whereDate('tanggal_pesanan', today());

        $transactions = SalesTransaction::query()
            ->with(['customer', 'cashier'])
            ->withCount('items')
            ->where('status', 'selesai')
            ->whereDate('tanggal_pesanan', today())
            ->latest('tanggal_pesanan')
            ->latest('id')
            ->paginate(10);

        return view('kasir.pos-index', [
            'transactions' => $transactions,
            'todayCount' => (clone $todaySales)->count(),
            'todayTotal' => (float) (clone $todaySales)->sum('total'),
        ]);
    }

    public function create(): View
    {
        $products = Product::query()
            ->select(['id', 'sku', 'nama', 'harga_jual', 'stok', 'satuan', 'status'])
            ->whereIn('status', self::AVAILABLE_PRODUCT_STATUSES)
            ->orderBy('nama')
            ->get();

        $members = CustomerProfile::query()
            ->where('status', 'aktif')
            ->whereHas('user', fn ($query) => $query->whereIn('role', ['customer_member', 'customer', 'costumer']))
            ->with('user:id,name,email')
            ->orderBy('nama')
            ->get();

        return view('kasir.pos', compact('products', 'members'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'customer_type' => ['required', Rule::in(['umum', 'member'])],
            'customer_id' => [
                'nullable',
                'required_if:customer_type,member',
                'integer',
                Rule::exists('pelanggan', 'id')->where(
                    fn (QueryBuilder $query) => $query->where('status', 'aktif'),
                ),
            ],
            'items' => ['required', 'array', 'min:1', 'max:50'],
            'items.*' => ['required', 'array:product_id,quantity'],
            'items.*.product_id' => [
                'required',
                'integer',
                'distinct',
                Rule::exists('produk', 'id')->where(
                    fn (QueryBuilder $query) => $query->whereIn('status', self::AVAILABLE_PRODUCT_STATUSES),
                ),
            ],
            'items.*.quantity' => ['required', 'integer', 'min:1', 'max:1000000'],
            'payment_method' => ['required', Rule::in(['tunai', 'qris', 'transfer'])],
            'amount_paid' => ['required', 'numeric', 'min:0', 'max:9999999999999.99'],
        ], [
            'customer_id.required_if' => 'Pilih member yang terdaftar.',
            'customer_id.exists' => 'Member tidak ditemukan atau tidak aktif.',
            'items.required' => 'Tambahkan minimal satu produk ke transaksi.',
            'items.min' => 'Tambahkan minimal satu produk ke transaksi.',
            'items.*.product_id.distinct' => 'Produk yang sama hanya boleh dimasukkan satu kali.',
            'items.*.product_id.exists' => 'Produk tidak ditemukan atau tidak aktif.',
            'items.*.quantity.min' => 'Kuantitas produk minimal satu.',
            'payment_method.in' => 'Pilih metode pembayaran yang tersedia.',
        ]);

        $transaction = DB::transaction(function () use ($validated, $request): SalesTransaction {
            $productIds = collect($validated['items'])
                ->pluck('product_id')
                ->map(fn ($productId) => (int) $productId)
                ->sort()
                ->values();

            $products = Product::query()
                ->whereIn('id', $productIds)
                ->orderBy('id')
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            if ($products->count() !== $productIds->count()) {
                throw ValidationException::withMessages([
                    'items' => 'Produk berubah atau tidak lagi tersedia. Periksa kembali transaksi.',
                ]);
            }

            $lineItems = [];
            $totalCents = 0;

            foreach ($validated['items'] as $item) {
                $product = $products->get((int) $item['product_id']);
                $quantity = (int) $item['quantity'];
                $availableStock = (int) $product->getRawOriginal('stok');

                if (! in_array($product->status, self::AVAILABLE_PRODUCT_STATUSES, true)) {
                    throw ValidationException::withMessages([
                        'items' => "Produk {$product->nama} tidak aktif.",
                    ]);
                }

                if ($quantity > $availableStock) {
                    throw ValidationException::withMessages([
                        'items' => "Stok {$product->nama} tidak mencukupi. Sisa stok: {$availableStock}.",
                    ]);
                }

                $unitPriceCents = $this->toCents($product->getRawOriginal('harga_jual'));
                $subtotalCents = $unitPriceCents * $quantity;
                $totalCents += $subtotalCents;

                $lineItems[] = [
                    'product' => $product,
                    'product_code' => $product->sku,
                    'product_name' => $product->nama,
                    'quantity' => $quantity,
                    'unit_price' => $this->fromCents($unitPriceCents),
                    'subtotal' => $this->fromCents($subtotalCents),
                ];
            }

            $paidCents = $this->toCents($validated['amount_paid']);

            if ($paidCents < $totalCents) {
                throw ValidationException::withMessages([
                    'amount_paid' => 'Jumlah pembayaran tidak boleh kurang dari total transaksi.',
                ]);
            }

            if ($validated['payment_method'] !== 'tunai' && $paidCents !== $totalCents) {
                throw ValidationException::withMessages([
                    'amount_paid' => 'Pembayaran non-tunai harus sama dengan total transaksi.',
                ]);
            }

            $customer = null;
            if ($validated['customer_type'] === 'member') {
                $customer = CustomerProfile::query()
                    ->where('status', 'aktif')
                    ->with('user')
                    ->lockForUpdate()
                    ->find((int) $validated['customer_id']);

                if (! $customer || ! $customer->user || ! in_array($customer->user->role, ['customer_member', 'customer', 'costumer'], true)) {
                    throw ValidationException::withMessages([
                        'customer_id' => 'Member tidak ditemukan atau tidak aktif.',
                    ]);
                }
            }

            $sale = SalesTransaction::query()->create([
                'customer_id' => $customer?->id,
                'user_id' => $request->user()->id,
                'tanggal_pesanan' => now(),
                'total' => $this->fromCents($totalCents),
                'status' => 'selesai',
                'kode_transaksi' => null,
                'jenis_pelanggan' => $customer ? 'member' : 'umum',
                'nama_pelanggan' => $customer?->nama ?? 'Pembeli Umum',
                'metode_pembayaran' => $validated['payment_method'],
                'jumlah_bayar' => $this->fromCents($paidCents),
                'uang_kembalian' => $this->fromCents(
                    $validated['payment_method'] === 'tunai' ? $paidCents - $totalCents : 0,
                ),
            ]);

            $transactionCode = 'TRX-'.now()->format('Ymd').'-'.str_pad((string) $sale->id, 6, '0', STR_PAD_LEFT);
            $sale->update(['kode_transaksi' => $transactionCode]);

            foreach ($lineItems as $lineItem) {
                $sale->items()->create([
                    'produk_id' => $lineItem['product']->id,
                    'kode_produk' => $lineItem['product_code'],
                    'nama_produk' => $lineItem['product_name'],
                    'jumlah' => $lineItem['quantity'],
                    'harga' => $lineItem['unit_price'],
                    'subtotal' => $lineItem['subtotal'],
                ]);

                $lineItem['product']->forceFill([
                    'stok' => (int) $lineItem['product']->getRawOriginal('stok') - $lineItem['quantity'],
                ])->save();

                PergerakanStok::query()->create([
                    'produk_id' => $lineItem['product']->id,
                    'jenis' => 'keluar',
                    'jumlah' => $lineItem['quantity'],
                    'referensi_tipe' => 'penjualan',
                    'referensi_id' => $sale->id,
                    'user_id' => $request->user()->id,
                    'catatan' => "Penjualan {$transactionCode}",
                ]);
            }

            return $sale;
        }, attempts: 3);

        return redirect()
            ->route('kasir.transaksi.show', $transaction)
            ->with('success', 'Transaksi berhasil disimpan dan dibayar.');
    }

    public function show(SalesTransaction $salesTransaction): View
    {
        abort_unless($salesTransaction->status === 'selesai', 404);

        $salesTransaction->load(['items.product', 'cashier', 'customer']);

        return view('kasir.struk', ['transaction' => $salesTransaction]);
    }

    public function history(Request $request): View
    {
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'date' => ['nullable', 'date'],
        ]);

        $query = SalesTransaction::query()
            ->with(['customer', 'cashier'])
            ->withCount('items')
            ->where('status', 'selesai')
            ->latest('tanggal_pesanan')
            ->latest('id');

        if (! empty($filters['search'])) {
            $search = trim($filters['search']);
            $query->where(function ($query) use ($search): void {
                $query->where('kode_transaksi', 'like', '%'.$search.'%')
                    ->orWhere('nama_pelanggan', 'like', '%'.$search.'%');
            });
        }

        if (! empty($filters['date'])) {
            $query->whereDate('tanggal_pesanan', $filters['date']);
        }

        return view('kasir.riwayat-transaksi', [
            'transactions' => $query->paginate(20)->withQueryString(),
            'filters' => $filters,
        ]);
    }

    public function receipts(): View
    {
        $transactions = SalesTransaction::query()
            ->with(['customer', 'cashier'])
            ->withCount('items')
            ->where('status', 'selesai')
            ->latest('tanggal_pesanan')
            ->latest('id')
            ->paginate(20);

        return view('kasir.struk-index', compact('transactions'));
    }

    public function report(): View
    {
        $monthStart = now()->startOfMonth();
        $monthEnd = now()->endOfMonth();
        $today = now()->toDateString();

        $todaySales = SalesTransaction::query()
            ->where('status', 'selesai')
            ->whereDate('tanggal_pesanan', $today);
        $monthSales = SalesTransaction::query()
            ->where('status', 'selesai')
            ->whereBetween('tanggal_pesanan', [$monthStart, $monthEnd]);

        $dailyRows = SalesTransaction::query()
            ->selectRaw('DATE(tanggal_pesanan) as sale_date, SUM(total) as total')
            ->where('status', 'selesai')
            ->whereBetween('tanggal_pesanan', [now()->startOfDay()->subDays(6), now()->endOfDay()])
            ->groupByRaw('DATE(tanggal_pesanan)')
            ->get()
            ->keyBy('sale_date');

        $dailySales = collect(range(6, 0))->map(function (int $daysAgo) use ($dailyRows): array {
            $date = now()->startOfDay()->subDays($daysAgo);
            $total = (float) ($dailyRows->get($date->toDateString())?->total ?? 0);

            return [
                'label' => $date->translatedFormat('D'),
                'date' => $date->translatedFormat('d M'),
                'total' => $total,
            ];
        });
        $maxDailyTotal = max(1, (float) $dailySales->max('total'));
        $dailySales = $dailySales->map(function (array $day) use ($maxDailyTotal): array {
            $day['height'] = max(4, (int) round($day['total'] / $maxDailyTotal * 100));

            return $day;
        });

        $paymentBreakdown = (clone $monthSales)
            ->selectRaw('metode_pembayaran, COUNT(*) as transaction_count, SUM(total) as total')
            ->whereNotNull('metode_pembayaran')
            ->groupBy('metode_pembayaran')
            ->get();

        $paymentTotal = max(1, (float) $paymentBreakdown->sum('total'));
        $paymentBreakdown = $paymentBreakdown->map(function ($method) use ($paymentTotal): array {
            return [
                'name' => ucfirst($method->metode_pembayaran),
                'count' => (int) $method->transaction_count,
                'total' => (float) $method->total,
                'percent' => (int) round((float) $method->total / $paymentTotal * 100),
            ];
        });

        $topProducts = DB::table('detail_penjualan')
            ->join('pesanan_penjualan', 'pesanan_penjualan.id', '=', 'detail_penjualan.sales_order_id')
            ->join('produk', 'produk.id', '=', 'detail_penjualan.produk_id')
            ->where('pesanan_penjualan.status', 'selesai')
            ->whereBetween('pesanan_penjualan.tanggal_pesanan', [$monthStart, $monthEnd])
            ->select(
                'produk.sku',
                'produk.nama',
                DB::raw('SUM(detail_penjualan.jumlah) as quantity_sold'),
                DB::raw('SUM(detail_penjualan.subtotal) as sales_total'),
            )
            ->groupBy('produk.sku', 'produk.nama')
            ->orderByDesc('quantity_sold')
            ->limit(5)
            ->get();

        return view('kasir.laporan-penjualan', [
            'todayTotal' => (float) (clone $todaySales)->sum('total'),
            'todayCount' => (clone $todaySales)->count(),
            'todayAverage' => (clone $todaySales)->avg('total') ?? 0,
            'monthTotal' => (float) (clone $monthSales)->sum('total'),
            'dailySales' => $dailySales,
            'paymentBreakdown' => $paymentBreakdown,
            'topProducts' => $topProducts,
        ]);
    }

    public function stock(): View
    {
        $products = Product::query()
            ->select(['id', 'sku', 'nama', 'stok', 'stok_minimum', 'satuan', 'status'])
            ->orderBy('nama')
            ->paginate(25);

        $activeProducts = Product::query()->whereIn('status', self::AVAILABLE_PRODUCT_STATUSES);

        return view('kasir.stok', [
            'products' => $products,
            'availableCount' => (clone $activeProducts)->where('stok', '>', 0)->whereColumn('stok', '>', 'stok_minimum')->count(),
            'lowStockCount' => (clone $activeProducts)->where('stok', '>', 0)->whereColumn('stok', '<=', 'stok_minimum')->count(),
            'outOfStockCount' => (clone $activeProducts)->where('stok', '<=', 0)->count(),
        ]);
    }

    private function toCents(string|int|float $amount): int
    {
        $normalized = number_format((float) $amount, 2, '.', '');
        [$whole, $fraction] = explode('.', $normalized);

        return ((int) $whole * 100) + (int) $fraction;
    }

    private function fromCents(int $amount): string
    {
        return intdiv($amount, 100).'.'.str_pad((string) ($amount % 100), 2, '0', STR_PAD_LEFT);
    }

    private function rupiah(string|int|float $amount): string
    {
        return 'Rp '.number_format((float) $amount, 0, ',', '.');
    }
}
