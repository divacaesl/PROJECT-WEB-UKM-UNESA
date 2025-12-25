-- ============================================
-- DATABASE SISTEM LOGIN 
-- ============================================

CREATE DATABASE IF NOT EXISTS ukm_unesa;
USE ukm_unesa;

-- TABEL MAHASISWA
CREATE TABLE mahasiswa (
    id INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    nama_lengkap VARCHAR(100) NOT NULL,
    email VARCHAR(100),
    no_hp VARCHAR(15),
    role VARCHAR(20) DEFAULT 'mahasiswa',
    status ENUM('aktif', 'nonaktif') DEFAULT 'aktif',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================
-- DATA MAHASISWA
-- ============================================
INSERT INTO mahasiswa (username, password, nama_lengkap, email, no_hp) VALUES
('20241001', 'Ahmad123', 'Ahmad Rizki Pratama', '20241001@mhs.unesa.ac.id', '081234567890'),
('20241002', 'sitiunesa', 'Siti Nurhaliza Dewi', '20241002@mhs.unesa.ac.id', '082345678901'),
('20231015', 'Dimas2094', 'Dimas Anggara Putra', '20231015@mhs.unesa.ac.id', '083456789012'),
('20241025', 'LisaPermata20', 'Lisa Setiawati', '20241025@mhs.unesa.ac.id', '084567890123'),
('20231030', 'BudiSanusa2', 'Budi Santoso', '20231030@mhs.unesa.ac.id', '085678901234'),
('20221045', 'MayaSari22', 'Maya Indah Sari', '20221045@mhs.unesa.ac.id', '086789012345'),
('20211050', 'Rizkii30', 'Rizki Ramadhan', '20211050@mhs.unesa.ac.id', '087890123456'),
('20241060', 'DewiGraini32', 'Dewi Anggraini', '20241060@mhs.unesa.ac.id', '088901234567'),
('20231075', 'Subimo21', 'Bimo Susilo', '20231075@mhs.unesa.ac.id', '089012345678'),
('20221080', 'NinaMita25', 'Nina Melati', '20221080@mhs.unesa.ac.id', '081123456789');

-- Data mahasiswa alumni
INSERT INTO mahasiswa (username, password, nama_lengkap, email, no_hp, status) VALUES
('20191099', 'Aluya356', 'Alumni Wijaya', '20191099@mhs.unesa.ac.id', '081234567111', 'nonaktif'),
('20201088', 'Mahama234', 'Mahameru Wirama', '20201088@mhs.unesa.ac.id', '081234567222', 'nonaktif');

-- ============================================
-- VERIFIKASI DATA
-- ============================================
-- Menampilkan data mahasiswa
SELECT 
    username AS 'NIM',
    nama_lengkap AS 'Nama Lengkap',
    email AS 'Email',
    no_hp AS 'Nomor HP',
    role AS 'Role',
    status AS 'Status'
FROM mahasiswa 
ORDER BY username;

-- Statistik data
SELECT 
    'Jumlah Data' AS 'Keterangan',
    COUNT(*) AS 'Total'
FROM mahasiswa
UNION
SELECT 
    'Mahasiswa Aktif',
    SUM(CASE WHEN status = 'aktif' THEN 1 ELSE 0 END)
FROM mahasiswa
UNION
SELECT 
    'Mahasiswa Nonaktif',
    SUM(CASE WHEN status = 'nonaktif' THEN 1 ELSE 0 END)
FROM mahasiswa;

-- ============================================
-- KOLOM UNTUK REGISTRASI (jika belum ada)
-- ============================================
ALTER TABLE mahasiswa 
ADD COLUMN email_verified BOOLEAN DEFAULT FALSE,
ADD COLUMN verification_token VARCHAR(100),
ADD COLUMN created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP;

-- ============================================
-- PROSEDUR UNTUK REGISTRASI
-- ============================================
DELIMITER $$
CREATE PROCEDURE RegisterMahasiswa(
    IN p_username VARCHAR(50),
    IN p_password VARCHAR(255),
    IN p_nama_lengkap VARCHAR(100),
    IN p_email VARCHAR(100),
    IN p_no_hp VARCHAR(15)
)
BEGIN
    -- Cek apakah username sudah ada
    IF EXISTS (SELECT 1 FROM mahasiswa WHERE username = p_username) THEN
        SIGNAL SQLSTATE '45000' 
        SET MESSAGE_TEXT = 'Username/NIM sudah terdaftar';
    ELSE
        -- Insert data baru
        INSERT INTO mahasiswa (username, password, nama_lengkap, email, no_hp, status, role)
        VALUES (p_username, p_password, p_nama_lengkap, p_email, p_no_hp, 'aktif', 'mahasiswa');
        
        SELECT LAST_INSERT_ID() as id;
    END IF;
END$$
DELIMITER ;

-- TABEL Pendaftaran UKM
CREATE TABLE IF NOT EXISTS pendaftaran_ukm (
    id INT AUTO_INCREMENT PRIMARY KEY,

    mahasiswa_id INT NOT NULL,

    nim VARCHAR(50) NOT NULL,
    nama_lengkap VARCHAR(100) NOT NULL,
    angkatan YEAR NOT NULL,
    prodi VARCHAR(100) NOT NULL,

    nama_ukm VARCHAR(100) NOT NULL,
    alasan_mendaftar TEXT,

    tanggal_daftar TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    CONSTRAINT fk_pendaftaran_mahasiswa
        FOREIGN KEY (mahasiswa_id)
        REFERENCES mahasiswa(id)
        ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- TABEL Contact
CREATE TABLE contact (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_lengkap VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    pesan TEXT NOT NULL,
    tanggal_kirim TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
