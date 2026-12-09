# Dokumentasi RPL — Smart Hotspot Management System

> Dokumentasi ini membahas sisi **Rekayasa Perangkat Lunak (RPL)** dari aplikasi Smart Hotspot. Konfigurasi perangkat, topologi, dan praktik administrasi jaringan tidak dibahas karena termasuk lingkup TKJ.

## 1. Gambaran Umum

Smart Hotspot Management System adalah aplikasi web berbasis Laravel yang menyediakan antarmuka administrator untuk melihat informasi router MikroTik, memantau sesi hotspot aktif, serta mengelola akun pengguna hotspot melalui RouterOS API.

Aplikasi bertindak sebagai penghubung antara administrator dan router. Data akun hotspot dan sesi aktif dibaca atau dikelola melalui API MikroTik, sedangkan autentikasi administrator menggunakan sistem autentikasi Laravel.

### Tujuan pengembangan

- Menyediakan dashboard terpusat untuk administrator.
- Mempermudah pengelolaan akun pengguna hotspot.
- Menampilkan status dan ringkasan sumber daya router.
- Mengurangi kebutuhan menjalankan perintah pengelolaan akun secara langsung dari terminal router.

### Batasan sistem

- Aplikasi berfokus pada dashboard administrator.
- Pengelolaan akun hotspot bergantung pada RouterOS API dan konektivitas ke router.
- Aplikasi tidak menyediakan portal login/captive portal untuk pengguna Wi-Fi.
- Data akun hotspot dan sesi aktif berasal dari MikroTik, bukan disimpan sebagai data hotspot lokal di database Laravel.
- Pengaturan router, topologi, dan deployment jaringan berada di luar cakupan dokumentasi RPL ini.

## 2. Teknologi yang Digunakan

| Komponen | Teknologi | Peran |
| --- | --- | --- |
| Bahasa backend | PHP 8.3+ | Menjalankan logika aplikasi |
| Framework backend | Laravel 13 | Routing, controller, autentikasi, validasi, dan konfigurasi |
| Integrasi router | evilfreelancer/routeros-api-php | Komunikasi aplikasi dengan RouterOS API |
| Template | Blade | Menyusun halaman login dan dashboard |
| Interaktivitas UI | Alpine.js | Mengelola tab, modal, pencarian, dan pembaruan tampilan |
| Styling | Tailwind CSS | Membuat tampilan responsif |
| Build tooling | Vite | Menjalankan proses build aset frontend |
| Database aplikasi | SQLite (konfigurasi bawaan) | Menyimpan data autentikasi administrator Laravel |

## 3. Analisis Kebutuhan Sistem

### 3.1 Aktor

| Aktor | Hak akses |
| --- | --- |
| Administrator | Login/logout, melihat dashboard, memantau router, mengelola akun hotspot, dan memutus sesi aktif |

Tidak terdapat peran pengguna hotspot di dalam aplikasi web ini. Pengguna hotspot menggunakan akun yang dikelola pada MikroTik.

### 3.2 Kebutuhan fungsional

1. Sistem menyediakan halaman login administrator.
2. Sistem memvalidasi email dan password administrator.
3. Sistem membatasi halaman admin untuk pengguna yang sudah terautentikasi.
4. Sistem menampilkan status koneksi router.
5. Sistem menampilkan informasi perangkat, CPU, memori, dan uptime router.
6. Sistem menampilkan daftar akun dan profil hotspot.
7. Sistem menyediakan pencarian akun berdasarkan username atau profil.
8. Sistem menyediakan penambahan akun hotspot.
9. Sistem menyediakan perubahan password, profil, dan batas uptime akun.
10. Sistem menyediakan penghapusan akun hotspot.
11. Sistem menampilkan sesi hotspot yang sedang aktif.
12. Sistem menyediakan pencarian sesi berdasarkan username, alamat IP, atau MAC address.
13. Sistem menyediakan tindakan untuk memutus sesi aktif.
14. Sistem menyediakan ekspor daftar akun dan sesi aktif ke CSV.
15. Sistem memperbarui data dashboard secara berkala melalui endpoint live-data.

### 3.3 Kebutuhan nonfungsional

- Antarmuka dapat digunakan pada desktop maupun perangkat mobile.
- Password administrator tidak disimpan sebagai teks biasa; model User menggunakan cast hashed.
- Kredensial RouterOS disimpan melalui environment server, bukan ditampilkan di halaman pengaturan.
- Rute pengelolaan admin dilindungi middleware autentikasi.
- Input pembuatan akun divalidasi sebelum diteruskan ke layanan MikroTik.
- Kegagalan koneksi API ditangani agar aplikasi dapat menampilkan status tidak terhubung.

## 4. Perancangan Sistem

### 4.1 Arsitektur aplikasi

Aplikasi menggunakan pola sederhana berbasis Laravel MVC dengan service khusus untuk komunikasi ke MikroTik.

```mermaid
flowchart TD
    A[Administrator] --> B[Browser]
    B --> C[Laravel Routes]
    C --> D[Auth Middleware]
    D --> E[Controller]
    E --> F[MikrotikService]
    F --> G[RouterOS API]
    G --> H[MikroTik Router]
    E --> I[(Database Laravel)]
    F --> E
    E --> B
```

Keterangan:
- **Browser** menampilkan halaman Blade dan menjalankan interaksi frontend.
- **Routes** menentukan URL dan controller yang menangani permintaan.
- **Auth Middleware** membatasi akses ke halaman administrator.
- **Controller** memproses permintaan, validasi, dan respons.
- **MikrotikService** memusatkan komunikasi dengan RouterOS API.
- **Database Laravel** digunakan untuk data autentikasi administrator.
- **MikroTik** menjadi sumber data akun hotspot, profil, sesi aktif, dan informasi router.

### 4.2 Alur autentikasi

1. Administrator membuka halaman utama.
2. Laravel menampilkan halaman login.
3. Administrator mengirim email dan password.
4. AuthController memvalidasi input dan memeriksa kredensial melalui Laravel Auth.
5. Jika benar, session diregenerasi dan administrator diarahkan ke dashboard.
6. Jika salah, sistem menampilkan pesan kesalahan.
7. Saat logout, autentikasi diakhiri, session diinvalidasi, dan token CSRF diregenerasi.

### 4.3 Alur pengambilan data dashboard

1. Administrator membuka dashboard setelah login.
2. HotspotController meminta status koneksi, informasi resource router, daftar akun, profil, dan sesi aktif melalui MikrotikService.
3. MikrotikService menjalankan permintaan RouterOS API.
4. Data yang diterima dikirim ke view dashboard.
5. Frontend meminta endpoint `/admin/live-data` secara berkala setiap 5 detik.
6. Tampilan diperbarui berdasarkan respons JSON. Jika permintaan gagal, status koneksi pada tampilan diubah menjadi tidak terhubung.

### 4.4 Alur pengelolaan akun hotspot

- **Tambah:** administrator mengisi username, password, profile, dan batas uptime. Controller memvalidasi input lalu memanggil service untuk menambahkan akun ke MikroTik.
- **Ubah:** administrator memilih akun dan mengirim perubahan password (opsional), profile, serta batas uptime.
- **Hapus:** controller meneruskan ID akun ke service untuk menghapus akun pada MikroTik.
- **Putus sesi:** controller meneruskan ID sesi aktif ke service untuk menghapus sesi tersebut dari daftar sesi aktif MikroTik.

## 5. Perancangan Data

### 5.1 Database aplikasi Laravel

Berdasarkan model User dan seeder yang tersedia, aplikasi menggunakan tabel autentikasi Laravel untuk akun administrator. Model User memiliki atribut yang dapat diisi yaitu `name`, `email`, dan `password`. Password menggunakan cast `hashed`.

Seeder membuat atau memperbarui akun administrator awal:
- Email: `admin@hotspot.local`
- Password awal: `admin123`

Ganti password awal sebelum aplikasi digunakan bersama atau dipasang di lingkungan produksi.

### 5.2 Data yang berasal dari MikroTik

Data berikut diambil melalui RouterOS API dan bukan merupakan tabel data hotspot lokal yang dikelola oleh aplikasi:

| Data | Sumber |
| --- | --- |
| Akun hotspot | `/ip/hotspot/user/print` |
| Profil hotspot | `/ip/hotspot/user/profile/print` |
| Sesi aktif | `/ip/hotspot/active/print` |
| Informasi resource router | `/system/resource/print` |

## 6. Implementasi

### 6.1 Struktur file utama

```text
app/
├── Http/
│   └── Controllers/
│       ├── AuthController.php
│       └── HotspotController.php
└── Services/
    └── MikrotikService.php

config/
└── mikrotik.php

resources/
└── views/
    ├── admin/
    │   └── dashboard.blade.php
    └── auth/
        └── login.blade.php

routes/
└── web.php

database/
└── seeders/
    └── DatabaseSeeder.php
```

### 6.2 Tanggung jawab file

| File | Tanggung jawab |
| --- | --- |
| `AuthController.php` | Menampilkan login, memproses login, dan logout |
| `HotspotController.php` | Menyiapkan data dashboard dan menangani operasi akun/sesi hotspot |
| `MikrotikService.php` | Membuat koneksi dan menjalankan query RouterOS API |
| `config/mikrotik.php` | Membaca konfigurasi koneksi MikroTik dari environment |
| `routes/web.php` | Mendefinisikan URL aplikasi dan middleware |
| `dashboard.blade.php` | Menampilkan dashboard dan interaksi frontend |
| `login.blade.php` | Menampilkan formulir login administrator |
| `DatabaseSeeder.php` | Menyiapkan akun administrator awal |

### 6.3 Konfigurasi environment

Tambahkan konfigurasi berikut pada file `.env` lokal/server:

```env
MIKROTIK_HOST=192.168.88.1
MIKROTIK_PORT=8728
MIKROTIK_USERNAME=admin
MIKROTIK_PASSWORD=
```

Sesuaikan nilainya dengan konfigurasi RouterOS API yang digunakan. Jangan memasukkan password asli ke repository atau membagikan file `.env`.

### 6.4 Daftar route

| Method | URL | Fungsi |
| --- | --- | --- |
| GET | `/` | Menampilkan halaman login |
| POST | `/login` | Memproses login |
| POST | `/logout` | Mengakhiri sesi login |
| GET | `/admin/dashboard` | Menampilkan dashboard |
| GET | `/admin/live-data` | Mengambil data dashboard dalam format JSON |
| POST | `/admin/users` | Menambahkan akun hotspot |
| PUT | `/admin/users/{id}` | Memperbarui akun hotspot |
| DELETE | `/admin/users/{id}` | Menghapus akun hotspot |
| DELETE | `/admin/active/{id}` | Memutus sesi hotspot aktif |

Seluruh route dengan prefix `/admin` berada di dalam middleware `auth`.

## 7. Rencana Pengujian Aplikasi

Tabel berikut merupakan skenario pengujian yang dapat digunakan saat melakukan pengujian aplikasi. Status hasil perlu diisi berdasarkan pengujian langsung pada lingkungan yang memiliki konfigurasi router dan database yang sesuai.

| No. | Skenario | Hasil yang diharapkan | Hasil aktual |
| --- | --- | --- | --- |
| 1 | Login dengan kredensial benar | Administrator diarahkan ke dashboard | Belum diisi |
| 2 | Login dengan kredensial salah | Sistem menampilkan pesan kesalahan | Belum diisi |
| 3 | Membuka route admin tanpa login | Sistem meminta autentikasi | Belum diisi |
| 4 | Router API dapat dijangkau | Status router ditampilkan terhubung | Belum diisi |
| 5 | Router API tidak dapat dijangkau | Status router ditampilkan terputus | Belum diisi |
| 6 | Menambahkan akun hotspot dengan input valid | Akun dikirim ke MikroTik | Belum diisi |
| 7 | Mengirim form tambah akun dengan input tidak valid | Validasi menolak input | Belum diisi |
| 8 | Memperbarui akun hotspot | Data akun pada MikroTik diperbarui | Belum diisi |
| 9 | Menghapus akun hotspot | Akun dihapus dari MikroTik | Belum diisi |
| 10 | Memutus sesi aktif | Sesi yang dipilih diputus dari MikroTik | Belum diisi |
| 11 | Memperbarui data dashboard | Data ditampilkan ulang dari endpoint live-data | Belum diisi |
| 12 | Mengekspor akun atau sesi aktif | Browser menghasilkan file CSV | Belum diisi |

**Catatan:** dokumentasi kode tidak membuktikan bahwa semua skenario di atas sudah berhasil dijalankan. Isi kolom hasil aktual setelah pengujian.

## 8. Instalasi dan Menjalankan Aplikasi

Persyaratan: PHP 8.3 atau lebih baru, Composer, Node.js, npm, dan akses ke repository.

1. Clone repository:
   ```bash
   git clone https://github.com/hafzhhabdillah/project-smart-hotspot.git
   cd project-smart-hotspot
   ```
2. Pasang dependency backend:
   ```bash
   composer install
   ```
3. Salin environment:
   ```powershell
   Copy-Item .env.example .env
   ```
   Pada Linux/macOS gunakan `cp .env.example .env`.
4. Buat application key:
   ```bash
   php artisan key:generate
   ```
5. Siapkan database SQLite jika belum tersedia:
   ```powershell
   New-Item -ItemType File -Force database/database.sqlite
   ```
6. Jalankan migration dan seeder:
   ```bash
   php artisan migrate --seed
   ```
7. Pasang dependency frontend dan build:
   ```bash
   npm install
   npm run build
   ```
8. Atur variabel MikroTik pada `.env`, lalu bersihkan cache konfigurasi:
   ```bash
   php artisan config:clear
   php artisan optimize:clear
   ```
9. Jalankan aplikasi:
   ```bash
   php artisan serve
   ```
10. Buka `http://127.0.0.1:8000` di browser.

## 9. Pengembangan Selanjutnya

Beberapa hal yang dapat dipertimbangkan untuk pengembangan berikutnya:

- Menambahkan automated test untuk controller dan service dengan mock RouterOS API.
- Memperkuat validasi input perubahan akun.
- Menambahkan pencatatan aktivitas administrator.
- Mengelola hak akses API dengan prinsip least privilege.
- Menambahkan penanganan error yang konsisten dan logging tanpa membocorkan kredensial.
- Menambahkan dokumentasi deployment dan backup konfigurasi aplikasi.

## 10. Penutup

Dokumentasi ini menjelaskan rancangan dan implementasi aplikasi Smart Hotspot dari sisi RPL, mulai dari kebutuhan sistem, arsitektur, alur autentikasi, integrasi service, pengelolaan data, route, hingga rencana pengujian. Pengujian akhir tetap perlu dilakukan pada lingkungan aplikasi dan router yang sebenarnya.

---

**Repository:** [hafzhhabdillah/project-smart-hotspot](https://github.com/hafzhhabdillah/project-smart-hotspot)
