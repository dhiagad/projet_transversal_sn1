-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1:3306
-- Généré le : lun. 07 déc. 2026 à 08:49
-- Version du serveur : 8.4.7
-- Version de PHP : 8.3.28

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `pendu`
--

-- --------------------------------------------------------

--
-- Structure de la table `difficulty`
--

DROP TABLE IF EXISTS `difficulty`;
CREATE TABLE IF NOT EXISTS `difficulty` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(6) COLLATE utf8mb4_unicode_ci NOT NULL,
  `color` varchar(7) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '#FFFFFF',
  `nb_lettre` int NOT NULL,
  `multiplicateur` int NOT NULL DEFAULT '1',
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `difficulty`
--

INSERT INTO `difficulty` (`id`, `name`, `color`, `nb_lettre`, `multiplicateur`) VALUES
(1, 'easy', '#55A867', 2, 1),
(2, 'medium', '#F0B200', 1, 2),
(3, 'hard', '#D12E3C', 0, 3);

-- --------------------------------------------------------

--
-- Structure de la table `games`
--

DROP TABLE IF EXISTS `games`;
CREATE TABLE IF NOT EXISTS `games` (
  `id` int NOT NULL AUTO_INCREMENT,
  `word` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `difficulty` varchar(6) COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempts` int NOT NULL,
  `victory` tinyint(1) NOT NULL,
  `points` int NOT NULL,
  `created_at` datetime NOT NULL,
  `username` varchar(64) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=20 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `games`
--

INSERT INTO `games` (`id`, `word`, `difficulty`, `attempts`, `victory`, `points`, `created_at`, `username`) VALUES
(1, 'GOMME', 'easy', 0, 1, 9, '2026-12-02 11:05:11', 'eliot'),
(2, 'FAUTEUIL', 'easy', 0, 1, 14, '2026-12-02 11:05:43', 'eliot'),
(3, 'NOMBREUX', 'hard', 0, 1, 33, '2026-12-02 11:06:44', 'eliot'),
(4, 'FOURCHETTE', 'medium', 0, 0, -20, '2026-12-02 11:07:25', 'eliot'),
(5, 'NOMBREUX', 'hard', 4, 1, 30, '2026-12-02 11:15:47', 'eliot'),
(6, 'CHANTIER', 'hard', 2, 1, 36, '2026-12-02 11:16:26', 'eliot'),
(7, 'MANDARINE', 'medium', 6, 0, -18, '2026-12-02 13:13:12', 'test'),
(8, 'HERBE', 'easy', 6, 0, -5, '2026-12-07 09:10:56', 'test'),
(9, 'BALLON', 'easy', 6, 0, -6, '2026-12-07 09:11:36', 'test'),
(10, 'SOURIS', 'easy', 6, 0, -6, '2026-12-07 09:12:22', 'test'),
(11, 'LUTTE', 'easy', 1, 1, 10, '2026-12-07 09:12:32', 'test'),
(12, 'BONJOUR', 'easy', 0, 1, 13, '2026-12-07 09:12:45', 'test'),
(13, 'PARAPLUIE', 'medium', 2, 1, 26, '2026-12-07 09:13:27', 'test'),
(14, 'ECOLE', 'easy', 5, 1, 6, '2026-12-07 09:15:47', 'test'),
(15, 'ECOLE', 'easy', 0, 1, 11, '2026-12-07 09:23:47', 'test'),
(16, 'ECOLE', 'easy', 0, 1, 13, '2026-12-07 09:31:52', 'test'),
(17, 'ECOLE', 'easy', 0, 1, 13, '2026-12-07 09:32:31', 'test'),
(18, 'CAROTTE', 'easy', 8, 0, -7, '2026-12-07 09:35:19', 'test'),
(19, 'IMPRIMANTE', 'medium', 8, 0, -20, '2026-12-07 09:42:16', 'test');

-- --------------------------------------------------------

--
-- Structure de la table `users`
--

DROP TABLE IF EXISTS `users`;
CREATE TABLE IF NOT EXISTS `users` (
  `id` int NOT NULL AUTO_INCREMENT,
  `username` varchar(64) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `password` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` date NOT NULL,
  `score` int NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=15 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `users`
--

INSERT INTO `users` (`id`, `username`, `email`, `password`, `created_at`, `score`) VALUES
(8, 'test', 'test@test.com', '$2y$10$.uMrVQu8PJQkJS3zn0yCje2E/amf1YEC8YSZJYsr7Enl67u5WwKT2', '2026-11-14', 30),
(13, 'eliot', 'eliot@test.com', '$2y$10$2q56h2LTrDxpTXWrgIK1WeSmwvmFFUjqFQai40eSEvgMXAu8xI1eG', '2026-12-02', 102),
(14, 'UTILISATUEUR', 'mail@mail.com', '$2y$10$YwXvYuGjGoW4KGlCsvJ0feywUCIHUorfWv3YnLhHh83xjDQBOnH.K', '2026-12-02', 0);

-- --------------------------------------------------------

--
-- Structure de la table `words`
--

DROP TABLE IF EXISTS `words`;
CREATE TABLE IF NOT EXISTS `words` (
  `id` int NOT NULL AUTO_INCREMENT,
  `word` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `difficulty` varchar(6) COLLATE utf8mb4_unicode_ci NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=163 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `words`
--

INSERT INTO `words` (`id`, `word`, `difficulty`) VALUES
(1, 'crocodile', 'medium'),
(2, 'apocalypse', 'hard'),
(3, 'colle', 'easy'),
(4, 'ballon', 'easy'),
(5, 'pomme', 'easy'),
(6, 'tomate', 'easy'),
(7, 'cerise', 'easy'),
(8, 'poisson', 'easy'),
(9, 'souris', 'easy'),
(10, 'ecole', 'easy'),
(11, 'canard', 'easy'),
(12, 'lionne', 'easy'),
(13, 'banane', 'easy'),
(14, 'carotte', 'easy'),
(15, 'salade', 'easy'),
(16, 'poulpe', 'easy'),
(17, 'mouton', 'easy'),
(18, 'chatte', 'easy'),
(19, 'tortue', 'easy'),
(20, 'verte', 'easy'),
(21, 'cartable', 'easy'),
(22, 'gomme', 'easy'),
(23, 'trousse', 'easy'),
(24, 'tableau', 'easy'),
(25, 'fenetre', 'easy'),
(26, 'cuisine', 'easy'),
(27, 'couloir', 'easy'),
(28, 'miroir', 'easy'),
(29, 'fauteuil', 'easy'),
(30, 'assiette', 'easy'),
(31, 'arbre', 'easy'),
(32, 'herbe', 'easy'),
(33, 'riviere', 'easy'),
(34, 'montagne', 'easy'),
(35, 'bonjour', 'easy'),
(36, 'pizza', 'easy'),
(37, 'chocolat', 'easy'),
(38, 'bonnet', 'easy'),
(39, 'chemise', 'easy'),
(40, 'manteau', 'easy'),
(41, 'pantalon', 'easy'),
(42, 'echarpe', 'easy'),
(43, 'football', 'easy'),
(44, 'tennis', 'easy'),
(45, 'bateau', 'easy'),
(46, 'poupee', 'easy'),
(47, 'puzzle', 'easy'),
(48, 'lettre', 'easy'),
(49, 'cuillere', 'easy'),
(50, 'fusee', 'easy'),
(51, 'feuille', 'easy'),
(52, 'cabane', 'easy'),
(53, 'bulle', 'easy'),
(54, 'ballot', 'easy'),
(55, 'balle', 'easy'),
(56, 'lutte', 'easy'),
(57, 'ordinateur', 'medium'),
(58, 'parapluie', 'medium'),
(59, 'croissant', 'medium'),
(60, 'boulangerie', 'medium'),
(61, 'pharmacie', 'medium'),
(62, 'hirondelle', 'medium'),
(63, 'astronaute', 'medium'),
(64, 'tournesol', 'medium'),
(65, 'papillon', 'medium'),
(66, 'kangourou', 'medium'),
(67, 'helicoptere', 'medium'),
(68, 'chandelier', 'medium'),
(69, 'calendrier', 'medium'),
(70, 'fourchette', 'medium'),
(71, 'ambulance', 'medium'),
(72, 'chevalier', 'medium'),
(73, 'dentifrice', 'medium'),
(74, 'aspirateur', 'medium'),
(75, 'grenouille', 'medium'),
(76, 'fromagerie', 'medium'),
(77, 'cheminee', 'medium'),
(78, 'perroquet', 'medium'),
(79, 'elephant', 'medium'),
(80, 'rhinoceros', 'medium'),
(81, 'flamant', 'medium'),
(82, 'autruche', 'medium'),
(83, 'moustique', 'medium'),
(84, 'scorpion', 'medium'),
(85, 'mandarine', 'medium'),
(86, 'artichaut', 'medium'),
(87, 'aubergine', 'medium'),
(88, 'concombre', 'medium'),
(89, 'courgette', 'medium'),
(90, 'champignon', 'medium'),
(91, 'spaghetti', 'medium'),
(92, 'hamburger', 'medium'),
(93, 'universite', 'medium'),
(94, 'geographie', 'medium'),
(95, 'vacances', 'medium'),
(96, 'aventure', 'medium'),
(97, 'mystere', 'medium'),
(98, 'sorciere', 'medium'),
(99, 'princesse', 'medium'),
(100, 'aventurier', 'medium'),
(101, 'explorateur', 'medium'),
(102, 'television', 'medium'),
(103, 'imprimante', 'medium'),
(104, 'musicien', 'medium'),
(105, 'chanteuse', 'medium'),
(106, 'guitariste', 'medium'),
(107, 'saxophone', 'medium'),
(108, 'algorithme', 'hard'),
(109, 'dinosaure', 'hard'),
(110, 'sympathique', 'hard'),
(111, 'hypnotique', 'hard'),
(112, 'journalisme', 'hard'),
(113, 'journaliste', 'hard'),
(114, 'trampoline', 'hard'),
(115, 'monarchie', 'hard'),
(116, 'chronique', 'hard'),
(117, 'hydromel', 'hard'),
(118, 'harmonique', 'hard'),
(119, 'gymnaste', 'hard'),
(120, 'mouchard', 'hard'),
(121, 'nombreux', 'hard'),
(122, 'voyageur', 'hard'),
(123, 'plombier', 'hard'),
(124, 'diplomate', 'hard'),
(125, 'bouclier', 'hard'),
(126, 'pyramide', 'hard'),
(127, 'laborieux', 'hard'),
(128, 'parchemin', 'hard'),
(129, 'calomnie', 'hard'),
(130, 'volcanique', 'hard'),
(131, 'dictaphone', 'hard'),
(132, 'triangle', 'hard'),
(133, 'pyromane', 'hard'),
(134, 'nostalgique', 'hard'),
(135, 'marquise', 'hard'),
(136, 'dynamite', 'hard'),
(137, 'chrysalide', 'hard'),
(138, 'plaidoyer', 'hard'),
(139, 'chantier', 'hard'),
(140, 'boulanger', 'hard'),
(141, 'chapitre', 'hard'),
(142, 'escargot', 'hard'),
(143, 'chimpanze', 'hard'),
(144, 'framboise', 'hard'),
(145, 'sandwich', 'hard'),
(146, 'dauphine', 'hard'),
(147, 'lampiste', 'hard'),
(148, 'cambusier', 'hard'),
(149, 'conjugal', 'hard'),
(150, 'blindage', 'hard'),
(151, 'gracieux', 'hard'),
(152, 'autrefois', 'hard'),
(153, 'polygame', 'hard'),
(154, 'dysharmonie', 'hard'),
(155, 'bourgade', 'hard'),
(156, 'laryngite', 'hard'),
(157, 'cheminot', 'hard'),
(158, 'lamproie', 'hard'),
(159, 'dialogue', 'hard'),
(160, 'manuscrit', 'hard'),
(161, 'orphelin', 'hard'),
(162, 'chaudron', 'hard');
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
