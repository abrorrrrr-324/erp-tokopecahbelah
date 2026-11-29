<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthRoleTest extends TestCase
{
    use RefreshDatabase;

    public function test_root_redirects_to_login_page(): void
    {
        $response = $this->get('/');

        $response->assertRedirect(route('login'));
    }

    public function test_admin_can_login_and_redirect_to_admin_dashboard(): void
    {
        $user = User::factory()->create([
            'name' => 'Admin Toko',
            'email' => 'admin@toko.test',
            'password' => bcrypt('admin123'),
            'role' => 'admin',
        ]);

        $response = $this->post('/login', [
            'email' => 'admin@toko.test',
            'password' => 'admin123',
        ]);

        $response->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticatedAs($user);
    }

    public function test_supplier_can_login_and_redirect_to_supplier_dashboard(): void
    {
        $user = User::factory()->create([
            'name' => 'Supplier',
            'email' => 'supplier@toko.test',
            'password' => bcrypt('supplier123'),
            'role' => 'supplier',
        ]);

        $response = $this->post('/login', [
            'email' => 'supplier@toko.test',
            'password' => 'supplier123',
        ]);

        $response->assertRedirect(route('supplier.dashboard'));
        $this->assertAuthenticatedAs($user);
    }

    public function test_kepala_gudang_can_login_and_redirect_to_gudang_dashboard(): void
    {
        $user = User::factory()->create([
            'name' => 'Kepala Gudang',
            'email' => 'gudang@toko.test',
            'password' => bcrypt('gudang123'),
            'role' => 'kepala_gudang',
        ]);

        $response = $this->post('/login', [
            'email' => 'gudang@toko.test',
            'password' => 'gudang123',
        ]);

        $response->assertRedirect(route('gudang.dashboard'));
        $this->assertAuthenticatedAs($user);
    }

    public function test_kasir_can_login_and_redirect_to_kasir_dashboard(): void
    {
        $user = User::factory()->create([
            'name' => 'Kasir',
            'email' => 'kasir@toko.test',
            'password' => bcrypt('kasir123'),
            'role' => 'kasir',
        ]);

        $response = $this->post('/login', [
            'email' => 'kasir@toko.test',
            'password' => 'kasir123',
        ]);

        $response->assertRedirect(route('kasir.dashboard'));
        $this->assertAuthenticatedAs($user);
    }

    public function test_customer_member_can_login_and_redirect_to_customer_dashboard(): void
    {
        $user = User::factory()->create([
            'name' => 'Customer Member',
            'email' => 'member@toko.test',
            'password' => bcrypt('member123'),
            'role' => 'customer_member',
        ]);

        $response = $this->post('/login', [
            'email' => 'member@toko.test',
            'password' => 'member123',
        ]);

        $response->assertRedirect(route('customer.dashboard'));
        $this->assertAuthenticatedAs($user);
    }

    public function test_kasir_can_view_cashier_pages_and_other_roles_are_denied(): void
    {
        $this->get(route('kasir.pos'))->assertRedirect(route('login'));

        $kasir = User::factory()->create(['role' => 'kasir']);
        $this->actingAs($kasir);

        $this->get(route('kasir.dashboard'))
            ->assertOk()
            ->assertSee('Cetak Nota / Struk');

        foreach ([
            'kasir.pos',
            'kasir.transaksi',
            'kasir.struk',
            'kasir.laporan',
            'kasir.stok',
        ] as $routeName) {
            $this->get(route($routeName))->assertOk();
        }

        $this->actingAs(User::factory()->create(['role' => 'admin']));

        $this->get(route('kasir.pos'))->assertRedirect(route('login'));
    }

    public function test_costumer_can_login_and_redirect_to_customer_dashboard(): void
    {
        $user = User::factory()->create([
            'name' => 'Costumer',
            'email' => 'costumer@toko.test',
            'password' => bcrypt('costumer123'),
            'role' => 'costumer',
        ]);

        $response = $this->post('/login', [
            'email' => 'costumer@toko.test',
            'password' => 'costumer123',
        ]);

        $response->assertRedirect(route('customer.dashboard'));
        $this->assertAuthenticatedAs($user);
    }

    public function test_user_with_legacy_plaintext_password_can_login_and_get_rehashed(): void
    {
        DB::table('users')->insert([
            'name' => 'Admin Toko',
            'email' => 'admin@pecahbelah.com',
            'password' => '123456',
            'role' => 'admin',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $response = $this->post('/login', [
            'email' => 'admin@pecahbelah.com',
            'password' => '123456',
        ]);

        $response->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticated();
        $this->assertTrue(Hash::check('123456', auth()->user()->password));
    }

    public function test_dashboard_layout_files_exist_for_role_based_sidebar(): void
    {
        $this->assertFileExists(resource_path('views/layouts/dashboard.blade.php'));
        $this->assertFileExists(resource_path('views/layouts/partials/sidebar.blade.php'));
        $this->assertFileExists(resource_path('views/layouts/partials/topbar.blade.php'));
        $this->assertFileExists(resource_path('views/layouts/partials/footer.blade.php'));
    }
}
