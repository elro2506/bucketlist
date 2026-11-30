-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Värd: 127.0.0.1
-- Tid vid skapande: 30 nov 2026 kl 21:19
-- Serverversion: 10.11.16-MariaDB
-- PHP-version: 8.5.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Databas: `bucketlist`
--

-- --------------------------------------------------------

--
-- Tabellstruktur `bucketlist_items`
--

CREATE TABLE `bucketlist_items` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `description` text NOT NULL,
  `priority` int(11) NOT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumpning av Data i tabell `bucketlist_items`
--

INSERT INTO `bucketlist_items` (`id`, `name`, `description`, `priority`, `created_at`) VALUES
(1, 'Besöka Japan', 'Jag vill uppleva Tokyo och den japanska kulturen', 1, '2026-11-27 10:35:29'),
(2, 'Ronda', 'Köra bil till Ronda utan att bli åksjuk i bergen.', 3, '2026-11-27 13:25:47');

--
-- Index för dumpade tabeller
--

--
-- Index för tabell `bucketlist_items`
--
ALTER TABLE `bucketlist_items`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT för dumpade tabeller
--

--
-- AUTO_INCREMENT för tabell `bucketlist_items`
--
ALTER TABLE `bucketlist_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
