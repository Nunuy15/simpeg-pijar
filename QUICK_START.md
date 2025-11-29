# Quick Start Guide - Aplikasi Kepegawaian

Panduan cepat untuk menjalankan aplikasi kepegawaian dalam 5 menit.

## Prerequisites

- PHP 8.0+
- MySQL 5.7+
- Composer

## Langkah Cepat

### 1. Install Dependencies
```bash
composer install
```

### 2. Setup Environment
```bash
cp env .env
php spark key:generate
```

### 3. Edit .env
Buka `.env` dan edit bagian database:
```env
database.default.hostname = localhost
database.default.database = kepegawaian_db
database.default.username = root
database.default.password = your_password
app.baseURL = 'http://localhost:8080/'
```

### 4. Buat Database
```bash
mysql -u root -p -e "CREATE DATABASE kepegawaian_db CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;"
```

### 5. Setup Database
```bash
php spark migrate
php spark db:seed DatabaseSeeder
```

### 6. Set Permission
```bash
chmod -R 777 writable/
```

### 7. Jalankan Aplikasi
```bash
php spark serve
```

### 8. Login
- URL: `http://localhost:8080`
- Username: `admin`
- Password: `admin123`

## Perintah Berguna

```bash
# Clear cache
rm -rf writable/cache/*

# Reset database
php spark migrate:refresh
php spark db:seed DatabaseSeeder

# Cek log error
tail -f writable/logs/log-*.php
```

## Troubleshooting

**Error connection database?**
- Cek kredensial di `.env`
- Pastikan MySQL berjalan

**404 Not Found?**
- Clear cache: `rm -rf writable/cache/*`
- Cek base URL di `.env`

**Permission denied?**
- `chmod -R 777 writable/`

---

**Untuk panduan lengkap, lihat [PANDUAN_JALANKAN.md](PANDUAN_JALANKAN.md)**

