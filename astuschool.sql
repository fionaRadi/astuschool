-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Hôte : localhost
-- Généré le : jeu. 05 fév. 2026 à 17:22
-- Version du serveur : 10.3.39-MariaDB
-- Version de PHP : 8.2.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `p2405282`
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
(2, 'Partiels Semestre 1', '2023-12-18'),
(3, 'Vacances de Noël', '2023-12-23');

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

CREATE TABLE `as_doc_type` (
  `doc_type_id` int(11) NOT NULL,
  `doc_type_name` varchar(20) NOT NULL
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
-- Structure de la table `as_events_calendrier`
--

CREATE TABLE `as_events_calendrier` (
  `id_event` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `group_id` int(11) DEFAULT NULL,
  `titre` varchar(255) NOT NULL,
  `date` date NOT NULL,
  `heure_debut` time NOT NULL,
  `heure_fin` time NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Déchargement des données de la table `as_events_calendrier`
--

INSERT INTO `as_events_calendrier` (`id_event`, `user_id`, `group_id`, `titre`, `date`, `heure_debut`, `heure_fin`) VALUES
(35, 4, 9, 'Essai groupe', '2026-01-27', '17:00:00', '18:00:00'),
(36, 1, 9, 'Essai groupe', '2026-01-27', '17:00:00', '18:00:00'),
(37, 1, 10, 'Essai refus', '2026-01-27', '17:00:00', '18:00:00');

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
(5, 6);

-- --------------------------------------------------------

--
-- Structure de la table `as_friend_request`
--

CREATE TABLE `as_friend_request` (
  `friend_request_id` int(11) NOT NULL,
  `requester_id` int(11) NOT NULL,
  `receiver_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `as_group_member`
--

CREATE TABLE `as_group_member` (
  `user_id` int(11) DEFAULT NULL,
  `group_id` int(11) DEFAULT NULL,
  `accepted` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Déchargement des données de la table `as_group_member`
--

INSERT INTO `as_group_member` (`user_id`, `group_id`, `accepted`) VALUES
(4, 9, 1),
(1, 9, 1),
(1, 10, 1),
(4, 10, -1);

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
  `author_id` int(11) DEFAULT NULL,
  `dest_id` int(11) DEFAULT NULL,
  `message_date` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Déchargement des données de la table `as_message`
--

INSERT INTO `as_message` (`message_id`, `message_content`, `author_id`, `dest_id`, `message_date`) VALUES
(1, 'bonjour', 4, 1, '2026-01-18 22:30:14'),
(2, 'Bonjour', 4, 1, '2026-01-18 22:50:04'),
(3, 'Salut', 1, 4, '2026-01-18 22:50:19'),
(4, 'Au revoir', 1, 4, '2026-01-19 13:30:31'),
(7, 'cwvb', 5, 6, '2026-02-05 16:10:35'),
(8, 'hjk', 6, 5, '2026-02-05 16:10:44');

-- --------------------------------------------------------

--
-- Structure de la table `as_message_group`
--

CREATE TABLE `as_message_group` (
  `id` int(11) NOT NULL,
  `id_group_message` int(11) NOT NULL,
  `id_user` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Structure de la table `as_notification`
--

CREATE TABLE `as_notification` (
  `notification_id` int(11) NOT NULL,
  `notification_description` varchar(200) NOT NULL,
  `notification_link` varchar(200) NOT NULL,
  `notification_read` tinyint(1) NOT NULL,
  `requester_user_id` int(11) NOT NULL,
  `receiver_user_id` int(11) NOT NULL,
  `notification_date` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `as_notification`
--

INSERT INTO `as_notification` (`notification_id`, `notification_description`, `notification_link`, `notification_read`, `requester_user_id`, `receiver_user_id`, `notification_date`) VALUES
(2, 'a accepté votre demande d\'ami.', 'php/app/profil.php?id=4', 1, 4, 1, '2026-01-18 22:29:42'),
(4, 'nouveau message recu.', 'php/app/message_details.php?destination=4', 1, 4, 1, '2026-01-18 22:50:04'),
(15, 'souhaite vous ajouter dans un groupe', 'php/app/calendar.php?page=calendar&id=9', 1, 4, 1, '2026-01-27 16:23:22'),
(16, 'souhaite vous ajouter dans un groupe', 'php/app/calendar.php?page=calendar&id=10', 1, 1, 4, '2026-01-27 16:25:19'),
(17, 'nouvelle demande d\'ami.', 'php/app/profil.php?id=5', 1, 5, 6, '2026-02-05 16:10:22'),
(18, 'a acceptÃ© votre demande d\'ami.', 'php/app/profil.php?id=6', 1, 6, 5, '2026-02-05 16:10:29'),
(19, 'nouveau message recu.', 'php/app/message_details.php?destination=5', 1, 5, 6, '2026-02-05 16:10:35'),
(20, 'nouveau message recu.', 'php/app/message_details.php?destination=6', 1, 6, 5, '2026-02-05 16:10:44');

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

CREATE TABLE `as_school_level` (
  `level_id` int(11) NOT NULL,
  `level_name` varchar(30) NOT NULL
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
  `creator_id` int(11) NOT NULL,
  `group_message_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Déchargement des données de la table `as_study_group`
--

INSERT INTO `as_study_group` (`group_id`, `group_name`, `creator_id`, `group_message_id`) VALUES
(9, 'Essai groupe', 4, 0),
(10, 'Essai refus', 1, 0);

-- --------------------------------------------------------

--
-- Structure de la table `as_subject`
--

CREATE TABLE `as_subject` (
  `subject_id` int(11) NOT NULL,
  `subject_name` varchar(30) NOT NULL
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
  `account_type` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Déchargement des données de la table `as_user`
--

INSERT INTO `as_user` (`user_id`, `email`, `username`, `password`, `account_type`) VALUES
(1, 'modo@mail.fr', 'Administrateur', '$2y$10$LqbWIebIZx6IgtpqkPlB8OES1LnCSJ7JkD2XhEYBHCr6JKeNaw1ye', 'admin'),
(2, 'alice@etudiant.fr', 'Alice_Student', '$2y$10$dummyHashAlice', 'user'),
(3, 'bob@etudiant.fr', 'Bob_Revisions', '$2y$10$dummyHashBob', 'user'),
(4, 'blabla@mail.com', 'Blabla1', '$2y$10$8uvSR3LlW4RduM7mMQXD2uoKUldCCbPrWjC1eCwEZ2811r.Q8yKxG', 'eleve'),
(5, 'a@a', 'a', '$2y$10$5qZOLE8c4jz0l8vc.XhIKe.vPzu58blnQSras7kXIqjbmWjTyoUnG', 'eleve'),
(6, 'b@b', 'b', '$2y$10$ggj3JZPHk.gWwtl8fIbK5ummLoxMm1EW7u5zjsXvCb6Ke5JRahksu', 'eleve'),
(7, 'c@c', 'c', '$2y$10$Wj6jf2I.ulO.QOZf4z9P7O50nrVqBpgYx3Q7qUfmJ/rS8FurlVh/2', 'eleve');

-- --------------------------------------------------------

--
-- Structure de la table `as_user_confirmation_code`
--

CREATE TABLE `as_user_confirmation_code` (
  `code_id` int(11) NOT NULL,
  `email` varchar(50) NOT NULL,
  `code` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `as_calendar_event`
--
ALTER TABLE `as_calendar_event`
  ADD PRIMARY KEY (`event_id`);

--
-- Index pour la table `as_consulted`
--
ALTER TABLE `as_consulted`
  ADD PRIMARY KEY (`user_id`,`doc_id`),
  ADD KEY `doc_id` (`doc_id`);

--
-- Index pour la table `as_document`
--
ALTER TABLE `as_document`
  ADD PRIMARY KEY (`doc_id`);

--
-- Index pour la table `as_doc_type`
--
ALTER TABLE `as_doc_type`
  ADD PRIMARY KEY (`doc_type_id`);

--
-- Index pour la table `as_events_calendrier`
--
ALTER TABLE `as_events_calendrier`
  ADD PRIMARY KEY (`id_event`);

--
-- Index pour la table `as_friendship`
--
ALTER TABLE `as_friendship`
  ADD PRIMARY KEY (`user_id_1`,`user_id_2`),
  ADD KEY `user_id_2` (`user_id_2`);

--
-- Index pour la table `as_friend_request`
--
ALTER TABLE `as_friend_request`
  ADD PRIMARY KEY (`friend_request_id`);

--
-- Index pour la table `as_library`
--
ALTER TABLE `as_library`
  ADD PRIMARY KEY (`library_id`);

--
-- Index pour la table `as_message`
--
ALTER TABLE `as_message`
  ADD PRIMARY KEY (`message_id`);

--
-- Index pour la table `as_message_group`
--
ALTER TABLE `as_message_group`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `as_notification`
--
ALTER TABLE `as_notification`
  ADD PRIMARY KEY (`notification_id`);

--
-- Index pour la table `as_planned`
--
ALTER TABLE `as_planned`
  ADD PRIMARY KEY (`slot_id`,`user_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Index pour la table `as_report`
--
ALTER TABLE `as_report`
  ADD PRIMARY KEY (`id_report`);

--
-- Index pour la table `as_schedule`
--
ALTER TABLE `as_schedule`
  ADD PRIMARY KEY (`schedule_id`);

--
-- Index pour la table `as_school_level`
--
ALTER TABLE `as_school_level`
  ADD PRIMARY KEY (`level_id`);

--
-- Index pour la table `as_slot`
--
ALTER TABLE `as_slot`
  ADD PRIMARY KEY (`slot_id`);

--
-- Index pour la table `as_study_group`
--
ALTER TABLE `as_study_group`
  ADD PRIMARY KEY (`group_id`);

--
-- Index pour la table `as_subject`
--
ALTER TABLE `as_subject`
  ADD PRIMARY KEY (`subject_id`);

--
-- Index pour la table `as_token`
--
ALTER TABLE `as_token`
  ADD PRIMARY KEY (`token_id`),
  ADD UNIQUE KEY `user_id` (`user_id`);

--
-- Index pour la table `as_user`
--
ALTER TABLE `as_user`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD UNIQUE KEY `pseudo` (`username`);

--
-- Index pour la table `as_user_confirmation_code`
--
ALTER TABLE `as_user_confirmation_code`
  ADD PRIMARY KEY (`code_id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT pour les tables déchargées
--

--
-- AUTO_INCREMENT pour la table `as_calendar_event`
--
ALTER TABLE `as_calendar_event`
  MODIFY `event_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT pour la table `as_document`
--
ALTER TABLE `as_document`
  MODIFY `doc_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=61;

--
-- AUTO_INCREMENT pour la table `as_doc_type`
--
ALTER TABLE `as_doc_type`
  MODIFY `doc_type_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT pour la table `as_events_calendrier`
--
ALTER TABLE `as_events_calendrier`
  MODIFY `id_event` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=38;

--
-- AUTO_INCREMENT pour la table `as_friend_request`
--
ALTER TABLE `as_friend_request`
  MODIFY `friend_request_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT pour la table `as_library`
--
ALTER TABLE `as_library`
  MODIFY `library_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=45;

--
-- AUTO_INCREMENT pour la table `as_message`
--
ALTER TABLE `as_message`
  MODIFY `message_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT pour la table `as_message_group`
--
ALTER TABLE `as_message_group`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `as_notification`
--
ALTER TABLE `as_notification`
  MODIFY `notification_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT pour la table `as_report`
--
ALTER TABLE `as_report`
  MODIFY `id_report` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT pour la table `as_schedule`
--
ALTER TABLE `as_schedule`
  MODIFY `schedule_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT pour la table `as_school_level`
--
ALTER TABLE `as_school_level`
  MODIFY `level_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT pour la table `as_slot`
--
ALTER TABLE `as_slot`
  MODIFY `slot_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT pour la table `as_study_group`
--
ALTER TABLE `as_study_group`
  MODIFY `group_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT pour la table `as_subject`
--
ALTER TABLE `as_subject`
  MODIFY `subject_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT pour la table `as_token`
--
ALTER TABLE `as_token`
  MODIFY `token_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `as_user`
--
ALTER TABLE `as_user`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT pour la table `as_user_confirmation_code`
--
ALTER TABLE `as_user_confirmation_code`
  MODIFY `code_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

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
