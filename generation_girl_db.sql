-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 24 Jul 2025 pada 04.07
-- Versi server: 10.4.32-MariaDB
-- Versi PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `generation_girl_db`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `first_name` varchar(50) NOT NULL,
  `last_name` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `program_interest` enum('fullstack','datascience','mentorship','all') NOT NULL DEFAULT 'all',
  `is_verified` tinyint(1) NOT NULL DEFAULT 0,
  `verification_token` varchar(255) DEFAULT NULL,
  `newsletter_subscribed` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `last_login` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id`, `first_name`, `last_name`, `email`, `phone`, `password`, `program_interest`, `is_verified`, `verification_token`, `newsletter_subscribed`, `created_at`, `updated_at`, `last_login`) VALUES
(1, 'Elvira', 'Rahmadewi', 'elvirarahma07@gmail.com', '083846653300', '$2y$10$eSfbfkBugOG7Goo/2oNJsOd7JeQ3mlgac2i1qPsH1WZuz.3JpISlC', 'fullstack', 0, 'c711abd27252c28c76f4e734e80c1417aab6084e44cef3e296e9c34ac43a2974', 1, '2025-07-23 13:43:21', '2025-07-23 14:04:16', '2025-07-23 14:04:16'),
(2, 'Rahma', 'Dhani', 'morethan@gmail.com', '083674957257', '$2y$10$zro84bdDFOPwkr42HI7XbetB/YPBq.fLM/4XtEsl/Z6n4NgyGkf2C', 'mentorship', 0, '138c2735d39ca271dccd99cf7eb79f67e302f1fc195f1c0d8a6d5423b6e6f443', 1, '2025-07-23 13:58:55', '2025-07-23 13:59:16', '2025-07-23 13:59:16'),
(3, 'pira', 'cantik', 'raraaleya@gmail.com', '083846653300', '$2y$10$bDSMlwz6fY6f5KBPPJ3xe.h0fEDGzgs4LzYt/i9Ya8faaGiQEPWKS', 'fullstack', 0, '93c4f8cffc16c0e1e492a2687e87ef67df5e065ea1ed46dba788b143ad96d60b', 1, '2025-07-23 15:39:21', '2025-07-23 15:40:07', '2025-07-23 15:40:07');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_email` (`email`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
