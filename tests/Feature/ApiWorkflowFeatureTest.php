<?php

namespace Tests\Feature;

use App\Models\Canteen;
use App\Models\Category;
use App\Models\Menu;
use App\Models\Order;
use App\Models\Payment;
use App\Models\Role;
use App\Models\User;
use App\Models\UserBalance;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ApiWorkflowFeatureTest extends TestCase
{
    use RefreshDatabase;

    protected Role $siswaRole;
    protected Role $adminRole;
    protected Role $superAdminRole;

    protected function setUp(): void
    {
        parent::setUp();

        config(['jwt.secret' => str_repeat('a', 64)]);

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

    protected function makeCanteen(string $name = 'Kantin API'): Canteen
    {
        return Canteen::create([
            'name' => $name,
            'address' => 'Alamat ' . $name,
            'status' => 'active',
        ]);
    }

    protected function makeCategory(Canteen $canteen, string $name = 'Makanan'): Category
    {
        return Category::create([
            'canteen_id' => $canteen->id,
            'name' => $name,
            'status' => 'active',
            'sort_order' => 1,
        ]);
    }

    protected function makeMenu(Canteen $canteen, Category $category, array $overrides = []): Menu
    {
        return Menu::create(array_merge([
            'canteen_id' => $canteen->id,
            'category_id' => $category->id,
            'name' => 'Nasi API',
            'description' => 'Menu API',
            'price' => 12000,
            'stock_available' => 30,
            'stock_warning_level' => 5,
            'status' => 'active',
            'available_from' => now()->subHour(),
            'available_until' => now()->addDay(),
            'preparation_time' => 10,
        ], $overrides));
    }

    protected function makeSiswa(array $overrides = []): User
    {
        $user = User::create(array_merge([
            'name' => 'Siswa API',
            'email' => 'siswa.api@test.local',
            'password' => bcrypt('password123'),
            'role_id' => $this->siswaRole->id,
            'nisn' => '1111222233',
            'status' => 'active',
        ], $overrides));

        UserBalance::create([
            'user_id' => $user->id,
            'balance' => 150000,
        ]);

        return $user;
    }

    protected function makeAdmin(Canteen $canteen, array $overrides = []): User
    {
        return User::create(array_merge([
            'name' => 'Admin API',
            'email' => 'admin.api@test.local',
            'password' => bcrypt('password123'),
            'role_id' => $this->adminRole->id,
            'canteen_id' => $canteen->id,
            'status' => 'active',
        ], $overrides));
    }

    protected function apiTokenFor(User $user): string
    {
        /** @var mixed $auth */
        $auth = auth('api');

        return (string) $auth->login($user);
    }

    public function test_api_register_siswa_creates_balance_and_token(): void
    {
        $response = $this->postJson('/api/auth/register', [
            'name' => 'Siswa Baru',
            'email' => 'siswa.baru@test.local',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'role' => 'siswa',
            'nisn' => '9999000011',
        ]);

        $response->assertCreated()
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.user.role.name', 'siswa');

        $userId = (int) $response->json('data.user.id');

        $this->assertDatabaseHas('user_balances', [
            'user_id' => $userId,
        ]);
    }

    public function test_api_register_rejects_super_admin_role(): void
    {
        $this->postJson('/api/auth/register', [
            'name' => 'Tidak Boleh',
            'email' => 'forbidden.role@test.local',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'role' => 'super_admin',
        ])->assertStatus(422);
    }

    public function test_api_register_admin_kantin_requires_canteen_and_rejects_nisn(): void
    {
        $canteen = $this->makeCanteen('Kantin Reg Admin');

        $this->postJson('/api/auth/register', [
            'name' => 'Admin Tanpa Kantin',
            'email' => 'admin.nokantin@test.local',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'role' => 'admin_kantin',
        ])->assertStatus(422);

        $this->postJson('/api/auth/register', [
            'name' => 'Admin Dengan NISN',
            'email' => 'admin.withnisn@test.local',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'role' => 'admin_kantin',
            'canteen_id' => $canteen->id,
            'nisn' => '1234567890',
        ])->assertStatus(422);

        $response = $this->postJson('/api/auth/register', [
            'name' => 'Admin Kantin Valid',
            'email' => 'admin.valid@test.local',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'role' => 'admin_kantin',
            'canteen_id' => $canteen->id,
        ]);

        $response->assertCreated()
            ->assertJsonPath('data.user.role.name', 'admin_kantin')
            ->assertJsonPath('data.user.canteen_id', $canteen->id)
            ->assertJsonPath('data.user.nisn', null);
    }

    public function test_api_me_requires_authentication(): void
    {
        $this->getJson('/api/auth/me')->assertUnauthorized();
    }

    public function test_api_siswa_can_create_order_and_complete_qris_payment_flow(): void
    {
        $canteen = $this->makeCanteen('Kantin Flow API');
        $category = $this->makeCategory($canteen, 'Makanan API');
        $menu = $this->makeMenu($canteen, $category);
        $siswa = $this->makeSiswa();

        $token = $this->apiTokenFor($siswa);

        $createOrderResponse = $this->withHeader('Authorization', 'Bearer ' . $token)
            ->postJson('/api/orders', [
                'canteen_id' => $canteen->id,
                'scheduled_pickup_time' => now()->addMinutes(30)->format('Y-m-d H:i:s'),
                'items' => [
                    [
                        'menu_id' => $menu->id,
                        'quantity' => 2,
                        'special_notes' => 'Tanpa sambal',
                    ],
                ],
                'notes' => 'Uji API',
            ]);

        $createOrderResponse->assertCreated()
            ->assertJsonPath('success', true);

        /** @var Order $order */
        $order = Order::query()->where('user_id', $siswa->id)->latest()->firstOrFail();
        $this->assertSame('pending', $order->status);

        $this->withHeader('Authorization', 'Bearer ' . $token)
            ->postJson('/api/payments/qris', [
                'order_id' => $order->id,
            ])
            ->assertCreated()
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.payment.status', 'pending');

        /** @var Payment $payment */
        $payment = Payment::query()->where('order_id', $order->id)->latest()->firstOrFail();

        $this->withHeader('Authorization', 'Bearer ' . $token)
            ->postJson('/api/payments/' . $payment->id . '/confirm-qris')
            ->assertOk()
            ->assertJsonPath('success', true);

        $payment->refresh();
        $this->assertSame('completed', $payment->status);
    }

    public function test_api_admin_can_manage_own_menu_and_cannot_manage_other_canteen_menu(): void
    {
        $canteenA = $this->makeCanteen('Kantin A');
        $canteenB = $this->makeCanteen('Kantin B');
        $categoryA = $this->makeCategory($canteenA, 'Kategori A');
        $categoryB = $this->makeCategory($canteenB, 'Kategori B');
        $menuB = $this->makeMenu($canteenB, $categoryB, ['name' => 'Menu B']);

        $adminA = $this->makeAdmin($canteenA);
        $token = $this->apiTokenFor($adminA);

        $this->withHeader('Authorization', 'Bearer ' . $token)
            ->postJson('/api/menus', [
                'canteen_id' => $canteenA->id,
                'category_id' => $categoryA->id,
                'name' => 'Menu Admin A',
                'description' => 'Milik admin A',
                'price' => 9000,
                'stock_available' => 15,
                'preparation_time' => 10,
            ])
            ->assertCreated()
            ->assertJsonPath('success', true);

        $this->withHeader('Authorization', 'Bearer ' . $token)
            ->putJson('/api/menus/' . $menuB->id, [
                'name' => 'Tidak Boleh Diubah',
            ])
            ->assertForbidden();
    }

    public function test_api_admin_orders_endpoint_is_forbidden_for_siswa(): void
    {
        $siswa = $this->makeSiswa();
        $token = $this->apiTokenFor($siswa);

        $this->withHeader('Authorization', 'Bearer ' . $token)
            ->getJson('/api/admin/orders')
            ->assertForbidden();
    }

    public function test_api_pay_with_balance_is_forbidden_for_non_siswa(): void
    {
        $canteen = $this->makeCanteen('Kantin Admin Balance');
        $admin = $this->makeAdmin($canteen);
        $token = $this->apiTokenFor($admin);

        $this->withHeader('Authorization', 'Bearer ' . $token)
            ->postJson('/api/payments/balance', [
                'order_id' => 1,
            ])
            ->assertForbidden();
    }
}
