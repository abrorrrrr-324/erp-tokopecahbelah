<?php

namespace App\Http\Controllers;

use App\Models\SalesTransaction;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AdminTransactionController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'date' => ['nullable', 'date'],
            'payment_method' => ['nullable', Rule::in(['tunai', 'qris', 'transfer'])],
            'status' => ['nullable', Rule::in(['menunggu', 'diproses', 'selesai'])],
        ]);

        $query = SalesTransaction::query()
            ->with(['customer', 'cashier', 'items'])
            ->withCount('items');

        if (! empty($filters['search'])) {
            $search = trim($filters['search']);
            $query->where(function (Builder $query) use ($search): void {
                $query->where('kode_transaksi', 'like', '%'.$search.'%')
                    ->orWhere('nama_pelanggan', 'like', '%'.$search.'%');
            });
        }

        if (! empty($filters['date'])) {
            $query->whereDate('tanggal_pesanan', $filters['date']);
        }

        if (! empty($filters['payment_method'])) {
            $query->where('metode_pembayaran', $filters['payment_method']);
        }

        if (! empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        $transactions = $query
            ->latest('tanggal_pesanan')
            ->latest('id')
            ->paginate(20)
            ->withQueryString();

        $completedSales = SalesTransaction::query()->where('status', 'selesai');

        return view('admin.transaksi.index', [
            'transactions' => $transactions,
            'filters' => $filters,
            'totalTransactions' => (clone $completedSales)->count(),
            'todayTotal' => (float) (clone $completedSales)->whereDate('tanggal_pesanan', today())->sum('total'),
            'todayCount' => (clone $completedSales)->whereDate('tanggal_pesanan', today())->count(),
            'completedCount' => (clone $completedSales)->count(),
            'waitingCount' => SalesTransaction::where('status', 'menunggu')->count(),
        ]);
    }

    public function show(SalesTransaction $salesTransaction): View
    {
        $salesTransaction->load(['items.product', 'cashier', 'customer']);

        return view('admin.transaksi.show', ['transaction' => $salesTransaction]);
    }
}
