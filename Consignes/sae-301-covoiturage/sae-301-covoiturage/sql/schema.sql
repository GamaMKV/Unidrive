-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: Nov 25, 2026 at 03:10 PM
-- Server version: 10.4.28-MariaDB
-- PHP Version: 8.2.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `sae301`
--

-- --------------------------------------------------------

--
-- Table structure for table `annonces`
--

CREATE TABLE `annonces` (
  `id` int(11) NOT NULL,
  `id_conducteur` int(11) NOT NULL,
  `depart` int(11) NOT NULL,
  `arrivee` int(11) NOT NULL,
  `date` date NOT NULL,
  `regulier` tinyint(1) NOT NULL DEFAULT 0,
  `date_fin` date DEFAULT NULL,
  `jours_semaine` varchar(50) DEFAULT NULL,
  `heure` time NOT NULL,
  `aller_retour` tinyint(1) NOT NULL DEFAULT 0,
  `heure_retour` time DEFAULT NULL,
  `places` int(11) NOT NULL DEFAULT 1,
  `pref_animaux` tinyint(1) NOT NULL DEFAULT 1,
  `pref_musique` tinyint(1) NOT NULL DEFAULT 1,
  `pref_non_fumeur` tinyint(1) NOT NULL DEFAULT 1,
  `pref_discussion` tinyint(1) NOT NULL DEFAULT 1,
  `pref_calme` tinyint(1) NOT NULL DEFAULT 1,
  `vehicule` varchar(100) DEFAULT NULL,
  `message` text DEFAULT NULL,
  `afficher_telephone` tinyint(1) NOT NULL DEFAULT 0,
  `afficher_email` tinyint(1) NOT NULL DEFAULT 0,
  `date_creation` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `annonces`
--

INSERT INTO `annonces` (`id`, `id_conducteur`, `depart`, `arrivee`, `date`, `regulier`, `date_fin`, `jours_semaine`, `heure`, `aller_retour`, `heure_retour`, `places`, `pref_animaux`, `pref_musique`, `pref_non_fumeur`, `pref_discussion`, `pref_calme`, `vehicule`, `message`, `afficher_telephone`, `afficher_email`, `date_creation`) VALUES
(1, 1, 1, 3, '2026-12-01', 0, NULL, NULL, '12:10:00', 0, NULL, 1, 0, 1, 0, 1, 0, 'Renault Twingo jaune', NULL, 1, 1, '2026-11-25 13:19:17'),
(2, 1, 2, 1, '2026-12-02', 0, NULL, NULL, '07:45:00', 0, NULL, 1, 0, 1, 0, 1, 0, 'Renault Twingo jaune', 'Arrivée avant 8h', 0, 1, '2026-11-25 13:21:28'),
(3, 1, 1, 5, '2026-12-01', 1, '2026-12-18', 'lun,mar,mer,jeu,ven', '17:30:00', 0, NULL, 2, 0, 1, 0, 1, 0, 'Renault Twingo jaune', NULL, 1, 1, '2026-11-25 13:30:13'),
(4, 2, 6, 1, '2026-11-23', 1, '2027-04-02', 'lun,mar,jeu,ven', '06:45:00', 1, '17:30:00', 3, 0, 0, 1, 1, 1, 'Citroën C3', NULL, 0, 0, '2026-11-25 13:47:42');

-- --------------------------------------------------------

--
-- Table structure for table `lieux`
--

CREATE TABLE `lieux` (
  `id` int(11) NOT NULL,
  `libelle` varchar(150) NOT NULL,
  `latitude` double NOT NULL,
  `longitude` double NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `lieux`
--

INSERT INTO `lieux` (`id`, `libelle`, `latitude`, `longitude`) VALUES
(1, 'IUT', 43.6723, 4.6397),
(2, 'Gare', 43.6847, 4.6318),
(3, 'Centre-ville', 43.6749, 4.6268),
(4, 'Resto U', 43.6736, 4.6279),
(5, 'Nîmes - Gare SNCF', 43.832664800083, 4.3659850400683),
(6, 'Marseille - Metro Noailles', 43.297359979891, 5.3810416424084);

-- --------------------------------------------------------

--
-- Table structure for table `utilisateurs`
--

CREATE TABLE `utilisateurs` (
  `id` int(11) NOT NULL,
  `prenom` varchar(100) NOT NULL,
  `nom` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `mot_de_passe` varchar(255) NOT NULL,
  `telephone` varchar(20) DEFAULT NULL,
  `formation` varchar(20) NOT NULL,
  `annee` tinyint(4) NOT NULL CHECK (`annee` between 1 and 3),
  `avatar` varchar(100) NOT NULL DEFAULT 'avatar1.png',
  `bio` text DEFAULT NULL,
  `vehicule` varchar(100) DEFAULT NULL,
  `pref_animaux` tinyint(1) NOT NULL DEFAULT 1,
  `pref_musique` tinyint(1) NOT NULL DEFAULT 1,
  `pref_non_fumeur` tinyint(1) NOT NULL DEFAULT 1,
  `pref_discussion` tinyint(1) NOT NULL DEFAULT 1,
  `pref_calme` tinyint(1) NOT NULL DEFAULT 1,
  `date_inscription` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `utilisateurs`
--

INSERT INTO `utilisateurs` (`id`, `prenom`, `nom`, `email`, `mot_de_passe`, `telephone`, `formation`, `annee`, `avatar`, `bio`, `vehicule`, `pref_animaux`, `pref_musique`, `pref_non_fumeur`, `pref_discussion`, `pref_calme`, `date_inscription`) VALUES
(1, 'Emma', 'User1', 'user1@etu.univ-amu.fr', '$2y$10$jsNlQhuD4ALQOXpQCpX.DuOkqNpT9z0YocYW9C2l23Juan4UBMkHm', '06 11 11 11 11', 'MMI', 1, 'avatar1.png', 'Exemple de profil', 'Renault Twingo jaune', 0, 1, 0, 1, 0, '2026-11-25 12:12:24'),
(2, 'Enzo', 'User2', 'user2@etu.univ-amu.fr', '$2y$10$sEM14.rIAEQAAT6y80mJDOPxQ/cXl.LHr4RwR4wSqj/6SVg426ff.', NULL, 'Info', 2, 'avatar2.png', NULL, 'Citroën C3', 1, 1, 1, 1, 1, '2026-11-25 12:13:16');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `annonces`
--
ALTER TABLE `annonces`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_conducteur` (`id_conducteur`),
  ADD KEY `depart` (`depart`),
  ADD KEY `arrivee` (`arrivee`);

--
-- Indexes for table `lieux`
--
ALTER TABLE `lieux`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `utilisateurs`
--
ALTER TABLE `utilisateurs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `annonces`
--
ALTER TABLE `annonces`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `lieux`
--
ALTER TABLE `lieux`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `utilisateurs`
--
ALTER TABLE `utilisateurs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `annonces`
--
ALTER TABLE `annonces`
  ADD CONSTRAINT `annonces_ibfk_1` FOREIGN KEY (`id_conducteur`) REFERENCES `utilisateurs` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `annonces_ibfk_2` FOREIGN KEY (`depart`) REFERENCES `lieux` (`id`),
  ADD CONSTRAINT `annonces_ibfk_3` FOREIGN KEY (`arrivee`) REFERENCES `lieux` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;