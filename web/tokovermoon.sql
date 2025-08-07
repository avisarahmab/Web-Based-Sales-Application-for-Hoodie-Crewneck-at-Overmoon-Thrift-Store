-- phpMyAdmin SQL Dump
-- version 5.0.2
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 19 Jun 2022 pada 17.15
-- Versi server: 10.4.14-MariaDB
-- Versi PHP: 7.4.10

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `tokovermoon`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `admin`
--

CREATE TABLE `admin` (
  `id_admin` int(3) NOT NULL,
  `username` varchar(20) NOT NULL,
  `password` varchar(20) NOT NULL,
  `nama_lengkap` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `admin`
--

INSERT INTO `admin` (`id_admin`, `username`, `password`, `nama_lengkap`) VALUES
(1, 'adminovermoon', 'adminovermoon', 'Overmoon');

-- --------------------------------------------------------

--
-- Struktur dari tabel `ongkir`
--

CREATE TABLE `ongkir` (
  `id_ongkir` int(3) NOT NULL,
  `nama_kota` varchar(35) NOT NULL,
  `tarif` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `ongkir`
--

INSERT INTO `ongkir` (`id_ongkir`, `nama_kota`, `tarif`) VALUES
(1, 'cilacap', 15000),
(2, 'cirebon', 11000);

-- --------------------------------------------------------

--
-- Struktur dari tabel `pelanggan`
--

CREATE TABLE `pelanggan` (
  `id_pelanggan` int(5) NOT NULL,
  `email_pelanggan` varchar(30) NOT NULL,
  `password_pelanggan` varchar(25) NOT NULL,
  `nama_pelanggan` varchar(35) NOT NULL,
  `telepon_pelanggan` varchar(15) NOT NULL,
  `alamat_pelanggan` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `pelanggan`
--

INSERT INTO `pelanggan` (`id_pelanggan`, `email_pelanggan`, `password_pelanggan`, `nama_pelanggan`, `telepon_pelanggan`, `alamat_pelanggan`) VALUES
(1, 'avisarahma08@gmail.com', 'avisa', 'Avisa Rahma', '082134542127', ''),
(2, 'avisarahma01@gmail.com', 'rahma', 'Rahma Benedicta', '087789082734', ''),
(4, 'avi.dct27@gmail.com', 'aviss', 'Avisa Rahma Benedicta', '098765789087', 'Pondok Timur Indah 2 Jalan Galaxi 2 no. 204 RT 03 RW 007 Kel. Mustikasari Kec. Mustikajaya, Kota Bekasi');

-- --------------------------------------------------------

--
-- Struktur dari tabel `pembayaran`
--

CREATE TABLE `pembayaran` (
  `id_pembayaran` int(8) NOT NULL,
  `id_pembelian` int(5) NOT NULL,
  `nama` varchar(35) NOT NULL,
  `bank` varchar(25) NOT NULL,
  `jumlah` int(9) NOT NULL,
  `tanggal` date NOT NULL,
  `bukti` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `pembayaran`
--

INSERT INTO `pembayaran` (`id_pembayaran`, `id_pembelian`, `nama`, `bank`, `jumlah`, `tanggal`, `bukti`) VALUES
(3, 28, 'Avisa Rahma Benedicta', 'BCA', 235000, '2022-06-04', '20220604205324walpap'),
(4, 29, 'Avisa Rahma Benedicta', 'BCA', 235000, '2022-06-05', '20220605112429wpbwat'),
(5, 32, 'cuycuy', 'mandiri', 85000, '2022-06-06', '20220606181445walpap'),
(6, 33, 'avis', 'mandiri', 85000, '2022-06-06', '20220606181950wa.jpg'),
(7, 34, 'Avisa Rahma Benedicta', 'BCA', 85000, '2022-06-06', '20220606182811zoomm.'),
(8, 35, 'Avisa Rahma', 'BCA', 75000, '2022-06-06', '20220606182924zoom.P'),
(9, 36, 'avisa', 'mandiri', 2147483647, '2022-06-06', '20220606182958vclass'),
(10, 38, 'rahma', '123432', 235000, '2022-06-06', '20220606183513Screen'),
(11, 31, 'Avisa Rahma Benedicta', 'BCA', 85000, '2022-06-12', '20220612183510WhatsA'),
(12, 50, 'Avisa Rahma', 'mandiri', 75000, '2022-06-12', '202206121913151-ter.'),
(13, 39, 'Avisa Rahma Benedicta', 'mandiri', 235000, '2022-06-17', '20220617192310WhatsA');

-- --------------------------------------------------------

--
-- Struktur dari tabel `pembelian`
--

CREATE TABLE `pembelian` (
  `id_pembelian` int(5) NOT NULL,
  `id_pelanggan` int(5) NOT NULL,
  `id_ongkir` int(3) NOT NULL,
  `tanggal_pembelian` date NOT NULL,
  `total_pembelian` int(11) NOT NULL,
  `nama_kota` varchar(30) NOT NULL,
  `tarif` int(11) NOT NULL,
  `alamat_pengiriman` text NOT NULL,
  `status_pembelian` varchar(25) NOT NULL DEFAULT 'Belum Dibayar',
  `resi_pengiriman` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `pembelian`
--

INSERT INTO `pembelian` (`id_pembelian`, `id_pelanggan`, `id_ongkir`, `tanggal_pembelian`, `total_pembelian`, `nama_kota`, `tarif`, `alamat_pengiriman`, `status_pembelian`, `resi_pengiriman`) VALUES
(28, 1, 1, '2022-06-04', 235000, 'cilacap', 15000, 'asasas', 'sudah kirim pembayaran', ''),
(29, 1, 1, '2022-06-05', 95000, 'cilacap', 15000, 'Pondok Timur Indah 2 Jalan Galaxi 2 no. 204 RT 03 RW 007 Kel. Mustikasari Kec. Mustikajaya, Kota Bekasi', 'barang dikirim', 'abdd777'),
(31, 2, 1, '2022-06-06', 95000, 'cilacap', 15000, 'Pondok Timur Indah 2 Jalan Galaxi 2 no. 204 RT 03 RW 007 Kel. Mustikasari Kec. Mustikajaya, Kota Bekasi', 'Sudah Mengirim Pembayaran', ''),
(32, 2, 1, '2022-06-06', 80000, 'cilacap', 15000, 'Pondok Timur Indah 2 Jalan Galaxi 2 no. 204 RT 03 RW 007 Kel. Mustikasari Kec. Mustikajaya, Kota Bekasi', 'sudah kirim pembayaran', ''),
(33, 2, 2, '2022-06-06', 91000, 'cirebon', 11000, 'Pondok Timur Indah 2 Jalan Galaxi 2 no. 204 RT 03 RW 007 Kel. Mustikasari Kec. Mustikajaya, Kota Bekasi', 'lunas', ''),
(34, 2, 0, '2022-06-06', 55000, '', 0, '', 'barang dikirim', '9832y4gi3b7rr'),
(35, 2, 0, '2022-06-06', 55000, '', 0, '', 'selesai', '832h328bfd'),
(36, 2, 0, '2022-06-06', 65000, '', 0, '', 'dibatalkan', ''),
(37, 2, 0, '2022-06-06', 80000, '', 0, '', 'Belum Dibayar', ''),
(38, 2, 0, '2022-06-06', 65000, '', 0, '', 'Sudah Mengirim Pembayaran', ''),
(39, 2, 0, '2022-06-08', 145000, '', 0, '', 'Sudah Mengirim Pembayaran', ''),
(40, 2, 0, '2022-06-08', 0, '', 0, '', 'Belum Dibayar', ''),
(41, 2, 1, '2022-06-08', 15000, 'cilacap', 15000, '', 'Belum Dibayar', ''),
(42, 2, 1, '2022-06-08', 95000, 'cilacap', 15000, 'tes', 'Belum Dibayar', ''),
(43, 2, 1, '2022-06-08', 80000, 'cilacap', 15000, 'tes', 'Belum Dibayar', ''),
(44, 2, 1, '2022-06-08', 125000, 'cilacap', 15000, 'ooo', 'Belum Dibayar', ''),
(45, 2, 1, '2022-06-08', 80000, 'cilacap', 15000, 'tess', 'Belum Dibayar', ''),
(46, 1, 1, '2022-06-09', 80000, 'cilacap', 15000, 'Pondok Timur Indah 2 Jalan Galaxi 2 no. 204 RT 03 RW 007 Kel. Mustikasari Kec. Mustikajaya, Kota Bekasi', 'Belum Dibayar', ''),
(47, 1, 1, '2022-06-09', 90000, 'cilacap', 15000, 'Pondok Timur Indah 2 Jalan Galaxi 2 no. 204 RT 03 RW 007 Kel. Mustikasari Kec. Mustikajaya, Kota Bekasi', 'Belum Dibayar', ''),
(48, 1, 1, '2022-06-10', 80000, 'cilacap', 15000, 'test', 'Belum Dibayar', ''),
(49, 2, 1, '2022-06-10', 95000, 'cilacap', 15000, 'Pondok Timur Indah 2 Jalan Galaxi 2 no. 204 RT 03 RW 007 Kel. Mustikasari Kec. Mustikajaya, Kota Bekasi', 'Belum Dibayar', ''),
(50, 2, 1, '2022-06-12', 80000, 'cilacap', 15000, 'Pondok Timur Indah 2 Jalan Galaxi 2 no. 204 RT 03 RW 007 Kel. Mustikasari Kec. Mustikajaya, Kota Bekasi', 'Sudah Mengirim Pembayaran', ''),
(51, 2, 1, '2022-06-17', 80000, 'cilacap', 15000, 'tes', 'Belum Dibayar', '');

-- --------------------------------------------------------

--
-- Struktur dari tabel `pembelian_produk`
--

CREATE TABLE `pembelian_produk` (
  `id_pembelian_produk` int(8) NOT NULL,
  `id_pembelian` int(5) NOT NULL,
  `id_produk` int(5) NOT NULL,
  `jumlah` int(2) NOT NULL,
  `nama` varchar(30) NOT NULL,
  `harga` int(11) NOT NULL,
  `berat` int(5) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `pembelian_produk`
--

INSERT INTO `pembelian_produk` (`id_pembelian_produk`, `id_pembelian`, `id_produk`, `jumlah`, `nama`, `harga`, `berat`) VALUES
(1, 1, 1, 1, '', 0, 0),
(2, 1, 2, 1, '', 0, 0),
(3, 0, 5, 2, '', 0, 0),
(4, 0, 6, 1, '', 0, 0),
(5, 7, 5, 2, '', 0, 0),
(6, 7, 6, 1, '', 0, 0),
(7, 8, 5, 2, '', 0, 0),
(8, 8, 6, 1, '', 0, 0),
(9, 9, 5, 1, '', 0, 0),
(10, 10, 5, 1, '', 0, 0),
(11, 10, 6, 1, '', 0, 0),
(12, 11, 6, 1, '', 0, 0),
(13, 12, 5, 1, '', 0, 0),
(14, 13, 5, 2, '', 0, 0),
(15, 14, 5, 1, '', 0, 0),
(16, 15, 5, 1, '', 0, 0),
(17, 16, 5, 1, '', 0, 0),
(18, 17, 6, 1, '', 0, 0),
(19, 18, 5, 1, '', 0, 0),
(20, 19, 5, 1, '', 0, 0),
(21, 20, 6, 1, '', 0, 0),
(22, 21, 5, 1, '', 0, 0),
(23, 22, 5, 1, '', 0, 0),
(24, 23, 6, 2, '', 0, 0),
(25, 24, 6, 1, '', 0, 0),
(26, 25, 5, 1, 'hoodie zipper kupluk', 55000, 500),
(27, 26, 5, 1, 'hoodie zipper kupluk', 80000, 500),
(28, 26, 6, 1, 'hoodie kupluk', 60000, 450),
(29, 27, 5, 1, 'hoodie zipper kupluk', 80000, 500),
(30, 28, 6, 1, 'hoodie kupluk', 60000, 450),
(31, 28, 5, 2, 'hoodie zipper kupluk', 80000, 500),
(32, 29, 8, 1, 'Hoodie No Zipper 3 Tone', 80000, 500),
(33, 30, 8, 1, 'Hoodie No Zipper 3 Tone', 80000, 500),
(34, 31, 8, 1, 'Hoodie No Zipper 3 Tone', 80000, 500),
(35, 32, 9, 1, 'Hoodie No Zipper Tali WYAI', 65000, 500),
(36, 33, 8, 1, 'Hoodie No Zipper 3 Tone', 80000, 500),
(37, 34, 14, 1, 'hoodie cantik testing', 55000, 500),
(38, 35, 14, 1, 'hoodie cantik testing', 55000, 500),
(39, 36, 9, 1, 'Hoodie No Zipper Tali WYAI', 65000, 500),
(40, 37, 8, 1, 'Hoodie No Zipper 3 Tone', 80000, 500),
(41, 38, 9, 1, 'Hoodie No Zipper Tali WYAI', 65000, 500),
(42, 39, 10, 1, 'Hoodie No Zip Model CN', 65000, 500),
(43, 39, 8, 1, 'Hoodie No Zipper 3 Tone', 80000, 500),
(44, 40, 8, 0, 'Hoodie No Zipper 3 Tone', 80000, 500),
(45, 41, 9, 0, 'Hoodie No Zipper Tali WYAI', 65000, 500),
(46, 42, 8, 1, 'Hoodie No Zipper 3 Tone', 80000, 500),
(47, 43, 12, 1, 'Hoodie Zipper Crop', 65000, 500),
(48, 44, 14, 2, 'hoodie cantik testing', 55000, 500),
(49, 45, 9, 5, 'Hoodie No Zipper Tali WYAI', 65000, 500),
(50, 46, 10, 1, 'Hoodie No Zip Model CN', 65000, 500),
(51, 47, 11, 1, 'Hoodie No ZIpper Tali Black La', 75000, 500),
(52, 48, 9, 1, 'Hoodie No Zipper Tali WYAI', 65000, 500),
(53, 49, 8, 1, 'Hoodie No Zipper 3 Tone', 80000, 500),
(54, 50, 10, 1, 'Hoodie No Zip Model CN', 65000, 500),
(55, 51, 12, 1, 'Hoodie Zipper Crop Lengbay', 65000, 500);

-- --------------------------------------------------------

--
-- Struktur dari tabel `produk`
--

CREATE TABLE `produk` (
  `id_produk` int(5) NOT NULL,
  `nama_produk` varchar(35) NOT NULL,
  `harga_produk` int(11) NOT NULL,
  `foto_produk` varchar(50) NOT NULL,
  `deskripsi_produk` text NOT NULL,
  `berat_produk` int(5) NOT NULL,
  `stok_produk` int(1) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `produk`
--

INSERT INTO `produk` (`id_produk`, `nama_produk`, `harga_produk`, `foto_produk`, `deskripsi_produk`, `berat_produk`, `stok_produk`) VALUES
(8, 'Hoodie No Zipper 3 Tone', 80000, 'hd no zip 3 color.jpeg', 'Hoodie No Zipper 3 Tone\r\nBahan: Katun\r\nWarna: 3 Tone, HIjau dengan warna putih dan merah di lengannya.', 500, 0),
(9, 'Hoodie No Zipper Tali WYAI', 65000, 'hd no zip grey tali WYAI.jpeg', 'Hoodie No Zipper Tali WYAI berlengan balon, ada path di lengan nya.\r\nBahan: Katun, bahan masih bagus\r\nKondisi: Masih bagus\r\nWarna: Abu-Abu Misty\r\n', 500, 0),
(12, 'Hoodie Zipper Crop Lengbay', 65000, 'hd zip crop grey lengbay(1).jpeg', 'Hoodie Zipper Crop Lengan Balon Yuhuu~~\r\nBagi kalian yang pecinta lengan balon, kalian wajib membeli ini karena lengannya balon banget dan gemes bangett lohh.\r\nBahan: Babyterry\r\nKondisi: Masih bagus\r\nWarna: Abu-abu', 500, 0),
(15, 'Hoodie No Zip Model CN', 75000, 'hd no zip model cn brown.jpeg', 'Hoodie No Zip Model Crewneck\r\nBahan: Katun\r\nKondisi: Hoodie nya masih bagus, tidak ada lecet\r\nWarna: Coklat', 500, 1),
(16, 'Hoodie No ZIpper Tali Black Label', 75000, 'hd no zip black $ white tali black label.jpeg', 'Hoodie no zipper tali black label ini berlengan balon loh\r\nbahan: katun\r\nwarna: putih bersih di lengan warna hitam\r\nkondisi: masih bagus dan masih layak pakai banget', 500, 1);

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id_admin`);

--
-- Indeks untuk tabel `ongkir`
--
ALTER TABLE `ongkir`
  ADD PRIMARY KEY (`id_ongkir`);

--
-- Indeks untuk tabel `pelanggan`
--
ALTER TABLE `pelanggan`
  ADD PRIMARY KEY (`id_pelanggan`);

--
-- Indeks untuk tabel `pembayaran`
--
ALTER TABLE `pembayaran`
  ADD PRIMARY KEY (`id_pembayaran`);

--
-- Indeks untuk tabel `pembelian`
--
ALTER TABLE `pembelian`
  ADD PRIMARY KEY (`id_pembelian`);

--
-- Indeks untuk tabel `pembelian_produk`
--
ALTER TABLE `pembelian_produk`
  ADD PRIMARY KEY (`id_pembelian_produk`);

--
-- Indeks untuk tabel `produk`
--
ALTER TABLE `produk`
  ADD PRIMARY KEY (`id_produk`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `admin`
--
ALTER TABLE `admin`
  MODIFY `id_admin` int(3) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `ongkir`
--
ALTER TABLE `ongkir`
  MODIFY `id_ongkir` int(3) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT untuk tabel `pelanggan`
--
ALTER TABLE `pelanggan`
  MODIFY `id_pelanggan` int(5) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT untuk tabel `pembayaran`
--
ALTER TABLE `pembayaran`
  MODIFY `id_pembayaran` int(8) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT untuk tabel `pembelian`
--
ALTER TABLE `pembelian`
  MODIFY `id_pembelian` int(5) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=52;

--
-- AUTO_INCREMENT untuk tabel `pembelian_produk`
--
ALTER TABLE `pembelian_produk`
  MODIFY `id_pembelian_produk` int(8) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=56;

--
-- AUTO_INCREMENT untuk tabel `produk`
--
ALTER TABLE `produk`
  MODIFY `id_produk` int(5) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
