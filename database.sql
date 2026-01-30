-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jan 29, 2026 at 08:31 PM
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
-- Database: `puskes`
--

-- --------------------------------------------------------

--
-- Table structure for table `asuransi`
--

CREATE TABLE `asuransi` (
  `asuransi_id` int(11) NOT NULL,
  `nama_asuransi` varchar(100) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `asuransi`
--

INSERT INTO `asuransi` (`asuransi_id`, `nama_asuransi`, `created_at`, `updated_at`) VALUES
(1, 'BPJS Kesehatan', '2026-01-29 12:33:48', '2026-01-29 12:33:48'),
(2, 'Umum', '2026-01-29 12:33:48', '2026-01-29 12:33:48');

-- --------------------------------------------------------

--
-- Table structure for table `icdx`
--

CREATE TABLE `icdx` (
  `icd_id` int(11) NOT NULL,
  `kode_icd` varchar(10) NOT NULL,
  `nama_icd` varchar(200) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `icdx`
--

INSERT INTO `icdx` (`icd_id`, `kode_icd`, `nama_icd`, `created_at`, `updated_at`) VALUES
(1, 'Z24', 'Supervision of normal pregnancy', '2026-01-29 12:33:48', '2026-01-29 12:33:48');

-- --------------------------------------------------------

--
-- Table structure for table `master_user`
--

CREATE TABLE `master_user` (
  `id_user` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `nama_lengkap` varchar(100) NOT NULL,
  `email` varchar(100) DEFAULT NULL,
  `telepon` varchar(20) DEFAULT NULL,
  `alamat` text DEFAULT NULL,
  `bio` text DEFAULT NULL,
  `foto` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `master_user`
--

INSERT INTO `master_user` (`id_user`, `username`, `password`, `nama_lengkap`, `email`, `telepon`, `alamat`, `bio`, `foto`) VALUES
(1, 'admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Administrator', 'admin@puskesmas.com', '081234567890', 'Jl. Puskesmas No. 1', 'Administrator Sistem', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `obat`
--

CREATE TABLE `obat` (
  `obat_id` int(11) NOT NULL,
  `nama_obat` varchar(100) NOT NULL,
  `bentuk_obat` varchar(50) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `obat`
--

INSERT INTO `obat` (`obat_id`, `nama_obat`, `bentuk_obat`, `created_at`, `updated_at`) VALUES
(1, 'Asam Folat', 'Tablet', '2026-01-29 12:33:48', '2026-01-29 12:33:48'),
(2, 'Kalsium Laktat', 'Tablet', '2026-01-29 12:33:48', '2026-01-29 12:33:48'),
(3, 'Loratadin', 'Tablet', '2026-01-29 12:33:48', '2026-01-29 12:33:48'),
(4, 'Ambroxol', 'Tablet', '2026-01-29 12:33:48', '2026-01-29 12:33:48'),
(5, 'Hemafort', 'Tablet', '2026-01-29 12:33:48', '2026-01-29 12:33:48'),
(6, 'Vitamin B Kompleks', 'Tablet', '2026-01-29 12:33:48', '2026-01-29 12:33:48'),
(7, 'Guaifenesin', 'Tablet', '2026-01-29 12:33:48', '2026-01-29 12:33:48'),
(8, 'Anti Kemoroid', 'Supositoria', '2026-01-29 12:33:48', '2026-01-29 12:33:48');

-- --------------------------------------------------------

--
-- Table structure for table `pasien`
--

CREATE TABLE `pasien` (
  `id` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `nik` varchar(20) NOT NULL,
  `no_rm` varchar(20) NOT NULL,
  `jenis_kelamin` enum('Laki-laki','Perempuan') NOT NULL,
  `tanggal_lahir` date NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `poli`
--

CREATE TABLE `poli` (
  `poli_id` int(11) NOT NULL,
  `nama_poli` varchar(100) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `poli`
--

INSERT INTO `poli` (`poli_id`, `nama_poli`, `created_at`, `updated_at`) VALUES
(1, 'Klaster 2 Ibu', '2026-01-29 12:33:48', '2026-01-29 12:33:48'),
(2, 'USG', '2026-01-29 12:33:48', '2026-01-29 12:33:48'),
(3, 'Pendaftaran', '2026-01-29 12:33:48', '2026-01-29 12:33:48');

-- --------------------------------------------------------

--
-- Table structure for table `tarif`
--

CREATE TABLE `tarif` (
  `tarif_id` int(11) NOT NULL,
  `tindakan_id` int(11) NOT NULL,
  `nama_tarif` varchar(100) NOT NULL,
  `harga` decimal(10,2) NOT NULL,
  `kategori` enum('Pemeriksaan','Laboratorium','Tindakan','Konsultasi','USG') NOT NULL,
  `status` enum('Aktif','Tidak Aktif') DEFAULT 'Aktif',
  `keterangan` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tenaga_medis`
--

CREATE TABLE `tenaga_medis` (
  `tenaga_id` int(11) NOT NULL,
  `nama_tenaga` varchar(100) NOT NULL,
  `profesi` varchar(50) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tenaga_medis`
--

INSERT INTO `tenaga_medis` (`tenaga_id`, `nama_tenaga`, `profesi`, `created_at`, `updated_at`) VALUES
(1, 'HJ. NISA HERAWATI', 'A.Md.Keb', '2026-01-29 12:33:48', '2026-01-29 12:33:48'),
(2, 'dr. Imam Syahuri Gultom', 'Dokter', '2026-01-29 12:33:48', '2026-01-29 12:33:48'),
(3, 'NIA SYAFARITA', 'Apoteker', '2026-01-29 12:33:48', '2026-01-29 12:33:48');

-- --------------------------------------------------------

--
-- Table structure for table `tindakan`
--

CREATE TABLE `tindakan` (
  `tindakan_id` int(11) NOT NULL,
  `nama_tindakan` varchar(100) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tindakan`
--

INSERT INTO `tindakan` (`tindakan_id`, `nama_tindakan`, `created_at`, `updated_at`) VALUES
(1, 'Periksa Hamil', '2026-01-29 12:33:48', '2026-01-29 12:33:48'),
(2, 'Periksa Hb', '2026-01-29 12:33:48', '2026-01-29 12:33:48'),
(3, 'USG', '2026-01-29 12:33:48', '2026-01-29 12:33:48'),
(4, 'Kontrol Kehamilan', '2026-01-29 12:33:48', '2026-01-29 12:33:48'),
(5, 'Keputihan', '2026-01-29 12:33:48', '2026-01-29 12:33:48'),
(6, 'Batuk Pilek', '2026-01-29 12:33:48', '2026-01-29 12:33:48'),
(7, 'Ambeyen', '2026-01-29 12:33:48', '2026-01-29 12:33:48'),
(8, 'Periksa Gula Darah', '2026-01-29 12:33:48', '2026-01-29 12:33:48');

-- --------------------------------------------------------

--
-- Table structure for table `trs_diagnosa`
--

CREATE TABLE `trs_diagnosa` (
  `diag_id` int(11) NOT NULL,
  `kunjungan_id` int(11) NOT NULL,
  `icd_id` int(11) NOT NULL,
  `jenis_kasus` enum('Baru','Lama') NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `trs_kunjungan`
--

CREATE TABLE `trs_kunjungan` (
  `kunjungan_id` int(11) NOT NULL,
  `tanggal` date NOT NULL,
  `pasien_id` int(11) NOT NULL,
  `poli_id` int(11) NOT NULL,
  `tenaga_id` int(11) NOT NULL,
  `asuransi_id` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `trs_pemeriksaan`
--

CREATE TABLE `trs_pemeriksaan` (
  `pem_id` int(11) NOT NULL,
  `kunjungan_id` int(11) NOT NULL,
  `tekanan_darah` varchar(20) DEFAULT NULL,
  `nadi` int(11) DEFAULT NULL,
  `suhu` decimal(4,2) DEFAULT NULL,
  `berat_badan` decimal(5,2) DEFAULT NULL,
  `tinggi_badan` decimal(5,2) DEFAULT NULL,
  `imt` decimal(5,2) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `trs_pendaftaran`
--

CREATE TABLE `trs_pendaftaran` (
  `daftar_id` int(11) NOT NULL,
  `kunjungan_id` int(11) NOT NULL,
  `lama_antrian` varchar(20) DEFAULT NULL,
  `lama_pemeriksaan` varchar(20) DEFAULT NULL,
  `cara_daftar` varchar(50) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `trs_resep_obat`
--

CREATE TABLE `trs_resep_obat` (
  `resep_id` int(11) NOT NULL,
  `kunjungan_id` int(11) NOT NULL,
  `obat_id` int(11) NOT NULL,
  `jumlah` int(11) NOT NULL,
  `aturan_pakai` varchar(20) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Indexes for dumped tables
--

ALTER TABLE `asuransi`
  ADD PRIMARY KEY (`asuransi_id`);

ALTER TABLE `icdx`
  ADD PRIMARY KEY (`icd_id`);

ALTER TABLE `master_user`
  ADD PRIMARY KEY (`id_user`),
  ADD UNIQUE KEY `username` (`username`);

ALTER TABLE `obat`
  ADD PRIMARY KEY (`obat_id`);

ALTER TABLE `pasien`
  ADD PRIMARY KEY (`id`);

ALTER TABLE `poli`
  ADD PRIMARY KEY (`poli_id`);

ALTER TABLE `tarif`
  ADD PRIMARY KEY (`tarif_id`),
  ADD KEY `idx_tarif_tindakan` (`tindakan_id`);

ALTER TABLE `tenaga_medis`
  ADD PRIMARY KEY (`tenaga_id`);

ALTER TABLE `tindakan`
  ADD PRIMARY KEY (`tindakan_id`);

ALTER TABLE `trs_diagnosa`
  ADD PRIMARY KEY (`diag_id`),
  ADD KEY `kunjungan_id` (`kunjungan_id`),
  ADD KEY `icd_id` (`icd_id`);

ALTER TABLE `trs_kunjungan`
  ADD PRIMARY KEY (`kunjungan_id`),
  ADD KEY `pasien_id` (`pasien_id`),
  ADD KEY `poli_id` (`poli_id`),
  ADD KEY `tenaga_id` (`tenaga_id`),
  ADD KEY `asuransi_id` (`asuransi_id`);

ALTER TABLE `trs_pemeriksaan`
  ADD PRIMARY KEY (`pem_id`),
  ADD KEY `kunjungan_id` (`kunjungan_id`);

ALTER TABLE `trs_pendaftaran`
  ADD PRIMARY KEY (`daftar_id`),
  ADD KEY `kunjungan_id` (`kunjungan_id`);

ALTER TABLE `trs_resep_obat`
  ADD PRIMARY KEY (`resep_id`),
  ADD KEY `kunjungan_id` (`kunjungan_id`),
  ADD KEY `obat_id` (`obat_id`);

--
-- AUTO_INCREMENT for dumped tables
--

ALTER TABLE `asuransi`
  MODIFY `asuransi_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

ALTER TABLE `icdx`
  MODIFY `icd_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

ALTER TABLE `master_user`
  MODIFY `id_user` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

ALTER TABLE `obat`
  MODIFY `obat_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

ALTER TABLE `pasien`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

ALTER TABLE `poli`
  MODIFY `poli_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

ALTER TABLE `tarif`
  MODIFY `tarif_id` int(11) NOT NULL AUTO_INCREMENT;

ALTER TABLE `tenaga_medis`
  MODIFY `tenaga_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

ALTER TABLE `tindakan`
  MODIFY `tindakan_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

ALTER TABLE `trs_diagnosa`
  MODIFY `diag_id` int(11) NOT NULL AUTO_INCREMENT;

ALTER TABLE `trs_kunjungan`
  MODIFY `kunjungan_id` int(11) NOT NULL AUTO_INCREMENT;

ALTER TABLE `trs_pemeriksaan`
  MODIFY `pem_id` int(11) NOT NULL AUTO_INCREMENT;

ALTER TABLE `trs_pendaftaran`
  MODIFY `daftar_id` int(11) NOT NULL AUTO_INCREMENT;

ALTER TABLE `trs_resep_obat`
  MODIFY `resep_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Constraints for dumped tables
--

ALTER TABLE `tarif`
  ADD CONSTRAINT `tarif_ibfk_1` FOREIGN KEY (`tindakan_id`) REFERENCES `tindakan` (`tindakan_id`);

ALTER TABLE `trs_diagnosa`
  ADD CONSTRAINT `trs_diagnosa_ibfk_1` FOREIGN KEY (`kunjungan_id`) REFERENCES `trs_kunjungan` (`kunjungan_id`),
  ADD CONSTRAINT `trs_diagnosa_ibfk_2` FOREIGN KEY (`icd_id`) REFERENCES `icdx` (`icd_id`);

ALTER TABLE `trs_kunjungan`
  ADD CONSTRAINT `trs_kunjungan_ibfk_1` FOREIGN KEY (`pasien_id`) REFERENCES `pasien` (`id`),
  ADD CONSTRAINT `trs_kunjungan_ibfk_2` FOREIGN KEY (`poli_id`) REFERENCES `poli` (`poli_id`),
  ADD CONSTRAINT `trs_kunjungan_ibfk_3` FOREIGN KEY (`tenaga_id`) REFERENCES `tenaga_medis` (`tenaga_id`),
  ADD CONSTRAINT `trs_kunjungan_ibfk_4` FOREIGN KEY (`asuransi_id`) REFERENCES `asuransi` (`asuransi_id`);

ALTER TABLE `trs_pemeriksaan`
  ADD CONSTRAINT `trs_pemeriksaan_ibfk_1` FOREIGN KEY (`kunjungan_id`) REFERENCES `trs_kunjungan` (`kunjungan_id`);

ALTER TABLE `trs_pendaftaran`
  ADD CONSTRAINT `trs_pendaftaran_ibfk_1` FOREIGN KEY (`kunjungan_id`) REFERENCES `trs_kunjungan` (`kunjungan_id`);

ALTER TABLE `trs_resep_obat`
  ADD CONSTRAINT `trs_resep_obat_ibfk_1` FOREIGN KEY (`kunjungan_id`) REFERENCES `trs_kunjungan` (`kunjungan_id`),
  ADD CONSTRAINT `trs_resep_obat_ibfk_2` FOREIGN KEY (`obat_id`) REFERENCES `obat` (`obat_id`);

COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
