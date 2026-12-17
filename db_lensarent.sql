-- phpMyAdmin SQL Dump
-- version 5.1.1deb5ubuntu1
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Dec 15, 2026 at 05:47 PM
-- Server version: 8.0.46-0ubuntu0.22.04.6
-- PHP Version: 8.1.2-1ubuntu2.29

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_lensarent`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `id_admin` bigint UNSIGNED NOT NULL,
  `nama_admin` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `username` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `no_hp` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`id_admin`, `nama_admin`, `username`, `email`, `password`, `no_hp`, `created_at`, `updated_at`) VALUES
(1, 'Administrator', 'admin', 'admin@gmail.com', '$2y$12$0YJPibW2sFIPub5sKLnpXeXE2V64pbmixJ/JhlX42DoZ1.DxuDaCu', '081234567890', '2026-12-09 06:54:03', '2026-12-09 06:54:03');

-- --------------------------------------------------------

--
-- Table structure for table `barang`
--

CREATE TABLE `barang` (
  `id_barang` bigint UNSIGNED NOT NULL,
  `id_kategori` bigint UNSIGNED NOT NULL,
  `nama_barang` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `jenis_barang` enum('kamera','lensa','aksesoris') COLLATE utf8mb4_unicode_ci NOT NULL,
  `harga_sewa` decimal(12,2) NOT NULL,
  `stok` int UNSIGNED NOT NULL DEFAULT '0',
  `deskripsi` text COLLATE utf8mb4_unicode_ci,
  `foto` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `barang`
--

INSERT INTO `barang` (`id_barang`, `id_kategori`, `nama_barang`, `jenis_barang`, `harga_sewa`, `stok`, `deskripsi`, `foto`, `created_at`, `updated_at`) VALUES
(1, 4, 'Canon EOS 700D', 'kamera', '100000.00', 1, 'Kamera DSLR Canon', NULL, '2026-12-09 08:44:47', '2026-12-09 08:48:39'),
(2, 4, 'Sony A7III', 'kamera', '200000.00', 1, 'FULL-FRAME', NULL, '2026-12-11 01:55:45', '2026-12-15 03:07:35');

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `detail_barang`
--

CREATE TABLE `detail_barang` (
  `id_detail_barang` bigint UNSIGNED NOT NULL,
  `id_barang` bigint UNSIGNED NOT NULL,
  `kode_unit` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `kondisi` enum('baik','rusak_ringan','rusak_berat','hilang') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'baik',
  `status_unit` enum('tersedia','disewa','perawatan') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'tersedia',
  `keterangan` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `detail_barang`
--

INSERT INTO `detail_barang` (`id_detail_barang`, `id_barang`, `kode_unit`, `kondisi`, `status_unit`, `keterangan`, `created_at`, `updated_at`) VALUES
(1, 1, 'CAM-001', 'baik', 'tersedia', 'Canon EOS 700D unit pertama', '2026-12-09 08:46:30', '2026-12-09 09:05:00');

-- --------------------------------------------------------

--
-- Table structure for table `detail_penyewaan`
--

CREATE TABLE `detail_penyewaan` (
  `id_detail_sewa` bigint UNSIGNED NOT NULL,
  `id_sewa` bigint UNSIGNED NOT NULL,
  `id_barang` bigint UNSIGNED NOT NULL,
  `id_detail_barang` bigint UNSIGNED DEFAULT NULL,
  `jumlah` int UNSIGNED NOT NULL DEFAULT '1',
  `harga_per_hari` decimal(12,2) NOT NULL,
  `durasi_hari` int UNSIGNED NOT NULL,
  `subtotal` decimal(12,2) NOT NULL,
  `kondisi_keluar` enum('baik','rusak_ringan','rusak_berat') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'baik',
  `kondisi_masuk` enum('baik','rusak_ringan','rusak_berat','hilang') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `keterangan` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `detail_penyewaan`
--

INSERT INTO `detail_penyewaan` (`id_detail_sewa`, `id_sewa`, `id_barang`, `id_detail_barang`, `jumlah`, `harga_per_hari`, `durasi_hari`, `subtotal`, `kondisi_keluar`, `kondisi_masuk`, `keterangan`, `created_at`, `updated_at`) VALUES
(9, 10, 2, NULL, 1, '200000.00', 1, '200000.00', 'baik', 'baik', NULL, '2026-12-15 03:11:52', '2026-12-15 03:12:31'),
(10, 11, 2, NULL, 1, '200000.00', 1, '200000.00', 'baik', 'baik', NULL, '2026-12-15 03:38:43', '2026-12-15 03:39:52'),
(11, 12, 2, NULL, 1, '200000.00', 1, '200000.00', 'baik', 'baik', NULL, '2026-12-15 03:44:10', '2026-12-15 03:44:58');

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempts` tinyint UNSIGNED NOT NULL,
  `reserved_at` int UNSIGNED DEFAULT NULL,
  `available_at` int UNSIGNED NOT NULL,
  `created_at` int UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `job_batches`
--

CREATE TABLE `job_batches` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `total_jobs` int NOT NULL,
  `pending_jobs` int NOT NULL,
  `failed_jobs` int NOT NULL,
  `failed_job_ids` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `options` mediumtext COLLATE utf8mb4_unicode_ci,
  `cancelled_at` int DEFAULT NULL,
  `created_at` int NOT NULL,
  `finished_at` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `kategori`
--

CREATE TABLE `kategori` (
  `id_kategori` bigint UNSIGNED NOT NULL,
  `nama_kategori` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `deskripsi` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `kategori`
--

INSERT INTO `kategori` (`id_kategori`, `nama_kategori`, `deskripsi`, `created_at`, `updated_at`) VALUES
(1, 'Kamera', 'Kategori perlengkapan kamera', '2026-12-09 08:40:10', '2026-12-09 08:40:10'),
(2, 'Kamera', 'Kategori perlengkapan kamera', '2026-12-09 08:41:32', '2026-12-09 08:41:32'),
(3, 'Kamera', 'Kategori perlengkapan kamera', '2026-12-09 08:42:15', '2026-12-09 08:42:15'),
(4, 'Kamera', 'Kategori perlengkapan kamera', '2026-12-09 08:43:45', '2026-12-09 08:43:45');

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int UNSIGNED NOT NULL,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2026_12_09_041732_create_personal_access_tokens_table', 1),
(5, '2026_12_09_044015_create_lensarent_tables', 2),
(6, '2026_12_15_102955_add_qris_to_metode_pembayaran_table', 3),
(7, '2026_12_15_103702_add_qris_to_metode_pembayaran_enum', 4);

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `pelanggan`
--

CREATE TABLE `pelanggan` (
  `id_pelanggan` bigint UNSIGNED NOT NULL,
  `nama_pelanggan` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `username` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `no_hp` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `alamat` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `pelanggan`
--

INSERT INTO `pelanggan` (`id_pelanggan`, `nama_pelanggan`, `username`, `email`, `password`, `no_hp`, `alamat`, `created_at`, `updated_at`) VALUES
(1, 'Febri', 'febri', 'febri@gmail.com', '$2y$12$KO8zN72bJVfdIY8rHFfBTu3m670o0C2vmXb0j.lEtc.n/IeapTR9i', '081234567890', 'Semarang', '2026-12-09 06:55:17', '2026-12-09 06:55:17'),
(2, 'Budi Santoso', 'budi_rent', 'budi@gmail.com', '$2y$12$Jqe3JPaeOmwTMjzTUZFjDe0XEkL3NHw2M1cF5FPyWBZECEcQoeVAe', '081234567890', 'Semarang', '2026-12-09 08:51:54', '2026-12-09 08:51:54');

-- --------------------------------------------------------

--
-- Table structure for table `pembayaran`
--

CREATE TABLE `pembayaran` (
  `id_pembayaran` bigint UNSIGNED NOT NULL,
  `id_sewa` bigint UNSIGNED NOT NULL,
  `id_admin` bigint UNSIGNED NOT NULL,
  `jenis_pembayaran` enum('sewa','denda') COLLATE utf8mb4_unicode_ci NOT NULL,
  `jumlah_bayar` decimal(12,2) NOT NULL,
  `metode_pembayaran` enum('tunai','transfer','e_wallet','qris') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'tunai',
  `tanggal_bayar` datetime DEFAULT NULL,
  `status_pembayaran` enum('menunggu','berhasil','ditolak') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'menunggu',
  `bukti_pembayaran` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `keterangan` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `pembayaran`
--

INSERT INTO `pembayaran` (`id_pembayaran`, `id_sewa`, `id_admin`, `jenis_pembayaran`, `jumlah_bayar`, `metode_pembayaran`, `tanggal_bayar`, `status_pembayaran`, `bukti_pembayaran`, `keterangan`, `created_at`, `updated_at`) VALUES
(2, 11, 1, 'sewa', '200000.00', 'tunai', '2026-12-15 10:39:21', 'berhasil', NULL, 'Pembayaran penyewaan #11', '2026-12-15 03:39:21', '2026-12-15 03:39:21'),
(3, 12, 1, 'sewa', '200000.00', 'tunai', '2026-12-15 10:44:36', 'berhasil', NULL, 'Pembayaran penyewaan #12', '2026-12-15 03:44:36', '2026-12-15 03:44:36');

-- --------------------------------------------------------

--
-- Table structure for table `penyewaan`
--

CREATE TABLE `penyewaan` (
  `id_sewa` bigint UNSIGNED NOT NULL,
  `id_pelanggan` bigint UNSIGNED NOT NULL,
  `id_admin_serah` bigint UNSIGNED DEFAULT NULL,
  `id_admin_terima` bigint UNSIGNED DEFAULT NULL,
  `tanggal_pesan` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `tanggal_sewa` date NOT NULL,
  `tanggal_kembali` date NOT NULL,
  `tanggal_pengembalian` datetime DEFAULT NULL,
  `total_biaya` decimal(12,2) NOT NULL DEFAULT '0.00',
  `status_sewa` enum('menunggu','dikonfirmasi','sedang_disewa','selesai','dibatalkan') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'menunggu',
  `catatan` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `penyewaan`
--

INSERT INTO `penyewaan` (`id_sewa`, `id_pelanggan`, `id_admin_serah`, `id_admin_terima`, `tanggal_pesan`, `tanggal_sewa`, `tanggal_kembali`, `tanggal_pengembalian`, `total_biaya`, `status_sewa`, `catatan`, `created_at`, `updated_at`) VALUES
(10, 2, 1, 1, '2026-12-15 10:11:52', '2026-12-15', '2026-12-16', '2026-12-15 00:00:00', '200000.00', 'selesai', 'Nomor HP pelanggan: 12345678', '2026-12-15 03:11:52', '2026-12-15 03:12:31'),
(11, 2, 1, 1, '2026-12-15 10:38:43', '2026-12-15', '2026-12-16', '2026-12-15 00:00:00', '200000.00', 'selesai', 'Nomor HP pelanggan: 12345678', '2026-12-15 03:38:43', '2026-12-15 03:39:52'),
(12, 2, 1, 1, '2026-12-15 10:44:10', '2026-12-26', '2026-12-27', '2026-12-15 00:00:00', '200000.00', 'selesai', 'Nomor HP pelanggan: 12345678', '2026-12-15 03:44:10', '2026-12-15 03:44:58');

-- --------------------------------------------------------

--
-- Table structure for table `personal_access_tokens`
--

CREATE TABLE `personal_access_tokens` (
  `id` bigint UNSIGNED NOT NULL,
  `tokenable_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tokenable_id` bigint UNSIGNED NOT NULL,
  `name` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(64) COLLATE utf8mb4_unicode_ci NOT NULL,
  `abilities` text COLLATE utf8mb4_unicode_ci,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `personal_access_tokens`
--

INSERT INTO `personal_access_tokens` (`id`, `tokenable_type`, `tokenable_id`, `name`, `token`, `abilities`, `last_used_at`, `expires_at`, `created_at`, `updated_at`) VALUES
(1, 'App\\Models\\Admin', 1, 'lensarent-admin', '85f9f8fa1d33adf45a5f1779bcfb353ff63a9951cb0b2ce4eabe54c255d79531', '[\"*\"]', NULL, NULL, '2026-12-09 06:55:01', '2026-12-09 06:55:01'),
(2, 'App\\Models\\Pelanggan', 1, 'lensarent-token', '38b8c4a7eac4f1d453415d0f5ed52632ca285a20cd284a7453b398f5de821a2d', '[\"*\"]', NULL, NULL, '2026-12-09 06:55:17', '2026-12-09 06:55:17'),
(3, 'App\\Models\\Pelanggan', 1, 'lensarent-pelanggan', 'd61d4e1bd64d5adadc1b8c1e9a9bd818067cad1b19758c732650e6eec3db810a', '[\"*\"]', NULL, NULL, '2026-12-09 06:55:26', '2026-12-09 06:55:26'),
(4, 'App\\Models\\Admin', 1, 'lensarent-admin', 'cb6913b3dafbd7df1222f215ac6fb8ad56c14f4204dbac9649ca36c4c6f80ac4', '[\"*\"]', NULL, NULL, '2026-12-09 07:43:39', '2026-12-09 07:43:39'),
(5, 'App\\Models\\Admin', 1, 'lensarent-admin', '0a01ddce9e4844ec0331dce5ea53fcf729c756e408acfbc6785457a0bdfae474', '[\"*\"]', NULL, NULL, '2026-12-09 08:18:27', '2026-12-09 08:18:27'),
(6, 'App\\Models\\Admin', 1, 'lensarent-admin', 'f1bbb9a363068ff8d3f5421a8adb9cc391337da854d3e17e38d3a88058e6a6f9', '[\"*\"]', '2026-12-09 09:05:00', NULL, '2026-12-09 08:19:10', '2026-12-09 09:05:00'),
(7, 'App\\Models\\Pelanggan', 2, 'lensarent-token', '3df62bd2307b5db9bb1d99541c3b97502416e2a2ffa03a0f2cee159d7dad2a54', '[\"*\"]', '2026-12-15 02:42:46', NULL, '2026-12-09 08:51:54', '2026-12-15 02:42:46'),
(8, 'App\\Models\\Admin', 1, 'lensarent-admin', '78e4795f0e8a484ca6cf53a978351500d60f3fce930949f177ce2a6e907c0efd', '[\"*\"]', NULL, NULL, '2026-12-09 09:29:09', '2026-12-09 09:29:09'),
(9, 'App\\Models\\Pelanggan', 2, 'lensarent-pelanggan', 'ba93a6d4e414127710b149f55fbad9337cefbba5069629dfeac3dcb86471933a', '[\"*\"]', NULL, NULL, '2026-12-09 09:45:09', '2026-12-09 09:45:09'),
(10, 'App\\Models\\Pelanggan', 2, 'lensarent-pelanggan', '266b25dd98f1ac0cdea1b218571236b08b8197331e67c37f608b3fce4872c7e2', '[\"*\"]', NULL, NULL, '2026-12-09 09:45:52', '2026-12-09 09:45:52'),
(11, 'App\\Models\\Pelanggan', 1, 'lensarent-pelanggan', '776406a59b64c6a2c5850177b53615c4a2244461179aa5a43d5f9d944d978d4b', '[\"*\"]', NULL, NULL, '2026-12-09 09:47:48', '2026-12-09 09:47:48'),
(12, 'App\\Models\\Pelanggan', 2, 'lensarent-pelanggan', 'cf5caf3252bfcbb91bea18cd2d13cab5b4447094d02e6f880e014f081a9b7c32', '[\"*\"]', NULL, NULL, '2026-12-09 10:07:10', '2026-12-09 10:07:10'),
(13, 'App\\Models\\Admin', 1, 'lensarent-admin', 'ab4ab8a5f15990c40e8a9bfea0bacc9b25915ea289cc208614628ee4fca4d575', '[\"*\"]', NULL, NULL, '2026-12-11 00:05:41', '2026-12-11 00:05:41'),
(14, 'App\\Models\\Admin', 1, 'lensarent-admin', '70d92ec562c0f803d236f629f53158e7d2650198a70d1cafd13fdf92a8ba45e0', '[\"*\"]', NULL, NULL, '2026-12-11 00:06:48', '2026-12-11 00:06:48'),
(15, 'App\\Models\\Pelanggan', 2, 'lensarent-pelanggan', '22b1f331a551fe07b3125de24a1c1e9474b2daef3704fba30b34a4d11db66d24', '[\"*\"]', NULL, NULL, '2026-12-11 00:16:25', '2026-12-11 00:16:25'),
(16, 'App\\Models\\Pelanggan', 2, 'lensarent-pelanggan', '9b2199a1dc9f5bce02757732058ab89902bb3b7746631f76d6f6639592617cde', '[\"*\"]', NULL, NULL, '2026-12-11 00:47:55', '2026-12-11 00:47:55'),
(17, 'App\\Models\\Admin', 1, 'lensarent-admin', '9af3e4398ff3ef4872175cf93874b2ff4b1d4038bbc218219041aa69fc118701', '[\"*\"]', NULL, NULL, '2026-12-11 00:49:18', '2026-12-11 00:49:18'),
(18, 'App\\Models\\Pelanggan', 2, 'lensarent-pelanggan', '814d35b82f97f5ac9669c1d62a383fb4c32ed6e4a14c03b298e411f830a43801', '[\"*\"]', NULL, NULL, '2026-12-11 00:49:51', '2026-12-11 00:49:51'),
(19, 'App\\Models\\Pelanggan', 2, 'lensarent-pelanggan', '259ae773bcb62b8c6b58e88a299a2c1f762854dc510ca6a0d0325f87819407d6', '[\"*\"]', NULL, NULL, '2026-12-11 00:56:23', '2026-12-11 00:56:23'),
(20, 'App\\Models\\Pelanggan', 2, 'lensarent-pelanggan', '4a8e8c16ba67551456dd6919ac2d1f76a3bc0cb7f19a26da5230cb52048cf3ed', '[\"*\"]', '2026-12-11 01:24:50', NULL, '2026-12-11 01:22:43', '2026-12-11 01:24:50'),
(21, 'App\\Models\\Admin', 1, 'lensarent-admin', 'efb5de50d9c9f7b9ec0a9eb3b54065dc761955b9ecb307d9cef42bce80b97e88', '[\"*\"]', NULL, NULL, '2026-12-11 01:25:08', '2026-12-11 01:25:08'),
(22, 'App\\Models\\Pelanggan', 2, 'lensarent-pelanggan', 'b0e8c6223dedb2388db64cabb1af6fa17797f005bee8af1bdb3d4e755c570ac5', '[\"*\"]', '2026-12-11 01:29:21', NULL, '2026-12-11 01:25:22', '2026-12-11 01:29:21'),
(23, 'App\\Models\\Pelanggan', 2, 'lensarent-pelanggan', '7c33313bf4b429f312582eef4c0167d759c1f5132bd56f3d4f5936514af4096c', '[\"*\"]', '2026-12-11 01:29:53', NULL, '2026-12-11 01:29:53', '2026-12-11 01:29:53'),
(24, 'App\\Models\\Admin', 1, 'lensarent-admin', 'e4cf1fdfe906fa7366af835a502910c1161a8a3eb5310fc2e34c00f3738e1c90', '[\"*\"]', NULL, NULL, '2026-12-11 01:32:42', '2026-12-11 01:32:42'),
(25, 'App\\Models\\Pelanggan', 2, 'lensarent-pelanggan', '88c359b625d9b463e878e18771b02d3404e4793f5f9b0bbf99aea2bd0f00bb63', '[\"*\"]', '2026-12-11 01:34:09', NULL, '2026-12-11 01:34:05', '2026-12-11 01:34:09'),
(26, 'App\\Models\\Pelanggan', 2, 'lensarent-pelanggan', 'b19b2b2400f5d76b14e4ae5b13be2de7723393d63197696eebf6a730f2713b29', '[\"*\"]', '2026-12-11 01:36:25', NULL, '2026-12-11 01:36:25', '2026-12-11 01:36:25'),
(27, 'App\\Models\\Admin', 1, 'lensarent-admin', 'e183ecc9b1718f7fb64a7f821456c8be84fdacbfa81956b3e02209dfa9bfd02f', '[\"*\"]', NULL, NULL, '2026-12-11 01:36:54', '2026-12-11 01:36:54'),
(28, 'App\\Models\\Pelanggan', 2, 'lensarent-pelanggan', '68d110cccd89e254b4f5b7745f941cfbd021122bcc431fd7bef20d8d75ae2a0d', '[\"*\"]', '2026-12-11 01:53:48', NULL, '2026-12-11 01:53:07', '2026-12-11 01:53:48'),
(29, 'App\\Models\\Admin', 1, 'lensarent-admin', 'd13e35d3e036fe0e5047418eb75b3865731648edb1976d2607610986a1023992', '[\"*\"]', '2026-12-11 01:55:45', NULL, '2026-12-11 01:54:06', '2026-12-11 01:55:45'),
(30, 'App\\Models\\Pelanggan', 2, 'lensarent-pelanggan', 'e975ed2f6e1e83204656cd38c4406ff5bc76112e6a382d4b808bac1359907a76', '[\"*\"]', '2026-12-11 01:56:00', NULL, '2026-12-11 01:56:00', '2026-12-11 01:56:00'),
(31, 'App\\Models\\Pelanggan', 2, 'lensarent-pelanggan', '448514472f4b0ea6e73cacf1fbf13809e7c9f8854d60ed762c18780748bcbd82', '[\"*\"]', '2026-12-11 02:07:42', NULL, '2026-12-11 02:07:41', '2026-12-11 02:07:42'),
(32, 'App\\Models\\Admin', 1, 'lensarent-admin', 'fac5b5a7253ae9ca14daa3968306ce9956bd5f877052ad06d8dcf5862abc91e4', '[\"*\"]', '2026-12-11 02:08:35', NULL, '2026-12-11 02:08:17', '2026-12-11 02:08:35'),
(33, 'App\\Models\\Pelanggan', 2, 'lensarent-pelanggan', 'e9c3b8157bdef71afa4fdeb2c54ad73e0391337b0854ce8601d4c9fb3819017a', '[\"*\"]', '2026-12-11 02:09:09', NULL, '2026-12-11 02:09:09', '2026-12-11 02:09:09'),
(34, 'App\\Models\\Admin', 1, 'lensarent-admin', 'daac5a7737cb5b7f3f32708fa2afcf48c32b503b0c750309f28edcb7cca649c1', '[\"*\"]', '2026-12-11 02:10:02', NULL, '2026-12-11 02:09:44', '2026-12-11 02:10:02'),
(35, 'App\\Models\\Pelanggan', 2, 'lensarent-pelanggan', 'b8031a2867d5e5dfd51035e65fa3c7666b760fdb80e766432cc01b40cc67db5d', '[\"*\"]', '2026-12-11 02:10:24', NULL, '2026-12-11 02:10:24', '2026-12-11 02:10:24'),
(36, 'App\\Models\\Admin', 1, 'lensarent-admin', '76e9892109c2f38e58346487f7a2b71ae2df2b838929be9d92109ac146ddb41a', '[\"*\"]', '2026-12-13 20:52:57', NULL, '2026-12-13 20:52:50', '2026-12-13 20:52:57'),
(37, 'App\\Models\\Pelanggan', 2, 'lensarent-pelanggan', '5ab600a26ec72fb5378e1a9d9d1a9603cccd471250f01b438247012deb2d8b96', '[\"*\"]', '2026-12-13 20:53:58', NULL, '2026-12-13 20:53:57', '2026-12-13 20:53:58'),
(38, 'App\\Models\\Admin', 1, 'lensarent-admin', 'cc3fb8def7bcc105b2df583a75f8fec16da64616db1a491ffe05f197007f16d3', '[\"*\"]', '2026-12-13 20:55:07', NULL, '2026-12-13 20:54:58', '2026-12-13 20:55:07'),
(39, 'App\\Models\\Pelanggan', 2, 'lensarent-pelanggan', '3455427f173d88d6bd4fa99cbd7e33c2c0af93899f555bbef928310b0dee0906', '[\"*\"]', '2026-12-13 20:55:29', NULL, '2026-12-13 20:55:29', '2026-12-13 20:55:29'),
(40, 'App\\Models\\Pelanggan', 1, 'lensarent-pelanggan', '76541efa1f4341181aac043f487a751c65360ea21abee4da51e6555b899a2ff3', '[\"*\"]', '2026-12-13 20:55:57', NULL, '2026-12-13 20:55:57', '2026-12-13 20:55:57'),
(41, 'App\\Models\\Admin', 1, 'lensarent-admin', '27be7a8474be34190f6a2b939992b87f096ef5c8e0c38cab0dc8e09555ad21c5', '[\"*\"]', '2026-12-13 20:57:20', NULL, '2026-12-13 20:57:07', '2026-12-13 20:57:20'),
(42, 'App\\Models\\Admin', 1, 'lensarent-admin', '06d0b6f90aaececa7168b740c922d75b6c4e63bd4db824a4648802ec2f97a17a', '[\"*\"]', '2026-12-13 21:05:04', NULL, '2026-12-13 21:05:01', '2026-12-13 21:05:04'),
(43, 'App\\Models\\Pelanggan', 2, 'lensarent-pelanggan', '59cace1abc976eac80651bd788d7271fc13675d5291f98984d7b82244382eda0', '[\"*\"]', '2026-12-13 21:05:31', NULL, '2026-12-13 21:05:31', '2026-12-13 21:05:31'),
(44, 'App\\Models\\Pelanggan', 1, 'lensarent-pelanggan', '10817f9a9405c0130d242ef81e5502b5407f0bfc9b93f78928bfb13991d22432', '[\"*\"]', '2026-12-13 21:06:18', NULL, '2026-12-13 21:06:17', '2026-12-13 21:06:18'),
(45, 'App\\Models\\Admin', 1, 'lensarent-admin', '35b1877e6ad581f447cf0e22854ed7798dd5272cd99014a22046fd254f6ce5d5', '[\"*\"]', '2026-12-13 21:09:30', NULL, '2026-12-13 21:06:52', '2026-12-13 21:09:30'),
(46, 'App\\Models\\Admin', 1, 'lensarent-admin', '2cb5cacbafdb1f6b5a33a5b2e33dd0719911afe10364c925d77517651df7b786', '[\"*\"]', '2026-12-13 21:15:37', NULL, '2026-12-13 21:15:28', '2026-12-13 21:15:37'),
(47, 'App\\Models\\Pelanggan', 2, 'lensarent-pelanggan', 'e265ad1bac87fd72b47073f7a47be98679f6d46f60090cce971e4905592187a0', '[\"*\"]', '2026-12-13 21:15:58', NULL, '2026-12-13 21:15:58', '2026-12-13 21:15:58'),
(48, 'App\\Models\\Pelanggan', 1, 'lensarent-pelanggan', '9155e7f40c4674ac1411ab53a3881484869414abbbb00a1657440bb60d0f562a', '[\"*\"]', '2026-12-13 21:16:34', NULL, '2026-12-13 21:16:34', '2026-12-13 21:16:34'),
(49, 'App\\Models\\Admin', 1, 'lensarent-admin', '6ca1043385c78f9bb4779c72444241d09a76c760940a06a0970d1439fc2aaf6e', '[\"*\"]', '2026-12-13 21:17:21', NULL, '2026-12-13 21:17:05', '2026-12-13 21:17:21'),
(50, 'App\\Models\\Pelanggan', 2, 'lensarent-pelanggan', 'e16d2ff154c8cc7b5a584497ec68c08bb6611d352aacb14a22c31d35f4975102', '[\"*\"]', '2026-12-13 21:20:36', NULL, '2026-12-13 21:20:36', '2026-12-13 21:20:36'),
(51, 'App\\Models\\Admin', 1, 'lensarent-admin', '6381239aa38d06e39cfd3f44469242fda11c154e7224790628193a5391f4ba80', '[\"*\"]', '2026-12-13 21:21:50', NULL, '2026-12-13 21:21:10', '2026-12-13 21:21:50'),
(52, 'App\\Models\\Pelanggan', 2, 'lensarent-pelanggan', '243e07c32791fd108343702b3f0432546cc8f0a425cbce99fb687ad12713c18c', '[\"*\"]', '2026-12-13 21:23:00', NULL, '2026-12-13 21:23:00', '2026-12-13 21:23:00'),
(53, 'App\\Models\\Admin', 1, 'lensarent-admin', '26db726118da6524f1ab302ac049af55214b20d037e674c1c1799b33e9ecb9ed', '[\"*\"]', '2026-12-13 21:24:01', NULL, '2026-12-13 21:23:57', '2026-12-13 21:24:01'),
(54, 'App\\Models\\Pelanggan', 2, 'lensarent-pelanggan', 'f7f59e2952458bd228d7caa77fcc15931e5e7fb10485219239a57c8afd420e08', '[\"*\"]', '2026-12-13 21:40:45', NULL, '2026-12-13 21:40:20', '2026-12-13 21:40:45'),
(55, 'App\\Models\\Admin', 1, 'lensarent-admin', '6af7e8e671b3f388a3d0baf5c47e23a3682d42b1404be29b4e929ab0671d71ea', '[\"*\"]', '2026-12-13 21:41:45', NULL, '2026-12-13 21:41:05', '2026-12-13 21:41:45'),
(56, 'App\\Models\\Pelanggan', 2, 'lensarent-pelanggan', '72d3da045dbb89968d8463e0ac7df08d697d5b175397b35243514d5cacb9552b', '[\"*\"]', '2026-12-13 21:46:51', NULL, '2026-12-13 21:46:33', '2026-12-13 21:46:51'),
(57, 'App\\Models\\Admin', 1, 'lensarent-admin', '070764eb900157c3bf7ef5a9533a7ad21a292993512dba981063e3bf610f7f56', '[\"*\"]', '2026-12-13 21:47:11', NULL, '2026-12-13 21:47:09', '2026-12-13 21:47:11'),
(58, 'App\\Models\\Pelanggan', 2, 'lensarent-pelanggan', '653ab607b2266ceaba31d56ad3daaee2a94edf2c05b79109e6a02028441eb5dd', '[\"*\"]', '2026-12-13 21:54:05', NULL, '2026-12-13 21:53:48', '2026-12-13 21:54:05'),
(59, 'App\\Models\\Admin', 1, 'lensarent-admin', '1671b68cc6f19b061eb9bbc9ad8bcf8ebc2ec8a2353ce5560c5a034fa741663a', '[\"*\"]', '2026-12-15 02:14:54', NULL, '2026-12-15 02:14:16', '2026-12-15 02:14:54'),
(60, 'App\\Models\\Pelanggan', 2, 'lensarent-pelanggan', 'f35a5d6d3d1005be84bef7b2d483a63d710b4686cab9c5bce2458380b655896d', '[\"*\"]', '2026-12-15 02:38:02', NULL, '2026-12-15 02:37:46', '2026-12-15 02:38:02'),
(61, 'App\\Models\\Admin', 1, 'lensarent-admin', '82e15820b102cbe3536de507a025702ec8c461ceb506ea0907179fd59cca809e', '[\"*\"]', '2026-12-15 02:40:17', NULL, '2026-12-15 02:38:52', '2026-12-15 02:40:17'),
(62, 'App\\Models\\Pelanggan', 2, 'lensarent-pelanggan', 'd4142a645d895663f25f2404856d0fd8d9628728722261ab7b4a188b2109dd2e', '[\"*\"]', '2026-12-15 02:41:38', NULL, '2026-12-15 02:40:36', '2026-12-15 02:41:38'),
(63, 'App\\Models\\Admin', 1, 'lensarent-admin', 'ec49bbb1ce1906ac3aa80bddaf0cb524340a0e5037e92b3d52429ff2acdb192a', '[\"*\"]', '2026-12-15 02:42:39', NULL, '2026-12-15 02:41:55', '2026-12-15 02:42:39'),
(64, 'App\\Models\\Pelanggan', 2, 'lensarent-pelanggan', 'd23ea59abe84f4cace9d54c9f8606a962116d3a060033f5bb3d027fbceae39c9', '[\"*\"]', '2026-12-15 02:46:39', NULL, '2026-12-15 02:46:22', '2026-12-15 02:46:39'),
(65, 'App\\Models\\Admin', 1, 'lensarent-admin', 'a49e0338bae92ad915737b130dabb4c9b788ef4eeecf7a73bda327e227bbd08c', '[\"*\"]', '2026-12-15 02:47:19', NULL, '2026-12-15 02:46:54', '2026-12-15 02:47:19'),
(66, 'App\\Models\\Pelanggan', 2, 'lensarent-pelanggan', '6441d22b84e96bc6f2c6866a131fb721f95cc6b0c19ef6d1005e784f5ee310d0', '[\"*\"]', '2026-12-15 02:50:31', NULL, '2026-12-15 02:50:06', '2026-12-15 02:50:31'),
(67, 'App\\Models\\Admin', 1, 'lensarent-admin', '2f2125b7cf71f25bcf99b111ce5f3c68aca0be2d5a0753371bd89e6f37bd035d', '[\"*\"]', '2026-12-15 02:55:40', NULL, '2026-12-15 02:50:54', '2026-12-15 02:55:40'),
(68, 'App\\Models\\Admin', 1, 'lensarent-admin', '9c38271091ec1f001301eb63b82fc88bc347898f5316c1dde89b601f773ba84d', '[\"*\"]', '2026-12-15 03:00:24', NULL, '2026-12-15 02:59:20', '2026-12-15 03:00:24'),
(69, 'App\\Models\\Pelanggan', 2, 'lensarent-pelanggan', '0855ab08debba0170f8826294ee2b6d939a1c421fe49071cb52dd83efbb443ff', '[\"*\"]', '2026-12-15 03:00:58', NULL, '2026-12-15 03:00:43', '2026-12-15 03:00:58'),
(70, 'App\\Models\\Admin', 1, 'lensarent-admin', '65d490195d58bd9033244476f162c76ce29a513650ca0dca443df1c802b25a97', '[\"*\"]', '2026-12-15 03:05:37', NULL, '2026-12-15 03:01:20', '2026-12-15 03:05:37'),
(71, 'App\\Models\\Admin', 1, 'lensarent-admin', '396a390383b9a7851ece0273120486e5780c3a971625bc0f5e8323eb1b0a5f71', '[\"*\"]', '2026-12-15 03:09:00', NULL, '2026-12-15 03:06:40', '2026-12-15 03:09:00'),
(72, 'App\\Models\\Pelanggan', 2, 'lensarent-pelanggan', 'e7d4c7f7138b8439ec70e038b86735f9169696bbc91946081c9d804e0e71e7e4', '[\"*\"]', '2026-12-15 03:11:52', NULL, '2026-12-15 03:11:14', '2026-12-15 03:11:52'),
(73, 'App\\Models\\Admin', 1, 'lensarent-admin', 'd4d2e32d9c6db9dd4a594765ac172a1c706fa7924aa606b003df37082addc065', '[\"*\"]', '2026-12-15 03:18:15', NULL, '2026-12-15 03:12:12', '2026-12-15 03:18:15'),
(74, 'App\\Models\\Pelanggan', 2, 'lensarent-pelanggan', '762660b48b4bbd54dcd6d377dc626ab3b8ce6eaf1f4d551e388ca12d9af49139', '[\"*\"]', '2026-12-15 03:38:47', NULL, '2026-12-15 03:38:31', '2026-12-15 03:38:47'),
(75, 'App\\Models\\Admin', 1, 'lensarent-admin', '888a6b4c40c6a38b640bf2c7a4cb6ac614a58b315a05cdca3b2c94b8663a5cd8', '[\"*\"]', '2026-12-15 03:39:56', NULL, '2026-12-15 03:39:10', '2026-12-15 03:39:56'),
(76, 'App\\Models\\Pelanggan', 2, 'lensarent-pelanggan', '2372743c2de7605d88ee4cc940f2a89af44c724b9e0d7425df5dfaa5adb80264', '[\"*\"]', '2026-12-15 03:44:10', NULL, '2026-12-15 03:43:55', '2026-12-15 03:44:10'),
(77, 'App\\Models\\Admin', 1, 'lensarent-admin', '9bb06d7174ba75e865f2f13ac05d53fd2007526712378bf7c1c3c0fbb67eafb4', '[\"*\"]', '2026-12-15 03:44:58', NULL, '2026-12-15 03:44:27', '2026-12-15 03:44:58');

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text COLLATE utf8mb4_unicode_ci,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_activity` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id_admin`),
  ADD UNIQUE KEY `admin_username_unique` (`username`),
  ADD UNIQUE KEY `admin_email_unique` (`email`);

--
-- Indexes for table `barang`
--
ALTER TABLE `barang`
  ADD PRIMARY KEY (`id_barang`),
  ADD KEY `barang_id_kategori_foreign` (`id_kategori`);

--
-- Indexes for table `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_expiration_index` (`expiration`);

--
-- Indexes for table `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_locks_expiration_index` (`expiration`);

--
-- Indexes for table `detail_barang`
--
ALTER TABLE `detail_barang`
  ADD PRIMARY KEY (`id_detail_barang`),
  ADD UNIQUE KEY `detail_barang_kode_unit_unique` (`kode_unit`),
  ADD KEY `detail_barang_id_barang_foreign` (`id_barang`);

--
-- Indexes for table `detail_penyewaan`
--
ALTER TABLE `detail_penyewaan`
  ADD PRIMARY KEY (`id_detail_sewa`),
  ADD KEY `detail_penyewaan_id_sewa_foreign` (`id_sewa`),
  ADD KEY `detail_penyewaan_id_barang_foreign` (`id_barang`),
  ADD KEY `detail_penyewaan_id_detail_barang_foreign` (`id_detail_barang`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_queue_index` (`queue`);

--
-- Indexes for table `job_batches`
--
ALTER TABLE `job_batches`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `kategori`
--
ALTER TABLE `kategori`
  ADD PRIMARY KEY (`id_kategori`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `pelanggan`
--
ALTER TABLE `pelanggan`
  ADD PRIMARY KEY (`id_pelanggan`),
  ADD UNIQUE KEY `pelanggan_username_unique` (`username`),
  ADD UNIQUE KEY `pelanggan_email_unique` (`email`);

--
-- Indexes for table `pembayaran`
--
ALTER TABLE `pembayaran`
  ADD PRIMARY KEY (`id_pembayaran`),
  ADD KEY `pembayaran_id_sewa_foreign` (`id_sewa`),
  ADD KEY `pembayaran_id_admin_foreign` (`id_admin`);

--
-- Indexes for table `penyewaan`
--
ALTER TABLE `penyewaan`
  ADD PRIMARY KEY (`id_sewa`),
  ADD KEY `penyewaan_id_pelanggan_foreign` (`id_pelanggan`),
  ADD KEY `penyewaan_id_admin_serah_foreign` (`id_admin_serah`),
  ADD KEY `penyewaan_id_admin_terima_foreign` (`id_admin_terima`);

--
-- Indexes for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`),
  ADD KEY `personal_access_tokens_expires_at_index` (`expires_at`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `id_admin` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `barang`
--
ALTER TABLE `barang`
  MODIFY `id_barang` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `detail_barang`
--
ALTER TABLE `detail_barang`
  MODIFY `id_detail_barang` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `detail_penyewaan`
--
ALTER TABLE `detail_penyewaan`
  MODIFY `id_detail_sewa` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `kategori`
--
ALTER TABLE `kategori`
  MODIFY `id_kategori` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `pelanggan`
--
ALTER TABLE `pelanggan`
  MODIFY `id_pelanggan` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `pembayaran`
--
ALTER TABLE `pembayaran`
  MODIFY `id_pembayaran` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `penyewaan`
--
ALTER TABLE `penyewaan`
  MODIFY `id_sewa` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=78;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `barang`
--
ALTER TABLE `barang`
  ADD CONSTRAINT `barang_id_kategori_foreign` FOREIGN KEY (`id_kategori`) REFERENCES `kategori` (`id_kategori`) ON DELETE RESTRICT ON UPDATE CASCADE;

--
-- Constraints for table `detail_barang`
--
ALTER TABLE `detail_barang`
  ADD CONSTRAINT `detail_barang_id_barang_foreign` FOREIGN KEY (`id_barang`) REFERENCES `barang` (`id_barang`) ON DELETE RESTRICT ON UPDATE CASCADE;

--
-- Constraints for table `detail_penyewaan`
--
ALTER TABLE `detail_penyewaan`
  ADD CONSTRAINT `detail_penyewaan_id_barang_foreign` FOREIGN KEY (`id_barang`) REFERENCES `barang` (`id_barang`) ON DELETE RESTRICT ON UPDATE CASCADE,
  ADD CONSTRAINT `detail_penyewaan_id_detail_barang_foreign` FOREIGN KEY (`id_detail_barang`) REFERENCES `detail_barang` (`id_detail_barang`) ON DELETE RESTRICT ON UPDATE CASCADE,
  ADD CONSTRAINT `detail_penyewaan_id_sewa_foreign` FOREIGN KEY (`id_sewa`) REFERENCES `penyewaan` (`id_sewa`) ON DELETE RESTRICT ON UPDATE CASCADE;

--
-- Constraints for table `pembayaran`
--
ALTER TABLE `pembayaran`
  ADD CONSTRAINT `pembayaran_id_admin_foreign` FOREIGN KEY (`id_admin`) REFERENCES `admin` (`id_admin`) ON DELETE RESTRICT ON UPDATE CASCADE,
  ADD CONSTRAINT `pembayaran_id_sewa_foreign` FOREIGN KEY (`id_sewa`) REFERENCES `penyewaan` (`id_sewa`) ON DELETE RESTRICT ON UPDATE CASCADE;

--
-- Constraints for table `penyewaan`
--
ALTER TABLE `penyewaan`
  ADD CONSTRAINT `penyewaan_id_admin_serah_foreign` FOREIGN KEY (`id_admin_serah`) REFERENCES `admin` (`id_admin`) ON DELETE RESTRICT ON UPDATE CASCADE,
  ADD CONSTRAINT `penyewaan_id_admin_terima_foreign` FOREIGN KEY (`id_admin_terima`) REFERENCES `admin` (`id_admin`) ON DELETE RESTRICT ON UPDATE CASCADE,
  ADD CONSTRAINT `penyewaan_id_pelanggan_foreign` FOREIGN KEY (`id_pelanggan`) REFERENCES `pelanggan` (`id_pelanggan`) ON DELETE RESTRICT ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
