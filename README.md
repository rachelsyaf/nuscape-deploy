# NUSCAPE — Sistem Informasi Eksplorasi Destinasi Wisata Kabupaten Jember Berbasis Web dengan Galeri dan Peta Interaktif

**NUSCAPE** adalah aplikasi web berbasis Laravel yang dirancang untuk memudahkan wisatawan dalam menjelahi destinasi wisata alam, bahari, pegunungan, dan edukasi di Kabupaten Jember. Selain menyajikan katalog informasi wisata lengkap dengan peta interaktif, platform ini juga menyediakan fitur pelaporan pembaruan informasi oleh wisatawan yang dapat diverifikasi langsung oleh pengelola (Admin).

---

## 👥 Anggota Kelompok 5

| No | Nama Lengkap | NIM | Peran / Kontribusi |
| :-: | :--- | :--- | :--- |
| 1 | Rona Salsabila Gita Pasya | 252410102056 | Backend & Database |
| 2 | Aqila Febryn Dwi Putri Widyana | 252410102023 | Frontend & UI/UX |
| 3 | Rachel Syafira | 252410102028 | Autentikasi, Fitur Laporan & Pengujian |

---

## ✨ Fitur Utama

### 1. Halaman Publik (Pengunjung)
* **Beranda & Pencarian Cepat:** Pencarian destinasi berdasarkan kata kunci dan kategori wisata pilihan.
* **Katalog Destinasi Wisata:** Penyaringan destinasi berdasarkan nama atau kecamatan, kategori wisata, dan rentang harga tiket masuk.
* **Detail Destinasi Lengkap:** Menampilkan deskripsi daya tarik, jam operasional, harga tiket, daftar fasilitas, galeri foto dengan pratinjau layar penuh, serta peta lokasi interaktif yang terhubung dengan petunjuk arah Google Maps.

### 2. Member Area (Wisatawan)
* **Mencakup Seluruh Fitur Pengunjung:** Memiliki akses penuh ke jelajah beranda, pencarian cepat, filter katalog destinasi, detail wisata, galeri foto, dan peta lokasi.
* **Autentikasi Multi-Metode:** Registrasi, login email dan kata sandi, opsi *Ingat Saya*, reset kata sandi, serta login cepat menggunakan akun Google (OAuth).
* **Dashboard Ringkasan:** Memantau total laporan yang dikirim, jumlah laporan menunggu tinjauan, dan laporan yang telah ditindaklanjuti.
* **Pelaporan Pembaruan Info:** Wisatawan dapat mengirimkan laporan koreksi data destinasi (seperti perubahan harga tiket, jam buka, atau titik lokasi) serta memantau status verifikasi (`Menunggu`, `Diproses`, `Diterima`, `Ditolak`) beserta catatan balasan dari Admin.
* **Manajemen Profil:** Pembaruan biodata dan foto profil pengguna.

### 3. Admin Console (Pengelola)
* **Dashboard Monitoring:** Ringkasan statistik data pariwisata dan daftar laporan terbaru dari pengguna.
* **Manajemen Data Master (CRUD):** Pengelolaan penuh untuk data Destinasi Wisata, Kategori, dan Fasilitas.
* **Manajemen Galeri Foto:** Mendukung unggah banyak foto sekaligus (*multi-upload*), pemberian keterangan (*caption*) pada masing-masing foto, dan hapus massal (*bulk delete*).
* **Verifikasi Laporan Pengguna:** Tindak lanjut laporan masuk dengan status berkode warna dan catatan verifikasi yang otomatis terkunci setelah berstatus final (`Diterima` / `Ditolak`).
* **Keamanan & Responsivitas:** Pembatasan hak akses berbasis peran (*Role-Based Access Control*), pengaturan batas waktu sesi otomatis (*auto-logout* setelah 120 menit tanpa aktivitas), serta antarmuka responsif untuk perangkat desktop maupun mobile.

---

## 🛠️ Teknologi yang Digunakan

* **Backend:** PHP 8.5, Laravel Framework
* **Frontend:** Blade Templating, Bootstrap 5.3, Bootstrap Icons, Leaflet.js
* **Database:** MySQL/phpMyAdmin
* **Autentikasi:** Laravel Authentication & Laravel Socialite (Google OAuth)

---

## 🚀 Panduan Instalasi, Menjalankan & Akun Pengujian

```bash
# 1. Masuk ke direktori proyek
cd nuscape

# 2. Instal dependensi PHP
composer install

# 3. Salin konfigurasi environment & buat application key
cp .env.example .env
php artisan key:generate

# 4. Jalankan migrasi database, seeder, & tautkan storage gambar
php artisan migrate --seed
php artisan storage:link

# 5. Jalankan server lokal (akses di [http://127.0.0.1:8000](http://127.0.0.1:8000))
php artisan serve

# ==========================================================
# AKUN PENGUJIAN (DEMO)
# Admin     : nuscapeid@gmail.com      | Kata Sandi: adminuscape
# Wisatawan : mandragorawr06@gmail.com | Kata Sandi: manda12345
# ==========================================================
```
