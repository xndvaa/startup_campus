-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 29, 2026 at 06:25 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_startup_campus`
--

-- --------------------------------------------------------

--
-- Table structure for table `ide_bisnis`
--

CREATE TABLE `ide_bisnis` (
  `id` int(11) NOT NULL,
  `nama_startup` varchar(100) NOT NULL,
  `pendiri` varchar(100) NOT NULL,
  `kampus` varchar(100) NOT NULL,
  `kategori` varchar(50) NOT NULL,
  `deskripsi` text NOT NULL,
  `kebutuhan_tim` varchar(150) NOT NULL,
  `progress_terkini` text NOT NULL,
  `kontak_wa` varchar(20) NOT NULL,
  `tanggal_posting` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `ide_bisnis`
--

INSERT INTO `ide_bisnis` (`id`, `nama_startup`, `pendiri`, `kampus`, `kategori`, `deskripsi`, `kebutuhan_tim`, `progress_terkini`, `kontak_wa`, `tanggal_posting`) VALUES
(1, 'EcoPack Campus', 'Raka Pratama', 'UIN Salatiga', 'Green Business', 'Kemasan ramah lingkungan berbasis limbah sekam padi untuk UMKM kuliner kampus.', 'Dicari: UI/UX Designer & Digital Marketer', 'Prototipe tahap 2 selesai, uji coba ke 5 kantin kampus.', '081234567890', '2026-11-29 16:19:08'),
(2, 'TemanTani Digital', 'Nadia Putri', 'Universitas Diponegoro', 'AgriTech', 'Platform penghubung petani sayur lokal langsung ke katering mahasiswa.', 'Dicari: Backend Developer & Finance', 'Validasi pasar ke 30 pelanggan awal, MVP web berjalan.', '081298765432', '2026-11-29 16:19:08'),
(3, 'kopi anget', 'Fatih Rizki Maulana', 'UIN SALATIGA', 'Kuliner & F&B', 'saya kan sudah mempunyai bisnisnya akan tetapi saya masih mencari distributor yang pas dan amanaah', 'distributor', 'sudah jalan', '081213974369', '2026-11-29 17:11:41');

-- --------------------------------------------------------

--
-- Table structure for table `minat_mitra`
--

CREATE TABLE `minat_mitra` (
  `id` int(11) NOT NULL,
  `id_ide` int(11) NOT NULL,
  `nama_pengaju` varchar(100) NOT NULL,
  `peran_pengaju` enum('Calon Anggota Tim','Mitra / Investor') NOT NULL,
  `kontak` varchar(50) NOT NULL,
  `pesan` text NOT NULL,
  `tanggal_kirim` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `minat_mitra`
--

INSERT INTO `minat_mitra` (`id`, `id_ide`, `nama_pengaju`, `peran_pengaju`, `kontak`, `pesan`, `tanggal_kirim`) VALUES
(1, 3, 'ikmal', 'Mitra / Investor', 'maullyahoo09@gmail.com', 'saya memiliki biji kopi yang hargaanya relatif murah di pasarannya', '2026-11-29 17:18:02');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `ide_bisnis`
--
ALTER TABLE `ide_bisnis`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `minat_mitra`
--
ALTER TABLE `minat_mitra`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_ide` (`id_ide`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `ide_bisnis`
--
ALTER TABLE `ide_bisnis`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `minat_mitra`
--
ALTER TABLE `minat_mitra`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `minat_mitra`
--
ALTER TABLE `minat_mitra`
  ADD CONSTRAINT `minat_mitra_ibfk_1` FOREIGN KEY (`id_ide`) REFERENCES `ide_bisnis` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
