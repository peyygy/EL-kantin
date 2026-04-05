# FLOWCHART SISTEM - KANTINKU

## 1. ALUR PEMESANAN SISWA (MAIN FLOW)

```mermaid
graph TD
    A[Start: Siswa Buka App] -->|Login/Register| B{Berhasil?}
    B -->|Tidak| C[Tampil Error Message]
    C --> B
    B -->|Ya| D[Dashboard Utama]
    
    D --> E[Lihat Daftar Menu]
    E --> F[Filter/Cari Menu]
    F --> G[Pilih Menu]
    
    G --> H[Lihat Detail Produk]
    H --> I{Stok Tersedia?}
    I -->|Habis| J[Tampil Latar 'Habis']
    J --> G
    
    I -->|Tersedia| K[Input Jumlah Pesanan]
    K --> L[Tambah ke Keranjang]
    
    L --> M{Lanjut?}
    M -->|Tambah Menu Lagi| G
    M -->|Lanjut Checkout| N[Lihat Keranjang]
    
    N --> O[Review Items & Harga]
    O --> P{Konfirmasi?}
    P -->|Ubah| Q[Edit Jumlah/Hapus]
    Q --> O
    
    P -->|Lanjut| R[Pilih Waktu Pengambilan]
    R --> S[Istirahat 1 atau 2?]
    S --> T[Input Catatan Tambahan]
    
    T --> U[Pilih Metode Pembayaran]
    U --> V{Metode?}
    
    V -->|Digital Balance| W[Cek Saldo]
    W --> X{Saldo Cukup?}
    X -->|Tidak| Y[Top-up atau Metode Lain]
    Y --> U
    
    X -->|Ya| Z[Konfirmasi Pembayaran]
    
    V -->|QRIS| AA[Generate QR Code]
    AA --> AB[Scan & Verifikasi]
    AB --> Z
    
    V -->|Cash| AC[Pilih Bayar Nanti]
    AC --> Z
    
    Z --> AD[Create Order di Database]
    AD --> AE[Kirim Notifikasi 'Order Diterima']
    AE --> AF[Order Siap Diproses Admin]
    AF --> AG[Tampil Order Confirmation Page]
    
    AG --> AH[Redirect ke Order Tracking]
    AH --> AI[End: Siswa Bisa Track Pesanan]
    
    style D fill:#90EE90
    style N fill:#87CEEB
    style AG fill:#FFB6C1
    style AI fill:#98FB98
```

---

## 2. ALUR PEMROSESAN PESANAN - ADMIN KANTIN

```mermaid
graph TD
    A[Start: Admin Login] -->|Login| B{Autentikasi Berhasil?}
    B -->|Tidak| C[Tampil Error]
    C --> B
    B -->|Ya| D[Dashboard Admin]
    
    D --> E[Pantau Pesanan Masuk Real-Time]
    E --> F{Ada Pesanan Baru?}
    
    F -->|Tidak| G[Tunggu Pesanan Masuk]
    G --> E
    
    F -->|Ya| H[Terima Notifikasi Pesanan Baru]
    H --> I[Buka Detail Pesanan]
    I --> J[Review Items & Jumlah]
    
    J --> K{Pesanan Valid?}
    K -->|Ada Masalah| L[Hubungi Siswa]
    L --> M[Tolak Pesanan]
    M --> N[Update Status: Cancelled]
    
    K -->|Valid| O[Ubah Status: Confirmed]
    O --> P[Kirim Notifikasi ke Siswa: Diterima]
    
    P --> Q[Ubah Status: Processing]
    Q --> R[Mulai Persiapan Makanan]
    
    R --> S[Kurangi Stok Barang Otomatis]
    S --> T{Stok Cukup?}
    T -->|Tidak Cukup| U[Batalkan Pesanan]
    U --> V[Informasi ke Siswa]
    V --> N
    
    T -->|Cukup| W[Lanjut Persiapan]
    W --> X[Makanan Selesai Disiapkan]
    
    X --> Y[Ubah Status: Ready]
    Y --> Z[Kirim Notifikasi: Siap Diambil]
    
    Z --> AA[Siswa Datang Mengambil]
    AA --> AB[Verifikasi Order & Siswa]
    AB --> AC[Serahkan Pesanan]
    
    AC --> AD[Ubah Status: Completed]
    AD --> AE[Update Payment Status: Paid]
    AE --> AF[Catat ke Sales Report]
    
    AF --> AG[Kirim Notifikasi: Pesanan Selesai]
    AG --> AH[End: Pesanan Selesai]
    
    style D fill:#FFD700
    style I fill:#87CEEB
    style O fill:#90EE90
    style Y fill:#FFB6C1
    style AH fill:#98FB98
```

---

## 3. ALUR PEMBAYARAN DIGITAL

```mermaid
graph TD
    A[Siswa di Checkout Page] --> B{Pilih Metode Pembayaran}
    
    B -->|Saldo Digital| C[Cek User Balance di Database]
    C --> D{Saldo >= Total Harga?}
    D -->|Tidak| E[Tampil Notif Saldo Kurang]
    E --> F[Redirect ke Top-up Page]
    F --> G[Proses Top-up]
    G --> B
    D -->|Ya| H[Debit Saldo]
    H --> I[Update user_balance]
    I --> J[Catat di balance_transactions]
    J --> K[Update order: payment_status = Paid]
    
    B -->|QRIS| L[Generate QR Code Unik]
    L --> M[Tampilkan QR di Screen]
    M --> N[Siswa Scan & Verifikasi]
    N --> O[Verifikasi Status: Processing]
    O --> P{Manual/Otomatis Verifikasi?}
    P -->|Manual| Q[Admin Verifikasi & Approve]
    P -->|Otomatis| Q
    Q --> R[Update payment_status = Verified]
    R --> K
    
    B -->|Cash/Nanti| S[Set payment_status = Unpaid]
    S --> T[Admin Terima Uang Nanti]
    T --> K
    
    K --> U[Pengurangan Stok Otomatis]
    U --> V[Create order_items in DB]
    V --> W[Kirim Notifikasi diterima]
    W --> X[End: Order Ready for Processing]
    
    style C fill:#87CEEB
    style H fill:#90EE90
    style L fill:#FFD700
    style K fill:#FFB6C1
    style X fill:#98FB98
```

---

## 4. ALUR NOTIFIKASI SISTEM

```mermaid
graph TD
    A[Event Terjadi] --> B{Jenis Event?}
    
    B -->|Order Created| C[Buat Notification Record]
    C --> D["type = 'Order Received'"]
    D --> E[Kirim Push Notification ke Siswa]
    E --> F[Tampil di In-App Notifications]
    
    B -->|Admin Confirm| G[Buat Notification Record]
    G --> H["type = 'Order Confirmed'"]
    H --> E
    
    B -->|Admin Processing| I[Buat Notification Record]
    I --> J["type = 'Order Processing'"]
    J --> E
    
    B -->|Admin Ready| K[Buat Notification Record]
    K --> L["type = 'Order Ready'"]
    L --> E
    
    B -->|Payment Success| M[Buat Notification Record]
    M --> N["type = 'Payment Success'"]
    N --> E
    
    B -->|Stock Low| O[Cek Stock Level]
    O --> P{Stock < min_alert?}
    P -->|Ya| Q[Buat Notification Record]
    Q --> R["type = 'Stock Alert'"]
    R --> S[Kirim Notif ke Admin]
    S --> T[Tampil di Admin Dashboard]
    
    B -->|Order Completed| U[Buat Notification Record]
    U --> V["type = 'Order Completed'"]
    V --> E
    
    F --> W[Siswa Baca Notifikasi]
    T --> X[Admin Baca & Restock]
    
    W --> Y[Update is_read = TRUE]
    Y --> Z[End: Notifikasi Tercatat]
    
    style C fill:#90EE90
    style E fill:#87CEEB
    style F fill:#FFD700
    style Z fill:#98FB98
```

---

## 5. ALUR SUPER ADMIN - MANAJEMEN SISTEM

```mermaid
graph TD
    A[Super Admin Login] --> B[Super Admin Dashboard]
    
    B --> C{Pilih Menu?}
    
    C -->|User Management| D[Lihat Daftar Semua Users]
    D --> E{Aksi?}
    E -->|Buat Admin| F[Form Tambah Admin Kantin]
    F --> G[Input Data & Password]
    G --> H[Simpan ke Database]
    H --> I[Kirim Notif ke Admin]
    
    E -->|Reset Password| J[Pilih User]
    J --> K[Generate & Kirim Password Baru]
    K --> L[User Reset Password]
    
    E -->|Nonaktifkan User| M[Update is_active = FALSE]
    M --> N[User Tidak Bisa Login]
    
    C -->|Canteen Management| O[Lihat Daftar Kantin]
    O --> P{Aksi?}
    P -->|Tambah Kantin| Q[Form Input Kantin Baru]
    Q --> H
    P -->|Edit Kantin| R[Update Data Kantin]
    R --> H
    P -->|Hapus Kantin| S[Soft Delete / Archive]
    S --> H
    
    C -->|Global Monitoring| T[Dashboard Global Stats]
    T --> U[Lihat Total Users]
    T --> V[Lihat Total Revenue]
    T --> W[Lihat Grafik Penjualan]
    T --> X[Lihat Activity Log]
    
    C -->|Database Management| Y{Aksi?}
    Y -->|Backup| Z[Trigger Database Backup]
    Z --> AA[Save Backup File]
    AA --> AB[Notif Backup Success]
    
    Y -->|Restore| AC[Pilih Backup File]
    AC --> AD[Confirm Restore]
    AD --> AE[Restore Database]
    AE --> AB
    
    C -->|System Settings| AF[Edit Pengaturan Global]
    AF --> AG[Jam Operasional Default]
    AF --> AH[Metode Pembayaran]
    AF --> AI[Kategori Menu Default]
    AF --> AJ[Notifikasi Settings]
    
    AG --> AK[Simpan Perubahan]
    AH --> AK
    AI --> AK
    AJ --> AK
    
    AK --> AL[Update di Config]
    AL --> AM[End: Settings Updated]
    
    style B fill:#FFD700
    style O fill:#87CEEB
    style T fill:#90EE90
    style Y fill:#FFB6C1
    style AM fill:#98FB98
```

---

## 6. ALUR LAPORAN PENJUALAN

```mermaid
graph TD
    A[Admin/Super Admin Dashboard] --> B[Buka Menu Laporan]
    B --> C{Pilih Tipe Laporan?}
    
    C -->|Laporan Harian| D["Query orders WHERE DATE(created_at) = TODAY"]
    C -->|Laporan Mingguan| E["Query orders WHERE WEEK(created_at) = CURRENT_WEEK"]
    C -->|Laporan Bulanan| F["Query orders WHERE MONTH(created_at) = CURRENT_MONTH"]
    
    D --> G[Hitung Total Orders]
    E --> G
    F --> G
    
    G --> H[Hitung Total Revenue]
    H --> I[Hitung Total Items Sold]
    I --> J[Cari Menu Terlaris]
    
    J --> K[Group Orders by Status]
    K --> L[Generate Grafik/Chart]
    
    L --> M[Tampil Laporan Detail]
    M --> N{Perlu Export?}
    
    N -->|Ya| O[Export ke PDF/Excel]
    O --> P[Download File]
    
    N -->|Tidak| Q[Tampil di Dashboard]
    
    P --> R[End: Laporan Selesai]
    Q --> R
    
    style A fill:#FFD700
    style G fill:#87CEEB
    style L fill:#90EE90
    style M fill:#FFB6C1
    style R fill:#98FB98
```

---

## 7. ALUR MANAJEMEN MENU (ADMIN KANTIN)

```mermaid
graph TD
    A[Admin Kantin] --> B[Buka Menu Management]
    
    B --> C{Aksi?}
    
    C -->|Lihat Daftar| D[Query semua menu dari DB]
    D --> E[Tampil dalam Tabel]
    E --> F{Next Action?}
    
    F -->|Edit| G[Pilih Menu untuk Edit]
    G --> H[Tampil Form Edit]
    H --> I[Edit Nama/Harga/Kategori/dll]
    I --> J[Upload Foto Baru Optional]
    J --> K[Validasi Input]
    K --> L{Valid?}
    L -->|Tidak| M[Tampil Error Message]
    M --> H
    L -->|Ya| N[Update Menu di DB]
    N --> O[Show Success Message]
    O --> E
    
    F -->|Hapus| P[Confirm Hapus]
    P --> Q{Confirm?}
    Q -->|Ya| R[Delete Menu dari DB]
    R --> O
    Q -->|Tidak| E
    
    C -->|Tambah Menu Baru| S[Form Input Menu Baru]
    S --> T[Input Nama/Harga/Kategori]
    T --> U[Upload Foto Menu]
    U --> V[Set Stok Awal]
    V --> K
    
    C -->|Kelola Stok| W[Tampil Stok Semua Menu]
    W --> X[Pilih Menu]
    X --> Y[Input Jumlah Restock]
    Y --> Z[Catat di stock_history]
    Z --> O
    
    style B fill:#FFD700
    style E fill:#87CEEB
    style N fill:#90EE90
    style O fill:#98FB98
```

---

## 8. ALUR LOGIN MULTI-ROLE

```mermaid
graph TD
    A[User Buka App/Web] --> B[Tampil Login Page]
    B --> C[Input Email/Username & Password]
    C --> D{Input Valid?}
    
    D -->|Tidak| E[Tampil Error: Format Invalid]
    E --> C
    
    D -->|Ya| F{User Exists?}
    F -->|Tidak| G[Tampil Error: User Not Found]
    G --> C
    
    F -->|Ya| H[Cek Password Encrypted]
    H --> I{Password Match?}
    
    I -->|Tidak| J[Tampil Error: Password Wrong]
    J --> L[Increment Login Attempt]
    L --> M{Attempt > 5?}
    M -->|Ya| N[Blokir Akun 10 Menit]
    N --> C
    M -->|Tidak| C
    
    I -->|Ya| O[Reset Login Attempt]
    O --> P[Ambil Role User]
    P --> Q{Role?}
    
    Q -->|Siswa| R[Create Session/Token]
    R --> S[Redirect ke Student Dashboard]
    S --> T[End: Login Success Siswa]
    
    Q -->|Admin Kantin| U[Create Session/Token]
    U --> V[Redirect ke Admin Dashboard]
    V --> W[End: Login Success Admin]
    
    Q -->|Super Admin| X[Create Session/Token]
    X --> Y[Redirect ke Super Admin Dashboard]
    Y --> Z[End: Login Success SuperAdmin]
    
    style B fill:#FFD700
    style R fill:#90EE90
    style S fill:#87CEEB
    style T fill:#98FB98
```

---

## 9. ALUR REGISTRASI SISWA

```mermaid
graph TD
    A[User Buka App] --> B[Click 'Daftar Akun Baru']
    B --> C[Form Registrasi Siswa]
    
    C --> D[Input Nama Lengkap]
    D --> E[Input Kelas]
    E --> F[Input Email/Username]
    F --> G[Input Password]
    G --> H[Input Konfirmasi Password]
    
    H --> I{Validasi Data}
    I -->|Email Sudah Terdaftar| J[Tampil Error: Email Exists]
    J --> F
    
    I -->|Username Sudah Terdaftar| K[Tampil Error: Username Exists]
    K --> F
    
    I -->|Password < 8 Karakter| L[Tampil Error: Password Weak]
    L --> G
    
    I -->|Password Tidak Match| M[Tampil Error: Password Not Match]
    M --> H
    
    I -->|Nama Kosong/Kelas Kosong| N[Tampil Error: Field Required]
    N --> D
    
    I -->|Valid| O[Encrypt Password]
    O --> P[Simpan User ke Database]
    P --> Q[Set role_id = 1 Siswa]
    Q --> R[Create user_balance Record]
    R --> S[Send Welcome Email opsional]
    
    S --> T[Tampil Success Message]
    T --> U[Redirect ke Login Page]
    U --> V[End: Registrasi Selesai]
    
    style C fill:#FFD700
    style I fill:#87CEEB
    style O fill:#90EE90
    style V fill:#98FB98
```

---

## 10. ALUR PENCARIAN & FILTER MENU

```mermaid
graph TD
    A[Student Dashboard] --> B[Lihat Menu List]
    B --> C{User Ingin?}
    
    C -->|Filter by Category| D[Pilih Kategori]
    D --> E["Query menu WHERE category_id = X"]
    E --> F[Tampil Menu Terkategori]
    
    C -->|Cari by Nama| G[Input Nama Menu di Search Box]
    G --> H["Query menu WHERE name LIKE %input%"]
    H --> F
    
    C -->|Sort by Price| I[Pilih Urutan Harga]
    I -->|Termurah| J["Order by price ASC"]
    I -->|Termahal| K["Order by price DESC"]
    J --> F
    K --> F
    
    C -->|Lihat Semua| L["Query all menu WHERE is_available = TRUE"]
    L --> F
    
    F --> M[Tampil Menu Cards]
    M --> N{User Pilih Menu?}
    N -->|Ya| O[Buka Detail Product]
    O --> P[End: Lihat Detail]
    N -->|Tidak| Q[Terus Scroll/Browse]
    Q --> N
    
    style B fill:#FFD700
    style E fill:#87CEEB
    style H fill:#90EE90
    style F fill:#FFB6C1
    style P fill:#98FB98
```

---

**Flowchart ini mencakup semua alur utama sistem KantinKu.**
