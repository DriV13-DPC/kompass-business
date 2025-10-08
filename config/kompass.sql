-- phpMyAdmin SQL Dump
-- version 4.8.5
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1:3306
-- Généré le :  lun. 26 mai 2025 à 16:48
-- Version du serveur :  5.7.26
-- Version de PHP :  7.2.18

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données :  `kompass_business`
--

-- --------------------------------------------------------

--
-- Structure de la table `article`
--

DROP TABLE IF EXISTS `article`;
CREATE TABLE IF NOT EXISTS `article` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `famille` int(11) NOT NULL,
  `designation` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `quantite` int(11) NOT NULL,
  `type` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `prixAchat` float NOT NULL,
  `prixHT` float NOT NULL,
  `margePourcent` float NOT NULL,
  `margeNum` float NOT NULL,
  `tva` float NOT NULL,
  `prixTTC` float NOT NULL,
  `complet` int(11) NOT NULL DEFAULT '1',
  PRIMARY KEY (`id`),
  KEY `famille` (`famille`)
) ENGINE=MyISAM AUTO_INCREMENT=877 DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Structure de la table `bdsav`
--

DROP TABLE IF EXISTS `bdsav`;
CREATE TABLE IF NOT EXISTS `bdsav` (
  `num` int(11) NOT NULL AUTO_INCREMENT,
  `numcli` int(11) DEFAULT NULL,
  `daterecup` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `telcli` text NOT NULL,
  `codmach` int(6) NOT NULL,
  `etat` text NOT NULL,
  `sympt` text NOT NULL,
  `mdpwindows` text,
  `codvend` int(4) NOT NULL,
  `bat` text,
  `chargeur` text,
  `accessoire` text,
  `codtech` int(4) DEFAULT NULL,
  `avisvend` text,
  `garanti` text,
  `cause` text,
  `tarif` text,
  `dateRestitution` date DEFAULT NULL,
  `dateRendu` date DEFAULT NULL,
  `listArticle` json NOT NULL,
  `idFacture` int(11) NOT NULL,
  `listID` int(11) NOT NULL,
  `factureList` int(11) NOT NULL DEFAULT '0',
  `sign` int(11) NOT NULL DEFAULT '0',
  `signRestitution` int(11) NOT NULL DEFAULT '0',
  PRIMARY KEY (`num`),
  KEY `numcli` (`numcli`),
  KEY `idFacture` (`idFacture`),
  KEY `listID` (`listID`)
) ENGINE=MyISAM AUTO_INCREMENT=118 DEFAULT CHARSET=utf8;

--
-- Structure de la table `clients`
--

DROP TABLE IF EXISTS `clients`;
CREATE TABLE IF NOT EXISTS `clients` (
  `numcli` int(11) NOT NULL AUTO_INCREMENT,
  `tel` varchar(255) NOT NULL,
  `nom` text NOT NULL,
  `prenom` text NOT NULL,
  `adresse` text NOT NULL,
  `cp` int(5) NOT NULL,
  `ville` text NOT NULL,
  `email` text,
  `remise` text NOT NULL,
  `segment` text,
  PRIMARY KEY (`numcli`),
  KEY `tel` (`tel`)
) ENGINE=MyISAM AUTO_INCREMENT=235 DEFAULT CHARSET=utf8;

--
-- Structure de la table `commande`
--

DROP TABLE IF EXISTS `commande`;
CREATE TABLE IF NOT EXISTS `commande` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `clientID` int(11) NOT NULL,
  `listID` int(11) NOT NULL,
  `accompte` float NOT NULL DEFAULT '0',
  `accompteID` int(11) NOT NULL DEFAULT '-1',
  `tarif` float NOT NULL,
  `commentaire` text COLLATE utf8_unicode_ci NOT NULL,
  `dateCreation` date DEFAULT NULL,
  `dateCommande` date DEFAULT NULL,
  `dateArrive` date DEFAULT NULL,
  `status` int(11) NOT NULL,
  `factureID` int(11) NOT NULL DEFAULT '-1',
  `sign` int(11) NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `declarant`
--

DROP TABLE IF EXISTS `declarant`;
CREATE TABLE IF NOT EXISTS `declarant` (
  `dec_ID` int(20) NOT NULL AUTO_INCREMENT,
  `client_ID` int(11) NOT NULL,
  `nom_dec` varchar(20) COLLATE utf8_unicode_ci NOT NULL,
  `prenom_dec` varchar(50) COLLATE utf8_unicode_ci NOT NULL,
  `tel_dec` varchar(10) COLLATE utf8_unicode_ci NOT NULL,
  PRIMARY KEY (`dec_ID`),
  KEY `client_ID` (`client_ID`)
) ENGINE=MyISAM AUTO_INCREMENT=173 DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Structure de la table `devisindependant`
--

DROP TABLE IF EXISTS `devisindependant`;
CREATE TABLE IF NOT EXISTS `devisindependant` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `commentaire` text COLLATE utf8_unicode_ci NOT NULL,
  `listArticle` json NOT NULL,
  `date` date NOT NULL,
  `clientID` int(11) NOT NULL,
  `accompte` float NOT NULL DEFAULT '0',
  `tarif` float NOT NULL,
  `listID` int(11) NOT NULL,
  `accompteID` int(11) NOT NULL,
  `factureID` int(11) NOT NULL DEFAULT '0',
  `sign` int(11) NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`),
  KEY `clientID` (`clientID`)
) ENGINE=MyISAM AUTO_INCREMENT=313 DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Structure de la table `facture`
--

DROP TABLE IF EXISTS `facture`;
CREATE TABLE IF NOT EXISTS `facture` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `idBdsav` int(11) NOT NULL,
  `solde` float NOT NULL,
  `date` date NOT NULL,
  `montant` float NOT NULL,
  `idFactureIndp` int(11) NOT NULL,
  `idCommande` int(11) NOT NULL DEFAULT '-1',
  PRIMARY KEY (`id`),
  KEY `idBdsav` (`idBdsav`),
  KEY `idFactureIndp` (`idFactureIndp`)
) ENGINE=MyISAM AUTO_INCREMENT=2175 DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
--
-- Structure de la table `factureachat`
--

DROP TABLE IF EXISTS `factureachat`;
CREATE TABLE IF NOT EXISTS `factureachat` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `commentaire` text COLLATE utf8_unicode_ci NOT NULL,
  `societeID` int(11) NOT NULL,
  `date` date NOT NULL,
  `listID` int(11) NOT NULL,
  `solde` float NOT NULL,
  `montant` float NOT NULL,
  PRIMARY KEY (`id`),
  KEY `societeID` (`societeID`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `factureindependant`
--

DROP TABLE IF EXISTS `factureindependant`;
CREATE TABLE IF NOT EXISTS `factureindependant` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `commentaire` text COLLATE utf8_unicode_ci NOT NULL,
  `listArticle` json NOT NULL,
  `clientID` int(11) NOT NULL,
  `date` date NOT NULL,
  `devis` int(11) NOT NULL DEFAULT '-1',
  `idFacture` int(11) NOT NULL,
  `listID` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `clientID` (`clientID`),
  KEY `idFacture` (`idFacture`)
) ENGINE=MyISAM AUTO_INCREMENT=2086 DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Structure de la table `famille`
--

DROP TABLE IF EXISTS `famille`;
CREATE TABLE IF NOT EXISTS `famille` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `designation` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `tva` float NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=37 DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Structure de la table `fournisseur`
--

DROP TABLE IF EXISTS `fournisseur`;
CREATE TABLE IF NOT EXISTS `fournisseur` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `societe` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `tel` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `adresse` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `cp` int(11) NOT NULL,
  `ville` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `soldeTotal` float NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `historique`
--

DROP TABLE IF EXISTS `historique`;
CREATE TABLE IF NOT EXISTS `historique` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `date` date NOT NULL,
  `article` int(11) NOT NULL,
  `quantite` int(11) NOT NULL,
  `entre` int(11) NOT NULL,
  `factureAchatID` int(11) NOT NULL DEFAULT '-1',
  PRIMARY KEY (`id`),
  KEY `date` (`date`)
) ENGINE=MyISAM AUTO_INCREMENT=644 DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Structure de la table `listarticletable`
--

DROP TABLE IF EXISTS `listarticletable`;
CREATE TABLE IF NOT EXISTS `listarticletable` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `idArticle` int(11) NOT NULL,
  `baseHT` float NOT NULL,
  `remise` varchar(255) COLLATE utf8_unicode_ci NOT NULL DEFAULT '-1',
  `quantite` int(11) NOT NULL,
  `commentaire` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `prixArbitraire` float NOT NULL DEFAULT '-1',
  `devis` int(11) NOT NULL,
  `baseTVA` float NOT NULL,
  `baseTTC` float NOT NULL,
  `linkID` int(11) NOT NULL,
  `baseAchat` float NOT NULL,
  PRIMARY KEY (`id`),
  KEY `linkID` (`linkID`)
) ENGINE=MyISAM AUTO_INCREMENT=9069 DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Structure de la table `listlinker`
--

DROP TABLE IF EXISTS `listlinker`;
CREATE TABLE IF NOT EXISTS `listlinker` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=7182 DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Structure de la table `machines`
--

DROP TABLE IF EXISTS `machines`;
CREATE TABLE IF NOT EXISTS `machines` (
  `code` int(6) NOT NULL AUTO_INCREMENT,
  `label` text NOT NULL,
  `marque` text NOT NULL,
  `couleur` text NOT NULL,
  PRIMARY KEY (`code`)
) ENGINE=MyISAM AUTO_INCREMENT=88 DEFAULT CHARSET=utf8;

--
-- Structure de la table `moyendepaiement`
--

DROP TABLE IF EXISTS `moyendepaiement`;
CREATE TABLE IF NOT EXISTS `moyendepaiement` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `moyen` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=13 DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Structure de la table `reglement`
--

DROP TABLE IF EXISTS `reglement`;
CREATE TABLE IF NOT EXISTS `reglement` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `idFact` int(11) NOT NULL,
  `idMoyen` int(11) NOT NULL,
  `montant` float NOT NULL,
  `date` date NOT NULL,
  `devisAccompteID` int(11) NOT NULL DEFAULT '0',
  `commentaire` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `idFactureAchat` int(11) NOT NULL DEFAULT '-1',
  `idBonCmd` int(11) NOT NULL DEFAULT '-1',
  PRIMARY KEY (`id`),
  KEY `idMoyen` (`idMoyen`),
  KEY `idFact` (`idFact`)
) ENGINE=MyISAM AUTO_INCREMENT=1986 DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Structure de la table `segmentation`
--

DROP TABLE IF EXISTS `segmentation`;
CREATE TABLE IF NOT EXISTS `segmentation` (
  `idsegment` int(11) NOT NULL AUTO_INCREMENT,
  `nomsegment` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `commentaire` text COLLATE utf8_unicode_ci NOT NULL,
  PRIMARY KEY (`idsegment`)
) ENGINE=MyISAM AUTO_INCREMENT=7 DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `tickets`
--

DROP TABLE IF EXISTS `tickets`;
CREATE TABLE IF NOT EXISTS `tickets` (
  `num_ticket` int(11) NOT NULL AUTO_INCREMENT,
  `client_ID` int(11) NOT NULL,
  `dec_ID` int(11) DEFAULT NULL,
  `mdp_windows` varchar(100) COLLATE utf8_unicode_ci DEFAULT NULL,
  `description_panne` text COLLATE utf8_unicode_ci NOT NULL,
  `blocage` varchar(5) COLLATE utf8_unicode_ci NOT NULL,
  `facturation` varchar(10) COLLATE utf8_unicode_ci DEFAULT NULL,
  `urgence` varchar(20) COLLATE utf8_unicode_ci NOT NULL,
  `accessoire` varchar(50) COLLATE utf8_unicode_ci DEFAULT NULL,
  `secteur_panne` varchar(30) COLLATE utf8_unicode_ci NOT NULL DEFAULT 'En attente',
  `perimetre_panne` varchar(30) COLLATE utf8_unicode_ci NOT NULL,
  `status_panne` varchar(30) COLLATE utf8_unicode_ci NOT NULL,
  `commentaire_tech` text COLLATE utf8_unicode_ci,
  `createur_ID` int(11) NOT NULL,
  `assign_ID` int(11) DEFAULT NULL,
  `date_creation` date NOT NULL,
  `date_debut_traitement` datetime DEFAULT NULL,
  PRIMARY KEY (`num_ticket`),
  KEY `client_ID` (`client_ID`),
  KEY `dec_ID` (`dec_ID`),
  KEY `createur_ID` (`createur_ID`),
  KEY `assign_ID` (`assign_ID`)
) ENGINE=MyISAM AUTO_INCREMENT=273 DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Structure de la table `vendeurs`
--

DROP TABLE IF EXISTS `vendeurs`;
CREATE TABLE IF NOT EXISTS `vendeurs` (
  `code` int(4) NOT NULL AUTO_INCREMENT,
  `nom` text NOT NULL,
  `prenom` text NOT NULL,
  `mail_vendeur` varchar(50) NOT NULL,
  `adresse` text NOT NULL,
  `cp` int(5) NOT NULL,
  `ville` text NOT NULL,
  `tel1` text,
  `tel2` text,
  PRIMARY KEY (`code`)
) ENGINE=MyISAM AUTO_INCREMENT=114 DEFAULT CHARSET=utf8;

ALTER TABLE `clients` ADD COLUMN `email_cc` TEXT AFTER `email`;


/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
