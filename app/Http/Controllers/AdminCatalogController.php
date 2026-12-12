<?php

namespace App\Http\Controllers;

use App\Models\PergerakanStok;
use App\Models\Product;
use App\Models\ProductCategory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Query\Builder as QueryBuilder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AdminCatalogController extends Controller
{
    public function index(): View
    {
        $products = $this->catalogQuery()
            ->with('categoryRecord')
            ->latest('updated_at')
            ->latest('id')
            ->get();

        return view('admin.katalog.index', compact('products'));
    }

    public function create(): View
    {
        return view('admin.katalog.create', ['product' => new Product]);
    }

    public function show(Product $product): View
    {
        $product->load('categoryRecord');

        return view('admin.katalog.show', ['product' => $product]);
    }

    public function gudangIndex(): View
    {
        return $this->catalogIndexView('kepala_gudang');
    }

    public function gudangShow(Product $product): View
    {
        return $this->catalogDetailView($product, 'kepala_gudang');
    }

    public function cekStok(Request $request): View
    {
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'category_id' => ['nullable', 'integer', Rule::exists('kategori_produk', 'id')],
            'stock_status' => ['nullable', Rule::in(['habis', 'menipis', 'aman'])],
        ]);

        $totalProduk = Product::count();
        $totalStok = Product::sum('stok');
        $stokHabis = Product::where('stok', '<=', 0)->count();

        $stokMenipis = Product::where('stok', '>', 0)
            ->whereColumn('stok', '<=', 'stok_minimum')
            ->count();

        $query = $this->catalogQuery()->with('categoryRecord');

        if (! empty($filters['category_id'])) {
            $query->where('category_id', $filters['category_id']);
        }

        if (($filters['stock_status'] ?? null) === 'habis') {
            $query->where('stok', '<=', 0);
        } elseif (($filters['stock_status'] ?? null) === 'menipis') {
            $query->where('stok', '>', 0)
                ->whereColumn('stok', '<=', 'stok_minimum');
        } elseif (($filters['stock_status'] ?? null) === 'aman') {
            $query->where('stok', '>', 0)
                ->whereColumn('stok', '>', 'stok_minimum');
        }

        $products = $query
            ->latest('updated_at')
            ->latest('id')
            ->paginate(15)
            ->withQueryString();

        $categoryIds = Product::query()
            ->whereNotNull('category_id')
            ->distinct()
            ->pluck('category_id');
        $categories = ProductCategory::query()
            ->whereIn('id', $categoryIds)
            ->orderBy('nama')
            ->get(['id', 'nama']);

        return view('kepalagudang.cek-stok', compact(
            'products',
            'categories',
            'totalProduk',
            'totalStok',
            'stokHabis',
            'stokMenipis'
        ));
    }

    public function stock(Request $request): View
    {
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'stock_status' => ['nullable', Rule::in(['habis', 'menipis', 'aman'])],
        ]);

        $totalProduk = Product::count();
        $totalStok = (int) Product::sum('stok');
        $stokAman = Product::where('stok', '>', 0)
            ->whereColumn('stok', '>', 'stok_minimum')
            ->count();
        $stokMenipis = Product::where('stok', '>', 0)
            ->whereColumn('stok', '<=', 'stok_minimum')
            ->count();
        $barangKeluar = (int) PergerakanStok::where('jenis', 'keluar')->sum('jumlah');

        $query = $this->catalogQuery();

        if (($filters['stock_status'] ?? null) === 'habis') {
            $query->where('stok', '<=', 0);
        } elseif (($filters['stock_status'] ?? null) === 'menipis') {
            $query->where('stok', '>', 0)
                ->whereColumn('stok', '<=', 'stok_minimum');
        } elseif (($filters['stock_status'] ?? null) === 'aman') {
            $query->where('stok', '>', 0)
                ->whereColumn('stok', '>', 'stok_minimum');
        }

        $products = $query
            ->with('categoryRecord')
            ->orderBy('nama')
            ->paginate(15)
            ->withQueryString();

        return view('admin.stok.index', compact(
            'products',
            'totalProduk',
            'totalStok',
            'stokAman',
            'stokMenipis',
            'barangKeluar'
        ));
    }

    public function customerIndex(): View
    {
        return $this->catalogIndexView('customer');
    }

    public function customerShow(Product $product): View
    {
        return $this->catalogDetailView($product, 'customer');
    }

    public function edit(Product $product): View
    {
        $product->load('categoryRecord');

        return view('admin.katalog.edit', ['product' => $product]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'sku' => [
                'nullable',
                'string',
                'max:50',
                Rule::unique('produk', 'sku')->where(
                    fn (QueryBuilder $query): QueryBuilder => $query->whereNull('supplier_id'),
                ),
            ],
            'name' => ['required', 'string', 'max:150'],
            'category' => ['required', 'string', 'max:100'],
            'stock' => ['required', 'integer', 'min:0'],
            'price' => ['required', 'integer', 'min:0'],
            'buy_price' => ['nullable', 'integer', 'min:0'],
            'description' => ['nullable', 'string'],
            'unit' => ['nullable', 'string', 'max:30'],
            'minimum_stock' => ['nullable', 'integer', 'min:0'],
            'status' => ['required', Rule::in(['aktif', 'promo', 'nonaktif'])],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $validated['sku'] = $validated['sku'] ?? $this->generateSku();
        $validated['category_id'] = $this->resolveCategoryId($validated['category']);
        unset($validated['category']);
        $validated['buy_price'] = $validated['buy_price'] ?? 0;
        $validated['unit'] = $validated['unit'] ?? 'pcs';
        $validated['minimum_stock'] = $validated['minimum_stock'] ?? 0;
        $validated['created_by'] = auth()->user()?->id;

        if ($request->hasFile('photo')) {
            $validated['photo'] = $request->file('photo')->store('products', 'public');
        }

        Product::create($validated);

        return redirect()->route('admin.katalog')->with('success', 'Produk berhasil ditambahkan.');
    }

    public function update(Request $request, Product $product): RedirectResponse
    {
        $validated = $request->validate([
            'sku' => [
                'nullable',
                'string',
                'max:50',
                Rule::unique('produk', 'sku')
                    ->where(fn (QueryBuilder $query): QueryBuilder => $query->whereNull('supplier_id'))
                    ->ignore($product->id),
            ],
            'name' => ['required', 'string', 'max:150'],
            'category' => ['required', 'string', 'max:100'],
            'stock' => ['required', 'integer', 'min:0'],
            'price' => ['required', 'integer', 'min:0'],
            'buy_price' => ['nullable', 'integer', 'min:0'],
            'description' => ['nullable', 'string'],
            'unit' => ['nullable', 'string', 'max:30'],
            'minimum_stock' => ['nullable', 'integer', 'min:0'],
            'status' => ['required', Rule::in(['aktif', 'promo', 'nonaktif'])],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $validated['category_id'] = $this->resolveCategoryId($validated['category']);
        unset($validated['category']);
        $validated['buy_price'] = $validated['buy_price'] ?? 0;
        $validated['unit'] = $validated['unit'] ?? 'pcs';
        $validated['minimum_stock'] = $validated['minimum_stock'] ?? 0;

        if ($request->hasFile('photo')) {
            $this->deletePhotoIfExists($product->photo);
            $validated['photo'] = $request->file('photo')->store('products', 'public');
        }

        $validated['sku'] = $validated['sku'] ?? $product->sku ?? $this->generateSku();

        $product->update($validated);

        return redirect()->route('admin.katalog')->with('success', 'Produk berhasil diperbarui.');
    }

    public function destroy(Product $product): RedirectResponse
    {
        foreach ([
            'detail_penjualan',
            'detail_pembelian',
            'detail_penerimaan_barang',
            'pergerakan_stok',
            'log_audit_kerusakan',
        ] as $table) {
            if (DB::table($table)->where('produk_id', $product->id)->exists()) {
                return redirect()->route('admin.katalog')
                    ->with('error', 'Produk yang sudah memiliki riwayat transaksi atau stok tidak dapat dihapus.');
            }
        }

        $this->deletePhotoIfExists($product->photo);
        $product->delete();

        return redirect()->route('admin.katalog')->with('success', 'Produk berhasil dihapus.');
    }

    protected function deletePhotoIfExists(?string $photoPath): void
    {
        if ($photoPath && Storage::disk('public')->exists($photoPath)) {
            Storage::disk('public')->delete($photoPath);
        }
    }

    protected function catalogIndexView(string $role): View
    {
        $products = $this->catalogQuery()
            ->with('categoryRecord')
            ->latest('updated_at')
            ->latest('id')
            ->get();

        return view('catalog.index', [
            'products' => $products,
            'role' => $role,
        ]);
    }

    // Menampilkan detail produk dan menentukan route kembali
    protected function catalogDetailView(Product $product, string $role): View
    {
        return view('catalog.detail', [
            'product' => $product,
            'role' => $role,
            'backRoute' => $role === 'customer' ? route('customer.katalog') : route('gudang.katalog'),
        ]);
    }

    private function catalogQuery(): Builder
    {
        $query = Product::query();
        $search = request()->query('search');

        if (! is_string($search) || trim($search) === '') {
            return $query;
        }

        $keyword = mb_strtolower(trim($search));
        $pattern = '%'.$keyword.'%';

        return $query->where(function (Builder $query) use ($pattern): void {
            $query->whereRaw('LOWER(nama) LIKE ?', [$pattern])
                ->orWhereRaw('LOWER(sku) LIKE ?', [$pattern])
                ->orWhereHas('categoryRecord', fn (Builder $categoryQuery) => $categoryQuery
                    ->whereRaw('LOWER(nama) LIKE ?', [$pattern]))
                ->orWhereRaw('LOWER(status) LIKE ?', [$pattern]);
        });
    }

    private function resolveCategoryId(string $name): int
    {
        $categoryName = trim($name);
        $category = ProductCategory::query()
            ->whereRaw('LOWER(nama) = ?', [mb_strtolower($categoryName)])
            ->first();

        if ($category) {
            return $category->id;
        }

        return ProductCategory::query()->create([
            'nama' => $categoryName,
            'status' => 'aktif',
        ])->id;
    }

    private function generateSku(): string
    {
        return 'PRD-'.strtoupper(substr(sha1((string) now()->timestamp.random_int(1000, 9999)), 0, 8));
    }
}
