# Aplikasi Kepegawaian PT. Media Nusa Kresindo

Aplikasi sistem kepegawaian berbasis web yang dibangun menggunakan CodeIgniter 4 dan MySQL. Aplikasi ini digunakan untuk mengelola data karyawan, absensi, cuti, penggajian, dan evaluasi kinerja.

> **🚀 Quick Start**: Untuk menjalankan aplikasi dengan cepat, lihat [QUICK_START.md](QUICK_START.md)

## Teknologi Stack

- **Framework**: CodeIgniter 4.6.3
- **Database**: MySQL 5.7+
- **Frontend**: Bootstrap 5, jQuery
- **PHP**: 8.0 atau lebih tinggi

## Fitur Utama

1. **Modul Autentikasi**
   - Login/Logout
   - Manajemen profil pengguna
   - Ganti password
   - Role-based access control (RBAC)

2. **Modul Dashboard**
   - Dashboard untuk Admin, HR, Manager, dan Employee
   - Statistik dan ringkasan data

3. **Modul Master Data**
   - Manajemen Departemen
   - Manajemen Jabatan
   - Manajemen Karyawan
   - Manajemen User

4. **Modul Absensi**
   - Check-in/Check-out
   - Riwayat absensi
   - Laporan absensi

5. **Modul Cuti**
   - Pengajuan cuti
   - Persetujuan cuti
   - Manajemen kuota cuti
   - Riwayat cuti

6. **Modul Penggajian**
   - Master komponen gaji
   - Generate slip gaji
   - Laporan penggajian

7. **Modul Evaluasi Kinerja**
   - Form evaluasi kinerja
   - Penilaian oleh manager
   - Riwayat evaluasi

8. **Modul Laporan**
   - Laporan karyawan
   - Laporan absensi
   - Laporan penggajian
   - Laporan cuti
   - Export ke Excel dan PDF

## Instalasi

### Persyaratan Sistem

- PHP 8.0 atau lebih tinggi
- MySQL 5.7 atau lebih tinggi
- Composer
- Web server (Apache/Nginx) atau PHP built-in server

### Quick Start

1. **Install dependencies**
   ```bash
   composer install
   ```

2. **Setup environment**
   ```bash
   cp env .env
   # Edit .env dengan kredensial database Anda
   ```

3. **Generate encryption key**
   ```bash
   php spark key:generate
   ```

4. **Buat database MySQL**
   ```sql
   CREATE DATABASE kepegawaian_db CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
   ```

5. **Jalankan migration & seeder**
   ```bash
   php spark migrate
   php spark db:seed DatabaseSeeder
   ```

6. **Set permission folder**
   ```bash
   chmod -R 777 writable/
   ```

7. **Jalankan aplikasi**
   ```bash
   php spark serve
   ```

8. **Akses aplikasi**
   - Buka browser: `http://localhost:8080`
   - Login dengan: `admin` / `admin123`

### Panduan Lengkap

Untuk panduan instalasi dan troubleshooting yang lebih detail, lihat:
- **[PANDUAN_JALANKAN.md](PANDUAN_JALANKAN.md)** - Panduan instalasi lengkap
- **[INSTALASI_WINDOWS.md](INSTALASI_WINDOWS.md)** - Panduan instalasi tools untuk Windows (Git, PHP, Composer, MySQL)

## Default Login

Setelah menjalankan seeder, Anda dapat login menggunakan:

- **Admin**: 
  - Username: `admin`
  - Password: `admin123`

- **HR**: 
  - Username: `hr`
  - Password: `hr123`

## Struktur Proyek

```
app/
├── Config/          # File konfigurasi
├── Controllers/     # Controller aplikasi
│   ├── Auth.php
│   ├── Dashboard.php
│   ├── Master/      # Controller untuk master data
│   ├── Attendance.php
│   ├── Leave.php
│   ├── Payroll.php
│   ├── Performance.php
│   └── Reports.php
├── Models/          # Model database
├── Views/           # File view/template
│   ├── layouts/
│   ├── auth/
│   ├── dashboard/
│   └── ...
├── Filters/         # Filter untuk authentication/authorization
├── Helpers/         # Helper functions
├── Database/
│   ├── Migrations/  # Database migrations
│   └── Seeds/       # Database seeders
└── ...

public/              # Folder public (document root)
├── assets/
│   ├── css/
│   ├── js/
│   └── images/
└── index.php

writable/            # Folder untuk file upload dan cache
├── uploads/
│   ├── employees/
│   └── documents/
└── ...
```

## Penggunaan

### Menjalankan Migration

```bash
php spark migrate
```

### Menjalankan Seeder

```bash
php spark db:seed DatabaseSeeder
```

### Membuat Controller Baru

```bash
php spark make:controller NamaController
```

### Membuat Model Baru

```bash
php spark make:model NamaModel
```

### Membuat Migration Baru

```bash
php spark make:migration CreateNamaTable
```

## Dokumentasi Lengkap

Dokumentasi lengkap tersedia di file-file berikut:

- **[QUICK_START.md](QUICK_START.md)** - Panduan cepat menjalankan aplikasi (5 menit)
- **[PANDUAN_JALANKAN.md](PANDUAN_JALANKAN.md)** - Panduan lengkap instalasi dan troubleshooting
- **[DATABASE.md](DATABASE.md)** - Dokumentasi struktur database dan relasi tabel
- **[MODULES.md](MODULES.md)** - Dokumentasi detail setiap modul dan fitur
- **[DEPLOYMENT.md](DEPLOYMENT.md)** - Panduan deployment ke server production
- **[STATUS.md](STATUS.md)** - Status implementasi dan task yang perlu dikerjakan

## Pembagian Tugas Tim

### 1. Ina
- Modul Autentikasi & Pengguna (Auth)
- Modul Dashboard

### 2. Jul
- Modul Master Data
- Modul Absensi (Attendance)

### 3. Jes
- Modul Cuti (Leave)
- Modul Evaluasi Kinerja (Performance)

### 4. Fiq
- Modul Penggajian (Payroll)
- Modul Laporan (Reports)

## Lisensi

Copyright © 2024 PT. Media Nusa Kresindo. All rights reserved.

## Support

Untuk bantuan dan dukungan, silakan hubungi tim pengembang.
