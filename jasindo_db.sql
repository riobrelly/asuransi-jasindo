
-- Membuat database
CREATE DATABASE IF NOT EXISTS jasindo_db;
USE jasindo_db;

-- Membuat tabel klaim
CREATE TABLE IF NOT EXISTS klaim (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama_lengkap VARCHAR(100),
  alamat TEXT,
  nomor_hp VARCHAR(20),
  jenis_kendaraan VARCHAR(20),
  merek_kendaraan VARCHAR(50),
  tahun_kendaraan INT,
  nomor_polis VARCHAR(50),
  foto_kendaraan VARCHAR(255),
  tanggal_kejadian DATE,
  lokasi_kejadian VARCHAR(100),
  kronologi TEXT,
  nilai_kerusakan FLOAT,
  status ENUM('Diajukan', 'Diproses', 'Diterima', 'Ditolak') DEFAULT 'Diajukan',
  prediksi ENUM('valid', 'fraud') DEFAULT 'valid',
  keterangan_penolakan TEXT,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
