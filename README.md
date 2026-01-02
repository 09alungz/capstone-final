# Laravel POS System - Toko Amira

Sistem Point of Sale (POS) berbasis Laravel dengan database MySQL untuk manajemen toko.

## Fitur

- ✅ **Dashboard** - Ringkasan statistik penjualan dan stok
- ✅ **Kasir/POS** - Transaksi penjualan dengan cart
- ✅ **Katalog Produk** - CRUD produk dengan margin otomatis
- ✅ **Manajemen Inventory** - Pantau dan kelola stok
- ✅ **Laporan Penjualan** - Grafik dan statistik penjualan
- ✅ **Riwayat Transaksi** - Detail semua transaksi
- ✅ **Notifikasi** - Alert stok rendah/kritis
- ✅ **Pengaturan** - Konfigurasi toko dan notifikasi

## Requirements

- PHP >= 8.2
- Composer
- MySQL >= 5.7 / MariaDB
- Node.js & NPM (untuk Vite)

## Instalasi

### 1. Clone atau Copy Project

```bash
cd laravel-pos
```

### 2. Install Dependencies

```bash
composer install
npm install
```

### 3. Setup Environment

```bash
cp .env.example .env
php artisan key:generate
```

### 4. Konfigurasi Database

Edit file `.env` dan sesuaikan konfigurasi database:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=pos_toko_amira
DB_USERNAME=root
DB_PASSWORD=your_password
```

### 5. Buat Database

Buat database `pos_toko_amira` di MySQL:

```sql
CREATE DATABASE pos_toko_amira CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

### 6. Jalankan Migrasi & Seeder

```bash
php artisan migrate
php artisan db:seed
```

### 7. Link Storage (untuk upload gambar)

```bash
php artisan storage:link
```

### 8. Build Assets

```bash
npm run build
```

Atau untuk development:

```bash
npm run dev
```

### 9. Jalankan Server

```bash
php artisan serve
```

Akses aplikasi di: `http://localhost:8000`

## Struktur Database

### Tables

1. **products** - Data produk
   - id, sku, name, category, price, cost, stock, margin, min_stock, last_restock, image

2. **transactions** - Data transaksi
   - id, invoice_number, transaction_date, transaction_time, subtotal, tax, total, payment_method, status, customer_name, user_id

3. **transaction_items** - Item transaksi
   - id, transaction_id, product_id, product_name, price, quantity, subtotal

4. **notifications** - Notifikasi sistem
   - id, type, title, message, is_read, user_id

5. **settings** - Pengaturan sistem
   - id, key, value, group

## API Endpoints

### Products
- `GET /products` - List produk
- `GET /products/create` - Form tambah produk
- `POST /products` - Simpan produk baru
- `GET /products/{id}/edit` - Form edit produk
- `PUT /products/{id}` - Update produk
- `DELETE /products/{id}` - Hapus produk

### POS / Kasir
- `GET /pos` - Halaman kasir
- `POST /pos/transaction` - Proses transaksi (JSON)

### Inventory
- `GET /inventory` - List inventory
- `PATCH /inventory/{id}/stock` - Update stok
- `GET /inventory/export-pdf` - Export PDF

### Transactions
- `GET /transactions` - List transaksi
- `GET /transactions/{id}` - Detail transaksi
- `PATCH /transactions/{id}/cancel` - Batalkan transaksi

### Reports
- `GET /reports` - Halaman laporan
- `GET /reports/export-pdf` - Export PDF

### Notifications
- `GET /notifications` - List notifikasi
- `PATCH /notifications/{id}/read` - Tandai dibaca
- `POST /notifications/mark-all-read` - Tandai semua dibaca
- `DELETE /notifications/{id}` - Hapus notifikasi

### Settings
- `GET /settings` - Halaman pengaturan
- `POST /settings/store` - Update info toko
- `POST /settings/notifications` - Update pengaturan notifikasi

## Teknologi

- **Backend**: Laravel 11
- **Database**: MySQL
- **Frontend**: Blade Templates + Tailwind CSS
- **JavaScript**: Alpine.js
- **Icons**: Lucide Icons
- **Charts**: Chart.js
- **PDF Export**: DomPDF

## License

MIT License
