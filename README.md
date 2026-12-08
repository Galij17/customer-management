# Customer Management System (REST API & Web Admin)

Aplikasi manajemen data pelanggan berbasis **Laravel** dan **MySQL** dengan arsitektur *decoupled*: backend menyediakan **REST API**, dan halaman web admin mengonsumsi endpoint API secara asinkron menggunakan JavaScript `fetch()`.

## Fitur Utama

* **REST API & Validasi:** CRUD lengkap dengan *Form Request* (validasi email *unique* termasuk pengecualian saat *update*), *API Resource*, dan *pagination*.
* **Web Admin Interaktif:** Tabel dengan *live search*, filter status alamat, pengurutan kolom (*sorting*), modal detail pelanggan, *inline editing* (klik dua kali pada sel), serta hapus massal (*bulk delete*).

## Cara Instalasi

1. **Clone repository & masuk ke folder proyek**
   ```bash
   git clone [https://github.com/Galij17/](https://github.com/Galij17/)<nama-repo>.git
   cd <nama-repo>
   ```

2. **Install dependency & konfigurasi environment**
   ```bash
   composer install
   cp .env.example .env
   php artisan key:generate
   ```
   Atur kredensial database MySQL (`DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`) di file `.env`.

3. **Jalankan migrasi & seeder (25 data dummy)**
   ```bash
   php artisan migrate --seed
   ```

4. **Jalankan server lokal**
   ```bash
   php artisan serve
   ```
   Akses halaman admin melalui `http://127.0.0.1:8000/customers`.

## Daftar Endpoint API

| Method | Endpoint | Keterangan |
| :--- | :--- | :--- |
| `GET` | `/api/customers` | List customer (*pagination*, *search*, *filter*, *sort*) |
| `POST` | `/api/customers` | Tambah customer baru |
| `GET` | `/api/customers/{id}` | Detail satu customer |
| `PUT` | `/api/customers/{id}` | Update data customer |
| `DELETE` | `/api/customers/{id}` | Hapus customer |