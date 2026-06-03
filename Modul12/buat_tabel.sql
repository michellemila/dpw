-- buat_tabel.sql
-- Jalankan file ini di phpMyAdmin atau MySQL CLI

CREATE DATABASE IF NOT EXISTS db_praktik CHARACTER SET utf8 COLLATE utf8_general_ci;
USE db_praktik;

-- Tabel Dosen
CREATE TABLE IF NOT EXISTS t_dosen (
    idDosen   INT          NOT NULL AUTO_INCREMENT PRIMARY KEY,
    namaDosen VARCHAR(50)  NOT NULL,
    noHP      VARCHAR(25)
);

-- Tabel Mahasiswa
CREATE TABLE IF NOT EXISTS t_mahasiswa (
    npm       INT          NOT NULL PRIMARY KEY,
    namaMhs   VARCHAR(50)  NOT NULL,
    prodi     VARCHAR(25),
    alamat    VARCHAR(70),
    noHP      VARCHAR(25)
);

-- Tabel Mata Kuliah
CREATE TABLE IF NOT EXISTS t_matakuliah (
    kodeMK  INT         NOT NULL PRIMARY KEY,
    namaMK  VARCHAR(70) NOT NULL,
    sks     INT,
    jam     INT
);
