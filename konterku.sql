-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 24 Feb 2026 pada 14.53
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
-- Database: `konterku`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `tb_barang`
--

CREATE TABLE `tb_barang` (
  `idbarang` int(6) NOT NULL,
  `namabrg` varchar(50) NOT NULL,
  `brand` varchar(50) NOT NULL,
  `kategori` varchar(50) NOT NULL,
  `jumlah` int(50) NOT NULL,
  `harga` int(50) NOT NULL,
  `gambar` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `tb_barang`
--

INSERT INTO `tb_barang` (`idbarang`, `namabrg`, `brand`, `kategori`, `jumlah`, `harga`, `gambar`) VALUES
(6, 'iPhone 15 Pro', 'Apple', 'Smartphone', 10, 18500000, '1771579146_download.jfif'),
(7, 'Galaxy S24 Ultra', 'Samsung', 'Smartphone', 8, 19200000, '1771579171_download (1).jfif'),
(8, 'Redmi Note 13 Pro', 'Xiaomi', 'Smartphone', 15, 4500000, '1771579202_download (2).jfif'),
(9, 'Pixel 8 Pro', 'Google', 'Smartphone', 5, 14000000, '1771579225_download (3).jfif'),
(10, 'ROG Phone 8', 'ASUS', 'Gaming', 4, 16000000, '1771579270_download (4).jfif'),
(11, 'AirPods Pro Gen 2', 'Apple', 'Audio', 20, 3200000, '1771579304_download (5).jfif'),
(12, 'Galaxy Buds3 Pro', 'Samsung', 'Audio', 12, 2500000, '1771579337_download (6).jfif'),
(13, 'WH-1000XM5', 'Sony', 'Audio', 7, 4800000, '1771579359_download (7).jfif'),
(14, 'Watch Series 9', 'Apple', 'Wearable', 10, 6500000, '1771579380_download (8).jfif'),
(15, 'Watch Fit 3', 'Huawei', 'Wearable', 25, 1800000, '1771579404_download (9).jfif'),
(16, 'iPad Air M2', 'Apple', 'Tablet', 6, 11000000, '1771579435_download (10).jfif'),
(17, 'Galaxy Tab S9', 'Samsung', 'Tablet', 5, 12500000, '1771579456_download (11).jfif'),
(18, 'Powerbank 20k mAh', 'Anker', 'Aksesoris', 50, 850000, '1771579477_download (12).jfif'),
(19, 'GaN Charger 65W', 'Ugreen', 'Aksesoris', 40, 450000, '1771579500_download (13).jfif'),
(20, 'Mechanical Keyboard', 'Keychron', 'Aksesoris', 10, 1500000, '1771579525_download (14).jfif'),
(21, 'MagSafe Case', 'Spigen', 'Aksesoris', 30, 350000, '1771579556_download (15).jfif'),
(22, 'Insta360 X4', 'Insta360', 'Kamera', 3, 8900000, '1771579577_download (16).jfif'),
(23, 'Pocket 3', 'DJI', 'Kamera', 2, 8200000, '1771579602_download (17).jfif'),
(24, 'Find X7 Ultra', 'Oppo', 'Smartphone', 4, 15500000, '1771579625_download (18).jfif'),
(25, 'X100 Pro', 'Vivo', 'Smartphone', 6, 14800000, '1771579649_download (19).jfif');

-- --------------------------------------------------------

--
-- Struktur dari tabel `tb_kategori`
--

CREATE TABLE `tb_kategori` (
  `id_kategori` int(6) NOT NULL,
  `nama_kategori` varchar(50) NOT NULL,
  `keterangan` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `tb_kategori`
--

INSERT INTO `tb_kategori` (`id_kategori`, `nama_kategori`, `keterangan`) VALUES
(4, 'Smartphone', 'Perangkat telepon genggam pintar'),
(5, 'Audio', 'Perangkat pendukung suara dan musik'),
(6, 'Wearable', 'Perangkat teknologi yang dapat dikenakan'),
(7, 'Tablet', 'Perangkat komputer layar sentuh portable'),
(8, 'Gaming', 'Perangkat khusus pendukung aktivitas game'),
(9, 'Aksesoris', 'Perangkat pendukung gadget lainnya'),
(10, 'Kamera', 'Perangkat penangkap gambar dan video');

-- --------------------------------------------------------

--
-- Struktur dari tabel `tb_login`
--

CREATE TABLE `tb_login` (
  `id_akun` int(6) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `tb_login`
--

INSERT INTO `tb_login` (`id_akun`, `username`, `password`) VALUES
(1, 'Admin', '123'),
(2, 'Kairi', '123'),
(3, 'Sasa', '123');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `tb_barang`
--
ALTER TABLE `tb_barang`
  ADD PRIMARY KEY (`idbarang`);

--
-- Indeks untuk tabel `tb_kategori`
--
ALTER TABLE `tb_kategori`
  ADD PRIMARY KEY (`id_kategori`);

--
-- Indeks untuk tabel `tb_login`
--
ALTER TABLE `tb_login`
  ADD PRIMARY KEY (`id_akun`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `tb_barang`
--
ALTER TABLE `tb_barang`
  MODIFY `idbarang` int(6) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;

--
-- AUTO_INCREMENT untuk tabel `tb_kategori`
--
ALTER TABLE `tb_kategori`
  MODIFY `id_kategori` int(6) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT untuk tabel `tb_login`
--
ALTER TABLE `tb_login`
  MODIFY `id_akun` int(6) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
