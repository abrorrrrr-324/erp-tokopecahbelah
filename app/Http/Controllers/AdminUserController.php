<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class AdminUserController extends Controller
{
    // ==================== MASTER CUSTOMER ====================

    // Menampilkan daftar customer dan statistik
    public function customerIndex(): View
    {
        return view('admin.customer.index', [
            'customers' => $this->usersByRole('customer_member'),
            'stats' => $this->statsForRole('customer_member'),
        ]);
    }

    // Form tambah customer
    public function customerCreate(): View
    {
        return view('admin.customer.create', ['customer' => new User]);
    }

    // Detail customer
    public function customerShow(User $user): View
    {
        abort_unless($this->isCustomerMember($user), 404);

        return view('admin.customer.show', ['customer' => $user]);
    }

    // Form edit customer
    public function customerEdit(User $user): View
    {
        abort_unless($this->isCustomerMember($user), 404);

        return view('admin.customer.edit', ['customer' => $user]);
    }

    // Simpan customer baru
    public function storeCustomer(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'name.required' => 'Nama customer wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah terdaftar.',
            'password.required' => 'Password wajib diisi.',
            'password.min' => 'Password minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        DB::transaction(function () use ($validated): void {
            $customer = User::query()->create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'password' => Hash::make($validated['password']),
                'role' => 'customer_member',
            ]);

            $customer->customerProfile()->create([
                'nama' => $customer->name,
                'status' => 'aktif',
            ]);
        });

        return redirect()->route('admin.customer')->with('success', 'Customer berhasil ditambahkan.');
    }

    // Perbarui data customer
    public function updateCustomer(Request $request, User $user): RedirectResponse
    {
        abort_unless($this->isCustomerMember($user), 404);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email,'.$user->id],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
            'kontak_person' => ['nullable', 'string', 'max:150'],
            'telepon' => ['nullable', 'string', 'max:20'],
            'alamat' => ['nullable', 'string', 'max:2000'],
            'deskripsi' => ['nullable', 'string', 'max:5000'],
        ]);

        $user->fill([
            'name' => $validated['name'],
            'email' => $validated['email'],
        ]);

        if (! empty($validated['password'])) {
            $user->password = Hash::make($validated['password']);
        }

        DB::transaction(function () use ($user): void {
            $user->save();
            $user->customerProfile()->updateOrCreate(
                [],
                ['nama' => $user->name, 'status' => 'aktif'],
            );
        });

        return redirect()->route('admin.customer')->with('success', 'Data customer berhasil diperbarui.');
    }

    // Hapus customer
    public function destroyCustomer(User $user): RedirectResponse
    {
        abort_unless($this->isCustomerMember($user), 404);
        $user->delete();

        return redirect()->route('admin.customer')->with('success', 'Customer berhasil dihapus.');
    }

    // ==================== MASTER SUPPLIER ====================

    // Menampilkan daftar supplier dan statistik
    public function supplierIndex(): View
    {
        return view('admin.supplier.index', [
            'suppliers' => $this->usersByRole('supplier'),
            'stats' => $this->statsForRole('supplier'),
        ]);
    }

    // Form tambah supplier
    public function supplierCreate(): View
    {
        return view('admin.supplier.create', ['supplier' => new User]);
    }

    // Detail supplier
    public function supplierShow(User $user): View
    {
        abort_unless($user->role === 'supplier', 404);

        return view('admin.supplier.show', ['supplier' => $user]);
    }

    // Form edit supplier
    public function supplierEdit(User $user): View
    {
        abort_unless($user->role === 'supplier', 404);

        return view('admin.supplier.edit', ['supplier' => $user]);
    }

    // Simpan supplier baru
    public function storeSupplier(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'kontak_person' => ['nullable', 'string', 'max:150'],
            'telepon' => ['nullable', 'string', 'max:20'],
            'alamat' => ['nullable', 'string', 'max:2000'],
            'deskripsi' => ['nullable', 'string', 'max:5000'],
        ]);

        DB::transaction(function () use ($validated): void {
            $user = User::query()->create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'password' => Hash::make($validated['password']),
                'role' => 'supplier',
            ]);

            $user->supplierProfile()->create([
                'nama' => $user->name,
                'email' => $user->email,
                'kontak_person' => $validated['kontak_person'] ?? null,
                'telepon' => $validated['telepon'] ?? null,
                'alamat' => $validated['alamat'] ?? null,
                'deskripsi' => $validated['deskripsi'] ?? null,
            ]);
        });

        return redirect()->route('admin.supplier')->with('success', 'Supplier berhasil ditambahkan.');
    }

    // Perbarui data supplier
    public function updateSupplier(Request $request, User $user): RedirectResponse
    {
        abort_unless($user->role === 'supplier', 404);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email,'.$user->id],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
        ]);

        $user->fill([
            'name' => $validated['name'],
            'email' => $validated['email'],
        ]);

        if (! empty($validated['password'])) {
            $user->password = Hash::make($validated['password']);
        }

        DB::transaction(function () use ($user): void {
            $user->save();
            $user->supplierProfile()->updateOrCreate(
                ['user_id' => $user->id],
                [
                    'nama' => $user->name,
                    'email' => $user->email,
                    'kontak_person' => $validated['kontak_person'] ?? null,
                    'telepon' => $validated['telepon'] ?? null,
                    'alamat' => $validated['alamat'] ?? null,
                    'deskripsi' => $validated['deskripsi'] ?? null,
                ],
            );
        });

        return redirect()->route('admin.supplier')->with('success', 'Data supplier berhasil diperbarui.');
    }

    // Hapus supplier
    public function destroySupplier(User $user): RedirectResponse
    {
        abort_unless($user->role === 'supplier', 404);
        $user->delete();

        return redirect()->route('admin.supplier')->with('success', 'Supplier berhasil dihapus.');
    }

    // ==================== MASTER KASIR ====================

    public function cashierIndex(): View
    {
        return view('admin.kasir.index', [
            'cashiers' => $this->usersByRole('kasir'),
            'stats' => $this->statsForRole('kasir'),
        ]);
    }

    public function cashierCreate(): View
    {
        return view('admin.kasir.create', ['cashier' => new User]);
    }

    public function cashierShow(User $user): View
    {
        abort_unless($user->role === 'kasir', 404);

        return view('admin.kasir.show', ['cashier' => $user]);
    }

    public function cashierEdit(User $user): View
    {
        abort_unless($user->role === 'kasir', 404);

        return view('admin.kasir.edit', ['cashier' => $user]);
    }

    public function storeCashier(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        User::query()->create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => 'kasir',
        ]);

        return redirect()->route('admin.kasir')->with('success', 'Kasir berhasil ditambahkan.');
    }

    public function updateCashier(Request $request, User $user): RedirectResponse
    {
        abort_unless($user->role === 'kasir', 404);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email,'.$user->id],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
        ]);

        $user->fill([
            'name' => $validated['name'],
            'email' => $validated['email'],
        ]);

        if (! empty($validated['password'])) {
            $user->password = Hash::make($validated['password']);
        }

        $user->save();

        return redirect()->route('admin.kasir')->with('success', 'Data kasir berhasil diperbarui.');
    }

    public function destroyCashier(User $user): RedirectResponse
    {
        abort_unless($user->role === 'kasir', 404);
        $user->delete();

        return redirect()->route('admin.kasir')->with('success', 'Kasir berhasil dihapus.');
    }

    // ==================== FUNGSI BANTUAN ====================

    // Mengambil daftar user berdasarkan role, terbaru di urutan pertama
    protected function usersByRole(string $role): Collection
    {
        return $this->usersQueryForRole($role)->latest()->get();
    }

    // Menghitung statistik user berdasarkan role
    protected function statsForRole(string $role): array
    {
        $users = $this->usersByRole($role);

        return [
            'total' => $users->count(),
            'active' => $users->count(),
            'newThisMonth' => $this->usersQueryForRole($role)
                ->whereMonth('created_at', now()->month)
                ->count(),
            'review' => 0,
            'lastUpdated' => $users->first()?->updated_at?->translatedFormat('d M Y') ?? 'Belum ada',
        ];
    }

    protected function usersQueryForRole(string $role): Builder
    {
        if ($role === 'customer_member') {
            return User::query()->whereIn('role', ['customer_member', 'customer', 'costumer']);
        }

        return User::query()->where('role', $role);
    }

    protected function isCustomerMember(User $user): bool
    {
        return in_array($user->role, ['customer_member', 'customer', 'costumer'], true);
    }
}
