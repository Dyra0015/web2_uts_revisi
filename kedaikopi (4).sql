-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 12 Des 2025 pada 07.11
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
-- Database: `kedaikopi`
--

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
(1, 'Coffee Based (Kopi)'),
(2, 'Non-Coffee'),
(3, 'Teh');

-- --------------------------------------------------------

--
-- Struktur dari tabel `pelanggan`
--

CREATE TABLE `pelanggan` (
  `id_pelanggan` int(11) NOT NULL,
  `nama_pelanggan` varchar(100) NOT NULL,
  `no_telp` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `pelanggan`
--

INSERT INTO `pelanggan` (`id_pelanggan`, `nama_pelanggan`, `no_telp`) VALUES
(1, 'Dyra', '0897886868'),
(2, 'Kansa', '0896775757'),
(3, 'Dania', '0896676778'),
(4, 'Niken', NULL),
(5, 'Karin', NULL),
(6, 'Fazaaaa', '086464675787'),
(7, 'jenit', '-'),
(10, 'dfv', '090909'),
(11, 'kikit', '565474'),
(12, 'nikennnnnnnnn', '565474'),
(13, 'nvh', '90000'),
(14, 'Hani', NULL),
(15, 'Sabil', NULL),
(16, 'Nadin', NULL),
(17, 'Setia', NULL),
(18, 'Sybil', NULL),
(19, 'Tengku', NULL);

-- --------------------------------------------------------

--
-- Struktur dari tabel `produk`
--

CREATE TABLE `produk` (
  `kode_produk` varchar(10) NOT NULL,
  `nama_produk` varchar(100) NOT NULL,
  `id_kategori` int(11) DEFAULT NULL,
  `harga` int(11) NOT NULL,
  `stok` int(11) NOT NULL,
  `kategori` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `produk`
--

INSERT INTO `produk` (`kode_produk`, `nama_produk`, `id_kategori`, `harga`, `stok`, `kategori`) VALUES
('PR-011', 'Milk Tea', NULL, 8000, 100, 'Non-Coffee'),
('PR-060', 'Spanish Latte', NULL, 15000, 100, 'Coffee Based (Kopi)'),
('PR-31D', 'Blue Milk Tea', NULL, 8000, 100, 'Teh'),
('PR-360', 'Redvelvet Latte', NULL, 12000, 100, 'Coffee Based (Kopi)'),
('PR-428', 'Lychee Tea', NULL, 7000, 100, 'Teh'),
('PR-60E', 'Milky Strawberry', NULL, 12000, 100, 'Non-Coffee'),
('PR-7D0', 'Milky Lychee', NULL, 12000, 100, 'Non-Coffee'),
('PR-7SD', 'Moccachino', NULL, 12000, 100, 'Coffee Based (Kopi)'),
('PR-92N', 'Teh Telang', NULL, 7000, 100, 'Teh'),
('PR-AQ8', 'Milky Melon', NULL, 12000, 100, 'Non-Coffee'),
('PR-D19', 'Himalayan Butterscoth', NULL, 15000, 96, 'Non-Coffee'),
('PR-H72', 'Dalgona Coffe', NULL, 12000, 100, 'Coffee Based (Kopi)'),
('PR-JL0', 'Strawberry Tea', NULL, 7000, 99, 'Teh'),
('PR-JSV', 'Machiato', NULL, 12000, 100, 'Coffee Based (Kopi)'),
('PR-M2X', 'Taro Latte', NULL, 12000, 100, 'Coffee Based (Kopi)'),
('PR-OF0', 'Lemon Tea', NULL, 7000, 100, 'Teh'),
('PR-OZJ', 'Sparkling Tea', NULL, 8000, 100, 'Teh'),
('PR-QL5', 'Milky Curacau', NULL, 12000, 100, 'Non-Coffee'),
('PR-RW9', 'Dirty Matcha', NULL, 15000, 99, 'Non-Coffee'),
('PR-SZ1', 'Vanilla Latte', NULL, 10000, 100, 'Coffee Based (Kopi)'),
('PR-U84', 'Dark Chocolate', NULL, 12000, 99, 'Non-Coffee'),
('PR-W0W', 'Jasmine Tea', NULL, 5000, 91, 'Teh'),
('PR-WCA', 'Matcha Latte', NULL, 12000, 100, 'Coffee Based (Kopi)');

-- --------------------------------------------------------

--
-- Struktur dari tabel `riwayat_transaksi`
--

CREATE TABLE `riwayat_transaksi` (
  `id_riwayat` int(11) NOT NULL,
  `id_transaksi` varchar(50) DEFAULT NULL,
  `nama_pembeli` varchar(100) DEFAULT NULL,
  `nama_produk` varchar(100) DEFAULT NULL,
  `jumlah` int(11) DEFAULT NULL,
  `total_harga` int(11) DEFAULT NULL,
  `tanggal_transaksi` date DEFAULT NULL,
  `waktu_dibuat` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `riwayat_transaksi`
--

INSERT INTO `riwayat_transaksi` (`id_riwayat`, `id_transaksi`, `nama_pembeli`, `nama_produk`, `jumlah`, `total_harga`, `tanggal_transaksi`, `waktu_dibuat`) VALUES
(0, 'TR-C501DC', 'Dania', '011', 1, 12000, '2025-10-01', '2025-11-21 08:34:46'),
(0, 'TR-C501DC', 'Dania', '011', 1, 12000, '2025-10-01', '2025-11-21 08:34:57'),
(0, 'TR-C501DC', 'Dania', '009', 1, 12000, '2025-10-01', '2025-11-21 08:34:57'),
(0, 'TR-HHLDXY', 'dyra', '006', 1, 12000, '2025-10-01', '2025-11-21 08:36:19'),
(0, 'TR-84MDM2', 'Karin', '011', 1, 12000, '2025-10-10', '2025-11-21 08:38:07'),
(0, 'TR-917M4R', 'Kansa', '012', 1, 12000, '2025-10-18', '2025-11-21 08:39:12'),
(0, 'TR-917M4R', 'Kansa', '004', 1, 15000, '2025-10-18', '2025-11-21 08:39:12'),
(0, 'TR-NXTSR5', 'Niken', '004', 1, 15000, '2025-10-01', '2025-11-21 08:39:53'),
(0, 'TR-NXTSR5', 'Niken', '017', 1, 7000, '2025-10-01', '2025-11-21 08:39:53'),
(0, 'TR-BJPIPO', 'Salsa', '013', 1, 3000, '2025-11-10', '2025-11-21 08:40:18'),
(0, 'TR-GXPIW8', 'Kikit', '006', 1, 12000, '2025-11-15', '2025-11-21 08:42:12'),
(0, 'TR-RT62RZ', 'gerlyn', '007', 1, 12000, '2025-11-19', '2025-11-21 08:42:39'),
(0, 'TR-G4YHB3', 'faza', '008', 1, 12000, '2025-11-27', '2025-11-27 00:23:19'),
(0, 'TR-WG7MRY', 'Tyas', '009', 1, 12000, '2025-11-27', '2025-11-27 01:44:30'),
(0, 'TR-WG7MRY', 'Tyas', '007', 1, 12000, '2025-11-27', '2025-11-27 01:44:30'),
(0, 'TR-LKLA80', 'Tyas', 'K006', 1, 12000, '2025-11-27', '2025-11-27 03:22:25'),
(0, 'TR-LKLA80', 'Tyas', 'K012', 1, 12000, '2025-11-27', '2025-11-27 03:22:25'),
(0, 'TR-MP691M', 'Dyra', 'K011', 1, 12000, '2025-10-27', '2025-11-27 03:28:19'),
(0, 'TR-MP691M', 'Dyra', 'K008', 1, 12000, '2025-10-27', '2025-11-27 03:28:19'),
(0, 'TR-W5OB20', 'Kansa', 'K012', 1, 12000, '2025-10-27', '2025-11-27 03:28:52'),
(0, 'TR-W5OB20', 'Kansa', 'K004', 1, 15000, '2025-10-27', '2025-11-27 03:28:52'),
(0, 'TR-DYGGMY', 'Dania', 'K002', 1, 12000, '2025-10-27', '2025-11-27 03:29:16'),
(0, 'TR-9AAXOO', 'Niken', 'K009', 1, 12000, '2025-11-27', '2025-11-27 03:29:42'),
(0, 'TR-MP691M', 'Dyra', 'K011', 1, 12000, '2025-10-27', '2025-11-27 03:30:04'),
(0, 'TR-MP691M', 'Dyra', 'K008', 1, 12000, '2025-10-27', '2025-11-27 03:30:04'),
(0, 'TR-QJS8CW', 'Karin', 'K014', 1, 7000, '2025-11-27', '2025-11-27 03:30:31'),
(0, 'TR-QJS8CW', 'Karin', 'K006', 1, 12000, '2025-11-27', '2025-11-27 03:30:31'),
(0, 'TR-WEKS7A', 'Faza', 'K021', 1, 12000, '2025-11-27', '2025-11-27 03:30:54'),
(0, 'TR-WEKS7A', 'Faza', 'K021', 1, 12000, '2025-11-27', '2025-11-27 03:33:16'),
(0, 'TR-WEKS7A', 'Faza', 'K013', 1, 3000, '2025-11-27', '2025-11-27 03:33:16'),
(0, 'TR-WEKS7A', 'Faza', 'K021', 1, 12000, '2025-11-27', '2025-11-27 03:33:46'),
(0, 'TR-WEKS7A', 'Faza', 'K013', 1, 3000, '2025-11-27', '2025-11-27 03:33:46'),
(0, 'TR-3QE0PT', 'jenit', 'K004', 1, 15000, '2025-11-27', '2025-11-27 03:34:42'),
(0, 'TR-3QE0PT', 'jenit', 'K006', 1, 12000, '2025-11-27', '2025-11-27 03:34:42'),
(0, 'TR-HBD6K2', 'ophel', 'K001', 2, 20000, '2025-10-31', '2025-11-27 03:36:25'),
(0, 'TR-HBD6K2', 'ophel', 'K013', 1, 3000, '2025-10-31', '2025-11-27 03:36:25'),
(0, 'TR-WEKS7A', 'Fazaaaa', 'K021', 1, 12000, '2025-11-27', '2025-11-27 03:50:26'),
(0, 'TR-WEKS7A', 'Fazaaaa', 'K013', 1, 3000, '2025-11-27', '2025-11-27 03:50:26'),
(0, 'TR-8IXPRI', 'dfv', 'K023', 1, 12000, '2025-11-28', '2025-11-28 00:10:21'),
(0, 'TR-M0CV8W', 'kikit', 'K023', 3, 36000, '2025-11-28', '2025-11-28 00:20:46'),
(0, 'TR-M0CV8W', 'kikit', 'K013', 1, 3000, '2025-11-28', '2025-11-28 00:20:46'),
(0, 'TR-XJYP2B', 'nikennnnnnnnn', 'K015', 1, 8000, '2025-11-28', '2025-11-28 00:24:43'),
(0, 'TR-FUE0YU', 'nvh', 'K012', 1, 12000, '2025-11-28', '2025-11-28 00:27:16'),
(0, 'TR-Q6A2Z8', 'dfv', 'K009', 1, 12000, '2025-11-28', '2025-11-28 02:35:28'),
(0, 'TR-Q6A2Z8', 'dfv', 'K009', 1, 12000, '2025-11-28', '2025-11-28 02:36:23'),
(0, 'TR-Q6A2Z8', 'dfv', 'K023', 1, 12000, '2025-11-28', '2025-11-28 02:36:23'),
(0, 'TR-PPWPH4', 'dfv', 'K023', 1, 12000, '2025-11-28', '2025-11-28 02:39:00'),
(0, 'TR-PPWPH4', 'dfv', 'K017', 1, 7000, '2025-11-28', '2025-11-28 02:39:08'),
(0, 'TR-PPWPH4', 'dfv', 'K017', 1, 7000, '2025-11-28', '2025-11-28 02:39:24'),
(0, 'TR-PPWPH4', 'dfv', 'K023', 1, 12000, '2025-11-28', '2025-11-28 02:39:24'),
(0, 'TR-X85DWB', 'Kikit', 'K023', 1, 12000, '2025-11-28', '2025-11-28 03:17:01'),
(0, 'TR-X85DWB', 'Kikit', 'K023', 2, 24000, '2025-11-28', '2025-11-28 03:17:29'),
(0, 'TR-GPW3AS', 'niken', 'K024', 1, 0, '2025-12-09', '2025-12-09 02:35:54'),
(0, 'TR-TGO861', 'niken', 'PR-3060FHH', 1, 6868, '2025-12-11', '2025-12-11 05:32:06'),
(0, 'TR-D1EL2L', 'nvh', 'PR-3060FHH', 1, 6868, '2025-12-11', '2025-12-11 05:32:33'),
(0, 'TR-GPW3AS', 'niken', 'K024', 1, 0, '2025-12-09', '2025-12-11 05:51:33'),
(0, 'TR-GPW3AS', 'niken', 'PR-G69', 1, 8787, '2025-12-09', '2025-12-11 05:51:33'),
(0, 'TR-PI4XI2', 'kikit', 'PR-060', 1, 15000, '2025-12-12', '2025-12-12 05:55:11'),
(0, 'TR-ZGMFKU', 'Dyra', 'PR-D19', 1, 15000, '2025-12-01', '2025-12-12 05:55:42'),
(0, 'TR-OMYGCI', 'Dania', 'PR-D19', 1, 15000, '2025-12-01', '2025-12-12 05:56:03'),
(0, 'TR-8MBDXT', 'Kansa', 'PR-JL0', 1, 7000, '2025-12-12', '2025-12-12 05:56:22'),
(0, 'TR-JITSNV', 'Kansa', 'PR-W0W', 1, 5000, '2025-12-01', '2025-12-12 06:03:29'),
(0, 'TR-LYYFGX', 'Karin', 'PR-W0W', 1, 5000, '2025-12-01', '2025-12-12 06:03:57'),
(0, 'TR-LYYFGX', 'Karin', 'PR-D19', 1, 15000, '2025-12-01', '2025-12-12 06:03:57'),
(0, 'TR-ZQX5KQ', 'Niken', 'PR-W0W', 1, 5000, '2025-12-02', '2025-12-12 06:04:17'),
(0, 'TR-ZQX5KQ', 'Niken', 'PR-JL0', 1, 7000, '2025-12-02', '2025-12-12 06:04:17'),
(0, 'TR-ZQX5KQ', 'Niken', 'PR-RW9', 1, 15000, '2025-12-02', '2025-12-12 06:04:17'),
(0, 'TR-E8KDXN', 'Hani', 'PR-W0W', 1, 5000, '2025-12-02', '2025-12-12 06:04:35'),
(0, 'TR-E8KDXN', 'Hani', 'PR-U84', 1, 12000, '2025-12-02', '2025-12-12 06:04:35'),
(0, 'TR-PJV7QV', 'Sabil', 'PR-D19', 1, 15000, '2025-12-02', '2025-12-12 06:04:56'),
(0, 'TR-PJV7QV', 'Sabil', 'PR-W0W', 1, 5000, '2025-12-02', '2025-12-12 06:04:56'),
(0, 'TR-8HWGIG', 'Nadin', 'PR-W0W', 1, 5000, '2025-12-02', '2025-12-12 06:05:09'),
(0, 'TR-K9CWPA', 'Setia', 'PR-W0W', 1, 5000, '2025-12-02', '2025-12-12 06:05:23'),
(0, 'TR-UXAHBY', 'Sybil', 'PR-W0W', 1, 5000, '2025-12-03', '2025-12-12 06:05:38'),
(0, 'TR-QNF9HT', 'Tengku', 'PR-W0W', 1, 5000, '2025-12-03', '2025-12-12 06:05:54');

-- --------------------------------------------------------

--
-- Struktur dari tabel `transaksi`
--

CREATE TABLE `transaksi` (
  `id_transaksi` char(50) NOT NULL,
  `nama_pembeli` varchar(255) NOT NULL,
  `nama_produk` varchar(50) NOT NULL,
  `jumlah` int(11) NOT NULL,
  `total_harga` int(11) NOT NULL,
  `tanggal` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `transaksi`
--

INSERT INTO `transaksi` (`id_transaksi`, `nama_pembeli`, `nama_produk`, `jumlah`, `total_harga`, `tanggal`) VALUES
('TR-ZGMFKU', 'Dyra', 'PR-D19', 1, 15000, '2025-12-01'),
('TR-OMYGCI', 'Dania', 'PR-D19', 1, 15000, '2025-12-01'),
('TR-JITSNV', 'Kansa', 'PR-W0W', 1, 5000, '2025-12-01'),
('TR-LYYFGX', 'Karin', 'PR-W0W', 1, 5000, '2025-12-01'),
('TR-LYYFGX', 'Karin', 'PR-D19', 1, 15000, '2025-12-01'),
('TR-ZQX5KQ', 'Niken', 'PR-W0W', 1, 5000, '2025-12-02'),
('TR-ZQX5KQ', 'Niken', 'PR-JL0', 1, 7000, '2025-12-02'),
('TR-ZQX5KQ', 'Niken', 'PR-RW9', 1, 15000, '2025-12-02'),
('TR-E8KDXN', 'Hani', 'PR-W0W', 1, 5000, '2025-12-02'),
('TR-E8KDXN', 'Hani', 'PR-U84', 1, 12000, '2025-12-02'),
('TR-PJV7QV', 'Sabil', 'PR-D19', 1, 15000, '2025-12-02'),
('TR-PJV7QV', 'Sabil', 'PR-W0W', 1, 5000, '2025-12-02'),
('TR-8HWGIG', 'Nadin', 'PR-W0W', 1, 5000, '2025-12-02'),
('TR-K9CWPA', 'Setia', 'PR-W0W', 1, 5000, '2025-12-02'),
('TR-UXAHBY', 'Sybil', 'PR-W0W', 1, 5000, '2025-12-03'),
('TR-QNF9HT', 'Tengku', 'PR-W0W', 1, 5000, '2025-12-03');

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id_user` int(11) NOT NULL,
  `username` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id_user`, `username`, `password`) VALUES
(1, 'admin', 'admin123'),
(0, 'dyra', '$2y$10$0HJyLvUuOWKhhoKGD7koPu6oHabIQbzCLtdz8xWqcfgQEb16IoBAK'),
(0, 'zenit', '$2y$10$1Fayvutw41uRtzWQ1ZRVsu2Kol9KoPhnRJVbgYcjhvBVBAP9A4z2G'),
(4, 'karin', 'karin123');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `kategori`
--
ALTER TABLE `kategori`
  ADD PRIMARY KEY (`id_kategori`);

--
-- Indeks untuk tabel `pelanggan`
--
ALTER TABLE `pelanggan`
  ADD PRIMARY KEY (`id_pelanggan`);

--
-- Indeks untuk tabel `produk`
--
ALTER TABLE `produk`
  ADD PRIMARY KEY (`kode_produk`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `kategori`
--
ALTER TABLE `kategori`
  MODIFY `id_kategori` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `pelanggan`
--
ALTER TABLE `pelanggan`
  MODIFY `id_pelanggan` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
