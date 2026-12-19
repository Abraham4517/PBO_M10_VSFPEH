# Validation, Search, Filter, Pagination & Error Handling

Previous : https://github.com/Abraham4517/RCB-EXAM

Implementasi dari [repositori sebelumnya](https://github.com/Abraham4517/RCB-EXAM) menggunakan **Laravel 13** dan **PHP 8.5**, melanjutkan pengembangan CRUD berbasis Database & Eloquent ORM agar mampu memvalidasi input secara aman dan terpisah dari Controller, menyediakan pencarian serta filter dinamis yang konsisten dengan pagination, dan menangani kesalahan sistem secara ramah pengguna.

## Fitur Utama

1. **Form Request Validation (Create & Update)**
   - Memisahkan aturan validasi ke dalam `StoreEquipmentRequest` dan `UpdateEquipmentRequest`.
   - Normalisasi kode alat otomatis ke huruf kapital (`strtoupper(trim(...))`) melalui `prepareForValidation()`.
   - Pengecualian validasi unik (`Rule::unique('equipments', 'code')->ignore($equipmentId)`) saat mengubah data tanpa mengganti kode alat.
   - Pesan error kustom berbahasa Indonesia di bawah setiap field (`@error`) dengan mempertahankan input sebelumnya (`old()`).
2. **Search, Filter & Pagination Dinamis**
   - Eager loading (`with('category')`) untuk mencegah masalah *N+1 query*.
   - Pencarian berdasarkan kode, nama, atau merek yang dibungkus dalam *closure grouping* (`where(function ($sub) { ... })`) agar tidak membocorkan filter kategori.
   - Filter dinamis berdasarkan kategori (`category_id`) dan kondisi (`baik`, `perlu servis`, `rusak`) menggunakan `when()`.
   - Pagination 10 data per halaman bergaya Bootstrap 5 (`Paginator::useBootstrapFive()`) dengan `withQueryString()` agar parameter pencarian dan filter tetap terjaga saat berpindah halaman.
3. **Error Handling**
   - Menangani pelanggaran *foreign key constraint* (`QueryException`) pada `CategoryController::destroy()` saat menghapus kategori yang masih digunakan peralatan, lengkap dengan pencatatan log via `report($e)`.
   - Halaman **404 Kustom** (`resources/views/errors/404.blade.php`) saat mengakses ID peralatan yang tidak ditemukan.
4. **Seeder Idempotent**
   - `EquipmentSeeder` menyediakan 3 kategori dan 15 data peralatan (`LAB-001` hingga `LAB-015`) menggunakan `firstOrCreate()` dan `updateOrCreate()` untuk pengujian pagination.

---

## Struktur File Utama

- `database/seeders/EquipmentSeeder.php` — Seeder 15 data peralatan dan 3 kategori.
- `app/Http/Requests/StoreEquipmentRequest.php` — Validasi tambah data peralatan.
- `app/Http/Requests/UpdateEquipmentRequest.php` — Validasi ubah data peralatan dengan `ignore($equipmentId)`.
- `app/Http/Controllers/EquipmentController.php` — Logika CRUD, search, filter, dan pagination peralatan.
- `app/Http/Controllers/CategoryController.php` — Daftar kategori dan penanganan `QueryException` saat hapus kategori.
- `app/Providers/AppServiceProvider.php` — Konfigurasi pagination Bootstrap 5.
- `routes/web.php` — Definisi *resource route* untuk `equipments` dan `categories`.
- `resources/views/layouts/app.blade.php` — Layout utama Bootstrap 5 dengan *flash message* (`success` / `error`).
- `resources/views/equipments/` — Tampilan `index.blade.php`, `_form.blade.php`, `create.blade.php`, dan `edit.blade.php`.
- `resources/views/categories/index.blade.php` — Tampilan daftar kategori untuk pengujian relasi *foreign key*.
- `resources/views/errors/404.blade.php` — Halaman error 404 kustom.

---

## Sytem Requirements

Pastikan perangkat lunak tersebut telah terpasang sebelum menjalankan aplikasi:

1. **PHP** (sesuai lingkungan praktikum kelas, disarankan PHP 8.2+ / 8.3+ melalui [XAMPP](https://www.apachefriends.org/download.html))
2. **Composer 2.x** — [Unduh Composer](https://getcomposer.org/download/)
3. **Git** — [Unduh Git](https://git-scm.com/downloads)
4. **Visual Studio Code** (opsional sebagai editor) — [Unduh VS Code](https://code.visualstudio.com/)

---

## Cara Instalasi dan Menjalankan Proyek

1. **Clone repositori ini:**
   ```bash
   git clone https://github.com/Abraham4517/PBO_M10_VSFPEH
   cd pbo-laravel
   ```

2. **Instal dependensi PHP melalui Composer:**
   ```bash
   composer install
   ```

3. **Buat dan Konfigurasi File `.env`**

Salin file `.env.example` menjadi `.env`:
- **PowerShell (Windows):**
  ```powershell
  Copy-Item .env.example .env
  ```
- **CMD (Windows):**
  ```cmd
  copy .env.example .env
  ```
- **Git Bash / Linux / macOS:**
  ```bash
  cp .env.example .env
  ```

Buka file `.env` yang baru dibuat, lalu sesuaikan pengaturan aplikasi, *session*, dan koneksi database MySQL berikut:
```env
APP_DEBUG=true
SESSION_DRIVER=file

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=pbo_perlengkapan
DB_USERNAME=root
DB_PASSWORD=
```

4. **Generate Application Key**

Buat kunci enkripsi aplikasi Laravel:
```bash
php artisan key:generate
```

5. **Jalankan Migrasi & Seeder Database**

Buat struktur tabel `categories` dan `equipments` ke dalam database:
```bash
php artisan migrate
```

Pastikan seluruh migrasi berstatus **`Ran`**:
```bash
php artisan migrate:status
```

Isi database dengan 3 kategori dan 15 data contoh peralatan (`LAB-001` s.d. `LAB-015`) agar fitur *search*, *filter*, dan *pagination* siap diuji:
```bash
php artisan db:seed --class=EquipmentSeeder
```

6. **Bersihkan Cache & Verifikasi Route (Opsional)**

Pastikan konfigurasi dan daftar *route* terbaru terbaca tanpa kendala:
```bash
php artisan optimize:clear
php artisan route:list --path=equipments
```

7. **Jalankan Server**
Nyalakan server lokal Laravel:
```bash
php artisan serve
```
---
