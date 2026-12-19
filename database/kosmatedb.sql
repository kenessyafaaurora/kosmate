
CREATE TABLE `users` (
  `id` int NOT NULL AUTO_INCREMENT,
  `user` varchar(50) NOT NULL,
  `pass` varchar(255) NOT NULL,
  `role` enum('admin','penghuni') NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `user` (`user`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `kamar` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nomor_kamar` varchar(10) NOT NULL,
  `harga` int NOT NULL,
  `fasilitas` varchar(255) DEFAULT NULL,
  `status` enum('tersedia','terisi') NOT NULL DEFAULT 'tersedia',
  PRIMARY KEY (`id`),
  UNIQUE KEY `nomor_kamar` (`nomor_kamar`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `penghuni` (
  `id` int NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL,
  `nama` varchar(100) NOT NULL,
  `kamar_id` int DEFAULT NULL,
  `no_hp` varchar(20) DEFAULT NULL,
  `tanggal_masuk` date DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `user_id` (`user_id`),
  FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  FOREIGN KEY (`kamar_id`) REFERENCES `kamar` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `pengaduan` (
  `id` int NOT NULL AUTO_INCREMENT,
  `penghuni_id` int NOT NULL,
  `judul` varchar(100) NOT NULL,
  `kategori` enum('fasilitas','listrik_air','bangunan','internet','lainnya') NOT NULL DEFAULT 'lainnya',
  `isi` varchar(500) NOT NULL,
  `status` enum('menunggu','diproses','selesai') NOT NULL DEFAULT 'menunggu',
  `tanggapan` varchar(500) DEFAULT NULL,
  `waktu` datetime NOT NULL,
  PRIMARY KEY (`id`),
  FOREIGN KEY (`penghuni_id`) REFERENCES `penghuni` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `pembayaran` (
  `id` int NOT NULL AUTO_INCREMENT,
  `penghuni_id` int NOT NULL,
  `bulan` varchar(7) NOT NULL,
  `bukti` varchar(255) NOT NULL,
  `status` enum('menunggu','lunas','ditolak') NOT NULL DEFAULT 'menunggu',
  `waktu` datetime NOT NULL,
  PRIMARY KEY (`id`),
  FOREIGN KEY (`penghuni_id`) REFERENCES `penghuni` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `pengumuman` (
  `id` int NOT NULL AUTO_INCREMENT,
  `judul` varchar(50) NOT NULL,
  `isipengumuman` varchar(255) NOT NULL,
  `waktu` datetime NOT NULL,
  `gambar` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `kas` (
  `id` int NOT NULL AUTO_INCREMENT,
  `jenis` enum('masuk','keluar') NOT NULL,
  `keterangan` varchar(150) NOT NULL,
  `jumlah` int NOT NULL,
  `tanggal` date NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;



INSERT INTO `users` (`id`, `user`, `pass`, `role`) VALUES
(1, 'admin', '0192023a7bbd73250516f069df18b500', 'admin'),
(2, 'kenes', '0e646ac433eee091db9e4b434a04ab11', 'penghuni');

INSERT INTO `kamar` (`id`, `nomor_kamar`, `harga`, `fasilitas`, `status`) VALUES
(1, 'A', 600000, 'Kasur, bantal, lemari, meja, kamar mandi dalam', 'terisi'),
(2, 'B', 600000, 'Kasur, bantal, lemari, meja, kamar mandi dalam', 'tersedia'),
(3, 'C', 600000, 'Kasur, bantal, lemari, meja, kamar mandi dalam', 'tersedia'),
(4, 'D', 600000, 'Kasur, bantal, lemari, meja, kamar mandi dalam', 'tersedia'),
(5, 'E', 600000, 'Kasur, bantal, lemari, meja, kamar mandi dalam', 'tersedia'),
(6, 'F', 600000, 'Kasur, bantal, lemari, meja, kamar mandi dalam', 'tersedia'),
(7, 'G', 600000, 'Kasur, bantal, lemari, meja, kamar mandi dalam', 'tersedia'),
(8, 'H', 600000, 'Kasur, bantal, lemari, meja, kamar mandi dalam', 'tersedia'),
(9, 'I', 600000, 'Kasur, bantal, lemari, meja, kamar mandi dalam', 'tersedia'),
(10, 'J', 600000, 'Kasur, bantal, lemari, meja, kamar mandi dalam', 'tersedia'),
(11, 'K', 600000, 'Kasur, bantal, lemari, meja, kamar mandi dalam', 'tersedia'),
(12, 'L', 600000, 'Kasur, bantal, lemari, meja, kamar mandi dalam', 'tersedia'),
(13, 'M', 600000, 'Kasur, bantal, lemari, meja, kamar mandi dalam', 'tersedia'),
(14, 'N', 600000, 'Kasur, bantal, lemari, meja, kamar mandi dalam', 'tersedia'),
(15, 'O', 600000, 'Kasur, bantal, lemari, meja, kamar mandi dalam', 'tersedia'),
(16, 'P', 600000, 'Kasur, bantal, lemari, meja, kamar mandi dalam', 'tersedia');

INSERT INTO `penghuni` (`id`, `user_id`, `nama`, `kamar_id`, `no_hp`, `tanggal_masuk`) VALUES
(1, 2, 'Kenes Syafa Aurora', 1, '', CURDATE());
