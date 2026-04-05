# DATABASE SCHEMA & ERD - KANTINKU

## 1. ENTITY RELATIONSHIP DIAGRAM (ERD)

```mermaid
erDiagram
    USERS ||--o{ ORDERS : places
    USERS ||--o{ NOTIFICATIONS : receives
    USERS ||--o{ USER_BALANCE : maintains
    USERS ||--o{ BALANCE_TRANSACTIONS : records
    USERS }o--|| ROLES : "has"
    USERS ||--o{ SALES_REPORTS : generates

    ROLES ||--o{ PERMISSIONS : includes

    CANTEENS ||--o{ USERS : "manages"
    CANTEENS ||--o{ MENUS : "offers"
    CANTEENS ||--o{ CATEGORIES : "has"
    CANTEENS ||--o{ ORDERS : "receives"
    CANTEENS ||--o{ SALES_REPORTS : "generates"

    CATEGORIES ||--o{ MENUS : contains

    MENUS ||--o{ ORDER_ITEMS : "ordered_as"
    MENUS ||--o{ STOCK_HISTORY : tracks

    ORDERS ||--o{ ORDER_ITEMS : "contains"
    ORDERS ||--o{ PAYMENTS : "requires"
    ORDERS ||--o{ NOTIFICATIONS : "triggers"

    ORDER_ITEMS }o--|| MENUS : references

    PAYMENTS ||--o{ BALANCE_TRANSACTIONS : "deducts_from"

    NOTIFICATIONS }o--|| ORDERS : "about"
    NOTIFICATIONS }o--|| USERS : "sent_to"

    USER_BALANCE ||--o{ BALANCE_TRANSACTIONS : tracks

    SALES_REPORTS }o--|| CANTEENS : "for"
```

---

## 2. DETAIL SCHEMA TABEL

### 2.1 USERS (Tabel Pengguna)

```sql
CREATE TABLE users (
    id BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) UNIQUE NOT NULL,
    username VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role_id BIGINT UNSIGNED NOT NULL,
    
    -- Khusus Siswa
    class VARCHAR(50) NULL,
    nisn VARCHAR(20) NULL,
    
    -- Profile
    profile_photo_path VARCHAR(255) NULL,
    is_active BOOLEAN DEFAULT TRUE,
    
    -- Timestamp
    email_verified_at TIMESTAMP NULL,
    last_login_at TIMESTAMP NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    FOREIGN KEY (role_id) REFERENCES roles(id),
    INDEX idx_email (email),
    INDEX idx_role_id (role_id),
    INDEX idx_is_active (is_active)
);
```

### 2.2 ROLES (Tabel Peran)

```sql
CREATE TABLE roles (
    id BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) UNIQUE NOT NULL,
    description TEXT,
    permissions JSON DEFAULT NULL,
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Seeder Data
INSERT INTO roles (name, description) VALUES
('Siswa', 'Pengguna akhir yang memesan makanan'),
('Admin Kantin', 'Pengelola operasional kantin'),
('Super Admin', 'Administrator sistem keseluruhan');
```

### 2.3 CANTEENS (Tabel Kantin)

```sql
CREATE TABLE canteens (
    id BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(255) NOT NULL,
    description TEXT,
    
    -- Jam Operasional
    opening_time TIME NOT NULL DEFAULT '06:00:00',
    closing_time TIME NOT NULL DEFAULT '17:00:00',
    
    -- Jadwal Istirahat
    break_time_1_start TIME NOT NULL DEFAULT '10:00:00',
    break_time_1_end TIME NOT NULL DEFAULT '10:30:00',
    break_time_2_start TIME NOT NULL DEFAULT '12:00:00',
    break_time_2_end TIME NOT NULL DEFAULT '12:30:00',
    
    -- Lokasi
    location VARCHAR(255),
    latitude DECIMAL(10, 8) NULL,
    longitude DECIMAL(11, 8) NULL,
    
    -- Manager
    manager_id BIGINT UNSIGNED NOT NULL,
    
    -- Status
    is_active BOOLEAN DEFAULT TRUE,
    
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    FOREIGN KEY (manager_id) REFERENCES users(id),
    INDEX idx_manager_id (manager_id),
    INDEX idx_is_active (is_active)
);
```

### 2.4 CATEGORIES (Tabel Kategori Menu)

```sql
CREATE TABLE categories (
    id BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    canteen_id BIGINT UNSIGNED NOT NULL,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    icon VARCHAR(50) NULL,
    ordering INT DEFAULT 0,
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    FOREIGN KEY (canteen_id) REFERENCES canteens(id) ON DELETE CASCADE,
    UNIQUE KEY unique_category (canteen_id, name),
    INDEX idx_canteen_id (canteen_id),
    INDEX idx_ordering (ordering)
);

-- Seeder Data
INSERT INTO categories (name, icon) VALUES
('Makanan Berat', 'utensil-spoon'),
('Minuman', 'glass'),
('Camilan', 'cookie'),
('Paket Hemat', 'gift'),
('Dessert', 'cake');
```

### 2.5 MENUS (Tabel Menu Makanan)

```sql
CREATE TABLE menus (
    id BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    canteen_id BIGINT UNSIGNED NOT NULL,
    category_id BIGINT UNSIGNED NOT NULL,
    
    -- Informasi Dasar
    name VARCHAR(255) NOT NULL,
    description TEXT,
    composition VARCHAR(500) NULL,
    
    -- Harga & Stok
    price DECIMAL(10, 2) NOT NULL,
    stock_quantity INT NOT NULL DEFAULT 0,
    min_stock_alert INT DEFAULT 5,
    
    -- Media
    image_url VARCHAR(255) NULL,
    
    -- Status
    is_available BOOLEAN DEFAULT TRUE,
    is_featured BOOLEAN DEFAULT FALSE,
    
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    FOREIGN KEY (canteen_id) REFERENCES canteens(id) ON DELETE CASCADE,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE CASCADE,
    INDEX idx_canteen_id (canteen_id),
    INDEX idx_category_id (category_id),
    INDEX idx_is_available (is_available),
    INDEX idx_stock_quantity (stock_quantity)
);
```

### 2.6 ORDERS (Tabel Pesanan)

```sql
CREATE TABLE orders (
    id BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    user_id BIGINT UNSIGNED NOT NULL,
    canteen_id BIGINT UNSIGNED NOT NULL,
    
    -- Referensi
    order_number VARCHAR(50) UNIQUE NOT NULL,
    
    -- Harga
    total_price DECIMAL(10, 2) NOT NULL,
    
    -- Status Pesanan
    status ENUM(
        'Pending',
        'Confirmed',
        'Processing',
        'Ready',
        'Completed',
        'Cancelled'
    ) DEFAULT 'Pending',
    
    -- Status Pembayaran
    payment_status ENUM(
        'Unpaid',
        'Processing',
        'Paid',
        'Failed'
    ) DEFAULT 'Unpaid',
    
    -- Metode Pembayaran
    payment_method ENUM(
        'Digital Balance',
        'QRIS',
        'Cash'
    ) NOT NULL,
    
    -- Pengambilan
    pickup_slot ENUM('Istirahat 1', 'Istirahat 2'),
    pickup_at DATETIME NULL,
    
    -- Catatan
    notes TEXT NULL,
    
    -- Waktu
    ordered_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    completed_at TIMESTAMP NULL,
    
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (canteen_id) REFERENCES canteens(id) ON DELETE CASCADE,
    UNIQUE KEY unique_order_number (order_number),
    INDEX idx_user_id (user_id),
    INDEX idx_canteen_id (canteen_id),
    INDEX idx_status (status),
    INDEX idx_payment_status (payment_status),
    INDEX idx_ordered_at (ordered_at)
);
```

### 2.7 ORDER_ITEMS (Detail Items Pesanan)

```sql
CREATE TABLE order_items (
    id BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    order_id BIGINT UNSIGNED NOT NULL,
    menu_id BIGINT UNSIGNED NOT NULL,
    
    quantity INT NOT NULL,
    unit_price DECIMAL(10, 2) NOT NULL,
    subtotal DECIMAL(10, 2) NOT NULL,
    
    notes VARCHAR(500) NULL,
    
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (menu_id) REFERENCES menus(id) ON DELETE RESTRICT,
    INDEX idx_order_id (order_id),
    INDEX idx_menu_id (menu_id)
);
```

### 2.8 PAYMENTS (Tabel Pembayaran)

```sql
CREATE TABLE payments (
    id BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    order_id BIGINT UNSIGNED NOT NULL UNIQUE,
    
    amount DECIMAL(10, 2) NOT NULL,
    payment_method ENUM(
        'Digital Balance',
        'QRIS',
        'Cash'
    ) NOT NULL,
    
    payment_reference VARCHAR(100) NULL,
    
    status ENUM(
        'Pending',
        'Processing',
        'Verified',
        'Success',
        'Failed'
    ) DEFAULT 'Pending',
    
    paid_at TIMESTAMP NULL,
    
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    INDEX idx_order_id (order_id),
    INDEX idx_status (status),
    INDEX idx_paid_at (paid_at)
);
```

### 2.9 NOTIFICATIONS (Tabel Notifikasi)

```sql
CREATE TABLE notifications (
    id BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    user_id BIGINT UNSIGNED NOT NULL,
    order_id BIGINT UNSIGNED NULL,
    
    type ENUM(
        'Order Received',
        'Order Confirmed',
        'Order Processing',
        'Order Ready',
        'Order Completed',
        'Payment Success',
        'Payment Failed',
        'Stock Alert'
    ) NOT NULL,
    
    title VARCHAR(255) NOT NULL,
    message TEXT NOT NULL,
    
    is_read BOOLEAN DEFAULT FALSE,
    read_at TIMESTAMP NULL,
    
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE SET NULL,
    INDEX idx_user_id (user_id),
    INDEX idx_is_read (is_read),
    INDEX idx_created_at (created_at)
);
```

### 2.10 USER_BALANCE (Saldo Digital Siswa)

```sql
CREATE TABLE user_balance (
    id BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    user_id BIGINT UNSIGNED NOT NULL UNIQUE,
    
    balance DECIMAL(10, 2) DEFAULT 0,
    last_topup_at TIMESTAMP NULL,
    
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_user_id (user_id)
);
```

### 2.11 BALANCE_TRANSACTIONS (Riwayat Transaksi Saldo)

```sql
CREATE TABLE balance_transactions (
    id BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    user_id BIGINT UNSIGNED NOT NULL,
    order_id BIGINT UNSIGNED NULL,
    
    type ENUM('Topup', 'Debit') NOT NULL,
    amount DECIMAL(10, 2) NOT NULL,
    
    balance_before DECIMAL(10, 2) NOT NULL,
    balance_after DECIMAL(10, 2) NOT NULL,
    
    reference VARCHAR(100) NULL,
    notes VARCHAR(255) NULL,
    
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE SET NULL,
    INDEX idx_user_id (user_id),
    INDEX idx_type (type),
    INDEX idx_created_at (created_at)
);
```

### 2.12 SALES_REPORTS (Laporan Penjualan)

```sql
CREATE TABLE sales_reports (
    id BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    canteen_id BIGINT UNSIGNED NOT NULL,
    
    report_date DATE NOT NULL,
    report_type ENUM('Daily', 'Weekly', 'Monthly') DEFAULT 'Daily',
    
    total_orders INT DEFAULT 0,
    completed_orders INT DEFAULT 0,
    total_revenue DECIMAL(10, 2) DEFAULT 0,
    total_items_sold INT DEFAULT 0,
    
    popular_menu_id BIGINT UNSIGNED NULL,
    
    data JSON NULL,
    
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    FOREIGN KEY (canteen_id) REFERENCES canteens(id) ON DELETE CASCADE,
    FOREIGN KEY (popular_menu_id) REFERENCES menus(id) ON DELETE SET NULL,
    UNIQUE KEY unique_report (canteen_id, report_date, report_type),
    INDEX idx_canteen_id (canteen_id),
    INDEX idx_report_date (report_date)
);
```

### 2.13 STOCK_HISTORY (Riwayat Stok)

```sql
CREATE TABLE stock_history (
    id BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    menu_id BIGINT UNSIGNED NOT NULL,
    
    quantity_before INT NOT NULL,
    quantity_after INT NOT NULL,
    change INT NOT NULL,
    
    type ENUM(
        'Restock',
        'Order',
        'Adjustment',
        'Damage'
    ) NOT NULL,
    
    reference_order_id BIGINT UNSIGNED NULL,
    notes VARCHAR(255) NULL,
    
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    
    FOREIGN KEY (menu_id) REFERENCES menus(id) ON DELETE CASCADE,
    FOREIGN KEY (reference_order_id) REFERENCES orders(id) ON DELETE SET NULL,
    INDEX idx_menu_id (menu_id),
    INDEX idx_type (type),
    INDEX idx_created_at (created_at)
);
```

### 2.14 PERMISSIONS (Opsional - Untuk RBAC Granular)

```sql
CREATE TABLE permissions (
    id BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    role_id BIGINT UNSIGNED NOT NULL,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    FOREIGN KEY (role_id) REFERENCES roles(id) ON DELETE CASCADE,
    UNIQUE KEY unique_permission (role_id, name),
    INDEX idx_role_id (role_id)
);
```

---

## 3. RELASI ANTAR TABEL

### Primary Key Relationships
```
users.id ← orders.user_id
users.id ← user_balance.user_id
users.id ← notifications.user_id
users.id ← canteens.manager_id

roles.id ← users.role_id

canteens.id ← categories.canteen_id
canteens.id ← menus.canteen_id
canteens.id ← orders.canteen_id
canteens.id ← sales_reports.canteen_id

categories.id ← menus.category_id

menus.id ← order_items.menu_id
menus.id ← stock_history.menu_id

orders.id ← order_items.order_id
orders.id ← payments.order_id
orders.id ← notifications.order_id
orders.id ← balance_transactions.order_id
orders.id ← stock_history.reference_order_id
```

---

## 4. INDEKS YANG DIREKOMENDASIKAN

```sql
-- Performance Indexes
CREATE INDEX idx_user_orders ON orders(user_id, created_at);
CREATE INDEX idx_canteen_orders ON orders(canteen_id, created_at);
CREATE INDEX idx_menu_category ON menus(category_id, is_available);
CREATE INDEX idx_user_balance_transactions ON balance_transactions(user_id, created_at);
CREATE INDEX idx_notifications_unread ON notifications(user_id, is_read);
```

---

## 5. CONSTRAINTS & RULES

### Business Rules
1. **User Role**: Setiap user hanya memiliki 1 role
2. **Canteen Manager**: Setiap kantin hanya memiliki 1 manager (admin)
3. **Order Status Flow**: Pending → Confirmed → Processing → Ready → Completed (atau Cancelled)
4. **Payment Status**: Unpaid → Processing → Paid (sukses) atau Failed
5. **Stock Management**: Stock không bisa negatif, automatic reduction saat order diterima
6. **Balance**: User balance hanya bisa berkurang untuk pembayaran valid
7. **Order Uniqueness**: Setiap order memiliki unique order number
8. **Pre-Order Rule**: Order hanya bisa dibuat sebelum jam istirahat

---

## 6. CONTOH DATA SEEKER

### Sample Users
```sql
INSERT INTO users (name, email, username, password, role_id, class) VALUES
('Ahmad Hidayat', 'ahmad@student.sch.id', 'ahmad123', BCRYPT('password123'), 1, 'X-A'),
('Siti Nurhaliza', 'siti@student.sch.id', 'siti456', BCRYPT('password123'), 1, 'X-B'),
('Budi Santoso', 'budi@kantin.sch.id', 'budi_admin', BCRYPT('admin123'), 2, NULL),
('Rina Wijaya', 'rina@admin.sch.id', 'rina_superadmin', BCRYPT('superadmin123'), 3, NULL);
```

---

**Database Schema ini menjadi fondasi aplikasi KantinKu yang sistem dan terukur.**
