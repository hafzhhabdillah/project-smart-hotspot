# Smart Hotspot Management System

Sistem manajemen jaringan Wi-Fi Hotspot berbasis web yang dibangun sebagai proyek kolaborasi lintas kompetensi antara **RPL (Rekayasa Perangkat Lunak)** dan **TKJ (Teknik Komputer dan Jaringan)**. Aplikasi ini menghubungkan panel administrator berbasis Laravel langsung dengan router MikroTik melalui RouterOS API.

---

## Fitur Utama

### Panel Administrator (Web Laravel — RPL)
* **Autentikasi Terpisah:** Halaman login khusus administrator yang dilindungi middleware `auth`.
* **Monitoring Real-Time:** Pemantauan beban CPU router, uptime perangkat, jumlah sesi aktif, serta trafik upload/download pengguna dengan pembaruan otomatis setiap 5 detik.
* **Manajemen Akun Hotspot (CRUD):** Pembuatan, pengubahan, dan penghapusan akun pengguna hotspot beserta pengaturan profil paket dan batas durasi (`limit-uptime`) langsung ke MikroTik.
* **Pemutusan Sesi (Kick User):** Memutus koneksi pengguna yang sedang aktif secara instan dari dashboard.

### Halaman Pengguna / Captive Portal (MikroTik — TKJ)
* **Halaman Login (`login.html`):** Antarmuka login otomatis saat perangkat pengguna terhubung ke jaringan Wi-Fi hotspot.
* **Halaman Status (`status.html`):** Menampilkan informasi alamat IP, MAC address, durasi aktif, sisa waktu akses, pemakaian kuota data, serta tombol logout.

---

## Teknologi yang Digunakan

* **Backend:** Laravel (PHP 8.2 / 8.3)
* **Frontend:** Blade Template, Tailwind CSS, Alpine.js
* **Integrasi Router:** `evilfreelancer/routeros-api-php` (MikroTik API Port 8728)
* **Database:** MySQL / MariaDB
* **Infrastruktur & Jaringan:** MikroTik RB941-2nD-TC, Debian Server, Nginx, Cloudflare Tunnel

---

## Pembagian Tugas Kolaborasi

| Kompetensi | Ruang Lingkup Pekerjaan |
| :--- | :--- |
| **RPL** | Pengembangan aplikasi web admin Laravel, integrasi MikroTik API, desain antarmuka dashboard, dan pembuatan template HTML captive portal. |
| **TKJ** | Konfigurasi topologi jaringan dan MikroTik RB941, deployment server Debian + Nginx, konfigurasi Cloudflare Tunnel, serta unggah file portal ke router. |

---

## Panduan Instalasi (Lokal / Server)

1. **Clone repositori dan masuk ke direktori proyek:**
   ```bash
   git clone <url-repositori-kamu>
   cd project-smart-hotspot
