# APLIKASI ANJAB, ABK DAN EVJAB

Sistem Informasi Manajemen Analisis Jabatan (Anjab), Analisis Beban Kerja (ABK), dan Evaluasi Jabatan (Evjab) berbasis web menggunakan Framework CodeIgniter 4.

## 📋 Deskripsi

Aplikasi ini dirancang untuk mendukung pelaksanaan:
- **Analisis Jabatan (Anjab)** dan **Analisis Beban Kerja (ABK)** berpedoman pada Peraturan Menteri PANRB Nomor 1 Tahun 2020
- **Evaluasi Jabatan (Evjab)** berpedoman pada Peraturan Menteri PANRB Nomor 34 Tahun 2011 dan Nomor 39 Tahun 2013

## 🔧 Spesifikasi Teknis

- **Framework**: CodeIgniter 4
- **Database**: MySQL / MariaDB
- **Arsitektur**: MVC (Model-View-Controller)
- **Autentikasi**: Session-based authentication
- **Otorisasi**: Role-Based Access Control (RBAC) multi-level
- **Export**: PDF (Dompdf), XLS (PhpSpreadsheet), DOC (PHPWord)

## 👥 User Roles

### Level 1 - Administrator
- **Username**: admin
- **Password**: admin
- **Kewenangan**: Mengelola seluruh sistem, CRUD user, pengaturan global

### Level 2 - Admin Perangkat Daerah
- **Kewenangan**: Input Data Jabatan, Anjab, ABK, Evjab, Data Pegawai

### Level 3 - Admin Kepala Perangkat Daerah
- **Kewenangan**: Validasi dan persetujuan data Anjab, ABK, Evjab

## 📁 Struktur Folder

```
/workspace
├── app/
│   ├── Config/          # Konfigurasi aplikasi
│   ├── Controllers/     # Controller (Auth, Dashboard, dll)
│   ├── Models/          # Model database
│   ├── Views/           # View templates
│   │   ├── layouts/     # Layout utama
│   │   ├── auth/        # Halaman login
│   │   ├── dashboard/   # Dashboard
│   │   ├── jabatan/     # Data Jabatan
│   │   ├── anjab/       # Analisis Jabatan
│   │   ├── abk/         # Analisis Beban Kerja
│   │   ├── evjab/       # Evaluasi Jabatan
│   │   ├── laporan/     # Laporan
│   │   └── pegawai/     # Data Pegawai
│   └── Filters/         # Authentication & Role filters
├── public/              # Public assets
├── writable/            # Writable directory
├── database_schema.sql  # Database schema lengkap
└── composer.json        # Composer dependencies
```

## 🗄️ Database Schema

Database terdiri dari tabel-tabel berikut:

### Master Data
- `roles` - Role-based access control
- `users` - Data pengguna sistem
- `perangkat_daerah` - Data perangkat daerah
- `unit_kerja` - Unit kerja organisasi
- `jabatan` - Data jabatan (Struktural, Fungsional, Pelaksana)
- `pegawai` - Data pegawai

### Analisis
- `anjab` - Analisis Jabatan (15 komponen sesuai PermenPANRB 1/2020)
- `abk` - Analisis Beban Kerja dengan perhitungan otomatis

### Evaluasi
- `evjab_struktural` - Evaluasi Jabatan Struktural (6 faktor)
- `evjab_fungsional` - Evaluasi Jabatan Fungsional (9 faktor)
- `tingkat_faktor` - Referensi tingkat faktor evaluasi

### Sistem
- `laporan` - History laporan yang di-generate
- `sistem_pengaturan` - Pengaturan sistem
- `activity_logs` - Audit trail aktivitas

## 🚀 Instalasi

### Prerequisites
- PHP >= 7.4
- MySQL / MariaDB
- Composer
- Web server (Apache/Nginx)

### Langkah Instalasi

1. **Clone atau extract project**
```bash
cd /workspace
```

2. **Install dependencies**
```bash
composer install
```

3. **Buat database**
```sql
CREATE DATABASE anjab_abk_evjab;
```

4. **Import database schema**
```bash
mysql -u root -p anjab_abk_evjab < database_schema.sql
```

5. **Konfigurasi database**
Edit file `app/Config/Database.php`:
```php
public $default = [
    'hostname' => 'localhost',
    'username' => 'root',
    'password' => 'your_password',
    'database' => 'anjab_abk_evjab',
];
```

6. **Set permissions**
```bash
chmod -R 777 writable/
```

7. **Akses aplikasi**
```
http://localhost/anjab-evjab
```

## 📊 Fitur Utama

### 1. Data Jabatan
- Jabatan Struktural/Manajerial (Eselon/Non Eselon)
- Jabatan Fungsional (referensi PermenPANRB 1/2023)
- Jabatan Pelaksana (referensi KepmenPANRB 11/2024)

### 2. Analisis Jabatan (Anjab)
15 komponen sesuai PermenPANRB 1/2020:
- Identitas, Ikhtisar Jabatan, Tugas Pokok
- Hasil Kerja, Bahan Kerja, Perangkat Kerja
- Tanggung Jawab, Wewenang, Korelasi Jabatan
- Kondisi Lingkungan Kerja, Risiko Bahaya
- Syarat Jabatan (7 aspek)
- Prestasi Kerja, Kelas Jabatan

### 3. Analisis Beban Kerja (ABK)
- Penetapan Volume Kegiatan
- Norma Waktu
- Waktu Kerja Efektif (default: 1638 jam/tahun)
- Perhitungan Kebutuhan Pegawai otomatis
- Peta Jabatan

### 4. Evaluasi Jabatan (Evjab)

#### Struktural (6 Faktor):
1. Ruang Lingkup dan Dampak
2. Pengaturan Organisasi
3. Wewenang Penyeliaan dan Manajerial
4. Hubungan Personalia
5. Kesulitan Dalam Pengarahan Pekerjaan
6. Kondisi Lain

#### Fungsional (9 Faktor):
1. Pengetahuan yang Dibutuhkan Jabatan
2. Pengawasan Penyelia
3. Pedoman
4. Kompleksitas
5. Ruang Lingkup dan Dampak
6. Hubungan Personal
7. Tujuan Hubungan
8. Persyaratan Fisik
9. Lingkungan Kerja

### 5. Laporan
Export dalam format PDF, DOC, XLS:
- Informasi Jabatan
- Peta Jabatan
- Berita Acara Evjab
- Formulir Evaluasi

### 6. Pencarian Global
Search berdasarkan:
- Nama Jabatan
- Nama Pegawai
- Unit Kerja
- Kode Jabatan

## 🔐 Keamanan

- Password hashing dengan bcrypt
- CSRF Protection
- Session-based authentication
- Role-Based Access Control
- SQL Injection prevention (prepared statements)
- XSS protection

## 📝 Algoritma Perhitungan

### ABK - Kebutuhan Pegawai
```
Total Waktu Kerja = Volume × Norma Waktu
Waktu Kerja Efektif = (Hari Kerja/Tahun) × (Jam Kerja/Hari) × Faktor Efektivitas
Kebutuhan Pegawai = Total Waktu Kerja / Waktu Kerja Efektif
Formasi Ideal = Round(Kebutuhan Pegawai)
```

### Evjab - Konversi Kelas Jabatan
```
Total Nilai = Σ(Faktor × Bobot)
Kelas Jabatan = Lookup(Total Nilai)
```

## 📄 License

MIT License

## 👨‍💻 Developer

Sistem Anjab ABK Evjab - © 2024

---

**Catatan**: Pastikan untuk mengubah password default setelah instalasi pertama kali.
