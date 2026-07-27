-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1:3306
-- Généré le : lun. 02 fév. 2026 à 10:09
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
-- Base de données : `eloyer`
--

-- --------------------------------------------------------

--
-- Structure de la table `admin`
--

DROP TABLE IF EXISTS `admin`;
CREATE TABLE IF NOT EXISTS `admin` (
  `id_admin` int NOT NULL AUTO_INCREMENT,
  `admin_id` int NOT NULL,
  `role_id` int NOT NULL,
  `nom_admin` varchar(225) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `telephone_admin` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `password_admin` varchar(225) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `date_created` datetime NOT NULL,
  `status` int NOT NULL DEFAULT '0',
  PRIMARY KEY (`id_admin`),
  KEY `role_id` (`role_id`),
  KEY `admin_id` (`admin_id`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Déchargement des données de la table `admin`
--

INSERT INTO `admin` (`id_admin`, `admin_id`, `role_id`, `nom_admin`, `telephone_admin`, `password_admin`, `date_created`, `status`) VALUES
(3, 3, 1, 'CAMARA K G', '0566015517', '38e52190d2dda1b26da35d9f395e169d0506ac1f', '0000-00-00 00:00:00', 0),
(4, 3, 1, 'MASKO K', '0502906677', '98067ebfc8d7a2f4da9e83937b366ad11fa09e7a', '0000-00-00 00:00:00', 0),
(5, 3, 1, 'Sanogo TreyKa', '0566015510', '38e52190d2dda1b26da35d9f395e169d0506ac1f', '2025-03-08 20:03:59', 0),
(6, 3, 2, 'Atsé Arold', '0123015510', 'ADMIN-01', '2025-03-14 20:11:00', 0);

-- --------------------------------------------------------

--
-- Structure de la table `appart`
--

DROP TABLE IF EXISTS `appart`;
CREATE TABLE IF NOT EXISTS `appart` (
  `id_appart` int NOT NULL AUTO_INCREMENT,
  `code_appart` varchar(250) NOT NULL,
  `pro_id` int NOT NULL,
  `type_appart_id` int NOT NULL,
  `libelle_appart` varchar(225) NOT NULL,
  `prix_appart` float NOT NULL,
  `situation_appart` text NOT NULL,
  `description_appart` longtext NOT NULL,
  `status` int NOT NULL DEFAULT '0',
  PRIMARY KEY (`id_appart`),
  UNIQUE KEY `code_appart` (`code_appart`),
  KEY `pro_id` (`pro_id`),
  KEY `type_appart_id` (`type_appart_id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Déchargement des données de la table `appart`
--

INSERT INTO `appart` (`id_appart`, `code_appart`, `pro_id`, `type_appart_id`, `libelle_appart`, `prix_appart`, `situation_appart`, `description_appart`, `status`) VALUES
(1, 'LOC-LH7YSFY', 1, 1, 'Chambre salon 1', 15000, 'Zone terminus', 'Une grande maison chambre salon  douche  cuisine', 1),
(2, 'LOC-28SIDDY', 1, 2, 'Chambre salon 2', 20000, 'Zone terminus', 'Une grande maison chambre salon  douche  cuisine', 1),
(3, 'LOC-0P5LJAT', 1, 3, 'Chambre salon 3', 30000, 'Zone terminus', 'Une grande maison chambre salon  douche  cuisine', 0),
(4, 'LOC-KAGMDV3', 1, 3, 'Chambre salon', 15000, 'Zone terminus', 'Une grande maison chambre salon  douche  cuisine', 0);

-- --------------------------------------------------------

--
-- Structure de la table `forfait`
--

DROP TABLE IF EXISTS `forfait`;
CREATE TABLE IF NOT EXISTS `forfait` (
  `id_forfait` int NOT NULL AUTO_INCREMENT,
  `libelle_forfait` varchar(225) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `prix_forfait` float NOT NULL,
  `avantage` int NOT NULL,
  PRIMARY KEY (`id_forfait`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Déchargement des données de la table `forfait`
--

INSERT INTO `forfait` (`id_forfait`, `libelle_forfait`, `prix_forfait`, `avantage`) VALUES
(1, 'Prenmium', 90000, 100),
(2, 'VIP', 60000, 30),
(3, 'Standard', 30000, 10);

-- --------------------------------------------------------

--
-- Structure de la table `hebergement`
--

DROP TABLE IF EXISTS `hebergement`;
CREATE TABLE IF NOT EXISTS `hebergement` (
  `id_heberge` int NOT NULL AUTO_INCREMENT,
  `code_heberge` varchar(225) CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL,
  `pro_id` int NOT NULL,
  `forfait_id` int NOT NULL,
  `date_debut` date NOT NULL,
  `date_fin` date NOT NULL,
  `status` int NOT NULL DEFAULT '0',
  PRIMARY KEY (`id_heberge`),
  UNIQUE KEY `code_heberge` (`code_heberge`),
  KEY `entrepriseid` (`pro_id`),
  KEY `forfait_id` (`forfait_id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=latin1;

--
-- Déchargement des données de la table `hebergement`
--

INSERT INTO `hebergement` (`id_heberge`, `code_heberge`, `pro_id`, `forfait_id`, `date_debut`, `date_fin`, `status`) VALUES
(1, 'HEB-Z4LKT12', 1, 1, '2025-03-31', '2026-03-31', 0);

-- --------------------------------------------------------

--
-- Structure de la table `locataire`
--

DROP TABLE IF EXISTS `locataire`;
CREATE TABLE IF NOT EXISTS `locataire` (
  `id_locataire` int NOT NULL AUTO_INCREMENT,
  `code_locataire` varchar(250) NOT NULL,
  `pro_id` int NOT NULL,
  `nom_locataire` varchar(225) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `telephone_locataire` varchar(225) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `profession_locataire` text CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `password_locataire` varchar(250) NOT NULL,
  `date_created` datetime NOT NULL,
  `status` int NOT NULL DEFAULT '0',
  PRIMARY KEY (`id_locataire`),
  UNIQUE KEY `code_locataire` (`code_locataire`),
  KEY `pro_id` (`pro_id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Déchargement des données de la table `locataire`
--

INSERT INTO `locataire` (`id_locataire`, `code_locataire`, `pro_id`, `nom_locataire`, `telephone_locataire`, `profession_locataire`, `password_locataire`, `date_created`, `status`) VALUES
(1, 'LOC-AVUKF7L', 1, 'Andre Komagate', '0566015510', 'Informaticien', 'LOC-01', '2025-03-31 17:47:45', 1),
(2, 'LOC-Q62GVDJ', 1, 'KOUADIO ROLAND', '0566015589', 'Informaticien', 'LOC-01', '2025-07-21 12:51:59', 1);

-- --------------------------------------------------------

--
-- Structure de la table `location`
--

DROP TABLE IF EXISTS `location`;
CREATE TABLE IF NOT EXISTS `location` (
  `id_location` int NOT NULL AUTO_INCREMENT,
  `code_location` varchar(225) CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci NOT NULL,
  `appart_id` int NOT NULL,
  `locataire_id` int NOT NULL,
  `caution_location` int NOT NULL,
  `date_debut` date NOT NULL,
  `date_fin` date DEFAULT NULL,
  `status` int NOT NULL DEFAULT '0',
  PRIMARY KEY (`id_location`),
  UNIQUE KEY `code_location` (`code_location`),
  KEY `fk_client` (`locataire_id`),
  KEY `fk_appartement` (`appart_id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb3;

--
-- Déchargement des données de la table `location`
--

INSERT INTO `location` (`id_location`, `code_location`, `appart_id`, `locataire_id`, `caution_location`, `date_debut`, `date_fin`, `status`) VALUES
(1, 'LOC-SQMWLTG', 1, 1, 2, '2025-03-31', '2025-05-31', 0),
(2, 'LOC-DIOE7K2', 2, 2, 2, '2025-07-21', '2025-09-21', 0);

-- --------------------------------------------------------

--
-- Structure de la table `paiement`
--

DROP TABLE IF EXISTS `paiement`;
CREATE TABLE IF NOT EXISTS `paiement` (
  `id_paiement` int NOT NULL AUTO_INCREMENT,
  `code_paiement` varchar(225) NOT NULL,
  `heberge_id` int NOT NULL,
  `mode_paiement` varchar(225) NOT NULL,
  `montant_paiement` float NOT NULL,
  `date_debut` date NOT NULL,
  `date_fin` date NOT NULL,
  `status` int NOT NULL DEFAULT '0',
  PRIMARY KEY (`id_paiement`),
  KEY `heberge_id` (`heberge_id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Déchargement des données de la table `paiement`
--

INSERT INTO `paiement` (`id_paiement`, `code_paiement`, `heberge_id`, `mode_paiement`, `montant_paiement`, `date_debut`, `date_fin`, `status`) VALUES
(1, 'PRO-SYNU8T1', 1, '2', 90000, '2025-03-31', '2026-03-31', 1);

-- --------------------------------------------------------

--
-- Structure de la table `paiement_loyer`
--

DROP TABLE IF EXISTS `paiement_loyer`;
CREATE TABLE IF NOT EXISTS `paiement_loyer` (
  `id_loyer` int NOT NULL AUTO_INCREMENT,
  `code_loyer` varchar(250) CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci NOT NULL,
  `location_id` int NOT NULL,
  `montant_loyer` int NOT NULL,
  `nombre_mois` int NOT NULL,
  `mode_paiement` varchar(50) CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci DEFAULT NULL,
  `date_created` date NOT NULL,
  `date_fin` date DEFAULT NULL,
  `date_expired` date DEFAULT NULL,
  `status` int NOT NULL DEFAULT '0',
  PRIMARY KEY (`id_loyer`),
  UNIQUE KEY `code_loyer` (`code_loyer`),
  KEY `fk_location` (`location_id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb3;

--
-- Déchargement des données de la table `paiement_loyer`
--

INSERT INTO `paiement_loyer` (`id_loyer`, `code_loyer`, `location_id`, `montant_loyer`, `nombre_mois`, `mode_paiement`, `date_created`, `date_fin`, `date_expired`, `status`) VALUES
(1, 'LOC-6OSUPDN', 1, 30000, 2, '2', '2025-03-31', '2025-05-31', NULL, 1),
(2, 'SX119', 1, 100000, 3, '2', '2024-04-22', '2024-07-22', NULL, 0),
(3, 'LOC-7HDJ14E', 1, 15000, 1, '2', '2025-07-21', '2025-08-21', NULL, 1),
(4, 'LOC-EMYHAIJ', 2, 40000, 2, '2', '2025-07-21', '2025-09-21', NULL, 1);

-- --------------------------------------------------------

--
-- Structure de la table `proprietaire`
--

DROP TABLE IF EXISTS `proprietaire`;
CREATE TABLE IF NOT EXISTS `proprietaire` (
  `id_pro` int NOT NULL AUTO_INCREMENT,
  `code_pro` varchar(225) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `admin_id` int NOT NULL,
  `nom_pro` varchar(225) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `telephone_pro` varchar(225) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `password_pro` varchar(225) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `piece_pro` text CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `photo_recto_pro` text CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `photo_verso_pro` text CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `date_created` datetime NOT NULL,
  `status` int NOT NULL DEFAULT '0',
  PRIMARY KEY (`id_pro`),
  KEY `nous_id` (`admin_id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Déchargement des données de la table `proprietaire`
--

INSERT INTO `proprietaire` (`id_pro`, `code_pro`, `admin_id`, `nom_pro`, `telephone_pro`, `password_pro`, `piece_pro`, `photo_recto_pro`, `photo_verso_pro`, `date_created`, `status`) VALUES
(1, 'PRO-61B8S98', 3, 'Louis Quinci', '0566017722', 'ea90139b21f1f2300a97f9cdf52e4e9fc0e421d4', 'PIECE129M', 'assets/img/photo_recto/67ead2331fc0e.jpg', 'assets/img/photo_verso/67ead23389174.jpg', '2025-03-31 17:34:43', 1);

-- --------------------------------------------------------

--
-- Structure de la table `retrait`
--

DROP TABLE IF EXISTS `retrait`;
CREATE TABLE IF NOT EXISTS `retrait` (
  `id_retrait` int NOT NULL AUTO_INCREMENT,
  `code` varchar(250) NOT NULL,
  `admin_id` int NOT NULL,
  `pro_id` int NOT NULL,
  `montant` float NOT NULL,
  `moyen` varchar(225) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `date_created` datetime NOT NULL,
  `status` int NOT NULL DEFAULT '0',
  PRIMARY KEY (`id_retrait`),
  KEY `admin_id` (`admin_id`),
  KEY `pro_id` (`pro_id`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Déchargement des données de la table `retrait`
--

INSERT INTO `retrait` (`id_retrait`, `code`, `admin_id`, `pro_id`, `montant`, `moyen`, `date_created`, `status`) VALUES
(1, 'RE-XEAR1662', 3, 1, 100, '2', '2025-04-21 00:53:56', 0),
(2, 'RE-IUJ2H0J', 3, 1, 200, '2', '2025-04-21 08:55:56', 1),
(3, 'RE-C6GCUAV', 3, 1, 100, '1', '2025-04-21 08:59:42', 1),
(4, 'RE-QRHOJ29', 3, 1, 100, '2', '2025-04-21 09:01:33', 1),
(5, 'RE-FI0C14B', 3, 1, 600, '2', '2025-04-22 16:07:30', 1),
(6, 'RE-5CNHAUY', 3, 1, 5000, '2', '2025-05-06 11:24:51', 1);

-- --------------------------------------------------------

--
-- Structure de la table `role`
--

DROP TABLE IF EXISTS `role`;
CREATE TABLE IF NOT EXISTS `role` (
  `id_role` int NOT NULL AUTO_INCREMENT,
  `libelle` varchar(225) NOT NULL,
  `status` int NOT NULL DEFAULT '0',
  PRIMARY KEY (`id_role`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Déchargement des données de la table `role`
--

INSERT INTO `role` (`id_role`, `libelle`, `status`) VALUES
(1, 'SUPER ADMIN', 1),
(2, 'ADMIN', 2);

-- --------------------------------------------------------

--
-- Structure de la table `type_appart`
--

DROP TABLE IF EXISTS `type_appart`;
CREATE TABLE IF NOT EXISTS `type_appart` (
  `id_type` int NOT NULL AUTO_INCREMENT,
  `libelle_type` varchar(225) NOT NULL,
  `pro_id` int NOT NULL,
  PRIMARY KEY (`id_type`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Déchargement des données de la table `type_appart`
--

INSERT INTO `type_appart` (`id_type`, `libelle_type`, `pro_id`) VALUES
(1, 'Magasin', 1),
(2, 'Immeuble', 1),
(3, 'Maison Simple', 1);

--
-- Contraintes pour les tables déchargées
--

--
-- Contraintes pour la table `admin`
--
ALTER TABLE `admin`
  ADD CONSTRAINT `admin_ibfk_1` FOREIGN KEY (`role_id`) REFERENCES `role` (`id_role`) ON DELETE RESTRICT ON UPDATE RESTRICT,
  ADD CONSTRAINT `admin_ibfk_2` FOREIGN KEY (`admin_id`) REFERENCES `admin` (`id_admin`) ON DELETE RESTRICT ON UPDATE RESTRICT;

--
-- Contraintes pour la table `appart`
--
ALTER TABLE `appart`
  ADD CONSTRAINT `appart_ibfk_1` FOREIGN KEY (`pro_id`) REFERENCES `proprietaire` (`id_pro`) ON DELETE RESTRICT ON UPDATE RESTRICT,
  ADD CONSTRAINT `appart_ibfk_2` FOREIGN KEY (`type_appart_id`) REFERENCES `type_appart` (`id_type`) ON DELETE RESTRICT ON UPDATE RESTRICT;

--
-- Contraintes pour la table `hebergement`
--
ALTER TABLE `hebergement`
  ADD CONSTRAINT `hebergement_ibfk_1` FOREIGN KEY (`pro_id`) REFERENCES `proprietaire` (`id_pro`) ON DELETE RESTRICT ON UPDATE RESTRICT,
  ADD CONSTRAINT `hebergement_ibfk_2` FOREIGN KEY (`forfait_id`) REFERENCES `forfait` (`id_forfait`) ON DELETE RESTRICT ON UPDATE RESTRICT;

--
-- Contraintes pour la table `locataire`
--
ALTER TABLE `locataire`
  ADD CONSTRAINT `locataire_ibfk_1` FOREIGN KEY (`pro_id`) REFERENCES `proprietaire` (`id_pro`) ON DELETE RESTRICT ON UPDATE RESTRICT;

--
-- Contraintes pour la table `location`
--
ALTER TABLE `location`
  ADD CONSTRAINT `location_ibfk_1` FOREIGN KEY (`appart_id`) REFERENCES `appart` (`id_appart`) ON DELETE RESTRICT ON UPDATE RESTRICT,
  ADD CONSTRAINT `location_ibfk_2` FOREIGN KEY (`locataire_id`) REFERENCES `locataire` (`id_locataire`) ON DELETE RESTRICT ON UPDATE RESTRICT;

--
-- Contraintes pour la table `paiement`
--
ALTER TABLE `paiement`
  ADD CONSTRAINT `paiement_ibfk_1` FOREIGN KEY (`heberge_id`) REFERENCES `hebergement` (`id_heberge`) ON DELETE RESTRICT ON UPDATE RESTRICT;

--
-- Contraintes pour la table `paiement_loyer`
--
ALTER TABLE `paiement_loyer`
  ADD CONSTRAINT `paiement_loyer_ibfk_2` FOREIGN KEY (`location_id`) REFERENCES `location` (`id_location`) ON DELETE RESTRICT ON UPDATE RESTRICT;

--
-- Contraintes pour la table `proprietaire`
--
ALTER TABLE `proprietaire`
  ADD CONSTRAINT `proprietaire_ibfk_1` FOREIGN KEY (`admin_id`) REFERENCES `admin` (`id_admin`) ON DELETE RESTRICT ON UPDATE RESTRICT;

--
-- Contraintes pour la table `retrait`
--
ALTER TABLE `retrait`
  ADD CONSTRAINT `retrait_ibfk_1` FOREIGN KEY (`admin_id`) REFERENCES `admin` (`id_admin`) ON DELETE RESTRICT ON UPDATE RESTRICT,
  ADD CONSTRAINT `retrait_ibfk_2` FOREIGN KEY (`pro_id`) REFERENCES `proprietaire` (`id_pro`) ON DELETE RESTRICT ON UPDATE RESTRICT;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
