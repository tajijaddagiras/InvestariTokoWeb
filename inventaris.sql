-- Database Export for Hosting
-- Database: u992742847_inventaris_toko

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";

-- Table structure for table `kategori`
CREATE TABLE IF NOT EXISTS `kategori` (
  `idkategori` int(11) NOT NULL AUTO_INCREMENT,
  `nama_kategori` varchar(128) NOT NULL,
  `keterangan` varchar(256) NOT NULL,
  PRIMARY KEY (`idkategori`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Table structure for table `merek`
CREATE TABLE IF NOT EXISTS `merek` (
  `idmerek` int(11) NOT NULL AUTO_INCREMENT,
  `nama_merek` varchar(128) NOT NULL,
  `keterangan` varchar(256) NOT NULL,
  PRIMARY KEY (`idmerek`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Table structure for table `barang`
CREATE TABLE IF NOT EXISTS `barang` (
  `idbarang` int(11) NOT NULL AUTO_INCREMENT,
  `merek_id` int(11) NOT NULL,
  `kategori_id` int(11) NOT NULL,
  `barcode` varchar(128) DEFAULT NULL,
  `nama_barang` varchar(128) NOT NULL,
  `keterangan` varchar(256) NOT NULL,
  `harga` decimal(20,0) NOT NULL,
  `kadaluarsa` date NOT NULL,
  `stok` int(11) NOT NULL,
  PRIMARY KEY (`idbarang`),
  UNIQUE KEY `barcode` (`barcode`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Table structure for table `barang_keluar`
CREATE TABLE IF NOT EXISTS `barang_keluar` (
  `idbarang_keluar` int(11) NOT NULL AUTO_INCREMENT,
  `barang_id` int(11) NOT NULL,
  `jumlah` int(11) NOT NULL,
  `keterangan` varchar(256) NOT NULL,
  `tanggal` date NOT NULL,
  PRIMARY KEY (`idbarang_keluar`),
  KEY `barang_id` (`barang_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Table structure for table `barang_masuk`
CREATE TABLE IF NOT EXISTS `barang_masuk` (
  `idbarang_masuk` int(11) NOT NULL AUTO_INCREMENT,
  `barang_id` int(11) NOT NULL,
  `jumlah` int(11) NOT NULL,
  `keterangan` varchar(256) NOT NULL,
  `tanggal` date NOT NULL,
  PRIMARY KEY (`idbarang_masuk`),
  KEY `barang_id` (`barang_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Table structure for table `users`
CREATE TABLE IF NOT EXISTS `users` (
  `id_users` int(5) NOT NULL AUTO_INCREMENT,
  `nama` varchar(50) NOT NULL,
  `no_hp` varchar(15) NOT NULL,
  `username` varchar(20) NOT NULL,
  `password` varchar(255) NOT NULL,
  `level` enum('admin') NOT NULL,
  PRIMARY KEY (`id_users`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- Triggers for stok
DELIMITER $$
CREATE TRIGGER `kurang_stok` AFTER INSERT ON `barang_keluar` FOR EACH ROW BEGIN
	UPDATE barang SET stok = stok - new.jumlah WHERE idbarang = new.barang_id;
END$$

CREATE TRIGGER `tambah_stok` AFTER INSERT ON `barang_masuk` FOR EACH ROW BEGIN
	UPDATE barang SET stok = stok + new.jumlah WHERE idbarang = new.barang_id;
END$$
DELIMITER ;

-- Insert initial admin
INSERT INTO `users` (`nama`, `no_hp`, `username`, `password`, `level`) VALUES
('Administrator', '081000111000', 'admin', '$2y$10$E33mbIeZc665JZiGOIwCMunuLcI.YnlIzMvGoqgPWflEykvFGFTAK', 'admin');

COMMIT;
