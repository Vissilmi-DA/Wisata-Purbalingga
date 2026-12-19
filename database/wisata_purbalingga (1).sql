-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 19, 2026 at 06:35 AM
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
-- Database: `wisata_purbalingga`
--

-- --------------------------------------------------------

--
-- Table structure for table `destinasi`
--

CREATE TABLE `destinasi` (
  `id_destinasi` int(11) NOT NULL,
  `nama_destinasi` varchar(150) NOT NULL,
  `kategori` enum('Wisata Alam','Wisata Budaya','Wisata Sejarah','Wisata Keluarga') NOT NULL DEFAULT 'Wisata Alam',
  `deskripsi` text DEFAULT NULL,
  `lokasi` varchar(255) DEFAULT NULL,
  `harga_tiket` int(11) DEFAULT NULL,
  `jam_operasional` varchar(100) DEFAULT NULL,
  `gambar` varchar(255) DEFAULT 'default.jpg',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `id_kategori` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `destinasi`
--

INSERT INTO `destinasi` (`id_destinasi`, `nama_destinasi`, `kategori`, `deskripsi`, `lokasi`, `harga_tiket`, `jam_operasional`, `gambar`, `created_at`, `id_kategori`) VALUES
(1, 'Owabong', 'Wisata Keluarga', 'Taman rekreasi air dengan berbagai wahana kolam dan seluncuran yang cocok untuk liburan bersama keluarga.', 'Desa Bojongsari, Kecamatan Bojongsari, Kabupaten Purbalingga, Jawa Tengah', 35000, '07.00 – 17.00 WIB', 'owabong.jpg', '2026-12-16 13:53:46', NULL),
(2, 'Purbasari Pancuran Mas', 'Wisata Keluarga', 'Taman wisata di pusat kota Purbalingga dengan kolam renang, taman bermain, dan area santai untuk keluarga.', 'Desa Purbayasa, Kecamatan Padamara, Kabupaten Purbalingga, Jawa Tengah', 25000, '08.00 – 17.00 WIB', 'purbasari.jpg', '2026-12-16 13:53:46', NULL),
(3, 'D\'Las Serang', 'Wisata Alam', 'Wisata alam di lereng Gunung Slamet dengan udara sejuk, hamparan hijau, dan spot foto yang menarik.', 'Desa Serang, Kecamatan Karangreja, Kabupaten Purbalingga, Jawa Tengah', 15000, '08.00 – 17.00 WIB', 'dlas_serang.jpg', '2026-12-16 13:53:46', NULL),
(4, 'Goa Lawa Siwarak', 'Wisata Alam', 'Goa alami dengan stalaktit dan stalagmit serta koloni kelelawar, cocok untuk wisata petualangan.', 'Desa Siwarak, Kecamatan Karangreja, Kabupaten Purbalingga, Jawa Tengah', 25000, '08.00 – 17.00 WIB', 'golaga.jpg', '2026-12-16 13:53:46', NULL),
(5, 'Sanggaluri Park', 'Wisata Keluarga', 'Taman wisata di kaki Gunung Slamet dengan pemandangan alam, wahana outbound, dan area berkemah.', 'Desa Kutasari, Kecamatan Kutasari, Kabupaten Purbalingga, Jawa Tengah', 15000, '08.00 – 17.00 WIB', 'sanggaluri_park.jpg', '2026-12-16 13:53:46', NULL),
(6, 'Situ Tirta Marta', 'Wisata Alam', ' wisata telaga dan kolam renang mata air alami berair jernih dari Gunung Slamet yang menawarkan spot foto bawah air', 'Desa Karangcegak, Kecamatan Kutasari, Kabupaten Purbalingga, Jawa Tengah', 10000, '07.00 - 17.00 WIB', 'situ_tirta_marta.jpg', '2026-12-17 06:47:12', NULL),
(7, 'Puncak Bukit Beser', 'Wisata Alam', 'wisata alam berupa bukit setinggi sekitar 1.250 mdpl ', 'Desa Jingkang, Kecamatan Karangjambu, Kabupaten Purbalingga, Jawa Tengah', 5000, '08.00 - 17.00 WIB', 'puncak_bukit_beser.jpg', '2026-12-17 07:10:43', NULL),
(8, 'Curug Duwur', 'Wisata Alam', 'air terjun tersembunyi di kaki Gunung Slamet, dengan tinggi sekitar 15 meter dan kolam alami sedalam kurang lebih 6 meter.', 'Desa Bumisari, Kecamatan Bojongsari, Kabupaten Purbalingga , Jawa Tengah', 10000, '07.00 - 18.00 WIB', 'curug_duwur.jpg', '2026-12-17 07:24:12', NULL),
(9, 'Museum Prof. Dr. R. Soegarda Poerbakawatja', 'Wisata Budaya', 'Menyimpan koleksi benda bersejarah, peralatan tradisional, benda arkeologi, dan Wayang Suket.', 'Purbalingga - Klampok No.142, Purbalingga, Purbalingga Lor, Kec. Purbalingga, Kabupaten Purbalingga, Jawa Tengah ', 5000, '06.00 - 15.00 WIB', 'Museum_Prof_Dr_R_Soegarda_Poerbakawatja.jpg', '2026-12-17 14:31:25', NULL),
(10, 'Situs Batu Tulis Desa Cipaku', 'Wisata Budaya', 'Situs Batu Tulis Desa Cipaku', 'Desa Cipaku, Kecamatan Mrebet.', 5000, '08.00 - 17.00 WIB', 'Situs_Batu_Tulis_Desa_Cipaku.jpg', '2026-12-17 14:33:21', NULL),
(11, 'Museum Pahlawan Nasional Usman Janatin', 'Wisata Sejarah', 'Museum yang mengenang perjalanan hidup dan perjuangan Usman Janatin, pahlawan nasional asal Purbalingga.', 'Desa Jatisaba, Kecamatan Purbalingga.', 5000, '09.00 - 18.00 WIB', 'Museum_Pahlawan_Nasional_Usman_Janatin.jpg', '2026-12-17 14:36:32', NULL),
(12, 'Kerkhof Purbalingga', 'Wisata Sejarah', 'Kompleks pemakaman peninggalan masa kolonial Belanda yang menjadi salah satu jejak sejarah Kota Purbalingga.', 'Purbalingga Wetan.', 5000, '08.00 - 13.00 WIB', 'Kerkhof_Purbalingga.jpg', '2026-12-17 14:38:02', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `foto_destinasi`
--

CREATE TABLE `foto_destinasi` (
  `id_foto` int(11) NOT NULL,
  `id_destinasi` int(11) NOT NULL,
  `nama_foto` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `foto_destinasi`
--

INSERT INTO `foto_destinasi` (`id_foto`, `id_destinasi`, `nama_foto`, `created_at`) VALUES
(1, 1, 'owabong_1.jpg', '2026-12-17 08:08:20'),
(2, 1, 'owabong_2.jpg', '2026-12-17 08:08:20'),
(3, 1, 'owabong_3.jpg', '2026-12-17 08:08:20'),
(4, 1, 'owabong_4.jpg', '2026-12-17 08:08:20'),
(5, 2, 'purbasari_1.jpg', '2026-12-17 09:04:55'),
(6, 2, 'purbasari_2.jpg', '2026-12-17 09:04:55'),
(7, 2, 'purbasari_3.jpg', '2026-12-17 09:04:55'),
(8, 2, 'purbasari_4.jpg', '2026-12-17 09:04:55'),
(9, 6, 'situ_tirta_marta_1.jpg', '2026-12-17 09:44:33'),
(10, 6, 'situ_tirta_marta_2.jpg', '2026-12-17 09:44:33'),
(11, 6, 'situ_tirta_marta_3.jpg', '2026-12-17 09:44:33'),
(12, 6, 'situ_tirta_marta_4.jpg', '2026-12-17 09:44:33'),
(13, 7, 'puncak_bukit_beser_1.jpg', '2026-12-17 09:54:54'),
(14, 7, 'puncak_bukit_beser_2.jpg', '2026-12-17 09:54:54'),
(15, 7, 'puncak_bukit_beser_3.jpg', '2026-12-17 09:54:54'),
(16, 7, 'puncak_bukit_beser_4.jpg', '2026-12-17 09:54:54'),
(17, 5, 'sanggaluri_park_1.jpg', '2026-12-17 10:03:19'),
(18, 5, 'sanggaluri_park_2.jpg', '2026-12-17 10:03:19'),
(19, 5, 'sanggaluri_park_3.jpg', '2026-12-17 10:03:19'),
(20, 5, 'sanggaluri_park_4.jpg', '2026-12-17 10:03:19'),
(21, 4, 'golaga_1.jpg', '2026-12-17 10:19:00'),
(22, 4, 'golaga_2.jpg', '2026-12-17 10:19:00'),
(23, 4, 'golaga_3.jpg', '2026-12-17 10:19:00'),
(24, 4, 'golaga_4.jpg', '2026-12-17 10:19:00'),
(25, 8, 'curug_duwur_1.jpg', '2026-12-17 10:30:09'),
(26, 8, 'curug_duwur_2.jpg', '2026-12-17 10:30:09'),
(27, 8, 'curug_duwur_3.jpg', '2026-12-17 10:30:09'),
(28, 8, 'curug_duwur_4.jpg', '2026-12-17 10:30:09'),
(29, 3, 'dlas_serang_1.jpg', '2026-12-17 10:44:27'),
(30, 3, 'dlas_serang_2.jpg', '2026-12-17 10:44:27'),
(31, 3, 'dlas_serang_3.jpg', '2026-12-17 10:44:27'),
(32, 3, 'dlas_serang_4.jpg', '2026-12-17 10:44:27'),
(37, 10, 'Situs_Batu_Tulis_Desa_Cipaku_1.jpg', '2026-12-17 15:05:53'),
(38, 10, 'Situs_Batu_Tulis_Desa_Cipaku_2.jpg', '2026-12-17 15:05:53'),
(39, 10, 'Situs_Batu_Tulis_Desa_Cipaku_3.jpg', '2026-12-17 15:05:53'),
(40, 10, 'Situs_Batu_Tulis_Desa_Cipaku_4.jpg', '2026-12-17 15:05:53');

-- --------------------------------------------------------

--
-- Table structure for table `kategori`
--

CREATE TABLE `kategori` (
  `id_kategori` int(11) NOT NULL,
  `nama_kategori` varchar(100) NOT NULL,
  `deskripsi` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `kategori`
--

INSERT INTO `kategori` (`id_kategori`, `nama_kategori`, `deskripsi`) VALUES
(1, 'Wisata Alam', 'Menikmati keindahan alam Purbalingga.'),
(2, 'Wisata Budaya', 'Mengenal tradisi dan kebudayaan lokal.'),
(3, 'Wisata Sejarah', 'Mengenal sejarah dan peninggalan masa lalu.'),
(4, 'Wisata Keluarga', 'Menikmati wisata bersama keluarga.');

-- --------------------------------------------------------

--
-- Table structure for table `ulasan`
--

CREATE TABLE `ulasan` (
  `id_ulasan` int(11) NOT NULL,
  `id_destinasi` int(11) NOT NULL,
  `nama_pengunjung` varchar(100) NOT NULL,
  `rating` int(1) NOT NULL,
  `komentar` text NOT NULL,
  `tanggal` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `ulasan`
--

INSERT INTO `ulasan` (`id_ulasan`, `id_destinasi`, `nama_pengunjung`, `rating`, `komentar`, `tanggal`) VALUES
(1, 1, 'Galih', 5, 'jjjjjj', '2026-12-17 20:50:10');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id_user` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `role` enum('admin','user') NOT NULL DEFAULT 'user'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id_user`, `nama`, `username`, `email`, `password`, `created_at`, `role`) VALUES
(2, 'Silmi', 'Silmi', 'silmi@gmail.com', '$2y$10$RmJtTtyyZwgik7mZzmRe4.wgU1udiUJ68LMwnP2sl31B7ZtBVHD3y', '2026-12-19 03:45:52', 'user'),
(3, 'admin', 'admin', 'admin@gmail.com', '$2y$10$x6gx1lvojzdhSXyfbhYsHeJwTfooYiZTHi3zoTpWzpkHPdp/RW4UC', '2026-12-19 03:51:05', 'admin');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `destinasi`
--
ALTER TABLE `destinasi`
  ADD PRIMARY KEY (`id_destinasi`),
  ADD KEY `idx_nama` (`nama_destinasi`);

--
-- Indexes for table `foto_destinasi`
--
ALTER TABLE `foto_destinasi`
  ADD PRIMARY KEY (`id_foto`),
  ADD KEY `id_destinasi` (`id_destinasi`);

--
-- Indexes for table `kategori`
--
ALTER TABLE `kategori`
  ADD PRIMARY KEY (`id_kategori`);

--
-- Indexes for table `ulasan`
--
ALTER TABLE `ulasan`
  ADD PRIMARY KEY (`id_ulasan`),
  ADD KEY `id_destinasi` (`id_destinasi`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id_user`),
  ADD UNIQUE KEY `uk_username` (`username`),
  ADD UNIQUE KEY `uk_email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `destinasi`
--
ALTER TABLE `destinasi`
  MODIFY `id_destinasi` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `foto_destinasi`
--
ALTER TABLE `foto_destinasi`
  MODIFY `id_foto` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=41;

--
-- AUTO_INCREMENT for table `kategori`
--
ALTER TABLE `kategori`
  MODIFY `id_kategori` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `ulasan`
--
ALTER TABLE `ulasan`
  MODIFY `id_ulasan` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id_user` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `foto_destinasi`
--
ALTER TABLE `foto_destinasi`
  ADD CONSTRAINT `foto_destinasi_ibfk_1` FOREIGN KEY (`id_destinasi`) REFERENCES `destinasi` (`id_destinasi`) ON DELETE CASCADE;

--
-- Constraints for table `ulasan`
--
ALTER TABLE `ulasan`
  ADD CONSTRAINT `ulasan_ibfk_1` FOREIGN KEY (`id_destinasi`) REFERENCES `destinasi` (`id_destinasi`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
