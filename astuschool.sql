-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Hôte : localhost
-- Généré le : lun. 17 nov. 2025 à 15:47
-- Version du serveur : 10.3.39-MariaDB
-- Version de PHP : 8.2.28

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
-- Structure de la table `as_amitie`
--

CREATE TABLE `as_amitie` (
  `id_user1` int(11) NOT NULL,
  `id_user2` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Structure de la table `as_appartient_groupe`
--

CREATE TABLE `as_appartient_groupe` (
  `id_user` int(11) DEFAULT NULL,
  `id_group` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Structure de la table `as_a_consulte`
--

CREATE TABLE `as_a_consulte` (
  `id_user` int(11) NOT NULL,
  `id_doc` int(11) NOT NULL,
  `date_consult` DATETIME NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Structure de la table `as_a_planifie`
--

CREATE TABLE `as_a_planifie` (
  `id_slot` int(11) NOT NULL,
  `id_user` int(11) NOT NULL,
  `slot_name` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Structure de la table `as_bibliotheque`
--

CREATE TABLE `as_bibliotheque` (
  `id_biblio` int(11) NOT NULL,
  `nom` varchar(255) DEFAULT NULL,
  `adresse` varchar(255) DEFAULT NULL,
  `latitude` double(10,6) NOT NULL,
  `longitude` double(10,6) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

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
-- Structure de la table `as_creneau`
--

CREATE TABLE `as_creneau` (
  `id_slot` int(11) NOT NULL,
  `place` varchar(100) NOT NULL,
  `day` date NOT NULL,
  `hour` varchar(10) NOT NULL,
  `type` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Structure de la table `as_doc`
--

CREATE TABLE `as_doc` (
  `id_doc` int(11) NOT NULL,
  `doc_name` varchar(50) NOT NULL,
  `author` int(11) NOT NULL,
  `study_lvl` varchar(50) NOT NULL,
  `subject` varchar(100) NOT NULL,
  `date_doc` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------
INSERT INTO `as_doc` (`id_doc`, `doc_name`, `author`, `study_lvl`, `subject`, `date_doc`) VALUES
(1, "Introduction à l\'Algèbre", 1, 'Master', 'Mathématiques', '2023-10-01 06:30:00'),
(2, 'Le Modèle OSI', 1, 'Master', 'Informatique', '2023-10-02 07:15:00'),
(3, 'La Révolution Française', 2, 'Master', 'Histoire', '2023-10-05 12:00:00'),
(4, 'Programmation Orientée Objet', 1, 'Master', 'Informatique', '2023-10-10 08:45:00'),
(5, 'Droit Constitutionnel', 3, 'Master', 'Droit', '2023-10-12 09:00:00'),
(6, 'Chimie Organique', 2, 'Master', 'Chimie', '2023-10-15 14:20:00'),
(7, 'Marketing Digital', 1, 'Master', 'Marketing', '2023-10-18 07:00:00'),
(8, 'Philosophie de Kant', 3, 'Terminale', 'Philosophie', '2023-10-20 11:30:00'),
(9, 'Macroéconomie', 2, 'Master', 'Économie', '2023-10-22 06:00:00'),
(10, 'Bases de données SQL', 1, 'BTS SIO', 'Informatique', '2023-10-25 13:10:00'),
(11, 'Physique Quantique', 2, 'Master 1', 'Physique', '2023-10-28 08:00:00'),
(12, 'Littérature Anglaise', 3, 'Licence 3', 'Anglais', '2023-11-01 10:45:00'),
(13, 'Gestion de Projet Agile', 1, 'Master 2', 'Gestion', '2023-11-03 13:20:00'),
(14, 'Anatomie Humaine', 2, 'Médecine 1', 'Biologie', '2023-11-05 07:15:00'),
(15, 'Géopolitique Mondiale', 3, 'Terminale', 'Géographie', '2023-11-08 16:00:00'),
(16, 'Javascript Moderne', 1, 'BTS SIO', 'Informatique', '2023-11-10 08:30:00'),
(17, 'Comptabilité Générale', 2, 'BTS CG', 'Gestion', '2023-11-12 09:00:00'),
(18, 'Psychologie Cognitive', 3, 'Licence 2', 'Psychologie', '2023-11-15 12:00:00'),
(19, 'Algorithmique Avancée', 1, 'Master 1', 'Informatique', '2023-11-18 10:15:00'),
(20, 'Droit des Affaires', 3, 'Master 1', 'Droit', '2023-11-20 15:45:00');

--
-- Structure de la table `as_edt`
--

CREATE TABLE `as_edt` (
  `id_sched` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Structure de la table `as_events_calendrier`
--

DROP TABLE IF EXISTS `as_events_calendrier`;
CREATE TABLE IF NOT EXISTS `as_events_calendrier` (
  `id_event` int NOT NULL AUTO_INCREMENT,
  `titre` varchar(255) NOT NULL,
  `date` date NOT NULL,
  PRIMARY KEY (`id_event`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Structure de la table `as_groupe_revision`
--

CREATE TABLE `as_groupe_revision` (
  `id_group` int(11) NOT NULL,
  `group_name` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Structure de la table `as_message`
--

CREATE TABLE `as_message` (
  `msg_id` int(11) NOT NULL,
  `msg_content` varchar(200) NOT NULL,
  `id_author` int(11) DEFAULT NULL,
  `id_dest` int(11) DEFAULT NULL,
  `msg_vu` int(11) NOT NULL,
  `date_message` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Structure de la table `as_utilisateur`
--

CREATE TABLE `as_utilisateur` (
  `id_user` int(11) NOT NULL,
  `email` varchar(50) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(100) NOT NULL,
  `account_type` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Déchargement des données de la table `as_utilisateur`
--

INSERT INTO `as_utilisateur` (`id_user`, `email`, `username`, `password`, `account_type`) VALUES
(1, 'modo@mail.fr', 'Administrateur', '$2y$10$LqbWIebIZx6IgtpqkPlB8OES1LnCSJ7JkD2XhEYBHCr6JKeNaw1ye', 'admin');


-- --------------------------------------------------------

--
-- Structure de la table `as_token`
--

CREATE TABLE `as_token` (
  `id_token` int(11) NOT NULL AUTO_INCREMENT,
  `id_user` int(11) NOT NULL,
  `token_value` varchar(255) NOT NULL,
  `date_created` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id_token`),
  UNIQUE KEY `id_user` (`id_user`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Structure de la table `as_user_confirmation_code`
--

CREATE TABLE `as_user_confirmation_code` (
  `id_code` int(11) NOT NULL AUTO_INCREMENT,
  `email` varchar(50) NOT NULL,
  `code` varchar(255) NOT NULL,
  `date_created` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id_code`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;


--
-- Index pour les tables déchargées
--

--
-- Index pour la table `as_amitie`
--
ALTER TABLE `as_amitie`
  ADD PRIMARY KEY (`id_user1`,`id_user2`),
  ADD KEY `id_user2` (`id_user2`);

--
-- Index pour la table `as_a_consulte`
--
ALTER TABLE `as_a_consulte`
  ADD PRIMARY KEY (`id_user`,`id_doc`),
  ADD KEY `id_doc` (`id_doc`);

--
-- Index pour la table `as_a_planifie`
--
ALTER TABLE `as_a_planifie`
  ADD PRIMARY KEY (`id_slot`,`id_user`),
  ADD KEY `id_user` (`id_user`);

--
-- Index pour la table `as_bibliotheque`
--
ALTER TABLE `as_bibliotheque`
  ADD PRIMARY KEY (`id_biblio`);

--
-- Index pour la table `as_creneau`
--
ALTER TABLE `as_creneau`
  ADD PRIMARY KEY (`id_slot`);

--
-- Index pour la table `as_doc`
--
ALTER TABLE `as_doc`
  ADD PRIMARY KEY (`id_doc`);

--
-- Index pour la table `as_edt`
--
ALTER TABLE `as_edt`
  ADD PRIMARY KEY (`id_sched`);

--
-- Index pour la table `as_groupe_revision`
--
ALTER TABLE `as_groupe_revision`
  ADD PRIMARY KEY (`id_group`);

--
-- Index pour la table `as_message`
--
ALTER TABLE `as_message`
  ADD PRIMARY KEY (`msg_id`);

--
-- Index pour la table `as_utilisateur`
--
ALTER TABLE `as_utilisateur`
  ADD PRIMARY KEY (`id_user`),
  ADD UNIQUE KEY `email` (`email`),
  ADD UNIQUE KEY `pseudo` (`username`);

--
-- AUTO_INCREMENT pour les tables déchargées
--

--
-- AUTO_INCREMENT pour la table `as_bibliotheque`
--
ALTER TABLE `as_bibliotheque`
  MODIFY `id_biblio` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT pour la table `as_creneau`
--
ALTER TABLE `as_creneau`
  MODIFY `id_slot` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `as_doc`
--
ALTER TABLE `as_doc`
  MODIFY `id_doc` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `as_edt`
--
ALTER TABLE `as_edt`
  MODIFY `id_sched` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `as_groupe_revision`
--
ALTER TABLE `as_groupe_revision`
  MODIFY `id_group` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `as_message`
--
ALTER TABLE `as_message`
  MODIFY `msg_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `as_utilisateur`
--
ALTER TABLE `as_utilisateur`
  MODIFY `id_user` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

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
SET NAMES utf8mb4;

-- 1. AJOUT D'UTILISATEURS (Nécessaire pour les relations)
-- On ajoute Alice (id 2) et Bob (id 3) pour peupler les autres tables
INSERT IGNORE INTO `as_utilisateur` (`id_user`, `email`, `username`, `password`, `account_type`) VALUES
(2, 'alice@etudiant.fr', 'Alice_Student', '$2y$10$dummyHashAlice', 'user'),
(3, 'bob@etudiant.fr', 'Bob_Revisions', '$2y$10$dummyHashBob', 'user');

-- --------------------------------------------------------

-- 2. TABLE : as_amitie (Alice est amie avec l'Admin et Bob)
INSERT IGNORE INTO `as_amitie` (`id_user1`, `id_user2`) VALUES
(1, 2), -- Admin <-> Alice
(2, 3); -- Alice <-> Bob

-- --------------------------------------------------------

-- 3. TABLE : as_groupe_revision
INSERT IGNORE INTO `as_groupe_revision` (`id_group`, `group_name`) VALUES
(1, 'Groupe Maths L1'),
(2, 'Projet Informatique'),
(3, 'Anglais Avancé');

-- --------------------------------------------------------

-- 4. TABLE : as_appartient_groupe (Lier utilisateurs aux groupes)
INSERT IGNORE INTO `as_appartient_groupe` (`id_user`, `id_group`) VALUES
(2, 1), -- Alice dans Maths
(2, 2), -- Alice dans Info
(3, 2); -- Bob dans Info

-- --------------------------------------------------------

-- 5. TABLE : as_creneau (Création de créneaux horaires)
INSERT IGNORE INTO `as_creneau` (`id_slot`, `place`, `day`, `hour`, `type`) VALUES
(1, 'Salle 204', '2023-12-01', '08:00', 'Cours'),
(2, 'Bibliothèque Doua', '2023-12-01', '14:00', 'Revision'),
(3, 'Salle TP Info', '2023-12-02', '10:00', 'TP');

-- --------------------------------------------------------

-- 6. TABLE : as_a_planifie (Lier utilisateurs aux créneaux)
INSERT IGNORE INTO `as_a_planifie` (`id_slot`, `id_user`, `slot_name`) VALUES
(1, 2, 'Cours de Maths'),
(2, 2, 'Révisions Partiel'),
(3, 3, 'TP Java');

-- --------------------------------------------------------

-- 7. TABLE : as_a_consulte (Historique de lecture)
-- Note : Les ID_DOC 1, 5, 10 doivent exister dans as_doc
INSERT IGNORE INTO `as_a_consulte` (`id_user`, `id_doc`, `date_consult`) VALUES
(2, 1, '2023-11-15 10:30:00'), -- Alice a lu Intro Algèbre
(2, 5, '2023-11-16 14:00:00'), -- Alice a lu Droit Const.
(3, 10, '2023-11-17 09:15:00'); -- Bob a lu Bases SQL

-- --------------------------------------------------------

-- 8. TABLE : as_edt (Emploi du temps - structure simple)
INSERT IGNORE INTO `as_edt` (`id_sched`) VALUES
(1),
(2),
(3);

-- --------------------------------------------------------

-- 9. TABLE : as_events_calendrier
INSERT IGNORE INTO `as_events_calendrier` (`id_event`, `titre`, `date`) VALUES
(1, 'Rentrée Universitaire', '2023-09-04'),
(2, 'Partiels Semestre 1', '2023-12-18'),
(3, 'Vacances de Noël', '2023-12-23');

-- --------------------------------------------------------

-- 10. TABLE : as_message (Discussion)
INSERT IGNORE INTO `as_message` (`msg_id`, `msg_content`, `id_author`, `msg_vu`, `date_message`) VALUES
(1, 'Salut, tu as avancé sur le projet ?', 2, 1, '2023-11-10 09:00:00'),
(2, 'Oui, j ai fini la partie BDD.', 1, 2, '2023-11-10 09:05:00'),
(3, 'Super, on se voit demain à la BU ?', 2, 1, '2023-11-10 09:10:00');

-- --------------------------------------------------------

-- 11. TABLE : as_token (Tokens de sécurité/connexion)
INSERT IGNORE INTO `as_token` (`id_token`, `id_user`, `token_value`, `date_created`) VALUES
(1, 2, 'a1b2c3d4e5_token_alice', NOW()),
(2, 3, 'f6g7h8i9j0_token_bob', NOW());

-- --------------------------------------------------------

-- 12. TABLE : as_user_confirmation_code (Codes de validation email)
INSERT IGNORE INTO `as_user_confirmation_code` (`id_code`, `email`, `code`, `date_created`) VALUES
(1, 'alice@etudiant.fr', '123456', NOW()),
(2, 'bob@etudiant.fr', '654321', NOW());