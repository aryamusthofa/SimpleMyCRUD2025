-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 14 Apr 2025 pada 10.05
-- Versi server: 10.4.28-MariaDB
-- Versi PHP: 8.2.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `studentmydate`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `armuzzuser`
--

CREATE TABLE `armuzzuser` (
  `id` int(11) NOT NULL,
  `username` varchar(100) NOT NULL,
  `password` varchar(400) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `armuzzuser`
--

INSERT INTO `armuzzuser` (`id`, `username`, `password`) VALUES
(1, 'armuzzdev', '$2y$10$6YYQvlIw4pldQn2O1byNoeUTS4jdAG5O3e.4ptvr3vHpdEFNn.mC.'),
(2, 'other', '$2y$10$GxPMx2HH/mzzccFARlGy7uLYjKIZ/37xqQ4R23SJz24oGJAkU5yW6');

-- --------------------------------------------------------

--
-- Struktur dari tabel `mystudenttables`
--

CREATE TABLE `mystudenttables` (
  `your_id` int(11) NOT NULL,
  `your_name` varchar(56) NOT NULL,
  `your_nis` int(11) NOT NULL,
  `your_address` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `mystudenttables`
--

INSERT INTO `mystudenttables` (`your_id`, `your_name`, `your_nis`, `your_address`) VALUES
(1, 'ArmuzzDev', 81234566, 'SMK Negri 1 Wonosobo'),
(2, 'prof dex', 8128982, 'Axsazz Visuxal'),
(3, 'mr. salah', 0, 'orang selalu tersesad');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `armuzzuser`
--
ALTER TABLE `armuzzuser`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indeks untuk tabel `mystudenttables`
--
ALTER TABLE `mystudenttables`
  ADD PRIMARY KEY (`your_id`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `armuzzuser`
--
ALTER TABLE `armuzzuser`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT untuk tabel `mystudenttables`
--
ALTER TABLE `mystudenttables`
  MODIFY `your_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
