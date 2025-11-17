-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1:3306
-- Généré le : lun. 10 nov. 2025 à 13:35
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
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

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
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=latin1;

--
-- Déchargement des données de la table `as_utilisateur`
--

INSERT INTO `as_utilisateur` (`id_user`, `email`, `username`, `password`, `account_type`) VALUES
(1, 'modo@mail.fr', 'Administrateur', '$2y$10$LqbWIebIZx6IgtpqkPlB8OES1LnCSJ7JkD2XhEYBHCr6JKeNaw1ye', 'admin');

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
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
