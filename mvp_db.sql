-- Database: mvp_kandidat_db
CREATE DATABASE IF NOT EXISTS `mvp_kandidat_db`;
USE `mvp_kandidat_db`;

-- --------------------------------------------------------
-- Tabel `kandidat`
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `kandidat` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nama` varchar(100) NOT NULL,
  `posisi` varchar(100) NOT NULL,
  `domisili` varchar(100) NOT NULL,
  `skorTes` int(11) NOT NULL DEFAULT 0,
  `pengalamanTahun` int(11) NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `kandidat` (`id`, `nama`, `posisi`, `domisili`, `skorTes`, `pengalamanTahun`) VALUES
(1, 'Raka Pratama', 'Backend Developer', 'Bandung', 92, 3),
(2, 'Sinta Maharani', 'UI/UX Designer', 'Jakarta', 88, 2),
(3, 'Dimas Nugroho', 'Data Analyst', 'Yogyakarta', 85, 1),
(4, 'Nadia Kusuma', 'Frontend Developer', 'Surabaya', 90, 2),
(5, 'Bagas Setiawan', 'QA Engineer', 'Bandung', 81, 1);

-- --------------------------------------------------------
-- Tabel `jadwal_interview`
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `jadwal_interview` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `namaKandidat` varchar(100) NOT NULL,
  `pewawancara` varchar(100) NOT NULL,
  `tanggal` date NOT NULL,
  `waktu` varchar(10) NOT NULL,
  `metode` varchar(50) NOT NULL,
  `status` varchar(30) NOT NULL DEFAULT 'Terjadwal',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `jadwal_interview` (`id`, `namaKandidat`, `pewawancara`, `tanggal`, `waktu`, `metode`, `status`) VALUES
(1, 'Raka Pratama', 'Budi Santoso (Tech Lead)', '2026-12-01', '09:30', 'Online - Zoom', 'Terjadwal'),
(2, 'Nadia Kusuma', 'Citra Dewi (HR Manager)', '2026-12-01', '13:00', 'Online - Google Meet', 'Terjadwal'),
(3, 'Sinta Maharani', 'Arif Hidayat (Design Lead)', '2026-11-28', '10:00', 'Onsite - Kantor', 'Selesai'),
(4, 'Dimas Nugroho', 'Dewi Lestari (Data Manager)', '2026-12-02', '15:00', 'Online - Zoom', 'Terjadwal'),
(5, 'Bagas Setiawan', 'Hendra Wijaya (QA Lead)', '2026-11-26', '14:00', 'Onsite - Kantor', 'Dibatalkan');
