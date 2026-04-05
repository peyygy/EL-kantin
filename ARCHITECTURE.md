# ARSITEKTUR SISTEM KANTINKU

## 1. OVERVIEW SISTEM

**KantinKu** adalah sistem pemesanan kantin sekolah digital berbasis pre-order yang mengurangi antrean fisik, mempercepat transaksi, dan mengorganisir operasional kantin.

### Tujuan Sistem
- ✅ Mengurangi kepadatan antrean di kantin
- ✅ Mempercepat pemesanan dan pengambilan makanan
- ✅ Membantu pengelolaan produksi makanan
- ✅ Mendigitalisasi transaksi
- ✅ Menyediakan laporan penjualan real-time

---

## 2. STRUKTUR PENGGUNA (MULTI-ROLE SYSTEM)

### Level 1: Siswa (User/Pembeli)
- Memesan makanan sebelum jam istirahat
- Melakukan pembayaran digital
- Melacak status pesanan
- Melihat riwayat transaksi

### Level 2: Admin Kantin (Distributor/Pengelola)
- Mengelola menu (CRUD)
- Memproses pesanan masuk
- Mengatur stok barang
- Melakukan generasi laporan harian

### Level 3: Super Admin (Sistem Administrator)
- Mengelola semua pengguna
- Mengelola multi-kantin
- Monitoring sistem global
- Backup & restore database
- Pengaturan sistem keseluruhan

---

## 3. ARSITEKTUR TEKNIS

### Stack Teknologi yang Direkomendasikan

#### Backend
- **Framework**: Laravel 11 (PHP 8.2+)
- **Database**: MySQL 8.0
- **Authentication**: Laravel Sanctum (API) + JWT (Mobile)
- **Cache**: Redis
- **Real-time**: WebSocket (Laravel Echo/Pusher)

#### Frontend
- **Mobile**: Flutter atau React Native
- **Web Admin**: Livewire + Alpine.js (responsive)
- **UI Framework**: Tailwind CSS
- **State Management**: Bloc/Provider (Flutter) atau Redux/Context (React Native)

#### Infrastructure
- **Server**: Apache/Nginx
- **Storage**: Local storage + S3 compatible (untuk foto)
- **Queue**: Laravel Queues (untuk notifikasi)

---

## 4. ARSITEKTUR DATABASE

### Tabel Inti

#### 1. users
```
id (PK)
name
email / username
password (encrypted)
role_id (FK)
class (untuk siswa)
nisn (untuk siswa)
is_active
created_at
updated_at
```

#### 2. roles
```
id (PK)
name (Siswa, Admin Kantin, Super Admin)
description
permissions (JSON)
created_at
updated_at
```

#### 3. canteens
```
id (PK)
name
description
opening_time
closing_time
break_time_1_start
break_time_1_end
break_time_2_start
break_time_2_end
location
manager_id (FK -> users)
is_active
created_at
updated_at
```

#### 4. categories
```
id (PK)
name (Makanan Berat, Minuman, Camilan, Paket)
canteen_id (FK)
description
icon
ordering
is_active
created_at
updated_at
```

#### 5. menu
```
id (PK)
name
description
price
stock_quantity
min_stock_alert
category_id (FK)
canteen_id (FK)
image_url
is_available
created_at
updated_at
```

#### 6. orders
```
id (PK)
user_id (FK -> users/siswa)
canteen_id (FK)
order_number (unique)
total_price
status (Pending, Confirmed, Processing, Ready, Completed, Cancelled)
payment_status (Unpaid, Processing, Paid, Failed)
payment_method (Digital Balance, QRIS, Cash)
pickup_time (Istirahat 1, Istirahat 2)
notes
ordered_at
pickup_at (estimated)
completed_at
created_at
updated_at
```

#### 7. order_items
```
id (PK)
order_id (FK)
menu_id (FK)
quantity
unit_price
subtotal
notes
created_at
updated_at
```

#### 8. payments
```
id (PK)
order_id (FK)
amount
payment_method
payment_reference
status (Pending, Verified, Success, Failed)
paid_at
created_at
updated_at
```

#### 9. notifications
```
id (PK)
user_id (FK)
order_id (FK)
type (OrderReceived, OrderProcessing, OrderReady, PaymentSuccess)
title
message
is_read
read_at
created_at
updated_at
```

#### 10. sales_reports
```
id (PK)
canteen_id (FK)
report_date
total_orders
total_revenue
total_items_sold
popular_menu
report_type (Daily, Weekly, Monthly)
data (JSON)
created_at
updated_at
```

#### 11. user_balance
```
id (PK)
user_id (FK)
balance
last_topup
created_at
updated_at
```

#### 12. balance_transactions
```
id (PK)
user_id (FK)
order_id (FK)
type (Topup, Debit)
amount
balance_before
balance_after
created_at
updated_at
```

---

## 5. ALUR SISTEM UTAMA

### Alur Pemesanan Siswa
```
1. Siswa Login
   ↓
2. Lihat Dashboard Menu
   ↓
3. Filter/Cari Menu
   ↓
4. Lihat Detail Produk
   ↓
5. Tambah ke Keranjang
   ↓
6. Checkout
   ↓
7. Pilih Waktu Pengambilan
   ↓
8. Pilih Metode Pembayaran
   ↓
9. Konfirmasi & Lakukan Pembayaran
   ↓
10. Pesanan Terkirim ke Admin
   ↓
11. Terima Notifikasi Pesanan Diterima
   ↓
12. Pantau Status Pesanan Real-Time
   ↓
13. Ambil Pesanan & Selesai
```

### Alur Pemrosesan Admin Kantin
```
1. Admin Login
   ↓
2. Dashboard Monitoring (Pesanan Masuk)
   ↓
3. Terima Notifikasi Pesanan Baru
   ↓
4. Konfirmasi Pesanan (Confirmed)
   ↓
5. Ubah Status ke Processing
   ↓
6. Kurangi Stok Otomatis
   ↓
7. Ubah Status ke Ready
   ↓
8. Kirim Notifikasi ke Siswa
   ↓
9. Siswa Ambil Pesanan
   ↓
10. Ubah Status ke Completed
   ↓
11. Terima Laporan Harian
```

### Alur Super Admin
```
1. Super Admin Login
   ↓
2. Dashboard Global (Monitoring Semua Kantin)
   ↓
3. Manajemen Users
   ↓
4. Manajemen Admin Kantin
   ↓
5. Monitoring Transaksi Global
   ↓
6. Generate Laporan Sistem
   ↓
7. Pengaturan Sistem Global
```

---

## 6. FITUR KEAMANAN

### Authentication & Authorization
- ✅ Password encryption (bcrypt)
- ✅ Session management (Laravel)
- ✅ Role-based access control (RBAC)
- ✅ API rate limiting
- ✅ CORS protection
- ✅ CSRF token validation

### Data Security
- ✅ Input validation & sanitization
- ✅ SQL injection prevention (prepared statements)
- ✅ XSS protection
- ✅ Secure password reset
- ✅ Audit logging

---

## 7. STRUKTUR FOLDER LARAVEL

```
kantinfood/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Auth/
│   │   │   │   ├── LoginController.php
│   │   │   │   ├── RegisterController.php
│   │   │   │   └── LogoutController.php
│   │   │   ├── StudentController.php
│   │   │   ├── MenuController.php
│   │   │   ├── OrderController.php
│   │   │   ├── CartController.php
│   │   │   ├── PaymentController.php
│   │   │   ├── AdminController.php
│   │   │   ├── InventoryController.php
│   │   │   └── ReportController.php
│   │   ├── Middleware/
│   │   │   ├── CheckRole.php
│   │   │   ├── VerifyStudent.php
│   │   │   └── VerifyAdmin.php
│   │   └── Resources/
│   │       └── (API resources)
│   ├── Models/
│   │   ├── User.php
│   │   ├── Role.php
│   │   ├── Canteen.php
│   │   ├── Category.php
│   │   ├── Menu.php
│   │   ├── Order.php
│   │   ├── OrderItem.php
│   │   ├── Payment.php
│   │   ├── Notification.php
│   │   ├── UserBalance.php
│   │   └── SalesReport.php
│   ├── Services/
│   │   ├── OrderService.php
│   │   ├── PaymentService.php
│   │   ├── NotificationService.php
│   │   └── ReportService.php
│   └── Exceptions/
│       └── (custom exceptions)
├── database/
│   ├── migrations/
│   ├── seeders/
│   └── factories/
├── routes/
│   ├── web.php (admin dashboard)
│   ├── api.php (mobile app)
│   └── console.php
├── resources/
│   ├── views/ (admin dashboard)
│   ├── css/
│   ├── js/
│   └── components/
├── public/
│   └── uploads/ (menu images)
├── config/
│   └── (konfigurasi)
└── .env
```

---

## 8. API ENDPOINTS OUTLINE

### Authentication
```
POST   /api/auth/register          - Register siswa
POST   /api/auth/login             - Login (semua role)
POST   /api/auth/logout            - Logout
POST   /api/auth/refresh-token     - Refresh token
GET    /api/auth/me                - Get current user
POST   /api/auth/change-password   - Change password
```

### Menu & Category
```
GET    /api/menus                  - List menu
GET    /api/menus/{id}             - Detail menu
GET    /api/categories             - List kategori
GET    /api/menus/search           - Search menu
```

### Orders (Siswa)
```
POST   /api/orders                 - Create order
GET    /api/orders                 - My orders
GET    /api/orders/{id}            - Order detail
PUT    /api/orders/{id}/cancel     - Cancel order
GET    /api/orders/{id}/status     - Track status
```

### Cart
```
POST   /api/cart/add               - Add to cart
GET    /api/cart                   - View cart
PUT    /api/cart/update            - Update cart
DELETE /api/cart/{item_id}         - Remove item
POST   /api/cart/checkout          - Checkout
```

### Payments
```
POST   /api/payments/process       - Process payment
GET    /api/payments/{id}          - Payment status
POST   /api/payments/verify        - Verify payment
```

### Admin Kantin
```
GET    /api/admin/dashboard        - Dashboard stats
GET    /api/admin/orders           - Incoming orders
PUT    /api/admin/orders/{id}/status - Update order status
POST   /api/admin/menus            - Create menu
PUT    /api/admin/menus/{id}       - Update menu
DELETE /api/admin/menus/{id}       - Delete menu
GET    /api/admin/inventory        - Stock management
GET    /api/admin/reports          - Sales reports
```

### Super Admin
```
GET    /api/super-admin/users      - Manage users
POST   /api/super-admin/users      - Create user
GET    /api/super-admin/canteens   - Manage canteens
GET    /api/super-admin/reports    - Global reports
POST   /api/super-admin/backup     - Backup database
```

---

## 9. FITUR REAL-TIME

### WebSocket Events
- `order.created` - Pesanan baru untuk admin
- `order.status_updated` - Update status untuk siswa
- `menu.out_of_stock` - Notifikasi stok habis
- `notification.created` - Notifikasi real-time

---

## 10. INTEGRASI PEMBAYARAN

### Simulasi Pembayaran
- **Saldo Digital**: Debit dari user_balance
- **QRIS Simulasi**: Generate QR code unik, verifikasi manual/otomatis

### Flow Pembayaran
```
1. Pilih metode pembayaran
2. Generate payment reference
3. Verifikasi pembayaran (otomatis/manual)
4. Update order status
5. Kurangi stok barang
6. Kirim notifikasi ke siswa & admin
```

---

## 11. SISTEM NOTIFIKASI

### Tipe Notifikasi
| Event | Penerima | Message |
|-------|----------|---------|
| orderReceived | Siswa | Pesanan dikirim ke kantin |
| orderConfirmed | Siswa | Pesanan dikonfirmasi admin |
| orderProcessing | Siswa | Pesanan sedang diproses |
| orderReady | Siswa | Pesanan siap diambil |
| orderCompleted | Siswa | Pesanan selesai |
| paymentSuccess | Siswa | Pembayaran berhasil |
| stockAlert | Admin | Stok barang menipis |
| newOrder | Admin | Pesanan baru masuk |

### Channel Notifikasi
- In-app notifications (database)
- Push notifications (FCM untuk mobile)
- Email (opsional)

---

## 12. DASHBOARD & MONITORING

### Student Dashboard
- Menu harian
- Pesanan aktif
- Riwayat pesanan
- Notifikasi
- Saldo digital

### Admin Dashboard
- Pesanan masuk hari ini
- Total revenue hari ini
- Menu terlaris
- Stok barang
- Grafik penjualan
- Jam sibuk

### Super Admin Dashboard
- Total pengguna
- Total kantin
- Total revenue semua kantin
- Aktivitas sistem
- User management
- Canteen management

---

## 13. KENYAMANAN PENGGUNA (UX)

### Mobile-First Design
- ✅ Responsif di semua ukuran layar
- ✅ Navigasi gestur sederhana
- ✅ Loading time cepat
- ✅ Offline capability (cache)

### User Experience
- ✅ Warna cerah ramah pelajar
- ✅ Ikon jelas & intuitif
- ✅ Navigasi flat & sederhana
- ✅ Confirmation dialog sebelum aksi
- ✅ Notifikasi real-time

---

## 14. TIMELINE PENGEMBANGAN

| Fase | Durasi | Deliverable |
|------|--------|------------|
| Planning & Design | 1-2 minggu | ERD, Wireframe, Flowchart |
| Backend Development | 2-3 minggu | API, Database, Authentication |
| Frontend (Mobile) | 2-3 minggu | Siswa app, Admin dashboard |
| Testing & QA | 1 minggu | Bug testing, UAT |
| Deployment | 1 minggu | Production setup |

---

## 15. REKOMENDASI TEKNOLOGI SUMMARY

| Komponen | Teknologi |
|----------|-----------|
| Backend | Laravel 11 + PHP 8.2 |
| Database | MySQL 8.0 |
| Cache | Redis |
| Frontend Mobile | Flutter atau React Native |
| Frontend Web | Livewire + Tailwind CSS |
| Real-time | Laravel Echo + Pusher/Soketi |
| Storage | Local + S3 Compatible |
| Queue | Laravel Queues + Redis |
| Testing | PHPUnit + Jest |
| Deployment | Docker + GitHub Actions |

---

**Dokumen ini akan diperbarui sesuai progress pengembangan.**
