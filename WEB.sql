CREATE DATABASE IF NOT EXISTS resepmakanan;
USE resepmakanan;

-- Tabel untuk menyimpan data pengguna
CREATE TABLE `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Menambahkan user admin default
INSERT INTO `users` (`username`, `email`, `password`) VALUES
('admin', 'admin@example.com', '$2y$10$FzJfDcyTRDCL1tkV3dcMzu5FiN5VMSz.6N81sNQwTuUp5VxC1mhy2'); -- password: admin

-- Tabel untuk menyimpan resep masakan
CREATE TABLE `resep` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `judul` varchar(255) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `bahan` text NOT NULL,
  `langkah` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`),
  CONSTRAINT `resep_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

UPDATE `users`
SET
  `username` = 'admin123',
  `password` = '$2y$10$w6yZ.H.uOFnZ8Q9f4f.Kk.gHw8J0D9J/vL2/I9cO2d8q3bU.G5g5S',
  `role` = 'admin'
WHERE `username` = 'admin';