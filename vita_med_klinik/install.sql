-- Database dan tabel untuk Rumah Sakit Vita Med
CREATE DATABASE IF NOT EXISTS db_vita_med DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE db_vita_med;

CREATE TABLE IF NOT EXISTS dokter (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(150) NOT NULL,
  spesialis VARCHAR(100) NOT NULL,
  no_hp VARCHAR(30) DEFAULT ''
);

CREATE TABLE IF NOT EXISTS pasien (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(150) NOT NULL,
  umur INT DEFAULT 0,
  alamat TEXT
);

CREATE TABLE IF NOT EXISTS penyakit (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama_penyakit VARCHAR(150) NOT NULL,
  deskripsi TEXT
);

CREATE TABLE IF NOT EXISTS rawat_jalan (
  id INT AUTO_INCREMENT PRIMARY KEY,
  id_pasien INT NOT NULL,
  id_dokter INT NOT NULL,
  tanggal DATE NOT NULL,
  keluhan TEXT,
  FOREIGN KEY (id_pasien) REFERENCES pasien(id) ON DELETE CASCADE,
  FOREIGN KEY (id_dokter) REFERENCES dokter(id) ON DELETE CASCADE
);


CREATE TABLE IF NOT EXISTS rawat_inap (
  id INT AUTO_INCREMENT PRIMARY KEY,
  id_pasien INT NOT NULL,
  id_dokter INT NOT NULL,
  kamar VARCHAR(100),
  tanggal_masuk DATE,
  tanggal_keluar DATE,
  FOREIGN KEY (id_pasien) REFERENCES pasien(id) ON DELETE CASCADE,
  FOREIGN KEY (id_dokter) REFERENCES dokter(id) ON DELETE CASCADE
);

-- contoh data
INSERT INTO dokter (nama, spesialis, no_hp) VALUES
('Dr. Siti Aminah','Umum','081234567890'),
('Dr. Budi Santoso','Bedah','081298765432');

INSERT INTO pasien (nama, umur, alamat) VALUES
('Andi Wijaya', 30, 'Jakarta'),
('Sari Dewi', 25, 'Bandung');

INSERT INTO penyakit (nama_penyakit, deskripsi) VALUES
('Demam Berdarah', 'Infeksi virus yang ditularkan oleh nyamuk.'),
('Diabetes', 'Penyakit kronis terkait gula darah.');

