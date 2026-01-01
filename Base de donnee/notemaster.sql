-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1
-- Généré le : dim. 23 juin 2024 à 12:13
-- Version du serveur : 10.4.32-MariaDB
-- Version de PHP : 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `notemaster`
--

-- --------------------------------------------------------

--
-- Structure de la table `classes`
--

CREATE TABLE `classes` (
  `id` int(11) NOT NULL,
  `nom_classe` varchar(250) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Déchargement des données de la table `classes`
--

INSERT INTO `classes` (`id`, `nom_classe`) VALUES
(1, '6ème'),
(2, '5ème'),
(3, '4ème'),
(4, '3ème'),
(5, '2nde'),
(6, '1ère'),
(7, 'Tle');

-- --------------------------------------------------------

--
-- Structure de la table `contact`
--

CREATE TABLE `contact` (
  `id` int(11) NOT NULL,
  `nom` varchar(250) NOT NULL,
  `prenom` varchar(250) NOT NULL,
  `objet` varchar(250) NOT NULL,
  `message` varchar(250) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `eleves`
--

CREATE TABLE `eleves` (
  `id` int(11) NOT NULL,
  `matricule` varchar(250) NOT NULL,
  `nom` varchar(250) NOT NULL,
  `prenom` varchar(250) NOT NULL,
  `naissance` varchar(250) NOT NULL,
  `classe_id` int(11) DEFAULT NULL,
  `note_id` int(11) DEFAULT NULL,
  `email_parents` varchar(250) NOT NULL,
  `numero_parents` varchar(250) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Déchargement des données de la table `eleves`
--

INSERT INTO `eleves` (`id`, `matricule`, `nom`, `prenom`, `naissance`, `classe_id`, `note_id`, `email_parents`, `numero_parents`) VALUES
(1, '106070006067', 'KOUDAOUA', 'Hugues', '2024-06-23', 7, NULL, 'hugues@gmail.com', '90989880'),
(2, '103400050020', 'AMADOU', 'Bachad', '2024-06-23', 7, NULL, 'bachad@gmail.com', '98877665'),
(3, '103400050020', 'ASSOGBA', 'Elvine', '2024-06-23', 5, NULL, 'elvine@gmail.com', '60688073');

-- --------------------------------------------------------

--
-- Structure de la table `notes`
--

CREATE TABLE `notes` (
  `id` int(11) NOT NULL,
  `intero1_francais` varchar(250) NOT NULL,
  `intero2_francais` varchar(250) NOT NULL,
  `devoir1_francais` varchar(250) NOT NULL,
  `devoir2_francais` varchar(250) NOT NULL,
  `moyenne_francais` varchar(250) NOT NULL,
  `intero1_anglais` varchar(250) NOT NULL,
  `intero2_anglais` varchar(250) NOT NULL,
  `devoir1_anglais` varchar(250) NOT NULL,
  `devoir2_anglais` varchar(250) NOT NULL,
  `moyenne_anglais` varchar(250) NOT NULL,
  `intero1_hist` varchar(250) NOT NULL,
  `intero2_hist` varchar(250) NOT NULL,
  `devoir1_hist` varchar(250) NOT NULL,
  `devoir2_hist` varchar(250) NOT NULL,
  `moyenne_hist` varchar(250) NOT NULL,
  `intero1_maths` varchar(250) NOT NULL,
  `intero2_maths` varchar(250) NOT NULL,
  `devoir1_maths` varchar(250) NOT NULL,
  `devoir2_maths` varchar(250) NOT NULL,
  `moyenne_maths` varchar(250) NOT NULL,
  `moyenne_generale` varchar(250) NOT NULL,
  `rang` varchar(250) NOT NULL,
  `decision` varchar(250) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Déchargement des données de la table `notes`
--

INSERT INTO `notes` (`id`, `intero1_francais`, `intero2_francais`, `devoir1_francais`, `devoir2_francais`, `moyenne_francais`, `intero1_anglais`, `intero2_anglais`, `devoir1_anglais`, `devoir2_anglais`, `moyenne_anglais`, `intero1_hist`, `intero2_hist`, `devoir1_hist`, `devoir2_hist`, `moyenne_hist`, `intero1_maths`, `intero2_maths`, `devoir1_maths`, `devoir2_maths`, `moyenne_maths`, `moyenne_generale`, `rang`, `decision`) VALUES
(1, '15', '05', '10', '15', '0', '1', '1', '1', '1', '1', '2', '2', '2', '2', '2', '2', '3', '3', '3', '3', '15', '2', 'Admis'),
(2, '0', '0', '1', '1', '1', '1', '1', '1', '1', '1', '2', '2', '2', '2', '2', '2', '3', '3', '3', '3', '12', '3', 'Admis'),
(3, '0', '0', '1', '5', '0', '1', '1', '1', '1', '1', '2', '2', '2', '2', '2', '2', '3', '3', '3', '3', '6', '100', 'Echoué'),
(4, '0', '0', '1', '5', '0', '1', '1', '1', '1', '1', '2', '2', '2', '2', '2', '2', '3', '3', '3', '3', '0', '000', 'Echoué'),
(5, '10', '12', '15', '15', '0', '18', '19', '165', '12', '16', '2', '2', '2', '2', '2', '2', '3', '3', '3', '3', '11', '19', 'Redoublé'),
(6, '10', '12', '15', '15', '0', '18', '19', '165', '12', '16', '2', '2', '2', '2', '2', '2', '3', '3', '3', '3', '11', '19', 'Redoublé');

-- --------------------------------------------------------

--
-- Structure de la table `parents`
--

CREATE TABLE `parents` (
  `id` int(11) NOT NULL,
  `nom` varchar(250) NOT NULL,
  `email` varchar(250) NOT NULL,
  `phone` varchar(250) NOT NULL,
  `password` varchar(250) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Déchargement des données de la table `parents`
--

INSERT INTO `parents` (`id`, `nom`, `email`, `phone`, `password`) VALUES
(1, 'KOUDAHOUA Hugues ', 'hugues@gmail.com', '97717996', '$2y$10$MdOZbnfHn5rr3/mXjkTcJuTHaNi10ZZPD7ffV2Mk3Vh42haj7cj1y'),
(2, 'hugues KOUDAHOUA', 'marcelin@gmail.com', '097717996', '$2y$10$vn0cKhUtLaXrEMbAUkblJ.btjY4V21QBqwUrKRkbDY8G0Szzc55Im'),
(3, 'Elvine ASSOGBA', 'elvine@gmail.com', '97717986', '$2y$10$1oe1X7N1AcLD1DUm0mNIxeBZUn4zLIcTohHcv2wzGwkIfDyueTeha');

-- --------------------------------------------------------

--
-- Structure de la table `questions`
--

CREATE TABLE `questions` (
  `id` int(11) NOT NULL,
  `nom` varchar(250) NOT NULL,
  `email` varchar(250) NOT NULL,
  `question` varchar(250) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Déchargement des données de la table `questions`
--

INSERT INTO `questions` (`id`, `nom`, `email`, `question`) VALUES
(1, 'Hugues KOUDAHOUA', 'huguesjordankoudahoua@gmail.com', 'Je suis admis'),
(2, 'Hugues KOUDAHOUA', 'huguesjordankoudahoua@gmail.com', 'Je suis admis'),
(3, 'Hugues KOUDAHOUA', 'huguesjordankoudahoua@gmail.com', 'Je suis admis'),
(4, 'hugues KOUDAHOUA', 'marcelin@gmail.com', 'KKKKKKKKKKKKKKKKKKKKKKKKKKKKK'),
(5, 'hugues KOUDAHOUA', 'marcelin@gmail.com', 'KKKKKKKKKKKKKKKKKKKKKKKKKKKKK'),
(6, 'Elvine ASSOGBA', 'elvine@gmail.com', 'J\'ai eu un problème lors des calcules de ma moyenne'),
(7, 'Hugues KOUDAHOUA', 'huguesjordankoudahoua@gmail.com', 'C\'est quand la rentée scolaire ?'),
(8, 'Hugues KOUDAHOUA', 'huguesjordankoudahoua@gmail.com', 'Pourquoi je ne retrouve pas ma moyenne ?'),
(9, 'Hugo BOSSOU', 'philipe@gmail.com', 'C\'est quand les cour de renforcement ?'),
(10, 'Hugo BOSSOU', 'philipe@gmail.com', 'C\'est quand la fête de fin d\'année  ?');

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `classes`
--
ALTER TABLE `classes`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `contact`
--
ALTER TABLE `contact`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `eleves`
--
ALTER TABLE `eleves`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `notes`
--
ALTER TABLE `notes`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `parents`
--
ALTER TABLE `parents`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `questions`
--
ALTER TABLE `questions`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT pour les tables déchargées
--

--
-- AUTO_INCREMENT pour la table `classes`
--
ALTER TABLE `classes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT pour la table `contact`
--
ALTER TABLE `contact`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `eleves`
--
ALTER TABLE `eleves`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT pour la table `notes`
--
ALTER TABLE `notes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT pour la table `parents`
--
ALTER TABLE `parents`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT pour la table `questions`
--
ALTER TABLE `questions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
