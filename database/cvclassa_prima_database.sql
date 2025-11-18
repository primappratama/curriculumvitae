-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: Nov 17, 2025 at 07:27 AM
-- Server version: 8.0.30
-- PHP Version: 8.4.14

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `cvclassa_prima_database`
--

-- --------------------------------------------------------

--
-- Table structure for table `biodata`
--

CREATE TABLE `biodata` (
  `id` int NOT NULL,
  `nama_lengkap` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tanggal_lahir` date DEFAULT NULL,
  `tempat_lahir` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `telepon` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `alamat` text COLLATE utf8mb4_unicode_ci,
  `tentang_saya` text COLLATE utf8mb4_unicode_ci,
  `foto_profil` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `linkedin` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `github` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `website` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `biodata`
--

INSERT INTO `biodata` (`id`, `nama_lengkap`, `tanggal_lahir`, `tempat_lahir`, `email`, `telepon`, `alamat`, `tentang_saya`, `foto_profil`, `linkedin`, `github`, `website`, `created_at`) VALUES
(1, 'Prima Pratama Putra', '2004-11-03', 'Sukabumi', 'primappratamaa@gmail.com', '082258712173', 'Jl. Kota Baru Parahyangan No. 27, RT 03/RW 05, Desa Kertajaya, Kec. Padalarang, Kab. Bandung Barat, Jawa Barat 40553', 'Mahasiswa Teknik Informatika yang aktif dalam organisasi dan memiliki passion di bidang Web Development, Mobile Development dan UI/UX Design. Berpengalaman memimpin berbagai kegiatan kampus sebagai Ketua Himpunan Mahasiswa Informatika.', NULL, 'https://www.linkedin.com/in/prima-pratama-putra-93a7bb2b9/', 'https://github.com/primappratama', 'https://prima-portfolio.dev', '2025-11-16 21:17:06');

-- --------------------------------------------------------

--
-- Table structure for table `keahlian`
--

CREATE TABLE `keahlian` (
  `id` int NOT NULL,
  `biodata_id` int NOT NULL,
  `kategori` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nama_skill` varchar(200) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tingkat` enum('pemula','menengah','mahir','expert') COLLATE utf8mb4_unicode_ci DEFAULT 'menengah',
  `persentase` int DEFAULT '50',
  `urutan` int DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `keahlian`
--

INSERT INTO `keahlian` (`id`, `biodata_id`, `kategori`, `nama_skill`, `tingkat`, `persentase`, `urutan`) VALUES
(1, 1, 'Frontend', 'React.js', 'mahir', 85, 1),
(2, 1, 'Frontend', 'Next.js', 'mahir', 80, 2),
(3, 1, 'Frontend', 'HTML & CSS', 'mahir', 90, 3),
(4, 1, 'Frontend', 'JavaScript', 'mahir', 85, 4),
(5, 1, 'Backend', 'PHP', 'menengah', 75, 5),
(6, 1, 'Backend', 'MySQL', 'mahir', 80, 6),
(7, 1, 'Design', 'UI/UX (Figma)', 'expert', 90, 7),
(8, 1, 'Tools', 'Git & GitHub', 'mahir', 85, 8);

-- --------------------------------------------------------

--
-- Table structure for table `pendidikan`
--

CREATE TABLE `pendidikan` (
  `id` int NOT NULL,
  `biodata_id` int NOT NULL,
  `institusi` varchar(200) COLLATE utf8mb4_unicode_ci NOT NULL,
  `jurusan` varchar(200) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `gelar` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tahun_mulai` year DEFAULT NULL,
  `tahun_selesai` year DEFAULT NULL,
  `ipk` decimal(3,2) DEFAULT NULL,
  `deskripsi` text COLLATE utf8mb4_unicode_ci,
  `urutan` int DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `pendidikan`
--

INSERT INTO `pendidikan` (`id`, `biodata_id`, `institusi`, `jurusan`, `gelar`, `tahun_mulai`, `tahun_selesai`, `ipk`, `deskripsi`, `urutan`) VALUES
(1, 1, 'SDN Brawijaya', '-', '-', '2011', '2017', NULL, 'Menyelesaikan pendidikan dasar di SDN Brawijaya (2011–2017) dengan prestasi akademik yang konsisten serta fondasi disiplin dan tanggung jawab yang kuat.', 1),
(2, 1, 'SMPN 1 Kota Sukabumi', '-', '-', '2017', '2020', NULL, 'Menempuh pendidikan menengah pertama di SMPN 1 Sukabumi dan lulus dengan hasil baik. Aktif dalam berbagai kegiatan sekolah dan mulai mengembangkan kemampuan sosial serta keterampilan organisasi dasar.', 2),
(3, 1, 'PKBM Cemerlang', 'IPS', '-', '2020', '2023', NULL, 'Menyelesaikan pendidikan menengah atas di PKBM Cemerlang jurusan IPS. Mengembangkan pemahaman sosial, kemampuan analisis situasi, serta keterampilan komunikasi yang menjadi dasar penting dalam perjalanan akademik dan organisasi.', 3),
(4, 1, 'Universitas Muhammadiyah Sukabumi', 'Teknik Informatika', 'S1', '2023', NULL, 3.52, 'Menempuh studi Strata 1 di Program Studi Teknik Informatika. Aktif sebagai Ketua Himpunan Mahasiswa Informatika dan terlibat dalam berbagai kegiatan kepemimpinan, pengembangan program, serta proyek berbasis teknologi.', 4);

-- --------------------------------------------------------

--
-- Table structure for table `pengalaman`
--

CREATE TABLE `pengalaman` (
  `id` int NOT NULL,
  `biodata_id` int NOT NULL,
  `tipe` enum('pekerjaan','magang','organisasi','proyek') COLLATE utf8mb4_unicode_ci NOT NULL,
  `judul` varchar(200) COLLATE utf8mb4_unicode_ci NOT NULL,
  `organisasi` varchar(200) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `lokasi` varchar(200) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tahun_mulai` year DEFAULT NULL,
  `tahun_selesai` year DEFAULT NULL,
  `masih_berlangsung` tinyint(1) DEFAULT '0',
  `deskripsi` text COLLATE utf8mb4_unicode_ci,
  `urutan` int DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `pengalaman`
--

INSERT INTO `pengalaman` (`id`, `biodata_id`, `tipe`, `judul`, `organisasi`, `lokasi`, `tahun_mulai`, `tahun_selesai`, `masih_berlangsung`, `deskripsi`, `urutan`) VALUES
(1, 1, 'organisasi', 'Anggota Divisi Dana Usaha', 'HARTIK 2024', 'Universitas Muhammadiyah Sukabumi', '2024', '2024', 0, 'Bertugas dalam pengelolaan dan optimalisasi pendanaan acara, termasuk koordinasi penjualan dan penggalangan dana untuk kebutuhan kegiatan.', 1),
(2, 1, 'organisasi', 'Anggota Divisi PDD', 'HARTIK 2024', 'Universitas Muhammadiyah Sukabumi', '2024', '2024', 0, 'Berperan dalam publikasi, dokumentasi, dan distribusi informasi, memastikan kebutuhan konten dan dokumentasi berjalan efektif.', 2),
(3, 1, 'organisasi', 'Anggota Divisi Evaluasi', 'MASFAK 2024', 'Universitas Muhammadiyah Sukabumi', '2024', '2024', 0, 'Melakukan monitoring dan evaluasi jalannya kegiatan serta memberikan rekomendasi untuk peningkatan kualitas acara.', 3),
(4, 1, 'organisasi', 'Anggota Departemen Kaderisasi', 'HMIF UMMI', 'Sukabumi', '2024', '2025', 0, 'Terlibat dalam proses kaderisasi internal, menyusun program pengembangan anggota, serta mendukung pelaksanaan kegiatan pembinaan mahasiswa.', 4),
(5, 1, 'organisasi', 'Divisi Tata Tertib dan Bimbingan Mental', 'MOTIF 2024', 'Universitas Muhammadiyah Sukabumi', '2025', '2025', 0, 'Mengatur ketertiban acara, memberikan arahan kepada peserta, dan memastikan kegiatan berjalan kondusif sesuai standar acara.', 5),
(6, 1, 'organisasi', 'Koordinator Divisi Dana Usaha', 'HARTIK 2025', 'Universitas Muhammadiyah Sukabumi', '2025', '2025', 0, 'Memimpin divisi dana usaha, mengatur strategi pendanaan, mengkoordinasi tim, dan memastikan pencapaian target finansial acara.', 6),
(7, 1, 'organisasi', 'Ketua Himpunan Mahasiswa Informatika', 'HMIF UMMI', 'Sukabumi', '2025', '2026', 1, 'Memimpin organisasi mahasiswa, menyusun arah gerak himpunan, mengelola program kerja, dan membangun koordinasi lintas departemen untuk meningkatkan kualitas kegiatan.', 8),
(8, 1, 'organisasi', 'Steering Committee', 'MASFAK 2025', 'Universitas Muhammadiyah Sukabumi', '2025', '2025', 0, 'Mengawasi perumusan konsep acara, memastikan jalannya kegiatan sesuai tujuan serta standar pelaksanaan.', 9),
(9, 1, 'organisasi', 'Steering Committee', 'MOTIF 2025', 'Universitas Muhammadiyah Sukabumi', '2025', '2025', 0, 'Mengawal seluruh tahapan acara dari sisi konseptual dan teknis untuk memastikan kegiatan berjalan sesuai visi.', 10),
(10, 1, 'organisasi', 'Anggota Divisi Keamanan', 'HARTIK 2025', 'Universitas Muhammadiyah Sukabumi', '2025', '2025', 0, 'Mengatur ketertiban dan keamanan selama acara HARTIK 2025, mulai dari kontrol peserta, penjagaan area, sampai memastikan kegiatan berjalan aman dan kondusif.', 7);

-- --------------------------------------------------------

--
-- Table structure for table `portofolio`
--

CREATE TABLE `portofolio` (
  `id` int NOT NULL,
  `biodata_id` int NOT NULL,
  `judul` varchar(200) COLLATE utf8mb4_unicode_ci NOT NULL,
  `deskripsi` text COLLATE utf8mb4_unicode_ci,
  `teknologi` text COLLATE utf8mb4_unicode_ci,
  `url_demo` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `url_github` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `gambar` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tahun` year DEFAULT NULL,
  `urutan` int DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `portofolio`
--

INSERT INTO `portofolio` (`id`, `biodata_id`, `judul`, `deskripsi`, `teknologi`, `url_demo`, `url_github`, `gambar`, `tahun`, `urutan`) VALUES
(1, 1, 'Sistem Informasi Akademik', 'Aplikasi manajemen data mahasiswa dan nilai berbasis web', 'Laravel, Bootstrap, MySQL', NULL, 'https://github.com/username/siakad', NULL, '2024', 1),
(2, 1, 'Website HMIF UMMI', 'Website resmi Himpunan Mahasiswa Informatika dengan fitur profil, kegiatan, dan informasi acara', 'Next.js, Tailwind CSS, MySQL', 'https://hmif-ummi.com', 'https://github.com/username/hmif-website', NULL, '2024', 2),
(3, 1, 'Aplikasi TILAS (Thrifting App)', 'Aplikasi thrifting berbasis Android dengan fitur katalog dan transaksi', 'Kotlin', NULL, NULL, NULL, '2025', 3),
(4, 1, 'Portfolio Website', 'Website portfolio pribadi dengan desain modern, bersih, dan responsif', 'Next.js, Tailwind CSS', 'https://yourname.dev', 'https://github.com/username/portfolio', NULL, '2025', 4),
(5, 1, 'Website Arsa Class', 'Website untuk komunitas Arsa Class dengan fitur materi dan kegiatan', 'Next.js', NULL, NULL, NULL, '2025', 5),
(6, 1, 'HMIF Apps', 'Aplikasi mobile internal HMIF dengan fitur event, absensi, dan manajemen organisasi', 'React Native, Expo', NULL, NULL, NULL, '2025', 6);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `biodata`
--
ALTER TABLE `biodata`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `keahlian`
--
ALTER TABLE `keahlian`
  ADD PRIMARY KEY (`id`),
  ADD KEY `biodata_id` (`biodata_id`);

--
-- Indexes for table `pendidikan`
--
ALTER TABLE `pendidikan`
  ADD PRIMARY KEY (`id`),
  ADD KEY `biodata_id` (`biodata_id`);

--
-- Indexes for table `pengalaman`
--
ALTER TABLE `pengalaman`
  ADD PRIMARY KEY (`id`),
  ADD KEY `biodata_id` (`biodata_id`);

--
-- Indexes for table `portofolio`
--
ALTER TABLE `portofolio`
  ADD PRIMARY KEY (`id`),
  ADD KEY `biodata_id` (`biodata_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `biodata`
--
ALTER TABLE `biodata`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `keahlian`
--
ALTER TABLE `keahlian`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `pendidikan`
--
ALTER TABLE `pendidikan`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `pengalaman`
--
ALTER TABLE `pengalaman`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `portofolio`
--
ALTER TABLE `portofolio`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `keahlian`
--
ALTER TABLE `keahlian`
  ADD CONSTRAINT `keahlian_ibfk_1` FOREIGN KEY (`biodata_id`) REFERENCES `biodata` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `pendidikan`
--
ALTER TABLE `pendidikan`
  ADD CONSTRAINT `pendidikan_ibfk_1` FOREIGN KEY (`biodata_id`) REFERENCES `biodata` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `pengalaman`
--
ALTER TABLE `pengalaman`
  ADD CONSTRAINT `pengalaman_ibfk_1` FOREIGN KEY (`biodata_id`) REFERENCES `biodata` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `portofolio`
--
ALTER TABLE `portofolio`
  ADD CONSTRAINT `portofolio_ibfk_1` FOREIGN KEY (`biodata_id`) REFERENCES `biodata` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
