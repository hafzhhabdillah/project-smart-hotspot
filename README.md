# Smart Hotspot Management System

Sistem manajemen jaringan Wi-Fi Hotspot berbasis web yang dikembangkan sebagai proyek kolaborasi lintas kompetensi antara **RPL (Rekayasa Perangkat Lunak)** dan **TKJ (Teknik Komputer dan Jaringan)**. Aplikasi ini menghubungkan panel administrator berbasis Laravel secara langsung dengan router MikroTik menggunakan protokol RouterOS API untuk pemantauan sesi, manajemen akun, dan pengaturan durasi akses secara *real-time*.

---

## Arsitektur & Alur Kerja Sistem

1. **Administrator (RPL):** Mengakses dashboard web Laravel untuk membuat, mengubah, menghapus akun hotspot, atau memutus sesi pengguna aktif. Perintah dikirim melalui `MikrotikService` menggunakan TCP socket (port `8728`) menuju RouterBoard MikroTik.
2. **Router & Jaringan (TKJ):** MikroTik RB941-2nD-TC menyimpan data akun pada menu `/ip/hotspot/user` dan mengelola autentikasi jaringan lokal. Server Debian + Nginx bertindak sebagai web host aplikasi Laravel yang dapat diakses melalui jaringan lokal maupun publik menggunakan Cloudflare Tunnel.
3. **Pengguna / Klien Wi-Fi:** Saat perangkat klien terhubung ke SSID Hotspot, MikroTik mengarahkan (*redirect*) browser klien ke halaman *captive portal* (`login.html`). Setelah autentikasi berhasil, klien diarahkan ke halaman informasi sesi (`status.html`).

---

## Fitur Utama

### 1. Panel Administrator (Web Laravel — Bagian RPL)
* **Autentikasi Terpisah:** Halaman login khusus administrator (`/`) yang terisolasi dari pengguna hotspot dan dilindungi *middleware* `auth`.
* **Monitoring Real-Time (Auto-Polling):** Memperbarui statistik beban CPU router, *uptime* perangkat, jumlah sesi aktif, serta pemakaian *bandwidth* (Upload/Download) setiap 5 detik tanpa memuat ulang halaman (*reload*).
* **Manajemen Akun Hotspot (CRUD):**
  * **Create:** Membuat akun pengguna baru lengkap dengan pilihan profil bandwidth dan batas durasi (`limit-uptime`).
  * **Read & Search:** Menampilkan seluruh akun terdaftar di MikroTik dengan fitur pencarian instan berdasarkan username atau alamat IP.
  * **Update:** Mengubah password, profil paket, maupun batas durasi penggunaan akun yang sudah ada.
  * **Delete:** Menghapus akun pengguna secara permanen dari MikroTik.
* **Pemutusan Sesi Instan (Kick User):** Memutus koneksi pengguna yang sedang aktif pada tabel `/ip/hotspot/active` dengan satu klik.
* **Penanganan Error API:** Dilengkapi validasi koneksi dan blok `try-catch` agar aplikasi tetap stabil meskipun koneksi ke MikroTik sedang terputus.

### 2. Halaman Pengguna / Captive Portal (MikroTik — Bagian TKJ)
* **Halaman Login (`login.html`):** Antarmuka login responsif dengan variabel native MikroTik (`$(link-login-only)`, `$(username)`, `$(error)`, `$(ip)`, `$(mac)`).
* **Halaman Status (`status.html`):** Halaman informasi koneksi aktif yang menyegarkan data otomatis setiap 15 detik (`meta refresh`), menampilkan sisa waktu akses (`$(session-time-left)`), total kuota terpakai, dan tombol *logout* (`$(link-logout)`).

---

## Pembagian Tugas Kolaborasi

| Kompetensi | Ruang Lingkup Pekerjaan |
| :--- | :--- |
| **RPL** | Pengembangan aplikasi backend & frontend Laravel, integrasi library RouterOS API, perancangan UI/UX dashboard admin, serta pembuatan template HTML *captive portal*. |
| **TKJ** | Perancangan topologi jaringan, konfigurasi MikroTik RB941-2nD-TC (Hotspot Server, User Profile, API Service), setup server Debian + Nginx, konfigurasi Cloudflare Tunnel, serta unggah file portal ke router. |
---

## Teknologi & Spesifikasi

* **Framework Backend:** Laravel 11 / 12 (PHP 8.2 / 8.3)
* **Frontend & Styling:** Blade Template, Tailwind CSS (CDN), Alpine.js v3
* **Library MikroTik API:** `evilfreelancer/routeros-api-php`
* **Database Aplikasi:** SQLite / MySQL (untuk autentikasi admin)
* **Perangkat Jaringan:** MikroTik RB941-2nD-TC (RouterOS)
* **Web Server & Tunneling:** Debian Linux, Nginx, Cloudflare Tunnel

---

## Struktur Direktori Penting

```text
project-smart-hotspot/
├── app/
│   ├── Http/Controllers/
│   │   ├── AuthController.php        # Logika login & logout administrator
│   │   └── HotspotController.php     # Kontroler utama dashboard, CRUD user, & kick sesi
│   └── Services/
│       └── MikrotikService.php       # Wrapper komunikasi socket ke MikroTik API
├── database/
│   └── seeders/
│       └── DatabaseSeeder.php        # Seeder akun administrator default
├── resources/views/
│   ├── admin/
│   │   └── dashboard.blade.php       # Antarmuka utama monitoring & manajemen hotspot
│   └── auth/
│       └── login.blade.php           # Halaman login administrator
├── routes/
│   └── web.php                       # Definisi rute publik, autentikasi, dan admin
└── .env                              # Konfigurasi database & kredensial API MikroTik
