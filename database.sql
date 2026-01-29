-- ========================================
-- DATABASE: db_layanan
-- Sistem Informasi Profil dan Layanan Sekolah
-- ========================================

-- Buat database
CREATE DATABASE IF NOT EXISTS db_layanan;
USE db_layanan;

-- ========================================
-- Tabel: layanan
-- ========================================
CREATE TABLE IF NOT EXISTS layanan (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_layanan VARCHAR(200) NOT NULL,
    kategori VARCHAR(100) NOT NULL,
    deskripsi TEXT NOT NULL,
    penanggung_jawab VARCHAR(150) NOT NULL,
    kontak VARCHAR(100) NOT NULL,
    status ENUM('Aktif', 'Nonaktif') DEFAULT 'Aktif',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ========================================
-- Tabel: users
-- ========================================
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'petugas') NOT NULL DEFAULT 'petugas',
    nama_lengkap VARCHAR(150) NOT NULL,
    email VARCHAR(100) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ========================================
-- Data Sample untuk Tabel: layanan
-- ========================================
INSERT INTO layanan (nama_layanan, kategori, deskripsi, penanggung_jawab, kontak, status) VALUES
('Perpustakaan Digital', 'Akademik', 'Layanan perpustakaan online dengan koleksi buku digital dan e-learning materials untuk mendukung proses belajar mengajar siswa.', 'Ibu Sri Wahyuni', '081234567890', 'Aktif'),
('Laboratorium Komputer', 'Teknologi', 'Fasilitas lab komputer dengan 40 unit PC terbaru, dilengkapi software pembelajaran dan akses internet berkecepatan tinggi.', 'Pak Ahmad Fauzi', '081234567891', 'Aktif'),
('Poliklinik Sekolah', 'Kesehatan', 'Layanan kesehatan untuk siswa dengan dokter dan perawat profesional, tersedia pemeriksaan rutin dan pertolongan pertama.', 'dr. Kartika Sari', '081234567892', 'Aktif'),
('Bimbingan Konseling', 'Konseling', 'Layanan konseling dan bimbingan untuk masalah akademik, sosial, dan karir siswa dengan konselor berpengalaman.', 'Ibu Dewi Lestari, M.Psi', '081234567893', 'Aktif'),
('Administrasi Akademik', 'Administrasi', 'Layanan administrasi untuk pengurusan dokumen akademik, surat keterangan, dan legalisir ijazah.', 'Pak Budi Santoso', '081234567894', 'Aktif'),
('Kantin Sekolah', 'Fasilitas', 'Kantin sehat dengan menu bergizi seimbang untuk siswa dan staf sekolah, dijaga kebersihannya.', 'Ibu Siti Aminah', '081234567895', 'Aktif'),
('Ekstrakurikuler Olahraga', 'Ekstrakurikuler', 'Program ekstrakurikuler olahraga meliputi basket, futsal, voli, dan bulu tangkis untuk mengembangkan bakat siswa.', 'Pak Hendra Wijaya', '081234567896', 'Aktif'),
('Kelas Bahasa Inggris', 'Akademik', 'Program kelas tambahan bahasa Inggris untuk meningkatkan kemampuan speaking, listening, reading, dan writing siswa.', 'Miss Linda Thompson', '081234567897', 'Aktif'),
('Laboratorium Sains', 'Akademik', 'Lab sains lengkap untuk praktikum Fisika, Kimia, dan Biologi dengan peralatan modern dan aman.', 'Pak Dr. Sutrisno', '081234567898', 'Aktif'),
('Wifi Sekolah', 'Teknologi', 'Akses internet gratis untuk siswa dan guru di seluruh area sekolah dengan kecepatan hingga 100 Mbps.', 'Tim IT Sekolah', '081234567899', 'Nonaktif');

-- ========================================
-- Data Sample untuk Tabel: users
-- ========================================
INSERT INTO users (username, password, role, nama_lengkap, email) VALUES
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', 'Administrator Sistem', 'admin@sekolah.com'),
('petugas1', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'petugas', 'Petugas Satu', 'petugas1@sekolah.com'),
('petugas2', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'petugas', 'Petugas Dua', 'petugas2@sekolah.com'),
('staff', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'petugas', 'Staff Administrasi', 'staff@sekolah.com');

-- ========================================
-- CATATAN PASSWORD:
-- Semua password di-hash menggunakan password_hash() PHP
-- Password default: 'password'
-- 
-- Untuk login di aplikasi gunakan:
-- - admin / admin123
-- - petugas1 / petugas123
-- - petugas2 / petugas123
-- - staff / staff123
-- ========================================

-- Selesai
SELECT 'Database db_layanan berhasil dibuat!' AS status;
