-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1:3306
-- Généré le : mer. 07 jan. 2026 à 23:42
-- Version du serveur : 9.1.0
-- Version de PHP : 8.3.14

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `astuschool`
--

-- --------------------------------------------------------

--
-- Structure de la table `as_amitie`
--

DROP TABLE IF EXISTS `as_amitie`;
CREATE TABLE IF NOT EXISTS `as_amitie` (
  `id_user1` int NOT NULL,
  `id_user2` int NOT NULL,
  PRIMARY KEY (`id_user1`,`id_user2`),
  KEY `id_user2` (`id_user2`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Structure de la table `as_appartient_groupe`
--

DROP TABLE IF EXISTS `as_appartient_groupe`;
CREATE TABLE IF NOT EXISTS `as_appartient_groupe` (
  `id_user` int DEFAULT NULL,
  `id_group` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Structure de la table `as_a_consulte`
--

DROP TABLE IF EXISTS `as_a_consulte`;
CREATE TABLE IF NOT EXISTS `as_a_consulte` (
  `id_user` int NOT NULL,
  `id_doc` int NOT NULL,
  `date_consult` date NOT NULL,
  PRIMARY KEY (`id_user`,`id_doc`),
  KEY `id_doc` (`id_doc`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Déchargement des données de la table `as_a_consulte`
--

INSERT INTO `as_a_consulte` (`id_user`, `id_doc`, `date_consult`) VALUES
(4, 1, '2025-12-14'),
(4, 18, '2025-12-11');

-- --------------------------------------------------------

--
-- Structure de la table `as_a_planifie`
--

DROP TABLE IF EXISTS `as_a_planifie`;
CREATE TABLE IF NOT EXISTS `as_a_planifie` (
  `id_slot` int NOT NULL,
  `id_user` int NOT NULL,
  `slot_name` varchar(100) NOT NULL,
  PRIMARY KEY (`id_slot`,`id_user`),
  KEY `id_user` (`id_user`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Structure de la table `as_bibliotheque`
--

DROP TABLE IF EXISTS `as_bibliotheque`;
CREATE TABLE IF NOT EXISTS `as_bibliotheque` (
  `id_biblio` int NOT NULL AUTO_INCREMENT,
  `nom` varchar(255) DEFAULT NULL,
  `adresse` varchar(255) DEFAULT NULL,
  `latitude` double(10,6) NOT NULL,
  `longitude` double(10,6) NOT NULL,
  PRIMARY KEY (`id_biblio`)
) ENGINE=InnoDB AUTO_INCREMENT=45 DEFAULT CHARSET=utf8mb3;

--
-- Déchargement des données de la table `as_bibliotheque`
--

INSERT INTO `as_bibliotheque` (`id_biblio`, `nom`, `adresse`, `latitude`, `longitude`) VALUES
(1, 'BU Sciences Doua', '20 avenue Gaston Berger, BP 72215, 69622 Villeurbanne Cedex', 45.781970, 4.870480),
(3, 'Bibliothèque du Palais', '15 quai Claude Bernard, 69007 Lyon', 45.752220, 4.837400),
(4, 'Bibliothèque du Palais', '15 quai Claude Bernard, 69007 Lyon', 45.752220, 4.837400),
(5, 'BU Chevreul', '10 rue Chevreul, 69007 Lyon', 45.749548, 4.836946),
(6, 'BU Gerland', 'Domaine de Gerland, 50 avenue Tony Garnier, 69007 Lyon', 45.756000, 4.832000),
(7, 'Sorbonne Library', 'Domaine de Gerland, 50 avenue Tony Garnier, 69007 Lyon', 45.756000, 4.832000),
(8, 'BULAC', '65, rue des Grands Moulins, 75013 Paris', 48.827080, 2.375640),
(9, 'BU Chevreul', '10 rue Chevreul, 69007 Lyon', 45.749548, 4.836946),
(10, 'BU Gerland', 'Domaine de Gerland, 50 avenue Tony Garnier, 69007 Lyon', 45.756000, 4.832000),
(11, 'Sorbonne Library', 'Domaine de Gerland, 50 avenue Tony Garnier, 69007 Lyon', 45.756000, 4.832000),
(12, 'BULAC', '65, rue des Grands Moulins, 75013 Paris', 48.827080, 2.375640),
(13, 'BU Chevreul', '10 rue Chevreul, 69007 Lyon', 45.749548, 4.836946),
(14, 'BU Gerland', 'Domaine de Gerland, 50 avenue Tony Garnier, 69007 Lyon', 45.756000, 4.832000),
(15, 'Sorbonne Library', '47, rue des Écoles, 75005 Paris', 48.849000, 2.344000),
(16, 'BULAC', '65, rue des Grands Moulins, 75013 Paris', 48.827080, 2.375640),
(17, 'BU Lille 1 – Sciences et Technologies', 'Cité Scientifique, 59655 Villeneuve-d\'Ascq', 50.610900, 3.138000),
(18, 'BU Lille 3 – Lettres et SHS', 'Domaine universitaire du Pont-de-Bois, Rue du Barreau, 59650 Villeneuve-d\'Ascq', 50.642250, 3.120420),
(19, 'BU Lille 2 – Droit & Santé', '1 Place Déliot, 59024 Lille', 50.625540, 3.062860),
(20, 'BU Toulouse Capitole', '2 Rue du Doyen-Gabriel-Marty, 31042 Toulouse', 43.604360, 1.440740),
(21, 'BU Toulouse Jean-Jaurès', '5 Allée Antonio Machado, 31100 Toulouse', 43.578360, 1.411520),
(22, 'BU Sciences Po Grenoble', '1030 Avenue Centrale, 38400 Saint-Martin-d\'Hères', 45.193200, 5.770100),
(23, 'BU Montpellier – Sciences', 'Place Eugène Bataillon, 34090 Montpellier', 43.631710, 3.861070),
(24, 'BU Nantes – Lettres et Sciences Humaines', 'Chemin de la Censive du Tertre, 44300 Nantes', 47.243320, -1.555820),
(25, 'BU Strasbourg – Esplanade', '41 Rue René Descartes, 67000 Strasbourg', 48.583970, 7.770230),
(26, 'BU Rennes 1 – Sciences', 'Campus de Beaulieu, Avenue du Général Leclerc, 35042 Rennes', 48.117300, -1.637700),
(27, 'BU Rennes 2 – Lettres et SHS', 'Place Recteur-Henri-Le-Moal, 35000 Rennes', 48.123280, -1.703540),
(28, 'BU Aix-Marseille – Saint-Charles ', '3 Place Victor Hugo, 13003 Marseille', 43.302510, 5.381310),
(29, 'BU Bordeaux Montaigne', 'Domaine Universitaire, Esplanade des Antilles, 33600 Pessac', 44.806100, -0.606670),
(30, 'BU Bordeaux Sciences Agro', '1 Cours du Général de Gaulle, 33175 Gradignan', 44.780400, -0.621700),
(31, 'BU Lille 1 – Sciences et Technologies', 'Cité Scientifique, 59655 Villeneuve-d\'Ascq', 50.610900, 3.138000),
(32, 'BU Lille 3 – Lettres et SHS', 'Domaine universitaire du Pont-de-Bois, Rue du Barreau, 59650 Villeneuve-d\'Ascq', 50.642250, 3.120420),
(33, 'BU Lille 2 – Droit & Santé', '1 Place Déliot, 59024 Lille', 50.625540, 3.062860),
(34, 'BU Toulouse Capitole', '2 Rue du Doyen-Gabriel-Marty, 31042 Toulouse', 43.604360, 1.440740),
(35, 'BU Toulouse Jean-Jaurès', '5 Allée Antonio Machado, 31100 Toulouse', 43.578360, 1.411520),
(36, 'BU Sciences Po Grenoble', '1030 Avenue Centrale, 38400 Saint-Martin-d\'Hères', 45.193200, 5.770100),
(37, 'BU Montpellier – Sciences', 'Place Eugène Bataillon, 34090 Montpellier', 43.631710, 3.861070),
(38, 'BU Nantes – Lettres et Sciences Humaines', 'Chemin de la Censive du Tertre, 44300 Nantes', 47.243320, -1.555820),
(39, 'BU Strasbourg – Esplanade', '41 Rue René Descartes, 67000 Strasbourg', 48.583970, 7.770230),
(40, 'BU Rennes 1 – Sciences', 'Campus de Beaulieu, Avenue du Général Leclerc, 35042 Rennes', 48.117300, -1.637700),
(41, 'BU Rennes 2 – Lettres et SHS', 'Place Recteur-Henri-Le-Moal, 35000 Rennes', 48.123280, -1.703540),
(42, 'BU Aix-Marseille – Saint-Charles ', '3 Place Victor Hugo, 13003 Marseille', 43.302510, 5.381310),
(43, 'BU Bordeaux Montaigne', 'Domaine Universitaire, Esplanade des Antilles, 33600 Pessac', 44.806100, -0.606670),
(44, 'BU Bordeaux Sciences Agro', '1 Cours du Général de Gaulle, 33175 Gradignan', 44.780400, -0.621700);

-- --------------------------------------------------------

--
-- Structure de la table `as_calendar_event`
--

DROP TABLE IF EXISTS `as_calendar_event`;
CREATE TABLE IF NOT EXISTS `as_calendar_event` (
  `event_id` int NOT NULL,
  `title` varchar(255) NOT NULL,
  `date` date NOT NULL,
  PRIMARY KEY (`event_id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Déchargement des données de la table `as_calendar_event`
--

INSERT INTO `as_calendar_event` (`event_id`, `title`, `date`) VALUES
(1, 'Rentrée Universitaire', '2023-09-04'),
(2, 'Partiels Semestre 1', '2023-12-18'),
(3, 'Vacances de Noël', '2023-12-23');

-- --------------------------------------------------------

--
-- Structure de la table `as_consulted`
--

DROP TABLE IF EXISTS `as_consulted`;
CREATE TABLE IF NOT EXISTS `as_consulted` (
  `user_id` int NOT NULL,
  `doc_id` int NOT NULL,
  `consult_date` datetime NOT NULL,
  PRIMARY KEY (`user_id`,`doc_id`),
  KEY `doc_id` (`doc_id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Déchargement des données de la table `as_consulted`
--

INSERT INTO `as_consulted` (`user_id`, `doc_id`, `consult_date`) VALUES
(0, 55, '2026-01-08 00:33:49');

-- --------------------------------------------------------

--
-- Structure de la table `as_creneau`
--

DROP TABLE IF EXISTS `as_creneau`;
CREATE TABLE IF NOT EXISTS `as_creneau` (
  `id_slot` int NOT NULL AUTO_INCREMENT,
  `place` varchar(100) NOT NULL,
  `day` date NOT NULL,
  `hour` varchar(10) NOT NULL,
  `type` varchar(20) NOT NULL,
  PRIMARY KEY (`id_slot`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Structure de la table `as_doc`
--

DROP TABLE IF EXISTS `as_doc`;
CREATE TABLE IF NOT EXISTS `as_doc` (
  `id_doc` int NOT NULL AUTO_INCREMENT,
  `doc_name` varchar(50) NOT NULL,
  `doc_content` varchar(500) NOT NULL,
  `author` int NOT NULL,
  `study_lvl` varchar(50) NOT NULL,
  `subject` varchar(100) NOT NULL,
  `date_doc` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_doc`)
) ENGINE=InnoDB AUTO_INCREMENT=21 DEFAULT CHARSET=latin1;

--
-- Déchargement des données de la table `as_doc`
--

INSERT INTO `as_doc` (`id_doc`, `doc_name`, `doc_content`, `author`, `study_lvl`, `subject`, `date_doc`) VALUES
(1, 'Introduction à l\'Algèbre', '', 1, 'Master', 'Mathématiques', '2023-10-01 06:30:00'),
(2, 'Le Modèle OSI', '', 1, 'Master', 'Informatique', '2023-10-02 07:15:00'),
(3, 'La Révolution Française', '', 2, 'Master', 'Histoire', '2023-10-05 12:00:00'),
(4, 'Programmation Orientée Objet', '', 1, 'Master', 'Informatique', '2023-10-10 08:45:00'),
(5, 'Droit Constitutionnel', '', 3, 'Master', 'Droit', '2023-10-12 09:00:00'),
(6, 'Chimie Organique', '', 2, 'Master', 'Chimie', '2023-10-15 14:20:00'),
(7, 'Marketing Digital', '', 1, 'Master', 'Marketing', '2023-10-18 07:00:00'),
(8, 'Philosophie de Kant', '', 3, 'Terminale', 'Philosophie', '2023-10-20 11:30:00'),
(9, 'Macroéconomie', '', 2, 'Master', 'Économie', '2023-10-22 06:00:00'),
(10, 'Bases de données SQL', '', 1, 'BTS SIO', 'Informatique', '2023-10-25 13:10:00'),
(11, 'Physique Quantique', '', 2, 'Master 1', 'Physique', '2023-10-28 08:00:00'),
(12, 'Littérature Anglaise', '', 3, 'Licence 3', 'Anglais', '2023-11-01 10:45:00'),
(13, 'Gestion de Projet Agile', '', 1, 'Master 2', 'Gestion', '2023-11-03 13:20:00'),
(14, 'Anatomie Humaine', '', 2, 'Médecine 1', 'Biologie', '2023-11-05 07:15:00'),
(15, 'Géopolitique Mondiale', '', 3, 'Terminale', 'Géographie', '2023-11-08 16:00:00'),
(16, 'Javascript Moderne', '', 1, 'BTS SIO', 'Informatique', '2023-11-10 08:30:00'),
(17, 'Comptabilité Générale', '', 2, 'BTS CG', 'Gestion', '2023-11-12 09:00:00'),
(18, 'Psychologie Cognitive', '', 3, 'Licence 2', 'Psychologie', '2023-11-15 12:00:00'),
(19, 'Algorithmique Avancée', '', 1, 'Master 1', 'Informatique', '2023-11-18 10:15:00'),
(20, 'Droit des Affaires', '', 3, 'Master 1', 'Droit', '2023-11-20 15:45:00');

-- --------------------------------------------------------

--
-- Structure de la table `as_document`
--

DROP TABLE IF EXISTS `as_document`;
CREATE TABLE IF NOT EXISTS `as_document` (
  `doc_id` int NOT NULL,
  `doc_name` varchar(50) NOT NULL,
  `author_id` int NOT NULL,
  `study_level_id` int NOT NULL,
  `subject_id` int NOT NULL,
  `doc_type_id` int NOT NULL,
  `doc_date` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `doc_content` text,
  PRIMARY KEY (`doc_id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Déchargement des données de la table `as_document`
--

INSERT INTO `as_document` (`doc_id`, `doc_name`, `author_id`, `study_level_id`, `subject_id`, `doc_type_id`, `doc_date`, `doc_content`) VALUES
(44, 'JOBV', 5, 1, 1, 1, '2025-12-24 13:05:21', 'J'),
(45, 'sfbbf', 5, 1, 1, 3, '2025-12-24 13:15:29', 'dfdbd'),
(46, 'sfbbf', 5, 1, 1, 3, '2025-12-24 13:16:51', 'dfdbd'),
(52, 'tester pour b ', 6, 1, 9, 4, '2025-12-24 13:43:08', 'b'),
(53, 'mon document ', 7, 4, 5, 1, '2025-12-26 17:08:41', 'test doc pdf'),
(54, 'sdv', 5, 1, 10, 1, '2025-12-28 12:50:46', 'sdvsvsvsvtextettetetetette'),
(55, 'test de fiche de revision', 5, 6, 8, 5, '2025-12-28 13:14:38', 'fiche de revision de francais pour le bac ');

-- --------------------------------------------------------

--
-- Structure de la table `as_doc_type`
--

DROP TABLE IF EXISTS `as_doc_type`;
CREATE TABLE IF NOT EXISTS `as_doc_type` (
  `doc_type_id` int NOT NULL,
  `doc_type_name` varchar(20) COLLATE utf8mb4_general_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `as_doc_type`
--

INSERT INTO `as_doc_type` (`doc_type_id`, `doc_type_name`) VALUES
(1, 'Cours'),
(3, 'Astuce'),
(4, 'Exercices'),
(5, 'Fiche de Revision');

-- --------------------------------------------------------

--
-- Structure de la table `as_edt`
--

DROP TABLE IF EXISTS `as_edt`;
CREATE TABLE IF NOT EXISTS `as_edt` (
  `id_sched` int NOT NULL AUTO_INCREMENT,
  PRIMARY KEY (`id_sched`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Structure de la table `as_events_calendrier`
--

DROP TABLE IF EXISTS `as_events_calendrier`;
CREATE TABLE IF NOT EXISTS `as_events_calendrier` (
  `id_event` int NOT NULL AUTO_INCREMENT,
  `titre` varchar(255) NOT NULL,
  `date` date NOT NULL,
  `heure_debut` time NOT NULL,
  `heure_fin` time NOT NULL,
  PRIMARY KEY (`id_event`)
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=latin1;

--
-- Déchargement des données de la table `as_events_calendrier`
--

INSERT INTO `as_events_calendrier` (`id_event`, `titre`, `date`, `heure_debut`, `heure_fin`) VALUES
(1, 'h', '2025-01-15', '15:00:00', '18:00:00'),
(4, 'rqhst', '2026-01-15', '10:00:00', '15:00:00'),
(7, 'rqhst', '2026-01-15', '10:00:00', '15:00:00'),
(8, 'rqhst', '2026-01-15', '10:00:00', '15:00:00'),
(9, 'rqhst', '2026-01-15', '10:00:00', '15:00:00'),
(10, 'rqhst', '2026-01-15', '10:00:00', '15:00:00'),
(11, 'maths', '2026-01-10', '18:00:00', '22:00:00'),
(12, 'maths', '2026-01-10', '18:00:00', '22:00:00');

-- --------------------------------------------------------

--
-- Structure de la table `as_friendship`
--

DROP TABLE IF EXISTS `as_friendship`;
CREATE TABLE IF NOT EXISTS `as_friendship` (
  `user_id_1` int NOT NULL,
  `user_id_2` int NOT NULL,
  PRIMARY KEY (`user_id_1`,`user_id_2`),
  KEY `user_id_2` (`user_id_2`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Structure de la table `as_friend_request`
--

DROP TABLE IF EXISTS `as_friend_request`;
CREATE TABLE IF NOT EXISTS `as_friend_request` (
  `friend_request_id` int NOT NULL,
  `requester_id` int NOT NULL,
  `receiver_id` int NOT NULL,
  PRIMARY KEY (`friend_request_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `as_groupe_revision`
--

DROP TABLE IF EXISTS `as_groupe_revision`;
CREATE TABLE IF NOT EXISTS `as_groupe_revision` (
  `id_group` int NOT NULL AUTO_INCREMENT,
  `group_name` varchar(100) NOT NULL,
  PRIMARY KEY (`id_group`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Structure de la table `as_group_member`
--

DROP TABLE IF EXISTS `as_group_member`;
CREATE TABLE IF NOT EXISTS `as_group_member` (
  `user_id` int DEFAULT NULL,
  `group_id` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Déchargement des données de la table `as_group_member`
--

INSERT INTO `as_group_member` (`user_id`, `group_id`) VALUES
(2, 1),
(2, 2),
(3, 2);

-- --------------------------------------------------------

--
-- Structure de la table `as_library`
--

DROP TABLE IF EXISTS `as_library`;
CREATE TABLE IF NOT EXISTS `as_library` (
  `library_id` int NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL,
  `latitude` double(10,6) NOT NULL,
  `longitude` double(10,6) NOT NULL,
  PRIMARY KEY (`library_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;

--
-- Déchargement des données de la table `as_library`
--

INSERT INTO `as_library` (`library_id`, `name`, `address`, `latitude`, `longitude`) VALUES
(1, 'BU Sciences Doua', '20 avenue Gaston Berger, BP 72215, 69622 Villeurbanne Cedex', 45.781970, 4.870480),
(3, 'Bibliothèque du Palais', '15 quai Claude Bernard, 69007 Lyon', 45.752220, 4.837400),
(4, 'Bibliothèque du Palais', '15 quai Claude Bernard, 69007 Lyon', 45.752220, 4.837400),
(5, 'BU Chevreul', '10 rue Chevreul, 69007 Lyon', 45.749548, 4.836946),
(6, 'BU Gerland', 'Domaine de Gerland, 50 avenue Tony Garnier, 69007 Lyon', 45.756000, 4.832000),
(7, 'Sorbonne Library', 'Domaine de Gerland, 50 avenue Tony Garnier, 69007 Lyon', 45.756000, 4.832000),
(8, 'BULAC', '65, rue des Grands Moulins, 75013 Paris', 48.827080, 2.375640),
(9, 'BU Chevreul', '10 rue Chevreul, 69007 Lyon', 45.749548, 4.836946),
(10, 'BU Gerland', 'Domaine de Gerland, 50 avenue Tony Garnier, 69007 Lyon', 45.756000, 4.832000),
(11, 'Sorbonne Library', 'Domaine de Gerland, 50 avenue Tony Garnier, 69007 Lyon', 45.756000, 4.832000),
(12, 'BULAC', '65, rue des Grands Moulins, 75013 Paris', 48.827080, 2.375640),
(13, 'BU Chevreul', '10 rue Chevreul, 69007 Lyon', 45.749548, 4.836946),
(14, 'BU Gerland', 'Domaine de Gerland, 50 avenue Tony Garnier, 69007 Lyon', 45.756000, 4.832000),
(15, 'Sorbonne Library', '47, rue des Écoles, 75005 Paris', 48.849000, 2.344000),
(16, 'BULAC', '65, rue des Grands Moulins, 75013 Paris', 48.827080, 2.375640),
(17, 'BU Lille 1 – Sciences et Technologies', 'Cité Scientifique, 59655 Villeneuve-d\'Ascq', 50.610900, 3.138000),
(18, 'BU Lille 3 – Lettres et SHS', 'Domaine universitaire du Pont-de-Bois, Rue du Barreau, 59650 Villeneuve-d\'Ascq', 50.642250, 3.120420),
(19, 'BU Lille 2 – Droit & Santé', '1 Place Déliot, 59024 Lille', 50.625540, 3.062860),
(20, 'BU Toulouse Capitole', '2 Rue du Doyen-Gabriel-Marty, 31042 Toulouse', 43.604360, 1.440740),
(21, 'BU Toulouse Jean-Jaurès', '5 Allée Antonio Machado, 31100 Toulouse', 43.578360, 1.411520),
(22, 'BU Sciences Po Grenoble', '1030 Avenue Centrale, 38400 Saint-Martin-d\'Hères', 45.193200, 5.770100),
(23, 'BU Montpellier – Sciences', 'Place Eugène Bataillon, 34090 Montpellier', 43.631710, 3.861070),
(24, 'BU Nantes – Lettres et Sciences Humaines', 'Chemin de la Censive du Tertre, 44300 Nantes', 47.243320, -1.555820),
(25, 'BU Strasbourg – Esplanade', '41 Rue René Descartes, 67000 Strasbourg', 48.583970, 7.770230),
(26, 'BU Rennes 1 – Sciences', 'Campus de Beaulieu, Avenue du Général Leclerc, 35042 Rennes', 48.117300, -1.637700),
(27, 'BU Rennes 2 – Lettres et SHS', 'Place Recteur-Henri-Le-Moal, 35000 Rennes', 48.123280, -1.703540),
(28, 'BU Aix-Marseille – Saint-Charles ', '3 Place Victor Hugo, 13003 Marseille', 43.302510, 5.381310),
(29, 'BU Bordeaux Montaigne', 'Domaine Universitaire, Esplanade des Antilles, 33600 Pessac', 44.806100, -0.606670),
(30, 'BU Bordeaux Sciences Agro', '1 Cours du Général de Gaulle, 33175 Gradignan', 44.780400, -0.621700),
(31, 'BU Lille 1 – Sciences et Technologies', 'Cité Scientifique, 59655 Villeneuve-d\'Ascq', 50.610900, 3.138000),
(32, 'BU Lille 3 – Lettres et SHS', 'Domaine universitaire du Pont-de-Bois, Rue du Barreau, 59650 Villeneuve-d\'Ascq', 50.642250, 3.120420),
(33, 'BU Lille 2 – Droit & Santé', '1 Place Déliot, 59024 Lille', 50.625540, 3.062860),
(34, 'BU Toulouse Capitole', '2 Rue du Doyen-Gabriel-Marty, 31042 Toulouse', 43.604360, 1.440740),
(35, 'BU Toulouse Jean-Jaurès', '5 Allée Antonio Machado, 31100 Toulouse', 43.578360, 1.411520),
(36, 'BU Sciences Po Grenoble', '1030 Avenue Centrale, 38400 Saint-Martin-d\'Hères', 45.193200, 5.770100),
(37, 'BU Montpellier – Sciences', 'Place Eugène Bataillon, 34090 Montpellier', 43.631710, 3.861070),
(38, 'BU Nantes – Lettres et Sciences Humaines', 'Chemin de la Censive du Tertre, 44300 Nantes', 47.243320, -1.555820),
(39, 'BU Strasbourg – Esplanade', '41 Rue René Descartes, 67000 Strasbourg', 48.583970, 7.770230),
(40, 'BU Rennes 1 – Sciences', 'Campus de Beaulieu, Avenue du Général Leclerc, 35042 Rennes', 48.117300, -1.637700),
(41, 'BU Rennes 2 – Lettres et SHS', 'Place Recteur-Henri-Le-Moal, 35000 Rennes', 48.123280, -1.703540),
(42, 'BU Aix-Marseille – Saint-Charles ', '3 Place Victor Hugo, 13003 Marseille', 43.302510, 5.381310),
(43, 'BU Bordeaux Montaigne', 'Domaine Universitaire, Esplanade des Antilles, 33600 Pessac', 44.806100, -0.606670),
(44, 'BU Bordeaux Sciences Agro', '1 Cours du Général de Gaulle, 33175 Gradignan', 44.780400, -0.621700);

-- --------------------------------------------------------

--
-- Structure de la table `as_message`
--

DROP TABLE IF EXISTS `as_message`;
CREATE TABLE IF NOT EXISTS `as_message` (
  `msg_id` int NOT NULL AUTO_INCREMENT,
  `msg_content` varchar(200) NOT NULL,
  `id_author` int DEFAULT NULL,
  `msg_vu` int NOT NULL,
  `date_message` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`msg_id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Structure de la table `as_notification`
--

DROP TABLE IF EXISTS `as_notification`;
CREATE TABLE IF NOT EXISTS `as_notification` (
  `notification_id` int NOT NULL,
  `notification_description` varchar(200) COLLATE utf8mb4_general_ci NOT NULL,
  `notification_link` varchar(200) COLLATE utf8mb4_general_ci NOT NULL,
  `notification_read` tinyint(1) NOT NULL,
  `requester_user_id` int NOT NULL,
  `receiver_user_id` int NOT NULL,
  `notification_date` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `as_planned`
--

DROP TABLE IF EXISTS `as_planned`;
CREATE TABLE IF NOT EXISTS `as_planned` (
  `slot_id` int NOT NULL,
  `user_id` int NOT NULL,
  `slot_name` varchar(100) NOT NULL,
  PRIMARY KEY (`slot_id`,`user_id`),
  KEY `user_id` (`user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Déchargement des données de la table `as_planned`
--

INSERT INTO `as_planned` (`slot_id`, `user_id`, `slot_name`) VALUES
(1, 2, 'Cours de Maths'),
(2, 2, 'Révisions Partiel'),
(3, 3, 'TP Java');

-- --------------------------------------------------------

--
-- Structure de la table `as_report`
--

DROP TABLE IF EXISTS `as_report`;
CREATE TABLE IF NOT EXISTS `as_report` (
  `id_report` int NOT NULL AUTO_INCREMENT,
  `id_sender` int NOT NULL,
  `id_doc` int NOT NULL,
  `cause` text NOT NULL,
  `details` text,
  PRIMARY KEY (`id_report`)
) ENGINE=MyISAM AUTO_INCREMENT=2 DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Structure de la table `as_schedule`
--

DROP TABLE IF EXISTS `as_schedule`;
CREATE TABLE IF NOT EXISTS `as_schedule` (
  `schedule_id` int NOT NULL,
  PRIMARY KEY (`schedule_id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Déchargement des données de la table `as_schedule`
--

INSERT INTO `as_schedule` (`schedule_id`) VALUES
(1),
(2),
(3);

-- --------------------------------------------------------

--
-- Structure de la table `as_school_level`
--

DROP TABLE IF EXISTS `as_school_level`;
CREATE TABLE IF NOT EXISTS `as_school_level` (
  `level_id` int NOT NULL,
  `level_name` varchar(30) COLLATE utf8mb4_general_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `as_school_level`
--

INSERT INTO `as_school_level` (`level_id`, `level_name`) VALUES
(1, 'sixieme'),
(2, 'cinquieme'),
(3, 'quatrieme'),
(4, 'troisieme'),
(5, 'seconde'),
(6, 'premiere'),
(7, 'terminale');

-- --------------------------------------------------------

--
-- Structure de la table `as_slot`
--

DROP TABLE IF EXISTS `as_slot`;
CREATE TABLE IF NOT EXISTS `as_slot` (
  `slot_id` int NOT NULL,
  `place` varchar(100) NOT NULL,
  `day` date NOT NULL,
  `hour` varchar(10) NOT NULL,
  `type` varchar(20) NOT NULL,
  PRIMARY KEY (`slot_id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Déchargement des données de la table `as_slot`
--

INSERT INTO `as_slot` (`slot_id`, `place`, `day`, `hour`, `type`) VALUES
(1, 'Salle 204', '2023-12-01', '08:00', 'Cours'),
(2, 'Bibliothèque Doua', '2023-12-01', '14:00', 'Revision'),
(3, 'Salle TP Info', '2023-12-02', '10:00', 'TP');

-- --------------------------------------------------------

--
-- Structure de la table `as_study_group`
--

DROP TABLE IF EXISTS `as_study_group`;
CREATE TABLE IF NOT EXISTS `as_study_group` (
  `group_id` int NOT NULL,
  `group_name` varchar(100) NOT NULL,
  PRIMARY KEY (`group_id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Déchargement des données de la table `as_study_group`
--

INSERT INTO `as_study_group` (`group_id`, `group_name`) VALUES
(1, 'Groupe Maths L1'),
(2, 'Projet Informatique'),
(3, 'Anglais Avancé');

-- --------------------------------------------------------

--
-- Structure de la table `as_subject`
--

DROP TABLE IF EXISTS `as_subject`;
CREATE TABLE IF NOT EXISTS `as_subject` (
  `subject_id` int NOT NULL,
  `subject_name` varchar(30) COLLATE utf8mb4_general_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `as_subject`
--

INSERT INTO `as_subject` (`subject_id`, `subject_name`) VALUES
(1, 'Mathématiques'),
(2, 'Physique'),
(3, 'Chimie'),
(4, 'Biologie'),
(5, 'Informatique'),
(6, 'Histoire'),
(7, 'Géographie'),
(8, 'Français'),
(9, 'Anglais'),
(10, 'Philosophie');

-- --------------------------------------------------------

--
-- Structure de la table `as_token`
--

DROP TABLE IF EXISTS `as_token`;
CREATE TABLE IF NOT EXISTS `as_token` (
  `id_token` int NOT NULL AUTO_INCREMENT,
  `id_user` int NOT NULL,
  `token_value` varchar(255) NOT NULL,
  `date_created` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_token`),
  UNIQUE KEY `id_user` (`id_user`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Structure de la table `as_user`
--

DROP TABLE IF EXISTS `as_user`;
CREATE TABLE IF NOT EXISTS `as_user` (
  `user_id` int NOT NULL,
  `email` varchar(50) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(100) NOT NULL,
  `account_type` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Déchargement des données de la table `as_user`
--

INSERT INTO `as_user` (`user_id`, `email`, `username`, `password`, `account_type`) VALUES
(1, 'modo@mail.fr', 'Administrateur', '$2y$10$LqbWIebIZx6IgtpqkPlB8OES1LnCSJ7JkD2XhEYBHCr6JKeNaw1ye', 'admin'),
(2, 'alice@etudiant.fr', 'Alice_Student', '$2y$10$dummyHashAlice', 'user'),
(3, 'bob@etudiant.fr', 'Bob_Revisions', '$2y$10$dummyHashBob', 'user'),
(4, 'blabla@mail.com', 'Blabla', '$2y$10$8uvSR3LlW4RduM7mMQXD2uoKUldCCbPrWjC1eCwEZ2811r.Q8yKxG', 'eleve'),
(5, 'a@a', 'a', '$2y$10$5qZOLE8c4jz0l8vc.XhIKe.vPzu58blnQSras7kXIqjbmWjTyoUnG', 'eleve'),
(6, 'b@b', 'b', '$2y$10$ggj3JZPHk.gWwtl8fIbK5ummLoxMm1EW7u5zjsXvCb6Ke5JRahksu', 'eleve'),
(7, 'c@c', 'c', '$2y$10$Wj6jf2I.ulO.QOZf4z9P7O50nrVqBpgYx3Q7qUfmJ/rS8FurlVh/2', 'eleve'),
(0, 'fiona.radi01@gmail.com', 'ea', '$2y$10$ose7r9mM0VECYWITTaHzC.puPoMY9zHhJP.e8yvPfDHElRfPKGmlK', 'eleve');

-- --------------------------------------------------------

--
-- Structure de la table `as_user_confirmation_code`
--

DROP TABLE IF EXISTS `as_user_confirmation_code`;
CREATE TABLE IF NOT EXISTS `as_user_confirmation_code` (
  `id_code` int NOT NULL AUTO_INCREMENT,
  `email` varchar(50) NOT NULL,
  `code` varchar(255) NOT NULL,
  `date_created` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_code`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Structure de la table `as_utilisateur`
--

DROP TABLE IF EXISTS `as_utilisateur`;
CREATE TABLE IF NOT EXISTS `as_utilisateur` (
  `id_user` int NOT NULL AUTO_INCREMENT,
  `email` varchar(50) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(100) NOT NULL,
  `account_type` varchar(50) NOT NULL,
  PRIMARY KEY (`id_user`),
  UNIQUE KEY `email` (`email`),
  UNIQUE KEY `pseudo` (`username`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=latin1;

--
-- Déchargement des données de la table `as_utilisateur`
--

INSERT INTO `as_utilisateur` (`id_user`, `email`, `username`, `password`, `account_type`) VALUES
(1, 'modo@mail.fr', 'Administrateur', '$2y$10$LqbWIebIZx6IgtpqkPlB8OES1LnCSJ7JkD2XhEYBHCr6JKeNaw1ye', 'admin'),
(3, 'fiona.radi@gmail.com', 'fiona', '$2y$10$qLkLjv8ZZVBRy7lVzZI4juQ4BjKPJcUu.gmrMHyiozQcZ2gVA5X7O', 'eleve'),
(4, 'fiona.radi01@gmail.com', 'fionaa', '$2y$10$pnsibX6SvkyQTODssAC6MulvuJXMkIBSlLyoz64nYd/Ot8lccE6.y', 'eleve'),
(5, 'fiona.radi2@gmail.com', 'fiona2', '$2y$10$VYcwIk589Ziuj6/cwO2zneHazami3VzoYSXgOS.9HllPLusPygMHW', 'eleve');

--
-- Contraintes pour les tables déchargées
--

--
-- Contraintes pour la table `as_amitie`
--
ALTER TABLE `as_amitie`
  ADD CONSTRAINT `as_amitie_ibfk_1` FOREIGN KEY (`id_user1`) REFERENCES `as_utilisateur` (`id_user`),
  ADD CONSTRAINT `as_amitie_ibfk_2` FOREIGN KEY (`id_user2`) REFERENCES `as_utilisateur` (`id_user`);

--
-- Contraintes pour la table `as_a_consulte`
--
ALTER TABLE `as_a_consulte`
  ADD CONSTRAINT `as_a_consulte_ibfk_1` FOREIGN KEY (`id_user`) REFERENCES `as_utilisateur` (`id_user`),
  ADD CONSTRAINT `as_a_consulte_ibfk_3` FOREIGN KEY (`id_doc`) REFERENCES `as_doc` (`id_doc`);

--
-- Contraintes pour la table `as_a_planifie`
--
ALTER TABLE `as_a_planifie`
  ADD CONSTRAINT `as_a_planifie_ibfk_1` FOREIGN KEY (`id_slot`) REFERENCES `as_creneau` (`id_slot`),
  ADD CONSTRAINT `as_a_planifie_ibfk_2` FOREIGN KEY (`id_user`) REFERENCES `as_utilisateur` (`id_user`);

--
-- Contraintes pour la table `as_token`
--
ALTER TABLE `as_token`
  ADD CONSTRAINT `as_token_ibfk_1` FOREIGN KEY (`id_user`) REFERENCES `as_utilisateur` (`id_user`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
