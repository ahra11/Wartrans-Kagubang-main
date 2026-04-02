-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Apr 02, 2026 at 05:33 PM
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
-- Database: `db_wartrans`
--

-- --------------------------------------------------------

--
-- Table structure for table `farmers`
--

CREATE TABLE `farmers` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` char(36) DEFAULT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) DEFAULT NULL,
  `phone_number` varchar(255) DEFAULT NULL,
  `nik` varchar(255) NOT NULL,
  `ktp` varchar(255) NOT NULL,
  `kk` varchar(255) NOT NULL,
  `address` varchar(255) DEFAULT NULL,
  `ethnic` varchar(255) DEFAULT NULL,
  `gender` varchar(255) DEFAULT NULL,
  `total_population` varchar(255) DEFAULT NULL,
  `livelihood` varchar(255) DEFAULT NULL,
  `education_level` varchar(255) DEFAULT NULL,
  `age_level` varchar(255) DEFAULT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `farmer_group` varchar(255) DEFAULT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `status` enum('true','false') DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `farmers`
--

INSERT INTO `farmers` (`id`, `uuid`, `name`, `email`, `phone_number`, `nik`, `ktp`, `kk`, `address`, `ethnic`, `gender`, `total_population`, `livelihood`, `education_level`, `age_level`, `email_verified_at`, `password`, `farmer_group`, `remember_token`, `status`, `deleted_at`, `created_at`, `updated_at`) VALUES
(40, 'dede5e95-9b4e-4694-95fa-3a44909a96d7', 'ISWATI MARFUAH', 'Transmigrasi123@gmail.com', '08592437197', 'Transmigrasi123@gmail.com', '6311056509860001', '6311051911130013', 'MATANG HANAU', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '$2y$12$inq7sze1yq83DDJxjMXp0.lvs0WlTuKRXz78V3tsl1EFx9X4LiLqG', '7', NULL, 'true', NULL, '2024-12-09 02:12:33', '2024-12-11 04:48:23'),
(41, 'bcdd8251-79ba-4eb4-8c3a-638869afa8b3', 'SITI KOMALA SARI', 'Transmigrasi12323@gmail.com', '085924372197', 'Transmigrasi123@gmail.com', '6311056501910002', '6311052812200001', 'MATANG HANAU', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '$2y$12$3fCJZn0HpGP9yH5V.omdkO1aTbJAYxXCYXigNBokFq/yBqj.Q.WoG', '7', NULL, 'true', NULL, '2024-12-09 02:44:48', '2024-12-11 04:48:48'),
(42, '3bdc2238-b8ab-49b1-b12c-aaaccae3813d', 'SITI QOYYIMAH', 'Transmigrasi12345@gmail.com', '085924372199', '6311055705980001', '6311055705980001', '6311051503210001', 'MATANG HANAU', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '$2y$12$RrudJUHfNjSG3c.g7SeHgODa9Ft9FGMwtz9DC8DEaU.B8m4su5PN6', '7', NULL, 'true', NULL, '2024-12-09 02:50:05', '2024-12-11 04:49:06'),
(43, '2bdac799-d774-473d-a450-7fb6ee4ab981', 'SITI AMINAH', NULL, NULL, '6311055810710002', '', '6311051811100004', 'PAPUYUAN', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '$2y$12$teHn8YXe/lUrPys.6JHdke0aOgWLOdA0nCbCpNcX0wyD4.hG5oCFi', '7', NULL, 'true', NULL, '2024-12-09 08:27:36', '2024-12-11 04:49:32'),
(44, 'cf8729d9-12ec-42d9-9350-e5f9c369e0be', 'NGATINI', NULL, NULL, '6311054310710001', '', '6311054310710001', 'MATANG HANAU', '-', 'wanita', NULL, NULL, NULL, 'Usia dewasa / usia produktif / usia kerja', NULL, '$2y$12$oVIJ4807GBVJYMwdtSBLY.hxwq2CyGY2AjwDpt5rvu7B8gqpv70uS', NULL, NULL, 'true', NULL, '2025-01-02 02:44:25', '2025-01-02 02:44:25'),
(45, 'a8977c5b-f5ff-4a5d-965b-0a6020e3f22d', 'DASMITA', 'Transmigrasi1285@gmail.com', '08592437197', 'Transmigrasi12345@gmail.com', '', '6311050607100008', 'UPT MATANG HANAU NO.146', 'SUMEDANG', 'wanita', '3', 'petani', 'SMA dan sederajat', 'Usia dewasa / usia produktif / usia kerja', NULL, '$2y$12$5S.usNCY9m6gLbkGOCEeSe6Muu.ibPl6cWtaDLT3WSetGYPYwwTGK', NULL, NULL, 'true', NULL, '2025-01-02 03:00:24', '2025-01-02 03:00:24'),
(46, '6d35a2c9-3afc-4b6d-800f-e2d9b0386674', 'MOMOH', 'Transmigrasi003@gmail.com', '085924372199', '6311055606600001', '', '6311050607100008', 'UPT MATANG HANAU NO.146', 'SUMEDANG', 'wanita', '3', NULL, 'SMA dan sederajat', 'Usia dewasa / usia produktif / usia kerja', NULL, '$2y$12$auggwhsgHIEO2USZPMG7Gex1cEi1e3LK9VgfKhEodgtENMIT0uN.u', NULL, NULL, 'true', NULL, '2025-01-02 03:02:36', '2025-01-02 03:02:36'),
(47, '164cc08c-66b2-4a7b-9785-517bdbaa6a31', 'WIDIA NINGSIH', 'Transmigrasi109@gmail.com', '085924372100', 'Transmigrasi109@gmail.com', '', '6311050607100008', 'UPT MATANG HANAU NO.146', 'SUMEDANG', 'wanita', '3', NULL, 'SMP dan sederajat', 'Usia muda / belum produktif', NULL, '$2y$12$g7Xe/S5U2GT6NKFjMohaQ.oI7QcMYwWmlIquvMkdYFVwnjLqyuRWm', NULL, NULL, 'true', NULL, '2025-01-02 03:05:23', '2025-01-02 03:05:23'),
(48, '664e3f8a-dffe-42cd-b32b-ab9ff1f155e9', 'JOHARI', 'Transmigrasi73@gmail.com', '085924372090', '3529251401990001', '', '6309060712200002', 'UPT. MATANG HANAU NO. 145 DUSUN MATANG HANAU', '-', 'pria', '3', 'pedagang', 'SD dan sederajat', 'Usia dewasa / usia produktif / usia kerja', NULL, '$2y$12$LE9KdVtl/OD5x1RdyxxmIeB5dIt/GYb9VM4FpdqCaCbeXYUJVxE0G', NULL, NULL, 'true', NULL, '2025-01-02 03:10:04', '2025-01-02 03:10:04'),
(49, '601a7473-4c3f-4524-8394-a29d8a91ec2d', 'RENI', 'Transmigrasi12@gmail.com', '085924372199', '6311054904000002', '', '6309060712200002', 'UPT. MATANG HANAU NO. 145 DUSUN MATANG HANAU', '-', 'wanita', '3', 'serabutan', NULL, 'Usia dewasa / usia produktif / usia kerja', NULL, '$2y$12$A6oMCFcRPabNhXcb/pPxPOqmCxiGt9tt1J0v1/agsbEcQbcnmZ.d6', NULL, NULL, 'true', NULL, '2025-01-02 03:12:17', '2025-01-02 03:12:17'),
(50, '62195dd8-949f-4fd4-a99f-57fc8e8e565d', 'MUJTABA AKBAR HABIBIE', 'Transmigrasi13@gmail.com', '085924372190', '6311051902230002', '', '6309060712200002', 'UPT. MATANG HANAU NO. 145 DUSUN MATANG HANAU', '-', 'pria', '3', NULL, NULL, 'Usia muda / belum produktif', NULL, '$2y$12$yVE5wOQLbDEHIFUh7iemSueWuV.q9VssNvMq1s1vkriRkJZzz1hf6', NULL, NULL, 'true', NULL, '2025-01-02 03:15:52', '2025-01-02 03:15:52'),
(51, '42dba2b0-41f9-4c6c-b40d-27fa7c60e046', 'ROKAYAH', 'Transmigrasi1230@gmail.com', '085924372100', '6311054310710001', '', '631105150820002', 'UPT MATANG HANAU NO 136', '-', 'wanita', '1', 'serabutan', 'SD dan sederajat', 'Usia dewasa / usia produktif / usia kerja', NULL, '$2y$12$qSWBkrw4JCSNBBBkRYlnkeTbtY6tW1WZKM0Sa/mF59d3z1QLMbwny', NULL, NULL, 'true', NULL, '2025-01-02 03:19:46', '2025-01-02 03:19:46'),
(52, 'ad72f8d6-861c-4d8c-bd83-9f1ff60196f4', 'GUNAWAN', 'Transmigrasi19@gmail.com', '08000000001', '6311050110800001', '', '6311051804170001', 'UPT MATANG HANAU', '-', 'pria', '3', 'petani', 'SD dan sederajat', 'Usia dewasa / usia produktif / usia kerja', NULL, '$2y$12$NCe1WAJrK85f5FxhZvYhqOL/3o2H/amcaQwskUat5g7CcJi5jZdlG', NULL, NULL, 'true', NULL, '2025-01-02 03:23:17', '2025-01-02 03:23:17'),
(53, 'bd14e0bc-5e9c-4811-9ddc-bbb169d718fc', 'TETI SITI HARDIYANTI', 'Transmigrasi129@gmail.com', '08000000002', '6311056008970003', '', '6311051804170001', 'UPT MATANG HANAU', '-', 'wanita', '3', 'serabutan', 'SD dan sederajat', 'Usia dewasa / usia produktif / usia kerja', NULL, '$2y$12$nnQoSTExClHC/MKgbP.C0.JNhXdrDK5x/rftNAeDmoChs4RVR55ee', NULL, NULL, 'true', NULL, '2025-01-02 03:27:28', '2025-01-02 03:27:28'),
(54, '60a33946-5f5a-45f6-afed-ac265ef3dd50', 'SINTA AMELIA', 'Transmigrasi190@gmail.com', '085924372190', 'Transmigrasi190@gmail.com', '', '6311051804170001', 'UPT MATANG HANAU', '-', 'wanita', '3', NULL, NULL, 'Usia muda / belum produktif', NULL, '$2y$12$pivKBJRevJv/D8w34k8TB.ofYijTvePeJ47zlBuUmlQq9Xa/oykfC', NULL, NULL, 'true', NULL, '2025-01-02 03:31:10', '2025-01-02 03:31:10'),
(55, '13c6cd03-db6e-486e-8b07-5dd23f67e2b6', 'RUSTAM', 'Transmigrasi167@gmail.com', '085924372194', '6311053112710001', '', '6311051210110002', 'MATANG HANAU', '-', 'pria', '4', 'pedagang', 'SD dan sederajat', 'Usia dewasa / usia produktif / usia kerja', NULL, '$2y$12$LUn7jUQ74bbk1UV/56R3D.UZbn6QcvqSRtCP1bdAePzc7hfd8fUua', NULL, NULL, 'true', NULL, '2025-01-02 03:35:37', '2025-01-02 03:35:37'),
(56, 'cf738a5d-94e3-4f54-a5dc-5b4469fef772', 'RUSTINAH', 'Transmigrasi199@gmail.com', '085924372199', '6311054510800001', '', '6311051210110002', 'MATANG HANAU', '-', 'wanita', '4', 'serabutan', 'SD dan sederajat', 'Usia dewasa / usia produktif / usia kerja', NULL, '$2y$12$pV6n5lW6Bq7cbBcv6YkNceKLaMBvj.AtuvXCKWYqkWRbdkQER1J.m', NULL, NULL, 'true', NULL, '2025-01-02 03:38:30', '2025-01-02 03:38:30'),
(57, '7183fd41-cef0-4ee4-b9cd-a86d3eb4b366', 'TRIAN DIKA', 'Transmigrasi1203@gmail.com', '085924372190', '6311052302120001', '', '6311051210110002', 'UPT MATANG HANAU', '-', 'pria', '4', NULL, NULL, 'Usia muda / belum produktif', NULL, '$2y$12$Lg9ruVAf7aZ/EusyP.S/P.ngQIoks70qLxjNFnF2cdBv5tcF5FHmq', NULL, NULL, 'true', NULL, '2025-01-02 03:42:00', '2025-01-02 03:42:00'),
(58, '37687cda-b5d2-48ea-ba5d-7ea58c1eeee6', 'CAHYA SETIAWAN', 'Transmigrasi1999@gmail.com', '085924372190', 'Transmigrasi1999@gmail.com', '', '6311051210110002', 'MATANG HANAU', '-', 'pria', '5', NULL, NULL, 'Usia muda / belum produktif', NULL, '$2y$12$PwoIhM18WA58XKlhnl9r8OVbxjfZs/5zNtmwPnx7.n2SQHdEitTai', NULL, NULL, 'true', NULL, '2025-01-02 03:45:19', '2025-01-02 03:45:19'),
(59, '3e3514fb-fe04-4740-bd75-18e76193264b', 'RANI SUSANTO', 'Transmigrasi12093@gmail.com', '085924372099', '1812062007050001', '', '6311051210110002', 'MATANG HANAU', '-', 'pria', '5', NULL, NULL, 'Usia muda / belum produktif', NULL, '$2y$12$LuO6AsbmulqzN0OOG/NkwOf/7eFqAgJT7x5hhKnbjSiVWQzc3gNvu', NULL, NULL, 'true', NULL, '2025-01-02 03:47:20', '2025-01-02 03:47:20'),
(60, '034dfdde-107d-4501-9f12-d9e792e500c9', 'EDY SAPUTRA', 'Transmigrasi1235@gmail.com', '085924372190', '6311051006990003', '', '6311050203230003', 'MATANG HANAU NO.181 A', '-', 'pria', '3', 'pedagang', 'SMA dan sederajat', 'Usia dewasa / usia produktif / usia kerja', NULL, '$2y$12$Uw5uiz7xSfusJWXcwcAi6ed2AJBQwxhfvc6lS0PAcAsLlslvkLm0m', NULL, NULL, 'true', NULL, '2025-01-03 01:58:21', '2025-01-03 01:58:21'),
(61, '90b468f8-0db1-4aed-aa9f-b86513e81f63', 'SITI SALIMAH', 'Transmigrasi125@gmail.com', '085924372199', '6311035607000001', '', '6311050203230003', 'MATANG HANAU NO.181 A', '-', 'wanita', '3', 'serabutan', 'SMA dan sederajat', 'Usia dewasa / usia produktif / usia kerja', NULL, '$2y$12$isPyPJDp6Ll3zqpzbced3eXO3Gn7OjWK.TbNVYlyr0fHTy8cwwT/e', NULL, NULL, 'true', NULL, '2025-01-03 02:00:48', '2025-01-03 02:00:48'),
(62, '6f91506e-dc39-40cd-a11e-3985dd1c439f', 'ARKHAN ADNAN ABQARY', NULL, '085924372199', 'Transmigrasi.@gmail.com', '', '6311050203230003', 'MATANG HANAU NO.181 A', '-', 'pria', '3', NULL, NULL, 'Usia muda / belum produktif', NULL, '$2y$12$0HgkfYaLqYwHnlPrDmRCxukyDgQfl55ZFS5mogqWJLcD1Wq/nMPaq', NULL, NULL, 'true', NULL, '2025-01-03 02:12:55', '2025-01-03 02:13:57'),
(63, 'cc4fcb5d-81b1-4aa1-b629-738136d1de7b', 'SATRIONO', NULL, NULL, '6311051306740001', '', '6311050107100023', 'MATANG HANAU NO 181 A', '-', 'pria', '2', 'petani', 'SD dan sederajat', 'Usia dewasa / usia produktif / usia kerja', NULL, '$2y$12$kUywey27vUhANCKNYIPOhO1LI.b1Y5C/N2pN4nkXFyfLwKOspKxdO', NULL, NULL, 'true', NULL, '2025-01-03 02:17:38', '2025-01-03 02:17:38'),
(64, '820c77bc-9183-4060-8f6b-5b8b85298d08', 'SUYATMI', NULL, NULL, '6311057012750001', '', '6311050107100023', 'MATANG HANAU NO 181 A', '-', 'wanita', '2', 'serabutan', 'SD dan sederajat', 'Usia dewasa / usia produktif / usia kerja', NULL, '$2y$12$iR8lvkOh.3OnTYe9e0iyXeBF691rfkkUKXFXa4aX9DS/TaLtmAmVq', NULL, NULL, 'true', NULL, '2025-01-03 02:19:54', '2025-01-03 02:19:54'),
(65, '2da269ef-eec5-4bc6-8a70-d925692ea067', 'ASMIN SUSILO', NULL, NULL, '3503131604660002', '', '6311050409170002', 'UPT MATANG HANAU', NULL, 'pria', '4', 'pedagang', 'SD dan sederajat', 'Usia dewasa / usia produktif / usia kerja', NULL, '$2y$12$iqxDrfKUPLd3L2Ch7d2Y8eAbsn/UiUXhBkmQYx8j1T9H/5/CLFre2', NULL, NULL, 'true', NULL, '2025-01-03 02:26:22', '2025-01-03 02:26:22'),
(66, '8236f4c5-203c-43b4-9fa6-234488ecc047', 'NURSIALIN', NULL, NULL, '3503135909780004', '', '6311050409170002', 'UPT MATANG HANAU', '-', 'wanita', '4', 'pedagang', 'SMP dan sederajat', 'Usia dewasa / usia produktif / usia kerja', NULL, '$2y$12$n0CeH5sC/.vjio9t5iWCq.xriDrHIs8rYMf4Akpo5KNPXK0u9/fam', NULL, NULL, 'true', NULL, '2025-01-03 02:28:29', '2025-01-03 02:28:29'),
(67, '5db9e3c3-bf02-4eb3-83a0-4c78635b8eba', 'VITA TRI WAHYUNI', NULL, NULL, '3503134808940002', '', '6311050409170002', 'UPT MATANG HANAU', NULL, 'wanita', '4', NULL, 'SD dan sederajat', 'Usia dewasa / usia produktif / usia kerja', NULL, '$2y$12$78Kx2edjVPtlvNT7G7rsCOyr681Ip6lFYoNzpQTB8hNqtdei91A.a', NULL, NULL, 'true', NULL, '2025-01-03 02:30:33', '2025-01-03 02:30:33'),
(68, '8e3bfce4-f41e-4a97-bfd3-aeeeb8cf26cf', 'M DIMAS KIKI SAPUTRA', NULL, NULL, '3503130407070001', '', '6311050409170002', 'UPT MATANG HANAU', NULL, 'pria', '4', NULL, NULL, 'Usia muda / belum produktif', NULL, '$2y$12$JgWCr8HxmDOhw7l2b.9CP.2MFmzThlOfut7cK7pA0CzUvSWpgKaHO', NULL, NULL, 'true', NULL, '2025-01-03 02:33:53', '2025-01-03 02:33:53'),
(69, '750ffe09-46d6-4fa5-9f02-e1da290cb818', 'AJIB', NULL, NULL, '6311052412680001', '', '6311050107100004', 'UPT MATANG HANAU NO.166', NULL, 'pria', '5', 'petani', 'SMP dan sederajat', 'Usia dewasa / usia produktif / usia kerja', NULL, '$2y$12$lPeKr.3btGl8Wrz/VHXd7eGIUVrR5Tt6WkvrTbglIg31Ttp6Tt6xy', NULL, NULL, 'true', NULL, '2025-01-03 02:37:02', '2025-01-03 02:37:02'),
(70, 'e925d80b-2690-4d55-a95b-74bc9ec7df43', 'KASTIAH', NULL, NULL, '6311056101710001', '', '6311050107100004', 'UPT MATANG HANAU NO.166', NULL, 'wanita', '5', 'serabutan', NULL, 'Usia dewasa / usia produktif / usia kerja', NULL, '$2y$12$R1s3gJDnBwkv3q4105c7V.89ynMwds6AlLcAw9Och2LtWapdFF9Ye', NULL, NULL, 'true', NULL, '2025-01-03 02:38:59', '2025-01-03 02:38:59'),
(71, '4fd582e1-457a-4f75-8fa2-35877874f937', 'ERLAN ARIYANTO', NULL, NULL, '6311051607970001', '', '6311050107100004', 'UPT MATANG HANAU NO.166', '-', 'pria', '5', NULL, NULL, 'Usia dewasa / usia produktif / usia kerja', NULL, '$2y$12$Ml4aI4Biyv5Ex7h345L9KO8H296GvXCuIWF6evKlpdZPs4CaY6KQ2', NULL, NULL, 'true', NULL, '2025-01-03 02:41:22', '2025-01-03 02:41:22'),
(72, '10bdd341-0091-4fe9-91dd-e82f78c1ce1f', 'REVAMDA MAULANA', NULL, NULL, '6311052005020002', '', '6311050107100004', 'UPT MATANG HANAU NO.166', NULL, 'pria', '5', NULL, 'SD dan sederajat', 'Usia muda / belum produktif', NULL, '$2y$12$SH37NWLMGg/jVVD3Ce7A8O.6bFTCRWwebflAkBJQT4IYFWbyxXMhO', NULL, NULL, 'true', NULL, '2025-01-03 02:43:43', '2025-01-03 02:43:43'),
(73, 'ecc2d75b-e2d6-4954-b147-6c8df245d8f0', 'YUDO SUGIHARTO', NULL, NULL, '6311052212050002', '', '6311050107100004', 'UPT MATANG HANAU NO.166', NULL, 'pria', '5', NULL, NULL, 'Usia muda / belum produktif', NULL, '$2y$12$OcVfzejaoCxJevihDIgpOuytd2D7UewfW1cD842uaHx2qJyIHmDzm', NULL, NULL, 'true', NULL, '2025-01-03 02:45:29', '2025-01-03 02:45:29'),
(74, '6e55f448-2caf-4efe-9756-b481bbcb40c5', 'HUFRON', NULL, NULL, '6311053011810001', '', '6311051903120007', 'MATANG HANAU', '-', 'pria', '3', 'petani', 'SMP dan sederajat', 'Usia dewasa / usia produktif / usia kerja', NULL, '$2y$12$M5tUHZGkHr7f7DW3Mfg6jewAqhiaJtPP2ebuUBxJ0lD.Lkj/G08se', NULL, NULL, 'true', NULL, '2025-01-03 02:51:06', '2025-01-03 02:51:06'),
(75, '8426fffd-3354-4063-b7c1-01da8d77d26a', 'YUNI FITRIANI', NULL, NULL, '6311056604890001', '', '6311051903120007', 'MATANG HANAU', '-', 'wanita', '3', NULL, 'SMP dan sederajat', 'Usia dewasa / usia produktif / usia kerja', NULL, '$2y$12$dcqut/hKYkY3diRaStJdEeCdVMfJeoulS/EoLxZLezm4rEGhlyFNC', NULL, NULL, 'true', NULL, '2025-01-07 03:56:06', '2025-01-07 03:56:06'),
(76, 'f63275e8-825c-4fbf-bbd5-3e7ee6bd03ea', 'M.GILANG RIZKY RAMADHAN', NULL, NULL, '6311052507100001', '', '6311051903120007', 'MATANG HANAU', '-', 'pria', '3', NULL, NULL, 'Usia muda / belum produktif', NULL, '$2y$12$0WRYVi099VONMUhAIyrX3uiUbSd7Qs.l7X4y9m85k6NRYlnDEAMDG', NULL, NULL, 'true', NULL, '2025-01-07 03:59:11', '2025-01-07 03:59:11'),
(77, '4884f141-fbb3-4e08-b757-b7dd965a0136', 'RUKANI', NULL, NULL, '6311053112620001', '', '6311050107100022', 'UPT MATANG HANAU NO.177', NULL, 'pria', '3', 'petani', 'SD dan sederajat', 'Usia dewasa / usia produktif / usia kerja', NULL, '$2y$12$pslqV8uFYC8by.pQdD7lZu1yclSI6NbB5JztTYv/YyXHP15HlEA6e', NULL, NULL, 'true', NULL, '2025-01-07 04:04:59', '2025-01-07 04:04:59'),
(81, 'f1d985c4-ecd8-447c-a3ed-b019ccd5d704', 'SRI WULANDRI', NULL, NULL, '6311055702050003', '', '6311050107100022', 'UPT. MATANG HANAU NO.17', NULL, 'wanita', '4', NULL, NULL, 'Usia dewasa / usia produktif / usia kerja', NULL, '$2y$12$x7AyXQvqjlAzeXeiKUNN7.pw/nTxKPGD1gUFq3JhI.fwK8LX2o3o2', NULL, NULL, 'true', NULL, '2025-01-07 04:19:11', '2025-01-07 04:19:11'),
(82, 'be501a46-1eba-4629-b8f7-8418ad9c80fc', 'AHMAD ROFII', NULL, NULL, '6311050211170001', '', '6311050107100022', 'MATANG HANAU', '-', 'pria', '4', NULL, NULL, 'Usia muda / belum produktif', NULL, '$2y$12$mXXxYM6vH9gHUFBy2uIKdOGBnPFW3LjA75Mp6mhC9zwlkaE16r7.y', NULL, NULL, 'true', NULL, '2025-01-07 04:23:54', '2025-01-07 04:23:54'),
(83, 'b52c1c6b-28d3-4f28-a9a2-7b5cb2c47d70', 'AUD TAHYUDIN', 'Transmigrasi993@gmail.com', NULL, 'Transmigrasi123@gmail.com', '', '6311050507100010', 'MATANG HANAU', NULL, 'pria', '4', 'petani', 'SD dan sederajat', 'Usia dewasa / usia produktif / usia kerja', NULL, '$2y$12$HVr25q.6qywSPTAbJpxASu1gCrRav6Gu07jZWLmkX1r.Qok.NNmUC', NULL, NULL, 'true', NULL, '2025-04-30 02:31:50', '2025-04-30 02:31:50'),
(84, 'cff8b122-18d8-4260-9985-d1bcb2c24880', 'SUKIRMAN', 'Transmigrasi1234WW5@gmail.com', '085924372199', 'Transmigrasi12345@gmail.com', '', '6311050706790001', 'PAPUYUAN', NULL, 'wanita', '2', 'petani', 'SMA dan sederajat', 'Usia dewasa / usia produktif / usia kerja', NULL, '$2y$12$eqLrGbKK7kPWw9KVkegyiO9unmffyd8E7QYKoxiA7YrrrNI7215ga', NULL, NULL, 'true', NULL, '2025-06-20 01:35:16', '2025-06-20 01:35:16'),
(85, '255d02a6-bfa6-44bf-bc9f-f9bda0bf47c0', 'NORBAYAH', 'Transmigrasi1233345@gmail.com', NULL, '6311056102910001', '', '6311056102910001', 'MATANG HANAU', NULL, 'wanita', NULL, 'serabutan', 'SD dan sederajat', 'Usia dewasa / usia produktif / usia kerja', NULL, '$2y$12$zpqU5yGxHC1Zs3KImW42Wug7nvmacJlpE1gHEC/G310E6Quvrhesi', NULL, NULL, 'true', NULL, '2025-06-20 01:39:29', '2025-06-20 01:39:29'),
(86, '832e73e2-890a-4b71-9cd6-627cec2aae3f', 'DEWI PURWANTI', 'Transmigrasi1@gmail.com', '085924372191', '6311055701940001', '', '-', 'MATANG HANAU', '-', 'wanita', '-', 'serabutan', 'SD dan sederajat', 'Usia dewasa / usia produktif / usia kerja', NULL, '$2y$12$pwuCWbnBzziaozAWmAgYr.0lg0AoPMfQtz6M.7DOsiz5T8jYRmGdK', NULL, NULL, 'true', NULL, '2025-06-20 01:44:10', '2025-06-20 01:44:10'),
(87, '28c58e79-a82d-4d13-bc70-236bebef1d06', 'SUTINI', 'Transmigrasi145@gmail.com', '085924372191', 'Transmigrasi13@gmail.com', '', '-', 'MATANG HANAU', NULL, 'wanita', NULL, NULL, 'SMP dan sederajat', 'Usia dewasa / usia produktif / usia kerja', NULL, '$2y$12$v1lYv.bhi2xOMQOXDzzl1.tKQPW9.R5XQ3YJ94.9ZDUwKAB3S1Luq', NULL, NULL, 'true', NULL, '2025-06-20 01:49:13', '2025-06-20 01:49:13'),
(88, '5e717520-52fe-4534-adfe-2b6ed926b787', 'SUWITO', 'Transmigrasi15@gmail.com', '085924372197', '6311050606650001', '', '-', 'MATANG HANAU', NULL, 'pria', NULL, 'petani', 'SD dan sederajat', 'Usia dewasa / usia produktif / usia kerja', NULL, '$2y$12$3/JBiKOnRfvW9aCT/pIxU.8mBcXonKYpQmrpSMVNWTBzfkcd6es/y', NULL, NULL, 'true', NULL, '2025-06-20 01:51:07', '2025-06-20 01:51:07'),
(89, 'cd5fd28b-a12a-4fac-970c-3d745fae1f6b', 'SURKONI', 'Transmigrasi21@gmail.com', '085924372122', 'Transmigrasi1@gmail.com', '', '631105181110004', 'PAPUYUAN', NULL, 'pria', '4', 'petani', 'SD dan sederajat', 'Usia dewasa / usia produktif / usia kerja', NULL, '$2y$12$bramXaPWcy123lC6ybyWaOUaED0ZLaJS3YXclez2gADJnr2.TX4X2', NULL, NULL, 'true', NULL, '2025-06-20 01:57:12', '2025-06-20 01:57:12'),
(90, '216fdd98-2c83-46c5-9f84-e5562ba29fb5', 'MUHAMMAD LUKMANUL HAKIM', 'Transmigrasi10@gmail.com', '085924872199', '631105050604001', '', '6311051811100004', 'MATANG HANAU', NULL, 'pria', NULL, NULL, 'SMP dan sederajat', 'Usia muda / belum produktif', NULL, '$2y$12$P0AEElrfmgtTs/0wdwXshuTFbI1NsHDQDUt.SqUD62uQgOFN8qUaG', NULL, NULL, 'true', NULL, '2025-06-20 02:00:01', '2025-06-20 02:00:01'),
(91, '4fe0bbb7-eb1f-419b-bebd-221811e2b80b', 'NAJWA ALIP MARDATILAH', 'Transmigrasi185@gmail.com', '085724372199', 'Transmigrasi12345@gmail.com', '', '6311051811100004', 'MATANG HANAU', NULL, 'wanita', NULL, 'serabutan', NULL, 'Usia muda / belum produktif', NULL, '$2y$12$91uvUDWiLAxX.UB/0GE8NOY9pJ4ABRrrkX.etedpU.6f.eOCSPnOq', NULL, NULL, 'true', NULL, '2025-06-20 02:02:49', '2025-06-20 02:02:49'),
(92, 'd15fc620-10b1-4110-9911-f0e2ca33a14b', 'RIDWAN ALDIANSYAH', 'admin1@admin', '085724372199', '6311052005070001', '', '-', 'MATANG HANAU', NULL, 'pria', NULL, NULL, NULL, 'Usia muda / belum produktif', NULL, '$2y$12$xOwHDq7W84jnxvHmCHDyuOqhO5BHzf88UbbwJlvBhtINUrMcrEvi6', NULL, NULL, 'true', NULL, '2025-06-20 02:07:50', '2025-06-20 02:07:50'),
(93, '00843b93-b7e7-4103-afb4-2055fbdea3bf', 'SIFA AZZAHRATUL JANNAH', 'admin11@admin', '085924882199', 'admin11@admin', '', '6311051911130013', 'MATANG HANAU', NULL, 'wanita', NULL, NULL, NULL, 'Usia muda / belum produktif', NULL, '$2y$12$hqIHLFeGAJwb.p6yPfExe.3F7SjgxpgBqGiikEspEQqNWPK3IQtGC', NULL, NULL, 'true', NULL, '2025-06-20 02:10:32', '2025-06-20 02:10:32'),
(94, '1f7b9643-a982-4330-b0cb-c03f5f680932', 'NURYANTO', 'Transmigrasi1008@gmail.com', '085924372198', 'Transmigrasi101@gmail.com', '', '-', 'PAPUYUAN', NULL, 'pria', NULL, 'petani', 'SMP dan sederajat', 'Usia dewasa / usia produktif / usia kerja', NULL, '$2y$12$z1CfHvFo8KLNaOHV9/TGvuu5sfmT5yxoCjTOctX8DWY1zbpnvUQpW', NULL, NULL, 'true', NULL, '2025-06-20 02:17:26', '2025-06-20 02:17:26'),
(95, '74b3b81f-b202-484c-98df-cb348cdabcbb', 'NARWIYAH', 'Transmigrasi183@gmail.com', '085924826378', 'Transmigrasi183@gmail.com', '', '6203072607120004', 'PAPUYUAN', NULL, 'wanita', NULL, 'serabutan', 'SMA dan sederajat', 'Usia dewasa / usia produktif / usia kerja', NULL, '$2y$12$tCURmKrnV/Y4.QCAL12BZubx5cLvwOJssAgGWUlNOiAHoXXpDcTH6', NULL, NULL, 'true', NULL, '2025-06-20 02:20:07', '2025-06-20 02:20:07'),
(96, '80f93d05-88a1-40b2-ae53-9b15d8f66f90', 'FENITA RAHMADANI', 'Transmigrasi1I090@gmail.com', '08592490999', '6311055608090001', '', '6203072607120004', 'PAPUYUAN', NULL, 'wanita', NULL, NULL, NULL, 'Usia muda / belum produktif', NULL, '$2y$12$nRRefiYRwG5/idA7czt28.tcD2pFFUoKBOBPZtEba5kqZ1AVEb4GO', NULL, NULL, 'true', NULL, '2025-06-20 02:23:43', '2025-06-20 02:23:43'),
(97, '32650b8e-75f9-4dce-9f24-2a5259ac4095', 'ODIM WIJAYA', 'Transmigrasi1093@gmail.com', '085924372155', '631105031270001', '', '6311051604200002', 'PAPUYUAN', NULL, 'pria', NULL, 'petani', 'SD dan sederajat', 'Usia dewasa / usia produktif / usia kerja', NULL, '$2y$12$Ha637ju2DljUP8SxpgqeROhuaA5vWlOVhifSiLH4HvM5Zae4iPmZO', NULL, NULL, 'true', NULL, '2025-06-20 02:27:03', '2025-06-20 02:27:03'),
(98, 'df777ec8-ca09-4bc8-9cca-663282d19900', 'SITI TOBIBAH', 'Transmigrasi195@gmail.com', '085924372192', '6311055302740003', '', '6311051604200002', 'PAPUYUAN', NULL, 'wanita', NULL, 'petani', 'SD dan sederajat', 'Usia dewasa / usia produktif / usia kerja', NULL, '$2y$12$JBtWdF5T0ZIRUeZOnCVFPuhHCEOtF5L6/50os1ZZrCkONq9pNY0K6', NULL, NULL, 'true', NULL, '2025-06-20 02:41:30', '2025-06-20 02:41:30'),
(100, '72d3f0b6-7fea-4593-9097-04c079a859f4', 'SITI MARYAMAH', 'Transmigrasi14533@gmail.com', '085924372109', 'Transmigrasi145@gmail.com', '', '631105160420002', 'PAPUYUAN', NULL, 'wanita', NULL, NULL, NULL, 'Usia muda / belum produktif', NULL, '$2y$12$j.m1sHTZ7VHMZVhJZooLo.5aJ.1GexzooLjHfZZgYtAfp9qw2GFzG', NULL, NULL, 'true', NULL, '2025-06-20 02:48:47', '2025-06-20 02:48:47'),
(101, 'cdb28800-7e00-4946-b59a-940cc152867e', 'PANUT RIYANTO', 'Transmigrasi1645@gmail.com', '085924372199', '6311052308660001', '', '631105180111004', 'PAPUYUAN', NULL, 'pria', NULL, 'petani', 'SMA dan sederajat', 'Usia dewasa / usia produktif / usia kerja', NULL, '$2y$12$IjFzEfEpZp4alnnm4l2J9Owcawg/rCZbLkMAgLyTiXAgCmvEpqOVi', NULL, NULL, 'true', NULL, '2025-06-20 02:52:06', '2025-06-20 02:52:06'),
(102, 'c9585e2d-d3bb-4e9f-880b-0f00d5a54acd', 'SUYATI', 'Transmigrasi1090@gmail.com', '08579880990', '6311057007680001', '', '6311051801110004', 'UPT PAPUYUAN', NULL, 'wanita', NULL, 'serabutan', 'SD dan sederajat', 'Usia dewasa / usia produktif / usia kerja', NULL, '$2y$12$BObD4kdSx0b8tDMsH0tOB.lgKwmO/T5AMxfxTPrga3VMsTnQheTAS', NULL, NULL, 'true', NULL, '2025-06-20 02:54:33', '2025-06-20 02:54:33'),
(103, 'e354e113-543c-4086-874d-14f87976952e', 'SHARA RAHMADANTI', 'Transmigrasi1909@gmail.com', '085924378788', '6311054911030001', '', '6311051801110004', 'PAPUYUAN', NULL, 'wanita', NULL, 'serabutan', 'SD dan sederajat', 'Usia muda / belum produktif', NULL, '$2y$12$JaAJpdoTqaCEBfyYEGqkduzoywNRQwAdgCj5tmnXrCicnnnDxrRhq', NULL, NULL, 'true', NULL, '2025-06-20 02:56:41', '2025-06-20 02:56:41'),
(104, 'cc3f2e7f-b88c-4af9-a1f5-068f6a5e16a0', 'NOVAL ADITYA PANGESTU', 'Transmigrasi1990@gmail.com', '085924372767', '6311050811050001', '', '6311051801110004', 'PAPUYUAN', NULL, 'pria', NULL, NULL, NULL, 'Usia muda / belum produktif', NULL, '$2y$12$XskI7nlaGkaXi2W2qQT6OeFeE3hfLDav9GeqbEu8sgUeNFpXcgB3y', NULL, NULL, 'true', NULL, '2025-06-20 02:58:49', '2025-06-20 02:58:49'),
(105, 'a77bd111-06da-465b-ad3d-de10ce4f78c2', 'HARNIYATI', 'Transmigrasi1000@gmail.com', '085924372189', '63110650019500002', '', '63110650019500002', 'PAPUYUAN', NULL, 'wanita', NULL, 'serabutan', 'SD dan sederajat', 'Usia dewasa / usia produktif / usia kerja', NULL, '$2y$12$UbDj.uPYPyGE72/1H6zhte3sHs0kPBLCmIRyfr6K.GhTFNyxH.X3i', NULL, NULL, 'true', NULL, '2025-06-24 04:52:01', '2025-06-24 04:52:01'),
(106, 'b6efbe15-7759-4cb7-ba0b-dda21ebd5413', 'MUHAMMAD NOOR RAHMAN', 'Transmigrasi1295@gmail.com', '08592439199', '6311053110200002', '', '6311050811180002', 'PAPUYUAN', NULL, 'pria', NULL, 'serabutan', NULL, 'Usia muda / belum produktif', NULL, '$2y$12$sVAib1irnl08ac5PmpYHcuRo13hiSdhmX2wSMZPXVUwDOvHMtAldO', NULL, NULL, 'true', NULL, '2025-06-24 04:55:34', '2025-06-24 04:55:34'),
(107, '85e01f71-7ef5-450d-a44d-d3419f5f1c53', 'SRI SUKESTI', 'Transmigrasi13323@gmail.com', '085924372198', 'Transmigrasi123@gmail.com', '', '631105180510001', 'UPT PUPUYUAN NO.178', NULL, 'wanita', NULL, 'serabutan', 'SMA dan sederajat', 'Usia dewasa / usia produktif / usia kerja', NULL, '$2y$12$12uySQs66AjDOL22nv4JGOgorQCUCsiEepOjppEWGC8UmMuk/cLuG', NULL, NULL, 'true', NULL, '2025-06-24 05:10:40', '2025-06-24 05:10:40'),
(108, '5765a609-7221-465f-be6d-960cd8661d2b', 'DANI PARANITA', 'Transmigrasi19023@gmail.com', '085789998762', '6311057010920001', '', '6311051805100001', 'UPT. PUPUYUAN NO.176', NULL, 'wanita', NULL, NULL, NULL, 'Usia muda / belum produktif', NULL, '$2y$12$HEa9aMJ/afhcHuP6nWkofOIiIatl8V3P0bYPG1VeKGHwwmoD9SQl6', NULL, NULL, 'true', NULL, '2025-06-24 05:15:33', '2025-06-24 05:15:33'),
(109, 'ddaf5cba-e9e1-4742-a64b-e63f76be1314', 'MUHAMMAD ALFAJRI', 'Transmigrasi103@gmail.com', '08989873237', '6311050209110001', '', '631105281220001', 'PUPUYUAN NO 181', NULL, 'wanita', NULL, NULL, NULL, NULL, NULL, '$2y$12$en.CKOBJObAv4Ojdz6T0TeFmJM9GAZk1sjQW2orsRJLK5/vDUi/LK', NULL, NULL, 'true', NULL, '2025-06-24 05:20:46', '2025-06-24 05:20:46'),
(110, 'ae611798-84ea-453f-ab13-82c132a90c12', 'ALESHA KHAIRA WILDA', 'Transmigrasi122@gmail.com', '08377729998', '6311054311160002', '', '6311052812200001', 'PAPUYUAN', NULL, 'wanita', NULL, NULL, NULL, 'Usia muda / belum produktif', NULL, '$2y$12$ZNKQCnUDzRNml2E6niQbM.VbiMNmpV0YfGLlWpdkVjriXdbJTzuI.', NULL, NULL, 'true', NULL, '2025-06-24 05:25:42', '2025-06-24 05:25:42'),
(111, 'ee7eb65d-a8c4-4419-9ca9-3465144ff0aa', 'RUSNAH', 'Transmigrasi1245@gmail.com', '081563655572', '6308044507510002', '', '6311050206210003', 'PUPUYUAN', NULL, 'wanita', NULL, 'petani', 'SD dan sederajat', 'Usia dewasa / usia produktif / usia kerja', NULL, '$2y$12$AL.RzWGwoIOM/BfmxndVpOuQSB9aZGavbW3WQDZPEv1j2S.fVROhq', NULL, NULL, 'true', NULL, '2025-06-24 05:32:14', '2025-06-24 05:32:14'),
(112, '1c6f8756-0103-46d6-8e98-9c2dacb06d71', 'ABDUL RAJAQ', 'Transmigrasi2223@gmail.com', '08579090922', '63110207106700009', '', '6311020104080102', 'PAPUYUAN', NULL, 'pria', NULL, NULL, NULL, 'Usia tua / tidak produktif', NULL, '$2y$12$uDO32APvPFseLFtPzmggROgJ/87KhwQ9PBhvyREVTHIlpwJg0B97S', NULL, NULL, 'true', NULL, '2025-06-24 05:36:15', '2025-06-24 05:36:15'),
(113, '63012e8e-1dd1-4094-83d2-a37765509134', 'EVILKA DIANA SARI', 'Transmigrasi1685@gmail.com', '08786788333', 'Transmigrasi1285@gmail.com', '', '6203072607120004', 'PAPUYUAN', NULL, 'wanita', NULL, NULL, NULL, 'Usia muda / belum produktif', NULL, '$2y$12$J6PWNiDekGVS6czIqGnj9uYAyhxJGo32csfBD8HRytNK4MylVuj7C', NULL, NULL, 'true', NULL, '2025-06-24 05:41:12', '2025-06-24 05:41:12'),
(114, 'eb0709d7-baff-483e-bed9-14ebdc61b61a', 'HARIADILAH', 'Transmigrasi03@gmail.com', '08590988833', '5202060107800883', '', '5202060202120003', 'MATANG HANAU', NULL, 'pria', NULL, 'petani', NULL, 'Usia dewasa / usia produktif / usia kerja', NULL, '$2y$12$d7qCrnfcuLcLrl6cNZKDY.k3Ix2J9iua0zuv6N.C7OJJqqW.zsWEi', NULL, NULL, 'true', NULL, '2025-07-03 03:39:45', '2025-07-03 03:39:45'),
(115, '346b8575-693d-4f3e-8162-c71ed504d5b2', 'HURRIAH', 'Transmigrasi1003@gmail.com', '085832667611', '52020641078211159', '', '5202060202120003', 'MATANG HANAU', NULL, 'wanita', NULL, 'serabutan', NULL, 'Usia dewasa / usia produktif / usia kerja', NULL, '$2y$12$KCsYls.covad/0uDaWwRE.Mhy.R6Q2k1Dt9l4MCckPQ0TLlIy0OT.', NULL, NULL, 'true', NULL, '2025-07-03 03:42:55', '2025-07-03 03:42:55'),
(116, '4dc04520-72ee-4bb3-a618-440811b3dd35', 'AFFIF WALIYUDIN', 'Transmigrasi9045@gmail.com', '085924372190', '631105111000002', '', '6311050202210001', 'UPT MATANG HANAU NO.145', NULL, 'pria', NULL, 'serabutan', NULL, 'Usia muda / belum produktif', NULL, '$2y$12$qs2VnL3OEl5k30je3pI1P.2sX22ljuX2x4rbwlPwp8TO4uwGw9b8m', NULL, NULL, 'true', NULL, '2025-07-03 03:50:33', '2025-07-03 03:50:33'),
(117, 'afed4d1a-1a17-4da1-b763-a62374a551b9', 'SUGIMI', 'Transmigrasi45@gmail.com', '08578729388', '63110505057770001', '', '631105020710007', 'UPT MATANG HANAU NO.116', NULL, 'pria', NULL, 'petani', NULL, 'Usia dewasa / usia produktif / usia kerja', NULL, '$2y$12$Wqeq0kSmxOVGWnHv7mTAGuAhSCuuv5irkIRS2tRICTzrJ4lU0SCSW', NULL, NULL, 'true', NULL, '2025-07-03 03:56:10', '2025-07-03 03:56:10'),
(118, '41ad91eb-8d3e-4734-905d-29f50be39577', 'SUMARNI', 'Transmigrasi18345@gmail.com', '085924372190', '6311055004750002', '', '6311050207100007', 'UPT MATANG HANAU NO.116', NULL, 'wanita', NULL, 'serabutan', NULL, 'Usia dewasa / usia produktif / usia kerja', NULL, '$2y$12$0kbru0.LsqAOui.iBA4w1uNZGlpgsf3/yebNLKXsfL4H15ElEQ5em', NULL, NULL, 'true', NULL, '2025-07-03 04:01:06', '2025-07-03 04:01:06'),
(119, '7e728db7-e5c7-46dd-9c3e-f8fa92326cce', 'APID SOBANA', 'Transmigrasi1555@gmail.com', '085924372167', 'Transmigrasi145@gmail.com', '', '6311050207100011', 'UPT MATANG HANAU NO.142', NULL, 'wanita', NULL, 'petani', NULL, 'Usia dewasa / usia produktif / usia kerja', NULL, '$2y$12$mXHe8QA6fG1HCOdQOWngAOKJNdn7260WOcExKKMhYsVLpA8Ddk.u6', NULL, NULL, 'true', NULL, '2025-07-03 04:06:49', '2025-07-03 04:06:49'),
(120, 'ccf1ba63-79e2-4402-aabf-afa77c79d9d0', 'slamet santoso', 'Transmigrasi120985@gmail.com', '08575655266', '6311050207100007', '', '6311050307000001', 'UPT MATANG HANAU', NULL, 'pria', NULL, 'petani', NULL, 'Usia dewasa / usia produktif / usia kerja', NULL, '$2y$12$qkvQ0gxMjyW5gRYI27Ri.O0.bAw3FPDRMHKccs8p/XAe.9lHPTA66', NULL, NULL, 'true', NULL, '2025-07-09 04:45:21', '2025-07-09 04:45:21'),
(121, '755758dc-a390-4d3c-a0bb-3cc921afb527', 'nia uswatun hasanah', 'Transmigrasi1045@gmail.com', '08582421876', '6311056704980002', '', '6311050207100011', 'UPT MATANG HANAU NO.143', NULL, 'wanita', NULL, NULL, NULL, 'Usia dewasa / usia produktif / usia kerja', NULL, '$2y$12$rutf2uUgsKPxYPR2loHg/ePzZnIPk2xJkTZbTGpYmcWZHt145DQza', NULL, NULL, 'true', NULL, '2025-07-09 04:49:07', '2025-07-09 04:49:07'),
(122, 'eef60f6a-0249-42bf-a452-733919f74dc0', 'M. SOPII', 'Transmigrasi19095@gmail.com', '08217867565', 'Transmigrasi195@gmail.com', '', '6311050211100007', 'UPT LAJAR PAPUYUAN 183', NULL, 'pria', NULL, 'serabutan', NULL, 'Usia dewasa / usia produktif / usia kerja', NULL, '$2y$12$Oapw5hm1SPcBZHs5D4Q2KOoodgZ5BEBstsaVXcbsZxsLGTb9FuhAu', NULL, NULL, 'true', NULL, '2025-07-09 04:52:01', '2025-07-09 04:52:01'),
(123, 'f6ed97fd-c053-480a-8403-0594739d88f5', 'KASINAH', 'Transmigrasi101@gmail.com', '085924372190', '6311054606700002', '', '6311050507100003', 'UPT MATANG HANAU', NULL, 'wanita', NULL, 'serabutan', NULL, 'Usia dewasa / usia produktif / usia kerja', NULL, '$2y$12$EkVt6WFbIIhWlVTLRuwGneJN7gluf4BytQ9NHef//XsVc8jF3gScS', NULL, NULL, 'true', NULL, '2025-07-09 04:54:30', '2025-07-09 04:54:30'),
(124, '1d46b5a7-14e1-409d-baf1-39db51c9d508', 'ROHMAT SUGIANTO', 'Transmigrasi1787@gmail.com', '085924372190', '6311052512910001', '', '6311050507100003', 'MATANG HANAU', NULL, 'pria', NULL, 'serabutan', NULL, 'Usia muda / belum produktif', NULL, '$2y$12$TVYnEbfFKKuHyhehDLC3yO3QG0zndW58fC.0SlcHAS/0ZT2N2a8Oa', NULL, NULL, 'true', NULL, '2025-07-09 04:58:25', '2025-07-09 04:58:25'),
(125, 'ab6845b1-dc29-47d2-80ff-ef4f37e48060', 'ANISA SOPIAH', 'Transmigrasi002@gmail.com', '08590101012', '6311054305050001', '', '6311050507100007', 'UPT LAJAR PAPUYUAN', NULL, 'wanita', NULL, 'serabutan', NULL, 'Usia dewasa / usia produktif / usia kerja', NULL, '$2y$12$v67KQNzpv6iR1ZBqSsoEbOxIg6usq/e7wgvXpUSOzEMJXPQjLDrrC', NULL, NULL, 'true', NULL, '2025-07-09 05:01:49', '2025-07-09 05:01:49'),
(126, '8fd549ae-ea6f-4732-9043-ec1c9abf1c27', 'WARMI ISKANDAR', 'Transmigrasi004@gmail.com', '085924372191', 'Transmigrasi003@gmail.com', '', '6311050507100007', 'UPT LAJAR PAPUYUAN', NULL, 'pria', NULL, 'petani', NULL, 'Usia dewasa / usia produktif / usia kerja', NULL, '$2y$12$GuYQ2sYMwMV6S8qlR3bNEuQq7avj9Lnm22UJqXV1vJhX19fxFGZ7W', NULL, NULL, 'true', NULL, '2025-07-09 05:05:03', '2025-07-09 05:05:03'),
(127, '5f160502-2c15-4413-83f9-dc1fe7944f6a', 'ETI SETIAWATI', 'Transmigrasi1010@gmail.com', '08228787655', '6311055008770002', '', '631105050710001', 'UPT LAJAR PAPUYUAN', NULL, 'wanita', NULL, 'serabutan', NULL, 'Usia dewasa / usia produktif / usia kerja', NULL, '$2y$12$51Drr5VommXk9txDV8mTm..MVZnOhZSAFKR3iHL32Neue1PKGaLDC', NULL, NULL, 'true', NULL, '2025-07-09 05:09:03', '2025-07-09 05:09:03'),
(128, '0dbf836f-9760-4f24-adb6-08c62bf233b0', 'SUANGSIH', 'Transmigrasi143@gmail.com', '085924371909', '6311056506820001', '', '6311050507100008', 'UPT MATANG HANAU', NULL, 'wanita', NULL, 'serabutan', NULL, NULL, NULL, '$2y$12$E13YBZ2StNBHgFUxYWd/zuLawdK6nILQQTVGZb2WfLFW8kOL90t4m', NULL, NULL, 'true', NULL, '2025-07-09 05:12:20', '2025-07-09 05:12:20'),
(129, '3b0db5fe-b564-4d60-bb7b-9fd56408d4c5', 'HENDRA', 'Transmigrasi170@gmail.com', '085924321976', '6311051304740003', '', '6311050507100008', 'UPT MATANG HANAU', NULL, 'pria', NULL, 'petani', NULL, 'Usia dewasa / usia produktif / usia kerja', NULL, '$2y$12$ZtyIrnT0M1957Aajsc3KLuc6MfvgmFDhiBRCTWFk1IHo.urtWYjQy', NULL, NULL, 'true', NULL, '2025-07-09 05:15:24', '2025-07-09 05:15:24'),
(130, '1f67d43b-c1aa-4251-a28f-d0ff44d65d9c', 'JOHAN PERMANA', 'Transmigrasi19097@gmail.com', '08592437197', '6311052006030002', '', '6311050507100008', 'UPT MATANG HANAU', NULL, 'pria', NULL, 'serabutan', NULL, 'Usia muda / belum produktif', NULL, '$2y$12$dZgoay6NcrOxTqNWOb2dMO5or2pY/Vtaj8RPz69AqLThByNsipdHi', NULL, NULL, 'true', NULL, '2025-07-09 05:20:56', '2025-07-09 05:20:56');

-- --------------------------------------------------------

--
-- Table structure for table `farmers_grant_aids`
--

CREATE TABLE `farmers_grant_aids` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(255) DEFAULT NULL,
  `farmer` bigint(20) UNSIGNED NOT NULL,
  `grant_aid` bigint(20) UNSIGNED NOT NULL,
  `status` enum('true','false') NOT NULL,
  `date` date DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `farmer_groups`
--

CREATE TABLE `farmer_groups` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `farmer_groups`
--

INSERT INTO `farmer_groups` (`id`, `name`, `created_at`, `updated_at`, `deleted_at`) VALUES
(7, 'KELOMPOK CERIA', '2024-12-09 08:28:42', '2024-12-09 08:28:42', NULL),
(8, 'KARYA USAHA BERSAMA', '2025-06-20 01:17:51', '2025-06-20 01:17:51', NULL),
(9, 'ULAM SARI', '2025-06-20 01:18:19', '2025-06-20 01:18:19', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `grant_aids`
--

CREATE TABLE `grant_aids` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `keterangan` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `media`
--

CREATE TABLE `media` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `model_type` varchar(255) NOT NULL,
  `model_id` bigint(20) UNSIGNED NOT NULL,
  `uuid` char(36) DEFAULT NULL,
  `collection_name` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `file_name` varchar(255) NOT NULL,
  `mime_type` varchar(255) DEFAULT NULL,
  `disk` varchar(255) NOT NULL,
  `conversions_disk` varchar(255) DEFAULT NULL,
  `size` bigint(20) UNSIGNED NOT NULL,
  `manipulations` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL CHECK (json_valid(`manipulations`)),
  `custom_properties` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL CHECK (json_valid(`custom_properties`)),
  `generated_conversions` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL CHECK (json_valid(`generated_conversions`)),
  `responsive_images` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL CHECK (json_valid(`responsive_images`)),
  `order_column` int(10) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `media`
--

INSERT INTO `media` (`id`, `model_type`, `model_id`, `uuid`, `collection_name`, `name`, `file_name`, `mime_type`, `disk`, `conversions_disk`, `size`, `manipulations`, `custom_properties`, `generated_conversions`, `responsive_images`, `order_column`, `created_at`, `updated_at`) VALUES
(1, 'App\\Models\\Farmers', 42, 'a4872f3b-7bbe-428d-9442-c9b511fd237f', 'default', 'WhatsApp Image 2024-12-09 at 10.48.32', 'WhatsApp-Image-2024-12-09-at-10.48.32.jpeg', 'image/jpeg', 'public', 'public', 138862, '[]', '[]', '[]', '[]', 1, '2024-12-09 02:50:06', '2024-12-09 02:50:06'),
(2, 'App\\Models\\Farmers', 42, 'fedc1c91-0832-4f69-90c3-1808baf9578a', 'default', 'WhatsApp Image 2024-12-09 at 10.48.32 (1)', 'WhatsApp-Image-2024-12-09-at-10.48.32-(1).jpeg', 'image/jpeg', 'public', 'public', 285862, '[]', '[]', '[]', '[]', 2, '2024-12-09 02:50:08', '2024-12-09 02:50:08'),
(3, 'App\\Models\\Farmers', 43, '0bff25b4-30f7-46aa-842c-1de37adcd041', 'default', 'WhatsApp Image 2024-12-09 at 10.38.27', 'WhatsApp-Image-2024-12-09-at-10.38.27.jpeg', 'image/jpeg', 'public', 'public', 170890, '[]', '[]', '[]', '[]', 1, '2024-12-09 08:27:36', '2024-12-09 08:27:36'),
(4, 'App\\Models\\Farmers', 43, '610bd2e6-ce39-4392-8e91-3634052d4b48', 'default', 'WhatsApp Image 2024-12-09 at 10.37.42', 'WhatsApp-Image-2024-12-09-at-10.37.42.jpeg', 'image/jpeg', 'public', 'public', 293850, '[]', '[]', '[]', '[]', 2, '2024-12-09 08:27:39', '2024-12-09 08:27:39'),
(5, 'App\\Models\\Farmers', 46, 'e629dd6a-faea-4e9e-a168-9cc835d648a0', 'default', 'WhatsApp Image 2025-01-02 at 10.48.15', 'WhatsApp-Image-2025-01-02-at-10.48.15.jpeg', 'image/jpeg', 'public', 'public', 295426, '[]', '[]', '[]', '[]', 1, '2025-01-02 03:02:36', '2025-01-02 03:02:36'),
(6, 'App\\Models\\Farmers', 48, '61013e7b-9d92-41c2-99c9-016e9b0dfa1b', 'default', 'WhatsApp Image 2025-01-02 at 11.06.29', 'WhatsApp-Image-2025-01-02-at-11.06.29.jpeg', 'image/jpeg', 'public', 'public', 422474, '[]', '[]', '[]', '[]', 1, '2025-01-02 03:10:04', '2025-01-02 03:10:04'),
(7, 'App\\Models\\Farmers', 49, '7e188788-cf2a-42ba-a303-8b9116666e32', 'default', 'WhatsApp Image 2025-01-02 at 11.06.29', 'WhatsApp-Image-2025-01-02-at-11.06.29.jpeg', 'image/jpeg', 'public', 'public', 422474, '[]', '[]', '[]', '[]', 1, '2025-01-02 03:12:17', '2025-01-02 03:12:17'),
(8, 'App\\Models\\Farmers', 50, '549b4292-bc7b-4941-9d0a-42ea14268f7f', 'default', 'WhatsApp Image 2025-01-02 at 11.06.29', 'WhatsApp-Image-2025-01-02-at-11.06.29.jpeg', 'image/jpeg', 'public', 'public', 422474, '[]', '[]', '[]', '[]', 1, '2025-01-02 03:15:52', '2025-01-02 03:15:52'),
(9, 'App\\Models\\Farmers', 51, 'fa8a6c5a-d3d9-4ad6-8602-7ada1a821b4c', 'default', 'WhatsApp Image 2025-01-02 at 11.18.20', 'WhatsApp-Image-2025-01-02-at-11.18.20.jpeg', 'image/jpeg', 'public', 'public', 253680, '[]', '[]', '[]', '[]', 1, '2025-01-02 03:19:46', '2025-01-02 03:19:46'),
(10, 'App\\Models\\Farmers', 52, 'a12dc9fc-9b14-42bf-84ee-4814afa2d8d7', 'default', 'WhatsApp Image 2025-01-02 at 11.22.19', 'WhatsApp-Image-2025-01-02-at-11.22.19.jpeg', 'image/jpeg', 'public', 'public', 269698, '[]', '[]', '[]', '[]', 1, '2025-01-02 03:23:17', '2025-01-02 03:23:17'),
(11, 'App\\Models\\Farmers', 53, 'cea29e4a-da68-4684-b637-8d21a7ebc8c0', 'default', 'WhatsApp Image 2025-01-02 at 11.22.19', 'WhatsApp-Image-2025-01-02-at-11.22.19.jpeg', 'image/jpeg', 'public', 'public', 269698, '[]', '[]', '[]', '[]', 1, '2025-01-02 03:27:28', '2025-01-02 03:27:28'),
(12, 'App\\Models\\Farmers', 55, '14da1bc6-3145-4629-98b1-a8dc915bf161', 'default', 'WhatsApp Image 2025-01-02 at 11.32.29', 'WhatsApp-Image-2025-01-02-at-11.32.29.jpeg', 'image/jpeg', 'public', 'public', 150334, '[]', '[]', '[]', '[]', 1, '2025-01-02 03:35:37', '2025-01-02 03:35:37'),
(13, 'App\\Models\\Farmers', 56, '27859eb0-aea0-42fa-925d-2d39d0f9e6d4', 'default', 'WhatsApp Image 2025-01-02 at 11.32.29', 'WhatsApp-Image-2025-01-02-at-11.32.29.jpeg', 'image/jpeg', 'public', 'public', 150334, '[]', '[]', '[]', '[]', 1, '2025-01-02 03:38:30', '2025-01-02 03:38:30'),
(14, 'App\\Models\\Farmers', 57, '5c193399-3adb-4725-93ae-28e98ec7e5d3', 'default', 'WhatsApp Image 2025-01-02 at 11.32.29', 'WhatsApp-Image-2025-01-02-at-11.32.29.jpeg', 'image/jpeg', 'public', 'public', 150334, '[]', '[]', '[]', '[]', 1, '2025-01-02 03:42:00', '2025-01-02 03:42:00'),
(15, 'App\\Models\\Farmers', 59, '0eba7827-8eb5-4132-985c-336d0d612158', 'default', 'WhatsApp Image 2025-01-02 at 11.32.29', 'WhatsApp-Image-2025-01-02-at-11.32.29.jpeg', 'image/jpeg', 'public', 'public', 150334, '[]', '[]', '[]', '[]', 1, '2025-01-02 03:47:20', '2025-01-02 03:47:20'),
(16, 'App\\Models\\Farmers', 60, '8c299403-ec46-4f92-8f70-2e771e47dc37', 'default', 'WhatsApp Image 2025-01-03 at 09.56.58', 'WhatsApp-Image-2025-01-03-at-09.56.58.jpeg', 'image/jpeg', 'public', 'public', 311733, '[]', '[]', '[]', '[]', 1, '2025-01-03 01:58:22', '2025-01-03 01:58:22'),
(17, 'App\\Models\\Farmers', 61, '6d696977-a8ba-4d9e-a921-c52d7b934c0a', 'default', 'WhatsApp Image 2025-01-03 at 09.56.58', 'WhatsApp-Image-2025-01-03-at-09.56.58.jpeg', 'image/jpeg', 'public', 'public', 311733, '[]', '[]', '[]', '[]', 1, '2025-01-03 02:00:48', '2025-01-03 02:00:48'),
(18, 'App\\Models\\Farmers', 63, 'c7f0c4d7-0276-4699-813e-68dfc09f6420', 'default', 'WhatsApp Image 2025-01-03 at 10.15.20', 'WhatsApp-Image-2025-01-03-at-10.15.20.jpeg', 'image/jpeg', 'public', 'public', 185261, '[]', '[]', '[]', '[]', 1, '2025-01-03 02:17:38', '2025-01-03 02:17:38'),
(19, 'App\\Models\\Farmers', 64, '86c8bafa-6f24-4e5c-b290-9fc164be8479', 'default', 'WhatsApp Image 2025-01-03 at 10.15.20', 'WhatsApp-Image-2025-01-03-at-10.15.20.jpeg', 'image/jpeg', 'public', 'public', 185261, '[]', '[]', '[]', '[]', 1, '2025-01-03 02:19:54', '2025-01-03 02:19:54'),
(20, 'App\\Models\\Farmers', 65, '657ecea1-c39e-4b90-b175-fd3628ccc184', 'default', 'WhatsApp Image 2025-01-03 at 10.24.15', 'WhatsApp-Image-2025-01-03-at-10.24.15.jpeg', 'image/jpeg', 'public', 'public', 224535, '[]', '[]', '[]', '[]', 1, '2025-01-03 02:26:22', '2025-01-03 02:26:22'),
(21, 'App\\Models\\Farmers', 66, '112e369b-2f2f-45d8-adc5-6792322ab173', 'default', 'WhatsApp Image 2025-01-03 at 10.24.15', 'WhatsApp-Image-2025-01-03-at-10.24.15.jpeg', 'image/jpeg', 'public', 'public', 224535, '[]', '[]', '[]', '[]', 1, '2025-01-03 02:28:29', '2025-01-03 02:28:29'),
(22, 'App\\Models\\Farmers', 67, '31c53a7a-ba9d-4176-a745-7434a5c8d68d', 'default', 'WhatsApp Image 2025-01-03 at 10.24.15', 'WhatsApp-Image-2025-01-03-at-10.24.15.jpeg', 'image/jpeg', 'public', 'public', 224535, '[]', '[]', '[]', '[]', 1, '2025-01-03 02:30:33', '2025-01-03 02:30:33'),
(23, 'App\\Models\\Farmers', 68, '47c6dd86-f559-42ca-a9b1-2334bd64cd3e', 'default', 'WhatsApp Image 2025-01-03 at 10.24.15', 'WhatsApp-Image-2025-01-03-at-10.24.15.jpeg', 'image/jpeg', 'public', 'public', 224535, '[]', '[]', '[]', '[]', 1, '2025-01-03 02:33:53', '2025-01-03 02:33:53'),
(24, 'App\\Models\\Farmers', 69, '2b33be70-05a3-41fe-b6d2-afb21066a29b', 'default', 'WhatsApp Image 2025-01-03 at 10.34.47', 'WhatsApp-Image-2025-01-03-at-10.34.47.jpeg', 'image/jpeg', 'public', 'public', 247484, '[]', '[]', '[]', '[]', 1, '2025-01-03 02:37:02', '2025-01-03 02:37:02'),
(25, 'App\\Models\\Farmers', 70, 'ba5ee5d3-5207-4c4e-b2b5-3ae662f634bd', 'default', 'WhatsApp Image 2025-01-03 at 10.34.47', 'WhatsApp-Image-2025-01-03-at-10.34.47.jpeg', 'image/jpeg', 'public', 'public', 247484, '[]', '[]', '[]', '[]', 1, '2025-01-03 02:38:59', '2025-01-03 02:38:59'),
(26, 'App\\Models\\Farmers', 71, '5d0a910f-194b-4bcc-89e5-00faba5818c7', 'default', 'WhatsApp Image 2025-01-03 at 10.34.47', 'WhatsApp-Image-2025-01-03-at-10.34.47.jpeg', 'image/jpeg', 'public', 'public', 247484, '[]', '[]', '[]', '[]', 1, '2025-01-03 02:41:22', '2025-01-03 02:41:22'),
(27, 'App\\Models\\Farmers', 72, '62a65aea-8776-4eb6-913b-f4538c568862', 'default', 'WhatsApp Image 2025-01-03 at 10.34.47', 'WhatsApp-Image-2025-01-03-at-10.34.47.jpeg', 'image/jpeg', 'public', 'public', 247484, '[]', '[]', '[]', '[]', 1, '2025-01-03 02:43:43', '2025-01-03 02:43:43'),
(28, 'App\\Models\\Farmers', 73, '967f12da-6121-4489-a532-2523b9a4c942', 'default', 'WhatsApp Image 2025-01-03 at 10.34.47', 'WhatsApp-Image-2025-01-03-at-10.34.47.jpeg', 'image/jpeg', 'public', 'public', 247484, '[]', '[]', '[]', '[]', 1, '2025-01-03 02:45:29', '2025-01-03 02:45:29'),
(29, 'App\\Models\\Farmers', 74, 'ef9febe0-bc10-47d2-9a49-c8907c3cef87', 'default', 'WhatsApp Image 2025-01-03 at 10.49.57', 'WhatsApp-Image-2025-01-03-at-10.49.57.jpeg', 'image/jpeg', 'public', 'public', 192652, '[]', '[]', '[]', '[]', 1, '2025-01-03 02:51:06', '2025-01-03 02:51:06'),
(30, 'App\\Models\\Farmers', 75, 'edc59609-4257-42ea-928d-405808ffe27b', 'default', 'WhatsApp Image 2025-01-03 at 10.49.57', 'WhatsApp-Image-2025-01-03-at-10.49.57.jpeg', 'image/jpeg', 'public', 'public', 192652, '[]', '[]', '[]', '[]', 1, '2025-01-07 03:56:07', '2025-01-07 03:56:07'),
(31, 'App\\Models\\Farmers', 76, '4b34eb83-8e26-4837-a303-623dd07dacac', 'default', 'WhatsApp Image 2025-01-03 at 10.49.57', 'WhatsApp-Image-2025-01-03-at-10.49.57.jpeg', 'image/jpeg', 'public', 'public', 192652, '[]', '[]', '[]', '[]', 1, '2025-01-07 03:59:11', '2025-01-07 03:59:11'),
(32, 'App\\Models\\Farmers', 77, '32f1e2a1-a575-4398-b1bb-fe3868946ccc', 'default', 'WhatsApp Image 2025-01-07 at 12.03.05', 'WhatsApp-Image-2025-01-07-at-12.03.05.jpeg', 'image/jpeg', 'public', 'public', 430497, '[]', '[]', '[]', '[]', 1, '2025-01-07 04:04:59', '2025-01-07 04:04:59'),
(33, 'App\\Models\\Farmers', 81, 'ac06b3a1-9108-49be-96ca-ffcb3e82062c', 'default', 'WhatsApp Image 2025-01-07 at 12.03.05', 'WhatsApp-Image-2025-01-07-at-12.03.05.jpeg', 'image/jpeg', 'public', 'public', 430497, '[]', '[]', '[]', '[]', 1, '2025-01-07 04:19:11', '2025-01-07 04:19:11'),
(34, 'App\\Models\\Farmers', 82, 'b86466f2-45e2-43fa-a665-7bd23b8ed73c', 'default', 'WhatsApp Image 2025-01-07 at 12.03.05', 'WhatsApp-Image-2025-01-07-at-12.03.05.jpeg', 'image/jpeg', 'public', 'public', 430497, '[]', '[]', '[]', '[]', 1, '2025-01-07 04:23:54', '2025-01-07 04:23:54'),
(35, 'App\\Models\\Farmers', 85, 'd0b287c0-1b9d-4b30-a3bb-ac450512df9b', 'default', 'WhatsApp Image 2025-06-20 at 09.20.29', 'WhatsApp-Image-2025-06-20-at-09.20.29.jpeg', 'image/jpeg', 'public', 'public', 133257, '[]', '[]', '[]', '[]', 1, '2025-06-20 01:39:29', '2025-06-20 01:39:29'),
(36, 'App\\Models\\Farmers', 86, '9ec59be1-5111-45a8-9d40-391250a7caee', 'default', 'WhatsApp Image 2025-06-20 at 09.20.29', 'WhatsApp-Image-2025-06-20-at-09.20.29.jpeg', 'image/jpeg', 'public', 'public', 133257, '[]', '[]', '[]', '[]', 1, '2025-06-20 01:44:10', '2025-06-20 01:44:10'),
(37, 'App\\Models\\Farmers', 87, '465025f9-5ed3-4d6b-9cf0-86ec78849167', 'default', 'WhatsApp Image 2025-06-20 at 09.47.55', 'WhatsApp-Image-2025-06-20-at-09.47.55.jpeg', 'image/jpeg', 'public', 'public', 217588, '[]', '[]', '[]', '[]', 1, '2025-06-20 01:49:13', '2025-06-20 01:49:13'),
(38, 'App\\Models\\Farmers', 88, '1fca3e47-4b3f-44fe-afc9-e1570d20d820', 'default', 'WhatsApp Image 2025-06-20 at 09.47.55', 'WhatsApp-Image-2025-06-20-at-09.47.55.jpeg', 'image/jpeg', 'public', 'public', 217588, '[]', '[]', '[]', '[]', 1, '2025-06-20 01:51:07', '2025-06-20 01:51:07'),
(39, 'App\\Models\\Farmers', 90, '45fc2c26-ff14-4d1e-860d-1d84fcd29910', 'default', 'WhatsApp Image 2025-06-20 at 09.55.53 (1)', 'WhatsApp-Image-2025-06-20-at-09.55.53-(1).jpeg', 'image/jpeg', 'public', 'public', 265287, '[]', '[]', '[]', '[]', 1, '2025-06-20 02:00:01', '2025-06-20 02:00:01'),
(40, 'App\\Models\\Farmers', 92, '185e6338-21df-4709-9794-15fa3706357d', 'default', 'WhatsApp Image 2025-06-20 at 10.06.35', 'WhatsApp-Image-2025-06-20-at-10.06.35.jpeg', 'image/jpeg', 'public', 'public', 245503, '[]', '[]', '[]', '[]', 1, '2025-06-20 02:07:50', '2025-06-20 02:07:50'),
(41, 'App\\Models\\Farmers', 94, '7faae08b-eaa4-4258-8ed6-819c41d16c17', 'default', 'WhatsApp Image 2025-06-20 at 10.16.39', 'WhatsApp-Image-2025-06-20-at-10.16.39.jpeg', 'image/jpeg', 'public', 'public', 244887, '[]', '[]', '[]', '[]', 1, '2025-06-20 02:17:26', '2025-06-20 02:17:26'),
(42, 'App\\Models\\Farmers', 97, 'e9cd9efa-9fd6-4c7b-8df1-16662aedb7e1', 'default', 'WhatsApp Image 2025-06-20 at 10.24.12', 'WhatsApp-Image-2025-06-20-at-10.24.12.jpeg', 'image/jpeg', 'public', 'public', 275234, '[]', '[]', '[]', '[]', 1, '2025-06-20 02:27:03', '2025-06-20 02:27:03'),
(43, 'App\\Models\\Farmers', 97, '1c268477-8c1d-49e3-818c-309d617155f3', 'default', 'WhatsApp Image 2025-06-20 at 10.24.12', 'WhatsApp-Image-2025-06-20-at-10.24.12.jpeg', 'image/jpeg', 'public', 'public', 275234, '[]', '[]', '[]', '[]', 2, '2025-06-20 02:27:03', '2025-06-20 02:27:03'),
(44, 'App\\Models\\Farmers', 98, 'eb653e5d-dd64-405c-9038-38ce9c4c6bec', 'default', 'WhatsApp Image 2025-06-20 at 10.24.12', 'WhatsApp-Image-2025-06-20-at-10.24.12.jpeg', 'image/jpeg', 'public', 'public', 275234, '[]', '[]', '[]', '[]', 1, '2025-06-20 02:41:30', '2025-06-20 02:41:30'),
(45, 'App\\Models\\Farmers', 98, '82da612e-ee44-4b19-94ce-3935a8c87602', 'default', 'WhatsApp Image 2025-06-20 at 10.24.12', 'WhatsApp-Image-2025-06-20-at-10.24.12.jpeg', 'image/jpeg', 'public', 'public', 275234, '[]', '[]', '[]', '[]', 2, '2025-06-20 02:41:30', '2025-06-20 02:41:30'),
(46, 'App\\Models\\Farmers', 101, '9cdfc6bf-c471-446f-ac9e-ffeb49354040', 'default', 'WhatsApp Image 2025-06-20 at 10.51.22', 'WhatsApp-Image-2025-06-20-at-10.51.22.jpeg', 'image/jpeg', 'public', 'public', 266100, '[]', '[]', '[]', '[]', 1, '2025-06-20 02:52:06', '2025-06-20 02:52:06'),
(47, 'App\\Models\\Farmers', 101, 'f169eb58-057e-4c95-b2b1-9374bd3a1720', 'default', 'WhatsApp Image 2025-06-20 at 10.51.22', 'WhatsApp-Image-2025-06-20-at-10.51.22.jpeg', 'image/jpeg', 'public', 'public', 266100, '[]', '[]', '[]', '[]', 2, '2025-06-20 02:52:06', '2025-06-20 02:52:06'),
(48, 'App\\Models\\Farmers', 102, '048327a4-9e1b-4bc4-8c6d-32d6dca2c6ba', 'default', 'WhatsApp Image 2025-06-20 at 10.51.22', 'WhatsApp-Image-2025-06-20-at-10.51.22.jpeg', 'image/jpeg', 'public', 'public', 266100, '[]', '[]', '[]', '[]', 1, '2025-06-20 02:54:33', '2025-06-20 02:54:33'),
(49, 'App\\Models\\Farmers', 102, '895cd505-e52b-43b9-83ee-699bc325e86c', 'default', 'WhatsApp Image 2025-06-20 at 10.51.22', 'WhatsApp-Image-2025-06-20-at-10.51.22.jpeg', 'image/jpeg', 'public', 'public', 266100, '[]', '[]', '[]', '[]', 2, '2025-06-20 02:54:33', '2025-06-20 02:54:33'),
(50, 'App\\Models\\Farmers', 103, '94b740db-698d-4eb9-8482-5f1e93672980', 'default', 'WhatsApp Image 2025-06-20 at 10.51.22', 'WhatsApp-Image-2025-06-20-at-10.51.22.jpeg', 'image/jpeg', 'public', 'public', 266100, '[]', '[]', '[]', '[]', 1, '2025-06-20 02:56:41', '2025-06-20 02:56:41'),
(51, 'App\\Models\\Farmers', 103, '759ac7f4-a1e2-48f9-9816-53e1a6a34e85', 'default', 'WhatsApp Image 2025-06-20 at 10.51.22', 'WhatsApp-Image-2025-06-20-at-10.51.22.jpeg', 'image/jpeg', 'public', 'public', 266100, '[]', '[]', '[]', '[]', 2, '2025-06-20 02:56:41', '2025-06-20 02:56:41'),
(52, 'App\\Models\\Farmers', 104, '00e5863f-90c2-4f33-b1c6-59636426ad7f', 'default', 'WhatsApp Image 2025-06-20 at 10.51.22', 'WhatsApp-Image-2025-06-20-at-10.51.22.jpeg', 'image/jpeg', 'public', 'public', 266100, '[]', '[]', '[]', '[]', 1, '2025-06-20 02:58:49', '2025-06-20 02:58:49'),
(53, 'App\\Models\\Farmers', 104, 'e6e15dbe-8b34-495f-80b4-1dd29dcf7a0d', 'default', 'WhatsApp Image 2025-06-20 at 10.51.22', 'WhatsApp-Image-2025-06-20-at-10.51.22.jpeg', 'image/jpeg', 'public', 'public', 266100, '[]', '[]', '[]', '[]', 2, '2025-06-20 02:58:49', '2025-06-20 02:58:49'),
(54, 'App\\Models\\Farmers', 105, '6f852753-e964-49bd-9ad8-d7bb3d5c77f2', 'default', 'WhatsApp Image 2025-06-20 at 10.51.22', 'WhatsApp-Image-2025-06-20-at-10.51.22.jpeg', 'image/jpeg', 'public', 'public', 266100, '[]', '[]', '[]', '[]', 1, '2025-06-24 04:52:01', '2025-06-24 04:52:01'),
(55, 'App\\Models\\Farmers', 106, 'c2572549-0e4e-4e47-8aeb-d179c205c5dc', 'default', 'WhatsApp Image 2025-06-20 at 10.51.22', 'WhatsApp-Image-2025-06-20-at-10.51.22.jpeg', 'image/jpeg', 'public', 'public', 266100, '[]', '[]', '[]', '[]', 1, '2025-06-24 04:55:35', '2025-06-24 04:55:35'),
(56, 'App\\Models\\Farmers', 108, 'dd0e7e3f-5304-4c71-a84d-6ea52d1811b1', 'default', 'WhatsApp Image 2025-06-24 at 13.13.44', 'WhatsApp-Image-2025-06-24-at-13.13.44.jpeg', 'image/jpeg', 'public', 'public', 278528, '[]', '[]', '[]', '[]', 1, '2025-06-24 05:15:33', '2025-06-24 05:15:33'),
(57, 'App\\Models\\Farmers', 109, 'da7b41e9-6368-48d0-91b6-825cde861407', 'default', 'WhatsApp Image 2025-06-24 at 13.17.16', 'WhatsApp-Image-2025-06-24-at-13.17.16.jpeg', 'image/jpeg', 'public', 'public', 255007, '[]', '[]', '[]', '[]', 1, '2025-06-24 05:20:46', '2025-06-24 05:20:46'),
(58, 'App\\Models\\Farmers', 110, '2f9728a4-8bae-46e8-a70d-7e58b0fa8370', 'default', 'WhatsApp Image 2025-06-24 at 13.17.16', 'WhatsApp-Image-2025-06-24-at-13.17.16.jpeg', 'image/jpeg', 'public', 'public', 255007, '[]', '[]', '[]', '[]', 1, '2025-06-24 05:25:42', '2025-06-24 05:25:42'),
(59, 'App\\Models\\Farmers', 110, '4881ce8f-8833-49b4-bd50-519af1b92099', 'default', 'WhatsApp Image 2025-06-24 at 13.17.16', 'WhatsApp-Image-2025-06-24-at-13.17.16.jpeg', 'image/jpeg', 'public', 'public', 255007, '[]', '[]', '[]', '[]', 2, '2025-06-24 05:25:42', '2025-06-24 05:25:42'),
(60, 'App\\Models\\Farmers', 111, '2dae3f32-d4b8-415f-b72b-260b20d8f7f4', 'default', 'WhatsApp Image 2025-06-24 at 13.26.30', 'WhatsApp-Image-2025-06-24-at-13.26.30.jpeg', 'image/jpeg', 'public', 'public', 220887, '[]', '[]', '[]', '[]', 1, '2025-06-24 05:32:14', '2025-06-24 05:32:14'),
(61, 'App\\Models\\Farmers', 112, 'ffa74ca0-b3a6-4f37-bf33-4c8ff139d374', 'default', 'WhatsApp Image 2025-06-24 at 13.33.29', 'WhatsApp-Image-2025-06-24-at-13.33.29.jpeg', 'image/jpeg', 'public', 'public', 236857, '[]', '[]', '[]', '[]', 1, '2025-06-24 05:36:15', '2025-06-24 05:36:15'),
(62, 'App\\Models\\Farmers', 114, 'e02fff78-be4e-4ab9-84a7-2fce37eb0d19', 'default', 'WhatsApp Image 2025-07-03 at 11.26.50', 'WhatsApp-Image-2025-07-03-at-11.26.50.jpeg', 'image/jpeg', 'public', 'public', 409432, '[]', '[]', '[]', '[]', 1, '2025-07-03 03:39:46', '2025-07-03 03:39:46'),
(63, 'App\\Models\\Farmers', 114, 'df6710b1-293a-4e44-923d-3816247eb1e6', 'default', 'WhatsApp Image 2025-07-03 at 11.26.50', 'WhatsApp-Image-2025-07-03-at-11.26.50.jpeg', 'image/jpeg', 'public', 'public', 409432, '[]', '[]', '[]', '[]', 2, '2025-07-03 03:39:47', '2025-07-03 03:39:47'),
(64, 'App\\Models\\Farmers', 115, 'efdae8ae-3e41-4d0d-baf9-b60fae85ea29', 'default', 'WhatsApp Image 2025-07-03 at 11.26.50', 'WhatsApp-Image-2025-07-03-at-11.26.50.jpeg', 'image/jpeg', 'public', 'public', 409432, '[]', '[]', '[]', '[]', 1, '2025-07-03 03:42:55', '2025-07-03 03:42:55'),
(65, 'App\\Models\\Farmers', 115, 'd5c43c6a-e2ef-4cee-9d97-d211dd0bcf44', 'default', 'WhatsApp Image 2025-07-03 at 11.26.50', 'WhatsApp-Image-2025-07-03-at-11.26.50.jpeg', 'image/jpeg', 'public', 'public', 409432, '[]', '[]', '[]', '[]', 2, '2025-07-03 03:42:55', '2025-07-03 03:42:55'),
(66, 'App\\Models\\Farmers', 116, '7f35a763-a76c-40cb-aaa2-2ee3edfc45f5', 'default', 'WhatsApp Image 2025-07-03 at 11.26.50', 'WhatsApp-Image-2025-07-03-at-11.26.50.jpeg', 'image/jpeg', 'public', 'public', 409432, '[]', '[]', '[]', '[]', 1, '2025-07-03 03:50:33', '2025-07-03 03:50:33'),
(67, 'App\\Models\\Farmers', 116, 'f6b4deaf-e321-4009-b099-328ac87234b7', 'default', 'WhatsApp Image 2025-07-03 at 11.26.50', 'WhatsApp-Image-2025-07-03-at-11.26.50.jpeg', 'image/jpeg', 'public', 'public', 409432, '[]', '[]', '[]', '[]', 2, '2025-07-03 03:50:33', '2025-07-03 03:50:33'),
(68, 'App\\Models\\Farmers', 117, '7f3ca977-705b-462e-aa71-2964bcc865b5', 'default', 'WhatsApp Image 2025-07-03 at 11.26.50', 'WhatsApp-Image-2025-07-03-at-11.26.50.jpeg', 'image/jpeg', 'public', 'public', 409432, '[]', '[]', '[]', '[]', 1, '2025-07-03 03:56:10', '2025-07-03 03:56:10'),
(69, 'App\\Models\\Farmers', 117, '893217b8-61a1-4417-af0d-47b8b8d30807', 'default', 'WhatsApp Image 2025-07-03 at 11.26.50', 'WhatsApp-Image-2025-07-03-at-11.26.50.jpeg', 'image/jpeg', 'public', 'public', 409432, '[]', '[]', '[]', '[]', 2, '2025-07-03 03:56:11', '2025-07-03 03:56:11'),
(70, 'App\\Models\\Farmers', 118, '63093756-8fa2-403d-a19d-52be4449e2b7', 'default', 'WhatsApp Image 2025-07-03 at 11.26.50', 'WhatsApp-Image-2025-07-03-at-11.26.50.jpeg', 'image/jpeg', 'public', 'public', 409432, '[]', '[]', '[]', '[]', 1, '2025-07-03 04:01:06', '2025-07-03 04:01:06'),
(71, 'App\\Models\\Farmers', 118, 'd651eb1c-4851-47b3-b9c6-bbafc23d66f4', 'default', 'WhatsApp Image 2025-07-03 at 11.26.50', 'WhatsApp-Image-2025-07-03-at-11.26.50.jpeg', 'image/jpeg', 'public', 'public', 409432, '[]', '[]', '[]', '[]', 2, '2025-07-03 04:01:06', '2025-07-03 04:01:06'),
(72, 'App\\Models\\Farmers', 120, 'ee5740cf-0f33-4892-a537-7a738df07245', 'default', 'WhatsApp Image 2025-07-03 at 11.26.50', 'WhatsApp-Image-2025-07-03-at-11.26.50.jpeg', 'image/jpeg', 'public', 'public', 409432, '[]', '[]', '[]', '[]', 1, '2025-07-09 04:45:22', '2025-07-09 04:45:22'),
(73, 'App\\Models\\Farmers', 120, '2bfff52f-f7dd-4ec0-9346-6bde3456553b', 'default', 'WhatsApp Image 2025-07-03 at 11.26.50', 'WhatsApp-Image-2025-07-03-at-11.26.50.jpeg', 'image/jpeg', 'public', 'public', 409432, '[]', '[]', '[]', '[]', 2, '2025-07-09 04:45:22', '2025-07-09 04:45:22'),
(74, 'App\\Models\\Farmers', 121, '74264fd5-f4d9-4287-99f7-4f27e9ac3db9', 'default', 'WhatsApp Image 2025-07-03 at 11.26.50', 'WhatsApp-Image-2025-07-03-at-11.26.50.jpeg', 'image/jpeg', 'public', 'public', 409432, '[]', '[]', '[]', '[]', 1, '2025-07-09 04:49:07', '2025-07-09 04:49:07'),
(75, 'App\\Models\\Farmers', 123, '2c750162-ca4c-479b-9e89-0f1842ed8a0a', 'default', 'WhatsApp Image 2025-07-03 at 11.26.50', 'WhatsApp-Image-2025-07-03-at-11.26.50.jpeg', 'image/jpeg', 'public', 'public', 409432, '[]', '[]', '[]', '[]', 1, '2025-07-09 04:54:30', '2025-07-09 04:54:30'),
(76, 'App\\Models\\Farmers', 124, '42df8272-177e-4b59-9f0b-c8d118051a62', 'default', 'WhatsApp Image 2025-07-03 at 11.26.50', 'WhatsApp-Image-2025-07-03-at-11.26.50.jpeg', 'image/jpeg', 'public', 'public', 409432, '[]', '[]', '[]', '[]', 1, '2025-07-09 04:58:25', '2025-07-09 04:58:25'),
(77, 'App\\Models\\Farmers', 125, '98e5cba2-6eb8-49c8-93d9-aa409b41c2a1', 'default', 'WhatsApp Image 2025-07-03 at 11.26.50', 'WhatsApp-Image-2025-07-03-at-11.26.50.jpeg', 'image/jpeg', 'public', 'public', 409432, '[]', '[]', '[]', '[]', 1, '2025-07-09 05:01:49', '2025-07-09 05:01:49'),
(78, 'App\\Models\\Farmers', 127, '18a65de7-cad3-464e-9587-477db853a5c1', 'default', 'WhatsApp Image 2025-07-03 at 11.26.50', 'WhatsApp-Image-2025-07-03-at-11.26.50.jpeg', 'image/jpeg', 'public', 'public', 409432, '[]', '[]', '[]', '[]', 1, '2025-07-09 05:09:03', '2025-07-09 05:09:03'),
(79, 'App\\Models\\Farmers', 127, 'c0073d20-87f6-4286-abce-762fdc06a231', 'default', 'WhatsApp Image 2025-07-03 at 11.26.50', 'WhatsApp-Image-2025-07-03-at-11.26.50.jpeg', 'image/jpeg', 'public', 'public', 409432, '[]', '[]', '[]', '[]', 2, '2025-07-09 05:09:03', '2025-07-09 05:09:03'),
(80, 'App\\Models\\Farmers', 128, '71dbe74a-a3c5-4a67-bd0c-44fd4df13d27', 'default', 'WhatsApp Image 2025-07-03 at 11.26.50', 'WhatsApp-Image-2025-07-03-at-11.26.50.jpeg', 'image/jpeg', 'public', 'public', 409432, '[]', '[]', '[]', '[]', 1, '2025-07-09 05:12:20', '2025-07-09 05:12:20'),
(81, 'App\\Models\\Farmers', 128, '77ebf818-891d-47c0-a795-7232384bf0ec', 'default', 'WhatsApp Image 2025-07-03 at 11.26.50', 'WhatsApp-Image-2025-07-03-at-11.26.50.jpeg', 'image/jpeg', 'public', 'public', 409432, '[]', '[]', '[]', '[]', 2, '2025-07-09 05:12:20', '2025-07-09 05:12:20'),
(82, 'App\\Models\\Farmers', 129, '4f0b7338-0484-4155-8158-0d938ec86bfc', 'default', 'WhatsApp Image 2025-07-03 at 11.26.50', 'WhatsApp-Image-2025-07-03-at-11.26.50.jpeg', 'image/jpeg', 'public', 'public', 409432, '[]', '[]', '[]', '[]', 1, '2025-07-09 05:15:24', '2025-07-09 05:15:24'),
(83, 'App\\Models\\Farmers', 129, '079750c8-a0f2-4ef4-b562-b3d819bf3a22', 'default', 'WhatsApp Image 2025-07-03 at 11.26.50', 'WhatsApp-Image-2025-07-03-at-11.26.50.jpeg', 'image/jpeg', 'public', 'public', 409432, '[]', '[]', '[]', '[]', 2, '2025-07-09 05:15:24', '2025-07-09 05:15:24'),
(84, 'App\\Models\\Farmers', 130, '01317c12-7938-4322-b8b7-823c4f192716', 'default', 'WhatsApp Image 2025-07-03 at 11.26.50', 'WhatsApp-Image-2025-07-03-at-11.26.50.jpeg', 'image/jpeg', 'public', 'public', 409432, '[]', '[]', '[]', '[]', 1, '2025-07-09 05:20:56', '2025-07-09 05:20:56'),
(85, 'App\\Models\\Farmers', 130, '4e9eb660-948d-4b88-bcc2-afb0d9887f36', 'default', 'WhatsApp Image 2025-07-03 at 11.26.50', 'WhatsApp-Image-2025-07-03-at-11.26.50.jpeg', 'image/jpeg', 'public', 'public', 409432, '[]', '[]', '[]', '[]', 2, '2025-07-09 05:20:56', '2025-07-09 05:20:56');

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '2014_10_12_000000_create_users_table', 1),
(2, '2014_10_12_100000_create_password_reset_tokens_table', 1),
(3, '2019_12_14_000001_create_personal_access_tokens_table', 1),
(4, '2024_03_16_011232_create_permission_tables', 1),
(5, '2024_04_08_074206_create_media_table', 1),
(6, '2024_11_06_164438_create_farmer_group', 1),
(7, '2024_11_06_164525_create_grant_aid', 1),
(8, '2024_11_06_164642_create_farmers', 1),
(10, '2024_11_06_172050_create_farmers_grant_aid', 2),
(11, '2024_12_26_213812_add_agelevel_educationlevel_livelihood_totalpopulation_gender_ethcnic_to_farmers_table', 3);

-- --------------------------------------------------------

--
-- Table structure for table `model_has_permissions`
--

CREATE TABLE `model_has_permissions` (
  `permission_id` bigint(20) UNSIGNED NOT NULL,
  `model_type` varchar(255) NOT NULL,
  `model_id` bigint(20) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `model_has_roles`
--

CREATE TABLE `model_has_roles` (
  `role_id` bigint(20) UNSIGNED NOT NULL,
  `model_type` varchar(255) NOT NULL,
  `model_id` bigint(20) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `model_has_roles`
--

INSERT INTO `model_has_roles` (`role_id`, `model_type`, `model_id`) VALUES
(1, 'App\\Models\\User', 1),
(2, 'App\\Models\\User', 2),
(2, 'App\\Models\\User', 3),
(2, 'App\\Models\\User', 4),
(2, 'App\\Models\\User', 5),
(2, 'App\\Models\\User', 6),
(2, 'App\\Models\\User', 7),
(2, 'App\\Models\\User', 8),
(2, 'App\\Models\\User', 9),
(2, 'App\\Models\\User', 10),
(2, 'App\\Models\\User', 11),
(2, 'App\\Models\\User', 12),
(2, 'App\\Models\\User', 13),
(2, 'App\\Models\\User', 14),
(2, 'App\\Models\\User', 15),
(2, 'App\\Models\\User', 16),
(2, 'App\\Models\\User', 17),
(2, 'App\\Models\\User', 18),
(2, 'App\\Models\\User', 19),
(2, 'App\\Models\\User', 20),
(2, 'App\\Models\\User', 21);

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `permissions`
--

CREATE TABLE `permissions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `guard_name` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `personal_access_tokens`
--

CREATE TABLE `personal_access_tokens` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tokenable_type` varchar(255) NOT NULL,
  `tokenable_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `token` varchar(64) NOT NULL,
  `abilities` text DEFAULT NULL,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `roles`
--

CREATE TABLE `roles` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `guard_name` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `roles`
--

INSERT INTO `roles` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES
(1, 'admin', 'web', '2024-11-24 03:33:03', '2024-11-24 03:33:03'),
(2, 'employee', 'web', '2024-11-24 03:33:03', '2024-11-24 03:33:03');

-- --------------------------------------------------------

--
-- Table structure for table `role_has_permissions`
--

CREATE TABLE `role_has_permissions` (
  `permission_id` bigint(20) UNSIGNED NOT NULL,
  `role_id` bigint(20) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone_number` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `phone_number`, `email_verified_at`, `password`, `remember_token`, `deleted_at`, `created_at`, `updated_at`) VALUES
(1, 'admin', 'admin@admin.com', '228.262.7899', '2024-11-24 03:33:03', '$2y$12$M1wqXx8hU.TBlYSXbtFooev6I587WhhlwX61nVmMFkMSTLbpO/nIe', '7E3SiNWjKkVMZ3g7nblke6n1tBSN1JulZDZaoNLQOLMnVseK43iK139JPJkT', NULL, '2024-11-24 03:33:04', '2026-04-02 13:31:16');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `farmers`
--
ALTER TABLE `farmers`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `farmers_name_unique` (`name`),
  ADD UNIQUE KEY `farmers_uuid_unique` (`uuid`);

--
-- Indexes for table `farmers_grant_aids`
--
ALTER TABLE `farmers_grant_aids`
  ADD PRIMARY KEY (`id`),
  ADD KEY `farmer_grant_aid_farmer_id` (`farmer`),
  ADD KEY `farmer_grant_aid_grant_aids_id` (`grant_aid`);

--
-- Indexes for table `farmer_groups`
--
ALTER TABLE `farmer_groups`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `farmer_groups_name_unique` (`name`);

--
-- Indexes for table `grant_aids`
--
ALTER TABLE `grant_aids`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `media`
--
ALTER TABLE `media`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `media_uuid_unique` (`uuid`),
  ADD KEY `media_model_type_model_id_index` (`model_type`,`model_id`),
  ADD KEY `media_order_column_index` (`order_column`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `model_has_permissions`
--
ALTER TABLE `model_has_permissions`
  ADD PRIMARY KEY (`permission_id`,`model_id`,`model_type`),
  ADD KEY `model_has_permissions_model_id_model_type_index` (`model_id`,`model_type`);

--
-- Indexes for table `model_has_roles`
--
ALTER TABLE `model_has_roles`
  ADD PRIMARY KEY (`role_id`,`model_id`,`model_type`),
  ADD KEY `model_has_roles_model_id_model_type_index` (`model_id`,`model_type`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `permissions`
--
ALTER TABLE `permissions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `permissions_name_guard_name_unique` (`name`,`guard_name`);

--
-- Indexes for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`);

--
-- Indexes for table `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `roles_name_guard_name_unique` (`name`,`guard_name`);

--
-- Indexes for table `role_has_permissions`
--
ALTER TABLE `role_has_permissions`
  ADD PRIMARY KEY (`permission_id`,`role_id`),
  ADD KEY `role_has_permissions_role_id_foreign` (`role_id`);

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
-- AUTO_INCREMENT for table `farmers`
--
ALTER TABLE `farmers`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=131;

--
-- AUTO_INCREMENT for table `farmers_grant_aids`
--
ALTER TABLE `farmers_grant_aids`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `farmer_groups`
--
ALTER TABLE `farmer_groups`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `grant_aids`
--
ALTER TABLE `grant_aids`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `media`
--
ALTER TABLE `media`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=86;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `permissions`
--
ALTER TABLE `permissions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `roles`
--
ALTER TABLE `roles`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `farmers_grant_aids`
--
ALTER TABLE `farmers_grant_aids`
  ADD CONSTRAINT `farmer_grant_aid_farmer_id` FOREIGN KEY (`farmer`) REFERENCES `farmers` (`id`),
  ADD CONSTRAINT `farmer_grant_aid_grant_aids_id` FOREIGN KEY (`grant_aid`) REFERENCES `grant_aids` (`id`);

--
-- Constraints for table `model_has_permissions`
--
ALTER TABLE `model_has_permissions`
  ADD CONSTRAINT `model_has_permissions_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `model_has_roles`
--
ALTER TABLE `model_has_roles`
  ADD CONSTRAINT `model_has_roles_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `role_has_permissions`
--
ALTER TABLE `role_has_permissions`
  ADD CONSTRAINT `role_has_permissions_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `role_has_permissions_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
