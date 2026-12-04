-- Database & Struktur Tabel - Pertemuan 11 (PDO OOP)
-- Mahasiswa: Rahmansyah (NIM: 24.24.032255)
-- Prodi: Pendidikan Teknologi Informasi, FBIT, Universitas Muhammadiyah Palangkaraya

CREATE DATABASE IF NOT EXISTS pbo_pertemuan11
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE pbo_pertemuan11;

CREATE TABLE IF NOT EXISTS layanan_publik (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    kode_layanan VARCHAR(20) NOT NULL UNIQUE,
    nama_pemohon VARCHAR(120) NOT NULL,
    jenis_layanan VARCHAR(100) NOT NULL,
    status_proses ENUM('Menunggu', 'Diproses', 'Selesai') NOT NULL DEFAULT 'Menunggu',
    biaya DECIMAL(12, 2) NOT NULL DEFAULT 0.00,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO layanan_publik (kode_layanan, nama_pemohon, jenis_layanan, status_proses, biaya) VALUES
('LYN-001', 'Budi Santoso', 'Surat Keterangan Domisili', 'Selesai', 0.00),
('LYN-002', 'Siti Aminah', 'Legalisasi Dokumen Akademik', 'Diproses', 25000.00),
('LYN-003', 'Andi Pratama', 'Pendaftaran Layanan Publik', 'Menunggu', 15000.00);
