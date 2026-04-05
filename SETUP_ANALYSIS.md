# Analisis dan Setup KantinKu Web Application

## Status

- Kondisi umum: selesai dan dapat dijalankan untuk kebutuhan testing.
- Cakupan: web auth, role-based routes, API JWT, order, menu, payment, profile.

## Yang Sudah Tersedia

### Database dan Migrations

- Migrations utama telah diterapkan.
- Entitas inti mencakup users, roles, permissions, categories, menus, orders, payments, balances, transactions, notifications, stock history, dan sales reports.

### Authentication

- Guard web memakai session.
- Guard api memakai jwt.
- Password disimpan menggunakan hash bcrypt.

### Controller Utama

- Web:
  - AuthController
  - ProfileController
  - SiswaController
  - AdminController
  - SuperAdminController
- API:
  - AuthController
  - MenuController
  - OrderController
  - PaymentController

### View Utama

- Auth views: login dan register.
- Profile views: show, edit, settings.
- Dashboard per role: siswa, admin, superadmin.
- Modul siswa: menu, pesanan, e-wallet.

### Routing

```text
Web route aktif:
- Public auth routes (login/register)
- Protected profile/settings routes
- Role routes:
  - siswa/*
  - admin/*
  - superadmin/*

API route aktif:
- /api/auth/*
- /api/menus/*
- /api/orders/*
- /api/payments/*
```

## Struktur Proyek (Ringkas)

```text
kantinfood/
  app/
    Http/Controllers/
      Api/
    Http/Middleware/
    Models/
  routes/
    web.php
    api.php
  resources/views/
  database/migrations/
  config/
```

## Fitur Inti

| Fitur | Status | Catatan |
| --- | --- | --- |
| Registrasi dan Login | Selesai | Web session + API JWT |
| Role-Based Access | Selesai | Siswa, Admin Kantin, Super Admin |
| Manajemen Menu | Selesai | CRUD admin + akses siswa |
| Manajemen Pesanan | Selesai | Create, listing, cancel, status update |
| Pembayaran | Selesai | Balance, QRIS simulasi, cash |
| Profil Pengguna | Selesai | Update data dan password |

## Cara Menjalankan

```bash
php artisan migrate
php artisan serve
php artisan test
```

## Catatan Teknis

- API membutuhkan token JWT pada endpoint protected.
- Middleware role dan permission sudah terpasang di bootstrap alias middleware.
- Endpoint route dapat dicek dengan:

```bash
php artisan route:list
```

## Status Akhir

- Siap dipakai untuk pengujian fungsional.
- Siap diteruskan untuk hardening produksi (security review, test coverage tambahan, observability).
