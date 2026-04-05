# TECHNICAL IMPLEMENTATION GUIDE & USER FLOW SCENARIOS - KANTINKU

## BAGIAN I: PANDUAN IMPLEMENTASI TEKNIS

---

## 1. SETUP LARAVEL PROJECT

### 1.1 Prerequisites
```bash
- PHP 8.2 atau lebih tinggi
- MySQL 8.0
- Composer
- Node.js 18+
- npm atau yarn
```

### 1.2 Inisialisasi Project
```bash
# Clone atau setup project baru
laravel new kantinfood

# atau jika sudah ada direktori
cd kantinfood
composer install
npm install

# Copy env file
cp .env.example .env
php artisan key:generate

# Setup database
php artisan migrate
php artisan seed:initial

# Build frontend assets
npm run build
```

### 1.3 Project Structure
```
kantinfood/
├── app/
│   ├── Http/Controllers/
│   │   ├── Auth/
│   │   ├── StudentController.php
│   │   ├── AdminController.php
│   │   ├── SuperAdminController.php
│   │   ├── MenuController.php
│   │   ├── OrderController.php
│   │   └── PaymentController.php
│   ├── Models/
│   │   ├── User.php
│   │   ├── Menu.php
│   │   ├── Order.php
│   │   ├── Payment.php
│   │   └── ... (models lainnya)
│   ├── Services/
│   │   ├── OrderService.php
│   │   ├── PaymentService.php
│   │   ├── NotificationService.php
│   │   └── ReportService.php
│   ├── Middleware/
│   │   ├── CheckRole.php
│   │   └── VerifyStudent.php
│   └── Events/
│       ├── OrderCreated.php
│       └── OrderStatusChanged.php
├── database/
│   ├── migrations/
│   ├── seeders/
│   └── factories/
├── routes/
│   ├── api.php (mobile app)
│   ├── web.php (admin dashboard)
│   └── console.php
├── resources/
│   └── views/ (admin dashboard views)
├── config/
│   ├── sanctum.php (API auth)
│   ├── queue.php
│   └── settings.php (custom)
└── tests/
    ├── Feature/
    └── Unit/
```

---

## 2. IMPLEMENTASI DATABASE

### 2.1 Create Migrations
```bash
# Users & Roles
php artisan make:migration create_roles_table
php artisan make:migration create_users_table
php artisan make:migration create_user_balance_table

# Kantin & Menu
php artisan make:migration create_canteens_table
php artisan make:migration create_categories_table
php artisan make:migration create_menus_table

# Orders & Payments
php artisan make:migration create_orders_table
php artisan make:migration create_order_items_table
php artisan make:migration create_payments_table

# Supporting Tables
php artisan make:migration create_notifications_table
php artisan make:migration create_balance_transactions_table
php artisan make:migration create_stock_history_table
php artisan make:migration create_sales_reports_table
```

### 2.2 Run Migrations
```bash
php artisan migrate

# Rollback jika ada error
php artisan migrate:rollback
php artisan migrate --step=5
```

### 2.3 Create Seeders
```bash
php artisan make:seeder RoleSeeder
php artisan make:seeder UserSeeder
php artisan make:seeder CanteenSeeder
php artisan make:seeder CategorySeeder
php artisan make:seeder MenuSeeder
```

**Contoh RoleSeeder.php**:
```php
<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Role;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        Role::create([
            'name' => 'Siswa',
            'description' => 'Pengguna akhir yang memesan makanan'
        ]);
        
        Role::create([
            'name' => 'Admin Kantin',
            'description' => 'Pengelola operasional kantin'
        ]);
        
        Role::create([
            'name' => 'Super Admin',
            'description' => 'Administrator sistem keseluruhan'
        ]);
    }
}
```

### 2.4 Run Seeders
```bash
# Seed all
php artisan db:seed

# Seed specific
php artisan db:seed --class=RoleSeeder
php artisan db:seed --class=UserSeeder

# Fresh + seed (WARNING: drops all tables)
php artisan migrate:fresh --seed
```

---

## 3. MODEL ELOQUENT

### 3.1 User Model
```php
<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'username',
        'password',
        'role_id',
        'class',
        'nisn',
        'is_active'
    ];

    protected $hidden = ['password'];

    public function role()
    {
        return $this->belongsTo(Role::class);
    }

    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    public function balance()
    {
        return $this->hasOne(UserBalance::class);
    }

    public function notifications()
    {
        return $this->hasMany(Notification::class);
    }

    public function balanceTransactions()
    {
        return $this->hasMany(BalanceTransaction::class);
    }

    public function isStudent()
    {
        return $this->role->name === 'Siswa';
    }

    public function isAdmin()
    {
        return $this->role->name === 'Admin Kantin';
    }

    public function isSuperAdmin()
    {
        return $this->role->name === 'Super Admin';
    }
}
```

### 3.2 Order Model
```php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Order extends Model
{
    protected $fillable = [
        'user_id',
        'canteen_id',
        'order_number',
        'total_price',
        'status',
        'payment_status',
        'payment_method',
        'pickup_slot',
        'pickup_at',
        'notes',
        'ordered_at',
        'completed_at'
    ];

    protected $casts = [
        'ordered_at' => 'datetime',
        'completed_at' => 'datetime',
        'pickup_at' => 'datetime'
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function canteen(): BelongsTo
    {
        return $this->belongsTo(Canteen::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function payment(): HasOne
    {
        return $this->hasOne(Payment::class);
    }

    public function notifications(): HasMany
    {
        return $this->hasMany(Notification::class);
    }

    // Generate unique order number
    public static function generateOrderNumber(): string
    {
        $count = self::whereDate('created_at', today())->count() + 1;
        return 'KTK-' . date('Ymd') . '-' . str_pad($count, 4, '0', STR_PAD_LEFT);
    }
}
```

---

## 4. AUTHENTICATION & AUTHORIZATION

### 4.1 Sanctum API Authentication
```php
// config/sanctum.php
'stateful' => explode(',', env('SANCTUM_STATEFUL_DOMAINS', 'localhost,localhost:3000,localhost:8000')),

'api_middleware' => [
    \Laravel\Sanctum\Http\Middleware\EnsureFrontendRequestsAreStateful::class,
    'throttle:api',
    \Illuminate\Routing\Middleware\SubstituteBindings::class,
],
```

### 4.2 Login Controller
```php
<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class LoginController extends Controller
{
    public function login(Request $request)
    {
        $validated = $request->validate([
            'email' => 'required|email',
            'password' => 'required|min:6'
        ]);

        $user = User::where('email', $validated['email'])
                    ->orWhere('username', $validated['email'])
                    ->first();

        if (!$user || !Hash::check($validated['password'], $user->password)) {
            return response()->json([
                'message' => 'Email/password tidak sesuai'
            ], 401);
        }

        if (!$user->is_active) {
            return response()->json([
                'message' => 'Akun Anda tidak aktif'
            ], 403);
        }

        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'message' => 'Login berhasil',
            'token' => $token,
            'user' => $user->only(['id', 'name', 'email', 'role_id'])
        ]);
    }
}
```

### 4.3 Role-Based Middleware
```php
<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class CheckRole
{
    public function handle(Request $request, Closure $next, ...$roles)
    {
        if (!$request->user()) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }

        if (!in_array($request->user()->role->name, $roles)) {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        return $next($request);
    }
}
```

**Registered di** `bootstrap/app.php`:
```php
'role' => \App\Http\Middleware\CheckRole::class,
```

**Usage di routes**:
```php
Route::middleware(['auth:sanctum', 'role:Siswa'])->group(function () {
    Route::post('/orders', [OrderController::class, 'store']);
    Route::get('/orders', [OrderController::class, 'index']);
});

Route::middleware(['auth:sanctum', 'role:Admin Kantin'])->group(function () {
    Route::get('/admin/orders', [AdminOrderController::class, 'index']);
    Route::put('/admin/orders/{id}/status', [AdminOrderController::class, 'updateStatus']);
});

Route::middleware(['auth:sanctum', 'role:Super Admin'])->group(function () {
    Route::resource('/super-admin/users', SuperAdminUserController::class);
});
```

---

## 5. API ENDPOINTS IMPLEMENTATION

### 5.1 Order Controller
```php
<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Menu;
use App\Services\OrderService;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    protected $orderService;

    public function __construct(OrderService $orderService)
    {
        $this->orderService = $orderService;
    }

    // Create order (POST /api/orders)
    public function store(Request $request)
    {
        $validated = $request->validate([
            'items' => 'required|array',
            'items.*.menu_id' => 'required|exists:menus,id',
            'items.*.quantity' => 'required|integer|min:1',
            'items.*.notes' => 'nullable|string',
            'pickup_slot' => 'required|in:Istirahat 1,Istirahat 2',
            'notes' => 'nullable|string',
            'payment_method' => 'required|in:Digital Balance,QRIS,Cash'
        ]);

        // Validate pre-order condition
        $canteen = $request->user()->orders()->first()->canteen ?? 
                   Menu::find($validated['items'][0]['menu_id'])->canteen;
        
        if (!$this->isPreOrderValid($canteen)) {
            return response()->json([
                'message' => 'Waktu pemesanan sudah ditutup'
            ], 422);
        }

        // Create order
        $order = $this->orderService->createOrder(
            $request->user(),
            $validated
        );

        return response()->json([
            'message' => 'Pesanan berhasil dibuat',
            'order' => $order
        ], 201);
    }

    // Get user orders (GET /api/orders)
    public function index(Request $request)
    {
        $orders = $request->user()->orders()
            ->with('items.menu', 'payment')
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return response()->json($orders);
    }

    // Get order detail (GET /api/orders/{id})
    public function show(Order $order, Request $request)
    {
        if ($order->user_id !== $request->user()->id) {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        $order->load('items.menu', 'payment', 'notifications');

        return response()->json($order);
    }

    // Check if pre-order valid
    private function isPreOrderValid($canteen)
    {
        $now = now();
        $breakTime1Start = $canteen->break_time_1_start;
        
        return $now->format('H:i') < $breakTime1Start;
    }
}
```

---

## 6. PAYMENT SERVICE

### 6.1 Payment Service Class
```php
<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Payment;
use App\Models\UserBalance;
use App\Models\BalanceTransaction;
use Illuminate\Support\Str;

class PaymentService
{
    // Process digital balance payment
    public function processDigitalBalance(Order $order, float $amount)
    {
        $user = $order->user;
        $balance = $user->balance;

        if ($balance->balance < $amount) {
            throw new \Exception('Saldo tidak cukup');
        }

        // Debit balance
        $balance->update([
            'balance' => $balance->balance - $amount
        ]);

        // Record transaction
        BalanceTransaction::create([
            'user_id' => $user->id,
            'order_id' => $order->id,
            'type' => 'Debit',
            'amount' => $amount,
            'balance_before' => $balance->balance + $amount,
            'balance_after' => $balance->balance
        ]);

        // Create payment record
        $payment = Payment::create([
            'order_id' => $order->id,
            'amount' => $amount,
            'payment_method' => 'Digital Balance',
            'status' => 'Success',
            'paid_at' => now()
        ]);

        // Update order
        $order->update([
            'payment_status' => 'Paid'
        ]);

        return $payment;
    }

    // Generate QRIS payment
    public function generateQRISPayment(Order $order, float $amount)
    {
        $payment = Payment::create([
            'order_id' => $order->id,
            'amount' => $amount,
            'payment_method' => 'QRIS',
            'payment_reference' => 'KTK-' . date('Ymd') . '-' . Str::random(6),
            'status' => 'Pending'
        ]);

        // Generate QR Code (menggunakan library)
        $qrCode = $this->generateQRCode($payment->payment_reference, $amount);

        return [
            'payment_reference' => $payment->payment_reference,
            'qr_code' => $qrCode,
            'amount' => $amount,
            'expired_at' => now()->addMinutes(5)
        ];
    }

    // Verify QRIS payment
    public function verifyQRISPayment(string $paymentReference)
    {
        $payment = Payment::where('payment_reference', $paymentReference)->first();

        if (!$payment) {
            throw new \Exception('Payment not found');
        }

        // Update payment status
        $payment->update([
            'status' => 'Verified',
            'paid_at' => now()
        ]);

        // Update order
        $payment->order->update([
            'payment_status' => 'Paid'
        ]);

        return $payment;
    }

    private function generateQRCode(string $reference, float $amount)
    {
        // Implementasi QR code generation
        // Bisa gunakan library: simplesoftware/simple-qrcode
    }
}
```

---

## 7. NOTIFICATION SERVICE

### 7.1 Notification Service
```php
<?php

namespace App\Services;

use App\Models\Notification;
use App\Models\User;
use App\Events\NotificationCreated;

class NotificationService
{
    public function notify(User $user, string $type, string $title, string $message, $order = null)
    {
        $notification = Notification::create([
            'user_id' => $user->id,
            'order_id' => $order?->id,
            'type' => $type,
            'title' => $title,
            'message' => $message
        ]);

        // Fire event untuk broadcast/push notification
        event(new NotificationCreated($notification));

        // Optionally: send email
        // Mail::to($user->email)->send(new NotificationMail($notification));

        return $notification;
    }

    public function notifyOrderReceived(Order $order)
    {
        $this->notify(
            $order->user,
            'Order Received',
            'Pesanan Diterima',
            "Pesanan {$order->order_number} diterima kantin",
            $order
        );
    }

    public function notifyOrderStatusChange(Order $order)
    {
        $statusMessages = [
            'Confirmed' => 'Pesanan dikonfirmasi oleh admin',
            'Processing' => 'Pesanan sedang disiapkan',
            'Ready' => 'Pesanan SIAP! Ambil sekarang',
            'Completed' => 'Pesanan selesai diambil'
        ];

        $message = $statusMessages[$order->status] ?? 'Status pesanan berubah';

        $this->notify(
            $order->user,
            "Order {$order->status}",
            "Pesanan {$order->status}",
            $message,
            $order
        );
    }
}
```

---

## 8. QUEUE & JOBS (Optional)

### 8.1 Create Job for Async Processing
```bash
php artisan make:job ProcessOrderCompletion
php artisan make:job SyncInventoryStatus
php artisan make:job GenerateDailyReport
```

### 8.2 Job Example
```php
<?php

namespace App\Jobs;

use App\Models\Order;
use App\Services\NotificationService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class ProcessOrderCompletion implements ShouldQueue
{
    use Queueable;

    public function __construct(private Order $order) {}

    public function handle(NotificationService $notificationService)
    {
        // Update order status
        $this->order->update([
            'status' => 'Completed',
            'completed_at' => now()
        ]);

        // Generate sales report
        $this->order->canteen->generateDailyReport();

        // Notify user
        $notificationService->notifyOrderStatusChange($this->order);
    }
}
```

**Setup Queue Worker**:
```bash
# .env
QUEUE_CONNECTION=redis

# Jalankan queue worker
php artisan queue:work
```

---

## 9. TESTING

### 9.1 Feature Test Example
```php
<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Role;

class AuthenticationTest extends TestCase
{
    public function test_student_can_login(): void
    {
        $role = Role::where('name', 'Siswa')->first();
        $user = User::factory()->create([
            'role_id' => $role->id,
            'password' => bcrypt('password')
        ]);

        $response = $this->postJson('/api/auth/login', [
            'email' => $user->email,
            'password' => 'password'
        ]);

        $response->assertStatus(200)
                 ->assertJsonStructure(['token', 'user']);
    }

    public function test_invalid_password_fails(): void
    {
        $user = User::factory()->create();

        $response = $this->postJson('/api/auth/login', [
            'email' => $user->email,
            'password' => 'wrongpassword'
        ]);

        $response->assertStatus(401);
    }
}
```

### 9.1 Run Tests
```bash
php artisan test
php artisan test --filter=AuthenticationTest
php artisan test --coverage
```

---

## 10. DEPLOYMENT

### 10.1 Production Checklist
```bash
# Environment
cp .env.production .env
php artisan key:generate --force

# Database
php artisan migrate --force
php artisan db:seed --class=RoleSeeder --force

# Cache
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Assets
npm run build

# Permissions
chmod -R 755 storage
chmod -R 755 bootstrap/cache
```

### 10.2 Server Setup (Nginx)
```nginx
server {
    listen 80;
    server_name kantinku.example.com;
    
    root /var/www/kantinfood/public;
    index index.php;

    location ~ \.php$ {
        fastcgi_pass unix:/run/php/php8.2-fpm.sock;
        fastcgi_index index.php;
        include fastcgi_params;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
    }

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }
}
```

---

---

## BAGIAN II: USER FLOW SCENARIOS

---

## SKENARIO 1: PEMBELIAN PERTAMA SISWA

### Flow Lengkap: Registrasi hingga Selesai Pesanan

**Waktu**: Hari Senin, 08:30 (sebelum istirahat pertama 10:00)

**Actor**: Ahmad (siswa kelas X-A)

### Step 1: Download & Buka Aplikasi
```
1. Ahmad membuka aplikasi KantinKu
2. Splash screen menampilkan logo (2-3 detik)
3. Redirect ke login page
4. Ahmad melihat tombol "Daftar di sini"
```

### Step 2: Registrasi Akun
```
1. Klik "Daftar di sini"
2. Form registrasi muncul dengan field:
   - Nama Lengkap: "Ahmad Hidayat"
   - Kelas: "X-A"
   - Email: "ahmad@student.sch.id"
   - Username: "ahmad123"
   - Password: "password123" (minimal 8 karakter)
   - Konfirmasi Password: "password123"

3. Ahmad mengisi semua field

4. Sistem validasi:
   - Email belum terdaftar ✓
   - Username belum terdaftar ✓
   - Password match ✓
   - Format valid ✓

5. Ahmad klik "DAFTAR"

6. Server response:
   - Password di-encrypt
   - User disimpan ke database dengan role_id = 1 (Siswa)
   - Create user_balance dengan balance = 0
   - Tampil success message: "Registrasi berhasil! Silakan login"

7. Auto-redirect ke login page
```

### Step 3: Login
```
1. Ahmad lihat login page dengan field:
   - Email/Username
   - Password
   - Checkbox "Ingat saya"

2. Ahmad input:
   - Email: "ahmad@student.sch.id" atau "ahmad123"
   - Password: "password123"

3. Klik "MASUK"

4. Server authenticate:
   - Cari user by email/username ✓
   - Verifikasi password (bcrypt) ✓
   - Cek user is_active = TRUE ✓
   - Create JWT token

5. Response success:
   - Token: "eyJhbGciOiJIUzI1NiIs..."
   - User data: { id, name, role, class }

6. App menyimpan token ke local storage
7. Redirect ke Dashboard Siswa
```

### Step 4: Dashboard Pertama Kali
```
1. Ahmad melihat dashboard dengan:
   - Header: "Selamat Datang, Ahmad!"
   - Informasi Kantin:
     * Nama: "Kantin Lantai 1"
     * Buka: 06:00 - 17:00
     * Istirahat 1: 10:00 - 10:30
     * Istirahat 2: 12:00 - 12:30
   
   - Saldo Digital Card:
     * Saldo: Rp 0
     * Tombol "Top-up Saldo"
   
   - Tab Kategori: [Makanan Berat] [Minuman] [Camilan] [Paket]
   
   - Grid Menu (12 items):
     * Nasi Kuning (Rp 15k, Tersedia)
     * Mie Goreng (Rp 12k, Tersedia)
     * Es Teh (Rp 5k, Tersedia)
     * dll

2. Ahmad scroll-down untuk lihat lebih banyak menu
```

### Step 5: Cari & Filter Menu
```
1. Ahmad ingin cari "Nasi Kuning" spesifik

2. Klik search box
3. Input: "nasi kuning"
4. Sistem query:
   SELECT * FROM menus 
   WHERE name LIKE '%nasi kuning%' 
   AND canteen_id = 1

5. Real-time hasil:
   - Nasi Kuning (matching)
   - Mie Kuning (matching)

6. Ahmad klik "Nasi Kuning"
```

### Step 6: Lihat Detail Produk
```
1. Halaman detail "Nasi Kuning" menampilkan:
   - Header: "◄ Nasi Kuning" + favorite icon
   - Foto besar menu
   - Deskripsi: "Nasi kuning dengan bumbu rempah istimewa..."
   - Komposisi: "Beras, ayam, telur, rempah, garam"
   - Harga: Rp 15.000
   - Stok: 45 porsi | Status: ✅ Tersedia
   - Rating: ⭐ 4.8 (142 reviews)
   - Jumlah counter: ⊖ 1 ⊕
   - Catatan (optional): [empty]
   - Tombol: "+ KERANJANG" dan "BELI SEKARANG"

2. Ahmad ubah jumlah: ⊕ ⊕ = 2 porsi
3. Input catatan: "Pakai banyak sambal"
4. Klik "+ KERANJANG"

5. Toast notification: "✓ Nasi Kuning (2) ditambahkan ke keranjang"
```

### Step 7: Lanjut Belanja & Tambah Item
```
1. Ahmad kembali ke dashboard
2. Filter kategori "Minuman"
3. Scroll hasil
4. Klik "Es Teh Manis"

5. Detail Es Teh:
   - Harga: Rp 5.000
   - Stok: 90 porsi
   - Jumlah: 1
   - Catatan: "Tidak terlalu manis"

6. Klik "+ KERANJANG"
```

### Step 8: Review & Checkout dari Keranjang
```
1. Bottom navigation: Klik "Keranjang" (badge: [3] items)

2. Halaman keranjang menampilkan:
   - Item 1: Nasi Kuning x2
     * Harga satuan: Rp 15.000
     * Subtotal: Rp 30.000
     * Edit: ⊖ 2 ⊕ | Hapus: ✕
   
   - Item 2: Es Teh Manis x1
     * Harga satuan: Rp 5.000
     * Subtotal: Rp 5.000
     * Edit: ⊖ 1 ⊕ | Hapus: ✕
   
   - Summary:
     * Subtotal: Rp 35.000
     * Pajak (0%): Rp 0
     * Total: Rp 35.000

3. Ahmad klik "LANJUT CHECKOUT"
```

### Step 9: Form Checkout
```
1. Halaman checkout dengan form:

   PESANAN
   - [Card display items]
   - Total: Rp 35.000

   WAKTU PENGAMBILAN
   - ◉ Istirahat 1 (10:00-10:30)
   - ○ Istirahat 2 (12:00-12:30)
   
   CATATAN TAMBAHAN
   - [Text area] "Nasi yang hangat ya"

   METODE PEMBAYARAN
   - ◉ Saldo Digital
   - ○ QRIS
   - ○ Bayar di Tempat

2. Ahmad pilih opsi & klik "KONFIRMASI PESANAN"
```

### Step 10: Validasi Pre-Order & Balance
```
1. Server check:
   - Current time (08:35) < break_time_1_start (10:00) ✓
   - Pre-order valid ✓

2. Server check payment:
   - User balance = Rp 0
   - Required = Rp 35.000
   - Balance kurang!

3. Alert muncul:
   "Saldo digital tidak cukup (Rp 0 < Rp 35.000)"
   "Pilih metode pembayaran lain atau top-up saldo"

4. Ahmad switch metode: ○ QRIS
```

### Step 11: QRIS Payment
```
1. Generate QRIS dialog muncul:
   - Payment Reference: "KTK-20240318-ABC123"
   - QR Code image (lebar 200px)
   - Jumlah: Rp 35.000
   - Instruksi: "Scan dengan aplikasi pembayaran Anda (OVO, Dana, dll)"
   - Countdown: "Expired dalam 4:59..."

2. Ahmad scan QR code dengan aplikasi e-wallet

3. Verifikasi pembayaran:
   - Option admin verifikasi manual
   - Option sistem polling (simulasi)

4. Status: "Verifikasi pembayaran..."

5. Dalam 3-5 detik: "✅ Pembayaran berhasil!"
```

### Step 12: Order Confirmation
```
1. Success page menampilkan:
   - ✅ BERHASIL!
   - "Pesanan Diterima"
   - Nomor Pesanan: "KTK-20240318-0001"
   - Total: Rp 35.000
   - Waktu Ambil: Istirahat 1 (10:00)
   - Status: ⏳ Pending

   Tombol:
   - [PANTAU PESANAN]
   - [KEMBALI KE MENU]

   Info: "Notifikasi akan dikirim ketika pesanan siap"

2. Ahmad klik "PANTAU PESANAN"
```

### Step 13: Order Tracking
```
1. Halaman Order Tracking untuk KTK-20240318-0001:
   
   STATUS TIMELINE:
   ✓ Pesanan Diterima (10:00)
     Admin menerima pesanan
   
   ⟳ Sedang Diproses (dalam proses)
     Makanan sedang disiapkan
   
   ○ Siap Diambil
     Menunggu Anda
   
   ○ Selesai

   DETAIL:
   - Lokasi: Kantin Lantai 1
   - Estimasi Siap: 10:12 (dalam 8 menit)
   - Items:
     * Nasi Kuning x2
     * Es Teh Manis x1
   - Total: Rp 35.000
   - Metode: QRIS (Terbayar)

2. Ahmad melihat notifikasi masuk:
   "✅ Pesanan Diterima KTK-20240318-0001"
   (dari admin kantin)
```

### Step 14: Admin Menerima Pesanan
```
[Timeline Admin Kantin - Budi]

1. (10:00) Budi login ke dashboard admin
2. Dashboard menampilkan:
   - Pesanan Masuk: 1 pesanan baru (notifikasi visual/audio)

3. Klik detail pesanan KTK-20240318-0001:
   - Siswa: Ahmad Hidayat (X-A)
   - Items: Nasi Kuning x2, Es Teh x1
   - Total: Rp 35.000
   - Payment: ✅ Terbayar
   - Pickup: Istirahat 1
   - Catatan: "Nasi yang hangat ya"

4. Budi ubah status: Confirmed
   - Sistem kurangi stok otomatis:
     * Menu "Nasi Kuning": 45 - 2 = 43
     * Menu "Es Teh": 90 - 1 = 89
   - Catat di stock_history
   - Send notikasi ke Ahmad: "Pesanan dikonfirmasi"

5. Budi ubah status: Processing
   - Estimasi: 10 menit
   - Send notifikasi ke Ahmad: "Makanan sedang disiapkan"
   - Ahmad terima notif: ⟳ Sedang Diproses

6. (10:10) Budi: Makanan selesai disiapkan
   - Ubah status: Ready
   - Send notifikasi: "Pesanan SIAP! Ambil sekarang"
   - Ahmad terima alert: "✅ Pesanan Siap Diambil"
```

### Step 15: Pengambilan Pesanan
```
[Timeline Siswa - Ahmad]

1. (10:12) Ahmad terima notifikasi: "Pesanan siap diambil"

2. Ahmad pergi ke Kantin Lantai 1

3. Datang ke kantin, admin Budi siapkan pesanan:
   - Nasi Kuning x2 (dalam packaging)
   - Es Teh Manis x1 (dalam gelas)

4. Budi verifikasi:
   - Cek nama: "Ahmad?"
   - Cek pesanan: "KTK-20240318-0001?"
   - Cek status pembayaran: "Sudah dibayar"

5. Budi update status: Completed
   - Ahmad app auto update: ✅ Selesai
   - Send notifikasi: "Pesanan berhasil diambil"
   - Update sales dashboard:
     * Total orders +1
     * Revenue +35.000
     * Items sold +3

6. Catat transaksi ke sales_reports harian
```

---

## SKENARIO 2: ADMIN KANTIN MENGELOLA MENU & PESANAN

### Waktu: Hari Senin, 07:00 (sebelum jam buka)

### Step 1: Login Admin
```
1. Budi (admin kantin) buka web dashboard
2. Login dengan user: "budi_admin" / "admin123"
3. Sistem authenticate & create session
4. Redirect ke admin dashboard
```

### Step 2: Setup Menu Pagi
```
1. Budi lihat dashboard:
   - Pesanan hari ini: 0
   - Pendapatan: Rp 0
   - Status: "Kantin belum buka"

2. Klik "Menu Management"

3. Lihat daftar menu hari ini:
   - Nasi Kuning (Stok: 50)
   - Mie Goreng (Stok: 60)
   - Gado-gado (Stok: 0) ⚠️ HABIS

4. Budi klik "Edit" Gado-gado:
   - Ubah stok: 25 (restock pagi)
   - Set is_available = TRUE
   - Klik "SIMPAN"

5. Sistem update:
   - Stok berkurang dari 0 → 25
   - Catat di stock_history dengan type "Restock"
   - Menu sekarang available

6. Dashboard: Gado-gado siap dijual
```

### Step 3: Monitor Pesanan Masuk (Real-time)
```
[Waktu: 10:00-10:30 - Istirahat Pertama]

1. Pesanan mulai masuk:
   - 10:00: Ahmad pesan (KTK-20240318-0001)
   - 10:02: Siti pesan (KTK-20240318-0002)
   - 10:05: Fitri pesan (KTK-20240318-0003)

2. Dashboard admin update real-time:
   - Pesanan Masuk: 3 (notif visual/audio)
   - List pesanan baru:
     * KTK-001: Ahmad - Nasi x2, Teh x1 - Rp 35k - PENDING
     * KTK-002: Siti - Mie x1, Buah x1 - Rp 25k - PENDING
     * KTK-003: Fitri - Gado x1, Teh x1 - Rp 20k - PENDING

3. Budi mulai process:
   - Klik KTK-001 (Ahmad)
   - Review pesanan OK
   - Ubah status: Confirmed → Processing
   - Set estimasi: 8 menit
   - Stok berkurang otomatis:
     * Nasi Kuning: 50 - 2 = 48
     * Es Teh: 90 - 1 = 89
   - Notifi Ahmad: "Pesanan dikonfirmasi"

4. Budi kerjain order (8 menit)
   - Nasi kuning siap
   - Es teh siap
   - Ubah status: Ready
   - Notifi Ahmad: "Pesanan siap diambil!"
```

### Step 4: Laporan Penjualan Akhir Hari
```
[Waktu: 17:00 - Kantin tutup]

1. Budi klik "Laporan Penjualan"

2. Pilih: "Laporan Harian" (hari ini)

3. Sistem generate:
   - Total Pesanan: 23
   - Pesanan Berhasil: 22
   - Total Revenue: Rp 580.000
   - Total Item Terjual: 87 porsi
   - Menu Terlaris: Nasi Kuning (18 terjual)

4. Grafik penjualan per jam:
   - 10:00 (Istirahat 1): 15 pesanan
   - 12:00 (Istirahat 2): 8 pesanan

5. Budi export ke PDF untuk laporan kantin
```

---

## SKENARIO 3: SUPER ADMIN MONITORING GLOBAL

### Waktu: Hari Senin, 17:30 (sore)

### Step 1: Login Super Admin
```
1. Rina (super admin) login ke sistem
2. Redirect ke super admin dashboard (berbeda layout)
```

### Step 2: Global Monitoring
```
1. Dashboard menampilkan:
   - Total Users: 850 siswa, 12 admin, 3 super admin
   - Total Kantin: 3 kantin aktif
   - Total Revenue Hari Ini: Rp 1.850.000 (semua kantin)
   - Total Transaksi: 65 pesanan berhasil
   - Aktif Hari Ini: 245 transaksi (peak 11:00-11:30)

2. Grafik penggunaan sistem:
   - 7-hari terakhir: trend pesanan naik
   - Peak hour: 10:00-10:30 (istirahat 1)

3. Aktivitas terbaru:
   - Admin Budi: Edit menu (09:28)
   - Siswa Ahmad: Order (10:00)
   - System: Backup berhasil (08:00)
```

### Step 3: User Management
```
1. Klik "User Management"

2. Lihat daftar:
   - Total 865 users
   - Filter: Siswa (850), Admin (12), Super Admin (3)

3. Rina cari siswa bernama "Maya":
   - Hasil: Maya (Kelas X-B)
   - Status: ⛔ BLOCKED
   - Alasan: "Pembayaran tertunggak"

4. Rina klik: "Reset Password"
   - Generate password baru: "TmpP@ss2024"
   - Kirim ke email Maya
   - Notif: "Password reset berhasil"
```

### Step 4: Kantin Management
```
1. Klik "Kantin Management"

2. Lihat 3 kantin:
   - Kantin Lantai 1 (Manager: Budi)
     * Orders hari ini: 23 pesanan
     * Revenue: Rp 580.000
   
   - Kantin Lantai 2 (Manager: Eka)
     * Orders hari ini: 20 pesanan
     * Revenue: Rp 520.000
   
   - Kantin Halaman (Manager: Rini)
     * Orders hari ini: 22 pesanan
     * Revenue: Rp 750.000

3. Klik "Kantin Lantai 1" untuk detail:
   - View all menus
   - View all orders
   - View admin (Budi)
   - View reports
```

### Step 5: Database Backup
```
1. Klik "Settings" → "Database Management"

2. Klik "Backup Sekarang"

3. System process:
   - Backup dimulai...
   - Progress: 25% → 50% → 75% → 100%

4. Success notification:
   - File: "backup_20240318_173000.sql.gz"
   - Size: "85.4 MB"
   - Time: "2024-03-18 17:30:00"
   - Option: Download atau simpan di cloud storage

5. Auto backup di-schedule setiap hari jam 3 pagi
```

---

## SUMMARY USER FLOWS

| Flow | Actor | Duration | Outcome |
|------|-------|----------|---------|
| Registrasi & Pembelian | Siswa Baru | 20-30 menit | Order selesai, pesanan diterima kantin |
| Manajemen Pesanan | Admin Kantin | 8-10 menit/pesanan | Pesanan diproses & selesai |
| Monitoring Global | Super Admin | 5-10 menit | Laporan & insight sistem |

---

**Dokumentasi ini mencakup panduan teknis lengkap dan skenario penggunaan realistis untuk sistem KantinKu.**
