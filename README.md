# 👨‍💻 Sistem Absensi Wajah & GPS

<p align="center">
  <strong>Aplikasi Sistem Informasi Absensi Berbasis Web</strong><br>
  Menggunakan teknologi pengenalan wajah dan lokasi GPS untuk membantu proses pencatatan kehadiran pegawai.
</p>

<p align="center">
  <img src="https://img.shields.io/badge/Laravel-13-FF2D20?style=for-the-badge&logo=laravel&logoColor=white" alt="Laravel">
  <img src="https://img.shields.io/badge/PHP-8.3+-777BB4?style=for-the-badge&logo=php&logoColor=white" alt="PHP">
  <img src="https://img.shields.io/badge/MySQL-Database-4479A1?style=for-the-badge&logo=mysql&logoColor=white" alt="MySQL">
  <img src="https://img.shields.io/badge/JavaScript-ES6+-F7DF1E?style=for-the-badge&logo=javascript&logoColor=black" alt="JavaScript">
</p>

---

## 📌 Tentang Proyek

**Sistem Absensi Wajah & GPS** merupakan aplikasi berbasis web yang dikembangkan menggunakan framework Laravel. Aplikasi ini dirancang untuk membantu pengelolaan kehadiran pegawai dengan memanfaatkan teknologi pengenalan wajah (*Face Recognition*) dan pelacakan lokasi menggunakan GPS.

Sistem menyediakan halaman khusus untuk administrator dan pegawai sehingga proses pengelolaan data serta pencatatan kehadiran dapat dilakukan melalui satu aplikasi.

## ✨ Fitur Utama

### 🔐 Autentikasi & Pengguna
- Sistem login untuk administrator dan pegawai.
- Pengelolaan data pegawai.
- Pengaturan profil pengguna.
- Pembagian akses berdasarkan peran pengguna.

### 👤 Pengenalan Wajah
- Pendaftaran data wajah pegawai.
- Pengenalan wajah menggunakan Face API.
- Pencocokan wajah saat proses absensi.
- Verifikasi gerakan kepala sebagai bagian dari proses pemeriksaan kehadiran.

### 📍 Sistem Absensi
- Check-in dan check-out pegawai.
- Pengambilan lokasi menggunakan GPS.
- Dokumentasi foto saat proses absensi.
- Pengaturan jadwal WFO dan WFH.
- Pencatatan waktu kehadiran dan keterlambatan.

### 📊 Dashboard Administrator
- Pengelolaan data pegawai.
- Pengelolaan dan pemantauan data absensi.
- Pengelolaan profil administrator.
- Tampilan antarmuka yang responsif.

## 🛠️ Teknologi yang Digunakan

| Teknologi | Kegunaan |
|---|---|
| Laravel | Backend dan framework aplikasi |
| PHP | Bahasa pemrograman backend |
| MySQL | Database |
| HTML5 | Struktur halaman |
| CSS3 | Tampilan antarmuka |
| JavaScript | Interaksi dan proses frontend |
| Bootstrap | Komponen antarmuka |
| Face API.js | Pengenalan wajah |
| Browser Geolocation API | Pengambilan lokasi GPS |

## 📷 Gambaran Sistem

Aplikasi memiliki dua bagian utama:

- **Administrator:** Mengelola data pegawai dan memantau aktivitas absensi.
- **Pegawai:** Melakukan pendaftaran wajah, check-in, dan check-out melalui halaman absensi.

## ⚙️ Instalasi dan Konfigurasi

Ikuti langkah berikut untuk menjalankan proyek di lingkungan lokal.

### 1. Clone Repository

```bash
git clone https://github.com/syahidirahman/sistem-absensi.git
```

### 2. Masuk ke Direktori Proyek

```bash
cd sistem-absensi
```

### 3. Install Dependency

```bash
composer install
```

```bash
npm install
```

### 4. Konfigurasi Environment

Salin file konfigurasi:

```bash
cp .env.example .env
```

Buat application key:

```bash
php artisan key:generate
```

### 5. Konfigurasi Database

Buat database baru di MySQL, kemudian sesuaikan konfigurasi berikut pada file `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=sistem_absensi
DB_USERNAME=root
DB_PASSWORD=
```

Sesuaikan nama database, username, dan password dengan konfigurasi lokal.

### 6. Jalankan Migration

```bash
php artisan migrate
```

### 7. Buat Storage Link

```bash
php artisan storage:link
```

### 8. Build Frontend

```bash
npm run build
```

### 9. Jalankan Aplikasi

```bash
php artisan serve
```

Buka aplikasi melalui browser:

```text
http://127.0.0.1:8000
```

> **Catatan:** Pastikan kamera dan lokasi browser mendapatkan izin akses agar fitur pengenalan wajah dan GPS dapat digunakan. Konfigurasi tambahan seperti model Face API dan data pengguna perlu disesuaikan dengan isi proyek.

## 📁 Struktur Direktori

```text
sistem-absensi/
├── app/
│   └── Http/
│       └── Controllers/
├── database/
│   └── migrations/
├── public/
│   ├── images/
│   └── models/
├── resources/
│   └── views/
│       ├── admin/
│       ├── pegawai/
│       ├── layouts/
│       └── components/
├── routes/
│   └── web.php
├── storage/
├── .env.example
└── README.md
```

## 🔒 Keamanan

- Jangan mengunggah file `.env` ke repository publik.
- Jangan membagikan kredensial database.
- Pastikan izin kamera dan lokasi diberikan melalui browser.
- Gunakan konfigurasi yang sesuai sebelum aplikasi diterapkan di lingkungan produksi.

## 🚀 Pengembangan

Proyek ini dikembangkan sebagai implementasi sistem informasi absensi berbasis web dengan integrasi teknologi pengenalan wajah dan GPS.

---

<p align="center">
  <strong>Developed with ❤️ using Laravel</strong><br>
  <sub>© 2026 Sistem Absensi Wajah & GPS</sub>
</p>
