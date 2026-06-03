-- ============================================
-- SCRIPT SQL: db_kampus
-- Buat database dan semua tabel untuk praktikum
-- Jalankan script ini di phpMyAdmin atau MySQL CLI
-- ============================================

CREATE DATABASE IF NOT EXISTS db_kampus;
USE db_kampus;

-- ---- Tabel t_dosen ----
CREATE TABLE IF NOT EXISTS t_dosen (
    idDosen    INT          NOT NULL AUTO_INCREMENT,
    namaDosen  VARCHAR(50)  NOT NULL,
    noHP       VARCHAR(25)  NOT NULL,
    PRIMARY KEY (idDosen)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- ---- Tabel t_mahasiswa ----
CREATE TABLE IF NOT EXISTS t_mahasiswa (
    npm        INT          NOT NULL,
    namaMhs    VARCHAR(50)  NOT NULL,
    prodi      VARCHAR(25)  NOT NULL,
    alamat     VARCHAR(70)  NOT NULL,
    noHP       VARCHAR(25)  NOT NULL,
    PRIMARY KEY (npm)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- ---- Tabel t_matakuliah ----
CREATE TABLE IF NOT EXISTS t_matakuliah (
    kodeMK     INT          NOT NULL,
    namaMK     VARCHAR(70)  NOT NULL,
    sks        INT          NOT NULL,
    jam        INT          NOT NULL,
    PRIMARY KEY (kodeMK)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- ---- Contoh data awal ----
INSERT INTO t_dosen (namaDosen, noHP) VALUES
('Dr. Ahmed Yusuf, M.Sc', '081222333444'),
('Jarwo Slamet Joyo, Ph.D', '081444333555');

INSERT INTO t_mahasiswa (npm, namaMhs, prodi, alamat, noHP) VALUES
(20210001, 'Budiono Siregar', 'Teknik Perkapalan', 'Jl. Maryam No. 1 Madiun', '082111222333'),
(20210002, 'Susi Susilowati', 'Sistem Informasi', 'Jl. Sudirman No. 45 Madiun', '083444555666');

INSERT INTO t_matakuliah (kodeMK, namaMK, sks, jam) VALUES
(101, 'Pemrograman Web', 3, 3),
(102, 'Basis Data', 3, 3),
(103, 'Algoritma & Pemrograman', 4, 4);
