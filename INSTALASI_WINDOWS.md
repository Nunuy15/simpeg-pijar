# Panduan Instalasi Tools Development untuk Windows

Dokumentasi ini menjelaskan langkah-langkah instalasi semua tools yang diperlukan untuk development aplikasi kepegawaian di Windows.

## Daftar Tools yang Perlu Diinstall

1. **Git** (termasuk Git Bash)
2. **PHP 8.0+**
3. **Composer**
4. **MySQL**
5. **Code Editor** (Visual Studio Code - Recommended)
6. **XAMPP/WAMP** (Optional - jika ingin bundle Apache + MySQL)

---

## 1. Instalasi Git (Termasuk Git Bash)

### 1.1 Download Git

1. Buka browser dan kunjungi: https://git-scm.com/download/win
2. Download installer untuk Windows (akan otomatis detect 64-bit atau 32-bit)
3. File yang didownload biasanya bernama: `Git-x.x.x-64-bit.exe`

### 1.2 Install Git

1. **Double-click file installer** yang sudah didownload
2. **Klik "Next"** pada halaman welcome
3. **Pilih lokasi instalasi** (default biasanya `C:\Program Files\Git`)
   - Klik "Next"
4. **Select Components** - Centang semua:
   - ✅ Git Bash Here
   - ✅ Git GUI Here
   - ✅ Associate .git* configuration files with the default text editor
   - ✅ Associate .sh files to be run with Bash
   - Klik "Next"
5. **Choosing the default editor** - Pilih:
   - "Visual Studio Code" (jika sudah install) atau
   - "Nano" atau "Vim" (untuk pemula, pilih "Nano")
   - Klik "Next"
6. **Adjusting your PATH environment** - Pilih:
   - **"Git from the command line and also from 3rd-party software"** (Recommended)
   - Klik "Next"
7. **Choosing HTTPS transport backend** - Pilih:
   - "Use the OpenSSL library" (default)
   - Klik "Next"
8. **Configuring the line ending conversions** - Pilih:
   - **"Checkout as-is, commit Unix-style line endings"** (Recommended untuk development)
   - Klik "Next"
9. **Configuring the terminal emulator** - Pilih:
   - **"Use MinTTY (the default terminal of MSYS2)"** (Recommended)
   - Klik "Next"
10. **Configuring extra options**:
    - ✅ Enable file system caching
    - ✅ Enable Git Credential Manager
    - Klik "Next"
11. **Experimental options** - Biarkan kosong, klik "Install"
12. Tunggu proses instalasi selesai
13. Klik "Finish"

### 1.3 Verifikasi Instalasi Git

1. **Buka Git Bash**:
   - Tekan `Windows Key` → Ketik "Git Bash" → Enter
   - Atau klik kanan di folder manapun → "Git Bash Here"

2. **Cek versi Git**:
   ```bash
   git --version
   ```
   Output contoh: `git version 2.42.0.windows.2`

3. **Konfigurasi Git (Pertama kali)**:
   ```bash
   git config --global user.name "Nama Anda"
   git config --global user.email "email@example.com"
   ```

### 1.4 Git Bash Ready to Use

Git Bash sudah siap digunakan! Anda bisa menggunakan Git Bash seperti terminal Linux/Mac.

---

## 2. Instalasi PHP 8.0+

### 2.1 Download PHP

1. Buka browser dan kunjungi: https://windows.php.net/download/
2. Pilih **PHP 8.2 Thread Safe (TS) x64** atau versi terbaru
3. Download file **ZIP** (bukan installer)
   - Contoh: `php-8.2.12-Win32-vs16-x64.zip`

### 2.2 Install PHP

1. **Buat folder untuk PHP**:
   - Buka File Explorer
   - Pergi ke `C:\`
   - Buat folder baru: `php` (atau nama lain)
   - Contoh: `C:\php`

2. **Extract file ZIP**:
   - Buka file ZIP yang sudah didownload
   - Extract semua file ke folder `C:\php`

3. **Konfigurasi PHP**:
   - Buka folder `C:\php`
   - Cari file `php.ini-development`
   - **Copy** file tersebut
   - **Rename** copy menjadi `php.ini`
   - Buka `php.ini` dengan Notepad atau text editor

4. **Edit php.ini**:
   - Cari baris `;extension_dir = "ext"` (baris ~739)
   - Hapus tanda `;` di depan menjadi: `extension_dir = "ext"`
   - Cari dan uncomment (hapus `;`) extension berikut:
     ```
     extension=curl
     extension=fileinfo
     extension=gd
     extension=mbstring
     extension=mysqli
     extension=openssl
     extension=pdo_mysql
     extension=zip
     ```
   - Save file (`Ctrl + S`)

### 2.3 Tambahkan PHP ke PATH

1. **Buka System Properties**:
   - Tekan `Windows Key + R`
   - Ketik: `sysdm.cpl`
   - Enter

2. **Atau melalui Settings**:
   - Klik kanan "This PC" → Properties
   - Klik "Advanced system settings"
   - Klik tab "Advanced"
   - Klik "Environment Variables"

3. **Edit PATH**:
   - Di bagian "System variables", cari variable `Path`
   - Klik "Edit"
   - Klik "New"
   - Tambahkan: `C:\php`
   - Klik "OK" pada semua dialog

### 2.4 Verifikasi Instalasi PHP

1. **Buka Command Prompt baru** atau Git Bash:
   - Tutup dan buka kembali terminal

2. **Cek versi PHP**:
   ```bash
   php -v
   ```
   Output contoh:
   ```
   PHP 8.2.12 (cli) (built: Oct 24 2023 16:59:28) ( ZTS Visual C++ 2019 x64 )
   ```

3. **Cek extension yang terinstall**:
   ```bash
   php -m
   ```
   Pastikan extension berikut ada:
   - curl
   - mbstring
   - mysqli
   - pdo_mysql
   - zip

---

## 3. Instalasi Composer

### 3.1 Download Composer Installer

1. Buka browser dan kunjungi: https://getcomposer.org/download/
2. Scroll ke bagian "Windows Installer"
3. Download: **Composer-Setup.exe**

### 3.2 Install Composer

1. **Double-click** file `Composer-Setup.exe`
2. **Klik "Next"** pada halaman welcome
3. **Select PHP executable**:
   - Composer akan otomatis detect PHP
   - Jika tidak ditemukan, klik "Browse" dan pilih `C:\php\php.exe`
   - Klik "Next"
4. **Proxy Settings** - Jika tidak menggunakan proxy, biarkan kosong
   - Klik "Next"
5. **Ready to Install** - Klik "Install"
6. Tunggu proses instalasi selesai
7. Klik "Finish"

### 3.3 Verifikasi Instalasi Composer

1. **Buka Command Prompt baru** atau Git Bash

2. **Cek versi Composer**:
   ```bash
   composer --version
   ```
   Output contoh: `Composer version 2.6.5 2023-10-06 10:11:52`

3. **Test Composer**:
   ```bash
   composer
   ```
   Akan menampilkan help menu Composer

### 3.4 Troubleshooting Composer

**Jika Composer tidak ditemukan:**
1. Restart komputer (untuk refresh PATH)
2. Atau tambahkan secara manual:
   - Composer biasanya terinstall di: `C:\Users\<Username>\AppData\Roaming\Composer\vendor\bin`
   - Tambahkan folder tersebut ke PATH

---

## 4. Instalasi MySQL

### Opsi A: Instalasi MySQL Standalone

#### 4.1 Download MySQL

1. Buka browser dan kunjungi: https://dev.mysql.com/downloads/installer/
2. Pilih **"MySQL Installer for Windows"**
3. Download **MySQL Installer - Community** (file besar ~400MB)
   - Pilih: `mysql-installer-community-8.x.x.x.msi`

#### 4.2 Install MySQL

1. **Double-click** installer
2. **Pilih tipe instalasi**:
   - Pilih "Developer Default" (Recommended) atau "Server only"
   - Klik "Next"
3. **Check Requirements** - Jika ada yang kurang, installer akan menyarankan
   - Klik "Next"
4. **Installation** - Klik "Execute"
   - Tunggu semua komponen terinstall
   - Klik "Next"
5. **Product Configuration** - Klik "Next"
6. **Type and Networking**:
   - Pilih "Standalone MySQL Server"
   - Port: `3306` (default)
   - Klik "Next"
7. **Authentication Method**:
   - Pilih "Use Strong Password Encryption"
   - Klik "Next"
8. **Accounts and Roles**:
   - **Root Password**: Buat password yang kuat (INGAT PASSWORD INI!)
   - Tambahkan user baru (optional)
   - Klik "Next"
9. **Windows Service**:
   - ✅ Configure MySQL Server as a Windows Service
   - Service Name: `MySQL80` (default)
   - ✅ Start the MySQL Server at System Startup
   - Klik "Next"
10. **Apply Configuration** - Klik "Execute"
    - Tunggu selesai
    - Klik "Finish"
11. **Product Configuration** - Klik "Next" dan "Finish"

#### 4.3 Verifikasi MySQL

1. **Buka Command Prompt** atau Git Bash

2. **Cek MySQL**:
   ```bash
   mysql --version
   ```
   Output contoh: `mysql  Ver 8.0.35 for Win64 on x86_64`

3. **Test login MySQL**:
   ```bash
   mysql -u root -p
   ```
   - Masukkan password root yang sudah dibuat
   - Jika berhasil, akan masuk ke MySQL prompt: `mysql>`
   - Ketik `exit;` untuk keluar

### Opsi B: Menggunakan XAMPP (Lebih Mudah)

#### 4.4 Download XAMPP

1. Buka browser dan kunjungi: https://www.apachefriends.org/
2. Download **XAMPP for Windows** (versi terbaru)
   - File: `xampp-windows-x64-8.x.x-x-installer.exe`

#### 4.5 Install XAMPP

1. **Double-click** installer
2. **Pilih komponen**:
   - ✅ Apache
   - ✅ MySQL
   - ✅ PHP
   - ✅ phpMyAdmin (Recommended)
   - Klik "Next"
3. **Pilih lokasi instalasi**:
   - Default: `C:\xampp`
   - Klik "Next"
4. **Language Selection** - Pilih bahasa, klik "Next"
5. **Ready to Install** - Klik "Next"
6. Tunggu instalasi selesai
7. Klik "Finish"

#### 4.6 Konfigurasi XAMPP

1. **Buka XAMPP Control Panel**:
   - Tekan `Windows Key` → Ketik "XAMPP" → Enter

2. **Start Services**:
   - Klik "Start" pada **Apache**
   - Klik "Start" pada **MySQL**
   - Status akan berubah menjadi hijau

3. **Set MySQL PATH** (Optional):
   - Tambahkan `C:\xampp\mysql\bin` ke PATH environment variable

4. **Test MySQL**:
   ```bash
   mysql -u root -p
   ```
   - Password default: (kosong/empty) - tekan Enter saja
   - Atau jika diminta password, coba password kosong

5. **Test phpMyAdmin**:
   - Buka browser: http://localhost/phpmyadmin
   - Login dengan:
     - Username: `root`
     - Password: (kosong)

---

## 5. Instalasi Visual Studio Code (Code Editor)

### 5.1 Download VS Code

1. Buka browser dan kunjungi: https://code.visualstudio.com/
2. Klik "Download for Windows"
3. File: `VSCodeUserSetup-x64-x.x.x.exe`

### 5.2 Install VS Code

1. **Double-click** installer
2. **Accept License Agreement** - Klik "Next"
3. **Select Installation Location** - Klik "Next"
4. **Select Start Menu Folder** - Klik "Next"
5. **Select Additional Tasks**:
   - ✅ Add to PATH
   - ✅ Create a desktop icon
   - Klik "Next"
6. **Ready to Install** - Klik "Install"
7. Tunggu instalasi selesai
8. Klik "Finish"

### 5.3 Install Extension untuk PHP Development

1. **Buka VS Code**
2. Klik icon **Extensions** di sidebar kiri (atau `Ctrl+Shift+X`)
3. Install extension berikut:
   - **PHP Intelephense** (by Ben Mewburn)
   - **PHP Debug** (by Xdebug)
   - **PHP Namespace Resolver**
   - **CodeIgniter 4 Snippets** (jika ada)

---

## 6. Setup PATH Environment Variable (Keseluruhan)

Setelah semua tools terinstall, pastikan semua sudah di PATH:

### 6.1 Buka Environment Variables

1. Tekan `Windows Key + R`
2. Ketik: `sysdm.cpl`
3. Enter
4. Tab "Advanced" → "Environment Variables"

### 6.2 Edit PATH System Variable

Di bagian "System variables":
1. Cari variable `Path`
2. Klik "Edit"
3. Pastikan path berikut ada (tambah jika belum ada):
   ```
   C:\php
   C:\xampp\mysql\bin (jika menggunakan XAMPP)
   C:\Program Files\Git\cmd
   C:\Users\<Username>\AppData\Roaming\Composer\vendor\bin
   ```
4. Klik "OK" pada semua dialog

### 6.3 Restart Terminal

- Tutup semua Command Prompt dan Git Bash
- Buka kembali terminal baru
- Path sudah terupdate

---

## 7. Verifikasi Semua Tools

Buka **Git Bash** baru dan jalankan perintah berikut:

### 7.1 Cek Versi Semua Tools

```bash
# Cek Git
git --version

# Cek PHP
php -v

# Cek Composer
composer --version

# Cek MySQL
mysql --version
```

### 7.2 Test PHP Extension

```bash
php -m | grep -i "mysqli\|mbstring\|curl\|zip"
```

Pastikan output menampilkan:
- mysqli
- mbstring
- curl
- zip

---

## 8. Setup Project Aplikasi Kepegawaian

Setelah semua tools terinstall, setup project:

### 8.1 Clone/Buka Project

```bash
# Buka Git Bash
# Navigate ke folder project
cd /c/Users/<Username>/Project_2024/Kepegawaian-Pijar

# Atau clone dari repository
git clone <repository-url>
cd Kepegawaian-Pijar
```

### 8.2 Install Dependencies

```bash
composer install
```

### 8.3 Setup Environment

```bash
# Copy env file
cp env .env

# Edit .env dengan text editor
# Atau buka dengan VS Code:
code .env
```

### 8.4 Konfigurasi Database di .env

Edit file `.env`:

```env
database.default.hostname = localhost
database.default.database = kepegawaian_db
database.default.username = root
database.default.password = your_password
database.default.DBDriver = MySQLi
database.default.port = 3306
```

### 8.5 Buat Database

```bash
# Login ke MySQL
mysql -u root -p

# Di MySQL prompt:
CREATE DATABASE kepegawaian_db CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
EXIT;
```

### 8.6 Jalankan Migration & Seeder

```bash
# Generate encryption key
php spark key:generate

# Run migration
php spark migrate

# Run seeder
php spark db:seed DatabaseSeeder
```

### 8.7 Jalankan Aplikasi

```bash
php spark serve
```

Buka browser: http://localhost:8080

---

## Troubleshooting

### Git Bash tidak muncul di context menu

**Solusi:**
1. Buka Git Bash
2. Jalankan perintah:
   ```bash
   git config --global core.editor "code --wait"
   ```
3. Restart komputer

### PHP tidak ditemukan di command line

**Solusi:**
1. Pastikan PHP sudah di PATH
2. Restart terminal/komputer
3. Atau tambahkan manual ke PATH:
   - Buka Environment Variables
   - Edit PATH
   - Tambahkan: `C:\php`

### Composer tidak ditemukan

**Solusi:**
1. Install ulang Composer
2. Atau tambahkan manual ke PATH:
   - `C:\Users\<Username>\AppData\Roaming\Composer\vendor\bin`

### MySQL tidak bisa connect

**Solusi:**
1. Pastikan MySQL service berjalan:
   - Buka Services (Windows Key + R → `services.msc`)
   - Cari "MySQL80" atau "MySQL"
   - Pastikan status "Running"
   - Jika tidak, klik "Start"

2. Cek port 3306:
   ```bash
   netstat -an | findstr 3306
   ```

3. Test connection:
   ```bash
   mysql -u root -p
   ```

### XAMPP MySQL tidak start

**Solusi:**
1. Buka XAMPP Control Panel
2. Klik "Logs" pada MySQL
3. Cek error message
4. Biasanya karena port sudah digunakan:
   - Stop service lain yang menggunakan port 3306
   - Atau ubah port MySQL di XAMPP

### Permission denied pada folder writable

**Solusi:**
1. Klik kanan folder `writable`
2. Properties → Security
3. Edit permissions untuk user Anda
4. Atau jalankan Git Bash sebagai Administrator

---

## Tips & Best Practices

1. **Gunakan Git Bash untuk semua perintah terminal** - Lebih mirip Linux/Mac
2. **Install VS Code untuk editing code** - Support yang lebih baik untuk PHP
3. **Gunakan XAMPP jika pemula** - Lebih mudah setup
4. **Buat password MySQL yang kuat** - Jangan gunakan password kosong di production
5. **Backup database secara berkala** - Gunakan phpMyAdmin atau command line
6. **Update tools secara berkala** - Untuk security dan bug fixes

---

## Checklist Instalasi

Gunakan checklist ini untuk memastikan semua sudah terinstall:

- [ ] Git terinstall dan bisa digunakan (`git --version`)
- [ ] Git Bash bisa dibuka
- [ ] PHP terinstall dan di PATH (`php -v`)
- [ ] Extension PHP yang diperlukan sudah aktif
- [ ] Composer terinstall (`composer --version`)
- [ ] MySQL terinstall dan service berjalan
- [ ] MySQL bisa diakses (`mysql -u root -p`)
- [ ] VS Code terinstall (optional tapi recommended)
- [ ] Environment Variables PATH sudah dikonfigurasi
- [ ] Semua tools bisa diakses dari Git Bash

---

## Link Download

- **Git**: https://git-scm.com/download/win
- **PHP**: https://windows.php.net/download/
- **Composer**: https://getcomposer.org/download/
- **MySQL**: https://dev.mysql.com/downloads/installer/
- **XAMPP**: https://www.apachefriends.org/
- **VS Code**: https://code.visualstudio.com/

---

## Support

Jika mengalami masalah yang tidak tercakup di dokumentasi ini:

1. Cek log error (jika ada)
2. Google error message
3. Cek dokumentasi resmi tool yang bermasalah
4. Hubungi tim development

---

**Selamat! Semua tools sudah siap untuk development! 🚀**

