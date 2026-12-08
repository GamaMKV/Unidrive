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
  `duree` int(11) DEFAULT NULL COMMENT 'durée estimée du trajet, en minutes',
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
(2, 'Arles - Gare', 43.6847, 4.6318),
(3, 'Arles - Centre-ville', 43.6749, 4.6268),
(4, 'Arles - Resto U', 43.6736, 4.6279),
(5, 'Nîmes - Gare SNCF', 43.832664800083, 4.3659850400683),
(6, 'Marseille - Metro Noailles', 43.297359979891, 5.3810416424084),
(7, 'Aigaliers', 44.0592, 4.3197),
(8, 'Aigremont', 43.9661, 4.1228),
(9, 'Aigues-Mortes', 43.5667, 4.1917),
(10, 'Aigues-Vives', 43.7392, 4.1811),
(11, 'Aiguèze', 44.3033, 4.5561),
(12, 'Aimargues', 43.6853, 4.2089),
(13, 'Alès', 44.1272, 4.0833),
(14, 'Allègre-les-Fumades', 44.1967, 4.2533),
(15, 'Alzon', 43.9669, 3.4389),
(16, 'Anduze', 44.0542, 3.9858),
(17, 'Aramon', 43.8906, 4.6817),
(18, 'Argilliers', 43.9794, 4.5044),
(19, 'Arpaillargues-et-Aureillac', 44.0006, 4.3725),
(20, 'Arphy', 44.0175, 3.5978),
(21, 'Arre', 43.9675, 3.5194),
(22, 'Arrigas', 43.9878, 3.4814),
(23, 'Aspères', 43.8169, 4.0608),
(24, 'Aubais', 43.7556, 4.1475),
(25, 'Aubord', 43.7572, 4.3119),
(26, 'Aubussargues', 44.0064, 4.3247),
(27, 'Aujac', 44.3469, 4.0144),
(28, 'Aujargues', 43.7908, 4.1231),
(29, 'Aulas', 44.0011, 3.5861),
(30, 'Aumessas', 43.9917, 3.5019),
(31, 'Avèze', 43.9714, 3.6003),
(32, 'Bagard', 44.0725, 4.0511),
(33, 'Bagnols-sur-Cèze', 44.1622, 4.6203),
(34, 'Barjac', 44.3086, 4.3458),
(35, 'Baron', 44.0489, 4.2817),
(36, 'Beaucaire', 43.8075, 4.6436),
(37, 'Beauvoisin', 43.7192, 4.3236),
(38, 'Bellegarde', 43.7539, 4.5139),
(39, 'Belvézet', 44.0844, 4.3661),
(40, 'Bernis', 43.7656, 4.2864),
(41, 'Bessèges', 44.2917, 4.1008),
(42, 'Bez-et-Esparon', 43.9742, 3.5356),
(43, 'Bezouce', 43.8819, 4.4903),
(44, 'Blandas', 43.9136, 3.5133),
(45, 'Blauzac', 43.9636, 4.3683),
(46, 'Boisset-et-Gaujac', 44.0497, 4.0128),
(47, 'Boissières', 43.7753, 4.2333),
(48, 'Bonnevaux', 44.3681, 4.0278),
(49, 'Bordezac', 44.3164, 4.0789),
(50, 'Boucoiran-et-Nozières', 43.9956, 4.1858),
(51, 'Bouillargues', 43.8003, 4.4272),
(52, 'Bouquet', 44.1489, 4.2911),
(53, 'Bourdic', 43.9831, 4.3289),
(54, 'Bragassargues', 43.9169, 4.0486),
(55, 'Branoux-les-Taillades', 44.2211, 3.9906),
(56, 'Bréau-Mars', 43.9894, 3.5719),
(57, 'Brignon', 43.9889, 4.2139),
(58, 'Brouzet-lès-Alès', 44.1422, 4.2442),
(59, 'Brouzet-lès-Quissac', 43.8617, 3.9889),
(60, 'Cabrières', 43.9044, 4.4728),
(61, 'Caissargues', 43.7958, 4.3789),
(62, 'Calvisson', 43.7850, 4.1922),
(63, 'Campestre-et-Luc', 43.9533, 3.4189),
(64, 'Canaules-et-Argentières', 43.9811, 4.0519),
(65, 'Cannes-et-Clairan', 43.8994, 4.0844),
(66, 'Cardet', 44.0269, 4.0789),
(67, 'Carnas', 43.8319, 3.9883),
(68, 'Carsan', 44.2375, 4.5936),
(69, 'Cassagnoles', 44.0222, 4.1306),
(70, 'Castelnau-Valence', 44.0086, 4.2536),
(71, 'Castillon-du-Gard', 43.9703, 4.5544),
(72, 'Causse-Bégon', 44.0631, 3.3761),
(73, 'Caveirac', 43.8253, 4.2619),
(74, 'Cavillargues', 44.1153, 4.5228),
(75, 'Cendras', 44.1553, 4.0539),
(76, 'Chambon', 44.3025, 4.0169),
(77, 'Chamborigaud', 44.3017, 3.9781),
(78, 'Chusclan', 44.1494, 4.6844),
(79, 'Clarensac', 43.8278, 4.2181),
(80, 'Codognan', 43.7322, 4.2200),
(81, 'Codolet', 44.1286, 4.7008),
(82, 'Collias', 43.9547, 4.4767),
(83, 'Collorgues', 44.0061, 4.2917),
(84, 'Colognac', 44.0278, 3.8214),
(85, 'Combas', 43.8542, 4.1136),
(86, 'Comps', 43.8531, 4.6064),
(87, 'Concoules', 44.3806, 3.9383),
(88, 'Congénies', 43.7783, 4.1603),
(89, 'Connaux', 44.0914, 4.5936),
(90, 'Conqueyrac', 43.9483, 3.9103),
(91, 'Corbès', 44.0758, 3.9589),
(92, 'Corconne', 43.8706, 3.9394),
(93, 'Cornillon', 44.2181, 4.4864),
(94, 'Courry', 44.3000, 4.1567),
(95, 'Crespian', 43.8836, 4.0956),
(96, 'Cros', 43.9869, 3.8375),
(97, 'Cruviers-Lascours', 44.0044, 4.2039),
(98, 'Deaux', 44.0706, 4.1506),
(99, 'Dions', 43.9325, 4.2969),
(100, 'Domazan', 43.9328, 4.6514),
(101, 'Domessargues', 43.9767, 4.1689),
(102, 'Dourbies', 44.0642, 3.4469),
(103, 'Durfort-et-Saint-Martin-de-Sossenac', 43.9911, 3.9553),
(104, 'Estézargues', 43.9411, 4.6361),
(105, 'Euzet', 44.0764, 4.2344),
(106, 'Flaux', 44.0206, 4.5044),
(107, 'Foissac', 44.0439, 4.2981),
(108, 'Fons', 43.9083, 4.1944),
(109, 'Fons-sur-Lussan', 44.1869, 4.3292),
(110, 'Fontanès', 43.8300, 4.0872),
(111, 'Fontarèches', 44.1131, 4.4356),
(112, 'Fournès', 43.9286, 4.6014),
(113, 'Fourques', 43.6931, 4.6108),
(114, 'Fressac', 43.9978, 3.9278),
(115, 'Gagnières', 44.3067, 4.1303),
(116, 'Gailhan', 43.8453, 4.0322),
(117, 'Gajan', 43.8975, 4.2153),
(118, 'Gallargues-le-Montueux', 43.7214, 4.1731),
(119, 'Garons', 43.7694, 4.4281),
(120, 'Garrigues-Sainte-Eulalie', 43.9936, 4.3156),
(121, 'Gaujac', 44.0789, 4.5781),
(122, 'Générac', 43.7283, 4.3489),
(123, 'Génolhac', 44.3481, 3.9497),
(124, 'Goudargues', 44.2158, 4.4661),
(125, 'Issirac', 44.2739, 4.4847),
(126, 'Jonquières-Saint-Vincent', 43.8286, 4.5628),
(127, 'Junas', 43.7694, 4.1228),
(128, 'La Bastide-d''Engras', 44.0953, 4.4789),
(129, 'La Bruguière', 44.1128, 4.4139),
(130, 'La Cadière-et-Cambo', 43.9581, 3.8086),
(131, 'La Calmette', 43.9244, 4.2647),
(132, 'La Capelle-et-Masmolène', 44.0519, 4.5333),
(133, 'La Grand-Combe', 44.2114, 4.0294),
(134, 'La Roque-sur-Cèze', 44.1939, 4.5194),
(135, 'La Rouvière', 43.9303, 4.2367),
(136, 'La Vernarède', 44.2892, 4.0094),
(137, 'Lamelouze', 44.1981, 3.9614),
(138, 'Langlade', 43.8047, 4.2503),
(139, 'Lanuéjols', 44.1306, 3.3844),
(140, 'Lasalle', 44.0469, 3.8542),
(141, 'Laudun-l''Ardoise', 44.1050, 4.6578),
(142, 'Laval-Pradel', 44.2289, 4.0581),
(143, 'Laval-Saint-Roman', 44.2989, 4.5067),
(144, 'Le Cailar', 43.6758, 4.2361),
(145, 'Le Garn', 44.3069, 4.4728),
(146, 'Le Grau-du-Roi', 43.5386, 4.1364),
(147, 'Le Martinet', 44.2542, 4.0861),
(148, 'Le Pin', 44.0906, 4.5403),
(149, 'Le Vigan', 43.9919, 3.6056),
(150, 'Lecques', 43.8386, 4.0600),
(151, 'Lédignan', 43.9889, 4.1056),
(152, 'Lédenon', 43.9153, 4.5094),
(153, 'Les Angles', 43.9547, 4.7667),
(154, 'Les Mages', 44.2275, 4.1667),
(155, 'Les Plans', 44.1403, 4.2053),
(156, 'Les Plantiers', 44.1161, 3.7233),
(157, 'Les Salles-du-Gardon', 44.2067, 4.0347),
(158, 'L''Estréchure', 44.1061, 3.7850),
(159, 'Lézan', 44.0131, 4.0511),
(160, 'Liouc', 43.8894, 3.9978),
(161, 'Lirac', 44.0361, 4.6903),
(162, 'Logrian-Florian', 43.9544, 4.0281),
(163, 'Lussan', 44.1531, 4.3661),
(164, 'Malons-et-Elze', 44.4178, 4.0239),
(165, 'Mandagout', 44.0203, 3.6239),
(166, 'Manduel', 43.8186, 4.4736),
(167, 'Marguerittes', 43.8603, 4.4442),
(168, 'Martignargues', 44.0439, 4.1786),
(169, 'Maruéjols-lès-Gardon', 44.0061, 4.1322),
(170, 'Massanes', 44.0189, 4.1206),
(171, 'Massillargues-Attuech', 44.0156, 4.0239),
(172, 'Mauressargues', 43.9369, 4.1322),
(173, 'Méjannes-le-Clap', 44.2256, 4.3469),
(174, 'Méjannes-lès-Alès', 44.1003, 4.1656),
(175, 'Meynes', 43.8825, 4.5614),
(176, 'Meyrannes', 44.2719, 4.1658),
(177, 'Mialet', 44.1114, 3.9436),
(178, 'Milhaud', 43.7908, 4.3075),
(179, 'Molières-Cavaillac', 43.9756, 3.5758),
(180, 'Molières-sur-Cèze', 44.2594, 4.1167),
(181, 'Monoblet', 43.9983, 3.8850),
(182, 'Mons', 44.1153, 4.1753),
(183, 'Montagnac', 43.9378, 4.1489),
(184, 'Montaren-et-Saint-Médiers', 44.0303, 4.3794),
(185, 'Montclus', 44.2608, 4.4197),
(186, 'Montdardier', 43.9278, 3.5919),
(187, 'Monteils', 44.0889, 4.1819),
(188, 'Montfaucon', 44.0744, 4.7539),
(189, 'Montfrin', 43.8769, 4.5931),
(190, 'Montignargues', 43.9317, 4.1972),
(191, 'Montmirat', 43.8758, 4.1294),
(192, 'Montpezat', 43.8511, 4.1567),
(193, 'Moulézan', 43.9347, 4.1031),
(194, 'Moussac', 43.9817, 4.2286),
(195, 'Mus', 43.7400, 4.2006),
(196, 'Nages-et-Solorgues', 43.7911, 4.2300),
(197, 'Navacelles', 44.1636, 4.2414),
(198, 'Ners', 44.0264, 4.1583),
(199, 'Nîmes', 43.8367, 4.3601),
(200, 'Orsan', 44.1328, 4.6661),
(201, 'Orthoux-Sérignac-Quilhan', 43.8936, 4.0581),
(202, 'Parignargues', 43.8744, 4.2100),
(203, 'Peyremale', 44.3025, 4.0669),
(204, 'Peyrolles-en-Cévennes', 44.1119, 3.8350),
(205, 'Pommiers', 43.9561, 3.6064),
(206, 'Pompignan', 43.8939, 3.8558),
(207, 'Pont-Saint-Esprit', 44.2569, 4.6486),
(208, 'Ponteils-et-Brésis', 44.4025, 3.9756),
(209, 'Portes', 44.2708, 4.0206),
(210, 'Potelières', 44.1964, 4.1856),
(211, 'Pougnadoresse', 44.0919, 4.5061),
(212, 'Poulx', 43.9111, 4.4239),
(213, 'Pouzilhac', 44.0419, 4.5800),
(214, 'Puechredon', 43.9589, 4.0481),
(215, 'Pujaut', 44.0047, 4.7744),
(216, 'Quissac', 43.9097, 3.9986),
(217, 'Redessan', 43.8317, 4.4969),
(218, 'Remoulins', 43.9394, 4.5619),
(219, 'Revens', 44.0875, 3.2975),
(220, 'Ribaute-les-Tavernes', 44.0383, 4.0819),
(221, 'Rivières', 44.2269, 4.2756),
(222, 'Robiac-Rochessadoule', 44.2750, 4.0933),
(223, 'Rochefort-du-Gard', 43.9742, 4.6903),
(224, 'Rochegude', 44.2406, 4.2964),
(225, 'Rodilhan', 43.8267, 4.4331),
(226, 'Rogues', 43.8886, 3.5722),
(227, 'Roquedur', 43.9750, 3.6756),
(228, 'Roquemaure', 44.0517, 4.7783),
(229, 'Rousson', 44.1789, 4.1489),
(230, 'Sabran', 44.1506, 4.5478),
(231, 'Saint-Alexandre', 44.2281, 4.6214),
(232, 'Saint-Ambroix', 44.2606, 4.1978),
(233, 'Saint-André-de-Majencoules', 44.0281, 3.6736),
(234, 'Saint-André-de-Roquepertuis', 44.2414, 4.4561),
(235, 'Saint-André-de-Valborgne', 44.1564, 3.6836),
(236, 'Saint-André-d''Olérargues', 44.1619, 4.4836),
(237, 'Saint-Bauzély', 43.9194, 4.1972),
(238, 'Saint-Bénézet', 43.9939, 4.1369),
(239, 'Saint-Bonnet-de-Salendrinque', 44.0319, 3.8669),
(240, 'Saint-Bonnet-du-Gard', 43.9267, 4.5481),
(241, 'Saint-Brès', 44.2772, 4.1975),
(242, 'Saint-Bresson', 43.9539, 3.6458),
(243, 'Saint-Césaire-de-Gauzignan', 44.0297, 4.2053),
(244, 'Saint-Chaptes', 43.9717, 4.2797),
(245, 'Saint-Christol-de-Rodières', 44.2683, 4.5139),
(246, 'Saint-Christol-lez-Alès', 44.0844, 4.0769),
(247, 'Saint-Clément', 43.8314, 4.0272),
(248, 'Saint-Côme-et-Maruéjols', 43.8261, 4.2019),
(249, 'Saint-Denis', 44.2333, 4.2519),
(250, 'Saint-Dézéry', 44.0014, 4.2703),
(251, 'Saint-Dionisy', 43.8053, 4.2289),
(252, 'Saint-Étienne-de-l''Olm', 44.0586, 4.1847),
(253, 'Saint-Étienne-des-Sorts', 44.1861, 4.7064),
(254, 'Saint-Félix-de-Pallières', 44.0231, 3.8994),
(255, 'Saint-Florent-sur-Auzonnet', 44.2414, 4.1114),
(256, 'Saint-Geniès-de-Comolas', 44.0664, 4.7219),
(257, 'Saint-Geniès-de-Malgoirès', 43.9456, 4.2161),
(258, 'Saint-Gervais', 44.1833, 4.5789),
(259, 'Saint-Gervasy', 43.8775, 4.4689),
(260, 'Saint-Gilles', 43.6778, 4.4311),
(261, 'Saint-Hilaire-de-Brethmas', 44.0811, 4.1256),
(262, 'Saint-Hilaire-d''Ozilhan', 43.9708, 4.5919),
(263, 'Saint-Hippolyte-de-Caton', 44.0706, 4.2039),
(264, 'Saint-Hippolyte-de-Montaigu', 44.0322, 4.4922),
(265, 'Saint-Hippolyte-du-Fort', 43.9658, 3.8564),
(266, 'Saint-Jean-de-Ceyrargues', 44.0522, 4.2261),
(267, 'Saint-Jean-de-Crieulon', 43.9736, 3.9936),
(268, 'Saint-Jean-de-Maruéjols-et-Avéjan', 44.2578, 4.2942),
(269, 'Saint-Jean-de-Serres', 43.9936, 4.0703),
(270, 'Saint-Jean-de-Valériscle', 44.2333, 4.1422),
(271, 'Saint-Jean-du-Gard', 44.1047, 3.8861),
(272, 'Saint-Jean-du-Pin', 44.1167, 4.0506),
(273, 'Saint-Julien-de-Cassagnas', 44.2108, 4.1986),
(274, 'Saint-Julien-de-la-Nef', 43.9653, 3.6819),
(275, 'Saint-Julien-de-Peyrolas', 44.2878, 4.5653),
(276, 'Saint-Julien-les-Rosiers', 44.1742, 4.1003),
(277, 'Saint-Just-et-Vacquières', 44.1278, 4.2256),
(278, 'Saint-Laurent-d''Aigouze', 43.6347, 4.1956),
(279, 'Saint-Laurent-de-Carnols', 44.2122, 4.5303),
(280, 'Saint-Laurent-des-Arbres', 44.0550, 4.7000),
(281, 'Saint-Laurent-la-Vernède', 44.1053, 4.4581),
(282, 'Saint-Laurent-le-Minier', 43.9325, 3.6547),
(283, 'Saint-Mamert-du-Gard', 43.8872, 4.1886),
(284, 'Saint-Marcel-de-Careiret', 44.1425, 4.4878),
(285, 'Saint-Martial', 44.0342, 3.7364),
(286, 'Saint-Martin-de-Valgalgues', 44.1619, 4.0825),
(287, 'Saint-Maurice-de-Cazevieille', 44.0319, 4.2331),
(288, 'Saint-Maximin', 43.9942, 4.4508),
(289, 'Saint-Michel-d''Euzet', 44.2019, 4.5444),
(290, 'Saint-Nazaire', 44.1978, 4.6253),
(291, 'Saint-Nazaire-des-Gardies', 43.9794, 4.0178),
(292, 'Saint-Paulet-de-Caisson', 44.2636, 4.5975),
(293, 'Saint-Paul-la-Coste', 44.1503, 3.9694),
(294, 'Saint-Paul-les-Fonts', 44.0831, 4.6147),
(295, 'Saint-Pons-la-Calm', 44.1025, 4.5572),
(296, 'Saint-Privat-de-Champclos', 44.2836, 4.3586),
(297, 'Saint-Privat-des-Vieux', 44.1442, 4.1292),
(298, 'Saint-Quentin-la-Poterie', 44.0453, 4.4414),
(299, 'Saint-Roman-de-Codières', 44.0022, 3.7781),
(300, 'Saint-Sauveur-Camprieu', 44.1153, 3.4775),
(301, 'Saint-Sébastien-d''Aigrefeuille', 44.1072, 3.9947),
(302, 'Saint-Siffret', 44.0175, 4.4664),
(303, 'Saint-Théodorit', 43.9419, 4.0825),
(304, 'Saint-Victor-de-Malcap', 44.2475, 4.2211),
(305, 'Saint-Victor-des-Oules', 44.0419, 4.4819),
(306, 'Saint-Victor-la-Coste', 44.0619, 4.6425),
(307, 'Sainte-Anastasie', 43.9356, 4.3228),
(308, 'Sainte-Cécile-d''Andorge', 44.2519, 3.9761),
(309, 'Sainte-Croix-de-Caderle', 44.0706, 3.8644),
(310, 'Salazac', 44.2603, 4.5256),
(311, 'Salindres', 44.1708, 4.1578),
(312, 'Salinelles', 43.8133, 4.0650),
(313, 'Sanilhac-Sagriès', 43.9553, 4.4239),
(314, 'Sardan', 43.8731, 4.0419),
(315, 'Saumane', 44.1200, 3.7633),
(316, 'Sauve', 43.9419, 3.9489),
(317, 'Sauveterre', 44.0242, 4.7889),
(318, 'Sauzet', 43.9628, 4.2128),
(319, 'Savignargues', 43.9625, 4.0853),
(320, 'Saze', 43.9419, 4.6819),
(321, 'Sénéchas', 44.3256, 4.0278),
(322, 'Sernhac', 43.9114, 4.5522),
(323, 'Servas', 44.1394, 4.1722),
(324, 'Serviers-et-Labaume', 44.0369, 4.3556),
(325, 'Seynes', 44.1156, 4.2836),
(326, 'Sommières', 43.7844, 4.0906),
(327, 'Soudorgues', 44.0653, 3.8300),
(328, 'Soustelle', 44.1764, 4.0108),
(329, 'Souvignargues', 43.8139, 4.1228),
(330, 'Sumène', 43.9806, 3.7156),
(331, 'Tavel', 44.0114, 4.7003),
(332, 'Tharaux', 44.2422, 4.3119),
(333, 'Théziers', 43.9000, 4.6203),
(334, 'Thoiras', 44.0656, 3.9278),
(335, 'Tornac', 44.0233, 3.9967),
(336, 'Tresques', 44.1069, 4.5872),
(337, 'Trèves', 44.0781, 3.3886),
(338, 'Uchaud', 43.7567, 4.2692),
(339, 'Uzès', 44.0122, 4.4197),
(340, 'Vabres', 44.0303, 3.8903),
(341, 'Val-d''Aigoual', 44.0861, 3.6353),
(342, 'Vallabrègues', 43.8531, 4.6275),
(343, 'Vallabrix', 44.0603, 4.4786),
(344, 'Vallérargues', 44.1322, 4.3489),
(345, 'Valliguières', 44.0069, 4.5789),
(346, 'Vauvert', 43.6936, 4.2758),
(347, 'Vénéjan', 44.1969, 4.6578),
(348, 'Verfeuil', 44.1731, 4.4481),
(349, 'Vergèze', 43.7436, 4.2197),
(350, 'Vers-Pont-du-Gard', 43.9681, 4.5244),
(351, 'Vestric-et-Candiac', 43.7406, 4.2589),
(352, 'Vézénobres', 44.0531, 4.1369),
(353, 'Vic-le-Fesq', 43.8694, 4.0819),
(354, 'Villeneuve-lès-Avignon', 43.9661, 4.7964),
(355, 'Villevieille', 43.7889, 4.0964),
(356, 'Vissec', 43.9006, 3.4594),
(357, 'Aix-en-Provence', 43.5297, 5.4474),
(358, 'Allauch', 43.3361, 5.4822),
(359, 'Alleins', 43.7039, 5.1628),
(360, 'Arles', 43.6766, 4.6278),
(361, 'Aubagne', 43.2928, 5.5708),
(362, 'Aureille', 43.7081, 4.9464),
(363, 'Auriol', 43.3694, 5.6311),
(364, 'Aurons', 43.6661, 5.1578),
(365, 'Barbentane', 43.8997, 4.7478),
(366, 'Beaurecueil', 43.5117, 5.5444),
(367, 'Belcodène', 43.4267, 5.5889),
(368, 'Berre-l''Étang', 43.4753, 5.1678),
(369, 'Bouc-Bel-Air', 43.4547, 5.4144),
(370, 'Boulbon', 43.8622, 4.6936),
(371, 'Cabannes', 43.8603, 4.9508),
(372, 'Cabriès', 43.4419, 5.3803),
(373, 'Cadolive', 43.3947, 5.5483),
(374, 'Carnoux-en-Provence', 43.2556, 5.5653),
(375, 'Carry-le-Rouet', 43.3319, 5.1519),
(376, 'Cassis', 43.2144, 5.5372),
(377, 'Ceyreste', 43.2142, 5.6294),
(378, 'Charleval', 43.7192, 5.2458),
(379, 'Châteauneuf-le-Rouge', 43.4903, 5.5697),
(380, 'Châteauneuf-les-Martigues', 43.3831, 5.1647),
(381, 'Châteaurenard', 43.8831, 4.8553),
(382, 'Cornillon-Confoux', 43.5625, 5.0717),
(383, 'Coudoux', 43.5586, 5.2481),
(384, 'Cuges-les-Pins', 43.2764, 5.7006),
(385, 'Éguilles', 43.5689, 5.3542),
(386, 'Ensuès-la-Redonne', 43.3561, 5.2039),
(387, 'Eygalières', 43.7611, 4.9503),
(388, 'Eyguières', 43.6950, 5.0311),
(389, 'Eyragues', 43.8414, 4.8414),
(390, 'Fontvieille', 43.7269, 4.7089),
(391, 'Fos-sur-Mer', 43.4381, 4.9447),
(392, 'Fuveau', 43.4525, 5.5619),
(393, 'Gardanne', 43.4547, 5.4764),
(394, 'Gémenos', 43.2961, 5.6269),
(395, 'Gignac-la-Nerthe', 43.3933, 5.2356),
(396, 'Grans', 43.6086, 5.0631),
(397, 'Graveson', 43.8511, 4.7736),
(398, 'Gréasque', 43.4328, 5.5433),
(399, 'Istres', 43.5150, 4.9875),
(400, 'Jouques', 43.6369, 5.6369),
(401, 'La Barben', 43.6294, 5.1767),
(402, 'La Bouilladisse', 43.3953, 5.5956),
(403, 'La Ciotat', 43.1744, 5.6050),
(404, 'La Destrousse', 43.3761, 5.6064),
(405, 'La Fare-les-Oliviers', 43.5517, 5.1947),
(406, 'La Penne-sur-Huveaune', 43.2819, 5.5156),
(407, 'La Roque-d''Anthéron', 43.7147, 5.3119),
(408, 'Lamanon', 43.7022, 5.0867),
(409, 'Lambesc', 43.6539, 5.2619),
(410, 'Lançon-Provence', 43.5925, 5.1281),
(411, 'Le Puy-Sainte-Réparade', 43.6631, 5.4369),
(412, 'Le Rove', 43.3689, 5.2503),
(413, 'Le Tholonet', 43.5219, 5.5111),
(414, 'Les Baux-de-Provence', 43.7442, 4.7953),
(415, 'Les Pennes-Mirabeau', 43.4103, 5.3094),
(416, 'Maillane', 43.8325, 4.7822),
(417, 'Mallemort', 43.7311, 5.1794),
(418, 'Marignane', 43.4158, 5.2147),
(419, 'Marseille', 43.2965, 5.3698),
(420, 'Martigues', 43.4053, 5.0475),
(421, 'Mas-Blanc-des-Alpilles', 43.7897, 4.8572),
(422, 'Maussane-les-Alpilles', 43.7219, 4.8042),
(423, 'Meyrargues', 43.6356, 5.5283),
(424, 'Meyreuil', 43.4864, 5.4947),
(425, 'Mimet', 43.4136, 5.5056),
(426, 'Miramas', 43.5819, 5.0014),
(427, 'Mollégès', 43.8058, 4.9489),
(428, 'Mouriès', 43.6894, 4.8711),
(429, 'Noves', 43.8769, 4.9014),
(430, 'Orgon', 43.7914, 5.0389),
(431, 'Paradou', 43.7214, 4.7881),
(432, 'Pélissanne', 43.6317, 5.1506),
(433, 'Peynier', 43.4472, 5.6417),
(434, 'Peypin', 43.3858, 5.5789),
(435, 'Peyrolles-en-Provence', 43.6458, 5.5850),
(436, 'Plan-de-Cuques', 43.3472, 5.4631),
(437, 'Plan-d''Orgon', 43.8103, 5.0011),
(438, 'Port-de-Bouc', 43.4050, 4.9856),
(439, 'Port-Saint-Louis-du-Rhône', 43.3875, 4.8044),
(440, 'Puyloubier', 43.5253, 5.6775),
(441, 'Rognac', 43.4878, 5.2322),
(442, 'Rognes', 43.6644, 5.3472),
(443, 'Rognonas', 43.8994, 4.8047),
(444, 'Roquefort-la-Bédoule', 43.2475, 5.5914),
(445, 'Roquevaire', 43.3494, 5.6047),
(446, 'Rousset', 43.4822, 5.6222),
(447, 'Saint-Andiol', 43.8358, 4.9447),
(448, 'Saint-Antonin-sur-Bayon', 43.5192, 5.5831),
(449, 'Saint-Cannat', 43.6214, 5.2981),
(450, 'Saint-Chamas', 43.5503, 5.0347),
(451, 'Saint-Estève-Janson', 43.6861, 5.3947),
(452, 'Saint-Étienne-du-Grès', 43.7806, 4.7256),
(453, 'Saint-Marc-Jaumegarde', 43.5478, 5.5247),
(454, 'Saint-Martin-de-Crau', 43.6397, 4.8119),
(455, 'Saint-Mitre-les-Remparts', 43.4553, 5.0144),
(456, 'Saint-Paul-lès-Durance', 43.6869, 5.7069),
(457, 'Saint-Pierre-de-Mézoargues', 43.8586, 4.6611),
(458, 'Saint-Rémy-de-Provence', 43.7892, 4.8317),
(459, 'Saint-Savournin', 43.4064, 5.5278),
(460, 'Saint-Victoret', 43.4214, 5.2333),
(461, 'Saintes-Maries-de-la-Mer', 43.4519, 4.4278),
(462, 'Salon-de-Provence', 43.6406, 5.0972),
(463, 'Sausset-les-Pins', 43.3322, 5.1142),
(464, 'Sénas', 43.7447, 5.0789),
(465, 'Septèmes-les-Vallons', 43.3983, 5.3661),
(466, 'Simiane-Collongue', 43.4311, 5.4328),
(467, 'Tarascon', 43.8056, 4.6603),
(468, 'Trets', 43.4467, 5.6850),
(469, 'Vauvenargues', 43.5553, 5.6028),
(470, 'Velaux', 43.5222, 5.2542),
(471, 'Venelles', 43.5978, 5.4819),
(472, 'Ventabren', 43.5392, 5.2931),
(473, 'Vernègues', 43.6864, 5.1714),
(474, 'Verquières', 43.8397, 4.9183),
(475, 'Vitrolles', 43.4597, 5.2489);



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