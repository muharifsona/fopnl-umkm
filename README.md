# FOPNL UMKM

Aplikasi web untuk membantu UMKM membuat **Front-of-Pack Nutrition Label (FOPNL)**, yaitu label informasi gizi ringkas di bagian depan kemasan pangan.

FOPNL membantu konsumen memahami kualitas gizi suatu produk dengan cepat. Industri besar sudah mulai menerapkannya, tetapi UMKM sering terkendala biaya, pengetahuan, dan tidak adanya alat digital yang mudah diakses. Aplikasi ini memungkinkan UMKM menyusun label gizi yang terstandar dengan biaya rendah. Label divalidasi oleh admin atau regulator, lalu dapat dicek konsumen melalui QR code.

## Fitur

### UMKM
- Mengelola produk: nama, deskripsi, berat bersih, dan takaran saji.
- Menyusun komposisi bahan per produk, dalam gram.
- Menghitung nilai gizi per sajian secara otomatis dari data gizi per 100 g setiap bahan: energi, protein, lemak, lemak jenuh, karbohidrat, gula, dan natrium.
- Melihat label gizi beserta skor **Nutri-Score (A–E)**, lalu mengunduhnya sebagai **PDF** yang dilengkapi **QR code**.
- Mengajukan produk untuk divalidasi.

### Admin
- Dashboard ringkasan.
- Mengelola user, termasuk mengatur role-nya.
- Mengelola database bahan dan nilai gizinya, dengan tiga cara:
  - input manual,
  - import dari file Excel,
  - import dari **FatSecret API**.
- Meninjau pengajuan validasi produk, lalu menyetujui atau menolaknya.
- Melihat audit log.

### Regulator
- Dashboard ringkasan.
- Meninjau dan memutuskan pengajuan validasi produk.
- Melihat audit log.

### Publik / Konsumen
- Melihat daftar produk dan detail informasi gizinya di `/products`. Halaman ini juga menjadi tujuan QR code pada label.

### Alur status produk

```
draft → submitted → approved / rejected
```

## Teknologi

- PHP 8.2+, Laravel 12, Laravel Breeze untuk autentikasi
- MySQL / MariaDB
- Tailwind CSS + Vite
- `barryvdh/laravel-dompdf` untuk label PDF
- `simplesoftwareio/simple-qrcode` untuk QR code
- `maatwebsite/excel` untuk import bahan dari Excel
- FatSecret Platform API untuk data gizi bahan

## Instalasi

```bash
git clone https://github.com/muharifsona/fopnl-umkm.git
cd fopnl-umkm

composer install
npm install

cp .env.example .env
php artisan key:generate
```

Atur koneksi database di `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=fopnl_umkm
DB_USERNAME=root
DB_PASSWORD=
```

Fitur import dari FatSecret membutuhkan kredensial API. Daftar di <https://platform.fatsecret.com>, lalu isi:

```env
FATSECRET_CLIENT_ID=
FATSECRET_CLIENT_SECRET=
```

Buat database `fopnl_umkm`, lalu jalankan migration beserta data awal:

```bash
php artisan migrate:fresh --seed
```

Jalankan aplikasi:

```bash
npm run dev
php artisan serve
```

Setelah itu buka <http://127.0.0.1:8000>.

Untuk menambahkan 50 produk dummy kuliner lokal, jalankan `php artisan db:seed --class=Product2Seeder`.

## Akun Default

Seeder membuat akun-akun berikut. Semuanya memakai password **`password`**.

| Nama | Email | Password | Role |
|---|---|---|---|
| Administrator | `admin@fopnl.test` | `password` | Admin |
| John The Regulator | `johntheregulator@fopnl.test` | `password` | Regulator |
| Maju Jaya Kuliner | `testumkm@mail.test` | `password` | UMKM |
| Pempek Dos Mama Rafa | `mamarafa@mail.test` | `password` | UMKM |

> ⚠️ Akun-akun ini hanya untuk pengembangan dan demo. Ganti password atau hapus akun tersebut sebelum aplikasi dipakai di production.

## Struktur Data Utama

| Tabel | Isi |
|---|---|
| `users` | Pengguna beserta role (Admin / Regulator / UMKM) |
| `ingredients` | Master bahan |
| `ingredient_nutritions` | Nilai gizi per 100 g setiap bahan |
| `products` | Produk milik UMKM |
| `product_ingredients` | Komposisi bahan per produk |
| `nutrition_summaries` | Hasil perhitungan gizi per sajian |
| `labels` | Label yang dihasilkan (TrafficLight / NutriScore / QR) |
| `validation_requests` | Pengajuan dan hasil validasi produk |
| `audit_logs` | Riwayat aktivitas pengguna |
