-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 30 Des 2025 pada 13.44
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
-- Database: `plut`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `barang`
--

CREATE TABLE `barang` (
  `id_barang` int(11) NOT NULL,
  `nama_barang` varchar(100) NOT NULL,
  `id_kategori` int(11) DEFAULT NULL,
  `harga` decimal(12,2) DEFAULT NULL,
  `stok` int(11) NOT NULL DEFAULT 0,
  `tanggal_expired` date DEFAULT NULL,
  `keterangan` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `barang`
--

INSERT INTO `barang` (`id_barang`, `nama_barang`, `id_kategori`, `harga`, `stok`, `tanggal_expired`, `keterangan`, `created_at`) VALUES
(9, 'pisau', 5, 7500.00, 6, '2026-01-30', NULL, '2025-12-30 03:16:22'),
(10, 'beras', 3, 65000.00, 8, '2026-01-01', NULL, '2025-12-30 03:32:13'),
(11, 'topi rotan', 6, 7000.00, 2, '2026-04-28', NULL, '2025-12-30 03:51:30'),
(12, 'Meja kain', 7, 5000.00, 19, '2025-12-09', NULL, '2025-12-30 04:23:03'),
(16, 'susu', 9, 7600.00, 114, '2026-03-19', NULL, '2025-12-30 10:53:13'),
(18, 'kopi putih', 9, 2000.00, 12, '2026-02-11', NULL, '2025-12-30 11:05:02'),
(27, 'kopi susu', 9, 3000.00, 11, '2026-02-12', 'susu campur racun', '2025-12-30 11:28:52'),
(29, 'kopu putih', 9, 1000.00, 17, '2026-03-12', 'susu racun', '2025-12-30 11:30:35');

-- --------------------------------------------------------

--
-- Struktur dari tabel `barang_keluar`
--

CREATE TABLE `barang_keluar` (
  `id_keluar` int(11) NOT NULL,
  `id_barang` int(11) NOT NULL,
  `jumlah` int(11) NOT NULL,
  `tanggal` date NOT NULL,
  `tujuan` varchar(100) DEFAULT NULL,
  `keterangan` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `barang_keluar`
--

INSERT INTO `barang_keluar` (`id_keluar`, `id_barang`, `jumlah`, `tanggal`, `tujuan`, `keterangan`) VALUES
(4, 11, 2, '2025-12-30', 'Terjual', 'Terjual acara festival'),
(6, 10, 1, '2025-12-30', 'terjual', 'di beli pak seli'),
(7, 9, 2, '2025-12-30', 'Terjual', 'di beli geng kapak'),
(8, 11, 1, '2025-12-30', 'terjual', 'di beli ketua'),
(9, 12, 2, '2025-12-30', 'Terjual', 'M hji'),
(10, 10, 1, '2025-12-30', 'Terjual', '');

-- --------------------------------------------------------

--
-- Struktur dari tabel `barang_masuk`
--

CREATE TABLE `barang_masuk` (
  `id_masuk` int(11) NOT NULL,
  `id_barang` int(11) NOT NULL,
  `kode_barang` varchar(20) NOT NULL,
  `nama_barang` varchar(100) NOT NULL,
  `id_kategori` int(11) DEFAULT NULL,
  `tanggal_produksi` date DEFAULT NULL,
  `tanggal_expired` date DEFAULT NULL,
  `harga` decimal(12,2) DEFAULT NULL,
  `id_supplier` int(11) DEFAULT NULL,
  `Stok` int(11) NOT NULL,
  `tanggal` date NOT NULL,
  `keterangan` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `barang_masuk`
--

INSERT INTO `barang_masuk` (`id_masuk`, `id_barang`, `kode_barang`, `nama_barang`, `id_kategori`, `tanggal_produksi`, `tanggal_expired`, `harga`, `id_supplier`, `Stok`, `tanggal`, `keterangan`) VALUES
(3, 8, '002', 'keranjang', 4, '2025-12-30', '2026-01-08', 40000.00, NULL, 6, '2025-12-30', ''),
(4, 9, '003', 'pisau', 5, '2025-12-30', '2026-01-06', 7500.00, NULL, 8, '2025-12-30', ''),
(5, 10, '044', 'beras', 3, '2025-12-30', '2026-01-30', 65000.00, NULL, 10, '2025-12-30', ''),
(6, 11, '005', 'topi rotan', 6, '2025-12-30', '2026-07-29', 7000.00, NULL, 5, '2025-12-30', ''),
(7, 12, '009', 'Meja kain', 7, '2025-12-30', '2026-04-30', 5000.00, NULL, 21, '2025-12-30', ''),
(8, 13, '007', 'Palu kayu', 8, '2025-12-30', '2026-01-01', 70000.00, NULL, 13, '2025-12-30', ''),
(9, 0, '009', 'susu', 9, '2025-12-30', '2026-01-01', 4000.00, NULL, 13, '2025-12-30', ''),
(10, 15, '001', 'kacang', 3, '2025-04-01', '2026-02-28', 7000.00, NULL, 13, '2025-12-30', ''),
(11, 0, '001', 'kacang kerupuk', 0, '2025-10-01', '2026-01-30', 7000.00, NULL, 13, '2025-12-30', ''),
(12, 0, '001', 'Kerupuk kacang', 8, '2025-08-05', '2026-03-11', 6000.00, NULL, 14, '2025-12-30', ''),
(13, 0, '', '', 0, '0000-00-00', '0000-00-00', 0.00, NULL, 0, '0000-00-00', ''),
(14, 0, '', '', 0, '0000-00-00', '0000-00-00', 0.00, NULL, 0, '0000-00-00', ''),
(15, 0, '', '', 0, '0000-00-00', '0000-00-00', 0.00, NULL, 0, '0000-00-00', ''),
(16, 0, '', '', 0, '0000-00-00', '0000-00-00', 0.00, NULL, 0, '0000-00-00', ''),
(17, 0, '', '', 0, '0000-00-00', '0000-00-00', 0.00, NULL, 0, '0000-00-00', ''),
(18, 0, '', '', 0, '0000-00-00', '0000-00-00', 0.00, NULL, 0, '0000-00-00', ''),
(19, 0, '', '', 0, '0000-00-00', '0000-00-00', 0.00, NULL, 0, '0000-00-00', ''),
(20, 0, '', '', 0, '0000-00-00', '0000-00-00', 0.00, NULL, 0, '0000-00-00', ''),
(21, 0, '', '', 0, '0000-00-00', '0000-00-00', 0.00, NULL, 0, '0000-00-00', ''),
(22, 0, '', '', 0, '0000-00-00', '0000-00-00', 0.00, NULL, 0, '0000-00-00', ''),
(23, 0, '', '', 0, '0000-00-00', '0000-00-00', 0.00, NULL, 0, '0000-00-00', ''),
(24, 0, '', '', 0, '0000-00-00', '0000-00-00', 0.00, NULL, 0, '0000-00-00', ''),
(25, 0, '', '', 0, '0000-00-00', '0000-00-00', 0.00, NULL, 0, '0000-00-00', ''),
(26, 0, '', '', 0, '0000-00-00', '0000-00-00', 0.00, NULL, 0, '0000-00-00', ''),
(27, 0, '', '', 0, '0000-00-00', '0000-00-00', 0.00, NULL, 0, '0000-00-00', ''),
(28, 0, '', '', 0, '0000-00-00', '0000-00-00', 0.00, NULL, 0, '0000-00-00', ''),
(29, 0, '', '', 0, '0000-00-00', '0000-00-00', 0.00, NULL, 0, '0000-00-00', ''),
(30, 0, '', '', 0, '0000-00-00', '0000-00-00', 0.00, NULL, 0, '0000-00-00', ''),
(31, 0, '', '', 0, '0000-00-00', '0000-00-00', 0.00, NULL, 0, '0000-00-00', ''),
(32, 0, '', '', 0, '0000-00-00', '0000-00-00', 0.00, NULL, 0, '0000-00-00', ''),
(33, 0, '', '', 0, '0000-00-00', '0000-00-00', 0.00, NULL, 0, '0000-00-00', ''),
(34, 0, '', '', 0, '0000-00-00', '0000-00-00', 0.00, NULL, 0, '0000-00-00', ''),
(35, 0, '', '', 0, '0000-00-00', '0000-00-00', 0.00, NULL, 0, '0000-00-00', ''),
(36, 0, '', '', 0, '0000-00-00', '0000-00-00', 0.00, NULL, 0, '0000-00-00', ''),
(37, 0, '', '', 0, '0000-00-00', '0000-00-00', 0.00, NULL, 0, '0000-00-00', ''),
(38, 0, '', '', 0, '0000-00-00', '0000-00-00', 0.00, NULL, 0, '0000-00-00', ''),
(39, 0, '', '', 0, '0000-00-00', '0000-00-00', 0.00, NULL, 0, '0000-00-00', ''),
(40, 0, '', '', 0, '0000-00-00', '0000-00-00', 0.00, NULL, 0, '0000-00-00', ''),
(41, 0, '', '', 0, '0000-00-00', '0000-00-00', 0.00, NULL, 0, '0000-00-00', ''),
(42, 0, '', '', 0, '0000-00-00', '0000-00-00', 0.00, NULL, 0, '0000-00-00', ''),
(43, 0, '', '', 0, '0000-00-00', '0000-00-00', 0.00, NULL, 0, '0000-00-00', ''),
(44, 0, '', '', 0, '0000-00-00', '0000-00-00', 0.00, NULL, 0, '0000-00-00', ''),
(45, 0, '', '', 0, '0000-00-00', '0000-00-00', 0.00, NULL, 0, '0000-00-00', ''),
(46, 0, '', '', 0, '0000-00-00', '0000-00-00', 0.00, NULL, 0, '0000-00-00', ''),
(47, 0, '', '', 0, '0000-00-00', '0000-00-00', 0.00, NULL, 0, '0000-00-00', ''),
(48, 0, '', '', 0, '0000-00-00', '0000-00-00', 0.00, NULL, 0, '0000-00-00', ''),
(49, 0, '', '', 0, '0000-00-00', '0000-00-00', 0.00, NULL, 0, '0000-00-00', ''),
(50, 0, '', '', 0, '0000-00-00', '0000-00-00', 0.00, NULL, 0, '0000-00-00', ''),
(51, 0, '', '', 0, '0000-00-00', '0000-00-00', 0.00, NULL, 0, '0000-00-00', ''),
(52, 0, '', '', 0, '0000-00-00', '0000-00-00', 0.00, NULL, 0, '0000-00-00', ''),
(53, 0, '', '', 0, '0000-00-00', '0000-00-00', 0.00, NULL, 0, '0000-00-00', ''),
(54, 0, '', '', 0, '0000-00-00', '0000-00-00', 0.00, NULL, 0, '0000-00-00', ''),
(55, 0, '', '', 0, '0000-00-00', '0000-00-00', 0.00, NULL, 0, '0000-00-00', ''),
(56, 0, '', '', 0, '0000-00-00', '0000-00-00', 0.00, NULL, 0, '0000-00-00', ''),
(57, 0, '', '', 0, '0000-00-00', '0000-00-00', 0.00, NULL, 0, '0000-00-00', ''),
(58, 0, '', '', 0, '0000-00-00', '0000-00-00', 0.00, NULL, 0, '0000-00-00', ''),
(59, 0, '', '', 0, '0000-00-00', '0000-00-00', 0.00, NULL, 0, '0000-00-00', ''),
(60, 0, '', '', 0, '0000-00-00', '0000-00-00', 0.00, NULL, 0, '0000-00-00', ''),
(61, 0, '', '', 0, '0000-00-00', '0000-00-00', 0.00, NULL, 0, '0000-00-00', ''),
(62, 0, '', '', 0, '0000-00-00', '0000-00-00', 0.00, NULL, 0, '0000-00-00', ''),
(63, 0, '', '', 0, '0000-00-00', '0000-00-00', 0.00, NULL, 0, '0000-00-00', ''),
(64, 0, '', '', 0, '0000-00-00', '0000-00-00', 0.00, NULL, 0, '0000-00-00', ''),
(65, 0, '', '', 0, '0000-00-00', '0000-00-00', 0.00, NULL, 0, '0000-00-00', ''),
(66, 0, '', '', 0, '0000-00-00', '0000-00-00', 0.00, NULL, 0, '0000-00-00', ''),
(67, 0, '', '', 0, '0000-00-00', '0000-00-00', 0.00, NULL, 0, '0000-00-00', ''),
(68, 0, '', '', 0, '0000-00-00', '0000-00-00', 0.00, NULL, 0, '0000-00-00', ''),
(69, 0, '', '', 0, '0000-00-00', '0000-00-00', 0.00, NULL, 0, '0000-00-00', ''),
(70, 0, '', '', 0, '0000-00-00', '0000-00-00', 0.00, NULL, 0, '0000-00-00', ''),
(71, 0, '', '', 0, '0000-00-00', '0000-00-00', 0.00, NULL, 0, '0000-00-00', ''),
(72, 0, '', '', 0, '0000-00-00', '0000-00-00', 0.00, NULL, 0, '0000-00-00', ''),
(73, 0, '', '', 0, '0000-00-00', '0000-00-00', 0.00, NULL, 0, '0000-00-00', ''),
(74, 0, '', '', 0, '0000-00-00', '0000-00-00', 0.00, NULL, 0, '0000-00-00', ''),
(75, 0, '', '', 0, '0000-00-00', '0000-00-00', 0.00, NULL, 0, '0000-00-00', ''),
(76, 0, '', '', 0, '0000-00-00', '0000-00-00', 0.00, NULL, 0, '0000-00-00', ''),
(77, 0, '', '', 0, '0000-00-00', '0000-00-00', 0.00, NULL, 0, '0000-00-00', ''),
(78, 0, '', '', 0, '0000-00-00', '0000-00-00', 0.00, NULL, 0, '0000-00-00', ''),
(79, 0, '', '', 0, '0000-00-00', '0000-00-00', 0.00, NULL, 0, '0000-00-00', ''),
(80, 0, '', '', 0, '0000-00-00', '0000-00-00', 0.00, NULL, 0, '0000-00-00', ''),
(81, 0, '', '', 0, '0000-00-00', '0000-00-00', 0.00, NULL, 0, '0000-00-00', ''),
(82, 0, '', '', 0, '0000-00-00', '0000-00-00', 0.00, NULL, 0, '0000-00-00', ''),
(83, 0, '', '', 0, '0000-00-00', '0000-00-00', 0.00, NULL, 0, '0000-00-00', ''),
(84, 0, '', '', 0, '0000-00-00', '0000-00-00', 0.00, NULL, 0, '0000-00-00', ''),
(85, 0, '', '', 0, '0000-00-00', '0000-00-00', 0.00, NULL, 0, '0000-00-00', ''),
(86, 0, '', '', 0, '0000-00-00', '0000-00-00', 0.00, NULL, 0, '0000-00-00', ''),
(87, 0, '', '', 0, '0000-00-00', '0000-00-00', 0.00, NULL, 0, '0000-00-00', ''),
(88, 0, '', '', 0, '0000-00-00', '0000-00-00', 0.00, NULL, 0, '0000-00-00', ''),
(89, 0, '', '', 0, '0000-00-00', '0000-00-00', 0.00, NULL, 0, '0000-00-00', ''),
(90, 0, '', '', 0, '0000-00-00', '0000-00-00', 0.00, NULL, 0, '0000-00-00', ''),
(91, 0, '', '', 0, '0000-00-00', '0000-00-00', 0.00, NULL, 0, '0000-00-00', ''),
(92, 0, '', '', 0, '0000-00-00', '0000-00-00', 0.00, NULL, 0, '0000-00-00', ''),
(93, 0, '001', 'kerupuk kacang', 0, '2025-10-08', '2026-02-20', 70000.00, NULL, 13, '2025-12-30', ''),
(94, 0, '001', 'butu', 0, NULL, '2026-02-12', 7000.00, NULL, 0, '0000-00-00', NULL),
(95, 0, '4356', 'sdfsdf', 0, NULL, '2026-02-06', 24000.00, NULL, 12, '0000-00-00', NULL);

-- --------------------------------------------------------

--
-- Struktur dari tabel `kategori`
--

CREATE TABLE `kategori` (
  `id_kategori` int(11) NOT NULL,
  `nama_kategori` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `kategori`
--

INSERT INTO `kategori` (`id_kategori`, `nama_kategori`) VALUES
(1, 'Alat Tulis Kantor'),
(2, 'Elektronik'),
(3, 'makanan'),
(4, 'kerajinan'),
(5, 'alat potong'),
(6, 'aksesoris'),
(7, 'Peralatan'),
(8, 'Alat'),
(9, 'minuman');

-- --------------------------------------------------------

--
-- Struktur dari tabel `supplier`
--

CREATE TABLE `supplier` (
  `id_supplier` int(11) NOT NULL,
  `nama_supplier` varchar(100) NOT NULL,
  `nama_barang` varchar(100) DEFAULT NULL,
  `alamat` text DEFAULT NULL,
  `telepon` varchar(20) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `supplier`
--

INSERT INTO `supplier` (`id_supplier`, `nama_supplier`, `nama_barang`, `alamat`, `telepon`, `created_at`) VALUES
(3, 'denny', 'sandal kayu', 'pendem', '082244530607', '2025-12-30 03:59:41'),
(4, 'Glen', 'Sepatu kayu', 'beji', '4564576568679', '2025-12-30 04:27:02'),
(5, 'Kristin', 'Kopi luwak hitam', 'Bumi aji', '56756786', '2025-12-30 04:27:34'),
(6, 'Anya', 'Sabun kucing', 'Kajang', '067867898989', '2025-12-30 04:28:10'),
(7, 'Ronal', 'Senso', 'Loji', '08767864678', '2025-12-30 04:28:32');

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id_user` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','petugas') DEFAULT 'admin',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id_user`, `nama`, `username`, `password`, `role`, `created_at`) VALUES
(1, 'Admin Gudang', 'admin', '0192023a7bbd73250516f069df18b500', 'admin', '2025-12-29 13:05:59'),
(2, 'Denny Agung', 'D00007', '$2y$10$5Ph.oti/jjn40e1SOG.dneaF9mozK/CwmzBYIJV1VVk9hXdPgUWoG', 'admin', '2025-12-30 05:30:45');

-- --------------------------------------------------------

--
-- Stand-in struktur untuk tampilan `v_stok_barang`
-- (Lihat di bawah untuk tampilan aktual)
--


-- --------------------------------------------------------

--
-- Struktur untuk view `v_stok_barang`
--
DROP TABLE IF EXISTS `v_stok_barang`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `v_stok_barang`  AS SELECT `b`.`id_barang` AS `id_barang`, `b`.`nama_barang` AS `nama_barang`, `k`.`nama_kategori` AS `nama_kategori`, `b`.`harga` AS `harga`, `b`.`stok` AS `stok`, CASE WHEN `b`.`stok` <= 10 THEN 'Hampir Habis' ELSE 'Tersedia' END AS `status_stok` FROM (`barang` `b` left join `kategori` `k` on(`b`.`id_kategori` = `k`.`id_kategori`)) ;

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `barang`
--
ALTER TABLE `barang`
  ADD PRIMARY KEY (`id_barang`),
  ADD KEY `nama_barang` (`nama_barang`),
  ADD KEY `id_kategori` (`id_kategori`);

--
-- Indeks untuk tabel `barang_keluar`
--
ALTER TABLE `barang_keluar`
  ADD PRIMARY KEY (`id_keluar`),
  ADD KEY `id_barang` (`id_barang`);

--
-- Indeks untuk tabel `barang_masuk`
--
ALTER TABLE `barang_masuk`
  ADD PRIMARY KEY (`id_masuk`),
  ADD KEY `id_barang` (`nama_barang`),
  ADD KEY `id_supplier` (`id_supplier`),
  ADD KEY `barang_masuk_ibfk_1` (`id_barang`);

--
-- Indeks untuk tabel `kategori`
--
ALTER TABLE `kategori`
  ADD PRIMARY KEY (`id_kategori`);

--
-- Indeks untuk tabel `supplier`
--
ALTER TABLE `supplier`
  ADD PRIMARY KEY (`id_supplier`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id_user`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `barang`
--
ALTER TABLE `barang`
  MODIFY `id_barang` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;

--
-- AUTO_INCREMENT untuk tabel `barang_keluar`
--
ALTER TABLE `barang_keluar`
  MODIFY `id_keluar` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT untuk tabel `barang_masuk`
--
ALTER TABLE `barang_masuk`
  MODIFY `id_masuk` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=96;

--
-- AUTO_INCREMENT untuk tabel `kategori`
--
ALTER TABLE `kategori`
  MODIFY `id_kategori` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT untuk tabel `supplier`
--
ALTER TABLE `supplier`
  MODIFY `id_supplier` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id_user` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `barang`
--
ALTER TABLE `barang`
  ADD CONSTRAINT `barang_ibfk_1` FOREIGN KEY (`id_kategori`) REFERENCES `kategori` (`id_kategori`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Ketidakleluasaan untuk tabel `barang_keluar`
--
ALTER TABLE `barang_keluar`
  ADD CONSTRAINT `barang_keluar_ibfk_1` FOREIGN KEY (`id_barang`) REFERENCES `barang` (`id_barang`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `barang_masuk`
--
ALTER TABLE `barang_masuk`
  ADD CONSTRAINT `barang_masuk_ibfk_2` FOREIGN KEY (`id_supplier`) REFERENCES `supplier` (`id_supplier`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
