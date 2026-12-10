
-- Membuat database
CREATE DATABASE IF NOT EXISTS gis_wisata_tts;

USE gis_wisata_tts;

-- Membuat tabel tempat wisata
CREATE TABLE wisata (
    id_wisata INT AUTO_INCREMENT PRIMARY KEY,
    nama_wisata VARCHAR(150) NOT NULL,
    kecamatan VARCHAR(100),
    alamat TEXT,
    deskripsi TEXT,
    latitude DECIMAL(10,7),
    longitude DECIMAL(10,7),
    foto VARCHAR(255)
);

-- Contoh data tempat wisata
INSERT INTO wisata
(nama_wisata, kecamatan, latitude, longitude)
VALUES
('Pantai Oetune', 'Kualin', -10.05, 124.20),
('Pantai Kolbano', 'Kolbano', -10.05, 124.53),
('Air Terjun Oehala', 'Mollo Tengah', -9.83, 124.29),
('Gunung Mutis', 'Fatumnasi', -9.57, 124.22);
