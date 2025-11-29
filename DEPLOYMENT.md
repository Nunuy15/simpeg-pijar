# Panduan Deployment - Aplikasi Kepegawaian

Panduan ini menjelaskan langkah-langkah untuk melakukan deployment aplikasi kepegawaian ke server production.

## Persyaratan Server

### Minimum Requirements
- **PHP**: 8.0 atau lebih tinggi
- **MySQL**: 5.7 atau lebih tinggi (atau MariaDB 10.2+)
- **Web Server**: Apache 2.4+ atau Nginx 1.18+
- **Composer**: Versi terbaru
- **Memory**: Minimal 512MB PHP memory limit

### PHP Extensions yang Diperlukan
- php-mysql
- php-mbstring
- php-xml
- php-curl
- php-zip
- php-gd (untuk image processing)

## Langkah Deployment

### 1. Persiapan Server

#### Install PHP Extensions
```bash
# Ubuntu/Debian
sudo apt-get update
sudo apt-get install php8.0 php8.0-mysql php8.0-mbstring php8.0-xml php8.0-curl php8.0-zip php8.0-gd

# CentOS/RHEL
sudo yum install php80 php80-mysqlnd php80-mbstring php80-xml php80-curl php80-zip php80-gd
```

#### Install Composer
```bash
curl -sS https://getcomposer.org/installer | php
sudo mv composer.phar /usr/local/bin/composer
```

### 2. Upload File ke Server

#### Menggunakan Git (Recommended)
```bash
cd /var/www/html
git clone https://your-repository-url.git kepegawaian
cd kepegawaian
```

#### Atau menggunakan FTP/SFTP
- Upload semua file ke direktori web server
- Pastikan struktur folder tetap sama

### 3. Konfigurasi Environment

```bash
# Copy file env ke .env
cp env .env

# Edit file .env untuk production
nano .env
```

**Konfigurasi `.env` untuk production:**

```env
# Environment
CI_ENVIRONMENT = production

# App
app.baseURL = 'https://yourdomain.com/'
app.forceGlobalSecureRequests = true

# Database
database.default.hostname = localhost
database.default.database = kepegawaian_db
database.default.username = your_db_user
database.default.password = your_db_password
database.default.DBDriver = MySQLi
database.default.port = 3306

# Encryption Key (generate baru untuk production)
encryption.key = 'your-encryption-key-here'

# Session
session.driver = 'CodeIgniter\Session\Handlers\DatabaseHandler'
session.savePath = 'ci_sessions'
```

**Generate Encryption Key:**
```bash
php spark key:generate
```

### 4. Install Dependencies

```bash
# Install dependencies menggunakan composer
composer install --no-dev --optimize-autoloader
```

### 5. Setup Database

#### Buat Database
```bash
mysql -u root -p
```

```sql
CREATE DATABASE kepegawaian_db CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
CREATE USER 'kepegawaian_user'@'localhost' IDENTIFIED BY 'strong_password';
GRANT ALL PRIVILEGES ON kepegawaian_db.* TO 'kepegawaian_user'@'localhost';
FLUSH PRIVILEGES;
EXIT;
```

#### Jalankan Migration
```bash
php spark migrate
```

#### Jalankan Seeder (Opsional)
```bash
php spark db:seed DatabaseSeeder
```

### 6. Setup Permissions

```bash
# Set permission untuk folder writable
chmod -R 775 writable/
chown -R www-data:www-data writable/

# Set permission untuk folder uploads
chmod -R 775 writable/uploads/
chown -R www-data:www-data writable/uploads/

# Set permission untuk folder public/assets (jika diperlukan)
chmod -R 755 public/
```

### 7. Konfigurasi Web Server

#### Apache

**File: `/etc/apache2/sites-available/kepegawaian.conf`**

```apache
<VirtualHost *:80>
    ServerName yourdomain.com
    ServerAlias www.yourdomain.com
    
    DocumentRoot /var/www/html/kepegawaian/public
    
    <Directory /var/www/html/kepegawaian/public>
        Options -Indexes +FollowSymLinks
        AllowOverride All
        Require all granted
    </Directory>
    
    ErrorLog ${APACHE_LOG_DIR}/kepegawaian_error.log
    CustomLog ${APACHE_LOG_DIR}/kepegawaian_access.log combined
</VirtualHost>
```

**Enable mod_rewrite:**
```bash
sudo a2enmod rewrite
sudo a2ensite kepegawaian.conf
sudo systemctl restart apache2
```

#### Nginx

**File: `/etc/nginx/sites-available/kepegawaian`**

```nginx
server {
    listen 80;
    server_name yourdomain.com www.yourdomain.com;
    root /var/www/html/kepegawaian/public;
    index index.php index.html;

    charset utf-8;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location = /favicon.ico { access_log off; log_not_found off; }
    location = /robots.txt  { access_log off; log_not_found off; }

    error_page 404 /index.php;

    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.0-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
    }

    location ~ /\.(?!well-known).* {
        deny all;
    }
}
```

**Enable site:**
```bash
sudo ln -s /etc/nginx/sites-available/kepegawaian /etc/nginx/sites-enabled/
sudo nginx -t
sudo systemctl restart nginx
```

### 8. Setup SSL (HTTPS)

**Menggunakan Let's Encrypt (Certbot):**
```bash
sudo apt-get install certbot python3-certbot-apache
# atau untuk nginx:
sudo apt-get install certbot python3-certbot-nginx

sudo certbot --apache -d yourdomain.com -d www.yourdomain.com
# atau untuk nginx:
sudo certbot --nginx -d yourdomain.com -d www.yourdomain.com
```

### 9. Optimasi Production

#### Disable Debug Toolbar
File: `app/Config/Filters.php`
```php
'after' => [
    // 'toolbar', // Comment atau hapus ini
],
```

#### Enable OPcache
File: `php.ini`
```ini
opcache.enable=1
opcache.memory_consumption=128
opcache.interned_strings_buffer=8
opcache.max_accelerated_files=10000
opcache.revalidate_freq=2
opcache.fast_shutdown=1
```

#### Enable Gzip Compression
**Apache (.htaccess di public folder):**
```apache
<IfModule mod_deflate.c>
    AddOutputFilterByType DEFLATE text/html text/plain text/xml text/css text/javascript application/javascript
</IfModule>
```

**Nginx:**
```nginx
gzip on;
gzip_types text/plain text/css application/json application/javascript text/xml application/xml application/xml+rss text/javascript;
```

### 10. Setup Cron Job (Opsional)

Untuk task otomatis (jika diperlukan):

```bash
# Edit crontab
crontab -e

# Contoh: Backup database setiap hari jam 2 pagi
0 2 * * * /usr/bin/mysqldump -u db_user -p'password' kepegawaian_db > /backup/db_$(date +\%Y\%m\%d).sql
```

### 11. Monitoring dan Logging

#### Setup Log Rotation
File: `/etc/logrotate.d/kepegawaian`

```
/var/www/html/kepegawaian/writable/logs/*.log {
    daily
    missingok
    rotate 14
    compress
    delaycompress
    notifempty
    create 0640 www-data www-data
    sharedscripts
}
```

### 12. Backup Strategy

#### Database Backup
```bash
#!/bin/bash
# backup_db.sh

DB_NAME="kepegawaian_db"
DB_USER="db_user"
DB_PASS="db_password"
BACKUP_DIR="/backup/database"
DATE=$(date +%Y%m%d_%H%M%S)

mysqldump -u $DB_USER -p$DB_PASS $DB_NAME | gzip > $BACKUP_DIR/db_backup_$DATE.sql.gz

# Hapus backup lebih dari 30 hari
find $BACKUP_DIR -name "db_backup_*.sql.gz" -mtime +30 -delete
```

#### File Backup
```bash
#!/bin/bash
# backup_files.sh

SOURCE_DIR="/var/www/html/kepegawaian"
BACKUP_DIR="/backup/files"
DATE=$(date +%Y%m%d_%H%M%S)

tar -czf $BACKUP_DIR/files_backup_$DATE.tar.gz -C $SOURCE_DIR .

# Hapus backup lebih dari 30 hari
find $BACKUP_DIR -name "files_backup_*.tar.gz" -mtime +30 -delete
```

### 13. Security Checklist

- [ ] Ganti default password untuk semua user
- [ ] Pastikan file `.env` tidak bisa diakses dari web
- [ ] Set permission yang tepat untuk file dan folder
- [ ] Enable firewall (UFW)
- [ ] Setup fail2ban untuk proteksi brute force
- [ ] Enable HTTPS/SSL
- [ ] Disable PHP error display di production
- [ ] Setup regular backup
- [ ] Update sistem operasi dan software secara berkala

### 14. Troubleshooting

#### Error: 500 Internal Server Error
- Cek file log: `writable/logs/log-*.php`
- Cek permission folder `writable/`
- Cek konfigurasi PHP error log

#### Error: Database Connection Failed
- Cek kredensial database di file `.env`
- Pastikan database server running
- Cek firewall tidak memblokir koneksi

#### Error: Permission Denied
- Cek ownership file dan folder
- Pastikan web server user (www-data/nginx) memiliki akses

## Post-Deployment

1. Test semua fitur aplikasi
2. Setup monitoring (optional)
3. Dokumentasikan kredensial dan informasi server
4. Setup backup otomatis
5. Notifikasi tim tentang deployment

## Rollback

Jika terjadi masalah, lakukan rollback:

```bash
# Restore database
mysql -u db_user -p kepegawaian_db < backup_previous.sql

# Restore files (jika diperlukan)
cd /var/www/html
mv kepegawaian kepegawaian_broken
tar -xzf backup_files.tar.gz
```

