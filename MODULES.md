# Dokumentasi Modul - Aplikasi Kepegawaian

Dokumentasi ini menjelaskan detail setiap modul dalam aplikasi kepegawaian.

## Daftar Modul

1. [Modul Autentikasi](#1-modul-autentikasi)
2. [Modul Dashboard](#2-modul-dashboard)
3. [Modul Master Data](#3-modul-master-data)
4. [Modul Absensi](#4-modul-absensi)
5. [Modul Cuti](#5-modul-cuti)
6. [Modul Penggajian](#6-modul-penggajian)
7. [Modul Evaluasi Kinerja](#7-modul-evaluasi-kinerja)
8. [Modul Laporan](#8-modul-laporan)

---

## 1. Modul Autentikasi

**Controller**: `App\Controllers\Auth`  
**Model**: `App\Models\UserModel`  
**Views**: `app/Views/auth/`  
**Filter**: `App\Filters\AuthFilter`

### Fitur

1. **Login**
   - Form login dengan username/email dan password
   - Validasi input
   - Session management
   - Update last login

2. **Logout**
   - Destroy session
   - Redirect ke halaman login

3. **Profile**
   - Tampilkan profil user
   - Edit profil (opsional)

4. **Ganti Password**
   - Validasi password lama
   - Update password baru
   - Validasi password baru minimal 6 karakter

### Role-Based Access Control (RBAC)

Aplikasi memiliki 4 role:
- **admin**: Akses penuh ke semua modul
- **hr**: Akses ke modul master data, absensi, cuti, penggajian, dan laporan
- **manager**: Akses ke dashboard, absensi tim, persetujuan cuti, evaluasi kinerja
- **employee**: Akses ke dashboard personal, absensi, cuti

### Helper Functions

File: `app/Helpers/auth_helper.php`

- `isLoggedIn()`: Cek apakah user sudah login
- `userId()`: Get ID user yang sedang login
- `userRole()`: Get role user yang sedang login
- `isAdmin()`, `isHR()`, `isManager()`, `isEmployee()`: Cek role spesifik
- `hasRole($roles)`: Cek apakah user memiliki salah satu role
- `employeeId()`: Get employee ID dari user

---

## 2. Modul Dashboard

**Controller**: `App\Controllers\Dashboard`  
**Views**: `app/Views/dashboard/`

### Fitur

Dashboard berbeda untuk setiap role:

#### Dashboard Admin/HR
- Total karyawan aktif
- Total absensi hari ini
- Cuti pending yang perlu persetujuan
- Penggajian bulan ini

#### Dashboard Manager
- Absensi tim hari ini
- Cuti pending yang perlu persetujuan
- Evaluasi kinerja tim

#### Dashboard Employee
- Status absensi hari ini
- Riwayat cuti terbaru
- Informasi personal

---

## 3. Modul Master Data

**Controllers**: 
- `App\Controllers\Master\Departments`
- `App\Controllers\Master\Positions`
- `App\Controllers\Master\Employees`
- `App\Controllers\Master\Users`

**Models**:
- `App\Models\DepartmentModel`
- `App\Models\PositionModel`
- `App\Models\EmployeeModel`
- `App\Models\UserModel`

**Views**: `app/Views/master/`

### 3.1. Master Departemen

**Route**: `/master/departments`

**Fitur**:
- List semua departemen
- Tambah departemen baru
- Edit departemen
- Hapus departemen (soft delete)
- Filter dan pencarian

**Field**:
- Nama departemen
- Kode departemen (unique)
- Deskripsi
- Status aktif

### 3.2. Master Jabatan

**Route**: `/master/positions`

**Fitur**:
- List semua jabatan
- Tambah jabatan baru
- Edit jabatan
- Hapus jabatan (soft delete)
- Filter berdasarkan departemen

**Field**:
- Nama jabatan
- Kode jabatan (unique)
- Departemen (dropdown)
- Deskripsi
- Status aktif

### 3.3. Master Karyawan

**Route**: `/master/employees`

**Fitur**:
- List semua karyawan dengan pagination
- Tambah karyawan baru
- Upload foto karyawan
- Edit data karyawan
- Detail karyawan
- Hapus karyawan (soft delete)
- Filter berdasarkan departemen, jabatan, status

**Field**:
- NIK (Nomor Induk Karyawan) - unique
- Nama lengkap
- Email
- Telepon
- Alamat
- Tanggal lahir
- Tempat lahir
- Jenis kelamin
- Foto
- Departemen
- Jabatan
- Manager/Atasan
- Tanggal mulai bekerja
- Status (active, inactive, resigned)

### 3.4. Master Users

**Route**: `/master/users`

**Fitur**:
- List semua user
- Tambah user baru
- Edit user
- Aktif/nonaktif user
- Hapus user (soft delete)

**Field**:
- Username (unique)
- Email (unique)
- Password
- Role
- Employee (relasi ke karyawan)
- Status aktif

---

## 4. Modul Absensi

**Controller**: `App\Controllers\Attendance`  
**Model**: `App\Models\AttendanceModel`  
**Views**: `app/Views/attendance/`

### Fitur

1. **Check-in/Check-out**
   - Check-in untuk karyawan
   - Check-out untuk karyawan
   - Validasi sudah check-in sebelum check-out
   - Geofencing (opsional) untuk lokasi absensi

2. **Riwayat Absensi**
   - Riwayat absensi per karyawan
   - Filter berdasarkan tanggal
   - Status: present, late, absent, half_day

3. **Laporan Absensi**
   - Laporan absensi harian
   - Laporan absensi bulanan
   - Laporan per departemen
   - Rekapitulasi kehadiran

### Route

- `GET /attendance` - Halaman absensi
- `POST /attendance/checkin` - Proses check-in
- `POST /attendance/checkout` - Proses check-out
- `GET /attendance/history` - Riwayat absensi
- `GET /attendance/report` - Laporan absensi

---

## 5. Modul Cuti

**Controller**: `App\Controllers\Leave`  
**Models**: 
- `App\Models\LeaveModel`
- `App\Models\LeaveQuotaModel`
**Views**: `app/Views/leave/`

### Fitur

1. **Pengajuan Cuti**
   - Form pengajuan cuti oleh karyawan
   - Validasi kuota cuti
   - Hitung otomatis jumlah hari cuti

2. **Persetujuan Cuti**
   - Manager/HR dapat approve/reject cuti
   - Notifikasi untuk pengajuan dan persetujuan
   - Alasan rejection (opsional)

3. **Manajemen Kuota Cuti**
   - Kuota cuti per tahun (default 12 hari)
   - Tracking penggunaan kuota
   - Update sisa kuota otomatis

4. **Riwayat Cuti**
   - Riwayat semua cuti karyawan
   - Filter berdasarkan status
   - Filter berdasarkan periode

### Jenis Cuti

- Annual (Cuti tahunan)
- Sick (Cuti sakit)
- Personal (Cuti pribadi)
- Other (Lainnya)

### Status Cuti

- Pending (Menunggu persetujuan)
- Approved (Disetujui)
- Rejected (Ditolak)
- Cancelled (Dibatalkan)

### Route

- `GET /leave` - List cuti
- `GET /leave/create` - Form pengajuan cuti
- `POST /leave/store` - Simpan pengajuan cuti
- `GET /leave/show/:id` - Detail cuti
- `POST /leave/approve/:id` - Approve cuti
- `POST /leave/reject/:id` - Reject cuti
- `GET /leave/history` - Riwayat cuti

---

## 6. Modul Penggajian

**Controller**: `App\Controllers\Payroll`  
**Models**:
- `App\Models\PayrollModel`
- `App\Models\SalaryComponentModel`
**Views**: `app/Views/payroll/`

### Fitur

1. **Master Komponen Gaji**
   - Gaji pokok
   - Tunjangan (transport, makan, dll)
   - Potongan (BPJS, pajak, dll)
   - Bonus
   - Lembur

2. **Generate Slip Gaji**
   - Generate gaji bulanan per karyawan
   - Kalkulasi otomatis berdasarkan komponen gaji
   - Hitung berdasarkan absensi
   - Generate untuk semua karyawan sekaligus

3. **Slip Gaji**
   - Tampilkan slip gaji
   - Export ke PDF
   - Detail komponen gaji

4. **Riwayat Gaji**
   - Riwayat gaji per karyawan
   - Filter berdasarkan periode

### Route

- `GET /payroll` - List penggajian
- `GET /payroll/generate` - Form generate gaji
- `POST /payroll/generate` - Proses generate gaji
- `GET /payroll/show/:id` - Detail gaji
- `GET /payroll/slip/:id` - Slip gaji PDF
- `GET /payroll/history` - Riwayat gaji

---

## 7. Modul Evaluasi Kinerja

**Controller**: `App\Controllers\Performance`  
**Model**: `App\Models\PerformanceModel`  
**Views**: `app/Views/performance/`

### Fitur

1. **Form Evaluasi**
   - Evaluasi oleh manager/supervisor
   - Penilaian pada beberapa aspek:
     - Kualitas kerja (0-100)
     - Kuantitas kerja (0-100)
     - Kehadiran (0-100)
     - Kerja tim (0-100)
     - Inisiatif (0-100)
   - Total skor (rata-rata)
   - Komentar
   - Kekuatan
   - Area perbaikan

2. **Riwayat Evaluasi**
   - Riwayat evaluasi per karyawan
   - Filter berdasarkan periode

### Route

- `GET /performance` - List evaluasi
- `GET /performance/create` - Form evaluasi
- `POST /performance/store` - Simpan evaluasi
- `GET /performance/show/:id` - Detail evaluasi
- `GET /performance/edit/:id` - Edit evaluasi
- `POST /performance/update/:id` - Update evaluasi
- `GET /performance/history` - Riwayat evaluasi

---

## 8. Modul Laporan

**Controller**: `App\Controllers\Reports`  
**Views**: `app/Views/reports/`

### Fitur

1. **Laporan Karyawan**
   - List semua karyawan
   - Filter berdasarkan departemen, jabatan, status
   - Export ke Excel/PDF

2. **Laporan Absensi**
   - Laporan absensi harian/bulanan
   - Filter berdasarkan departemen, periode
   - Rekapitulasi kehadiran
   - Export ke Excel/PDF

3. **Laporan Penggajian**
   - Laporan penggajian per periode
   - Filter berdasarkan bulan, tahun
   - Export ke Excel/PDF

4. **Laporan Cuti**
   - Laporan cuti per periode
   - Filter berdasarkan status, departemen
   - Export ke Excel/PDF

5. **Laporan Evaluasi Kinerja**
   - Laporan evaluasi kinerja
   - Filter berdasarkan periode
   - Export ke Excel/PDF

### Export Format

- Excel (.xlsx) menggunakan PhpSpreadsheet
- PDF (.pdf) menggunakan DomPDF

### Route

- `GET /reports` - Halaman laporan
- `GET /reports/employees` - Laporan karyawan
- `GET /reports/attendance` - Laporan absensi
- `GET /reports/payroll` - Laporan penggajian
- `GET /reports/leave` - Laporan cuti
- `GET /reports/performance` - Laporan evaluasi
- `GET /reports/export/:type/:format` - Export laporan

---

## Pembagian Tugas Tim

### 1. Ina
- ✅ Modul Autentikasi & Pengguna (Auth)
- ✅ Modul Dashboard

### 2. Jul
- ⏳ Modul Master Data
- ⏳ Modul Absensi (Attendance)

### 3. Jes
- ⏳ Modul Cuti (Leave)
- ⏳ Modul Evaluasi Kinerja (Performance)

### 4. Fiq
- ⏳ Modul Penggajian (Payroll)
- ⏳ Modul Laporan (Reports)

---

## Catatan Pengembangan

1. Semua modul menggunakan filter `auth` untuk proteksi route
2. Implementasi pagination untuk data yang banyak
3. Validasi input di semua form
4. Soft delete untuk data yang bisa dihapus
5. Audit log untuk perubahan penting (opsional)

