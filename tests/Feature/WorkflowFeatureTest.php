<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Canteen;
use App\Models\Menu;
use App\Models\Order;
use App\Models\Payment;
use App\Models\Role;
use App\Models\User;
use App\Models\UserBalance;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WorkflowFeatureTest extends TestCase
{
    use RefreshDatabase;

    protected Role $siswaRole;
    protected Role $adminRole;
    protected Role $superAdminRole;

    protected function setUp(): void
    {
        parent::setUp();

        $this->siswaRole = Role::create([
            'name' => 'siswa',
            'display_name' => 'Siswa',
        ]);

        $this->adminRole = Role::create([
            'name' => 'admin_kantin',
            'display_name' => 'Admin Kantin',
        ]);

        $this->superAdminRole = Role::create([
            'name' => 'super_admin',
            'display_name' => 'Super Admin',
        ]);
    }

    protected function makeSiswa(array $overrides = []): User
    {
        $user = User::create(array_merge([
            'name' => 'Siswa Test',
            'email' => 'siswa@test.local',
            'password' => bcrypt('password123'),
            'role_id' => $this->siswaRole->id,
            'nisn' => '1234567890',
            'status' => 'active',
        ], $overrides));

        UserBalance::create([
            'user_id' => $user->id,
            'balance' => 100000,
        ]);

        return $user;
    }

    protected function makeAdmin(Canteen $canteen, array $overrides = []): User
    {
        return User::create(array_merge([
            'name' => 'Admin Test',
            'email' => 'admin@test.local',
            'password' => bcrypt('password123'),
            'role_id' => $this->adminRole->id,
            'canteen_id' => $canteen->id,
            'status' => 'active',
        ], $overrides));
    }

    protected function makeSuperAdmin(array $overrides = []): User
    {
        return User::create(array_merge([
            'name' => 'Super Test',
            'email' => 'super@test.local',
            'password' => bcrypt('password123'),
            'role_id' => $this->superAdminRole->id,
            'status' => 'active',
        ], $overrides));
    }

    public function test_guest_is_redirected_from_shared_protected_pages(): void
    {
        $this->get('/profil')->assertRedirect('/login');
        $this->get('/pengaturan')->assertRedirect('/login');
    }

    public function test_dashboard_redirects_to_correct_path_based_on_role(): void
    {
        $canteen = Canteen::create([
            'name' => 'Kantin 1',
            'address' => 'Alamat 1',
            'status' => 'active',
        ]);

        $siswa = $this->makeSiswa();
        $admin = $this->makeAdmin($canteen, ['email' => 'admin2@test.local']);
        $super = $this->makeSuperAdmin(['email' => 'super2@test.local']);

        $this->actingAs($siswa)->get('/dashboard')->assertRedirect('/siswa/dashboard');
        $this->actingAs($admin)->get('/dashboard')->assertRedirect('/admin/dashboard');
        $this->actingAs($super)->get('/dashboard')->assertRedirect('/superadmin/dashboard');
    }

    public function test_siswa_can_create_and_cancel_order_with_stock_restoration(): void
    {
        $canteen = Canteen::create([
            'name' => 'Kantin Siswa',
            'address' => 'Alamat Siswa',
            'status' => 'active',
        ]);

        $category = Category::create([
            'canteen_id' => $canteen->id,
            'name' => 'Makanan',
            'status' => 'active',
        ]);

        $menu = Menu::create([
            'canteen_id' => $canteen->id,
            'category_id' => $category->id,
            'name' => 'Nasi Uduk',
            'price' => 10000,
            'stock_available' => 10,
            'stock_warning_level' => 5,
            'status' => 'active',
            'available_from' => now()->subMinutes(5),
            'available_until' => now()->addDay(),
            'preparation_time' => 10,
        ]);

        $siswa = $this->makeSiswa();

        $response = $this->actingAs($siswa)
            ->post('/siswa/pesanan/store', [
                'menu_id' => $menu->id,
                'quantity' => 2,
                'notes' => 'Tanpa sambal',
                'payment_method' => 'qris',
            ])
            ->assertStatus(302);

        $response->assertSessionDoesntHaveErrors();
        $response->assertSessionMissing('error');

        $createdOrder = Order::where('user_id', $siswa->id)->latest()->first();

        $this->assertNotNull($createdOrder);
        $this->assertSame('pending', $createdOrder->status);

        $payment = Payment::where('order_id', $createdOrder->id)->first();
        $this->assertNotNull($payment);
        $this->assertSame('pending', $payment->status);
        $this->assertSame('qris', $payment->payment_method);

        $menu->refresh();
        $this->assertSame(8, $menu->stock_available);

        $this->actingAs($siswa)
            ->put('/siswa/pesanan/' . $createdOrder->id . '/cancel')
            ->assertStatus(302);

        $createdOrder->refresh();
        $this->assertSame('cancelled', $createdOrder->status);

        $payment->refresh();
        $this->assertSame('failed', $payment->status);

        $menu->refresh();
        $this->assertSame(10, $menu->stock_available);
    }

    public function test_admin_menu_crud_uses_category_and_stock_available_fields(): void
    {
        $canteen = Canteen::create([
            'name' => 'Kantin Admin',
            'address' => 'Alamat Admin',
            'status' => 'active',
        ]);

        $category = Category::create([
            'canteen_id' => $canteen->id,
            'name' => 'Minuman',
            'status' => 'active',
            'sort_order' => 1,
        ]);

        $admin = $this->makeAdmin($canteen);

        $this->actingAs($admin)
            ->post('/admin/menus', [
                'name' => 'Es Teh',
                'description' => 'Es teh manis',
                'price' => 5000,
                'stock_available' => 20,
                'category_id' => $category->id,
            ])
            ->assertRedirect(route('admin.menus.index'));

        $menu = Menu::where('name', 'Es Teh')->first();
        $this->assertNotNull($menu);

        $this->actingAs($admin)
            ->put('/admin/menus/' . $menu->id, [
                'name' => 'Es Teh Jumbo',
                'description' => 'Lebih banyak',
                'price' => 7000,
                'stock_available' => 25,
                'category_id' => $category->id,
            ])
            ->assertRedirect(route('admin.menus.index'));

        $this->assertDatabaseHas('menus', [
            'id' => $menu->id,
            'name' => 'Es Teh Jumbo',
            'stock_available' => 25,
        ]);

        $this->actingAs($admin)
            ->delete('/admin/menus/' . $menu->id)
            ->assertRedirect(route('admin.menus.index'));

        $this->assertSoftDeleted('menus', ['id' => $menu->id]);
    }

    public function test_admin_cannot_manage_menu_from_other_canteen(): void
    {
        $canteenA = Canteen::create([
            'name' => 'Kantin A',
            'address' => 'Alamat A',
            'status' => 'active',
        ]);

        $canteenB = Canteen::create([
            'name' => 'Kantin B',
            'address' => 'Alamat B',
            'status' => 'active',
        ]);

        $categoryA = Category::create([
            'canteen_id' => $canteenA->id,
            'name' => 'Makanan A',
            'status' => 'active',
        ]);

        $categoryB = Category::create([
            'canteen_id' => $canteenB->id,
            'name' => 'Makanan B',
            'status' => 'active',
        ]);

        $menuB = Menu::create([
            'canteen_id' => $canteenB->id,
            'category_id' => $categoryB->id,
            'name' => 'Menu B',
            'price' => 10000,
            'stock_available' => 5,
            'status' => 'active',
        ]);

        $adminA = $this->makeAdmin($canteenA);

        $this->actingAs($adminA)
            ->get('/admin/menus/' . $menuB->id . '/edit')
            ->assertForbidden();

        $this->actingAs($adminA)
            ->put('/admin/menus/' . $menuB->id, [
                'name' => 'Tidak Boleh',
                'description' => 'X',
                'price' => 1,
                'stock_available' => 1,
                'category_id' => $categoryA->id,
            ])
            ->assertForbidden();
    }

    public function test_superadmin_can_access_user_and_canteen_management_workflow(): void
    {
        $super = $this->makeSuperAdmin();

        $this->actingAs($super)->get('/superadmin/users')->assertOk();
        $this->actingAs($super)->get('/superadmin/canteens')->assertOk();
        $this->actingAs($super)->get('/superadmin/settings')->assertOk();
        $this->actingAs($super)->get('/superadmin/reports')->assertOk();

        $this->actingAs($super)
            ->post('/superadmin/canteens', [
                'name' => 'Kantin Baru',
                'address' => 'Alamat Baru',
                'phone' => '08123456789',
                'status' => 'active',
            ])
            ->assertRedirect(route('superadmin.canteens.index'));

        $canteen = Canteen::where('name', 'Kantin Baru')->first();
        $this->assertNotNull($canteen);

        $this->actingAs($super)
            ->post('/superadmin/users', [
                'name' => 'Admin Baru',
                'email' => 'admin.baru@test.local',
                'password' => 'password123',
                'password_confirmation' => 'password123',
                'role_id' => $this->adminRole->id,
                'canteen_id' => $canteen->id,
            ])
            ->assertRedirect(route('superadmin.users.index'));

        $this->assertDatabaseHas('users', [
            'email' => 'admin.baru@test.local',
            'role_id' => $this->adminRole->id,
            'canteen_id' => $canteen->id,
            'nisn' => null,
        ]);
    }

    public function test_admin_and_superadmin_report_pages_are_resolved_correctly(): void
    {
        $canteen = Canteen::create([
            'name' => 'Kantin Laporan',
            'address' => 'Alamat Laporan',
            'status' => 'active',
        ]);

        $admin = $this->makeAdmin($canteen, ['email' => 'admin.report@test.local']);
        $super = $this->makeSuperAdmin(['email' => 'super.report@test.local']);

        $this->actingAs($admin)->get('/admin/dashboard')->assertOk();
        $this->actingAs($admin)->get('/admin/laporan')->assertOk();
        $this->actingAs($super)->get('/superadmin/reports')->assertOk();
        $this->actingAs($super)->get('/superadmin/settings')->assertOk();
    }

    public function test_role_boundaries_are_enforced_for_web_routes(): void
    {
        $canteen = Canteen::create([
            'name' => 'Kantin Boundary',
            'address' => 'Alamat Boundary',
            'status' => 'active',
        ]);

        $siswa = $this->makeSiswa(['email' => 'siswa.boundary@test.local']);
        $admin = $this->makeAdmin($canteen, ['email' => 'admin.boundary@test.local']);
        $super = $this->makeSuperAdmin(['email' => 'super.boundary@test.local']);

        $this->actingAs($siswa)->get('/admin/dashboard')->assertForbidden();
        $this->actingAs($siswa)->get('/superadmin/dashboard')->assertForbidden();

        $this->actingAs($admin)->get('/siswa/dashboard')->assertForbidden();
        $this->actingAs($admin)->get('/superadmin/dashboard')->assertForbidden();

        $this->actingAs($super)->get('/admin/dashboard')->assertForbidden();
        $this->actingAs($super)->get('/siswa/dashboard')->assertForbidden();
    }

    public function test_superadmin_user_creation_enforces_role_identity_rules_on_web(): void
    {
        $super = $this->makeSuperAdmin(['email' => 'super.identity@test.local']);

        $canteen = Canteen::create([
            'name' => 'Kantin Rule',
            'address' => 'Alamat Rule',
            'status' => 'active',
        ]);

        $this->actingAs($super)
            ->post('/superadmin/users', [
                'name' => 'Siswa Tanpa NISN',
                'email' => 'siswa.tanpa.nisn@test.local',
                'password' => 'password123',
                'password_confirmation' => 'password123',
                'role_id' => $this->siswaRole->id,
            ])
            ->assertSessionHasErrors(['nisn']);

        $this->actingAs($super)
            ->post('/superadmin/users', [
                'name' => 'Admin Tanpa Kantin',
                'email' => 'admin.tanpa.kantin@test.local',
                'password' => 'password123',
                'password_confirmation' => 'password123',
                'role_id' => $this->adminRole->id,
            ])
            ->assertSessionHasErrors(['canteen_id']);

        $this->actingAs($super)
            ->post('/superadmin/users', [
                'name' => 'Admin Dengan NISN',
                'email' => 'admin.dengan.nisn@test.local',
                'password' => 'password123',
                'password_confirmation' => 'password123',
                'role_id' => $this->adminRole->id,
                'canteen_id' => $canteen->id,
                'nisn' => '1234567890',
            ])
            ->assertSessionHasErrors(['nisn']);

        $this->actingAs($super)
            ->post('/superadmin/users', [
                'name' => 'Siswa Valid Web',
                'email' => 'siswa.valid.web@test.local',
                'password' => 'password123',
                'password_confirmation' => 'password123',
                'role_id' => $this->siswaRole->id,
                'nisn' => '5555666677',
            ])
            ->assertRedirect(route('superadmin.users.index'));

        $this->assertDatabaseHas('users', [
            'email' => 'siswa.valid.web@test.local',
            'role_id' => $this->siswaRole->id,
            'nisn' => '5555666677',
            'canteen_id' => null,
        ]);

        $this->actingAs($super)
            ->post('/superadmin/users', [
                'name' => 'Admin Valid Web',
                'email' => 'admin.valid.web@test.local',
                'password' => 'password123',
                'password_confirmation' => 'password123',
                'role_id' => $this->adminRole->id,
                'canteen_id' => $canteen->id,
            ])
            ->assertRedirect(route('superadmin.users.index'));

        $this->assertDatabaseHas('users', [
            'email' => 'admin.valid.web@test.local',
            'role_id' => $this->adminRole->id,
            'canteen_id' => $canteen->id,
            'nisn' => null,
        ]);
    }
}
