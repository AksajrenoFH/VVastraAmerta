# VVastra Amerta - Laundry Management System (Backend & Admin Panel)

<p align="center">
  <img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="300" alt="Laravel Logo">
</p>

Repositori ini berisi backend API dan Panel Admin berbasis web untuk sistem manajemen laundry **VVastra Amerta**. Proyek ini dibangun menggunakan framework **Laravel** dan berfungsi untuk mengelola data master, transaksi laundry, serta menyediakan layanan API untuk aplikasi mobile (React Native).

---

## 🚀 Fitur Utama

### 💻 Panel Admin (Web)
*   **Dashboard Statistik:** Menampilkan ringkasan pendapatan, jumlah transaksi aktif, pelanggan terbaru, dan status pengerjaan.
*   **Manajemen Pengguna (User):** Fitur CRUD untuk staf/admin lengkap dengan fitur *bulk delete* (hapus massal).
*   **Manajemen Layanan (Service):** Pengaturan tipe layanan laundry (satuan, kiloan, durasi pengerjaan, dan harga).
*   **Manajemen Transaksi (Transaction):** 
    *   Pencatatan transaksi laundry masuk.
    *   Kalkulasi biaya otomatis berdasarkan berat atau jumlah satuan.
    *   Pelacakan status laundry (*Pending*, *Processing*, *Completed*, *Taken*).
    *   Cetak struk nota/kuitansi dalam bentuk PDF (menggunakan DomPDF).
*   **Profil Admin:** Manajemen informasi akun pribadi dan pengaturan kata sandi.

### 📱 Rest API (untuk Aplikasi Mobile)
*   **Autentikasi:** Menggunakan **Laravel Sanctum** untuk sistem login & logout yang aman.
*   **Dashboard API:** Mengambil data ringkasan untuk aplikasi pengguna.
*   **Riwayat Transaksi:** API untuk melihat daftar dan detail riwayat laundry pengguna.
*   **Notifikasi:** Sistem notifikasi terkait status laundry yang bisa ditandai sebagai telah dibaca (*mark as read*).
*   **Profil Pengguna:** API untuk melihat dan memperbarui profil pelanggan secara langsung dari aplikasi mobile.

---

## 🛠️ Spesifikasi Teknologi

*   **Framework:** Laravel 11/13
*   **Runtime:** PHP >= 8.3
*   **Database:** MySQL / MariaDB (mendukung SQLite untuk pengujian)
*   **Autentikasi:** Laravel Breeze (Web) & Laravel Sanctum (API)
*   **Frontend Web:** Vite, Tailwind CSS, & Blade Templates
*   **Library Tambahan:**
    *   `barryvdh/laravel-dompdf` (Generasi struk PDF)
    *   `pestphp/pest` (Testing framework)
    *   `laravel/boost` (Integrasi alat bantu AI)

---

## ⚙️ Cara Instalasi & Menjalankan Proyek

Ikuti langkah-langkah di bawah ini untuk menjalankan backend di komputer lokal Anda:

### 1. Prasyarat
Pastikan Anda sudah menginstal perangkat lunak berikut di komputer Anda:
*   [PHP >= 8.3](https://www.php.net/)
*   [Composer](https://getcomposer.org/)
*   [Node.js & NPM](https://nodejs.org/)
*   [MySQL / MariaDB](https://www.mysql.com/) (atau aplikasi seperti XAMPP/Laragon)

### 2. Kloning dan Masuk ke Direktori
```bash
cd laundrySystem
```

### 3. Jalankan Script Setup Otomatis
Proyek ini menyediakan perintah khusus untuk mempermudah proses instalasi awal. Perintah ini akan menginstal dependensi PHP/JS, membuat berkas `.env`, men-generate App Key, serta melakukan migrasi database.
```bash
composer run setup
```

### 4. Konfigurasi Database `.env`
Buka berkas `.env` yang baru dibuat di root folder proyek, lalu sesuaikan konfigurasi koneksi database Anda:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=laundrysystem
DB_USERNAME=root
DB_PASSWORD=
```
*Catatan: Pastikan Anda telah membuat database kosong bernama `laundrysystem` di server MySQL Anda sebelum melanjutkan.*

### 5. Seed Database (Data Awal)
Jalankan seeder untuk membuat akun Administrator bawaan agar Anda bisa langsung login ke panel web:
```bash
php artisan migrate --seed
```

#### Kredensial Login Admin Default:
*   **Email:** `admin@mail.com`
*   **Password:** `password123`

### 6. Jalankan Server Lokal
Untuk menjalankan server Laravel, antrean tugas (*queue queue:listen*), dan Vite secara bersamaan dalam satu baris perintah, Anda cukup menjalankan:
```bash
composer run dev
```
Setelah dijalankan:
*   Akses Panel Admin di browser melalui: [http://127.0.0.1:8000](http://127.0.0.1:8000)
*   API base URL dapat diakses pada: [http://127.0.0.1:8000/api](http://127.0.0.1:8000/api)

---

## 🧪 Menjalankan Pengujian (Testing)

Untuk memastikan semua fungsionalitas berjalan dengan benar, Anda dapat menjalankan pengujian otomatis berbasis **Pest** dengan perintah berikut:
```bash
composer run test
```

---

## 📂 Struktur API Endpoints penting

Berikut adalah ringkasan endpoint API yang disediakan untuk aplikasi mobile:

*   `POST /api/login` - Login pengguna untuk mendapatkan token akses.
*   `POST /api/logout` - Logout dan menghapus token akses aktif (memerlukan token).
*   `GET /api/user` - Mengambil informasi pengguna yang sedang login (memerlukan token).
*   `GET /api/dashboard` - Ringkasan dashboard transaksi aktif pelanggan (memerlukan token).
*   `GET /api/history` - Daftar riwayat transaksi laundry pelanggan (memerlukan token).
*   `GET /api/detail/{id}` - Detail lengkap suatu transaksi laundry (memerlukan token).
*   `GET /api/notification` - Daftar notifikasi pelanggan (memerlukan token).
*   `POST /api/notification/{id}/read` - Menandai notifikasi tertentu sebagai dibaca (memerlukan token).
*   `GET /api/profile` - Mengambil data profil pelanggan (memerlukan token).
*   `PUT /api/profile` - Memperbarui informasi profil pelanggan (memerlukan token).
