-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1
-- Généré le : mer. 08 juil. 2026 à 03:54
-- Version du serveur : 10.4.32-MariaDB
-- Version de PHP : 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `inpp_finance`
--

-- --------------------------------------------------------

--
-- Structure de la table `departements_formations`
--

CREATE TABLE `departements_formations` (
  `id_formation` int(11) NOT NULL,
  `departement_technique` varchar(100) NOT NULL,
  `nom_formation` varchar(150) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `departements_formations`
--

INSERT INTO `departements_formations` (`id_formation`, `departement_technique`, `nom_formation`) VALUES
(1, 'ÉLECTRONIQUE', 'Audio radio/vidéofréquence'),
(2, 'ÉLECTRONIQUE', 'Énergie renouvelable PV'),
(3, 'ÉLECTRONIQUE', 'Maintenance des micro-ordinateurs et réseau local'),
(4, 'ÉLECTRICITÉ', 'Électricité de bâtiment'),
(5, 'ÉLECTRICITÉ', 'Électricité industrielle'),
(6, 'MÉCANIQUE AUTOMOBILE', 'Moteurs Essence/Diesel'),
(7, 'MÉCANIQUE AUTOMOBILE', 'Pompe d’injection'),
(8, 'MÉCANIQUE AUTOMOBILE', 'Injection électronique'),
(9, 'MÉCANIQUE AUTOMOBILE', 'Électricité auto'),
(10, 'MÉCANIQUE AUTOMOBILE', 'Conduite VL'),
(11, 'MÉCANIQUE AUTOMOBILE', 'Climatisation auto'),
(12, 'MÉCANIQUE GÉNÉRALE', 'Tournage'),
(13, 'MÉCANIQUE GÉNÉRALE', 'Ajustage'),
(14, 'MÉCANIQUE GÉNÉRALE', 'Fraisage'),
(15, 'BÂTIMENT & GÉNIE CIVIL', 'Maçonnerie'),
(16, 'BÂTIMENT & GÉNIE CIVIL', 'Menuiserie & ébénisterie'),
(17, 'BÂTIMENT & GÉNIE CIVIL', 'Dessin de bâtiment'),
(18, 'BÂTIMENT & GÉNIE CIVIL', 'Carrelage'),
(19, 'BÂTIMENT & GÉNIE CIVIL', 'Peinture'),
(20, 'INFORMATIQUE', 'Bureautique (Word, Excel, PowerPoint)'),
(21, 'INFORMATIQUE', 'Initiation Internet'),
(22, 'INFORMATIQUE', 'HTML & CSS'),
(23, 'INFORMATIQUE', 'Réseaux'),
(24, 'INFORMATIQUE', 'IT Essentials (Cisco)'),
(25, 'INFORMATIQUE', 'Linux'),
(26, 'INFORMATIQUE', 'Outlook'),
(27, 'COMMERCE, ADMINISTRATION & MODE', 'Coupe & couture'),
(28, 'COMMERCE, ADMINISTRATION & MODE', 'Esthétique & coiffure'),
(29, 'COMMERCE, ADMINISTRATION & MODE', 'Français (EOE)'),
(30, 'COMMERCE, ADMINISTRATION & MODE', 'Anglais (Niv 1 & 2)'),
(31, 'COMMERCE, ADMINISTRATION & MODE', 'Comptabilité'),
(32, 'COMMERCE, ADMINISTRATION & MODE', 'Secrétariat'),
(33, 'HÔTELLERIE & RESTAURATION', 'Restauration'),
(34, 'HÔTELLERIE & RESTAURATION', 'Pâtisserie'),
(35, 'HÔTELLERIE & RESTAURATION', 'Cuisine'),
(36, 'HÔTELLERIE & RESTAURATION', 'Hébergement'),
(37, 'HÔTELLERIE & RESTAURATION', 'Accueil & protocole'),
(38, 'FROID & CLIMATISATION', 'Froid ménager'),
(39, 'CONTRÔLE TECHNIQUE', 'Contrôle technique automobile');

-- --------------------------------------------------------

--
-- Structure de la table `inscriptions_formations`
--

CREATE TABLE `inscriptions_formations` (
  `id_inscription` int(11) NOT NULL,
  `id_utilisateur` int(11) NOT NULL,
  `id_formation` int(11) NOT NULL,
  `montant_total_du` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `inscriptions_formations`
--

INSERT INTO `inscriptions_formations` (`id_inscription`, `id_utilisateur`, `id_formation`, `montant_total_du`) VALUES
(1, 4, 22, 100000.00),
(2, 6, 30, 150000.00),
(3, 7, 23, 150000.00);

-- --------------------------------------------------------

--
-- Structure de la table `transactions`
--

CREATE TABLE `transactions` (
  `id_transaction` int(11) NOT NULL,
  `id_inscription` int(11) NOT NULL,
  `num_recu_bordereau` varchar(100) NOT NULL,
  `montant_verse` decimal(10,2) NOT NULL,
  `mode_paiement` enum('Especes','Banque','Mobile Money') NOT NULL,
  `date_operation` timestamp NOT NULL DEFAULT current_timestamp(),
  `enregistre_par` int(11) NOT NULL,
  `devise` varchar(3) DEFAULT 'CDF'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `transactions`
--

INSERT INTO `transactions` (`id_transaction`, `id_inscription`, `num_recu_bordereau`, `montant_verse`, `mode_paiement`, `date_operation`, `enregistre_par`, `devise`) VALUES
(1, 1, 'REC-20260625235848-926', 50000.00, 'Banque', '2026-06-25 21:58:48', 2, 'CDF'),
(2, 2, 'REC-20260628160908-586', 50000.00, 'Especes', '2026-06-28 14:09:09', 2, 'CDF'),
(3, 1, 'REC-20260628160932-137', 100000.00, 'Especes', '2026-06-28 14:09:32', 2, 'CDF'),
(4, 3, 'REC-20260705131909-298', 150000.00, 'Banque', '2026-07-05 11:19:09', 2, 'CDF');

-- --------------------------------------------------------

--
-- Structure de la table `utilisateurs`
--

CREATE TABLE `utilisateurs` (
  `id_utilisateur` int(11) NOT NULL,
  `matricule` varchar(50) NOT NULL,
  `nom_complet` varchar(100) NOT NULL,
  `mot_de_passe` varchar(255) NOT NULL,
  `role` enum('client','comptable','direction') NOT NULL DEFAULT 'client',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `utilisateurs`
--

INSERT INTO `utilisateurs` (`id_utilisateur`, `matricule`, `nom_complet`, `mot_de_passe`, `role`, `created_at`) VALUES
(1, 'cli001', 'Ali Traoré', '$2y$10$uq.AJCEK5qm9BU6A.rEUheU4B8fpvT6abwI0eD2GPVOgIiMtNFuC.', 'client', '2026-06-22 16:36:03'),
(2, 'comptable1', 'Sadia Coulibaly', '$2y$10$mJgH.Qcl2nngSdspWJVQ7OYt7AkGmLfwIhrKsapwgcU470nIOWKNO', 'comptable', '2026-06-22 16:36:03'),
(3, 'direction1', 'Direction DIPRO', '$2y$10$2ug67GPnpY4.OwtkuZjdv.EEi.BgsdgImFwfipL5Yn/sDE/eooFWC', 'direction', '2026-06-22 16:36:03'),
(4, '012052', 'winner khonde', '$2y$10$aRKtUCmbpJafA6SZ.B0LPOVjSTciAQqE8JajcaEgP7tGDHOo.qvju', 'client', '2026-06-25 21:58:13'),
(5, 'inpp01', 'fiston kalala mayele', '$2y$10$vvRWONiaNwfZTbyO6eWm1eRBDi5yWNGgZbaWxBvdAAAoTNpaODWQm', 'client', '2026-06-28 14:03:45'),
(6, 'wisa', 'yowana  mukokoli', '$2y$10$q1rFpBaK3lJwDyzh9r.2fu.Fv0HezsFqjaqyGzfEA6u7QTOa/n/7m', 'client', '2026-06-28 14:08:35'),
(7, 'winner02', 'toko bombo', '$2y$10$kvg3.WLfchE/VWuexkBmB.hbRiAMO9xdhS9Xa09qHPyygXGbWCpeK', 'client', '2026-07-05 11:17:50');

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `departements_formations`
--
ALTER TABLE `departements_formations`
  ADD PRIMARY KEY (`id_formation`);

--
-- Index pour la table `inscriptions_formations`
--
ALTER TABLE `inscriptions_formations`
  ADD PRIMARY KEY (`id_inscription`),
  ADD KEY `id_utilisateur` (`id_utilisateur`),
  ADD KEY `id_formation` (`id_formation`);

--
-- Index pour la table `transactions`
--
ALTER TABLE `transactions`
  ADD PRIMARY KEY (`id_transaction`),
  ADD UNIQUE KEY `num_recu_bordereau` (`num_recu_bordereau`),
  ADD KEY `id_inscription` (`id_inscription`),
  ADD KEY `enregistre_par` (`enregistre_par`);

--
-- Index pour la table `utilisateurs`
--
ALTER TABLE `utilisateurs`
  ADD PRIMARY KEY (`id_utilisateur`),
  ADD UNIQUE KEY `matricule` (`matricule`);

--
-- AUTO_INCREMENT pour les tables déchargées
--

--
-- AUTO_INCREMENT pour la table `departements_formations`
--
ALTER TABLE `departements_formations`
  MODIFY `id_formation` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=40;

--
-- AUTO_INCREMENT pour la table `inscriptions_formations`
--
ALTER TABLE `inscriptions_formations`
  MODIFY `id_inscription` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT pour la table `transactions`
--
ALTER TABLE `transactions`
  MODIFY `id_transaction` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT pour la table `utilisateurs`
--
ALTER TABLE `utilisateurs`
  MODIFY `id_utilisateur` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- Contraintes pour les tables déchargées
--

--
-- Contraintes pour la table `inscriptions_formations`
--
ALTER TABLE `inscriptions_formations`
  ADD CONSTRAINT `inscriptions_formations_ibfk_1` FOREIGN KEY (`id_utilisateur`) REFERENCES `utilisateurs` (`id_utilisateur`),
  ADD CONSTRAINT `inscriptions_formations_ibfk_2` FOREIGN KEY (`id_formation`) REFERENCES `departements_formations` (`id_formation`);

--
-- Contraintes pour la table `transactions`
--
ALTER TABLE `transactions`
  ADD CONSTRAINT `transactions_ibfk_1` FOREIGN KEY (`id_inscription`) REFERENCES `inscriptions_formations` (`id_inscription`),
  ADD CONSTRAINT `transactions_ibfk_2` FOREIGN KEY (`enregistre_par`) REFERENCES `utilisateurs` (`id_utilisateur`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
