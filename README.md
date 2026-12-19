# Sistem Presensi Wajah & GPS

<p align="center">
  <strong>Aplikasi Sistem Informasi Presensi Berbasis Web</strong><br>
  Sistem pencatatan kehadiran pegawai menggunakan teknologi pengenalan wajah dan lokasi GPS.
</p>

<p align="center">
  <img src="https://img.shields.io/badge/Laravel-13-FF2D20?style=for-the-badge&logo=laravel&logoColor=white" alt="Laravel">
  <img src="https://img.shields.io/badge/PHP-8.3+-777BB4?style=for-the-badge&logo=php&logoColor=white" alt="PHP">
  <img src="https://img.shields.io/badge/MySQL-Database-4479A1?style=for-the-badge&logo=mysql&logoColor=white" alt="MySQL">
  <img src="https://img.shields.io/badge/JavaScript-ES6+-F7DF1E?style=for-the-badge&logo=javascript&logoColor=black" alt="JavaScript">
</p>

---

## 📌 Tentang Proyek

**Sistem Presensi Wajah & GPS** merupakan aplikasi berbasis web yang dikembangkan menggunakan framework Laravel untuk membantu proses pengelolaan dan pencatatan kehadiran pegawai.

Aplikasi ini mengintegrasikan teknologi *Face Recognition* untuk melakukan verifikasi identitas pegawai serta GPS untuk memperoleh informasi lokasi ketika proses presensi berlangsung.

Sistem memiliki dua jenis pengguna, yaitu administrator dan pegawai. Administrator bertanggung jawab mengelola data pegawai serta melakukan pendaftaran wajah, sedangkan pegawai menggunakan wajah yang telah terdaftar untuk melakukan presensi.

## ✨ Fitur Utama

### 🔐 1. Autentikasi dan Pengguna
- Login untuk administrator dan pegawai.
- Pengelolaan akun dan data pegawai.
- Pengaturan profil pengguna.
- Pembagian hak akses berdasarkan peran pengguna.

### 👤 2. Pendaftaran dan Pengenalan Wajah
- Pendaftaran wajah pegawai dilakukan oleh administrator melalui halaman admin.
- Penyimpanan data wajah sebagai referensi verifikasi identitas.
- Pengenalan wajah menggunakan Face API.js.
- Pencocokan wajah ketika pegawai melakukan presensi.
- Pemeriksaan liveness sebagai bagian dari proses verifikasi wajah.

### 📍 3. Sistem Presensi
- Check-in dan check-out pegawai.
- Verifikasi wajah sebelum pencatatan presensi.
- Pengambilan lokasi menggunakan GPS.
- Dokumentasi foto ketika proses presensi.
- Pengaturan jadwal kerja WFO dan WFH.
- Pencatatan waktu kehadiran.
- Pengelolaan informasi keterlambatan.

### 📊 4. Dashboard Administrator
- Pengelolaan data pegawai.
- Pendaftaran dan pengelolaan data wajah pegawai.
- Pemantauan dan pengelolaan data presensi.
- Pengelolaan profil administrator.
- Antarmuka dashboard yang responsif.

### 👨‍💼 5. Halaman Pegawai
- Melihat halaman utama pegawai.
- Melakukan check-in dan check-out.
- Melakukan verifikasi wajah yang telah didaftarkan administrator.
- Mengirimkan informasi lokasi melalui GPS.
- Melihat informasi kehadiran.

## 🔄 Alur Sistem

Berikut gambaran proses penggunaan aplikasi:

1. Administrator login ke dalam aplikasi.
2. Administrator menambahkan data pegawai.
3. Administrator melakukan pendaftaran wajah pegawai melalui halaman admin.
4. Sistem menyimpan data wajah sebagai referensi pengenalan.
5. Pegawai login menggunakan akun yang telah disediakan.
6. Pegawai membuka halaman presensi.
7. Sistem melakukan verifikasi wajah dan mengambil informasi lokasi GPS.
8. Jika proses verifikasi berhasil, sistem melanjutkan pencatatan presensi.
9. Data kehadiran tersimpan dan dapat dipantau oleh administrator.

## 🛠️ Teknologi yang Digunakan

| Teknologi | Kegunaan |
|---|---|
| Laravel 13 | Framework backend aplikasi |
| PHP | Bahasa pemrograman backend |
| MySQL | Sistem manajemen basis data |
| HTML5 | Struktur halaman web |
| CSS3 | Pengaturan tampilan antarmuka |
| JavaScript | Interaksi dan proses frontend |
| Bootstrap | Framework antarmuka |
| Face API.js | Pengenalan dan pencocokan wajah |
| Geolocation API | Pengambilan informasi lokasi perangkat |

## ⚙️ Instalasi dan Konfigurasi

Berikut langkah-langkah untuk menjalankan proyek di lingkungan lokal.

### 1. Clone Repository

```bash
git clone https://github.com/syahidirahman/sistem-absensi.git
```

### 2. Masuk ke Direktori Proyek

```bash
cd sistem-absensi
```

### 3. Install Dependency

Install dependency PHP:

```bash
composer install
```

Install dependency frontend:

```bash
npm install
```

### 4. Konfigurasi Environment

Buat file `.env` berdasarkan file `.env.example`.

Untuk Windows PowerShell:

```powershell
Copy-Item .env.example .env
```

Untuk Linux atau macOS:

```bash
cp .env.example .env
```

Kemudian buat application key:

```bash
php artisan key:generate
```

### 5. Konfigurasi Database

Buat database baru melalui MySQL, kemudian sesuaikan konfigurasi pada file `.env`.

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=sistem_absensi
DB_USERNAME=root
DB_PASSWORD=
```

Sesuaikan nama database, username, dan password dengan konfigurasi MySQL yang digunakan.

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

> **Catatan:** Pastikan konfigurasi database, penyimpanan, dan model Face API.js sudah sesuai. Browser juga harus mendapatkan izin akses kamera dan lokasi agar fitur pengenalan wajah serta GPS dapat digunakan.

## 📁 Struktur Direktori

Gambaran struktur utama proyek:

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
├── composer.json
├── package.json
└── README.md
```

## 🔒 Keamanan Aplikasi

Beberapa hal yang perlu diperhatikan ketika menjalankan dan mengembangkan aplikasi:

- Jangan mengunggah file `.env` ke repository publik.
- Jangan membagikan kredensial database.
- Lindungi data wajah pegawai yang tersimpan di dalam sistem.
- Gunakan hak akses sesuai peran administrator dan pegawai.
- Pastikan akses kamera dan lokasi diberikan melalui browser.
- Gunakan konfigurasi yang sesuai sebelum aplikasi diterapkan di lingkungan produksi.

## 🚀 Pengembangan

Proyek ini dikembangkan sebagai implementasi sistem informasi presensi berbasis web dengan integrasi teknologi pengenalan wajah dan GPS.

Pengembangan aplikasi berfokus pada kemudahan pengelolaan data pegawai, proses verifikasi identitas, serta pencatatan kehadiran secara digital.

---

<p align="center">
  <strong>Developed with Laravel</strong><br>
  <sub>© 2026 Sistem Presensi Wajah & GPS</sub>
</p>
