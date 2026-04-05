# UI/UX WIREFRAME & DESIGN - KANTINKU

## 1. DESIGN PRINCIPLES

### Mobile-First Approach
- ✅ Optimized untuk layar 375px - 812px (iPhone SE hingga iPhone 14)
- ✅ Touch-friendly buttons (min 48px x 48px)
- ✅ Responsive untuk tablet (768px+)

### Visual Design
- **Warna Utama**: Hijau terang (#10B981) - ramah pelajar, energik
- **Warna Sekunder**: Oranye (#F97316) - untuk CTA & notifikasi
- **Warna Netral**: Abu-abu (#6B7280) - untuk teks sekunder
- **Warna Status**: 
  - Hijau (#10B981) - Tersedia/Berhasil
  - Merah (#EF4444) - Habis/Error
  - Kuning (#FBBF24) - Pending/Warning
  - Biru (#3B82F6) - Info/Proses

### Typography
- **Font**: Inter, Poppins (modern, ramah digital natives)
- **Heading**: Bold 24px - 28px
- **Body**: Regular 14px - 16px
- **Caption**: Regular 12px

### Spacing & Layout
- Padding: 16px standard page padding
- Gap: 12px untuk item spacing
- Border Radius: 12px untuk cards, 8px untuk buttons

---

## 2. WIREFRAME - SISWA (MOBILE APP)

### 2.1 Splash Screen

```
┌─────────────────────────┐
│                         │
│      KANTINKU 🍔        │
│                         │
│   Sistem Pemesanan      │
│   Kantin Sekolah        │
│                         │
│   (Loading spinner)     │
│                         │
└─────────────────────────┘

Duration: 2-3 detik
Aksi: Auto redirect ke Login/Dashboard jika sudah login
```

---

### 2.2 Login Page

```
┌─────────────────────────┐
│  KANTINKU Logo          │
│                         │
│  Masuk ke Akun Anda     │
│                         │
│  ┌─────────────────────┐ │
│  │ Email/Username      │ │
│  └─────────────────────┘ │
│                         │
│  ┌─────────────────────┐ │
│  │ Password       [👁]  │ │
│  └─────────────────────┘ │
│                         │
│  □ Ingat saya           │
│                         │
│  ┌─────────────────────┐ │
│  │   MASUK             │ │
│  └─────────────────────┘ │
│                         │
│  Belum punya akun?      │
│  [Daftar di sini]       │
│                         │
│  [Lupa Password?]       │
└─────────────────────────┘

Form Fields: email, password
Buttons: Login, Register, Forgot Password
Validasi: Real-time email/username format
```

---

### 2.3 Register Page

```
┌─────────────────────────┐
│  Daftar Akun Baru       │
│                         │
│  ┌─────────────────────┐ │
│  │ Nama Lengkap        │ │
│  └─────────────────────┘ │
│                         │
│  ┌─────────────────────┐ │
│  │ Kelas (X-A, X-B)    │ │
│  └─────────────────────┘ │
│                         │
│  ┌─────────────────────┐ │
│  │ Email               │ │
│  └─────────────────────┘ │
│                         │
│  ┌─────────────────────┐ │
│  │ Username            │ │
│  └─────────────────────┘ │
│                         │
│  ┌─────────────────────┐ │
│  │ Password       [👁]  │ │
│  └─────────────────────┘ │
│                         │
│  ┌─────────────────────┐ │
│  │ Konfirmasi Password │ │
│  └─────────────────────┘ │
│                         │
│  ┌─────────────────────┐ │
│  │   DAFTAR            │ │
│  └─────────────────────┘ │
│                         │
│  Sudah punya akun?      │
│  [Masuk di sini]        │
└─────────────────────────┘

Validasi: Email format, password strength meter, password match
```

---

### 2.4 Student Dashboard (Main Page)

```
┌─────────────────────────┐
│ ☰ Profile ⌘ ⚙️          │ ← Header
│─────────────────────────│
│                         │
│ Selamat Datang, Ahmad!  │ ← Greeting
│                         │
│ 🏪 KANTIN SEKOLAH       │ ← Kantin Info
│ Buka: 06:00 - 17:00     │
│ Istirahat 1: 10:00-10:30│
│                         │
│ ┌───────────────────────┐ │
│ │ 💰 Saldo Digital      │ │ ← Balance Card
│ │ Rp 150.000            │ │
│ │     [+ Top-up]        │ │
│ └───────────────────────┘ │
│                         │
│ 🔍 [Cari menu...]       │ ← Search
│                         │
│ ◄ Makanan Berat ► ▼     │ ← Category Tabs
│                         │
│ ┌──────────┐ ┌──────────┐│
│ │📷        │ │📷        ││
│ │ Nasi     │ │ Mie      ││
│ │Kuning    │ │ Goreng   ││
│ │Rp 15k    │ │Rp 12k    ││
│ │ Tersedia │ │ Tersedia ││
│ │[+Keranjang]│[+Keranjang]││
│ └──────────┘ └──────────┘│
│                         │
│ ┌──────────┐ ┌──────────┐│
│ │📷        │ │📷        ││
│ │ Gado-    │ │ Lalapan  ││
│ │ Gado     │ │ Jangkrik  ││
│ │Rp 10k    │ │Rp 20k    ││
│ │ Tersedia │ │  Habis   ││
│ │[+Keranjang]│[Habis]   ││
│ └──────────┘ └──────────┘│
│                         │
│ === [Lihat Lebih Banyak] │
│                         │
└─────────────────────────┘
└─ Keranjang [3] ─────────┘

Navigation Bottom: Dashboard, Pesanan, Notifikasi, Profil
```

---

### 2.5 Product Detail Page

```
┌─────────────────────────┐
│ ◄ Nasi Kuning          │ ← Header
│─────────────────────────│
│                         │
│  ┌──────────────────┐   │
│  │                  │   │
│  │     [FOTO]       │   │
│  │                  │   │
│  └──────────────────┘   │
│                         │
│ Nasi Kuning        [❤️] │ ← Nama & Favorite
│                         │
│ ⭐ 4.8 (142 reviews)    │ ← Rating
│                         │
│ Deskripsi:              │ ← Description
│ Nasi kuning dengan      │
│ bumbu rempah istimewa,  │
│ ayam goreng, telur...   │
│                         │
│ Harga: Rp 15.000        │
│                         │
│ Stok: 45 porsi          │
│ Status: ✅ Tersedia     │
│                         │
│ Jumlah: ⊖ 1 ⊕           │ ← Qty Counter
│                         │
│ Catatan (Opsional):     │
│ ┌──────────────────┐    │
│ │ Pakai banyak      │    │
│ │ sambal...         │    │
│ └──────────────────┘    │
│                         │
│ ┌──────────────────┐    │
│ │ + KERANJANG      │    │
│ │ Rp 15.000        │    │
│ └──────────────────┘    │
│                         │
│ ┌──────────────────┐    │
│ │   BELI SEKARANG  │    │
│ └──────────────────┘    │
│                         │
└─────────────────────────┘
```

---

### 2.6 Shopping Cart Page

```
┌─────────────────────────┐
│ ◄ Keranjang Belanja    │
│─────────────────────────│
│                         │
│ ┌────────────────────┐  │
│ │📷 Nasi Kuning   [✕]│  │ ← Cart Item
│ │ Rp 15.000         │  │
│ │ Jumlah: ⊖ 2 ⊕     │  │
│ │ Subtotal: 30.000  │  │
│ └────────────────────┘  │
│                         │
│ ┌────────────────────┐  │
│ │📷 Es Teh Manis [✕] │  │
│ │ Rp 5.000          │  │
│ │ Jumlah: ⊖ 3 ⊕     │  │
│ │ Subtotal: 15.000  │  │
│ └────────────────────┘  │
│                         │
│ ─────────────────────── │
│ Subtotal:    Rp 45.000  │ ← Summary
│ Pajak (0%):   Rp 0      │
│ Total:       Rp 45.000  │
│ ─────────────────────── │
│                         │
│ ┌────────────────────┐  │
│ │   LANJUT CHECKOUT  │  │
│ └────────────────────┘  │
│                         │
│ Lanjut Belanja (◄)      │
│                         │
└─────────────────────────┘
```

---

### 2.7 Checkout Page

```
┌─────────────────────────┐
│ ◄ Checkout             │
│─────────────────────────│
│                         │
│ PESANAN                 │
│ ┌────────────────────┐  │
│ │ Nasi Kuning x2     │  │
│ │ Es Teh x3          │  │
│ │ Total: Rp 45.000   │  │
│ └────────────────────┘  │
│                         │
│ WAKTU PENGAMBILAN       │
│ ◉ Istirahat 1 (10:00)   │
│ ○ Istirahat 2 (12:00)   │
│                         │
│ CATATAN TAMBAHAN        │
│ ┌────────────────────┐  │
│ │ Nasi pakai banyak  │  │
│ │ sambal...          │  │
│ └────────────────────┘  │
│                         │
│ METODE PEMBAYARAN       │
│ ◉ Saldo Digital         │
│ ○ QRIS                  │
│ ○ Bayar di Tempat       │
│                         │
│ Saldo: Rp 150.000       │
│ Kurang: Rp 0 (cukup)    │
│                         │
│ ┌────────────────────┐  │
│ │   KONFIRMASI       │  │
│ │   PESANAN          │  │
│ └────────────────────┘  │
│                         │
└─────────────────────────┘
```

---

### 2.8 Payment Confirmation

#### A. Digital Balance
```
┌─────────────────────────┐
│ ◄ Konfirmasi Pembayaran│
│─────────────────────────│
│                         │
│ 💳 SALDO DIGITAL        │
│                         │
│ Total Pembayaran        │
│ Rp 45.000               │
│                         │
│ Saldo Sebelumnya        │
│ Rp 150.000              │
│                         │
│ Saldo Sesudahnya        │
│ Rp 105.000              │
│                         │
│ ┌────────────────────┐  │
│ │ KONFIRMASI BAYAR   │  │
│ └────────────────────┘  │
│                         │
│ ┌────────────────────┐  │
│ │ BATAL              │  │
│ └────────────────────┘  │
│                         │
└─────────────────────────┘
```

#### B. QRIS Payment
```
┌─────────────────────────┐
│ ◄ Pembayaran QRIS      │
│─────────────────────────│
│                         │
│ 📱 SCAN QR CODE         │
│                         │
│ ┌────────────────────┐  │
│ │   ┌──────────────┐ │  │
│ │   │  ▓▓▓▓▓▓▓▓   │ │  │
│ │   │  ▓ QRCODE ▓ │ │  │
│ │   │  ▓▓▓▓▓▓▓▓   │ │  │
│ │   └──────────────┘ │  │
│ │                    │  │
│ │ REF: KTK20240316001│  │
│ │ Rp 45.000          │  │
│ └────────────────────┘  │
│                         │
│ Scan dengan aplikasi    │
│ pembayaran digital      │
│ Anda (OVO, Dana, dll)   │
│                         │
│ ⏳ Menunggu pembayaran │
│    (Timeout: 5 menit)  │
│                         │
│ [Verifikasi Manual]     │
│                         │
└─────────────────────────┘
```

---

### 2.9 Order Confirmation Page

```
┌─────────────────────────┐
│                         │
│      ✅ BERHASIL!       │
│                         │
│  Pesanan Diterima       │
│                         │
│  No. Pesanan:           │
│  KTK-20240316-0001      │
│                         │
│  Total: Rp 45.000       │
│  Waktu Ambil:           │
│  Istirahat 1 (10:00)    │
│                         │
│  Status: ⏳ Pending      │
│                         │
│ ┌────────────────────┐  │
│ │ PANTAU PESANAN     │  │
│ └────────────────────┘  │
│                         │
│ ┌────────────────────┐  │
│ │ KEMBALI KE MENU    │  │
│ └────────────────────┘  │
│                         │
│ Notifikasi akan dikirim │
│ ketika pesanan siap.    │
│                         │
└─────────────────────────┘
```

---

### 2.10 Order Tracking Page

```
┌─────────────────────────┐
│ ◄ Pesanan KTK-20240316 │
│─────────────────────────│
│                         │
│ STATUS PESANAN          │
│                         │
│  ✓ Pesanan Diterima     │ ← Completed
│    Admin menerima       │
│    pesanan              │
│                         │
│  ✓ Dikonfirmasi         │ ← Completed
│    Admin konfirmasi     │
│    ketersediaan         │
│                         │
│  ⟳ Sedang Diproses      │ ← In Progress
│    Makanan sedang       │
│    disiapkan            │
│                         │
│  ○ Siap Diambil         │ ← Pending
│    Menunggu Anda        │
│                         │
│  ○ Selesai              │ ← Pending
│                         │
│ ─────────────────────── │
│                         │
│ 📍 Lokasi:              │
│ Kantin Lantai 2         │
│                         │
│ ⏰ Estimasi siap:       │
│ 10:15 (dalam 5 menit)   │
│                         │
│ 📋 Item Pesanan:        │
│ • Nasi Kuning x2        │
│ • Es Teh x3             │
│                         │
│ 💰 Total: Rp 45.000     │
│                         │
│ [Hubungi Admin]         │
│                         │
└─────────────────────────┘
```

---

### 2.11 Order History Page

```
┌─────────────────────────┐
│ ◄ Riwayat Pesanan      │
│─────────────────────────│
│                         │
│ 🔍 [Cari pesanan...]    │
│                         │
│ Hari Ini:               │ ← Section
│                         │
│ ┌────────────────────┐  │
│ │ KTK-20240316-0001  │  │
│ │ Rp 45.000          │  │ ← Order Card
│ │ ✅ Selesai         │  │
│ │ 10:15 - Nasi, Teh  │  │
│ │ [Ulangi Pesanan]   │  │
│ └────────────────────┘  │
│                         │
│ Kemarin Lusa:           │ ← Section
│                         │
│ ┌────────────────────┐  │
│ │ KTK-20240315-0045  │  │
│ │ Rp 25.000          │  │
│ │ ✅ Selesai         │  │
│ │ 12:00 - Mie Goreng │  │
│ │ [Ulangi Pesanan]   │  │
│ └────────────────────┘  │
│                         │
│ ┌────────────────────┐  │
│ │ KTK-20240314-0032  │  │
│ │ Rp 30.000          │  │
│ │ ✅ Selesai         │  │
│ │ 10:30 - Gado-gado  │  │
│ │ [Ulangi Pesanan]   │  │
│ └────────────────────┘  │
│                         │
│ [Lihat Lebih Lama]      │
│                         │
└─────────────────────────┘
```

---

### 2.12 Notifications Page

```
┌─────────────────────────┐
│ ◄ Notifikasi           │
│─────────────────────────│
│                         │
│ Hari Ini:               │ ← Section
│                         │
│ ┌────────────────────┐  │
│ │ ✅ Pesanan Siap!   │  │ ← Notification
│ │ Pesanan KTK-001    │  │
│ │ sudah siap diambil │  │
│ │ di kantin          │  │
│ │                    │  │
│ │ 10:15 - Baru saja  │  │
│ └────────────────────┘  │
│                         │
│ ┌────────────────────┐  │
│ │ ⟳ Pesanan Diproses │  │
│ │ Pesanan KTK-001    │  │
│ │ sedang disiapkan   │  │
│ │ oleh kantin        │  │
│ │                    │  │
│ │ 10:05 - 10 menit   │  │
│ └────────────────────┘  │
│                         │
│ ┌────────────────────┐  │
│ │ ✅ Pembayaran OK   │  │
│ │ Pesanan KTK-001    │  │
│ │ sudah dibayar      │  │
│ │                    │  │
│ │ 10:00 - 15 menit   │  │
│ └────────────────────┘  │
│                         │
│ Kemarin:                │ ← Section
│                         │
│ ┌────────────────────┐  │
│ │ ✅ Pesanan Selesai │  │
│ │ Pesanan KTK-0045   │  │
│ │ sudah sepenuhnya   │  │
│ │ diambil            │  │
│ │                    │  │
│ │ Kemarin 12:30      │  │
│ └────────────────────┘  │
│                         │
└─────────────────────────┘
```

---

### 2.13 Student Profile Page

```
┌─────────────────────────┐
│ ◄ Profil Saya          │
│─────────────────────────│
│                         │
│         [Avatar]        │
│        Ahmad Hidayat    │
│                         │
│  📧 ahmad@gmail.com     │
│  👤 ahmad123            │
│  📚 Kelas X-A           │
│  🆔 NISN: 1234567890    │
│                         │
│ ─────────────────────── │
│                         │
│ 💰 SALDO DIGITAL        │
│ Rp 150.000              │
│ [+ Top-up Saldo]        │
│                         │
│ ─────────────────────── │
│                         │
│ ┌────────────────────┐  │
│ │ EDIT PROFIL        │  │
│ └────────────────────┘  │
│                         │
│ ┌────────────────────┐  │
│ │ UBAH PASSWORD      │  │
│ └────────────────────┘  │
│                         │
│ ┌────────────────────┐  │
│ │ RIWAYAT TOPUP      │  │
│ └────────────────────┘  │
│                         │
│ ┌────────────────────┐  │
│ │ TENTANG APLIKASI   │  │
│ └────────────────────┘  │
│                         │
│ ┌────────────────────┐  │
│ │ LOGOUT             │  │
│ └────────────────────┘  │
│                         │
└─────────────────────────┘
```

---

## 3. WIREFRAME - ADMIN KANTIN (WEB DASHBOARD)

### 3.1 Admin Dashboard

```
┌───────────────────────────────────────────────────────┐
│ ☰ Selamat Datang, Budi!              Jam: 09:30    │ ← Header
├───────────────────────────────────────────────────────┤
│                                                       │
│ DASHBOARD KANTIN HARI INI                             │
│                                                       │
│ ┌──────────────────┐  ┌──────────────────┐           │
│ │ 📋 Pesanan      │  │ 💰 Pendapatan     │           │
│ │ 23 Pesanan      │  │ Rp 580.000        │           │
│ │ ▲ 8% dari kemarin│  │ ▲ 15% dari kemarin│           │
│ └──────────────────┘  └──────────────────┘           │
│                                                       │
│ ┌──────────────────┐  ┌──────────────────┐           │
│ │ ✅ Selesai      │  │ 🍔 Menu Terlaris  │           │
│ │ 18 Pesanan      │  │ Nasi Kuning (12)  │           │
│ │ ▲ 5% dari kemarin│  │ ▲ Gado-gado (10)  │           │
│ └──────────────────┘  └──────────────────┘           │
│                                                       │
│ GRAFIK PENJUALAN HARI INI                             │
│ ┌─────────────────────────────────────────────┐       │
│ │    ▂▄▆██▆▄▂     Pesanan Per Jam            │       │
│ │  ▂▆█████████▆▂  06-17:00                    │       │
│ │▃█████████████████▃ (Setiap 1 jam)           │       │
│ │─────────────────────────────────────────────│       │
│ │  06  08  10  12  14  16  18                 │       │
│ └─────────────────────────────────────────────┘       │
│                                                       │
│ PESANAN MASUK (Real-Time)                             │
│ ┌─────────────────────────────────────────────┐       │
│ │ Waktu │ Siswa      │ Total   │ Status      │       │
│ │────────────────────────────────────────────│       │
│ │ 09:28 │ Ahmad      │ 45.000  │ ⏳ Pending  │       │
│ │ 09:15 │ Siti       │ 65.000  │ ✅ Proses   │       │
│ │ 09:05 │ Fitri      │ 35.000  │ ⏳ Pending  │       │
│ │ 08:52 │ Rudi       │ 55.000  │ ✅ Siap     │       │
│ │ 08:45 │ Maya       │ 48.000  │ ✅ Selesai  │       │
│ │────────────────────────────────────────────│       │
│ │ [Lihat Semua Pesanan]                       │       │
│ └─────────────────────────────────────────────┘       │
│                                                       │
├───────────────────────────────────────────────────────┤
│ MENU NAVIGATION                                       │
│ [Dashboard] [Pesanan] [Menu] [Stok] [Laporan] [Sett] │
└───────────────────────────────────────────────────────┘
```

---

### 3.2 Manage Orders Page

```
┌───────────────────────────────────────────────────────┐
│ ☰ Manajemen Pesanan                                  │
├───────────────────────────────────────────────────────┤
│                                                       │
│ Filter: [Semua ▼] [Status ▼] [Waktu ▼]               │
│ 🔍 [Cari Pesanan...]                                  │
│                                                       │
│ PESANAN MASUK (23 Pesanan)                            │
│ ┌─────────────────────────────────────────────────┐  │
│ │ Order  │ Siswa      │ Items      │ Total  │ Aksi│  │
│ ├─────────────────────────────────────────────────┤  │
│ │ KTK001 │ Ahmad      │ Nasi (2)   │ 30.000 │ [⋯] │  │
│ │        │ Kelas X-A  │ Teh (1)    │        │     │  │
│ │ Status: ⏳ PENDING   │ Waktu: Istirahat 1  │     │  │
│ ├─────────────────────────────────────────────────┤  │
│ │ KTK002 │ Siti       │ Gado-gado  │ 25.000 │ [⋯] │  │
│ │        │ Kelas X-B  │ Es Buah (1)│        │     │  │
│ │ Status: ✅ DIPROSES │ Waktu: Istirahat 1  │     │  │
│ ├─────────────────────────────────────────────────┤  │
│ │ KTK003 │ Fitri      │ Nasi Goreng│ 35.000 │ [⋯] │  │
│ │        │ Kelas X-C  │ Minum (1)  │        │     │  │
│ │ Status: ⏳ PENDING   │ Waktu: Istirahat 2  │     │  │
│ ├─────────────────────────────────────────────────┤  │
│ │ [Lebih Banyak...]                               │  │
│ └─────────────────────────────────────────────────┘  │
│                                                       │
│ MENU NAVIGATION                                       │
│ [Dashboard] [Pesanan] [Menu] [Stok] [Laporan] [Sett] │
└───────────────────────────────────────────────────────┘
```

---

### 3.3 Order Detail & Status Update

```
┌───────────────────────────────────────────────────────┐
│ ◄ Detail Pesanan KTK-001                            │
├───────────────────────────────────────────────────────┤
│                                                       │
│ INFORMASI SISWA                                       │
│ Nama: Ahmad Hidayat                                   │
│ Kelas: X-A                                            │
│ Kontak: 0812-3456-7890                                │
│                                                       │
│ ────────────────────────────────────────────────────  │
│                                                       │
│ DETAIL PESANAN                                        │
│ • Nasi Kuning x2         Rp 30.000                    │
│ • Es Teh Manis x1        Rp 5.000                     │
│ ────────────────────────────────────────────────────  │
│ Total: Rp 35.000                                      │
│                                                       │
│ ────────────────────────────────────────────────────  │
│                                                       │
│ CATATAN SISWA                                         │
│ "Nasi pakai banyak sambal"                            │
│                                                       │
│ ────────────────────────────────────────────────────  │
│                                                       │
│ WAKTU PENGAMBILAN: Istirahat 1 (10:00-10:30)         │
│                                                       │
│ ────────────────────────────────────────────────────  │
│                                                       │
│ STATUS PESANAN                                        │
│ ⏳ PENDING ──→ Ubah Status:                            │
│                                                       │
│ ○ Pending         (Status saat ini)                   │
│ ◉ Confirmed       (Konfirmasi pesanan)                │
│ ○ Processing      (Sedang diproses)                   │
│ ○ Ready           (Siap diambil)                      │
│ ○ Completed       (Selesai)                           │
│                                                       │
│ [SIMPAN PERUBAHAN STATUS]                             │
│                                                       │
│ ────────────────────────────────────────────────────  │
│ [TOLAK PESANAN]  [HUBUNGI SISWA]  [CETAK]            │
│                                                       │
└───────────────────────────────────────────────────────┘
```

---

### 3.4 Menu Management Page

```
┌───────────────────────────────────────────────────────┐
│ ☰ Manajemen Menu                                     │
├───────────────────────────────────────────────────────┤
│                                                       │
│ [+ TAMBAH MENU BARU]                                  │
│ 🔍 [Cari Menu...]                                     │
│ Filter: [Kategori ▼] [Status ▼]                       │
│                                                       │
│ DAFTAR MENU (12 Menu)                                 │
│ ┌─────────────────────────────────────────────────┐  │
│ │ Menu         │ Kategori  │ Harga │ Stok │ Aksi │  │
│ ├─────────────────────────────────────────────────┤  │
│ │ Nasi Kuning  │ Makanan   │ 15k   │ 45   │ [E D]│  │
│ │ (📷 Ada)     │ Berat     │       │      │      │  │
│ │ ────────────────────────────────────────────── │  │
│ │ Mie Goreng   │ Makanan   │ 12k   │ 38   │ [E D]│  │
│ │ (📷 Ada)     │ Berat     │       │      │      │  │
│ │ ────────────────────────────────────────────── │  │
│ │ Gado-gado    │ Makanan   │ 10k   │ 0    │ [E D]│  │
│ │ (📷 Ada)     │ Berat     │       │ ⚠️   │      │  │
│ │ ────────────────────────────────────────────── │  │
│ │ Es Teh       │ Minuman   │ 5k    │ 90   │ [E D]│  │
│ │ Manis        │           │       │      │      │  │
│ │ (📷 Ada)     │           │       │      │      │  │
│ │ ────────────────────────────────────────────── │  │
│ │ [E] = Edit | [D] = Hapus                      │  │
│ │                                                 │  │
│ │ [Halaman Berikutnya]                            │  │
│ └─────────────────────────────────────────────────┘  │
│                                                       │
│ MENU NAVIGATION                                       │
│ [Dashboard] [Pesanan] [Menu] [Stok] [Laporan] [Sett] │
└───────────────────────────────────────────────────────┘
```

---

### 3.5 Add/Edit Menu Form

```
┌───────────────────────────────────────────────────────┐
│ ◄ Tambah Menu Baru                                  │
├───────────────────────────────────────────────────────┤
│                                                       │
│ INFORMASI DASAR                                       │
│ Nama Menu:                                            │
│ ┌─────────────────────────────────────────────────┐  │
│ │ Nasi Kuning                                     │  │
│ └─────────────────────────────────────────────────┘  │
│                                                       │
│ Kategori:                                             │
│ ┌─────────────────────────────────────────────────┐  │
│ │ [✓] Makanan Berat               [▼]            │  │
│ └─────────────────────────────────────────────────┘  │
│                                                       │
│ Deskripsi:                                            │
│ ┌─────────────────────────────────────────────────┐  │
│ │ Nasi kuning dengan bumbu rempah istimewa,      │  │
│ │ dilengkapi ayam goreng, telur, dan sambal      │  │
│ │ pendamping                                       │  │
│ └─────────────────────────────────────────────────┘  │
│                                                       │
│ Komposisi (Opsional):                                 │
│ ┌─────────────────────────────────────────────────┐  │
│ │ Beras, ayam, telur, rempah, garam             │  │
│ └─────────────────────────────────────────────────┘  │
│                                                       │
│ ─────────────────────────────────────────────────── │
│                                                       │
│ HARGA & STOK                                          │
│ Harga Satuan:                                         │
│ ┌──────────────────┐                                  │
│ │ 15000            │  Rp                              │
│ └──────────────────┘                                  │
│                                                       │
│ Stok Awal:                                            │
│ ┌──────────────────┐                                  │
│ │ 45               │  porsi                           │
│ └──────────────────┘                                  │
│                                                       │
│ Min Stock Alert:                                      │
│ ┌──────────────────┐                                  │
│ │ 5                │  porsi                           │
│ └──────────────────┘                                  │
│                                                       │
│ ─────────────────────────────────────────────────── │
│                                                       │
│ FOTO MENU                                             │
│ ┌─────────────────────────────────────────────────┐  │
│ │        [Pilih Foto]                             │  │
│ │                                                 │  │
│ │  Format: JPG, PNG, WebP                         │  │
│ │  Ukuran Max: 5MB                                │  │
│ └─────────────────────────────────────────────────┘  │
│                                                       │
│ ─────────────────────────────────────────────────── │
│                                                       │
│ STATUS                                                │
│ □ Tersedia (Aktif)                                    │
│ □ Featured / Promo                                    │
│                                                       │
│ ─────────────────────────────────────────────────── │
│                                                       │
│ [SIMPAN MENU]   [BATAL]                              │
│                                                       │
└───────────────────────────────────────────────────────┘
```

---

### 3.6 Sales Report Page

```
┌───────────────────────────────────────────────────────┐
│ ☰ Laporan Penjualan                                  │
├───────────────────────────────────────────────────────┤
│                                                       │
│ Filter: [Periode: Hari Ini ▼] [Export ▼]             │
│                                                       │
│ RINGKASAN PENJUALAN HARI INI                          │
│ ┌──────────────┐  ┌──────────────┐  ┌──────────────┐│
│ │ Pesanan OK   │  │ Total Terjual │  │ Pendapatan   ││
│ │ 18 Pesanan   │  │ 87 Porsi      │  │ Rp 1.250.000 ││
│ └──────────────┘  └──────────────┘  └──────────────┘│
│                                                       │
│ MENU TERLARIS                                         │
│ ┌──────────────────────────────────────────────────┐ │
│ │ Menu            │ Terjual  │ Pendapatan │ % │    │ │
│ ├──────────────────────────────────────────────────┤ │
│ │ Nasi Kuning     │ 18 porsi │ Rp 270.000 │25%│    │ │
│ │ Gado-gado       │ 15 porsi │ Rp 150.000 │20%│    │ │
│ │ Mie Goreng      │ 12 porsi │ Rp 144.000 │18%│    │ │
│ │ Es Buah         │ 20 porsi │ Rp 200.000 │22%│    │ │
│ │ Es Teh          │ 22 porsi │ Rp 110.000 │15%│    │ │
│ └──────────────────────────────────────────────────┘ │
│                                                       │
│ GRAFIK PENJUALAN                                      │
│ ┌──────────────────────────────────────────────────┐ │
│ │  30 │     ▲                                       │ │
│ │     │     ║▄                                      │ │
│ │  20 │   ▂▄╫██                                     │ │
│ │     │  ▂╫╫███                                     │ │
│ │  10 │ ▂╫╫████▄▂                                   │ │
│ │     │ ║║║████║║▄▂                                 │ │
│ │   0 └─┴─┴────┴─┴─────── Pukul                    │ │
│ │      06 08 10 12 14 16 18                         │ │
│ └──────────────────────────────────────────────────┘ │
│                                                       │
│ MENU NAVIGATION                                       │
│ [Dashboard] [Pesanan] [Menu] [Stok] [Laporan] [Sett] │
└───────────────────────────────────────────────────────┘
```

---

## 4. WIREFRAME - SUPER ADMIN (WEB DASHBOARD)

### 4.1 Super Admin Dashboard Global

```
┌───────────────────────────────────────────────────────┐
│ ☰ Selamat Datang, Rina!              Jam: 09:30    │
├───────────────────────────────────────────────────────┤
│                                                       │
│ MONITORING SISTEM GLOBAL                              │
│                                                       │
│ ┌──────────────────┐  ┌──────────────────┐           │
│ │ 👥 Total Users   │  │ 🏘️ Kantin        │           │
│ │ 850 Siswa        │  │ 3 Kantin Aktif   │           │
│ │ 12 Admin         │  │                  │           │
│ └──────────────────┘  └──────────────────┘           │
│                                                       │
│ ┌──────────────────┐  ┌──────────────────┐           │
│ │ 💰 Total Revenue │  │ 📊 Aktif Hari Ini│           │
│ │ Rp 12.5 Juta     │  │ 245 Transaksi    │           │
│ │ ▲ 25% vs bulan lalu                   │           │
│ └──────────────────┘  └──────────────────┘           │
│                                                       │
│ GRAFIK PENGGUNAAN SISTEM                              │
│ ┌──────────────────────────────────────────────────┐ │
│ │ Pesanan per hari (7 hari terakhir)               │ │
│ │                    ▄                              │ │
│ │              ▄▄▄▄▄│█▄▄▄▄▄▄▄                       │ │
│ │ ▄▄▄▄▄▄▄▄▄▄▄▄█████████████───────────             │ │
│ │ ────────────────────────────────                  │ │
│ │ Mon Tue Wed Thu Fri Sat Sun                       │ │
│ └──────────────────────────────────────────────────┘ │
│                                                       │
│ AKTIVITAS TERBARU                                     │
│ ┌──────────────────────────────────────────────────┐ │
│ │ • Admin Budi: Edit Menu Nasi Kuning (09:28)      │ │
│ │ • Siswa Ahmad: Order KTK-001 (09:15)             │ │
│ │ • Admin Budi: Pesanan Dikonfirmasi (09:10)       │ │
│ │ • Siswa Siti: Order KTK-002 (09:05)              │ │
│ │ • System: Database Backup Selesai (08:00)        │ │
│ └──────────────────────────────────────────────────┘ │
│                                                       │
│ MENU NAVIGATION                                       │
│ [Dashboard] [Users] [Kantin] [Monitor] [Settings]    │
└───────────────────────────────────────────────────────┘
```

---

### 4.2 User Management Page (Super Admin)

```
┌───────────────────────────────────────────────────────┐
│ ☰ Manajemen Pengguna                                 │
├───────────────────────────────────────────────────────┤
│                                                       │
│ [+ TAMBAH ADMIN KANTIN]                               │
│ 🔍 [Cari User...]                                     │
│ Filter: [Role: Semua ▼] [Status ▼]                    │
│                                                       │
│ DAFTAR SEMUA PENGGUNA (865 Pengguna)                  │
│ ┌────────────────────────────────────────────────────┐│
│ │ Nama     │ Email       │ Role      │ Status │ Aksi││
│ ├────────────────────────────────────────────────────┤│
│ │ Ahmad    │ ahmad@sch.i │ Siswa     │ ✅ Akti│[R D]││
│ │ Siti     │ siti@sch.id │ Siswa     │ ✅ Akti│[R D]││
│ │ Fitri    │ fitri@sch.i │ Siswa     │ ✅ Akti│[R D]││
│ │ Budi     │ budi@kantin │ Admin     │ ✅ Akti│[R D]││
│ │ Eka      │ eka@kantin  │ Admin     │ ⛔ Non │[R D]││
│ │ Maya     │ maya@sch.id │ Siswa     │ ⛔ Blok│[R D]││
│ │                                                    ││
│ │ [R] = Reset Pass | [D] = Hapus                    ││
│ │ [Halaman Berikutnya]                               ││
│ └────────────────────────────────────────────────────┘│
│                                                       │
│ MENU NAVIGATION                                       │
│ [Dashboard] [Users] [Kantin] [Monitor] [Settings]    │
└───────────────────────────────────────────────────────┘
```

---

### 4.3 Canteen Management Page

```
┌───────────────────────────────────────────────────────┐
│ ☰ Manajemen Kantin                                   │
├───────────────────────────────────────────────────────┤
│                                                       │
│ [+ TAMBAH KANTIN BARU]                                │
│ 🔍 [Cari Kantin...]                                   │
│                                                       │
│ DAFTAR KANTIN (3 Kantin)                              │
│ ┌──────────────────────────────────────────────────┐ │
│ │                                                  │ │
│ │ 🏪 KANTIN LANTAI 1                              │ │
│ │ Manager: Budi Santoso                           │ │
│ │ Buka: 06:00 - 17:00                             │ │
│ │ Istirahat: 10:00-10:30, 12:00-12:30             │ │
│ │ Status: ✅ Aktif                                │ │
│ │                                                  │ │
│ │ Statistik:                                       │ │
│ │ • Total Pesanan Bulan Ini: 450                  │ │
│ │ • Revenue Bulan Ini: Rp 5.4 Juta                │ │
│ │ • Pengguna Aktif: 280 Siswa                     │ │
│ │                                                  │ │
│ │ [EDIT]  [LIHAT LAPORAN]  [DELETE]               │ │
│ └──────────────────────────────────────────────────┘ │
│                                                       │
│ ┌──────────────────────────────────────────────────┐ │
│ │                                                  │ │
│ │ 🏪 KANTIN LANTAI 2                              │ │
│ │ Manager: Eka Wijaya                             │ │
│ │ Buka: 06:00 - 17:00                             │ │
│ │ Istirahat: 10:00-10:30, 12:00-12:30             │ │
│ │ Status: ✅ Aktif                                │ │
│ │                                                  │ │
│ │ Statistik:                                       │ │
│ │ • Total Pesanan Bulan Ini: 380                  │ │
│ │ • Revenue Bulan Ini: Rp 4.2 Juta                │ │
│ │ • Pengguna Aktif: 210 Siswa                     │ │
│ │                                                  │ │
│ │ [EDIT]  [LIHAT LAPORAN]  [DELETE]               │ │
│ └──────────────────────────────────────────────────┘ │
│                                                       │
│ MENU NAVIGATION                                       │
│ [Dashboard] [Users] [Kantin] [Monitor] [Settings]    │
└───────────────────────────────────────────────────────┘
```

---

## 5. KOMPONEN UI UNIVERSAL

### 5.1 Button Styles

```
PRIMARY BUTTON (CTA)
┌──────────────────┐
│  LANJUT BELI     │  ← Bg: #10B981, Text: White, Bold
└──────────────────┘

SECONDARY BUTTON
┌──────────────────┐
│  BATAL / KEMBALI │  ← Bg: #E5E7EB, Text: #374151, Regular
└──────────────────┘

DANGER BUTTON
┌──────────────────┐
│  HAPUS / TOLAK   │  ← Bg: #EF4444, Text: White, Bold
└──────────────────┘

ICON BUTTON
   [➕]            ← Floating Action Button di corner
```

---

### 5.2 Status Badges

```
✅ Tersedia      - Hijau (#10B981)
⏳ Pending       - Kuning (#FBBF24)
⟳ Diproses      - Biru (#3B82F6)
✅ Siap Diambil - Hijau Terang
❌ Habis        - Merah (#EF4444)
⛔ Nonaktif     - Abu-abu (#6B7280)
```

---

### 5.3 Card Component

```
┌────────────────────────┐
│ [ICON] TITLE           │
│ ─────────────────────  │
│ Content / Description  │
│                        │
│ [Action Button]        │
└────────────────────────┘
```

---

### 5.4 Input Styles

```
Text Input:
┌─────────────────────┐
│ Masukkan nama...     │
└─────────────────────┘

Select Dropdown:
┌─────────────────────┐
│ [Pilih Kategori ▼]  │
└─────────────────────┘

Radio Button:
◉ Opsi 1
○ Opsi 2

Checkbox:
☑ Setuju dengan syarat & ketentuan
☐ Ingatkan saya

Toggle Switch:
ON [●─────] OFF
```

---

## DESIGN SUMMARY

| Aspek | Spesifikasi |
|-------|-----------|
| **Color Scheme** | Hijau #10B981 (Primary), Oranye #F97316 (Secondary) |
| **Typography** | Inter, Poppins, 14-16px body, 24-28px heading |
| **Spacing** | 16px padding, 12px gap |
| **Border Radius** | 12px cards, 8px buttons |
| **Shadow** | Subtle shadow untuk card elevation |
| **Responsive** | Mobile-first, 375px-∞ |
| **Touch Target** | Min 48x48px untuk buttons |
| **Animation** | Smooth transitions 250-300ms |
| **Accessibility** | Contrast ratio 4.5:1, labeled inputs |

---

**Wireframe ini siap untuk dikembangkan menjadi prototype interaktif atau langsung ke development fase.**
