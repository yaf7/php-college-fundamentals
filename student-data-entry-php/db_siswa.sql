/*
SQLyog Community v13.3.0 (64 bit)
MySQL - 10.4.32-MariaDB : Database - db_siswa
*********************************************************************
*/

/*!40101 SET NAMES utf8 */;

/*!40101 SET SQL_MODE=''*/;

/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;
CREATE DATABASE /*!32312 IF NOT EXISTS*/`db_siswa` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci */;

USE `db_siswa`;

/*Table structure for table `kecamatan` */

DROP TABLE IF EXISTS `kecamatan`;

CREATE TABLE `kecamatan` (
  `id_kecamatan` int(11) NOT NULL,
  `id_kota` int(11) DEFAULT NULL,
  `nama_kecamatan` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`id_kecamatan`),
  KEY `id_kota` (`id_kota`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

/*Data for the table `kecamatan` */

insert  into `kecamatan`(`id_kecamatan`,`id_kota`,`nama_kecamatan`) values 
(1,1,'Mojoroto'),
(2,1,'Pesantren'),
(3,1,'Kota'),
(4,2,'Peterongan'),
(5,2,'Diwek'),
(6,2,'Jombang');

/*Table structure for table `kelurahan` */

DROP TABLE IF EXISTS `kelurahan`;

CREATE TABLE `kelurahan` (
  `id_kelurahan` int(11) NOT NULL,
  `id_kecamatan` int(11) DEFAULT NULL,
  `nama_kelurahan` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`id_kelurahan`),
  KEY `id_kecamatan` (`id_kecamatan`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

/*Data for the table `kelurahan` */

insert  into `kelurahan`(`id_kelurahan`,`id_kecamatan`,`nama_kelurahan`) values 
(1,1,'Tamanan'),
(2,1,'Pojok'),
(3,2,'Betet'),
(4,2,'Ketami'),
(5,3,'Banjaran'),
(6,3,'Kampung Dalem'),
(7,4,'Mancar'),
(8,4,'Keplaksari'),
(9,5,'Diwek'),
(10,5,'Ceweng'),
(11,6,'Kepatihan'),
(12,6,'Sengon');

/*Table structure for table `kota` */

DROP TABLE IF EXISTS `kota`;

CREATE TABLE `kota` (
  `id_kota` int(11) NOT NULL,
  `nama_kota` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`id_kota`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

/*Data for the table `kota` */

insert  into `kota`(`id_kota`,`nama_kota`) values 
(1,'Kediri'),
(2,'Jombang');

/*Table structure for table `siswa` */

DROP TABLE IF EXISTS `siswa`;

CREATE TABLE `siswa` (
  `id_siswa` int(11) NOT NULL AUTO_INCREMENT,
  `kode_siswa` varchar(50) DEFAULT NULL,
  `nama_siswa` varchar(100) DEFAULT NULL,
  `alamat` text DEFAULT NULL,
  `id_kelurahan` int(11) DEFAULT NULL,
  `id_kota` int(11) NOT NULL,
  `id_kecamatan` int(11) NOT NULL,
  PRIMARY KEY (`id_siswa`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

/*Data for the table `siswa` */

insert  into `siswa`(`id_siswa`,`kode_siswa`,`nama_siswa`,`alamat`,`id_kelurahan`,`id_kota`,`id_kecamatan`) values 
(6,'12345678','Deyafa Arsetya','KEDIRI',4,1,2);

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;
