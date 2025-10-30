-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Waktu pembuatan: 30 Okt 2025 pada 19.22
-- Versi server: 10.6.23-MariaDB
-- Versi PHP: 8.2.18

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Basis data: `jaldoy_gestalt`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `Buku`
--

CREATE TABLE `Buku` (
  `Id` bigint(20) NOT NULL,
  `Title` varchar(100) NOT NULL,
  `author` varchar(100) DEFAULT NULL,
  `Price_rent` int(11) DEFAULT 0,
  `Book_category` varchar(10) DEFAULT NULL
) ;

--
-- Dumping data untuk tabel `Buku`
--

INSERT INTO `Buku` (`Id`, `Title`, `author`, `Price_rent`, `Book_category`) VALUES
(1, 'Naruto: Volume 1', 'Masashi Kishimoto', 3000, 'MANGA'),
(2, 'One Piece: East Blue', 'Eiichiro Oda', 9000, 'MANGA'),
(3, 'Attack on Titan: The Fall of Shiganshina', 'Hajime Isayama', 4000, 'MANGA'),
(4, 'Demon Slayer: Kimetsu no Yaiba', 'Koyoharu Gotouge', 9500, 'MANGA'),
(5, 'Your Name (Kimi no Na wa)', 'Makoto Shinkai', 12000, 'NOVEL'),
(6, 'The Silent Patient', 'Alex Michaelides', 15000, 'NOVEL'),
(7, 'To Kill a Mockingbird', 'Harper Lee', 13000, 'NOVEL'),
(8, 'The Great Gatsby', 'F. Scott Fitzgerald', 14000, 'NOVEL'),
(9, 'Time Magazine - October 2025', 'Editorial Team', 7000, 'MAGAZINE'),
(10, 'National Geographic - Nature Wonders', 'NatGeo Team', 7500, 'MAGAZINE'),
(11, 'Forbes - Billionaires 2025', 'Forbes Editorial', 8000, 'MAGAZINE'),
(12, 'Tokyo Ghoul: Vol. 2', 'Sui Ishida', 8700, 'MANGA'),
(13, 'The Alchemist', 'Paulo Coelho', 12500, 'NOVEL'),
(14, 'Death Note: The Final Note', 'Tsugumi Ohba', 8800, 'MANGA'),
(15, 'Vogue - Summer Edition 2025', 'Vogue Team', 7200, 'MAGAZINE');

-- --------------------------------------------------------

--
-- Struktur dari tabel `Customer`
--

CREATE TABLE `Customer` (
  `Id` bigint(20) NOT NULL,
  `Name` varchar(100) NOT NULL,
  `identity_card_number` varchar(50) NOT NULL,
  `address` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data untuk tabel `Customer`
--

INSERT INTO `Customer` (`Id`, `Name`, `identity_card_number`, `address`) VALUES
(1, 'Ahmad Fauzi', '3201123456780001', 'Jl. Melati No. 12, Bandung'),
(2, 'Siti Nurhaliza', '3202123456780002', 'Jl. Mawar No. 8, Jakarta'),
(3, 'Budi Santoso', '3203123456780003', 'Jl. Kenanga No. 45, Surabaya'),
(4, 'Dewi Lestari', '3204123456780004', 'Jl. Anggrek No. 10, Yogyakarta'),
(5, 'Rizki Pratama', '3205123456780005', 'Jl. Flamboyan No. 7, Semarang'),
(6, 'Ayu Wulandari', '3206123456780006', 'Jl. Dahlia No. 33, Malang'),
(7, 'Muhammad Iqbal', '3207123456780007', 'Jl. Cempaka No. 2, Depok'),
(8, 'Intan Permata', '3208123456780008', 'Jl. Teratai No. 19, Bekasi'),
(9, 'Andi Setiawan', '3209123456780009', 'Jl. Cemara No. 17, Tangerang'),
(10, 'Nur Aisyah', '3210123456780010', 'Jl. Merpati No. 5, Bogor'),
(11, 'Fajar Nugroho', '3211123456780011', 'Jl. Sawo No. 21, Cirebon'),
(12, 'Lina Marlina', '3212123456780012', 'Jl. Mangga No. 14, Garut'),
(13, 'Rizaldi Saputra', '3213123456780013', 'Jl. Duren No. 9, Cimahi'),
(14, 'Erviyani Putri', '3214123456780014', 'Jl. Rambutan No. 11, Sukabumi'),
(15, 'Rina Kurniawati', '3215123456780015', 'Jl. Jeruk No. 6, Karawang');

-- --------------------------------------------------------

--
-- Struktur dari tabel `Rent`
--

CREATE TABLE `Rent` (
  `Id` bigint(20) NOT NULL,
  `Customer_id` bigint(20) NOT NULL,
  `Book_id` bigint(20) NOT NULL,
  `Date_Rent` date NOT NULL,
  `Date_Return` date NOT NULL
) ;

--
-- Dumping data untuk tabel `Rent`
--

INSERT INTO `Rent` (`Id`, `Customer_id`, `Book_id`, `Date_Rent`, `Date_Return`) VALUES
(51, 3, 1, '2025-01-05', '2025-01-12'),
(52, 3, 2, '2025-01-20', '2025-01-27'),
(53, 3, 3, '2025-02-03', '2025-02-10'),
(54, 3, 4, '2025-02-18', '2025-02-25'),
(55, 3, 5, '2025-03-02', '2025-03-09'),
(56, 3, 6, '2025-03-17', '2025-03-24'),
(57, 3, 7, '2025-03-31', '2025-04-07'),
(58, 3, 8, '2025-04-14', '2025-04-21'),
(59, 3, 9, '2025-04-28', '2025-05-05'),
(60, 3, 10, '2025-05-12', '2025-05-19'),
(61, 3, 11, '2025-05-26', '2025-06-02'),
(62, 3, 12, '2025-06-09', '2025-06-16'),
(63, 7, 2, '2025-01-07', '2025-01-14'),
(64, 7, 1, '2025-01-23', '2025-01-30'),
(65, 7, 3, '2025-02-06', '2025-02-13'),
(66, 7, 5, '2025-02-21', '2025-02-28'),
(67, 7, 6, '2025-03-07', '2025-03-14'),
(68, 7, 8, '2025-03-21', '2025-03-28'),
(69, 7, 9, '2025-04-04', '2025-04-11'),
(70, 7, 10, '2025-04-18', '2025-04-25'),
(71, 7, 11, '2025-05-02', '2025-05-09'),
(72, 7, 12, '2025-05-16', '2025-05-23'),
(73, 7, 13, '2025-05-30', '2025-06-06'),
(74, 7, 4, '2025-06-13', '2025-06-20'),
(75, 12, 3, '2025-01-10', '2025-01-17'),
(76, 12, 4, '2025-01-25', '2025-02-01'),
(77, 12, 5, '2025-02-08', '2025-02-15'),
(78, 12, 6, '2025-02-22', '2025-03-01'),
(79, 12, 7, '2025-03-08', '2025-03-15'),
(80, 12, 8, '2025-03-22', '2025-03-29'),
(81, 12, 9, '2025-04-05', '2025-04-12'),
(82, 12, 10, '2025-04-19', '2025-04-26'),
(83, 12, 11, '2025-05-03', '2025-05-10'),
(84, 12, 12, '2025-05-17', '2025-05-24'),
(85, 12, 13, '2025-05-31', '2025-06-07'),
(86, 2, 1, '2025-06-15', '2025-06-22'),
(87, 2, 6, '2025-07-01', '2025-07-08'),
(88, 5, 2, '2025-07-05', '2025-07-12'),
(89, 5, 7, '2025-07-20', '2025-07-27'),
(90, 9, 3, '2025-08-01', '2025-08-08'),
(91, 9, 8, '2025-08-16', '2025-08-23'),
(92, 11, 5, '2025-09-02', '2025-09-09'),
(93, 13, 12, '2025-09-10', '2025-09-17'),
(94, 15, 9, '2025-09-18', '2025-09-25');

--
-- Indeks untuk tabel yang dibuang
--

--
-- Indeks untuk tabel `Buku`
--
ALTER TABLE `Buku`
  ADD PRIMARY KEY (`Id`);

--
-- Indeks untuk tabel `Customer`
--
ALTER TABLE `Customer`
  ADD PRIMARY KEY (`Id`);

--
-- Indeks untuk tabel `Rent`
--
ALTER TABLE `Rent`
  ADD PRIMARY KEY (`Id`),
  ADD KEY `fk_customer` (`Customer_id`),
  ADD KEY `fk_buku` (`Book_id`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `Buku`
--
ALTER TABLE `Buku`
  MODIFY `Id` bigint(20) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `Customer`
--
ALTER TABLE `Customer`
  MODIFY `Id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT untuk tabel `Rent`
--
ALTER TABLE `Rent`
  MODIFY `Id` bigint(20) NOT NULL AUTO_INCREMENT;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `Rent`
--
ALTER TABLE `Rent`
  ADD CONSTRAINT `fk_buku` FOREIGN KEY (`Book_id`) REFERENCES `Buku` (`Id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_customer` FOREIGN KEY (`Customer_id`) REFERENCES `Customer` (`Id`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
