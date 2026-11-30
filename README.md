# Garuda-Hub (Laravel MVC & Eloquent Refactor)

**Garuda-Hub** adalah platform startup lelang proyek IT untuk mahasiswa, di mana Klien dapat memasang proyek IT, Developer dapat mengajukan penawaran (*bidding*), dan Klien dapat memilih penawaran pemenang untuk menutup proyek.

Repositori ini merupakan hasil perancangan ulang (*refactoring*) dari kode warisan PHP Native menjadi arsitektur modern **MVC (Model-View-Controller)** menggunakan framework **Laravel** dan **Eloquent ORM** dengan skema database relasional yang terjaga integritasnya.

---

## 🏛️ Arsitektur Database (Relational Schema & ERD)

Sistem menggunakan skema relasional dengan *Foreign Key*, *Constraint*, dan *Index* untuk menjaga integritas data:

```
[ users ] 1 ──────────── < owns > ──────────── 0..* [ projects ]
   (id)                                              (client_id)
     │                                                    │
     │ 1                                                  │ 1
     │                                                    │
 < places >                                           < receives >
     │                                                    │
     │ 0..*                                               │ 0..*
     └────────────────── [ bids ] ────────────────────────┘
                    (developer_id, project_id)
```

### Relasi Antar Tabel:
1. **`users` 1 ─── N `projects`**
   - Foreign key: `projects.client_id` mereferensikan `users.id` (`ON DELETE CASCADE`).
   - Satu pengguna dengan peran `klien` dapat memiliki banyak proyek.
2. **`users` 1 ─── N `bids`**
   - Foreign key: `bids.developer_id` mereferensikan `users.id` (`ON DELETE CASCADE`).
   - Satu pengguna dengan peran `developer` dapat mengajukan banyak penawaran.
3. **`projects` 1 ─── N `bids`**
   - Foreign key: `bids.project_id` mereferensikan `projects.id` (`ON DELETE CASCADE`).
   - Satu proyek dapat menerima banyak penawaran dari berbagai developer.
4. **Unique Constraint:**
   - `$table->unique(['project_id', 'developer_id'])`: Satu developer hanya diperbolehkan mengajukan maksimal 1 penawaran per proyek.

---

## 🚀 Implementasi Arsitektur MVC & Eloquent ORM

- **Model & Relasi Eloquent:**
  - `User`: `hasMany(Project::class, 'client_id')`, `hasMany(Bid::class, 'developer_id')`.
  - `Project`: `belongsTo(User::class, 'client_id')`, `hasMany(Bid::class)`, `hasOne(Bid::class)->where('is_winner', true)`.
  - `Bid`: `belongsTo(Project::class)`, `belongsTo(User::class, 'developer_id')`.
- **Controllers:**
  - `AuthController`: Manajemen registrasi, autentikasi sesi, dan logout.
  - `ProjectController`: CRUD proyek, pencarian (*search filter*), dan validasi budget serta tanggal lelang.
  - `BidController`: Pengajuan penawaran oleh developer dan pemilihan pemenang oleh pemilik proyek dengan transaksi database (`DB::transaction`).
  - `DashboardController`: Tampilan dasbor terpisah berbasis peran pengguna.
  - `AdminController`: Panel manajemen pengguna, perubahan role, dan penghapusan entitas.
- **Views (Blade):**
  - Tampilan responsif dan modular berbasis layout `resources/views/layouts/app.blade.php`.

---

## 💻 Panduan Instalasi & Menjalankan di Lokal

### 1. Kebutuhan Sistem
- PHP >= 8.2 (dengan ekstensi `pdo_mysql`, `mbstring`, `openssl`)
- Composer
- MySQL / MariaDB (misal via Laragon atau XAMPP)

### 2. Langkah Pemasangan
1. Buka terminal dan masuk ke direktori proyek:
   ```bash
   cd E:\laragon\www\Saya_sendiri
   ```
2. Pastikan file `.env` sudah terkonfigurasi untuk database MySQL:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=garuda_hub
   DB_USERNAME=root
   DB_PASSWORD=
   ```
3. Buat database `garuda_hub` di MySQL jika belum ada:
   ```sql
   CREATE DATABASE IF NOT EXISTS garuda_hub;
   ```
4. Jalankan migrasi dan seeder untuk memuat data awal:
   ```bash
   php artisan migrate:fresh --seed
   ```
5. Jalankan server lokal:
   ```bash
   php artisan serve
   ```
6. Buka aplikasi di peramban: `http://localhost:8000` (atau `http://Saya_sendiri.test` pada Laragon).

---

## 🔑 Akun Demo (Seeder)

Seluruh password default untuk akun seeder adalah: **`password123`**

| Peran | Nama | Email | Keterangan |
| --- | --- | --- | --- |
| **Admin** | Admin Garuda | `admin@example.com` | Akses panel admin kelola pengguna & proyek |
| **Klien** | Budi Santoso | `budi@example.com` | Pemilik Proyek Batik Online & Kasir Android |
| **Klien** | Siti Rahayu | `siti@example.com` | Pemilik Proyek Desain & Dashboard |
| **Klien** | Agus Wijaya | `agus@example.com` | Pemilik Proyek Chatbot & Absensi |
| **Developer** | Dewi Lestari | `dewi@example.com` | Penawar proyek |
| **Developer** | Eko Prasetyo | `eko@example.com` | Pemenang lelang proyek Desain & Migrasi DB |
| **Developer** | Fitri Handayani | `fitri@example.com` | Penawar proyek |
| **Developer** | Gilang Ramadhan | `gilang@example.com` | Pemenang lelang proyek Absensi Sekolah |

---

## 📜 Histori Git Commit (Syarat Sah Pengumpulan)

Proyek ini dikerjakan dengan menerapkan kaidah *Version Control System (Git)* yang bertahap dan terstruktur pada branch `Saya_sendiri`:
1. `chore: initialize laravel framework structure and dependencies`
2. `feat: create database migrations for users, projects, and bids with foreign keys`
3. `feat: implement eloquent models with relational methods and business logic`
4. `feat: implement database seeders for users, projects, and sample bids`
5. `feat: implement authentication, project, bid, and dashboard MVC controllers`
6. `feat: build blade views for projects, auction bidding, dashboard, and admin`
7. `docs: update documentation with erd diagram, architecture, and setup instructions`
