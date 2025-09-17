-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 09 Jun 2025 pada 20.28
-- Versi server: 10.4.32-MariaDB
-- Versi PHP: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `app_ngangkot`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `admindishub`
--

CREATE TABLE `admindishub` (
  `idadmin` char(8) NOT NULL,
  `nik_admin` varchar(30) NOT NULL,
  `nama_admin` varchar(30) NOT NULL,
  `email_admin` varchar(20) NOT NULL,
  `password_admin` varchar(15) NOT NULL,
  `pekerjaan_admin` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `admindishub`
--

INSERT INTO `admindishub` (`idadmin`, `nik_admin`, `nama_admin`, `email_admin`, `password_admin`, `pekerjaan_admin`) VALUES
('ADM001', '3204123456780001', 'Budi Santoso', 'budi.s@email.com', 'pass123', 'Staf IT'),
('ADM002', '3204123456780002', 'Ani Lestari', 'ani.l@email.com', 'rahasia', 'Analis Data'),
('ADM003', '3204123456780003', 'Rahmat Hidayat', 'rahmat.h@email.com', 'aman123', 'Koordinator Lapangan'),
('ADM004', '3204123456780004', 'Siti Aminah', 'siti.a@email.com', 'admin123', 'Staf Administrasi'),
('ADM005', '3204123456780005', 'Agus Setiawan', 'agus.s@email.com', 'qwerty', 'Pengawas'),
('ADM006', '3204123456780006', 'Dewi Sartika', 'dewi.s@email.com', 'password', 'Staf Perencanaan');

-- --------------------------------------------------------

--
-- Struktur dari tabel `angkot`
--

CREATE TABLE `angkot` (
  `idangkot` char(8) NOT NULL,
  `jenis_angkot` varchar(20) DEFAULT NULL,
  `plat_angkot` varchar(15) DEFAULT NULL,
  `kapasitas_angkot` int(11) DEFAULT NULL,
  `noalat_gps` varchar(15) DEFAULT NULL,
  `idtrayek` char(8) NOT NULL
) ;

--
-- Dumping data untuk tabel `angkot`
--

INSERT INTO `angkot` (`idangkot`, `jenis_angkot`, `plat_angkot`, `kapasitas_angkot`, `noalat_gps`, `idtrayek`) VALUES
('ANGK001', 'Suzuki Carry', 'D 1234 AB', 12, 'GPS001A', 'BB-DYH'),
('ANGK002', 'Daihatsu GranMax', 'B 5678 CD', 14, 'GPS002B', 'BB-KLP'),
('ANGK003', 'Mitsubishi L300', 'F 9012 EF', 10, 'GPS003C', 'BB-DYH'),
('ANGK004', 'Toyota Kijang', 'D 3456 GH', 11, 'GPS004D', 'ST-CMH'),
('ANGK005', 'Isuzu Panther', 'B 7890 IJ', 13, 'GPS005E', 'ST-GNB'),
('ANGK006', 'Suzuki APV', 'F 1230 KL', 12, 'GPS006F', 'ST-GNB');

-- --------------------------------------------------------

--
-- Struktur dari tabel `dikelola`
--

CREATE TABLE `dikelola` (
  `idkelola` char(8) NOT NULL,
  `idadmin` char(8) DEFAULT NULL,
  `norute` char(8) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `dikelola`
--

INSERT INTO `dikelola` (`idkelola`, `idadmin`, `norute`) VALUES
('KLA001', 'ADM001', 'RT-0001'),
('KLA002', 'ADM002', 'RT-0002'),
('KLA003', 'ADM001', 'RT-0006'),
('KLA004', 'ADM003', 'RT-0003'),
('KLA005', 'ADM004', 'RT-0004'),
('KLA006', 'ADM005', 'RT-0005');

-- --------------------------------------------------------

--
-- Struktur dari tabel `faq`
--

CREATE TABLE `faq` (
  `id` int(11) NOT NULL,
  `pertanyaan` varchar(255) NOT NULL,
  `jawaban` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `faq`
--

INSERT INTO `faq` (`id`, `pertanyaan`, `jawaban`) VALUES
(1, 'Apakah aplikasi Ngangkot gratis digunakan?', 'Ya, semua fitur di aplikasi Ngangkot bisa diakses secara gratis.'),
(2, 'Bagaimana cara melihat rute angkot dari lokasi saya?', 'Gunakan fitur \"Navigasi\", masukkan lokasi awal dan tujuan untuk melihat rute angkot yang tersedia.'),
(3, 'Apa yang harus saya lakukan jika menemukan supir yang tidak sopan?', 'Laporkan melalui menu \"Laporan\" dan pilih kategori yang sesuai untuk mengirimkan keluhan.'),
(4, 'Apakah saya perlu daftar untuk menggunakan Ngangkot?', 'Ya, untuk menyimpan riwayat dan rute favorit, kamu perlu melakukan registrasi terlebih dahulu.');

-- --------------------------------------------------------

--
-- Struktur dari tabel `jalan_dilalui`
--

CREATE TABLE `jalan_dilalui` (
  `idjalan` char(8) NOT NULL,
  `nama_jalan` varchar(30) DEFAULT NULL,
  `pjg_jalan` int(11) DEFAULT NULL,
  `norute` char(8) DEFAULT NULL,
  `urutan_berangkat` int(11) DEFAULT NULL,
  `urutan_pulang` int(11) DEFAULT NULL
) ;

--
-- Dumping data untuk tabel `jalan_dilalui`
--

INSERT INTO `jalan_dilalui` (`idjalan`, `nama_jalan`, `pjg_jalan`, `norute`, `urutan_berangkat`, `urutan_pulang`) VALUES
('JL-00001', 'Terminal Buah Batu', 0, 'RT-0001', 1, 9),
('JL-00002', 'Jl. Buah Batu', 3200, 'RT-0001', 2, 5),
('JL-00003', 'Jl. Lengkong Besar', 1500, 'RT-0001', 6, 3),
('JL-00004', 'Terminal Kebon Kelapa', 0, 'RT-0001', 9, 1),
('JL-00005', 'Jl. Gurame', 1800, 'RT-0001', 3, NULL),
('JL-00006', 'Jl. Karapitan', 2500, 'RT-0001', 4, NULL),
('JL-00007', 'Jl. Lengkong Kecil', 800, 'RT-0001', 5, NULL),
('JL-00008', 'Jl. Ciateul', 1200, 'RT-0001', 7, NULL),
('JL-00009', 'Jl. Dewi Sartika', 2800, 'RT-0001', 8, NULL),
('JL-00010', 'Jl. Dalem Kaum', 1000, 'RT-0001', NULL, 2),
('JL-00011', 'Jl. Cikawao', 1400, 'RT-0001', NULL, 4),
('JL-00012', 'Jl. Banteng', 900, 'RT-0001', NULL, 6),
('JL-00013', 'Jl. Gajah', 700, 'RT-0001', NULL, 7),
('JL-00014', 'Jl. Terusan Buah Batu', 8000, 'RT-0002', 1, 2),
('JL-00015', 'Jl. Raya Bojongsoang', 4000, 'RT-0002', 2, 1),
('JL-00016', 'Terminal Stasiun', 0, 'RT-0003', 1, NULL),
('JL-00017', 'Jl. Suniaraja', 800, 'RT-0003', 2, 16),
('JL-00018', 'Jl. Otista', 600, 'RT-0003', 3, NULL),
('JL-00019', 'Jl. Stasiun Timur', 500, 'RT-0003', 4, NULL),
('JL-00020', 'Viaduct', 300, 'RT-0003', 5, NULL),
('JL-00021', 'Jl. Kebon Jukut', 400, 'RT-0003', 6, NULL),
('JL-00022', 'Jl. Kebon Kawung', 700, 'RT-0003', 7, 6),
('JL-00023', 'Jl. Pasir Kaliki', 1200, 'RT-0003', 8, 5),
('JL-00024', 'Jl. DR. Junjunan', 3500, 'RT-0003', 9, 13),
('JL-00025', 'Jl. Surya Sumantri', 2800, 'RT-0003', 10, 12),
('JL-00026', 'Jl. Lemah Nendeut', 1500, 'RT-0003', 11, 11),
('JL-00027', 'Jl. Sari Rasa', 800, 'RT-0003', 12, 10),
('JL-00028', 'Jl. Sari Wangi', 600, 'RT-0003', 13, 9),
('JL-00029', 'Jl. Sari Manah', 500, 'RT-0003', 14, 8),
('JL-00030', 'Jl. Sari Asih', 400, 'RT-0003', 15, 7),
('JL-00031', 'Terminal Sarijadi', 0, 'RT-0003', 16, 1),
('JL-00032', 'Jl. Pajajaran', 1000, 'RT-0003', NULL, 2),
('JL-00033', 'Jl. Cicendo', 800, 'RT-0003', NULL, 3),
('JL-00034', 'Jl. Kebon Jati', 600, 'RT-0003', NULL, 4),
('JL-00035', 'Cimindi', 0, 'RT-0004', 1, 7),
('JL-00036', 'Jl. Gunung Batu', 2500, 'RT-0004', 2, 6),
('JL-00037', 'Jl. DR. Junjunan', 3500, 'RT-0004', 3, 5),
('JL-00038', 'Jl. Cipedes Kidul', 1800, 'RT-0004', 4, 4),
('JL-00039', 'Jl. Sukajadi', 2200, 'RT-0004', 5, 3),
('JL-00040', 'Jl. Cemara', 800, 'RT-0004', 6, NULL),
('JL-00041', 'Jl. Jurang', 600, 'RT-0004', 7, NULL),
('JL-00042', 'Jl. Sederhana', 1500, 'RT-0004', 8, 1),
('JL-00043', 'Jl. Sukagalih', 1200, 'RT-0004', NULL, 2),
('JL-00044', 'Terminal Gunung Batu', 0, 'RT-0005', 1, 15),
('JL-00045', 'Jl. Gunung Batu', 2500, 'RT-0005', 2, 14),
('JL-00046', 'Jl. DR. Junjunan', 3500, 'RT-0005', 3, 13),
('JL-00047', 'Jl. Westhoff', 800, 'RT-0005', 4, 12),
('JL-00048', 'Jl. Pasteur', 2200, 'RT-0005', 5, 11),
('JL-00049', 'Jl. Cihampelas', 1800, 'RT-0005', 6, 10),
('JL-00050', 'Jl. Wastu Kencana', 1200, 'RT-0005', 7, 9),
('JL-00051', 'Jl. Pajajaran', 1500, 'RT-0005', 8, 8),
('JL-00052', 'Jl. Cicendo', 900, 'RT-0005', 9, 7),
('JL-00053', 'Jl. Kebon Kawung', 700, 'RT-0005', 10, 6),
('JL-00054', 'Jl. Pasir Kaliki', 1200, 'RT-0005', 11, 5),
('JL-00055', 'Jl. Kebon Jati', 600, 'RT-0005', 12, 4),
('JL-00056', 'Jl. Suniaraja', 800, 'RT-0005', 13, 3),
('JL-00057', 'Terminal Stasiun', 0, 'RT-0005', 14, 1),
('JL-00058', 'Jl. Otista', 600, 'RT-0005', 15, NULL),
('JL-00059', 'Jl. Stasiun Timur', 500, 'RT-0005', 16, NULL),
('JL-00060', 'Viaduct', 300, 'RT-0005', 17, NULL),
('JL-00061', 'Jl. Perintis Kemerdekaan', 1000, 'RT-0005', NULL, 2),
('JL-00062', 'Jl. Rivai', 800, 'RT-0005', NULL, 16),
('JL-00063', 'Jl. Rum', 600, 'RT-0005', NULL, 17),
('JL-00064', 'Jl. Gunawan', 500, 'RT-0005', NULL, 18),
('JL-00065', 'Jl. Otten', 400, 'RT-0005', NULL, 19);

-- --------------------------------------------------------

--
-- Struktur dari tabel `keluhan`
--

CREATE TABLE `keluhan` (
  `idkeluhan` char(8) NOT NULL,
  `tgl_keluhan` datetime DEFAULT NULL,
  `tujuan_keluhan` varchar(15) DEFAULT NULL,
  `isi_keluhan` tinytext DEFAULT NULL,
  `lampiran` mediumblob DEFAULT NULL,
  `idpeng` varchar(15) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `keluhan`
--

INSERT INTO `keluhan` (`idkeluhan`, `tgl_keluhan`, `tujuan_keluhan`, `isi_keluhan`, `lampiran`, `idpeng`) VALUES
('KL001', '2025-05-01 08:00:00', 'PMD001', 'Angkot terlambat datang', NULL, 'PG001'),
('KL002', '2025-05-10 09:15:00', 'PMD002', 'Pengemudi kurang ramah', NULL, 'PG004'),
('KL003', '2025-05-19 10:20:00', 'PMD003', 'Angkot penuh sesak', NULL, 'PG001'),
('KL004', '2025-05-22 11:10:00', 'PMD004', 'Rute tidak jelas', NULL, 'PG006'),
('KL005', '2025-05-27 12:45:00', 'PMD005', 'Pengemudi kurang sopan', NULL, 'PG003'),
('KL006', '2025-05-30 13:30:00', 'PMD002', 'Kebersihan angkot kurang terjaga', NULL, 'PG004');

-- --------------------------------------------------------

--
-- Struktur dari tabel `mengendarai`
--

CREATE TABLE `mengendarai` (
  `idkendara` char(8) NOT NULL,
  `idangkot` char(8) DEFAULT NULL,
  `idpmd` char(8) DEFAULT NULL,
  `tgl_pjln` date DEFAULT NULL,
  `jam_brkt` datetime DEFAULT NULL,
  `jam_selesai` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `mengendarai`
--

INSERT INTO `mengendarai` (`idkendara`, `idangkot`, `idpmd`, `tgl_pjln`, `jam_brkt`, `jam_selesai`) VALUES
('AA1-0001', 'ANGK001', 'PMD001', '2026-01-01', '2026-01-01 06:30:00', '2026-01-01 15:30:00'),
('AA1-0002', 'ANGK002', 'PMD002', '2026-01-01', '2026-01-01 06:40:00', '2026-01-01 15:50:00'),
('AA1-0003', 'ANGK003', 'PMD003', '2026-01-01', '2026-01-01 06:43:00', '2026-01-01 16:30:00'),
('AA1-0004', 'ANGK004', 'PMD004', '2026-01-01', '2026-01-01 06:45:00', '2026-01-01 16:00:00'),
('AA1-0005', 'ANGK005', 'PMD005', '2026-01-01', '2026-01-01 06:00:00', '2026-01-01 15:00:00'),
('AA1-0006', 'ANGK006', 'PMD006', '2026-01-01', '2026-01-01 06:10:00', '2026-01-01 15:32:00');

-- --------------------------------------------------------

--
-- Struktur dari tabel `nomortelp_admindishub`
--

CREATE TABLE `nomortelp_admindishub` (
  `notelpmin` varchar(15) NOT NULL,
  `idadmin` char(8) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `nomortelp_admindishub`
--

INSERT INTO `nomortelp_admindishub` (`notelpmin`, `idadmin`) VALUES
('081234567890', 'ADM001'),
('081234567891', 'ADM001'),
('082198765432', 'ADM002'),
('083811223344', 'ADM003'),
('085766554433', 'ADM004'),
('087899001122', 'ADM005'),
('089612345678', 'ADM006');

-- --------------------------------------------------------

--
-- Struktur dari tabel `nomortelp_pengemudi`
--

CREATE TABLE `nomortelp_pengemudi` (
  `notelppmd` varchar(15) NOT NULL,
  `idpmd` char(8) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `nomortelp_pengemudi`
--

INSERT INTO `nomortelp_pengemudi` (`notelppmd`, `idpmd`) VALUES
('828372817483', 'PMD001'),
('88237426718', 'PMD002'),
('83242987481', 'PMD003'),
('824392874', 'PMD004'),
('834625348164', 'PMD005'),
('815461280938', 'PMD006');

-- --------------------------------------------------------

--
-- Struktur dari tabel `nomortelp_pengguna`
--

CREATE TABLE `nomortelp_pengguna` (
  `notelppeng` varchar(15) NOT NULL,
  `idpeng` char(8) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `nomortelp_pengguna`
--

INSERT INTO `nomortelp_pengguna` (`notelppeng`, `idpeng`) VALUES
('081234567890', 'PG001'),
('082345678901', 'PG002'),
('083456789012', 'PG003'),
('084567890123', 'PG004'),
('085678901234', 'PG005'),
('086789012345', 'PG006');

-- --------------------------------------------------------

--
-- Struktur dari tabel `pendapatan`
--

CREATE TABLE `pendapatan` (
  `idpendapatan` char(8) NOT NULL,
  `tgl_input` datetime NOT NULL,
  `jmlh_pendapatan` int(11) NOT NULL,
  `idpmd` char(8) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `pendapatan`
--

INSERT INTO `pendapatan` (`idpendapatan`, `tgl_input`, `jmlh_pendapatan`, `idpmd`) VALUES
('PND00001', '2025-06-01 07:00:00', 300000, 'PMD001'),
('PND00002', '2025-06-01 11:00:00', 400000, 'PMD002'),
('PND00003', '2025-06-01 16:00:00', 440000, 'PMD003'),
('PND00004', '2025-06-02 07:00:00', 360000, 'PMD004'),
('PND00005', '2025-06-02 12:00:00', 480000, 'PMD005'),
('PND00006', '2025-06-02 17:00:00', 380000, 'PMD006');

-- --------------------------------------------------------

--
-- Struktur dari tabel `pengemudi`
--

CREATE TABLE `pengemudi` (
  `idpmd` char(8) NOT NULL,
  `nama_pmd` varchar(30) DEFAULT NULL,
  `jk_pmd` varchar(10) DEFAULT NULL,
  `jalan` varchar(25) DEFAULT NULL,
  `kota` varchar(15) DEFAULT NULL,
  `tgl_lhrpmd` date DEFAULT NULL
) ;

--
-- Dumping data untuk tabel `pengemudi`
--

INSERT INTO `pengemudi` (`idpmd`, `nama_pmd`, `jk_pmd`, `jalan`, `kota`, `tgl_lhrpmd`) VALUES
('PMD001', 'Agus Salim', 'Laki-laki', 'Jl. Merdeka', 'Bandung', '1985-01-12'),
('PMD002', 'Rudi Hartono', 'Laki-laki', 'Jl. Sudirman', 'Jakarta', '1990-03-25'),
('PMD003', 'Tono Sutrisno', 'Laki-laki', 'Jl. Asia Afrika', 'Bandung', '1987-07-04'),
('PMD004', 'Ridwan Suswono', 'Laki-laki', 'Jl. Soekarno Hatta', 'Surabaya', '1983-10-10'),
('PMD005', 'Steven Wiliam', 'Laki-laki', 'Jl. Dipatiukur', 'Bandung', '1992-06-30'),
('PMD006', 'Yanto Saputra', 'Laki-laki', 'Jl. Gajah Mada', 'Semarang', '1989-11-05');

-- --------------------------------------------------------

--
-- Struktur dari tabel `pengguna`
--

CREATE TABLE `pengguna` (
  `idpeng` char(8) NOT NULL,
  `namapeng` varchar(30) DEFAULT NULL,
  `email_peng` varchar(20) DEFAULT NULL,
  `password_peng` varchar(15) DEFAULT NULL,
  `pekerjaan_peng` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `pengguna`
--

INSERT INTO `pengguna` (`idpeng`, `namapeng`, `email_peng`, `password_peng`, `pekerjaan_peng`) VALUES
('PG001', 'Sabil', 'sabil@email.com', 'pass123', 'Mahasiswa'),
('PG002', 'Arkan', 'arkan@email.com', 'pass234', 'Mahasiswa'),
('PG003', 'Belva', 'belva@email.com', 'pass345', 'Mahasiswa'),
('PG004', 'Rafi', 'rafi@email.com', 'pass456', 'Mahasiswa'),
('PG005', 'Nina', 'nina@email.com', 'pass567', 'Driver'),
('PG006', 'Dewi', 'dewi@email.com', 'pass678', 'Admin');

-- --------------------------------------------------------

--
-- Struktur dari tabel `rute`
--

CREATE TABLE `rute` (
  `norute` char(8) NOT NULL,
  `tarif_rute` int(11) DEFAULT NULL,
  `panjang_rute` int(11) NOT NULL
) ;

--
-- Dumping data untuk tabel `rute`
--

INSERT INTO `rute` (`norute`, `tarif_rute`, `panjang_rute`) VALUES
('RT-0001', 5000, 18),
('RT-0002', 5000, 12),
('RT-0003', 5000, 15),
('RT-0004', 5000, 13),
('RT-0005', 5000, 22),
('RT-0006', 5000, 0);

-- --------------------------------------------------------

--
-- Struktur dari tabel `tips`
--

CREATE TABLE `tips` (
  `id` int(11) NOT NULL,
  `judul` varchar(100) NOT NULL,
  `deskripsi` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `tips`
--

INSERT INTO `tips` (`id`, `judul`, `deskripsi`) VALUES
(1, 'Bawa Uang Pas', 'Selalu siapkan uang kecil untuk membayar ongkos tanpa kesulitan.'),
(2, 'Pilih Angkot Resmi', 'Pastikan naik dari terminal atau halte resmi untuk keamanan dan kenyamanan.'),
(3, 'Jaga Barang Bawaan', 'Simpan tas di depan tubuh, hindari bermain HP di dekat pintu.'),
(4, 'Gunakan Aplikasi', 'Pantau posisi angkot dan rute melalui aplikasi Ngangkot agar tidak tersesat.');

-- --------------------------------------------------------

--
-- Struktur dari tabel `trayek`
--

CREATE TABLE `trayek` (
  `idtrayek` char(8) NOT NULL,
  `titik_awal` varchar(25) DEFAULT NULL,
  `titik_akhir` varchar(25) DEFAULT NULL,
  `gambar` varchar(15) DEFAULT NULL,
  `norute` char(8) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `trayek`
--

INSERT INTO `trayek` (`idtrayek`, `titik_awal`, `titik_akhir`, `gambar`, `norute`) VALUES
('BB-DYH', 'Buah Batu', 'Dayeuh Kolot', 'BB-DYH.png', 'RT-0002'),
('BB-KLP', 'Buah Batu', 'Kebon Kelapa', 'BB-KLP.png', 'RT-0001'),
('CM-SDH', 'Cimindi', 'Sederhana', 'CM-SDH.png', 'RT-0004'),
('ST-CMH', 'Stasiun Hall', 'Cimahi', 'ST-CMH.png', 'RT-0006'),
('ST-GNB', 'Stasiun Hall', 'Gunung Batu', 'ST-GNB.png', 'RT-0005'),
('ST-SRJ', 'Stasiun Hall', 'Sarijadi', 'ST-SRJ.png', 'RT-0003');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `admindishub`
--
ALTER TABLE `admindishub`
  ADD PRIMARY KEY (`idadmin`),
  ADD UNIQUE KEY `idadmin` (`idadmin`),
  ADD UNIQUE KEY `uk_email_admin` (`email_admin`),
  ADD UNIQUE KEY `uk_nik_admin` (`nik_admin`);

--
-- Indeks untuk tabel `angkot`
--
ALTER TABLE `angkot`
  ADD PRIMARY KEY (`idangkot`),
  ADD UNIQUE KEY `uk_plat_angkot` (`plat_angkot`),
  ADD UNIQUE KEY `uk_gps_angkot` (`noalat_gps`),
  ADD KEY `fk_angkot` (`idtrayek`);

--
-- Indeks untuk tabel `dikelola`
--
ALTER TABLE `dikelola`
  ADD PRIMARY KEY (`idkelola`),
  ADD KEY `fk_dikelola_admin` (`idadmin`),
  ADD KEY `fk_dikelola_rute` (`norute`);

--
-- Indeks untuk tabel `faq`
--
ALTER TABLE `faq`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `jalan_dilalui`
--
ALTER TABLE `jalan_dilalui`
  ADD PRIMARY KEY (`idjalan`),
  ADD KEY `idx_jalan_norute` (`norute`);

--
-- Indeks untuk tabel `keluhan`
--
ALTER TABLE `keluhan`
  ADD PRIMARY KEY (`idkeluhan`),
  ADD KEY `fk_keluhan` (`idpeng`);

--
-- Indeks untuk tabel `mengendarai`
--
ALTER TABLE `mengendarai`
  ADD PRIMARY KEY (`idkendara`),
  ADD KEY `fk_mengendarai_angkot` (`idangkot`),
  ADD KEY `fk_mengendarai_pengemudi` (`idpmd`);

--
-- Indeks untuk tabel `nomortelp_admindishub`
--
ALTER TABLE `nomortelp_admindishub`
  ADD PRIMARY KEY (`notelpmin`),
  ADD KEY `fk_notelp_admin` (`idadmin`);

--
-- Indeks untuk tabel `nomortelp_pengemudi`
--
ALTER TABLE `nomortelp_pengemudi`
  ADD PRIMARY KEY (`notelppmd`),
  ADD KEY `fk_notelp_pengemudi` (`idpmd`);

--
-- Indeks untuk tabel `nomortelp_pengguna`
--
ALTER TABLE `nomortelp_pengguna`
  ADD PRIMARY KEY (`notelppeng`),
  ADD KEY `fk_notelp_pengguna` (`idpeng`);

--
-- Indeks untuk tabel `pendapatan`
--
ALTER TABLE `pendapatan`
  ADD PRIMARY KEY (`idpendapatan`),
  ADD KEY `idpmd` (`idpmd`);

--
-- Indeks untuk tabel `pengemudi`
--
ALTER TABLE `pengemudi`
  ADD PRIMARY KEY (`idpmd`);

--
-- Indeks untuk tabel `pengguna`
--
ALTER TABLE `pengguna`
  ADD PRIMARY KEY (`idpeng`),
  ADD UNIQUE KEY `uk_email_pengguna` (`email_peng`);

--
-- Indeks untuk tabel `rute`
--
ALTER TABLE `rute`
  ADD PRIMARY KEY (`norute`);

--
-- Indeks untuk tabel `tips`
--
ALTER TABLE `tips`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `trayek`
--
ALTER TABLE `trayek`
  ADD PRIMARY KEY (`idtrayek`),
  ADD KEY `idx_trayek_norute` (`norute`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `faq`
--
ALTER TABLE `faq`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT untuk tabel `tips`
--
ALTER TABLE `tips`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `angkot`
--
ALTER TABLE `angkot`
  ADD CONSTRAINT `fk_angkot` FOREIGN KEY (`idtrayek`) REFERENCES `trayek` (`idtrayek`);

--
-- Ketidakleluasaan untuk tabel `dikelola`
--
ALTER TABLE `dikelola`
  ADD CONSTRAINT `fk_dikelola_admin` FOREIGN KEY (`idadmin`) REFERENCES `admindishub` (`idadmin`),
  ADD CONSTRAINT `fk_dikelola_rute` FOREIGN KEY (`norute`) REFERENCES `rute` (`norute`);

--
-- Ketidakleluasaan untuk tabel `jalan_dilalui`
--
ALTER TABLE `jalan_dilalui`
  ADD CONSTRAINT `fk_jalandilalui` FOREIGN KEY (`norute`) REFERENCES `rute` (`norute`);

--
-- Ketidakleluasaan untuk tabel `keluhan`
--
ALTER TABLE `keluhan`
  ADD CONSTRAINT `fk_keluhan` FOREIGN KEY (`idpeng`) REFERENCES `pengguna` (`idpeng`);

--
-- Ketidakleluasaan untuk tabel `mengendarai`
--
ALTER TABLE `mengendarai`
  ADD CONSTRAINT `fk_mengendarai_angkot` FOREIGN KEY (`idangkot`) REFERENCES `angkot` (`idangkot`),
  ADD CONSTRAINT `fk_mengendarai_pengemudi` FOREIGN KEY (`idpmd`) REFERENCES `pengemudi` (`idpmd`);

--
-- Ketidakleluasaan untuk tabel `nomortelp_admindishub`
--
ALTER TABLE `nomortelp_admindishub`
  ADD CONSTRAINT `fk_notelp_admin` FOREIGN KEY (`idadmin`) REFERENCES `admindishub` (`idadmin`) ON DELETE CASCADE,
  ADD CONSTRAINT `nomortelp_admindishub_ibfk_1` FOREIGN KEY (`idadmin`) REFERENCES `admindishub` (`idadmin`);

--
-- Ketidakleluasaan untuk tabel `nomortelp_pengemudi`
--
ALTER TABLE `nomortelp_pengemudi`
  ADD CONSTRAINT `fk_notelp_pengemudi` FOREIGN KEY (`idpmd`) REFERENCES `pengemudi` (`idpmd`) ON DELETE CASCADE,
  ADD CONSTRAINT `nomortelp_pengemudi_ibfk_1` FOREIGN KEY (`idpmd`) REFERENCES `pengemudi` (`idpmd`);

--
-- Ketidakleluasaan untuk tabel `nomortelp_pengguna`
--
ALTER TABLE `nomortelp_pengguna`
  ADD CONSTRAINT `fk_notelp_pengguna` FOREIGN KEY (`idpeng`) REFERENCES `pengguna` (`idpeng`) ON DELETE CASCADE,
  ADD CONSTRAINT `nomortelp_pengguna_ibfk_1` FOREIGN KEY (`idpeng`) REFERENCES `pengguna` (`idpeng`);

--
-- Ketidakleluasaan untuk tabel `pendapatan`
--
ALTER TABLE `pendapatan`
  ADD CONSTRAINT `pendapatan_ibfk_1` FOREIGN KEY (`idpmd`) REFERENCES `pengemudi` (`idpmd`);

--
-- Ketidakleluasaan untuk tabel `trayek`
--
ALTER TABLE `trayek`
  ADD CONSTRAINT `fk_trayek_rute` FOREIGN KEY (`norute`) REFERENCES `rute` (`norute`),
  ADD CONSTRAINT `trayek_ibfk_1` FOREIGN KEY (`norute`) REFERENCES `rute` (`norute`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
