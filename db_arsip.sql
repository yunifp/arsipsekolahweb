-- phpMyAdmin SQL Dump
-- version 5.1.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 22 Sep 2025 pada 07.45
-- Versi server: 10.4.22-MariaDB
-- Versi PHP: 7.3.33

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_arsip`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `backups`
--

CREATE TABLE `backups` (
  `id` int(11) NOT NULL,
  `filename` varchar(255) NOT NULL,
  `created_at` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Struktur dari tabel `ijazah`
--

CREATE TABLE `ijazah` (
  `id` int(11) NOT NULL,
  `nama_lengkap` varchar(30) NOT NULL,
  `tempat_lahir` varchar(30) NOT NULL,
  `tgl_lahir` varchar(20) NOT NULL,
  `no_un` varchar(30) NOT NULL,
  `no_ijazah` varchar(30) NOT NULL,
  `tahun_lulus` varchar(10) NOT NULL,
  `berkas` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data untuk tabel `ijazah`
--

INSERT INTO `ijazah` (`id`, `nama_lengkap`, `tempat_lahir`, `tgl_lahir`, `no_un`, `no_ijazah`, `tahun_lulus`, `berkas`) VALUES
(38, 'Hafid ', 'sdsgs', '01-12-2024', '29242', '292942942', '20202', 'INVOICE_02_November_20241.pdf'),
(39, 'djgnsskd', 'dskfmsdk', '01-12-2024', '2131', '23423', '2020', 'INVOICE_9_November_20241.pdf'),
(44, 'sdfvsd', '', '', '', '', '', 'INVOICE_BARU.pdf');

-- --------------------------------------------------------

--
-- Struktur dari tabel `nilai`
--

CREATE TABLE `nilai` (
  `id` int(11) NOT NULL,
  `jurusan` varchar(100) NOT NULL,
  `kelas` varchar(20) NOT NULL,
  `kode` varchar(5) NOT NULL,
  `semester` varchar(15) NOT NULL,
  `tahun_ajaran` varchar(20) NOT NULL,
  `guru` varchar(40) NOT NULL,
  `berkas` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data untuk tabel `nilai`
--

INSERT INTO `nilai` (`id`, `jurusan`, `kelas`, `kode`, `semester`, `tahun_ajaran`, `guru`, `berkas`) VALUES
(15, '', 'Kelas 8', 'A', '1 (Satu)', '2006', 'enying', 'INVOICE_9_November_2024_(1).docx');

-- --------------------------------------------------------

--
-- Struktur dari tabel `soal`
--

CREATE TABLE `soal` (
  `id` int(11) NOT NULL,
  `mapel` varchar(100) NOT NULL,
  `kode_mapel` varchar(20) NOT NULL,
  `kelas` varchar(20) NOT NULL,
  `kode` varchar(5) NOT NULL,
  `jurusan` varchar(100) NOT NULL,
  `semester` varchar(20) NOT NULL,
  `guru` varchar(30) NOT NULL,
  `tahun_ajaran` varchar(20) NOT NULL,
  `kurikulum` varchar(20) NOT NULL,
  `jenis` varchar(20) NOT NULL,
  `berkas` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data untuk tabel `soal`
--

INSERT INTO `soal` (`id`, `mapel`, `kode_mapel`, `kelas`, `kode`, `jurusan`, `semester`, `guru`, `tahun_ajaran`, `kurikulum`, `jenis`, `berkas`) VALUES
(10, 'Matematika', 'MTK', 'Kelas 10', 'A', '', '1 (Satu)', 'sdfuns', '2005', ',smg,smd', 'UTS', 'INVOICE_9_November_2024_(1).docx');

-- --------------------------------------------------------

--
-- Struktur dari tabel `surat_keluar`
--

CREATE TABLE `surat_keluar` (
  `id` int(11) NOT NULL,
  `namasurat` text NOT NULL,
  `tanggal` varchar(20) NOT NULL,
  `nomor` varchar(30) NOT NULL,
  `pengirim` varchar(100) NOT NULL,
  `perihal` varchar(20) NOT NULL,
  `tertuju` varchar(100) NOT NULL,
  `alamat` text NOT NULL,
  `disposisi` varchar(40) NOT NULL,
  `isi_disposisi` varchar(100) NOT NULL,
  `berkas` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data untuk tabel `surat_keluar`
--

INSERT INTO `surat_keluar` (`id`, `namasurat`, `tanggal`, `nomor`, `pengirim`, `perihal`, `tertuju`, `alamat`, `disposisi`, `isi_disposisi`, `berkas`) VALUES
(25, 'djsnfjsd', '14-09-2025', '132432', 'hafbhas', 'jdngss', 'ds s', 'dkjgndskjksd', 'Disposisi 1', 'kdsgjkds', 'INVOICE_28.pdf');

-- --------------------------------------------------------

--
-- Struktur dari tabel `surat_masuk`
--

CREATE TABLE `surat_masuk` (
  `id` int(11) NOT NULL,
  `nama_surat` varchar(255) NOT NULL,
  `tanggal` varchar(20) NOT NULL,
  `nomor` varchar(50) NOT NULL,
  `pengirim` varchar(255) NOT NULL,
  `perihal` varchar(100) NOT NULL,
  `disposisi` varchar(50) NOT NULL,
  `isi_disposisi` varchar(255) NOT NULL,
  `berkas` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data untuk tabel `surat_masuk`
--

INSERT INTO `surat_masuk` (`id`, `nama_surat`, `tanggal`, `nomor`, `pengirim`, `perihal`, `disposisi`, `isi_disposisi`, `berkas`) VALUES
(40, 'dshbfhjs', '01-12-2024', '234', 'hsfidf', 'kjdsfnie', 'Disposisi 1', 'hafiodf', '20aff3c8c27f906c8ff1bd9573276c51.pdf');

-- --------------------------------------------------------

--
-- Struktur dari tabel `tb_disposisi`
--

CREATE TABLE `tb_disposisi` (
  `id` int(11) NOT NULL,
  `disposisi` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data untuk tabel `tb_disposisi`
--

INSERT INTO `tb_disposisi` (`id`, `disposisi`) VALUES
(2, 'Disposisi 1');

-- --------------------------------------------------------

--
-- Struktur dari tabel `tb_pelajaran`
--

CREATE TABLE `tb_pelajaran` (
  `id` int(11) NOT NULL,
  `kode` varchar(20) NOT NULL,
  `mapel` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data untuk tabel `tb_pelajaran`
--

INSERT INTO `tb_pelajaran` (`id`, `kode`, `mapel`) VALUES
(2, 'MTK', 'Matematika'),
(3, 'B.ING', 'Bahasa Inggris'),
(4, 'SBD', 'Seni Budaya'),
(5, 'PABD', 'Pendidikan Agama dan Budi Pekerti');

-- --------------------------------------------------------

--
-- Struktur dari tabel `tb_sekolah`
--

CREATE TABLE `tb_sekolah` (
  `id` int(2) NOT NULL,
  `kepala_sekolah` varchar(40) NOT NULL,
  `nip` varchar(30) NOT NULL,
  `nama_sekolah` varchar(40) NOT NULL,
  `no_telp` varchar(20) NOT NULL,
  `email` varchar(100) NOT NULL,
  `alamat` text NOT NULL,
  `website` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data untuk tabel `tb_sekolah`
--

INSERT INTO `tb_sekolah` (`id`, `kepala_sekolah`, `nip`, `nama_sekolah`, `no_telp`, `email`, `alamat`, `website`) VALUES
(1, '', '', '', '08', 'smkn12acehsingkil@gmail.com', '', '');

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id` int(5) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `full_name` varchar(30) NOT NULL,
  `level` enum('Admin','User') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `full_name`, `level`) VALUES
(3, 'administrator', '$2y$10$Osq.1wC0noe4WzCo8e2TyuBqxxBZwuXVvbqkuwNAZXvq7YVgzsrjm\n', 'Administrator', 'Admin'),
(4, 'admin', '$2y$10$/M97TY71fJQE7jXP8OZqIucarT5pOTTm/IjrGzMzw22uAY.RY6nFa\n', 'petugas', 'Admin');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `backups`
--
ALTER TABLE `backups`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `ijazah`
--
ALTER TABLE `ijazah`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `nilai`
--
ALTER TABLE `nilai`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `soal`
--
ALTER TABLE `soal`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `surat_keluar`
--
ALTER TABLE `surat_keluar`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `surat_masuk`
--
ALTER TABLE `surat_masuk`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `tb_disposisi`
--
ALTER TABLE `tb_disposisi`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `tb_pelajaran`
--
ALTER TABLE `tb_pelajaran`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `tb_sekolah`
--
ALTER TABLE `tb_sekolah`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `backups`
--
ALTER TABLE `backups`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `ijazah`
--
ALTER TABLE `ijazah`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=45;

--
-- AUTO_INCREMENT untuk tabel `nilai`
--
ALTER TABLE `nilai`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT untuk tabel `soal`
--
ALTER TABLE `soal`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT untuk tabel `surat_keluar`
--
ALTER TABLE `surat_keluar`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT untuk tabel `surat_masuk`
--
ALTER TABLE `surat_masuk`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=42;

--
-- AUTO_INCREMENT untuk tabel `tb_disposisi`
--
ALTER TABLE `tb_disposisi`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT untuk tabel `tb_pelajaran`
--
ALTER TABLE `tb_pelajaran`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT untuk tabel `tb_sekolah`
--
ALTER TABLE `tb_sekolah`
  MODIFY `id` int(2) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` int(5) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
