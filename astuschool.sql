-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1:3306
-- Généré le : mar. 10 fév. 2026 à 15:17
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
-- Base de données : `p2410537`
--

-- --------------------------------------------------------

--
-- Structure de la table `as_calendar_event`
--

CREATE TABLE `as_calendar_event` (
  `event_id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `date` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Déchargement des données de la table `as_calendar_event`
--

INSERT INTO `as_calendar_event` (`event_id`, `title`, `date`) VALUES
(1, 'Rentrée Universitaire', '2023-09-04'),
(2, 'Partiels Semestre 1', '2023-12-18');

-- --------------------------------------------------------

--
-- Structure de la table `as_consulted`
--

CREATE TABLE `as_consulted` (
  `user_id` int(11) NOT NULL,
  `doc_id` int(11) NOT NULL,
  `consult_date` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Déchargement des données de la table `as_consulted`
--

INSERT INTO `as_consulted` (`user_id`, `doc_id`, `consult_date`) VALUES
(1, 56, '2026-01-19 14:59:28'),
(1, 57, '2026-01-19 14:28:40'),
(4, 56, '2026-01-19 10:47:04'),
(4, 57, '2026-01-19 10:50:51'),
(5, 57, '2026-01-19 10:51:40');

-- --------------------------------------------------------

--
-- Structure de la table `as_document`
--

CREATE TABLE `as_document` (
  `doc_id` int(11) NOT NULL,
  `doc_name` varchar(50) NOT NULL,
  `author_id` int(11) NOT NULL,
  `study_level_id` int(11) NOT NULL,
  `subject_id` int(11) NOT NULL,
  `doc_type_id` int(11) NOT NULL,
  `doc_date` timestamp NULL DEFAULT current_timestamp(),
  `doc_content` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Déchargement des données de la table `as_document`
--

INSERT INTO `as_document` (`doc_id`, `doc_name`, `author_id`, `study_level_id`, `subject_id`, `doc_type_id`, `doc_date`, `doc_content`) VALUES
(56, 'Tuto doc AstuSchool Maths 6', 1, 1, 1, 1, '2026-01-19 09:46:37', 'Pour ajouter un document, faut cliquer sur document'),
(57, 'Un diapo qui n\'est pas le mien', 4, 7, 6, 1, '2026-01-19 09:50:23', 'YA TOUTES LES CORRECTIONS DANS LE DIAPORAMA POUR BIEN TRICHER\r\nNE ME REMERCIEZ PAS'),
(58, 'Théorème de Pythagore', 5, 3, 1, 1, '2026-01-19 09:55:11', 'A² + B² = C²');

-- --------------------------------------------------------

--
-- Structure de la table `as_doc_type`
--

DROP TABLE IF EXISTS `as_doc_type`;
CREATE TABLE IF NOT EXISTS `as_doc_type` (
  `doc_type_id` int NOT NULL AUTO_INCREMENT,
  `doc_type_name` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  PRIMARY KEY (`doc_type_id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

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
-- Structure de la table `as_events_calendrier`
--

CREATE TABLE `as_events_calendrier` (
  `id_event` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `group_id` int(11) DEFAULT NULL,
  `titre` varchar(255) NOT NULL,
  `date` date NOT NULL,
  `heure_debut` time NOT NULL,
  `heure_fin` time NOT NULL,
  PRIMARY KEY (`id_event`)
) ENGINE=InnoDB AUTO_INCREMENT=48 DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Structure de la table `as_friendship`
--

CREATE TABLE `as_friendship` (
  `user_id_1` int(11) NOT NULL,
  `user_id_2` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Déchargement des données de la table `as_friendship`
--

INSERT INTO `as_friendship` (`user_id_1`, `user_id_2`) VALUES
(1, 4),
(4, 5);

-- --------------------------------------------------------

--
-- Structure de la table `as_friend_request`
--

DROP TABLE IF EXISTS `as_friend_request`;
CREATE TABLE IF NOT EXISTS `as_friend_request` (
  `friend_request_id` int NOT NULL AUTO_INCREMENT,
  `requester_id` int NOT NULL,
  `receiver_id` int NOT NULL,
  PRIMARY KEY (`friend_request_id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `as_group_member`
--

CREATE TABLE `as_group_member` (
  `user_id` int(11) DEFAULT NULL,
  `group_id` int(11) DEFAULT NULL,
  `accepted` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Structure de la table `as_library`
--

CREATE TABLE `as_library` (
  `library_id` int(11) NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL,
  `latitude` double(10,6) NOT NULL,
  `longitude` double(10,6) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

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

CREATE TABLE `as_message` (
  `message_id` int(11) NOT NULL,
  `message_content` varchar(200) NOT NULL,
  `author_id` int DEFAULT NULL,
  `dest_id` int DEFAULT NULL,
  `group_id` int DEFAULT NULL,
  `message_read` int NOT NULL,
  `message_date` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`message_id`)
) ENGINE=InnoDB AUTO_INCREMENT=19 DEFAULT CHARSET=latin1;

--
-- Déchargement des données de la table `as_message`
--

INSERT INTO `as_message` (`message_id`, `message_content`, `author_id`, `dest_id`, `group_id`, `message_read`, `message_date`) VALUES
(1, 'bonjour', 4, 1, NULL, 0, '2026-01-18 22:30:14'),
(2, 'Bonjour', 4, 1, NULL, 0, '2026-01-18 22:50:04'),
(3, 'Salut', 1, 4, NULL, 0, '2026-01-18 22:50:19'),
(4, 'Au revoir', 1, 4, NULL, 0, '2026-01-19 13:30:31'),
(7, 'Holà', 5, 4, NULL, 0, '2026-02-09 19:48:18');

-- --------------------------------------------------------

--
-- Structure de la table `as_notification`
--

DROP TABLE IF EXISTS `as_notification`;
CREATE TABLE IF NOT EXISTS `as_notification` (
  `notification_id` int NOT NULL AUTO_INCREMENT,
  `notification_description` varchar(200) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `notification_link` varchar(200) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `notification_read` tinyint(1) NOT NULL,
  `requester_user_id` int NOT NULL,
  `receiver_user_id` int NOT NULL,
  `notification_date` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`notification_id`)
) ENGINE=InnoDB AUTO_INCREMENT=28 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `as_notification`
--

INSERT INTO `as_notification` (`notification_id`, `notification_description`, `notification_link`, `notification_read`, `requester_user_id`, `receiver_user_id`, `notification_date`) VALUES
(2, 'a accepté votre demande d\'ami.', 'php/app/profil.php?id=4', 1, 4, 1, '2026-01-18 22:29:42'),
(4, 'nouveau message recu.', 'php/app/message_details.php?destination=4', 1, 4, 1, '2026-01-18 22:50:04'),
(17, 'nouvelle demande d\'ami.', 'php/app/profil.php?id=4', 1, 4, 5, '2026-02-09 19:47:38'),
(18, 'a accepté votre demande d\'ami.', 'php/app/profil.php?id=5', 1, 5, 4, '2026-02-09 19:48:12'),
(19, 'nouveau message recu.', 'php/app/message_details.php?destination=5', 1, 5, 4, '2026-02-09 19:48:18');

-- --------------------------------------------------------

--
-- Structure de la table `as_planned`
--

CREATE TABLE `as_planned` (
  `slot_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `slot_name` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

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

CREATE TABLE `as_report` (
  `id_report` int(11) NOT NULL,
  `id_sender` int(11) NOT NULL,
  `id_doc` int(11) NOT NULL,
  `cause` text NOT NULL,
  `details` text DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Structure de la table `as_schedule`
--

CREATE TABLE `as_schedule` (
  `schedule_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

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
  `level_id` int NOT NULL AUTO_INCREMENT,
  `level_name` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  PRIMARY KEY (`level_id`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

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

CREATE TABLE `as_slot` (
  `slot_id` int(11) NOT NULL,
  `place` varchar(100) NOT NULL,
  `day` date NOT NULL,
  `hour` varchar(10) NOT NULL,
  `type` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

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

CREATE TABLE `as_study_group` (
  `group_id` int(11) NOT NULL,
  `group_name` varchar(100) NOT NULL,
  `description` varchar(255) DEFAULT NULL,
  `creator_id` int NOT NULL,
  PRIMARY KEY (`group_id`)
) ENGINE=InnoDB AUTO_INCREMENT=17 DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Structure de la table `as_subject`
--

DROP TABLE IF EXISTS `as_subject`;
CREATE TABLE IF NOT EXISTS `as_subject` (
  `subject_id` int NOT NULL AUTO_INCREMENT,
  `subject_name` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  PRIMARY KEY (`subject_id`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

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

CREATE TABLE `as_token` (
  `token_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `token_value` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Structure de la table `as_user`
--

CREATE TABLE `as_user` (
  `user_id` int(11) NOT NULL,
  `email` varchar(50) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(100) NOT NULL,
  `account_type` varchar(50) NOT NULL,
  PRIMARY KEY (`user_id`),
  UNIQUE KEY `email` (`email`),
  UNIQUE KEY `pseudo` (`username`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=latin1;

--
-- Déchargement des données de la table `as_user`
--

INSERT INTO `as_user` (`user_id`, `email`, `username`, `password`, `account_type`, `new_account`) VALUES
(1, 'modo@mail.fr', 'Administrateur', '$2y$10$LqbWIebIZx6IgtpqkPlB8OES1LnCSJ7JkD2XhEYBHCr6JKeNaw1ye', 'admin', 0),
(2, 'alice@etudiant.fr', 'Alice_Student', '$2y$10$dummyHashAlice', 'user', 0),
(3, 'bob@etudiant.fr', 'Bob_Revisions', '$2y$10$dummyHashBob', 'user', 0),
(4, 'blabla@mail.com', 'Blabla1', '$2y$10$8uvSR3LlW4RduM7mMQXD2uoKUldCCbPrWjC1eCwEZ2811r.Q8yKxG', 'eleve', 0),
(5, 'a@a', 'a', '$2y$10$5qZOLE8c4jz0l8vc.XhIKe.vPzu58blnQSras7kXIqjbmWjTyoUnG', 'eleve', 0),
(6, 'b@b', 'b', '$2y$10$ggj3JZPHk.gWwtl8fIbK5ummLoxMm1EW7u5zjsXvCb6Ke5JRahksu', 'eleve', 0),
(7, 'c@c', 'c', '$2y$10$Wj6jf2I.ulO.QOZf4z9P7O50nrVqBpgYx3Q7qUfmJ/rS8FurlVh/2', 'eleve', 0);

-- --------------------------------------------------------

--
-- Structure de la table `as_user_confirmation_code`
--

CREATE TABLE `as_user_confirmation_code` (
  `code_id` int(11) NOT NULL,
  `email` varchar(50) NOT NULL,
  `code` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`code_id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=latin1;

--
-- Contraintes pour les tables déchargées
--

--
-- Contraintes pour la table `as_friendship`
--
ALTER TABLE `as_friendship`
  ADD CONSTRAINT `as_friendship_ibfk_1` FOREIGN KEY (`user_id_1`) REFERENCES `as_user` (`user_id`),
  ADD CONSTRAINT `as_friendship_ibfk_2` FOREIGN KEY (`user_id_2`) REFERENCES `as_user` (`user_id`);

--
-- Contraintes pour la table `as_planned`
--
ALTER TABLE `as_planned`
  ADD CONSTRAINT `as_planned_ibfk_1` FOREIGN KEY (`slot_id`) REFERENCES `as_slot` (`slot_id`),
  ADD CONSTRAINT `as_planned_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `as_user` (`user_id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
