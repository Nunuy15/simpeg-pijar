# Panduan Menjalankan Aplikasi Kepegawaian

Dokumentasi ini menjelaskan langkah-langkah detail untuk menjalankan aplikasi kepegawaian di lingkungan development.

## Persyaratan Sistem

Sebelum memulai, pastikan sistem Anda memiliki:

- **PHP**: Versi 8.0 atau lebih tinggi
- **MySQL/MariaDB**: Versi 5.7 atau lebih tinggi
- **Composer**: Versi terbaru (untuk mengelola dependencies PHP)
- **Web Server**: Apache/Nginx atau PHP built-in server
- **Browser**: Chrome, Firefox, Safari, atau Edge (versi terbaru)

### Cek Versi

```bash
# Cek versi PHP
php -v

# Cek versi MySQL
mysql --version

# Cek versi Composer
composer --version
```

## Langkah 1: Persiapan Project

### 1.1 Clone atau Download Project

Jika menggunakan Git:
```bash
git clone <repository-url>
cd Kepegawaian-Pijar
```

Atau jika sudah memiliki project, pastikan Anda berada di direktori project:
```bash
cd /Users/anonymox/Project_2024/Kepegawaian-Pijar
```

### 1.2 Install Dependencies

Install semua package yang diperlukan menggunakan Composer:

```bash
composer install
```

**Catatan**: Jika belum install Composer, download dari https://getcomposer.org/download/

Jika mengalami error, coba:
```bash
composer install --no-interaction
```

## Langkah 2: Konfigurasi Environment

### 2.1 Copy File Environment

```bash
cp env .env
```

### 2.2 Edit File .env

Buka file `.env` dengan text editor favorit Anda:

```bash
# Menggunakan nano (Linux/Mac)
nano .env

# Atau menggunakan code editor
code .env
```

### 2.3 Konfigurasi Database

Edit bagian database di file `.env`:

```env
#--------------------------------------------------------------------
# DATABASE
#--------------------------------------------------------------------

database.default.hostname = localhost
database.default.database = kepegawaian_db
database.default.username = root
database.default.password = your_password
database.default.DBDriver = MySQLi
database.default.DBPrefix =
database.default.port = 3306
database.default.charset = utf8mb4
database.default.DBCollat = utf8mb4_general_ci
```

**Ganti dengan kredensial database Anda:**
- `hostname`: Biasanya `localhost`
- `database`: Nama database yang akan dibuat (contoh: `kepegawaian_db`)
- `username`: Username MySQL Anda (biasanya `root`)
- `password`: Password MySQL Anda

### 2.4 Konfigurasi Base URL

Edit bagian App di file `.env`:

```env
#--------------------------------------------------------------------
# APP
#--------------------------------------------------------------------

app.baseURL = 'http://localhost:8080/'
```

**Catatan**: 
- Untuk development, gunakan `http://localhost:8080/` jika menggunakan PHP built-in server
- Atau sesuaikan dengan URL web server Anda

### 2.5 Generate Encryption Key (Penting!)

Generate encryption key untuk keamanan aplikasi:

```bash
php spark key:generate
```

Key akan otomatis tersimpan di file `.env`.

## Langkah 3: Setup Database

### 3.1 Buat Database MySQL

Login ke MySQL:

```bash
mysql -u root -p
```

Atau jika tidak menggunakan password:

```bash
mysql -u root
```

### 3.2 Buat Database

Jalankan perintah SQL berikut:

```sql
CREATE DATABASE kepegawaian_db CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;

-- Verifikasi database sudah dibuat
SHOW DATABASES;

-- Keluar dari MySQL
EXIT;
```

**Atau menggunakan command line:**

```bash
mysql -u root -p -e "CREATE DATABASE kepegawaian_db CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;"
```

### 3.3 Jalankan Migration

Migration akan membuat semua tabel yang diperlukan:

```bash
php spark migrate
```

**Output yang diharapkan:**
```
Running migrations:
  2025-11-29-063640_CreateUsersTable.php
  2025-11-29-063641_CreateDepartmentsTable.php
  ...
```

Jika berhasil, semua tabel akan dibuat di database.

**Verifikasi:**
```bash
mysql -u root -p kepegawaian_db -e "SHOW TABLES;"
```

### 3.4 Jalankan Seeder (Data Awal)

Seeder akan mengisi data awal seperti user admin:

```bash
php spark db:seed DatabaseSeeder
```

**Output yang diharapkan:**
```
Seeding: App\Database\Seeds\DatabaseSeeder
  Seeding: App\Database\Seeds\DepartmentSeeder
  Seeding: App\Database\Seeds\PositionSeeder
  ...
```

### 3.5 Verifikasi Data

Cek apakah data sudah terisi:

```bash
mysql -u root -p kepegawaian_db -e "SELECT username, email, role FROM users;"
```

Anda harus melihat:
- username: `admin`, email: `admin@mkn.id`, role: `admin`
- username: `hr`, email: `hr@mkn.id`, role: `hr`

## Langkah 4: Setup Permission Folder

### 4.1 Set Permission untuk Folder Writable

```bash
# Linux/Mac
chmod -R 777 writable/
chmod -R 777 writable/uploads/

# Atau lebih aman:
chmod -R 775 writable/
chmod -R 775 writable/uploads/
```

**Catatan untuk Windows**: Permission biasanya tidak diperlukan di Windows.

### 4.2 Buat Folder Upload jika Belum Ada

```bash
mkdir -p writable/uploads/employees
mkdir -p writable/uploads/documents
chmod -R 775 writable/uploads/
```

## Langkah 5: Menjalankan Aplikasi

### Opsi 1: Menggunakan PHP Built-in Server (Recommended untuk Development)

```bash
php spark serve
```

Aplikasi akan berjalan di: `http://localhost:8080`

**Untuk menjalankan di port lain:**
```bash
php spark serve --port 8080
```

### Opsi 2: Menggunakan Apache/Nginx

#### Apache

1. Buat virtual host atau copy project ke `htdocs` atau `www`
2. Pastikan document root mengarah ke folder `public`
3. Akses melalui browser: `http://localhost/kepegawaian`

#### Nginx

1. Konfigurasi Nginx untuk mengarah ke folder `public`
2. Restart Nginx
3. Akses melalui browser sesuai konfigurasi

### 5.1 Akses Aplikasi

Buka browser dan akses:

```
http://localhost:8080
```

Atau

```
http://localhost:8080/auth/login
```

## Langkah 6: Login ke Aplikasi

### Kredensial Default

Setelah menjalankan seeder, Anda bisa login dengan:

**Admin:**
- Username: `admin`
- Password: `admin123`

**HR:**
- Username: `hr`
- Password: `hr123`

### 6.1 Halaman Login

1. Buka browser
2. Akses `http://localhost:8080`
3. Anda akan diarahkan ke halaman login
4. Masukkan username dan password
5. Klik tombol "Login"

### 6.2 Setelah Login Berhasil

Anda akan diarahkan ke Dashboard sesuai dengan role Anda.

## Troubleshooting

### Error: "Database connection failed"

**Penyebab:**
- Kredensial database salah di file `.env`
- Database belum dibuat
- MySQL server tidak berjalan

**Solusi:**
```bash
# 1. Cek apakah MySQL berjalan
# Mac:
brew services list | grep mysql

# Linux:
sudo systemctl status mysql

# 2. Verifikasi kredensial di .env
cat .env | grep database

# 3. Test koneksi MySQL
mysql -u root -p -e "SHOW DATABASES;"

# 4. Pastikan database sudah dibuat
mysql -u root -p -e "SHOW DATABASES LIKE 'kepegawaian_db';"
```

### Error: "Class 'CodeIgniter\Config\AutoloadConfig' not found"

**Penyebab:**
- Dependencies belum diinstall

**Solusi:**
```bash
composer install
```

### Error: "404 Page Not Found"

**Penyebab:**
- Routes belum terkonfigurasi dengan benar
- Base URL salah

**Solusi:**
1. Pastikan base URL di `.env` benar
2. Cek file `app/Config/Routes.php`
3. Clear cache:
   ```bash
   rm -rf writable/cache/*
   ```

### Error: "Permission denied" pada folder writable

**Penyebab:**
- Folder writable tidak memiliki permission yang tepat

**Solusi:**
```bash
chmod -R 777 writable/
# Atau
sudo chmod -R 777 writable/
```

### Error: Migration failed

**Penyebab:**
- Tabel sudah ada
- Syntax error di migration

**Solusi:**
```bash
# Reset database (HATI-HATI: Ini akan menghapus semua data!)
php spark migrate:rollback

# Atau drop database dan buat lagi
mysql -u root -p -e "DROP DATABASE kepegawaian_db;"
mysql -u root -p -e "CREATE DATABASE kepegawaian_db CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;"
php spark migrate
```

### Error: "Encryption key not found"

**Penyebab:**
- Encryption key belum di-generate

**Solusi:**
```bash
php spark key:generate
```

### Aplikasi tidak bisa diakses dari browser

**Penyebab:**
- Port sudah digunakan
- Firewall memblokir

**Solusi:**
```bash
# Cek port yang digunakan
lsof -i :8080

# Gunakan port lain
php spark serve --port 8081

# Atau kill process yang menggunakan port
kill -9 <PID>
```

## Perintah Berguna

### Clear Cache

```bash
# Clear semua cache
rm -rf writable/cache/*

# Clear session
rm -rf writable/session/*
```

### Reset Database

```bash
# Hapus semua data dan migrasi ulang
php spark migrate:refresh

# Hapus semua data, migrasi ulang, dan jalankan seeder
php spark migrate:refresh
php spark db:seed DatabaseSeeder
```

### Cek Status Migration

```bash
php spark migrate:status
```

### Rollback Migration

```bash
# Rollback satu batch terakhir
php spark migrate:rollback

# Rollback semua
php spark migrate:rollback -all
```

## Struktur URL Aplikasi

Setelah aplikasi berjalan, berikut adalah URL-URL penting:

- **Login**: `http://localhost:8080/auth/login`
- **Dashboard**: `http://localhost:8080/dashboard`
- **Master Data**:
  - Departemen: `http://localhost:8080/master/departments`
  - Jabatan: `http://localhost:8080/master/positions`
  - Karyawan: `http://localhost:8080/master/employees`
  - Users: `http://localhost:8080/master/users`
- **Absensi**: `http://localhost:8080/attendance`
- **Cuti**: `http://localhost:8080/leave`
- **Penggajian**: `http://localhost:8080/payroll`
- **Evaluasi Kinerja**: `http://localhost:8080/performance`
- **Laporan**: `http://localhost:8080/reports`

## Checklist Sebelum Development

- [ ] PHP 8.0+ terinstall
- [ ] MySQL terinstall dan berjalan
- [ ] Composer terinstall
- [ ] Dependencies sudah diinstall (`composer install`)
- [ ] File `.env` sudah dibuat dan dikonfigurasi
- [ ] Database sudah dibuat
- [ ] Migration sudah dijalankan
- [ ] Seeder sudah dijalankan
- [ ] Permission folder writable sudah di-set
- [ ] Encryption key sudah di-generate
- [ ] Aplikasi bisa diakses di browser
- [ ] Login dengan kredensial default berhasil

## Tips Development

1. **Gunakan PHP Built-in Server untuk Development**: Lebih mudah dan tidak perlu konfigurasi web server

2. **Gunakan Git**: Commit perubahan secara berkala

3. **Backup Database**: Sebelum melakukan perubahan besar, backup database:
   ```bash
   mysqldump -u root -p kepegawaian_db > backup_$(date +%Y%m%d).sql
   ```

4. **Cek Logs**: Jika ada error, cek file log di `writable/logs/`

5. **Clear Cache**: Jika ada perubahan yang tidak terlihat, clear cache

## Dukungan

Jika mengalami masalah yang tidak tercakup di dokumentasi ini:

1. Cek file log di `writable/logs/`
2. Cek dokumentasi CodeIgniter 4: https://codeigniter.com/user_guide/
3. Hubungi tim pengembang

## Video Tutorial (Opsional)

Untuk memudahkan, Anda juga bisa membuat video tutorial singkat dengan langkah-langkah di atas.

---

**Selamat! Aplikasi Anda sudah siap untuk digunakan! 🎉**

