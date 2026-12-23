# Prodream Repair Web (`repairweb`)

Aplikasi web manajemen operasional perbaikan, peminjaman alat, dan inventaris perangkat berbasis **Laravel 8** dan **AdminLTE 3**.

## Fitur Utama

- **Dashboard** (`/home`): Ringkasan status perbaikan, grafik transaksi, dan ketersediaan alat (via stored procedure `get_availabletool`).
- **Operasional Repair & Loan**: Check Book, Work Order & Detail Work Order, Loan Book, Loan Data, Loan Status Report, Input Data, serta cetak Receipt / Report PDF (`barryvdh/laravel-dompdf`) dan Export Excel (`maatwebsite/excel`).
- **Master Data & Katalog Alat**: Brands, Types, Parts, Positions, Officers, Repair Categories, Repair Statuses, Work Order Statuses, Warranty Statuses, Sendun/Tumtec Nama Item, serta katalog `Product` dan `Product1`–`Product20` (beserta import CSV/XLSX/XLS di `POST /importproduct`).
- **User Management & Access Log**: Pengelolaan user dan pencatatan log akses (khusus role `administrator`).
- **Helpdesk Publik**: Form helpdesk dengan proteksi Google reCAPTCHA v2 (`biscolab/laravel-recaptcha`).

---

## Prasyarat

- **PHP** `^7.3` atau `^8.0` (dengan ekstensi `pdo_mysql`, `zip`, `mbstring`, `openssl`, `tokenizer`, `xml`, `ctype`, `json`, `gd`/`fileinfo`)
- **Composer** `2.x`
- **MySQL** (atau MariaDB yang kompatibel, atau jalankan lewat Docker)
- **Node.js & NPM** *(opsional, hanya dibutuhkan jika ingin memodifikasi/compile ulang asset JS/CSS via Laravel Mix)*

---

## 1. Instalasi Dependensi

Clone repository lalu masuk ke direktori project dan install dependensi PHP:

```bash
composer install
```

*(Opsional)* Jika perlu membangun ulang asset frontend:

```bash
npm install
npm run dev
```

---

## 2. Konfigurasi Environment (`.env`)

Salin berkas `.env.example` menjadi `.env`, lalu generate `APP_KEY`:

```bash
cp .env.example .env
php artisan key:generate
```

Sesuaikan variabel penting di `.env`:

### Aplikasi
```env
APP_NAME="Prodream Repair"
APP_ENV=local
APP_DEBUG=true
APP_URL=http://127.0.0.1:8000
```

> Untuk environment production, pastikan `APP_ENV=production` dan `APP_DEBUG=false`.

### Database (MySQL)
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=repairwo_db
DB_USERNAME=root
DB_PASSWORD=
```

### Email (Notifikasi Work Order / Repair Status)
```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.example.com
MAIL_PORT=587
MAIL_USERNAME=
MAIL_PASSWORD=
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=noreply@example.com
MAIL_FROM_NAME="${APP_NAME}"
```

> Catatan: `.env.example` bawaan Laravel menuliskan `MAIL_MAILER=smtp`, sementara beberapa konfigurasi lama mungkin memakai `MAIL_DRIVER`. Di Laravel 8, gunakan `MAIL_MAILER`.

### Google reCAPTCHA v2 (Untuk Helpdesk)
Tambahkan kunci reCAPTCHA Anda ke `.env` (dibaca oleh `config/recaptcha.php`):

```env
RECAPTCHA_SITE_KEY=your_site_key
RECAPTCHA_SECRET_KEY=your_secret_key
```

---

## 3. Setup Database

### Opsi A: Jalankan MySQL Lokal / Docker Compose

Jika belum memiliki server MySQL lokal, project menyediakan `docker-compose.yml` untuk menjalankan MySQL dan phpMyAdmin:

```bash
docker compose up -d
```

Layanan yang aktif dari `docker-compose.yml`:
- **MySQL**: `127.0.0.1:3306` (`username: root`, `password: hanip123`)
- **phpMyAdmin**: [http://localhost:8080](http://localhost:8080)

Buat database kosong terlebih dahulu (misalnya `repairwo_db`) melalui MySQL client atau phpMyAdmin:

```sql
CREATE DATABASE repairwo_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

### Opsi B: Build Skema dari Zero dengan Migration & Seeder (Direkomendasikan)

Seluruh skema (40+ tabel termasuk katalog `Product1`–`Product20` dan stored procedure `get_availabletool`) sudah tercakup di `database/migrations`:

```bash
php artisan migrate
```

Setelah tabel terbentuk, jalankan seeder untuk mengisi **data acuan** (52 baris pada 11 tabel lookup seperti `positions`, `brands`, `types`, `repair_categories`, `repair_statuses`, `work_order_statuses`, `warranty_statuses`, `payment_statuses`, `loan_statuses`, `sendun_nama_item`, `tumtec_nama_item`) dan membuat **akun administrator awal**:

```bash
ADMIN_EMAIL=admin@contoh.test ADMIN_PASSWORD='password-minimal-12-karakter' php artisan db:seed
```

Variabel environment opsional untuk `AdminUserSeeder`:
- `ADMIN_EMAIL` *(wajib agar akun admin dibuat)*
- `ADMIN_PASSWORD` *(wajib, minimal **12 karakter**)*
- `ADMIN_NAME` *(opsional, default: `Administrator`)*

> Jika `ADMIN_EMAIL` atau `ADMIN_PASSWORD` tidak diisi, `AdminUserSeeder` akan dilewati. Karena route pendaftaran mandiri (`/register`) sudah dinonaktifkan, Anda **wajib** memiliki minimal satu akun administrator dari seeder ini (atau dari database existing) untuk bisa login.
>
> `ReferenceDataSeeder` menggunakan `upsert`, sehingga aman dijalankan ulang tanpa menduplikasi data.

### Opsi C: Restore dari Dump SQL (Jika Menggunakan Data Eksisting)

Jika ingin memakai data historis eksisting, Anda dapat mengimpor berkas `repairwo_db.sql` ke database MySQL yang sudah dibuat, lalu pastikan koneksi `.env` mengarah ke database tersebut.

---

## 4. Menjalankan Project

Pastikan direktori `storage/` dan `bootstrap/cache/` dapat ditulisi oleh PHP/web server:

```bash
chmod -R ug+rwx storage bootstrap/cache
```

Jalankan server development Laravel:

```bash
php artisan serve
```

Akses aplikasi melalui browser:
- **URL Utama:** `http://127.0.0.1:8000` (otomatis diarahkan ke `/home` atau `/login` jika belum masuk)
- **Halaman Login:** `http://127.0.0.1:8000/login` (dilindungi rate limiter 10 percobaan per menit)

---

## 5. Role & Manajemen Pengguna

- **Role `administrator`**: Memiliki akses penuh untuk membaca dan mengubah data, termasuk modul User Management untuk membuat/mengelola akun pengguna lain.
- **Role selain `administrator` (mis. `viewer`)**: Middleware `App\Http\Middleware\DenyViewerWrites` menolak seluruh request tulis (`POST`, `PUT`, `PATCH`, `DELETE`) di sisi server, kecuali endpoint baca berbasis `POST` (DataTables/lookup), `logout`, dan jalur helpdesk publik.

---

## 6. Menjalankan Pengujian (Tests)

### Prasyarat: database test terpisah

Test **tidak** berjalan di atas database produksi. `phpunit.xml` memancang
`DB_DATABASE=repairwo_db_test`, dan `tests/TestCase.php` **menghentikan seluruh test**
bila nama database aktif tidak berawalan `repairwo_db_test`. Tanpa database itu,
semua test gugur dengan `RuntimeException`, bukan gagal satu per satu.

Penjaga ini sengaja ada: suite memakai `RefreshDatabase`, yang **menghapus isi
database** setiap kali dijalankan. Tanpa pancangan nama, sekali jalan akan
memusnahkan data produksi.

Buat databasenya sekali saja:

```bash
mysql -u root -p -e "CREATE DATABASE IF NOT EXISTS repairwo_db_test CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
```

Skemanya tidak perlu diimpor: `RefreshDatabase` menjalankan migration sendiri
di setiap run.

### Menjalankan

```bash
php artisan test
```

Hanya berkas tertentu:

```bash
php artisan test --filter="DenyViewerWritesTest|ProductImportUploadTest"
```

### Yang wajar terlihat

- Sekitar **40 test dilewati** (`skipped`). Dua puluh tabel katalog merk belum
  punya migration, jadi test yang membutuhkannya melewati diri sendiri alih-alih
  gagal palsu di database test yang kosong.
- Jalankan **satu proses saja** terhadap `repairwo_db_test`. Database itu sumber
  daya tunggal dan `RefreshDatabase` menghapusnya tiap run, jadi dua suite yang
  berjalan bersamaan — atau suite yang berjalan sementara aplikasi dibuka di
  browser terhadap database yang sama — akan saling merusak hasil.

---

## 7. Catatan & Troubleshooting

- **Stored Procedure `get_availabletool`:** `DashboardController` memanggil `DB::select('call get_availabletool()')`. Pastikan user database MySQL memiliki hak akses untuk membuat dan mengeksekusi stored procedure (`CREATE ROUTINE` / `EXECUTE`). Migration `2026_09_17_000800_create_get_availabletool_procedure.php` sudah dibuat tanpa klausa `DEFINER` agar portabel di berbagai environment.
- **Database Kosong saat Pertama Login:** `DashboardController` sudah menangani array grafik kosong agar tetap bisa dirender sebelum ada transaksi Check Book / Work Order.
- **Import Data Produk:** Berkas import (`.csv`, `.xlsx`, `.xls`) divalidasi dan disimpan sementara di luar document root (`storage/app/...`) lalu dihapus setelah selesai diproses.
- **Deployment dengan `dockerfile`:** Berkas `dockerfile` yang ada menggunakan base `php:7.3-apache` (`DocumentRoot` ke `/var/www/html/public`), namun belum mengatur permission `storage`/`bootstrap/cache` secara penuh — lengkapi konfigurasi web server dan hak akses direktori sebelum dipakai di production.
