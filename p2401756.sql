-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Hôte : localhost
-- Généré le : lun. 20 oct. 2025 à 11:57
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
-- Base de données : `p2401756`
--

-- --------------------------------------------------------

--
-- Structure de la table `Article`
--

CREATE TABLE `Article` (
  `id` int(20) NOT NULL,
  `titre` varchar(50) NOT NULL,
  `description` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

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
-- Structure de la table `as_a_consulte`
--

CREATE TABLE `as_a_consulte` (
  `id_user` int(11) NOT NULL,
  `id_doc` int(11) NOT NULL,
  `date_consult` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Structure de la table `as_a_cree`
--

CREATE TABLE `as_a_cree` (
  `id_doc` int(11) NOT NULL,
  `id_user` int(11) NOT NULL,
  `date_creation` date NOT NULL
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
  `doc_content` varchar(500) NOT NULL,
  `author` varchar(50) NOT NULL,
  `study_lvl` varchar(50) NOT NULL,
  `subject` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Structure de la table `as_edt`
--

CREATE TABLE `as_edt` (
  `id_sched` int(11) NOT NULL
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
  `msg_content` varchar(200) NOT NULL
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
-- Structure de la table `categorie`
--

CREATE TABLE `categorie` (
  `id_categorie` int(20) NOT NULL,
  `nom` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Structure de la table `commentaire`
--

CREATE TABLE `commentaire` (
  `id_commentaire` int(10) NOT NULL,
  `description` varchar(150) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Structure de la table `user`
--

CREATE TABLE `user` (
  `id` int(10) NOT NULL,
  `email` varchar(50) NOT NULL,
  `pseudo` varchar(50) NOT NULL,
  `password` varchar(50) NOT NULL,
  `admin` tinyint(1) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `Article`
--
ALTER TABLE `Article`
  ADD PRIMARY KEY (`id`);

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
-- Index pour la table `as_a_cree`
--
ALTER TABLE `as_a_cree`
  ADD PRIMARY KEY (`id_doc`,`id_user`),
  ADD KEY `id_user` (`id_user`);

--
-- Index pour la table `as_a_planifie`
--
ALTER TABLE `as_a_planifie`
  ADD PRIMARY KEY (`id_slot`,`id_user`),
  ADD KEY `id_user` (`id_user`);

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
-- Index pour la table `categorie`
--
ALTER TABLE `categorie`
  ADD PRIMARY KEY (`id_categorie`);

--
-- Index pour la table `commentaire`
--
ALTER TABLE `commentaire`
  ADD PRIMARY KEY (`id_commentaire`);

--
-- Index pour la table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT pour les tables déchargées
--

--
-- AUTO_INCREMENT pour la table `Article`
--
ALTER TABLE `Article`
  MODIFY `id` int(20) NOT NULL AUTO_INCREMENT;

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
-- AUTO_INCREMENT pour la table `categorie`
--
ALTER TABLE `categorie`
  MODIFY `id_categorie` int(20) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `user`
--
ALTER TABLE `user`
  MODIFY `id` int(10) NOT NULL AUTO_INCREMENT;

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
-- Contraintes pour la table `as_a_cree`
--
ALTER TABLE `as_a_cree`
  ADD CONSTRAINT `as_a_cree_ibfk_1` FOREIGN KEY (`id_doc`) REFERENCES `as_doc` (`id_doc`),
  ADD CONSTRAINT `as_a_cree_ibfk_2` FOREIGN KEY (`id_user`) REFERENCES `as_utilisateur` (`id_user`);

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
