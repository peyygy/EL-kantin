# DOKUMENTASI FITUR LENGKAP - KANTINKU

## BAGIAN I: FITUR SISWA (END USER)

---

### 1. AUTHENTICATION & ACCOUNT MANAGEMENT

#### 1.1 Registrasi Akun Siswa
**Deskripsi**: Siswa membuat akun baru untuk menggunakan aplikasi.

**Flow**:
- Buka halaman register
- Input: Nama lengkap, Kelas, Email, Username, Password, Konfirmasi Password
- Sistem validasi:
  - Email belum terdaftar (unique constraint)
  - Username belum terdaftar (unique constraint)
  - Password minimal 8 karakter
  - Password & konfirmasi match
  - Email format valid
- Jika valid: Encrypt password & simpan ke database
- Auto assign role_id = 1 (Siswa)
- Create user_balance record dengan balance = 0
- Tampil success message
- Redirect ke login page

**API Endpoint**:
```
POST /api/auth/register
{
  "name": "Ahmad Hidayat",
  "class": "X-A",
  "email": "ahmad@student.sch.id",
  "username": "ahmad123",
  "password": "password123",
  "password_confirmation": "password123"
}

Response 201:
{
  "message": "Registrasi berhasil",
  "user": { "id": 1, "name": "Ahmad Hidayat", "role": "Siswa" }
}
```

---

#### 1.2 Login Siswa
**Deskripsi**: Siswa login ke aplikasi dengan email/username dan password.

**Flow**:
- Input email/username & password
- Validasi format email/username
- Cek user exists di database
  - Jika tidak ada: Increment failed login attempt
  - Jika attempt > 5: Blokir akun 10 menit & tampil error
- Verifikasi password dengan bcrypt
  - Jika tidak match: Increment failed attempt & error
  - Jika match: Reset failed attempt
- Ambil role user dari database
- Create session/JWT token
- Redirect sesuai role:
  - Siswa → Student Dashboard
  - Admin Kantin → Admin Dashboard
  - Super Admin → Super Admin Dashboard

**API Endpoint**:
```
POST /api/auth/login
{
  "email": "ahmad@student.sch.id",
  "password": "password123"
}

Response 200:
{
  "message": "Login berhasil",
  "token": "eyJhbGciOiJIUzI1NiIs...",
  "user": {
    "id": 1,
    "name": "Ahmad Hidayat",
    "role": "Siswa",
    "class": "X-A"
  }
}
```

---

#### 1.3 Logout
**Deskripsi**: Siswa keluar dari aplikasi dan destroy session/token.

**Flow**:
- User klik logout
- Destroy session/invalidate token
- Clear local storage
- Redirect ke login page

**API Endpoint**:
```
POST /api/auth/logout
Headers: Authorization: Bearer {token}

Response 200:
{
  "message": "Logout berhasil"
}
```

---

#### 1.4 Change Password
**Deskripsi**: Siswa mengubah password akun mereka.

**Flow**:
- Input old password, new password, confirm password
- Validasi:
  - Old password match dengan akun
  - New password berbeda dengan old
  - New password >= 8 karakter
  - Confirm password match
- Update password di database (encrypt)
- Tampil success message
- Optionally: Logout user dari semua device/session

**API Endpoint**:
```
POST /api/auth/change-password
{
  "current_password": "password123",
  "new_password": "newpassword456",
  "new_password_confirmation": "newpassword456"
}
```

---

### 2. DASHBOARD UTAMA SISWA

#### 2.1 Menampilkan Menu Harian
**Deskripsi**: Dashboard menampilkan daftar lengkap menu yang tersedia hari ini.

**Data yang ditampilkan**:
- Foto produk
- Nama menu
- Harga
- Kategori
- Status stok (Tersedia / Menipis / Habis)
- Label "Promo" atau "Terlaris" (opsional)

**Query Logic**:
```
SELECT * FROM menus 
WHERE canteen_id = {CANTEEN_ID} 
AND is_available = TRUE 
AND stock_quantity > 0
ORDER BY is_featured DESC, created_at DESC
```

**API Endpoint**:
```
GET /api/menus?canteen_id={CANTEEN_ID}&limit=20&page=1

Response:
{
  "data": [
    {
      "id": 1,
      "name": "Nasi Kuning",
      "price": 15000,
      "image_url": "/uploads/menu/nasi-kuning.jpg",
      "category": "Makanan Berat",
      "stock_quantity": 45,
      "status": "Tersedia",
      "is_featured": false
    },
    ...
  ],
  "pagination": { "total": 12, "per_page": 20, "current_page": 1 }
}
```

---

#### 2.2 Informasi Kantin (Jam Operasional & Jadwal Istirahat)
**Deskripsi**: Tampilkan informasi penting tentang kantin.

**Data**:
- Nama kantin
- Jam buka & tutup
- Jadwal istirahat (waktu & durasi)
- Lokasi kantin
- Status (buka/tutup)

**Query**:
```
SELECT * FROM canteens WHERE id = {CANTEEN_ID}
```

**API Endpoint**:
```
GET /api/canteens/{canteen_id}

Response:
{
  "id": 1,
  "name": "Kantin Lantai 1",
  "opening_time": "06:00",
  "closing_time": "17:00",
  "break_time_1": { "start": "10:00", "end": "10:30" },
  "break_time_2": { "start": "12:00", "end": "12:30" },
  "status": "Buka"
}
```

---

### 3. SISTEM KATEGORI & PENCARIAN

#### 3.1 Filter Kategori
**Deskripsi**: Siswa dapat memfilter menu berdasarkan kategori.

**Kategori default**:
- Makanan Berat
- Minuman
- Camilan
- Paket Hemat
- Dessert

**Logic**:
- User klik kategori
- Filter menu WHERE category_id = selected_id
- Update tampilan menu sesuai filter
- Tampil jumlah menu dalam kategori

**API Endpoint**:
```
GET /api/menus?category_id={CATEGORY_ID}&canteen_id={CANTEEN_ID}

Response:
{
  "category": "Makanan Berat",
  "count": 5,
  "items": [...]
}
```

---

#### 3.2 Pencarian Menu
**Deskripsi**: Siswa mencari menu menggunakan search box.

**Logic**:
- Input nama menu di search box
- Query WHERE name LIKE '%input%'
- Real-time search (tidak perlu submit)
- Highlight hasil yang cocok
- Jika tidak ada hasil: Tampil "Tidak ada menu ditemukan"

**API Endpoint**:
```
GET /api/menus/search?q=nasi&canteen_id={CANTEEN_ID}

Response:
{
  "query": "nasi",
  "results": [
    { "id": 1, "name": "Nasi Kuning", ... },
    { "id": 2, "name": "Nasi Goreng", ... }
  ]
}
```

---

#### 3.3 Sorting Harga
**Deskripsi**: Urutkan hasil pencarian berdasarkan harga.

**Opsi**:
- Termurah (ASC)
- Termahal (DESC)

**API Endpoint**:
```
GET /api/menus?sort=price&order=asc

GET /api/menus?sort=price&order=desc
```

---

### 4. DETAIL PRODUK

#### 4.1 Halaman Detail Menu
**Deskripsi**: Tampilkan informasi lengkap tentang menu yang dipilih.

**Informasi**:
- Foto produk (large resolution)
- Nama menu
- Deskripsi lengkap
- Komposisi bahan
- Harga
- Stok tersedia
- Rating & review (opsional)
- Input jumlah pesanan (counter)
- Catatan tambahan (text area)
- Tombol "Tambah ke Keranjang"
- Tombol "Beli Sekarang"

**API Endpoint**:
```
GET /api/menus/{menu_id}

Response:
{
  "id": 1,
  "name": "Nasi Kuning",
  "description": "Nasi kuning dengan bumbu rempah istimewa...",
  "composition": "Beras, ayam, telur, rempah, garam...",
  "price": 15000,
  "stock_quantity": 45,
  "image_url": "/uploads/menu/nasi-kuning.jpg",
  "rating": 4.8,
  "reviews_count": 142,
  "category": { "id": 1, "name": "Makanan Berat" }
}
```

---

#### 4.2 Input Jumlah Pesanan
**Logic**:
- User dapat mengubah jumlah via + dan - button
- Min: 1, Max: stock_quantity
- Real-time update harga subtotal
- Tampil total harga di bawah

---

### 5. KERANJANG BELANJA

#### 5.1 Lihat Keranjang
**Deskripsi**: Tampilkan semua item yang ada di keranjang.

**Items yang tampil**:
- Foto menu (thumbnail)
- Nama menu
- Harga satuan
- Jumlah (dengan counter)
- Subtotal
- Tombol hapus

**Data Structure**:
```
Cart Items (stored in local storage / session):
[
  {
    "menu_id": 1,
    "name": "Nasi Kuning",
    "price": 15000,
    "quantity": 2,
    "subtotal": 30000,
    "notes": "Pakai banyak sambal"
  },
  ...
]
```

---

#### 5.2 Edit Jumlah Pesanan
**Logic**:
- User klik +/- counter
- Update quantity dalam keranjang
- Auto recalculate subtotal
- Auto recalculate total harga
- Simpan perubahan ke local storage

---

#### 5.3 Hapus Item dari Keranjang
**Logic**:
- User klik tombol hapus / X
- Confirm dialog: "Hapus item ini?"
- Hapus item dari array
- Update total harga
- Tampil empty state jika keranjang kosong

---

#### 5.4 Ringkasan Keranjang
**Data**:
- Subtotal (total semua item)
- Pajak (opsional, default 0%)
- Total harga keseluruhan
- Jumlah item

**Auto Calculate**:
```python
subtotal = sum(item.quantity * item.price for item in cart)
tax = subtotal * 0% (atau bisa di-set di admin)
total = subtotal + tax
```

---

### 6. SISTEM PRE-ORDER TERJADWAL

#### 6.1 Pemilihan Waktu Pengambilan
**Deskripsi**: Siswa memilih jam berapa pesanan akan diambil.

**Opsi**:
- Istirahat Pertama: Ambil pada jam istirahat 1
- Istirahat Kedua: Ambil pada jam istirahat 2

**Logic**:
- System ambil jadwal istirahat dari canteen record
- Tampilkan kedua opsi dengan waktu
- Auto-check validasi:
  - Pesanan hanya bisa dibuat sebelum jam istirahat pertama
  - Jika sudah lewat istirahat 1, hanya opsi istirahat 2
  - Jika sudah lewat jam istirahat 2, tampil notif "Kantin tutup"

---

#### 6.2 Validasi Pre-Order (Hanya sebelum Jam Istirahat)
**Logic**:
- Cek waktu sistem saat ini
- Bandingkan dengan break_time_1_start dari canteen
- Jika current_time > break_time_1_start: Tampil "Maaf, waktu pemesanan sudah ditutup"
- Jika valid: Tampilkan form checkout

---

#### 6.3 Catatan Tambahan Pesanan
**Deskripsi**: Field untuk catatan khusus dari siswa ke kantin.

**Contoh**:
- "Nasi pakai banyak sambal"
- "Teh tanpa gula"
- "Ayam tanpa tepung"
- "Paling pedas"

**Field**: Text area (optional)

---

### 7. SISTEM PEMBAYARAN DIGITAL

#### 7.1 Metode Pembayaran: Saldo Digital
**Deskripsi**: Pembayaran menggunakan saldo digital yang tersimpan di akun.

**Flow**:
1. User pilih "Saldo Digital"
2. Sistem query total balance dari user_balance table
3. Validasi:
   - Cek balance >= total_price
   - Jika kurang: Tampil error & suggest top-up
4. Jika valid:
   - Create payment record dengan status "Processing"
   - Debit balance dari user_balance
   - Catat debit transaction di balance_transactions
   - Update order status: payment_status = "Paid"
5. Tampilkan confirmation dengan detail:
   - Saldo sebelumnya
   - Saldo sesudahnya
   - Jumlah yang dikurangi

**API Endpoint**:
```
POST /api/payments/digital-balance
{
  "order_id": 1,
  "amount": 45000
}

Response:
{
  "transaction_id": "TXN20240316001",
  "status": "Success",
  "user_balance_before": 150000,
  "user_balance_after": 105000,
  "message": "Pembayaran berhasil"
}
```

---

#### 7.2 Metode Pembayaran: QRIS (Simulasi)
**Deskripsi**: Pembayaran menggunakan QRIS yang di-generate sistem.

**Flow**:
1. User pilih "QRIS"
2. System generate:
   - Unique payment reference: `KTK-20240316-001`
   - QR Code dengan data pembayaran
3. Tampilkan QR Code di screen dengan:
   - Reference number
   - Jumlah pembayaran
   - Instruksi scan
   - Countdown timer (5 menit timeout)
4. User scan dengan aplikasi pembayaran (OVO, Dana, dll)
5. Verifikasi pembayaran:
   - Option 1: Manual - Admin konfirmasi pembayaran
   - Option 2: Otomatis - Sistem polling callback (simulasi)
6. Update order status: payment_status = "Verified"
7. Tampilkan success message

**API Endpoint**:
```
POST /api/payments/qris
{
  "order_id": 1,
  "amount": 45000
}

Response:
{
  "payment_reference": "KTK-20240316-001",
  "qr_code": "iVBORw0KGgoAAAANSUhEUgAAAAUA...",
  "status": "Pending Verification",
  "expired_at": "2024-03-16T10:05:00Z"
}

// Polling untuk cek status
GET /api/payments/qris/verify/{payment_reference}

Response:
{
  "status": "Verified"
}
```

---

#### 7.3 Metode Pembayaran: Bayar Nanti (Cash)
**Deskripsi**: Pembayaran dilakukan saat pengambilan (simulasi cash).

**Flow**:
1. User pilih "Bayar di Tempat"
2. Set payment_status = "Unpaid"
3. Tampilkan notification:
   - "Pesanan Anda berhasil dibuat"
   - "Bayar Rp 45.000 saat pengambilan"
4. Admin akan menerima notifikasi untuk pesanan dengan payment pending
5. Saat siswa ambil: Admin konfirmasi pembayaran
6. Update order: payment_status = "Paid"

---

### 8. STATUS & PELACAKAN PESANAN

#### 8.1 Status Pesanan Real-Time
**Status Flow**:
```
Pending → Confirmed → Processing → Ready → Completed
   ↓
Cancelled (bisa dari mana saja)
```

**Status Details**:

| Status | Meaning | Triggered By | Untuk User |
|--------|---------|--------------|-----------|
| Pending | Menunggu admin konfirmasi | Order created | Pesanan diterima kantin |
| Confirmed | Admin konfirmasi ketersediaan | Admin action | Pesanan dikonfirmasi |
| Processing | Sedang disiapkan | Admin action | Makanan sedang dibuat |
| Ready | Siap diambil | Admin action | Pesanan siap di kantin |
| Completed | Pesanan selesai | Admin/System | Pesanan sudah diambil |
| Cancelled | Pesanan dibatalkan | Admin/User/System | Pesanan tidak jadi |

**API Endpoint** (untuk tracking):
```
GET /api/orders/{order_id}/status

Response:
{
  "order_number": "KTK-20240316-0001",
  "current_status": "Processing",
  "timeline": [
    {
      "status": "Pending",
      "timestamp": "2024-03-16T10:00:00Z",
      "message": "Pesanan diterima"
    },
    {
      "status": "Confirmed",
      "timestamp": "2024-03-16T10:02:00Z",
      "message": "Admin konfirmasi ketersediaan"
    },
    {
      "status": "Processing",
      "timestamp": "2024-03-16T10:05:00Z",
      "message": "Makanan sedang disiapkan"
    }
  ],
  "estimated_ready_time": "2024-03-16T10:15:00Z"
}
```

---

#### 8.2 Estimasi Waktu Penyelesaian
**Logic**:
- Admin set estimasi saat ubah status ke "Processing"
- Sistem hitung: current_time + estimated_minutes
- Tampilkan countdown timer di app
- Update otomatis jika admin ubah estimasi

---

### 9. RIWAYAT TRANSAKSI

#### 9.1 Lihat Riwayat Pesanan
**Deskripsi**: Halaman yang menampilkan semua pesanan sebelumnya.

**Data yang ditampilkan**:
- Order number (KTK-20240316-0001)
- Tanggal & waktu order
- Total pembayaran
- Status pesanan
- Items yang dipesan (ringkasan)
- Tombol "Ulangi Pesanan"

**Grouping**:
- Hari Ini
- Kemarin
- Minggu Lalu
- Bulan Lalu
- Lebih Lama

**API Endpoint**:
```
GET /api/orders?user_id={USER_ID}&limit=50&page=1&sort=latest

Response:
{
  "data": [
    {
      "id": 1,
      "order_number": "KTK-20240316-0001",
      "total_price": 45000,
      "status": "Completed",
      "created_at": "2024-03-16T10:00:00Z",
      "items": [
        { "name": "Nasi Kuning x2", "price": 30000 },
        { "name": "Es Teh x1", "price": 5000 }
      ]
    }
  ]
}
```

---

#### 9.2 Detail Transaksi
**Deskripsi**: Tampilkan detail lengkap satu pesanan.

**Informasi**:
- Order number & waktu pemesanan
- Informasi kantin
- Jam pengambilan (istirahat 1 atau 2)
- List items lengkap dengan harga satuan
- Total pembayaran
- Metode pembayaran
- Status pembayaran
- Status pengambilan
- Catatan dari siswa
- Tanggal selesai

---

### 10. SISTEM NOTIFIKASI

#### 10.1 Tipe-Tipe Notifikasi
| Event | Notifikasi | Trigger |
|-------|-----------|---------|
| Pesanan Diterima | "Pesanan KTK-001 diterima kantin" | Saat order created |
| Pesanan Dikonfirmasi | "Pesanan KTK-001 dikonfirmasi admin" | Admin confirm |
| Pesanan Diproses | "Pesanan KTK-001 sedang disiapkan" | Admin set status processing |
| Pesanan Siap | "Pesanan KTK-001 SIAP! Ambil sekarang" | Admin set status ready |
| Pembayaran Berhasil | "Pembayaran Rp 45.000 berhasil" | Payment verified |
| Stok Menipis | "Menu Nasi Kuning stok tinggal 3" | Stock < min_alert (admin only) |

#### 10.2 Delivery Channel Notifikasi
- **In-App Notifications**: Tersimpan di database, tampil di bell icon
- **Push Notifications**: Media ke smartphone (Firebase Cloud Messaging)
- **Email** (opsional): Notif penting ke email siswa

#### 10.3 Manage Notifikasi
- User dapat mark as read
- User dapat delete notifikasi
- Auto clear notifikasi lama (> 30 hari)
- Unread badge di app icon

**API Endpoint**:
```
GET /api/notifications?user_id={USER_ID}

PUT /api/notifications/{notification_id}/read

DELETE /api/notifications/{notification_id}
```

---

### 11. TOP-UP SALDO DIGITAL (SISWA)

#### 11.1 Fitur Top-Up
**Deskripsi**: Siswa dapat menambah saldo digital untuk pembayaran.

**Flow**:
1. User klik "Top-up Saldo" di profile atau payment page
2. Input jumlah top-up
3. Pilih metode pembayaran:
   - Transfer manual (admin verifikasi)
   - QRIS simulasi
4. Tunggu verifikasi
5. Update balance di user_balance table
6. Catat transaksi di balance_transactions dengan type = "Topup"

**API Endpoint**:
```
POST /api/topup
{
  "amount": 50000,
  "method": "qris"
}

// Admin verification
PUT /api/topup/{topup_id}/verify
{
  "status": "verified"
}
```

---

## BAGIAN II: FITUR ADMIN KANTIN

---

### 1. LOGIN ADMIN

#### 1.1 Autentikasi Admin
**Flow**: Sama seperti login siswa, namun auth sebagai role "Admin Kantin".

**Validasi Tambahan**:
- Verifikasi akun active (is_active = TRUE)
- Verifikasi belum ada session admin dari user lain (opsional)

---

### 2. DASHBOARD ADMIN KANTIN

#### 2.1 Ringkasan Operasional Harian
**KPI yang ditampilkan**:

| KPI | Kalkulasi | Updated |
|-----|-----------|---------|
| Pesanan Masuk | COUNT orders WHERE DATE = today | Real-time |
| Pesanan Selesai | COUNT orders WHERE status = completed | Real-time |
| Total Revenue | SUM order.total_price WHERE DATE = today | Real-time |
| Total Item Terjual | SUM order_items.quantity | Real-time |
| Menu Terlaris | ORDER BY SUM quantity | Real-time |

**API Endpoint**:
```
GET /api/admin/dashboard

Response:
{
  "today": {
    "total_orders": 23,
    "completed_orders": 18,
    "total_revenue": 580000,
    "total_items_sold": 87,
    "top_menu": [
      { "name": "Nasi Kuning", "sold": 18 },
      { "name": "Gado-gado", "sold": 15 }
    ]
  },
  "chart_data": {
    "hourly_sales": [5, 8, 12, ... ]  // per jam 06-17
  }
}
```

---

#### 2.2 Grafik Penjualan Harian
**Visualisasi**: Bar chart atau line chart
- X-axis: Jam (06:00 - 17:00, interval 1 jam)
- Y-axis: Jumlah pesanan atau revenue
- Tampilkan peak hours

#### 2.3 Pesanan Masuk Real-Time
**Fitur**:
- List pesanan terbaru teratas
- Auto-refresh setiap 5-10 detik
- Highlight pesanan baru dengan notifikasi visual/audio
- Klik untuk buka detail

---

### 3. MANAJEMEN MENU (CRUD)

#### 3.1 Lihat Daftar Menu
**Tampilan**: Tabel atau card grid
- Filter kategori
- Search nama menu
- Tampil: Foto, Nama, Harga, Stok, Status, Aksi (Edit/Hapus)

**API Endpoint**:
```
GET /api/admin/menus?canteen_id={CANTEEN_ID}

Response:
{
  "data": [
    {
      "id": 1,
      "name": "Nasi Kuning",
      "price": 15000,
      "stock_quantity": 45,
      "category": "Makanan Berat",
      "image_url": "/uploads/menu/nasi-kuning.jpg",
      "is_available": true
    }
  ]
}
```

---

#### 3.2 Tambah Menu Baru
**Form Fields**:
- Nama menu
- Kategori (dropdown)
- Deskripsi
- Komposisi
- Harga
- Stok awal
- Min stock alert
- Upload foto
- Checkbox: Aktif, Featured

**Validasi**:
- Nama tidak boleh kosong
- Kategori harus dipilih
- Harga > 0
- Stok >= 0
- Foto: Max 5MB, format JPG/PNG

**API Endpoint**:
```
POST /api/admin/menus
{
  "name": "Nasi Kuning",
  "category_id": 1,
  "description": "Nasi kuning dengan bumbu...",
  "price": 15000,
  "stock_quantity": 45,
  "min_stock_alert": 5,
  "image": <file>,
  "is_available": true
}

Response 201:
{
  "message": "Menu berhasil ditambahkan",
  "menu": { "id": 1, "name": "Nasi Kuning", ... }
}
```

---

#### 3.3 Edit Menu
**Flow**:
- Klik menu yang ingin diedit
- Form pre-filled dengan data lama
- Update field yang ingin diubah
- Optional: Upload foto baru
- Simpan perubahan

**API Endpoint**:
```
PUT /api/admin/menus/{menu_id}
{
  "name": "Nasi Kuning",
  "price": 17000,
  "stock_quantity": 50,
  ...
}
```

---

#### 3.4 Hapus Menu
**Flow**:
- Klik delete button
- Confirmation dialog
- Soft delete (set is_available = FALSE) atau hard delete
- Update list view

**API Endpoint**:
```
DELETE /api/admin/menus/{menu_id}
```

---

#### 3.5 Upload & Ganti Foto Menu
**Spesifikasi**:
- Format: JPG, PNG, WebP
- Max size: 5MB
- Resolusi: Minimal 400x400px
- Auto resize ke 600x600px untuk display

**Cloud Storage**: Local atau S3-compatible
- Path: `/uploads/menus/{menu_id}/{timestamp}.jpg`

---

### 4. MANAJEMEN PESANAN REAL-TIME

#### 4.1 Daftar Pesanan Masuk
**Tampilan**:
- List terbaru teratas
- Filter by status
- Filter by pickup time
- Search by student name / order number
- Auto-refresh setiap 5 detik

**Data ditampilkan**:
- Order number
- Nama siswa
- Total harga
- Items (ringkasan)
- Status pesanan
- Waktu dipesan
- Aksi button

**API Endpoint**:
```
GET /api/admin/orders?canteen_id={CANTEEN_ID}&status=pending

Response:
{
  "data": [
    {
      "id": 1,
      "order_number": "KTK-20240316-0001",
      "student_name": "Ahmad",
      "total_price": 45000,
      "items_count": 3,
      "status": "Pending",
      "created_at": "2024-03-16T10:00:00Z"
    }
  ]
}
```

---

#### 4.2 Detail Pesanan & Ubah Status
**Tampilan Detail**:
- Informasi siswa
- Items lengkap
- Catatan dari siswa
- Waktu pengambilan
- Payment status
- Current order status

**Ubah Status**:
- Dropdown untuk pilih status baru
- Estimasi waktu penyelesaian (minimal untuk status "Processing")
- Tombol "Simpan Perubahan Status"
- Auto send notifikasi ke siswa

**API Endpoint**:
```
PUT /api/admin/orders/{order_id}/status
{
  "status": "Processing",
  "estimated_minutes": 10,
  "notes": "Sedang disiapkan"
}
```

---

### 5. SISTEM PENGURANGAN STOK OTOMATIS

#### 5.1 Pengurangan Stok saat Order Berhasil
**Logic**:
- Saat order status = "Confirmed" dan payment = "Paid"
- Untuk setiap order_item, kurangi menu.stock_quantity
- Catat di stock_history table

**Query**:
```sql
UPDATE menus 
SET stock_quantity = stock_quantity - {order_item.quantity}
WHERE id = {menu_id}
```

**Record Stock History**:
```sql
INSERT INTO stock_history (menu_id, quantity_before, quantity_after, type, reference_order_id)
VALUES ({menu_id}, {before}, {after}, 'Order', {order_id})
```

---

#### 5.2 Notifikasi Stok Menipis
**Logic**:
- Cek stock_quantity < min_stock_alert
- Jika ya: Buat notifikasi untuk admin
- Tampilkan di dashboard dengan warning icon/color merah

**API untuk Cek Stok**:
```
GET /api/admin/inventory

Response:
{
  "low_stock_items": [
    {
      "id": 3,
      "name": "Gado-gado",
      "stock": 2,
      "min_alert": 5,
      "status": "Stok Menipis"
    }
  ]
}
```

---

#### 5.3 Penanda Otomatis Stok Habis
**Logic**:
- Jika stock_quantity = 0, set is_available = FALSE
- Update menu view: tampil badge "HABIS"
- Pada siswa app: not selectable, button disabled

**Restock**:
- Admin manual input jumlah restock
- Update stock_quantity
- Set is_available = TRUE otomatis
- Catat di stock_history dengan type = "Restock"

---

### 6. LAPORAN PENJUALAN

#### 6.1 Laporan Harian
**Data**:
- Total pesanan & pesanan berhasil
- Total revenue
- Item terjual
- Menu terlaris
- Time-series data (per jam)

**Query**:
```sql
SELECT 
  COUNT(*) as total_orders,
  COUNT(CASE WHEN status = 'Completed' THEN 1 END) as completed,
  SUM(total_price) as total_revenue,
  SUM(quantity) as items_sold
FROM orders o
JOIN order_items oi ON o.id = oi.order_id
WHERE DATE(o.created_at) = CURDATE()
AND o.canteen_id = {CANTEEN_ID}
```

---

#### 6.2 Laporan Mingguan & Bulanan
**Grouping**: Per hari dalam periode
- Tampil grafik trend
- Comparison dengan minggu/bulan sebelumnya

---

#### 6.3 Export Laporan
**Format**: PDF, Excel, CSV
- Print-friendly layout
- Include header (Kantin name, period)
- Include chart/grafik
- Include signature space untuk approval

**API Endpoint**:
```
GET /api/admin/reports/export?format=pdf&period=daily

Returns: PDF file download
```

---

## BAGIAN III: FITUR SUPER ADMIN

---

### 1. AKSES SISTEM PENUH

Super Admin memiliki akses ke:
- Semua menu admin kantin
- Plus: User management, Kantin management, Global monitoring

---

### 2. MANAJEMEN PENGGUNA

#### 2.1 Kelola Akun Siswa
**Fitur**:
- Lihat daftar semua siswa
- Reset password siswa
- Blokir akun siswa
- Hapus akun siswa
- Export user list

**API Endpoint**:
```
GET /api/super-admin/users?role=siswa

PUT /api/super-admin/users/{user_id}/reset-password
{
  "new_password": "auto_generated_password"
}

PUT /api/super-admin/users/{user_id}/status
{
  "is_active": false
}
```

---

#### 2.2 Kelola Akun Admin Kantin
**Fitur**:
- Lihat daftar admin kantin
- Tambah admin kantin baru
- Reset password admin
- Blokir/nonaktifkan admin
- Hapus admin kantin

**Form Tambah Admin**:
- Nama
- Email
- Username
- Kantin assignment
- Password (auto-generate atau manual)

---

### 3. MANAJEMEN MULTI-KANTIN

#### 3.1 Tambah Kantin Baru
**Form**:
- Nama kantin
- Deskripsi
- Jam operasional (buka/tutup)
- Jadwal istirahat (2x istirahat)
- Lokasi (GPS atau text)
- Manager/Admin assignment

---

#### 3.2 Monitor Performa Kantin
**Metrics per Kantin**:
- Total pesanan bulan ini
- Total revenue bulan ini
- Active users
- Trend grafik
- Comparison antar kantin

---

### 4. MONITORING SISTEM GLOBAL

#### 4.1 Dashboard Global Stats
**KPI**:
- Total active users
- Total kantin
- Total revenue (all canteens)
- Total transactions today
- System usage percentage

---

#### 4.2 Grafik Penggunaan Sistem
- Trend pesanan per hari (30 hari)
- Revenue trend
- Active users trend
- Peak hour analysis

---

### 5. BACKUP & RESTORE DATABASE

#### 5.1 Backup Database
**Features**:
- Manual trigger backup
- Auto backup daily (3 AM)
- Select komponen backup (tabel tertentu atau full)
- Compress backup file
- Store di local atau cloud

**API Endpoint**:
```
POST /api/super-admin/backup

Response:
{
  "backup_id": "backup_20240316_093000",
  "status": "completed",
  "file_size": "45.2 MB",
  "backup_time": "2024-03-16T09:30:00Z"
}
```

---

#### 5.2 Restore Database
**Flow**:
1. Super admin pilih backup file
2. Confirm restore (warning: data akan ditimpa)
3. Trigger restore process
4. Monitor progress
5. Notif success/failed

**API Endpoint**:
```
POST /api/super-admin/restore
{
  "backup_id": "backup_20240316_093000"
}
```

---

### 6. PENGATURAN SISTEM GLOBAL

#### 6.1 Jam Operasional Default
- Default opening time
- Default closing time
- Digunakan untuk kantin baru

#### 6.2 Metode Pembayaran Global
- Enable/disable metode tertentu
- Atur default metode
- Komisi setiap metode

#### 6.3 Kategori Menu Global
- Pre-defined categories
- Bisa tambah kategori umum

#### 6.4 Notifikasi Settings
- Enable/disable tipe notifikasi tertentu
- Atur push notification server
- Email settings

---

## RINGKASAN FITUR LENGKAP

| Feature | Siswa | Admin | Super Admin |
|---------|-------|-------|-------------|
| Dashboard | ✅ | ✅ | ✅ |
| View Menu | ✅ | - | - |
| Order | ✅ | - | - |
| Track Order | ✅ | - | - |
| Manage Menu | - | ✅ | ✅ |
| Manage Orders | - | ✅ | ✅ |
| Manage Users | - | - | ✅ |
| Manage Canteens | - | - | ✅ |
| Reports | - | ✅ | ✅ |
| Backup/Restore | - | - | ✅ |
| System Settings | - | - | ✅ |

---

**Dokumentasi ini adalah panduan implementasi fitur lengkap KantinKu.**
