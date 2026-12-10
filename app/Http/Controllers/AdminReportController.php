<?php

namespace App\Http\Controllers;

use App\Models\PergerakanStok;
use App\Models\Product;
use App\Models\PurchaseOrder;
use App\Models\SalesTransaction;
use App\Models\Supplier;
use App\Models\User;
use Carbon\CarbonImmutable;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AdminReportController extends Controller
{
    public function index(Request $request): View
    {
        return view('admin.laporan.index', $this->reportData($request));
    }

    public function print(Request $request): View
    {
        return view('admin.laporan.print', $this->reportData($request));
    }

    private function reportData(Request $request): array
    {
        $filters = $request->validate([
            'period' => ['nullable', Rule::in(['month', 'year'])],
            'month' => ['nullable', 'date_format:Y-m'],
            'year' => ['nullable', 'date_format:Y'],
        ]);

        $period = $filters['period'] ?? 'month';
        $now = CarbonImmutable::now();

        if ($period === 'year') {
            $year = $filters['year'] ?? $now->format('Y');
            $start = CarbonImmutable::createFromFormat('Y-m-d', $year.'-01-01')->startOfDay();
            $end = $start->endOfYear();
            $periodLabel = 'Tahun '.$year;
        } else {
            $month = $filters['month'] ?? $now->format('Y-m');
            $start = CarbonImmutable::createFromFormat('Y-m-d', $month.'-01')->startOfDay();
            $end = $start->endOfMonth();
            $periodLabel = $start->translatedFormat('F Y');
        }

        $transactions = SalesTransaction::query()
            ->with(['cashier', 'items'])
            ->where('status', 'selesai')
            ->whereBetween('tanggal_pesanan', [$start, $end])
            ->latest('tanggal_pesanan')
            ->latest('id')
            ->get();

        $salesTotal = (float) $transactions->sum('total');
        $transactionCount = $transactions->count();
        $averageSale = $transactionCount > 0 ? $salesTotal / $transactionCount : 0.0;
        $itemsSold = (int) $transactions
            ->flatMap(fn (SalesTransaction $transaction) => $transaction->items)
            ->sum('jumlah');

        $purchaseOrders = PurchaseOrder::query()
            ->with(['supplier.user', 'user'])
            ->whereBetween('tanggal_pesanan', [$start, $end])
            ->latest('tanggal_pesanan')
            ->latest('id')
            ->get();
        $purchaseTotal = (float) $purchaseOrders
            ->where('status', '!=', 'ditolak')
            ->sum('total');
        $purchaseCount = $purchaseOrders->where('status', '!=', 'ditolak')->count();

        $stockMovements = PergerakanStok::query()
            ->with(['produk', 'user'])
            ->whereBetween('created_at', [$start, $end])
            ->latest('created_at')
            ->latest('id')
            ->get();
        $stockIn = (int) $stockMovements->where('jenis', 'masuk')->sum('jumlah');
        $stockOut = (int) $stockMovements->where('jenis', 'keluar')->sum('jumlah');

        $products = Product::query()
            ->orderBy('nama')
            ->get(['id', 'nama', 'sku', 'stok', 'stok_minimum', 'satuan']);
        $totalStock = (int) $products->sum('stok');
        $lowStockCount = $products
            ->filter(fn (Product $product): bool => (int) $product->stok > 0
                && (int) $product->stok <= (int) $product->stok_minimum)
            ->count();
        $outOfStockCount = $products->where('stok', '<=', 0)->count();

        $customerCount = User::query()
            ->whereIn('role', ['customer_member', 'customer', 'costumer'])
            ->whereBetween('created_at', [$start, $end])
            ->count();
        $cashierCount = User::query()
            ->where('role', 'kasir')
            ->whereBetween('created_at', [$start, $end])
            ->count();
        $supplierCount = Supplier::query()
            ->whereBetween('created_at', [$start, $end])
            ->count();

        $breakdown = collect();
        if ($period === 'year') {
            for ($monthNumber = 1; $monthNumber <= 12; $monthNumber++) {
                $monthStart = $start->month($monthNumber)->startOfMonth();
                $monthTransactions = $transactions->filter(
                    fn (SalesTransaction $transaction): bool => $transaction->tanggal_pesanan->gte($monthStart)
                        && $transaction->tanggal_pesanan->lte($monthStart->endOfMonth())
                );
                $breakdown->push([
                    'label' => $monthStart->translatedFormat('F'),
                    'count' => $monthTransactions->count(),
                    'total' => (float) $monthTransactions->sum('total'),
                ]);
            }
        } else {
            $transactionsByDate = $transactions->groupBy(
                fn (SalesTransaction $transaction): string => $transaction->tanggal_pesanan->format('Y-m-d')
            );
            for ($day = $start; $day->lte($end); $day = $day->addDay()) {
                $dayTransactions = $transactionsByDate->get($day->format('Y-m-d'), collect());
                $breakdown->push([
                    'label' => $day->translatedFormat('d M'),
                    'count' => $dayTransactions->count(),
                    'total' => (float) $dayTransactions->sum('total'),
                ]);
            }
        }

        return [
            'period' => $period,
            'selectedMonth' => $period === 'month'
                ? ($filters['month'] ?? $now->format('Y-m'))
                : $now->format('Y-m'),
            'selectedYear' => $period === 'year'
                ? ($filters['year'] ?? $now->format('Y'))
                : $now->format('Y'),
            'periodLabel' => $periodLabel,
            'transactions' => $transactions,
            'salesTotal' => $salesTotal,
            'transactionCount' => $transactionCount,
            'averageSale' => $averageSale,
            'itemsSold' => $itemsSold,
            'breakdown' => $breakdown,
            'purchaseOrders' => $purchaseOrders,
            'purchaseTotal' => $purchaseTotal,
            'purchaseCount' => $purchaseCount,
            'stockMovements' => $stockMovements,
            'stockIn' => $stockIn,
            'stockOut' => $stockOut,
            'products' => $products,
            'totalStock' => $totalStock,
            'lowStockCount' => $lowStockCount,
            'outOfStockCount' => $outOfStockCount,
            'customerCount' => $customerCount,
            'cashierCount' => $cashierCount,
            'supplierCount' => $supplierCount,
        ];
    }
}
