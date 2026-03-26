-- ============================================
-- DATABASE SCHEMA FOR ANJAB, ABK, EVJAB SYSTEM
-- CodeIgniter 4 Application
-- ============================================

-- Drop existing tables if exists
DROP TABLE IF EXISTS users;
DROP TABLE IF EXISTS roles;
DROP TABLE IF EXISTS perangkat_daerah;
DROP TABLE IF EXISTS jabatan;
DROP TABLE IF EXISTS anjab;
DROP TABLE IF EXISTS abk;
DROP TABLE IF EXISTS evjab_struktural;
DROP TABLE IF EXISTS evjab_fungsional;
DROP TABLE IF EXISTS pegawai;
DROP TABLE IF EXISTS laporan;
DROP TABLE IF EXISTS sistem_pengaturan;

-- ============================================
-- TABLE: roles (Role-Based Access Control)
-- ============================================
CREATE TABLE roles (
    id INT AUTO_INCREMENT PRIMARY KEY,
    role_name VARCHAR(50) NOT NULL UNIQUE,
    role_level INT NOT NULL,
    description TEXT,
    permissions JSON,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insert default roles
INSERT INTO roles (role_name, role_level, description, permissions) VALUES
('Administrator', 1, 'Super admin dengan akses penuh ke seluruh sistem', '{"all": true}'),
('Admin Perangkat Daerah', 2, 'Admin level perangkat daerah untuk input data', '{"anjab": true, "abk": true, "evjab": true, "pegawai": true, "jabatan": true}'),
('Admin Kepala Perangkat Daerah', 3, 'Validasi dan approval data', '{"validate": true, "approve": true, "view_reports": true}');

-- ============================================
-- TABLE: perangkat_daerah
-- ============================================
CREATE TABLE perangkat_daerah (
    id INT AUTO_INCREMENT PRIMARY KEY,
    kode_pd VARCHAR(20) NOT NULL UNIQUE,
    nama_pd VARCHAR(200) NOT NULL,
    jenis_pd ENUM('Dinas', 'Badan', 'Sekretariat', 'Kecamatan', 'Kelurahan', 'Lainnya') DEFAULT 'Dinas',
    alamat TEXT,
    telepon VARCHAR(20),
    email VARCHAR(100),
    status ENUM('Aktif', 'Non-Aktif') DEFAULT 'Aktif',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_kode_pd (kode_pd),
    INDEX idx_nama_pd (nama_pd)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- TABLE: users
-- ============================================
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    nip VARCHAR(50),
    nama_lengkap VARCHAR(200) NOT NULL,
    gelar_depan VARCHAR(100),
    gelar_belakang VARCHAR(100),
    jabatan_struktural VARCHAR(200),
    role_id INT NOT NULL,
    perangkat_daerah_id INT,
    email VARCHAR(100),
    telepon VARCHAR(20),
    foto_profile VARCHAR(255),
    is_active BOOLEAN DEFAULT TRUE,
    last_login TIMESTAMP NULL,
    password_reset_token VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (role_id) REFERENCES roles(id) ON DELETE CASCADE,
    FOREIGN KEY (perangkat_daerah_id) REFERENCES perangkat_daerah(id) ON DELETE SET NULL,
    INDEX idx_username (username),
    INDEX idx_role (role_id),
    INDEX idx_perangkat_daerah (perangkat_daerah_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insert default admin user (password: admin)
INSERT INTO users (username, password_hash, nama_lengkap, role_id, email, is_active) 
VALUES ('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Administrator Sistem', 1, 'admin@system.local', TRUE);

-- ============================================
-- TABLE: unit_kerja
-- ============================================
CREATE TABLE unit_kerja (
    id INT AUTO_INCREMENT PRIMARY KEY,
    perangkat_daerah_id INT NOT NULL,
    kode_unit VARCHAR(20) NOT NULL,
    nama_unit VARCHAR(200) NOT NULL,
    jenis_unit ENUM('Bidang', 'Seksi', 'Sub Bagian', 'Bagian', 'Lainnya') DEFAULT 'Bidang',
    parent_unit_id INT NULL,
    FOREIGN KEY (perangkat_daerah_id) REFERENCES perangkat_daerah(id) ON DELETE CASCADE,
    FOREIGN KEY (parent_unit_id) REFERENCES unit_kerja(id) ON DELETE SET NULL,
    INDEX idx_perangkat_daerah (perangkat_daerah_id),
    INDEX idx_parent_unit (parent_unit_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- TABLE: jabatan (Data Jabatan)
-- ============================================
CREATE TABLE jabatan (
    id INT AUTO_INCREMENT PRIMARY KEY,
    perangkat_daerah_id INT NOT NULL,
    unit_kerja_id INT,
    kode_jabatan VARCHAR(50) NOT NULL,
    nama_jabatan VARCHAR(200) NOT NULL,
    jenis_jabatan ENUM('Struktural', 'Fungsional', 'Pelaksana') NOT NULL,
    kategori_jabatan ENUM('Eselon', 'Non Eselon', 'Fungsional Ahli', 'Fungsional Terampil', 'Pelaksana') DEFAULT 'Non Eselon',
    kelas_jabatan INT,
    nilai_jabatan DECIMAL(10,2),
    eselon_level ENUM('I', 'II', 'III', 'IV', 'Non Eselon') NULL,
    status_jabatan ENUM('Aktif', 'Non-Aktif', 'Dalam Evaluasi') DEFAULT 'Aktif',
    deskripsi_tugas TEXT,
    referensi_permen VARCHAR(200),
    created_by INT,
    approved_by INT,
    is_approved BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (perangkat_daerah_id) REFERENCES perangkat_daerah(id) ON DELETE CASCADE,
    FOREIGN KEY (unit_kerja_id) REFERENCES unit_kerja(id) ON DELETE SET NULL,
    FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL,
    FOREIGN KEY (approved_by) REFERENCES users(id) ON DELETE SET NULL,
    INDEX idx_kode_jabatan (kode_jabatan),
    INDEX idx_perangkat_daerah (perangkat_daerah_id),
    INDEX idx_unit_kerja (unit_kerja_id),
    INDEX idx_jenis_jabatan (jenis_jabatan)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- TABLE: anjab (Analisis Jabatan)
-- ============================================
CREATE TABLE anjab (
    id INT AUTO_INCREMENT PRIMARY KEY,
    jabatan_id INT NOT NULL,
    
    -- Identitas
    nomor_anjab VARCHAR(50),
    tanggal_anjab DATE,
    
    -- Identitas Jabatan
    nomenklatur_jabatan VARCHAR(200),
    kode_jabatan VARCHAR(50),
    unit_kerja VARCHAR(200),
    
    -- Ikhtisar Jabatan
    ikhtisar_jabatan TEXT,
    
    -- Tugas Pokok
    tugas_pokok TEXT,
    
    -- Hasil Kerja
    hasil_kerja TEXT,
    
    -- Bahan Kerja
    bahan_kerja TEXT,
    
    -- Perangkat Kerja
    perangkat_kerja TEXT,
    
    -- Tanggung Jawab
    tanggung_jawab TEXT,
    
    -- Wewenang
    wewenang TEXT,
    
    -- Korelasi Jabatan
    korelasi_jabatan TEXT,
    
    -- Kondisi Lingkungan Kerja
    kondisi_lingkungan_kerja TEXT,
    
    -- Risiko Bahaya
    risiko_bahaya TEXT,
    
    -- Syarat Jabatan
    keterampilan_kerja TEXT,
    bakat_kerja TEXT,
    temperamen_kerja TEXT,
    minat_kerja TEXT,
    upaya_fisik TEXT,
    kondisi_fisik TEXT,
    fungsi_pekerjaan TEXT,
    
    -- Prestasi Kerja
    prestasi_kerja TEXT,
    
    -- Kelas Jabatan
    kelas_jabatan_hasil INT,
    nilai_jabatan_hasil DECIMAL(10,2),
    
    -- Status
    status_validasi ENUM('Draft', 'Submitted', 'Validated', 'Rejected') DEFAULT 'Draft',
    catatan_validasi TEXT,
    
    created_by INT,
    validated_by INT,
    validated_at TIMESTAMP NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    FOREIGN KEY (jabatan_id) REFERENCES jabatan(id) ON DELETE CASCADE,
    FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL,
    FOREIGN KEY (validated_by) REFERENCES users(id) ON DELETE SET NULL,
    INDEX idx_jabatan (jabatan_id),
    INDEX idx_status (status_validasi)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- TABLE: abk (Analisis Beban Kerja)
-- ============================================
CREATE TABLE abk (
    id INT AUTO_INCREMENT PRIMARY KEY,
    jabatan_id INT NOT NULL,
    anjab_id INT,
    
    -- Penetapan Volume Kegiatan
    uraian_kegiatan TEXT,
    volume_kegiatan DECIMAL(10,2),
    satuan_volume VARCHAR(50),
    periode_volume ENUM('Harian', 'Mingguan', 'Bulanan', 'Tahunan') DEFAULT 'Tahunan',
    
    -- Norma Waktu
    norma_waktu DECIMAL(10,4),
    satuan_waktu VARCHAR(50) DEFAULT 'Jam',
    
    -- Perhitungan
    total_waktu_kerja DECIMAL(15,4),
    waktu_kerja_efektif DECIMAL(10,2),
    
    -- Kebutuhan Pegawai
    kebutuhan_pegawai DECIMAL(10,4),
    formasi_ideal INT,
    
    -- Realisasi
    jumlah_pegawai_aktual INT,
    kelebihan_kekurangan INT,
    status_formasi ENUM('Kurang', 'Cukup', 'Lebih') DEFAULT 'Cukup',
    
    -- Peta Jabatan
    peta_jabatan_data JSON,
    
    -- Status
    status_validasi ENUM('Draft', 'Submitted', 'Validated', 'Rejected') DEFAULT 'Draft',
    catatan_validasi TEXT,
    
    created_by INT,
    validated_by INT,
    validated_at TIMESTAMP NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    FOREIGN KEY (jabatan_id) REFERENCES jabatan(id) ON DELETE CASCADE,
    FOREIGN KEY (anjab_id) REFERENCES anjab(id) ON DELETE SET NULL,
    FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL,
    FOREIGN KEY (validated_by) REFERENCES users(id) ON DELETE SET NULL,
    INDEX idx_jabatan (jabatan_id),
    INDEX idx_anjab (anjab_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- TABLE: evjab_struktural (Evaluasi Jabatan Struktural)
-- ============================================
CREATE TABLE evjab_struktural (
    id INT AUTO_INCREMENT PRIMARY KEY,
    jabatan_id INT NOT NULL,
    
    -- Informasi Instansi
    nama_instansi VARCHAR(200),
    organisasi_unit_kerja VARCHAR(200),
    nama_jabatan VARCHAR(200),
    
    -- Faktor Evaluasi Struktural
    -- 1. Ruang Lingkup dan Dampak
    faktor_1_tingkat INT,
    faktor_1_nilai DECIMAL(10,2),
    faktor_1_uraian TEXT,
    
    -- 2. Pengaturan Organisasi
    faktor_2_tingkat INT,
    faktor_2_nilai DECIMAL(10,2),
    faktor_2_uraian TEXT,
    
    -- 3. Wewenang Penyeliaan dan Manajerial
    faktor_3_tingkat INT,
    faktor_3_nilai DECIMAL(10,2),
    faktor_3_uraian TEXT,
    
    -- 4. Hubungan Personalia
    faktor_4_tingkat INT,
    faktor_4_nilai DECIMAL(10,2),
    faktor_4_uraian TEXT,
    
    -- 5. Kesulitan Dalam Pengarahan Pekerjaan
    faktor_5_tingkat INT,
    faktor_5_nilai DECIMAL(10,2),
    faktor_5_uraian TEXT,
    
    -- 6. Kondisi Lain
    faktor_6_tingkat INT,
    faktor_6_nilai DECIMAL(10,2),
    faktor_6_uraian TEXT,
    
    -- Hasil Evaluasi
    total_nilai DECIMAL(10,2),
    kelas_jabatan_hasil INT,
    grade_jabatan VARCHAR(10),
    
    -- Berita Acara
    berita_acara_number VARCHAR(100),
    berita_acara_date DATE,
    berita_acara_file VARCHAR(255),
    
    -- Status
    status_validasi ENUM('Draft', 'Submitted', 'Validated', 'Rejected') DEFAULT 'Draft',
    catatan_validasi TEXT,
    
    created_by INT,
    validated_by INT,
    validated_at TIMESTAMP NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    FOREIGN KEY (jabatan_id) REFERENCES jabatan(id) ON DELETE CASCADE,
    FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL,
    FOREIGN KEY (validated_by) REFERENCES users(id) ON DELETE SET NULL,
    INDEX idx_jabatan (jabatan_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- TABLE: evjab_fungsional (Evaluasi Jabatan Fungsional)
-- ============================================
CREATE TABLE evjab_fungsional (
    id INT AUTO_INCREMENT PRIMARY KEY,
    jabatan_id INT NOT NULL,
    
    -- Informasi Instansi
    nama_instansi VARCHAR(200),
    organisasi_unit_kerja VARCHAR(200),
    nama_jabatan VARCHAR(200),
    
    -- Faktor Evaluasi Fungsional
    -- 1. Pengetahuan yang Dibutuhkan Jabatan
    faktor_1_tingkat INT,
    faktor_1_nilai DECIMAL(10,2),
    faktor_1_uraian TEXT,
    
    -- 2. Pengawasan Penyelia
    faktor_2_tingkat INT,
    faktor_2_nilai DECIMAL(10,2),
    faktor_2_uraian TEXT,
    
    -- 3. Pedoman
    faktor_3_tingkat INT,
    faktor_3_nilai DECIMAL(10,2),
    faktor_3_uraian TEXT,
    
    -- 4. Kompleksitas
    faktor_4_tingkat INT,
    faktor_4_nilai DECIMAL(10,2),
    faktor_4_uraian TEXT,
    
    -- 5. Ruang Lingkup dan Dampak
    faktor_5_tingkat INT,
    faktor_5_nilai DECIMAL(10,2),
    faktor_5_uraian TEXT,
    
    -- 6. Hubungan Personal
    faktor_6_tingkat INT,
    faktor_6_nilai DECIMAL(10,2),
    faktor_6_uraian TEXT,
    
    -- 7. Tujuan Hubungan
    faktor_7_tingkat INT,
    faktor_7_nilai DECIMAL(10,2),
    faktor_7_uraian TEXT,
    
    -- 8. Persyaratan Fisik
    faktor_8_tingkat INT,
    faktor_8_nilai DECIMAL(10,2),
    faktor_8_uraian TEXT,
    
    -- 9. Lingkungan Kerja
    faktor_9_tingkat INT,
    faktor_9_nilai DECIMAL(10,2),
    faktor_9_uraian TEXT,
    
    -- Hasil Evaluasi
    total_nilai DECIMAL(10,2),
    kelas_jabatan_hasil INT,
    grade_jabatan VARCHAR(10),
    
    -- Berita Acara
    berita_acara_number VARCHAR(100),
    berita_acara_date DATE,
    berita_acara_file VARCHAR(255),
    
    -- Status
    status_validasi ENUM('Draft', 'Submitted', 'Validated', 'Rejected') DEFAULT 'Draft',
    catatan_validasi TEXT,
    
    created_by INT,
    validated_by INT,
    validated_at TIMESTAMP NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    FOREIGN KEY (jabatan_id) REFERENCES jabatan(id) ON DELETE CASCADE,
    FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL,
    FOREIGN KEY (validated_by) REFERENCES users(id) ON DELETE SET NULL,
    INDEX idx_jabatan (jabatan_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- TABLE: tingkat_faktor (Referensi Tingkat Faktor Evjab)
-- ============================================
CREATE TABLE tingkat_faktor (
    id INT AUTO_INCREMENT PRIMARY KEY,
    jenis_jabatan ENUM('Struktural', 'Fungsional') NOT NULL,
    faktor_number INT NOT NULL,
    faktor_nama VARCHAR(200) NOT NULL,
    tingkat INT NOT NULL,
    bobot_nilai DECIMAL(10,2) NOT NULL,
    uraian_tingkat TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY unique_faktor_tingkat (jenis_jabatan, faktor_number, tingkat)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- TABLE: pegawai (Data Pegawai)
-- ============================================
CREATE TABLE pegawai (
    id INT AUTO_INCREMENT PRIMARY KEY,
    perangkat_daerah_id INT NOT NULL,
    jabatan_id INT,
    
    -- Data Pribadi
    nip VARCHAR(50) UNIQUE,
    nipppk VARCHAR(50) UNIQUE,
    nama_lengkap VARCHAR(200) NOT NULL,
    gelar_depan VARCHAR(100),
    gelar_belakang VARCHAR(100),
    
    -- Status Kepegawaian
    status_pegawai ENUM('CPNS', 'PNS', 'PPPK', 'Honorer', 'Lainnya') DEFAULT 'PNS',
    
    -- Data Tambahan
    tempat_lahir VARCHAR(100),
    tanggal_lahir DATE,
    jenis_kelamin ENUM('Laki-laki', 'Perempuan'),
    agama VARCHAR(50),
    pendidikan_terakhir VARCHAR(100),
    jurusan VARCHAR(200),
    
    -- Kontak
    email VARCHAR(100),
    telepon VARCHAR(20),
    alamat TEXT,
    
    -- Foto
    foto_profile VARCHAR(255),
    
    -- Status
    is_active BOOLEAN DEFAULT TRUE,
    
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    FOREIGN KEY (perangkat_daerah_id) REFERENCES perangkat_daerah(id) ON DELETE CASCADE,
    FOREIGN KEY (jabatan_id) REFERENCES jabatan(id) ON DELETE SET NULL,
    INDEX idx_nip (nip),
    INDEX idx_nipppk (nipppk),
    INDEX idx_perangkat_daerah (perangkat_daerah_id),
    INDEX idx_jabatan (jabatan_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- TABLE: laporan (History Laporan)
-- ============================================
CREATE TABLE laporan (
    id INT AUTO_INCREMENT PRIMARY KEY,
    jenis_laporan ENUM('Anjab', 'ABK', 'Evjab_Struktural', 'Evjab_Fungsional', 'Peta_Jabatan', 'Berita_Acara') NOT NULL,
    format_export ENUM('PDF', 'DOC', 'XLS') NOT NULL,
    file_path VARCHAR(255),
    file_name VARCHAR(255),
    generated_by INT,
    keterangan TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (generated_by) REFERENCES users(id) ON DELETE SET NULL,
    INDEX idx_jenis (jenis_laporan),
    INDEX idx_generated_by (generated_by)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- TABLE: sistem_pengaturan
-- ============================================
CREATE TABLE sistem_pengaturan (
    id INT AUTO_INCREMENT PRIMARY KEY,
    kunci_pengaturan VARCHAR(100) NOT NULL UNIQUE,
    nilai_pengaturan TEXT,
    tipe_data ENUM('string', 'number', 'boolean', 'json') DEFAULT 'string',
    kategori VARCHAR(50),
    deskripsi TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_kunci (kunci_pengaturan),
    INDEX idx_kategori (kategori)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insert default system settings
INSERT INTO sistem_pengaturan (kunci_pengaturan, nilai_pengaturan, tipe_data, kategori, deskripsi) VALUES
('waktu_kerja_efektif_per_tahun', '1638', 'number', 'ABK', 'Jam kerja efektif per tahun dalam jam'),
('hari_kerja_per_tahun', '246', 'number', 'ABK', 'Hari kerja efektif per tahun'),
('jam_kerja_per_hari', '7', 'number', 'ABK', 'Jam kerja per hari'),
('template_laporan_anjab', 'default', 'string', 'Laporan', 'Template laporan Anjab'),
('template_laporan_abk', 'default', 'string', 'Laporan', 'Template laporan ABK'),
('template_laporan_evjab', 'default', 'string', 'Laporan', 'Template laporan Evjab'),
('enable_backup_auto', 'true', 'boolean', 'Sistem', 'Aktifkan backup otomatis'),
('backup_frequency', 'weekly', 'string', 'Sistem', 'Frekuensi backup otomatis');

-- ============================================
-- TABLE: referensi_fungsional (Database Jabatan Fungsional)
-- ============================================
CREATE TABLE referensi_fungsional (
    id INT AUTO_INCREMENT PRIMARY KEY,
    kode_fungsional VARCHAR(50) NOT NULL UNIQUE,
    nama_jabatan_fungsional VARCHAR(200) NOT NULL,
    kategori ENUM('Ahli Utama', 'Ahli Madya', 'Ahli Muda', 'Ahli Pertama', 'Terampil') DEFAULT 'Ahli Pertama',
    bidang VARCHAR(200),
    referensi_permen VARCHAR(200),
    angka_kredit_min DECIMAL(10,2),
    angka_kredit_max DECIMAL(10,2),
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_kode (kode_fungsional),
    INDEX idx_nama (nama_jabatan_fungsional)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- TABLE: referensi_pelaksana (Database Jabatan Pelaksana)
-- ============================================
CREATE TABLE referensi_pelaksana (
    id INT AUTO_INCREMENT PRIMARY KEY,
    kode_pelaksana VARCHAR(50) NOT NULL UNIQUE,
    nama_jabatan_pelaksana VARCHAR(200) NOT NULL,
    bidang VARCHAR(200),
    referensi_kepmen VARCHAR(200),
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_kode (kode_pelaksana),
    INDEX idx_nama (nama_jabatan_pelaksana)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- TABLE: activity_logs (Audit Trail)
-- ============================================
CREATE TABLE activity_logs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    action VARCHAR(100) NOT NULL,
    table_name VARCHAR(100),
    record_id INT,
    old_values JSON,
    new_values JSON,
    ip_address VARCHAR(45),
    user_agent VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL,
    INDEX idx_user (user_id),
    INDEX idx_action (action),
    INDEX idx_created_at (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- VIEW: v_jabatan_lengkap
-- ============================================
CREATE OR REPLACE VIEW v_jabatan_lengkap AS
SELECT 
    j.id,
    j.kode_jabatan,
    j.nama_jabatan,
    j.jenis_jabatan,
    j.kategori_jabatan,
    j.kelas_jabatan,
    j.status_jabatan,
    pd.nama_pd,
    uk.nama_unit,
    u.nama_lengkap as created_by_name,
    j.is_approved,
    j.created_at
FROM jabatan j
LEFT JOIN perangkat_daerah pd ON j.perangkat_daerah_id = pd.id
LEFT JOIN unit_kerja uk ON j.unit_kerja_id = uk.id
LEFT JOIN users u ON j.created_by = u.id;

-- ============================================
-- TRIGGER: Auto-update timestamp
-- ============================================
DELIMITER //
CREATE TRIGGER before_update_users
BEFORE UPDATE ON users
FOR EACH ROW
BEGIN
    SET NEW.updated_at = CURRENT_TIMESTAMP;
END//
DELIMITER ;

-- ============================================
-- SAMPLE DATA FOR TESTING
-- ============================================

-- Sample Perangkat Daerah
INSERT INTO perangkat_daerah (kode_pd, nama_pd, jenis_pd, alamat, telepon, email) VALUES
('PD.001', 'Dinas Komunikasi dan Informatika', 'Dinas', 'Jl. Teknologi No. 123', '021-1234567', 'diskominfo@example.go.id'),
('PD.002', 'Badan Perencanaan Pembangunan Daerah', 'Badan', 'Jl. Perencanaan No. 456', '021-7654321', 'bappeda@example.go.id');

-- Sample Unit Kerja
INSERT INTO unit_kerja (perangkat_daerah_id, kode_unit, nama_unit, jenis_unit) VALUES
(1, 'UK.001', 'Bidang Aplikasi Informatika', 'Bidang'),
(1, 'UK.002', 'Bidang Infrastruktur Informatika', 'Bidang'),
(2, 'UK.003', 'Bidang Penyusunan Program', 'Bidang');

-- Sample Users for testing different roles
-- Password for all test users: admin123 (hashed with password_hash)
INSERT INTO users (username, password_hash, nip, nama_lengkap, gelar_depan, jabatan_struktural, role_id, perangkat_daerah_id, email, is_active) VALUES
('admin_pd', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '198001012000011001', 'Ahmad Fauzi', 'A.Md.,', 'Kepala Bidang', 2, 1, 'ahmad.fauzi@example.go.id', TRUE),
('kadis', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '197505051999031002', 'Dr. Siti Nurhaliza', 'Dr.,', 'Kepala Dinas', 3, 1, 'siti.nurhaliza@example.go.id', TRUE);

-- Sample Jabatan
INSERT INTO jabatan (perangkat_daerah_id, unit_kerja_id, kode_jabatan, nama_jabatan, jenis_jabatan, kategori_jabatan, kelas_jabatan, status_jabatan, deskripsi_tugas) VALUES
(1, 1, 'JAB.001', 'Analis Sistem Informasi', 'Fungsional', 'Fungsional Ahli', 12, 'Aktif', 'Melakukan analisis sistem informasi'),
(1, 1, 'JAB.002', 'Pranata Komputer', 'Fungsional', 'Fungsional Terampil', 8, 'Aktif', 'Mengelola sistem komputer'),
(1, NULL, 'JAB.003', 'Kepala Bidang', 'Struktural', 'Eselon', 14, 'Aktif', 'Memimpin bidang', 'III');

-- ============================================
-- END OF SCHEMA
-- ============================================
