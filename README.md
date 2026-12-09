# Smart Hotspot Management System

Aplikasi web untuk membantu administrator mengelola akun dan memantau jaringan Wi-Fi Hotspot melalui **MikroTik RouterOS API**. Dibangun menggunakan Laravel dengan dashboard responsif untuk melihat kondisi router, mengelola pengguna hotspot, dan memantau sesi yang sedang aktif.

> Proyek kolaborasi RPL (Rekayasa Perangkat Lunak) dan TKJ (Teknik Komputer dan Jaringan).

## Fitur

### Dashboard administrator
- Login dan logout khusus administrator.
- Ringkasan jumlah akun hotspot dan sesi aktif.
- Monitoring status koneksi, CPU, penggunaan memori, uptime, dan informasi perangkat MikroTik.
- Pembaruan data dashboard otomatis setiap 5 detik.
- Pencarian akun dan sesi aktif.
- Ekspor data akun dan sesi aktif ke CSV.

### Manajemen pengguna hotspot
- Menampilkan akun dan profil hotspot dari MikroTik.
- Menambahkan akun dengan username, password, profil, dan batas durasi (*uptime limit*).
- Mengubah password, profil, dan batas durasi akun.
- Menghapus akun hotspot.
- Memutus sesi pengguna yang sedang aktif (*disconnect/kick session*).

### Integrasi MikroTik
- Komunikasi dengan router melalui RouterOS API.
- Pemeriksaan koneksi sebelum operasi manajemen.
- Penanganan kegagalan koneksi agar dashboard tetap dapat menampilkan status router.

## Teknologi

| Bagian | Teknologi |
| --- | --- |
| Backend | PHP 8.3, Laravel 13 |
| Router integration | `evilfreelancer/routeros-api-php` |
| Frontend | Blade, Tailwind CSS (CDN), Alpine.js |
| Build tooling | Vite, Tailwind CSS 4 |
| Database | SQLite (default Laravel; dapat dikonfigurasi ke database lain yang didukung Laravel) |
| Network device | MikroTik RouterOS |

## Persyaratan

Pastikan perangkat pengembangan/server memiliki:
- PHP **8.3 atau lebih baru**.
- Composer.
- Node.js dan npm.
- Router MikroTik yang dapat dijangkau dari server aplikasi.
- RouterOS API aktif dan akun API dengan hak akses yang diperlukan.

## Instalasi lokal

1. Clone repository dan masuk ke folder proyek:

   ```bash
   git clone https://github.com/hafzhhabdillah/project-smart-hotspot.git
   cd project-smart-hotspot
   ```

2. Install dependency PHP:

   ```bash
   composer install
   ```

3. Salin file environment:

   **Windows PowerShell**
   ```powershell
   Copy-Item .env.example .env
   ```

   **Linux / macOS**
   ```bash
   cp .env.example .env
   ```

4. Buat application key:

   ```bash
   php artisan key:generate
   ```

5. Siapkan database. Konfigurasi bawaan menggunakan SQLite. Buat file database jika belum tersedia:

   **Windows PowerShell**
   ```powershell
   New-Item -ItemType File -Force database/database.sqlite
   ```

   **Linux / macOS**
   ```bash
   touch database/database.sqlite
   ```

6. Jalankan migration dan seeder administrator:

   ```bash
   php artisan migrate --seed
   ```

7. Install dependency frontend dan build:

   ```bash
   npm install
   npm run build
   ```

8. Jalankan server pengembangan:

   ```bash
   php artisan serve
   ```

9. Buka alamat berikut di browser:

   ```text
   http://127.0.0.1:8000
   ```

## Konfigurasi MikroTik

Atur nilai berikut di file **`.env`** sesuai alamat router dan akun API milikmu:

```env
MIKROTIK_HOST=192.168.88.1
MIKROTIK_PORT=8729
MIKROTIK_USERNAME=admin
MIKROTIK_PASSWORD=
```

Keterangan:
- `MIKROTIK_HOST`: IP address atau hostname router yang dapat dijangkau server Laravel.
- `MIKROTIK_PORT`: port layanan RouterOS API.
- `MIKROTIK_USERNAME` dan `MIKROTIK_PASSWORD`: kredensial akun API MikroTik.

Setelah mengubah konfigurasi, bersihkan cache konfigurasi Laravel:

```bash
php artisan config:clear
php artisan optimize:clear
```

Pastikan layanan API pada MikroTik aktif dan koneksi jaringan dari server ke router diizinkan. Gunakan akun API khusus dengan hak akses minimum yang diperlukan; jangan membuka akses API ke jaringan publik.

> **Penting:** Jangan memasukkan password asli ke `.env.example` atau mengunggah file `.env` ke GitHub. Simpan kredensial hanya di environment lokal/server.

## Akun administrator awal

Seeder proyek membuat akun administrator berikut:

| Field | Nilai awal |
| --- | --- |
| Email | `admin@hotspot.local` |
| Password | `admin123` |

**Segera ganti password awal sebelum aplikasi digunakan di lingkungan bersama atau produksi.** Jangan gunakan kredensial bawaan untuk server publik.

## Rute aplikasi

| Method | URL | Keterangan |
| --- | --- | --- |
| GET | `/` | Halaman login administrator |
| POST | `/login` | Proses login |
| POST | `/logout` | Logout |
| GET | `/admin/dashboard` | Dashboard administrator |
| GET | `/admin/live-data` | Data monitoring untuk dashboard |
| POST | `/admin/users` | Membuat akun hotspot |
| PUT | `/admin/users/{id}` | Memperbarui akun hotspot |
| DELETE | `/admin/users/{id}` | Menghapus akun hotspot |
| DELETE | `/admin/active/{id}` | Memutus sesi aktif |

Rute admin dilindungi middleware autentikasi.

## Struktur direktori utama

```text
project-smart-hotspot/
├── app/
│   ├── Http/Controllers/
│   │   ├── AuthController.php
│   │   └── HotspotController.php
│   └── Services/
│       └── MikrotikService.php
├── config/
│   └── mikrotik.php
├── database/
│   └── seeders/
│       └── DatabaseSeeder.php
├── resources/
│   └── views/
│       ├── admin/
│       │   └── dashboard.blade.php
│       └── auth/
│           └── login.blade.php
├── routes/
│   └── web.php
├── .env.example
└── composer.json
```

## Catatan cakupan proyek

Repository ini berisi aplikasi dashboard administrator Laravel dan integrasi RouterOS API. Konfigurasi router, topologi jaringan, deployment server, Cloudflare Tunnel, serta file captive portal seperti `login.html` dan `status.html` merupakan pekerjaan/infrastruktur terpisah dan tidak termasuk dalam source code aplikasi ini.

## Kontribusi

Saran, laporan bug, dan pengembangan fitur sangat terbuka. Silakan buat *issue* atau *pull request* melalui repository GitHub.

---

Dikembangkan sebagai proyek pembelajaran dan kolaborasi **RPL × TKJ**.
