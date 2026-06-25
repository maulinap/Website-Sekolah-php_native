-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 14 Apr 2025 pada 13.16
-- Versi server: 10.4.32-MariaDB
-- Versi PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `yayasan_almansur`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `admin`
--

CREATE TABLE `admin` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `nama_lengkap` varchar(50) DEFAULT NULL,
  `jabatan` varchar(50) DEFAULT NULL,
  `hak_akses` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data untuk tabel `admin`
--

INSERT INTO `admin` (`id`, `username`, `password`, `nama_lengkap`, `jabatan`, `hak_akses`) VALUES
(1, 'admin', '21232f297a57a5a743894a0e4a801fc3', 'Rafika', 'Administrator', 'Operator'),
(3, 'diba', '21232f297a57a5a743894a0e4a801fc3', 'diba', 'admin', 'Admin'),
(14, 'maulina', '8ca60e2e1ace2acbc214075615b14b41', 'Maulina Putri', 'admin', 'Admin');

-- --------------------------------------------------------

--
-- Struktur dari tabel `guru`
--

CREATE TABLE `guru` (
  `id_guru` int(11) NOT NULL,
  `nama` varchar(100) DEFAULT NULL,
  `tanggal_lahir` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `aktif_mengajar` date DEFAULT NULL,
  `instansi` varchar(50) DEFAULT NULL,
  `foto` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `guru`
--

INSERT INTO `guru` (`id_guru`, `nama`, `tanggal_lahir`, `email`, `aktif_mengajar`, `instansi`, `foto`) VALUES
(1, 'Fatkhur Rochman S.H', 'Demak, 10 Oktober 1984', 'fatkhurrochman525@gmail.com', '2021-07-11', 'Yayasan Al Mansur', 'KETUA YAYASAN.jpg'),
(2, 'Duwi Okta Rinda S.Pd', 'Palembang, 13 Oktober 1993', 'duwioktarinda643@gmail.com', '2021-07-11', 'TK Islam Al - Mansur', 'KEPSEK TK.jpg'),
(3, 'Muhamad Yunus M.Pd.I', 'Demak, 13 Juni 1982', 'madyunus1982@gmail.com', '2021-07-11', 'TPA Al Mansur', 'KEPSEK TPA.jpg'),
(4, 'Rafika Farkhul Awaliyah', 'Demak, 01 Agustus 2003', 'rafikaawaliya@gmail.com', '2021-07-11', 'TK Islam Al - Mansur', 'BU FIKA.jpg'),
(5, 'Lukmarti Mujianah', 'Demak, 02 September 1980 ', 'lukmarti.lm@gmail.com', '2021-07-11', 'TK Islam Al - Mansur', 'BU LULUK.jpg'),
(6, 'Shinta Zahrotul Aqifah', 'Demak, 02 Juni 2003', 'shintazahrotulaqifah@gmail.com', '2021-07-11', 'TPA Al Mansur', 'BU SINTA.jpg'),
(7, 'Sumarti', 'Demak, 02 Juni 1968', 'sumarti634@gmail.com', '2024-07-11', 'TPA Al Mansur', 'BU SUMARTI.jpg'),
(8, 'Solechatun', 'Demak, 23 Juni 1985', 'solechatun674@gmail.com', '2021-07-11', 'TPA Al Mansur', 'BU SOLECHATUN.jpg'),
(9, 'Untati', 'Demak, 08 Maret 1998', 'untati26@gmail.com', '2022-07-11', 'TK Islam Al Mansur', 'BU UNTATI.jpg');

-- --------------------------------------------------------

--
-- Struktur dari tabel `kritik_saran`
--

CREATE TABLE `kritik_saran` (
  `id_kritik` int(11) NOT NULL,
  `nama` varchar(50) NOT NULL DEFAULT '',
  `email` varchar(50) NOT NULL DEFAULT '',
  `no_telp` char(15) NOT NULL DEFAULT '',
  `kritik` text NOT NULL,
  `balasan` text DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data untuk tabel `kritik_saran`
--

INSERT INTO `kritik_saran` (`id_kritik`, `nama`, `email`, `no_telp`, `kritik`, `balasan`) VALUES
(1, 'mumu', 'email.com', '08772727365335', 'kritik', 'iyaaa'),
(2, 'Doe', 'john@example.com', '08773756546', 'kritik ke 2', 'okee'),
(3, 'mumu', 'data\"gmail.com', '087665435', 'kritik 3', NULL),
(4, 'data', 'joni@example.com', '087737546', 'kritik ke 3', NULL),
(5, 'data', 'joni@example.com', '087737546', 'kritik ke 3', NULL),
(6, 'rafika', 'muji@gmail.com', '087727233334', ' saran 1', NULL),
(7, 'rafika1', 'fika@gmail.com', '0877272334', ' saran 2', NULL),
(8, 'rafika2', 'fika@gmail.com', '0877272334', ' saran 2', NULL),
(9, 'namaku', 'namaku@gmail.com', '90387635343', ' saran dari namaku', NULL),
(10, 'denny', 'emaial@gmail.com', '121234', ' bagus', NULL),
(12, 'Kennan', 'kennan@gmail.com', '0187264543', 'kritik', NULL),
(13, 'maulina', 'maulinaputri58@gmail.com', '133244256562', 'oke', NULL);

-- --------------------------------------------------------

--
-- Struktur dari tabel `pendaftaran`
--

CREATE TABLE `pendaftaran` (
  `id_daftar` int(11) NOT NULL,
  `nama_siswa` varchar(50) DEFAULT NULL,
  `nik` varchar(50) DEFAULT NULL,
  `jenis_kelamin` varchar(50) DEFAULT NULL,
  `nama_ortu` varchar(50) DEFAULT NULL,
  `alamat` varchar(50) DEFAULT NULL,
  `tempat_lahir` varchar(50) DEFAULT NULL,
  `tgl_lahir` date DEFAULT NULL,
  `telp` varchar(50) DEFAULT NULL,
  `lembaga` varchar(50) DEFAULT NULL,
  `file` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data untuk tabel `pendaftaran`
--

INSERT INTO `pendaftaran` (`id_daftar`, `nama_siswa`, `nik`, `jenis_kelamin`, `nama_ortu`, `alamat`, `tempat_lahir`, `tgl_lahir`, `telp`, `lembaga`, `file`) VALUES
(1, 'rafika', '3321020324552425', 'laki_laki', 'qoryatun', 'semarang', 'demak', '2021-07-01', '087727233334', NULL, '2025-01-10'),
(2, 'Raissa rahmawati', '3321020277775223', 'perempuan', 'Sutono', 'Dukun', 'DEMAK', '2018-02-15', '0877278464', 'TK Islam Al Mansur', '2025-02-15'),
(3, 'Lulu', '3456788900', 'perempuan', 'Sumi', 'Demak', 'Demak ', '2020-06-09', '0893458346', 'TPA Al Mansur', ''),
(4, 'Sisi', '3456788900', 'perempuan', 'Susi', 'Demak', 'Demak ', '2021-05-19', '07654321', 'TPA Al Mansur', '1744534866_berkas.pdf');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `guru`
--
ALTER TABLE `guru`
  ADD PRIMARY KEY (`id_guru`);

--
-- Indeks untuk tabel `kritik_saran`
--
ALTER TABLE `kritik_saran`
  ADD PRIMARY KEY (`id_kritik`);

--
-- Indeks untuk tabel `pendaftaran`
--
ALTER TABLE `pendaftaran`
  ADD KEY `Index 1` (`id_daftar`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `admin`
--
ALTER TABLE `admin`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT untuk tabel `guru`
--
ALTER TABLE `guru`
  MODIFY `id_guru` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT untuk tabel `kritik_saran`
--
ALTER TABLE `kritik_saran`
  MODIFY `id_kritik` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT untuk tabel `pendaftaran`
--
ALTER TABLE `pendaftaran`
  MODIFY `id_daftar` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
