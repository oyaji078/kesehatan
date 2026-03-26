-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Waktu pembuatan: 25 Jan 2026 pada 09.02
-- Versi server: 8.4.3
-- Versi PHP: 8.3.28

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Basis data: `kesehatan_db`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `dokter`
--

CREATE TABLE `dokter` (
  `id_dokter` int NOT NULL,
  `nama_dokter` varchar(100) NOT NULL,
  `spesialis` varchar(100) NOT NULL,
  `no_hp` varchar(15) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data untuk tabel `dokter`
--

INSERT INTO `dokter` (`id_dokter`, `nama_dokter`, `spesialis`, `no_hp`, `created_at`) VALUES
(1, 'abiyan ', 'jantung', '098765457', '2026-01-25 08:31:48'),
(2, 'putra', 'terop', '1234567890', '2026-01-25 08:46:28'),
(3, 'Dr. Andi Saputra', 'Dokter Umum', '082200000001', '2026-01-25 08:56:23'),
(4, 'Dr. Maya Lestari', 'Spesialis Anak', '082200000002', '2026-01-25 08:56:23'),
(5, 'Dr. Rudi Hartono', 'Penyakit Dalam', '082200000003', '2026-01-25 08:56:23'),
(6, 'Dr. Sinta Dewi', 'Kandungan', '082200000004', '2026-01-25 08:56:23'),
(7, 'Dr. Budi Santoso', 'Bedah', '082200000005', '2026-01-25 08:56:23'),
(8, 'Dr. Lina Kurnia', 'Saraf', '082200000006', '2026-01-25 08:56:23'),
(10, 'Dr. Rina Oktaviani', 'Kulit', '082200000008', '2026-01-25 08:56:23'),
(11, 'Dr. Wahyu Pratama', 'Mata', '082200000009', '2026-01-25 08:56:23'),
(12, 'Dr. Novi Anggraini', 'THT', '082200000010', '2026-01-25 08:56:23'),
(13, 'Dr. Arif Rahman', 'Gigi', '082200000011', '2026-01-25 08:56:23'),
(14, 'Dr. Desi Maharani', 'Psikiatri', '082200000012', '2026-01-25 08:56:23'),
(15, 'Dr. Dimas Setiawan', 'Ortopedi', '082200000013', '2026-01-25 08:56:23'),
(16, 'Dr. Putri Ayu', 'Paru', '082200000014', '2026-01-25 08:56:23'),
(17, 'Dr. Hendro Wijaya', 'Urologi', '082200000015', '2026-01-25 08:56:23'),
(18, 'Dr. Rika Melani', 'Gizi', '082200000016', '2026-01-25 08:56:23'),
(19, 'Dr. Yoga Prakoso', 'Rehabilitasi', '082200000017', '2026-01-25 08:56:23'),
(20, 'Dr. Sari Permata', 'Hematologi', '082200000018', '2026-01-25 08:56:23'),
(21, 'Dr. Bayu Firmansyah', 'Anestesi', '082200000019', '2026-01-25 08:56:23'),
(22, 'Dr. Nanda Pratiwi', 'Radiologi', '082200000020', '2026-01-25 08:56:23');

-- --------------------------------------------------------

--
-- Struktur dari tabel `pasien`
--

CREATE TABLE `pasien` (
  `id_pasien` int NOT NULL,
  `nama` varchar(100) NOT NULL,
  `umur` int NOT NULL,
  `jenis_kelamin` enum('Laki-laki','Perempuan') NOT NULL,
  `alamat` text NOT NULL,
  `no_hp` varchar(15) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data untuk tabel `pasien`
--

INSERT INTO `pasien` (`id_pasien`, `nama`, `umur`, `jenis_kelamin`, `alamat`, `no_hp`, `created_at`) VALUES
(1, 'ojiik', 23, 'Laki-laki', 'selong', '098765434', '2026-01-25 08:28:59'),
(2, 'abiyan ', 22, 'Perempuan', 'labuhan haji', '45698755698766', '2026-01-25 08:46:12'),
(3, 'Ahmad Fauzi', 28, 'Laki-laki', 'Jl. Melati 1', '081100000001', '2026-01-25 08:56:10'),
(4, 'Dewi Lestari', 32, 'Perempuan', 'Jl. Melati 2', '081100000002', '2026-01-25 08:56:10'),
(5, 'Bambang Irawan', 45, 'Laki-laki', 'Jl. Melati 3', '081100000003', '2026-01-25 08:56:10'),
(6, 'Siti Nurhaliza', 22, 'Perempuan', 'Jl. Melati 4', '081100000004', '2026-01-25 08:56:10'),
(7, 'Rudi Setiawan', 38, 'Laki-laki', 'Jl. Melati 5', '081100000005', '2026-01-25 08:56:10'),
(8, 'Ani Wulandari', 29, 'Perempuan', 'Jl. Melati 6', '081100000006', '2026-01-25 08:56:10'),
(9, 'Tono Prabowo', 50, 'Laki-laki', 'Jl. Melati 7', '081100000007', '2026-01-25 08:56:10'),
(10, 'Lina Marlina', 35, 'Perempuan', 'Jl. Melati 8', '081100000008', '2026-01-25 08:56:10'),
(11, 'Hendra Gunawan', 41, 'Laki-laki', 'Jl. Melati 9', '081100000009', '2026-01-25 08:56:10'),
(12, 'Yuni Kartika', 27, 'Perempuan', 'Jl. Melati 10', '081100000010', '2026-01-25 08:56:10'),
(13, 'Agus Salim', 33, 'Laki-laki', 'Jl. Kenanga 1', '081100000011', '2026-01-25 08:56:10'),
(14, 'Nia Ramadhani', 24, 'Perempuan', 'Jl. Kenanga 2', '081100000012', '2026-01-25 08:56:10'),
(15, 'Dedi Firmansyah', 46, 'Laki-laki', 'Jl. Kenanga 3', '081100000013', '2026-01-25 08:56:10'),
(16, 'Fitri Handayani', 31, 'Perempuan', 'Jl. Kenanga 4', '081100000014', '2026-01-25 08:56:10'),
(17, 'Eko Prasetyo', 39, 'Laki-laki', 'Jl. Kenanga 5', '081100000015', '2026-01-25 08:56:10'),
(18, 'Putri Ananda', 21, 'Perempuan', 'Jl. Kenanga 6', '081100000016', '2026-01-25 08:56:10'),
(19, 'Joko Widodo', 55, 'Laki-laki', 'Jl. Kenanga 7', '081100000017', '2026-01-25 08:56:10'),
(20, 'Ratna Sari', 43, 'Perempuan', 'Jl. Kenanga 8', '081100000018', '2026-01-25 08:56:10'),
(21, 'Fajar Nugroho', 26, 'Laki-laki', 'Jl. Kenanga 9', '081100000019', '2026-01-25 08:56:10'),
(22, 'Intan Permata', 34, 'Perempuan', 'Jl. Kenanga 10', '081100000020', '2026-01-25 08:56:10');

-- --------------------------------------------------------

--
-- Struktur dari tabel `rekam_medis`
--

CREATE TABLE `rekam_medis` (
  `id_rekam` int NOT NULL,
  `id_pasien` int NOT NULL,
  `id_dokter` int NOT NULL,
  `diagnosa` text NOT NULL,
  `resep` text,
  `tanggal` date NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data untuk tabel `rekam_medis`
--

INSERT INTO `rekam_medis` (`id_rekam`, `id_pasien`, `id_dokter`, `diagnosa`, `resep`, `tanggal`, `created_at`) VALUES
(1, 1, 1, 'sakit hati', 'sewa LC', '2026-01-28', '2026-01-25 08:32:12'),
(2, 2, 2, 'mau nikah', 'sewa terop', '2026-01-25', '2026-01-25 08:46:56'),
(3, 1, 1, 'Demam', 'Paracetamol', '2025-01-01', '2026-01-25 08:57:35'),
(4, 2, 2, 'Batuk', 'OBH', '2025-01-02', '2026-01-25 08:57:35'),
(5, 3, 3, 'Hipertensi', 'Amlodipine', '2025-01-03', '2026-01-25 08:57:35'),
(6, 4, 4, 'Hamil muda', 'Vitamin', '2025-01-04', '2026-01-25 08:57:35'),
(7, 5, 5, 'Luka sayat', 'Antibiotik', '2025-01-05', '2026-01-25 08:57:35'),
(8, 6, 6, 'Sakit kepala', 'Ibuprofen', '2025-01-06', '2026-01-25 08:57:35'),
(9, 7, 7, 'Nyeri dada', 'Aspirin', '2025-01-07', '2026-01-25 08:57:35'),
(10, 8, 8, 'Alergi kulit', 'Salep', '2025-01-08', '2026-01-25 08:57:35'),
(12, 10, 10, 'Pilek', 'Antihistamin', '2025-01-10', '2026-01-25 08:57:35'),
(13, 11, 11, 'Sakit gigi', 'Amoxicillin', '2025-01-11', '2026-01-25 08:57:35'),
(14, 12, 12, 'Cemas', 'Vitamin B', '2025-01-12', '2026-01-25 08:57:35'),
(15, 13, 13, 'Nyeri lutut', 'Paracetamol', '2025-01-13', '2026-01-25 08:57:35'),
(16, 14, 14, 'Sesak napas', 'Inhaler', '2025-01-14', '2026-01-25 08:57:35'),
(17, 15, 15, 'Infeksi saluran kemih', 'Ciprofloxacin', '2025-01-15', '2026-01-25 08:57:35'),
(18, 16, 16, 'Kurang gizi', 'Suplemen', '2025-01-16', '2026-01-25 08:57:35'),
(19, 17, 17, 'Stroke ringan', 'Terapi', '2025-01-17', '2026-01-25 08:57:35'),
(20, 18, 18, 'Anemia', 'Tablet Fe', '2025-01-18', '2026-01-25 08:57:35'),
(21, 19, 19, 'Operasi ringan', 'Analgesik', '2025-01-19', '2026-01-25 08:57:35'),
(22, 20, 20, 'Rontgen dada', 'Observasi', '2025-01-20', '2026-01-25 08:57:35');

-- --------------------------------------------------------

--
-- Struktur dari tabel `user`
--

CREATE TABLE `user` (
  `id_user` int NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `nama_lengkap` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data untuk tabel `user`
--

INSERT INTO `user` (`id_user`, `username`, `password`, `nama_lengkap`, `created_at`) VALUES
(1, 'admin', 'admin123', 'Administrator', '2026-01-25 08:15:22');

--
-- Indeks untuk tabel yang dibuang
--

--
-- Indeks untuk tabel `dokter`
--
ALTER TABLE `dokter`
  ADD PRIMARY KEY (`id_dokter`);

--
-- Indeks untuk tabel `pasien`
--
ALTER TABLE `pasien`
  ADD PRIMARY KEY (`id_pasien`);

--
-- Indeks untuk tabel `rekam_medis`
--
ALTER TABLE `rekam_medis`
  ADD PRIMARY KEY (`id_rekam`),
  ADD KEY `id_pasien` (`id_pasien`),
  ADD KEY `id_dokter` (`id_dokter`);

--
-- Indeks untuk tabel `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`id_user`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `dokter`
--
ALTER TABLE `dokter`
  MODIFY `id_dokter` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=43;

--
-- AUTO_INCREMENT untuk tabel `pasien`
--
ALTER TABLE `pasien`
  MODIFY `id_pasien` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT untuk tabel `rekam_medis`
--
ALTER TABLE `rekam_medis`
  MODIFY `id_rekam` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT untuk tabel `user`
--
ALTER TABLE `user`
  MODIFY `id_user` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `rekam_medis`
--
ALTER TABLE `rekam_medis`
  ADD CONSTRAINT `rekam_medis_ibfk_1` FOREIGN KEY (`id_pasien`) REFERENCES `pasien` (`id_pasien`) ON DELETE CASCADE,
  ADD CONSTRAINT `rekam_medis_ibfk_2` FOREIGN KEY (`id_dokter`) REFERENCES `dokter` (`id_dokter`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
