# 🌱 CYRUS - E-Commerce Penjualan Bibit

<div align="center">

![Laravel](https://img.shields.io/badge/Laravel-12-FF2D20?style=flat-square&logo=laravel)
![PHP](https://img.shields.io/badge/PHP-8.2-777BB4?style=flat-square&logo=php)
![MySQL](https://img.shields.io/badge/MySQL-8.0-00758F?style=flat-square&logo=mysql)
![Tailwind](https://img.shields.io/badge/Tailwind-CSS-06B6D4?style=flat-square)

Aplikasi e-commerce modern untuk menjual bibit Buah, Rempah, dan Hias

[🚀 Quick Start](#-quick-start) • [📚 Dokumentasi](#-dokumentasi-lengkap) • [✨ Fitur](#-fitur-utama) • [🎨 Demo](#-live-preview)

</div>

---

## 📋 Gambaran Singkat

**CYRUS** adalah platform e-commerce yang dirancang khusus untuk memudahkan Anda menjual bibit pribadi secara online. Dilengkapi dengan:

- ✅ Sistem admin CRUD yang lengkap
- ✅ Fitur filter produk per kategori
- ✅ Spesifikasi produk dalam format tabel
- ✅ Keranjang belanja dan checkout
- ✅ Integrasi pembayaran DANA QR
- ✅ Dashboard penjualan admin

---

## ✨ Fitur Utama

### 👨‍💼 Untuk Admin
| Fitur | Status |
|-------|--------|
| Dashboard Penjualan | ✅ |
| CRUD Kategori | ✅ |
| CRUD Produk + Upload Gambar | ✅ |
| Spesifikasi Produk (Tabel) | ✅ |
| Manajemen Pesanan | ✅ |
| Verifikasi Pembayaran | ✅ |
| Manajemen Pengiriman & Tracking | ✅ |

### 🛍️ Untuk Customer
| Fitur | Status |
|-------|--------|
| Registrasi & Login | ✅ |
| Browse Produk | ✅ |
| Filter by Kategori (Buah/Rempah/Hias) | ✅ |
| Pencarian Produk | ✅ |
| Lihat Spesifikasi Produk | ✅ |
| Keranjang Belanja | ✅ |
| Checkout | ✅ |
| Pembayaran DANA QR | ✅ |
| Riwayat Pesanan | ✅ |
| Lihat Tracking Pengiriman | ✅ |

---

## 🚀 Quick Start

### Prerequisites
- PHP 8.2+
- MySQL 5.7+
- Composer
- Node.js & npm

### Instalasi (5 Menit)

```bash
# 1. Setup Environment
cd c:\laragon\www\ecommerceS7
copy .env.example .env
php artisan key:generate

# 2. Install Dependencies
composer install
npm install

# 3. Database Setup
php artisan migrate
php artisan db:seed

# 4. Create Storage Link
php artisan storage:link

# 5. Run Server
php artisan serve
```

Akses: `http://127.0.0.1:8000`

---

## 📝 Login Credentials

### Admin Account
```
Email: admin@cyrus.com
Password: password123
```

Akses admin panel: `/admin/dashboard`

---

## 📚 Dokumentasi Lengkap

- **[QUICK_START.md](./QUICK_START.md)** ⚡ - Panduan singkat & demo workflow
- **[DOKUMENTASI.md](./DOKUMENTASI.md)** 📖 - Dokumentasi lengkap dan lengkap
- **[PROJECT_SUMMARY.md](./PROJECT_SUMMARY.md)** 📊 - Ringkasan project

---

## 🎨 Screenshots / Demo

### 🏠 Homepage - Produk Listing
- Sidebar filter kategori
- Grid produk responsive
- Pagination
- Search & filter kombinasi

### 📦 Detail Produk
- Gambar produk
- Deskripsi lengkap
- **Tabel Spesifikasi Produk** (Key-Value)
- Pilih quantity
- Tombol "Tambah ke Keranjang"
- Produk terkait

### 🛒 Keranjang Belanja
- Tabel dengan image, harga, qty
- Edit jumlah & hapus produk
- Ringkasan total
- Checkout form

### 💳 Pembayaran
- Detail pesanan
- QR Code DANA display
- Input ID Transfer
- Verifikasi oleh admin

### 👨‍💼 Admin Panel
- Dashboard dengan statistik
- CRUD Kategori
- **CRUD Produk dengan Spesifikasi**
  - Tambah/edit/hapus spesifikasi dinamis
  - Upload gambar produk
  - Tabel spesifikasi di detail page
- Manajemen pesanan

---

## 🗂️ Struktur Project

```
cyrus-ecommerce/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Auth/
│   │   │   ├── Admin/
│   │   │   │   ├── CategoryController.php
│   │   │   │   └── ProductController.php
│   │   │   ├── CartController.php
│   │   │   ├── OrderController.php
│   │   │   └── PaymentController.php
│   │   └── Middleware/
│   │       └── AdminMiddleware.php
│   └── Models/
│       ├── User.php
│       ├── Product.php
│       ├── Category.php
│       ├── ProductSpecification.php
│       ├── Cart.php
│       ├── Order.php
│       └── Payment.php
├── database/
│   ├── migrations/
│   └── seeders/
│       └── AdminSeeder.php
├── resources/
│   └── views/
│       ├── layouts/
│       ├── auth/
│       ├── products/
│       ├── cart/
│       ├── orders/
│       ├── payment/
│       └── admin/
├── QUICK_START.md
├── DOKUMENTASI.md
└── PROJECT_SUMMARY.md
```

---

## 🎯 Use Cases

### Scenario 1: Admin Membuat Produk
```
Admin Login → Buka Admin Panel → Produk → Tambah Baru
Isi: Nama, Kategori, Harga, Stok, Gambar
Tambah Spesifikasi (Tinggi, Kondisi, dll)
Simpan ✓
```

### Scenario 2: Customer Belanja
```
Register/Login → Homepage → Filter "Buah"
Klik Produk → Lihat Spesifikasi Tabel
Pilih Qty → Tambah Keranjang
Keranjang → Checkout → Pembayaran DANA
Verifikasi Admin → Pesanan Terbayar ✓
```

---

## 🔒 Security Features

- ✅ CSRF Protection
- ✅ Password Hashing (bcrypt)
- ✅ Authorization Middleware
- ✅ Input Validation
- ✅ SQL Injection Prevention (Eloquent ORM)

---

## 🎨 Tech Stack

| Layer | Technology |
|-------|------------|
| **Backend** | Laravel 12 |
| **Frontend** | Blade + Tailwind CSS |
| **Database** | MySQL |
| **Icons** | Font Awesome |
| **Auth** | Laravel Sanctum |
| **File Upload** | Laravel Storage |

---

## 📊 Database Schema

```sql
-- Users: id, name, email, password, role, phone, address
-- Categories: id, name, slug, description
-- Products: id, category_id, name, slug, description, price, stock, image
-- ProductSpecifications: id, product_id, key, value
-- Carts: id, user_id, product_id, quantity
-- Orders: id, user_id, order_number, total_amount, status, address, phone
-- OrderItems: id, order_id, product_id, quantity, price
-- Payments: id, order_id, amount, method, transfer_id, status, notes
```

---

## 🚀 Deployment

### Production Checklist
- [ ] Set `APP_DEBUG=false` di .env
- [ ] Generate new `APP_KEY`
- [ ] Migrate & seed database
- [ ] Optimize cache (`php artisan optimize`)
- [ ] Setup HTTPS/SSL
- [ ] Configure payment gateway DANA API
- [ ] Setup email notifications
- [ ] Backup database regularly

---

## 🔧 Troubleshooting

| Problem | Solution |
|---------|----------|
| Halaman blank | `php artisan cache:clear` |
| Error 404 | `php artisan route:clear` |
| Gambar tidak muncul | `php artisan storage:link` |
| Database error | `php artisan migrate:refresh --seed` |

---

## 📞 Support

Untuk pertanyaan teknis, silakan baca:
- [QUICK_START.md](./QUICK_START.md)
- [DOKUMENTASI.md](./DOKUMENTASI.md)

---

## 📈 Fitur Roadmap (Future)

- [ ] Email notification
- [ ] SMS notification  
- [ ] Real QR Code generation (DANA API)
- [ ] Product reviews & ratings
- [ ] Wishlist system
- [ ] Bulk discount
- [ ] Inventory alerts
- [ ] Mobile app (React Native)
- [ ] Analytics dashboard
- [ ] Multi-currency support

---

## 📄 License

Project ini untuk keperluan komersial pribadi. Sesuaikan sesuai kebutuhan Anda.

---

## 🙏 Terima Kasih

Dibuat dengan ❤️ menggunakan Laravel 12 dan Tailwind CSS

---

<div align="center">

### 🎊 Selamat Menggunakan CYRUS! 🌱

[⬆ Kembali ke Atas](#-cyrus---e-commerce-penjualan-bibit)

</div>
