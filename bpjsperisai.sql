-- Adminer 4.8.1 MySQL 8.0.32 dump

SET NAMES utf8;
SET time_zone = '+00:00';
SET foreign_key_checks = 0;
SET sql_mode = 'NO_AUTO_VALUE_ON_ZERO';

SET NAMES utf8mb4;

DROP TABLE IF EXISTS `jenis_perisai`;
CREATE TABLE `jenis_perisai` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nama` varchar(255) DEFAULT NULL,
  `created_at` int DEFAULT NULL,
  `updated_at` int DEFAULT NULL,
  `deleted_at` int DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `jenis_perisai` (`id`, `nama`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1,	'Pasar',	NULL,	NULL,	NULL),
(2,	'Desa/Lurah',	NULL,	NULL,	NULL);

DROP TABLE IF EXISTS `kantor_cabang`;
CREATE TABLE `kantor_cabang` (
  `id` int NOT NULL AUTO_INCREMENT,
  `kode_kanwil` varchar(255) DEFAULT NULL,
  `kode` varchar(255) DEFAULT NULL,
  `nama` varchar(255) DEFAULT NULL,
  `created_at` int DEFAULT NULL,
  `updated_at` int DEFAULT NULL,
  `deleted_at` int DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `kantor_cabang` (`id`, `kode_kanwil`, `kode`, `nama`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1,	'906-KANWIL JATIM',	'N27',	'PONOROGO SOEKARNO HATTA',	NULL,	NULL,	NULL);

DROP TABLE IF EXISTS `kantor_perisai`;
CREATE TABLE `kantor_perisai` (
  `id` int NOT NULL AUTO_INCREMENT,
  `kode` varchar(255) DEFAULT NULL,
  `nama` varchar(255) DEFAULT NULL,
  `kantor_cabang_id` int DEFAULT NULL,
  `created_at` int DEFAULT NULL,
  `updated_at` int DEFAULT NULL,
  `deleted_at` int DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `kantor_cabang_id` (`kantor_cabang_id`),
  CONSTRAINT `kantor_perisai_ibfk_1` FOREIGN KEY (`kantor_cabang_id`) REFERENCES `kantor_cabang` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `kantor_perisai` (`id`, `kode`, `nama`, `kantor_cabang_id`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1,	'KN27213130',	'FK BPD KABUPATEN PONOROGO',	NULL,	NULL,	1679976993,	NULL),
(2,	'KN27217140',	'FLORIST FAMILY DEMAR',	1,	1680150526,	1680150526,	NULL);

DROP TABLE IF EXISTS `periode`;
CREATE TABLE `periode` (
  `id` int NOT NULL AUTO_INCREMENT,
  `tgl_awal` date DEFAULT NULL,
  `tgl_akhir` date DEFAULT NULL,
  `is_active` int DEFAULT NULL,
  `created_at` int DEFAULT NULL,
  `updated_at` int DEFAULT NULL,
  `deleted_at` int DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `periode` (`id`, `tgl_awal`, `tgl_akhir`, `is_active`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1,	'2023-03-01',	'2023-03-15',	1,	1680145974,	1680398072,	NULL),
(2,	'2023-03-16',	'2023-03-31',	1,	1680146038,	1680151329,	NULL);

DROP TABLE IF EXISTS `perisai`;
CREATE TABLE `perisai` (
  `id` int NOT NULL AUTO_INCREMENT,
  `kode` varchar(255) DEFAULT NULL,
  `nama` varchar(255) DEFAULT NULL,
  `jenis_perisai_id` int DEFAULT NULL,
  `kantor_perisai_id` int DEFAULT NULL,
  `is_active` int DEFAULT NULL,
  `created_at` int DEFAULT NULL,
  `updated_at` int DEFAULT NULL,
  `deleted_at` int DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `jenis_perisai` (`jenis_perisai_id`),
  KEY `kantor_perisai_id` (`kantor_perisai_id`),
  CONSTRAINT `perisai_ibfk_2` FOREIGN KEY (`kantor_perisai_id`) REFERENCES `kantor_perisai` (`id`),
  CONSTRAINT `perisai_ibfk_3` FOREIGN KEY (`jenis_perisai_id`) REFERENCES `jenis_perisai` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `perisai` (`id`, `kode`, `nama`, `jenis_perisai_id`, `kantor_perisai_id`, `is_active`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1,	'AN27210003',	'ARIF SUBIANTORO',	2,	1,	1,	1680142047,	1680829843,	NULL),
(2,	'AN27210010',	'ENDAH NEFO MAKARYANI',	2,	2,	1,	1680150562,	1680828589,	NULL);

DROP TABLE IF EXISTS `t_akuisisi`;
CREATE TABLE `t_akuisisi` (
  `id` int NOT NULL AUTO_INCREMENT,
  `perisai_id` int DEFAULT NULL,
  `periode_id` int DEFAULT NULL,
  `total` float DEFAULT NULL,
  `created_at` int DEFAULT NULL,
  `updated_at` int DEFAULT NULL,
  `deleted_at` int DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `perisai_id` (`perisai_id`),
  KEY `periode_id` (`periode_id`),
  CONSTRAINT `t_akuisisi_ibfk_1` FOREIGN KEY (`perisai_id`) REFERENCES `perisai` (`id`),
  CONSTRAINT `t_akuisisi_ibfk_2` FOREIGN KEY (`periode_id`) REFERENCES `periode` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `t_akuisisi` (`id`, `perisai_id`, `periode_id`, `total`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1,	1,	2,	3,	1680829946,	1680829986,	NULL),
(2,	2,	2,	5,	1680829946,	1680829946,	NULL),
(3,	1,	1,	10,	1681611337,	1681611337,	NULL),
(4,	2,	1,	30,	1681611337,	1681611337,	NULL);

DROP TABLE IF EXISTS `t_insentif`;
CREATE TABLE `t_insentif` (
  `id` int NOT NULL AUTO_INCREMENT,
  `perisai_id` int DEFAULT NULL,
  `periode_id` int DEFAULT NULL,
  `total` float DEFAULT NULL,
  `created_at` int DEFAULT NULL,
  `updated_at` int DEFAULT NULL,
  `deleted_at` int DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `perisai_id` (`perisai_id`),
  KEY `periode_id` (`periode_id`),
  CONSTRAINT `t_insentif_ibfk_1` FOREIGN KEY (`perisai_id`) REFERENCES `perisai` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `t_insentif_ibfk_2` FOREIGN KEY (`periode_id`) REFERENCES `periode` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `t_insentif` (`id`, `perisai_id`, `periode_id`, `total`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1,	1,	2,	100000,	1681567134,	1681605861,	NULL),
(2,	2,	2,	20000,	1681567134,	1681605861,	NULL);

DROP TABLE IF EXISTS `t_iuran`;
CREATE TABLE `t_iuran` (
  `id` int NOT NULL AUTO_INCREMENT,
  `perisai_id` int DEFAULT NULL,
  `periode_id` int DEFAULT NULL,
  `total` float DEFAULT NULL,
  `created_at` int DEFAULT NULL,
  `updated_at` int DEFAULT NULL,
  `deleted_at` int DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `perisai_id` (`perisai_id`),
  KEY `periode_id` (`periode_id`),
  CONSTRAINT `t_iuran_ibfk_1` FOREIGN KEY (`perisai_id`) REFERENCES `perisai` (`id`),
  CONSTRAINT `t_iuran_ibfk_2` FOREIGN KEY (`periode_id`) REFERENCES `periode` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 ;

INSERT INTO `t_iuran` (`id`, `perisai_id`, `periode_id`, `total`, `created_at`, `updated_at`, `deleted_at`) VALUES
(3,	1,	2,	102000,	1680406098,	1680408386,	NULL),
(4,	2,	2,	98000,	1680406098,	1680408386,	NULL),
(11,	1,	1,	400000,	1680407621,	1680407621,	NULL);

DROP TABLE IF EXISTS `user_group`;
CREATE TABLE `user_group` (
  `id` int NOT NULL AUTO_INCREMENT,
  `privilege` varchar(255) DEFAULT NULL,
  `created_at` int DEFAULT NULL,
  `updated_at` int DEFAULT NULL,
  `deleted_at` int DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 ;

INSERT INTO `user_group` (`id`, `privilege`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1,	'administrator',	NULL,	NULL,	NULL),
(2,	'user',	NULL,	NULL,	NULL);

DROP TABLE IF EXISTS `users`;
CREATE TABLE `users` (
  `id` int NOT NULL AUTO_INCREMENT,
  `username` varchar(255) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `user_group_id` int DEFAULT NULL,
  `img` varchar(255) DEFAULT NULL,
  `created_at` int DEFAULT NULL,
  `updated_at` int DEFAULT NULL,
  `deleted_at` int DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `user_group_id` (`user_group_id`),
  CONSTRAINT `users_ibfk_1` FOREIGN KEY (`user_group_id`) REFERENCES `user_group` (`id`) ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 ;

INSERT INTO `users` (`id`, `username`, `password`, `user_group_id`, `img`, `created_at`, `updated_at`, `deleted_at`) VALUES
(2,	'user',	'blhZdXpEbkFyaUxMaXQ3TEpvSnl1QT09',	2,	NULL,	NULL,	1680916379,	NULL),
(3,	'admin',	'ZDZuM211N2hOWUc3aUpUblNYaEdwQT09',	1,	NULL,	1680916131,	1680916391,	NULL);

-- 2023-04-19 21:19:29
