-- phpMyAdmin SQL Dump
-- version 5.1.1
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1:3306
-- Généré le : lun. 15 sep. 2025 à 07:43
-- Version du serveur : 5.7.36
-- Version de PHP : 7.4.26

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `formulaire`
--

-- --------------------------------------------------------

--
-- Structure de la table `client`
--

DROP TABLE IF EXISTS `client`;
CREATE TABLE IF NOT EXISTS `client` (
  `id` int(3) UNSIGNED ZEROFILL NOT NULL AUTO_INCREMENT,
  `Nom` varchar(20) NOT NULL,
  `Prenom` varchar(15) NOT NULL,
  `Age` int(11) NOT NULL,
  `Inscription` date NOT NULL,
  `Photo` longblob NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=116 DEFAULT CHARSET=utf8;

--
-- Déchargement des données de la table `client`
--

INSERT INTO `client` (`id`, `Nom`, `Prenom`, `Age`, `Inscription`, `Photo`) VALUES
(097, 'Mr', 'Tahiana', 22, '2024-11-17', 0x636f6d6d656e74732d322e6a7067),
(099, 'Yael', 'Hasina', 70, '2024-12-15', 0x7465616d2d362e6a7067),
(100, 'Dev ', 'Manantsoa', 20, '2024-11-30', 0x74657374696d6f6e69616c732d352e6a7067),
(101, 'Tolotra', 'Niaina', 23, '2024-11-25', 0x74657374696d6f6e69616c732d322e6a7067),
(107, 'Ranto', 'Xavi', 22, '2024-12-28', 0x73656e696f722d6d616e2d77656172696e672d77686974652d666163652d6d61736b2d636f7669642d31392d63616d706169676e2d776974682d64657369676e2d73706163652e6a706567),
(108, 'Kim', 'Eduard', 23, '2024-12-07', 0x70726f66696c2e6a7067),
(112, ' Romy', 'jojo', 23, '2024-11-22', 0x74657374696d6f6e69616c2d312e6a7067),
(113, ' Helas', 'Tomy', 22, '2024-11-20', 0x7465616d2d312e6a7067),
(114, ' Edmon', 'Ricka', 11, '2024-11-14', 0x74657374696d6f6e69616c2d332e6a7067),
(115, ' Feno', 'Soa', 21, '2024-12-05', 0x74657374696d6f6e69616c2d342e6a7067);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
