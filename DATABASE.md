# Dokumentasi Database - Aplikasi Kepegawaian

## Struktur Database

Aplikasi ini menggunakan MySQL database dengan struktur tabel sebagai berikut:

## Tabel Database

### 1. users
Tabel untuk menyimpan data user/akun sistem.

| Field | Type | Constraint | Keterangan |
|-------|------|------------|------------|
| id | INT | PRIMARY KEY, AUTO_INCREMENT | ID User |
| username | VARCHAR(100) | UNIQUE, NOT NULL | Username untuk login |
| email | VARCHAR(100) | UNIQUE, NOT NULL | Email user |
| password | VARCHAR(255) | NOT NULL | Password (hashed) |
| role | ENUM | NOT NULL | Role: admin, hr, manager, employee |
| employee_id | INT | FOREIGN KEY, NULL | Relasi ke tabel employees |
| is_active | TINYINT(1) | DEFAULT 1 | Status aktif (1=aktif, 0=nonaktif) |
| last_login | DATETIME | NULL | Waktu login terakhir |
| created_at | DATETIME | NULL | Waktu dibuat |
| updated_at | DATETIME | NULL | Waktu diupdate |
| deleted_at | DATETIME | NULL | Waktu dihapus (soft delete) |

**Index:**
- PRIMARY KEY: id
- INDEX: employee_id
- UNIQUE: username, email

---

### 2. departments
Tabel untuk menyimpan data departemen.

| Field | Type | Constraint | Keterangan |
|-------|------|------------|------------|
| id | INT | PRIMARY KEY, AUTO_INCREMENT | ID Departemen |
| name | VARCHAR(100) | NOT NULL | Nama departemen |
| code | VARCHAR(20) | UNIQUE, NOT NULL | Kode departemen |
| description | TEXT | NULL | Deskripsi departemen |
| is_active | TINYINT(1) | DEFAULT 1 | Status aktif |
| created_at | DATETIME | NULL | Waktu dibuat |
| updated_at | DATETIME | NULL | Waktu diupdate |
| deleted_at | DATETIME | NULL | Waktu dihapus (soft delete) |

**Index:**
- PRIMARY KEY: id
- UNIQUE: code

---

### 3. positions
Tabel untuk menyimpan data jabatan/posisi.

| Field | Type | Constraint | Keterangan |
|-------|------|------------|------------|
| id | INT | PRIMARY KEY, AUTO_INCREMENT | ID Jabatan |
| name | VARCHAR(100) | NOT NULL | Nama jabatan |
| code | VARCHAR(20) | UNIQUE, NOT NULL | Kode jabatan |
| department_id | INT | FOREIGN KEY, NOT NULL | Relasi ke tabel departments |
| description | TEXT | NULL | Deskripsi jabatan |
| is_active | TINYINT(1) | DEFAULT 1 | Status aktif |
| created_at | DATETIME | NULL | Waktu dibuat |
| updated_at | DATETIME | NULL | Waktu diupdate |
| deleted_at | DATETIME | NULL | Waktu dihapus (soft delete) |

**Index:**
- PRIMARY KEY: id
- INDEX: department_id
- UNIQUE: code

**Foreign Key:**
- department_id → departments(id)

---

### 4. employees
Tabel untuk menyimpan data karyawan.

| Field | Type | Constraint | Keterangan |
|-------|------|------------|------------|
| id | INT | PRIMARY KEY, AUTO_INCREMENT | ID Karyawan |
| nik | VARCHAR(50) | UNIQUE, NOT NULL | Nomor Induk Karyawan |
| name | VARCHAR(100) | NOT NULL | Nama lengkap |
| email | VARCHAR(100) | NULL | Email karyawan |
| phone | VARCHAR(20) | NULL | Nomor telepon |
| address | TEXT | NULL | Alamat |
| birth_date | DATE | NULL | Tanggal lahir |
| birth_place | VARCHAR(100) | NULL | Tempat lahir |
| gender | ENUM('L','P') | NULL | Jenis kelamin |
| photo | VARCHAR(255) | NULL | Path foto karyawan |
| department_id | INT | FOREIGN KEY, NOT NULL | Relasi ke tabel departments |
| position_id | INT | FOREIGN KEY, NOT NULL | Relasi ke tabel positions |
| manager_id | INT | FOREIGN KEY, NULL | Relasi ke tabel employees (atasan) |
| hire_date | DATE | NULL | Tanggal mulai bekerja |
| status | ENUM | DEFAULT 'active' | Status: active, inactive, resigned |
| is_active | TINYINT(1) | DEFAULT 1 | Status aktif |
| created_at | DATETIME | NULL | Waktu dibuat |
| updated_at | DATETIME | NULL | Waktu diupdate |
| deleted_at | DATETIME | NULL | Waktu dihapus (soft delete) |

**Index:**
- PRIMARY KEY: id
- INDEX: department_id
- INDEX: position_id
- INDEX: manager_id
- UNIQUE: nik

**Foreign Keys:**
- department_id → departments(id)
- position_id → positions(id)
- manager_id → employees(id)

---

### 5. attendances
Tabel untuk menyimpan data absensi.

| Field | Type | Constraint | Keterangan |
|-------|------|------------|------------|
| id | INT | PRIMARY KEY, AUTO_INCREMENT | ID Absensi |
| employee_id | INT | FOREIGN KEY, NOT NULL | Relasi ke tabel employees |
| attendance_date | DATE | NOT NULL | Tanggal absensi |
| check_in | DATETIME | NULL | Waktu check-in |
| check_out | DATETIME | NULL | Waktu check-out |
| status | ENUM | DEFAULT 'present' | Status: present, late, absent, half_day |
| check_in_latitude | VARCHAR(50) | NULL | Latitude check-in (geofencing) |
| check_in_longitude | VARCHAR(50) | NULL | Longitude check-in |
| check_out_latitude | VARCHAR(50) | NULL | Latitude check-out |
| check_out_longitude | VARCHAR(50) | NULL | Longitude check-out |
| notes | TEXT | NULL | Catatan |
| created_at | DATETIME | NULL | Waktu dibuat |
| updated_at | DATETIME | NULL | Waktu diupdate |

**Index:**
- PRIMARY KEY: id
- UNIQUE: (employee_id, attendance_date)

**Foreign Key:**
- employee_id → employees(id)

---

### 6. leaves
Tabel untuk menyimpan data cuti.

| Field | Type | Constraint | Keterangan |
|-------|------|------------|------------|
| id | INT | PRIMARY KEY, AUTO_INCREMENT | ID Cuti |
| employee_id | INT | FOREIGN KEY, NOT NULL | Relasi ke tabel employees |
| leave_type | ENUM | DEFAULT 'annual' | Jenis: annual, sick, personal, other |
| start_date | DATE | NOT NULL | Tanggal mulai cuti |
| end_date | DATE | NOT NULL | Tanggal selesai cuti |
| days | INT | NOT NULL | Jumlah hari cuti |
| reason | TEXT | NOT NULL | Alasan cuti |
| status | ENUM | DEFAULT 'pending' | Status: pending, approved, rejected, cancelled |
| approved_by | INT | FOREIGN KEY, NULL | Relasi ke tabel users (yang approve) |
| approved_at | DATETIME | NULL | Waktu disetujui |
| rejection_reason | TEXT | NULL | Alasan ditolak |
| created_at | DATETIME | NULL | Waktu dibuat |
| updated_at | DATETIME | NULL | Waktu diupdate |

**Index:**
- PRIMARY KEY: id
- INDEX: employee_id
- INDEX: status

**Foreign Keys:**
- employee_id → employees(id)
- approved_by → users(id)

---

### 7. leave_quotas
Tabel untuk menyimpan kuota cuti karyawan per tahun.

| Field | Type | Constraint | Keterangan |
|-------|------|------------|------------|
| id | INT | PRIMARY KEY, AUTO_INCREMENT | ID Kuota |
| employee_id | INT | FOREIGN KEY, NOT NULL | Relasi ke tabel employees |
| year | INT(4) | NOT NULL | Tahun |
| annual_quota | INT | DEFAULT 12 | Kuota cuti tahunan |
| used_quota | INT | DEFAULT 0 | Kuota yang sudah digunakan |
| remaining_quota | INT | DEFAULT 12 | Sisa kuota |
| created_at | DATETIME | NULL | Waktu dibuat |
| updated_at | DATETIME | NULL | Waktu diupdate |

**Index:**
- PRIMARY KEY: id
- UNIQUE: (employee_id, year)

**Foreign Key:**
- employee_id → employees(id)

---

### 8. salaries
Tabel untuk menyimpan data penggajian.

| Field | Type | Constraint | Keterangan |
|-------|------|------------|------------|
| id | INT | PRIMARY KEY, AUTO_INCREMENT | ID Gaji |
| employee_id | INT | FOREIGN KEY, NOT NULL | Relasi ke tabel employees |
| period_month | INT(2) | NOT NULL | Bulan (1-12) |
| period_year | INT(4) | NOT NULL | Tahun |
| basic_salary | DECIMAL(15,2) | DEFAULT 0.00 | Gaji pokok |
| allowances | DECIMAL(15,2) | DEFAULT 0.00 | Tunjangan |
| deductions | DECIMAL(15,2) | DEFAULT 0.00 | Potongan |
| overtime | DECIMAL(15,2) | DEFAULT 0.00 | Lembur |
| bonus | DECIMAL(15,2) | DEFAULT 0.00 | Bonus |
| total_working_days | INT | DEFAULT 0 | Total hari kerja |
| total_attendance | INT | DEFAULT 0 | Total kehadiran |
| total_absent | INT | DEFAULT 0 | Total absen |
| gross_salary | DECIMAL(15,2) | DEFAULT 0.00 | Gaji kotor |
| net_salary | DECIMAL(15,2) | DEFAULT 0.00 | Gaji bersih |
| status | ENUM | DEFAULT 'draft' | Status: draft, paid, cancelled |
| paid_at | DATETIME | NULL | Waktu dibayar |
| created_at | DATETIME | NULL | Waktu dibuat |
| updated_at | DATETIME | NULL | Waktu diupdate |

**Index:**
- PRIMARY KEY: id
- UNIQUE: (employee_id, period_month, period_year)

**Foreign Key:**
- employee_id → employees(id)

---

### 9. salary_components
Tabel untuk menyimpan komponen gaji karyawan.

| Field | Type | Constraint | Keterangan |
|-------|------|------------|------------|
| id | INT | PRIMARY KEY, AUTO_INCREMENT | ID Komponen |
| employee_id | INT | FOREIGN KEY, NOT NULL | Relasi ke tabel employees |
| component_type | ENUM | NOT NULL | Jenis: basic_salary, allowance, deduction, bonus |
| component_name | VARCHAR(100) | NOT NULL | Nama komponen |
| amount | DECIMAL(15,2) | DEFAULT 0.00 | Jumlah |
| is_active | TINYINT(1) | DEFAULT 1 | Status aktif |
| effective_from | DATE | NOT NULL | Berlaku dari |
| effective_to | DATE | NULL | Berlaku sampai |
| created_at | DATETIME | NULL | Waktu dibuat |
| updated_at | DATETIME | NULL | Waktu diupdate |

**Index:**
- PRIMARY KEY: id
- INDEX: employee_id

**Foreign Key:**
- employee_id → employees(id)

---

### 10. performance_evaluations
Tabel untuk menyimpan data evaluasi kinerja.

| Field | Type | Constraint | Keterangan |
|-------|------|------------|------------|
| id | INT | PRIMARY KEY, AUTO_INCREMENT | ID Evaluasi |
| employee_id | INT | FOREIGN KEY, NOT NULL | Relasi ke tabel employees |
| evaluator_id | INT | FOREIGN KEY, NOT NULL | Relasi ke tabel users (penilai) |
| evaluation_period | VARCHAR(50) | NOT NULL | Periode evaluasi |
| evaluation_date | DATE | NOT NULL | Tanggal evaluasi |
| work_quality | DECIMAL(5,2) | DEFAULT 0.00 | Nilai kualitas kerja (0-100) |
| work_quantity | DECIMAL(5,2) | DEFAULT 0.00 | Nilai kuantitas kerja (0-100) |
| attendance | DECIMAL(5,2) | DEFAULT 0.00 | Nilai kehadiran (0-100) |
| teamwork | DECIMAL(5,2) | DEFAULT 0.00 | Nilai kerja tim (0-100) |
| initiative | DECIMAL(5,2) | DEFAULT 0.00 | Nilai inisiatif (0-100) |
| total_score | DECIMAL(5,2) | DEFAULT 0.00 | Total skor |
| comments | TEXT | NULL | Komentar |
| strengths | TEXT | NULL | Kekuatan |
| improvements | TEXT | NULL | Perbaikan yang dibutuhkan |
| status | ENUM | DEFAULT 'draft' | Status: draft, completed |
| created_at | DATETIME | NULL | Waktu dibuat |
| updated_at | DATETIME | NULL | Waktu diupdate |

**Index:**
- PRIMARY KEY: id
- INDEX: employee_id
- INDEX: evaluator_id

**Foreign Keys:**
- employee_id → employees(id)
- evaluator_id → users(id)

---

### 11. work_schedules
Tabel untuk menyimpan jadwal kerja.

| Field | Type | Constraint | Keterangan |
|-------|------|------------|------------|
| id | INT | PRIMARY KEY, AUTO_INCREMENT | ID Jadwal |
| employee_id | INT | FOREIGN KEY, NULL | Relasi ke tabel employees (null = untuk departemen) |
| department_id | INT | FOREIGN KEY, NULL | Relasi ke tabel departments (null = untuk individual) |
| day_of_week | ENUM | NOT NULL | Hari: monday, tuesday, wednesday, thursday, friday, saturday, sunday |
| work_start | TIME | NOT NULL | Jam mulai kerja |
| work_end | TIME | NOT NULL | Jam selesai kerja |
| break_start | TIME | NULL | Jam mulai istirahat |
| break_end | TIME | NULL | Jam selesai istirahat |
| is_active | TINYINT(1) | DEFAULT 1 | Status aktif |
| created_at | DATETIME | NULL | Waktu dibuat |
| updated_at | DATETIME | NULL | Waktu diupdate |

**Index:**
- PRIMARY KEY: id
- INDEX: employee_id
- INDEX: department_id

**Foreign Keys:**
- employee_id → employees(id)
- department_id → departments(id)

---

## Relasi Antar Tabel

```
users
  └── employee_id → employees.id

employees
  ├── department_id → departments.id
  ├── position_id → positions.id
  └── manager_id → employees.id (self reference)

positions
  └── department_id → departments.id

attendances
  └── employee_id → employees.id

leaves
  ├── employee_id → employees.id
  └── approved_by → users.id

leave_quotas
  └── employee_id → employees.id

salaries
  └── employee_id → employees.id

salary_components
  └── employee_id → employees.id

performance_evaluations
  ├── employee_id → employees.id
  └── evaluator_id → users.id

work_schedules
  ├── employee_id → employees.id
  └── department_id → departments.id
```

## Catatan Penting

1. Semua tabel menggunakan **soft delete** (kecuali beberapa yang tidak perlu)
2. Semua tabel memiliki `created_at` dan `updated_at` untuk audit
3. Foreign key constraints harus di-enable untuk menjaga integritas data
4. Pastikan menggunakan charset `utf8mb4` untuk mendukung emoji dan karakter khusus

## Backup Database

Untuk backup database, gunakan perintah:

```bash
mysqldump -u username -p kepegawaian_db > backup_$(date +%Y%m%d).sql
```

Untuk restore:

```bash
mysql -u username -p kepegawaian_db < backup_20241129.sql
```

