-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1
-- Généré le : mar. 29 avr. 2025 à 21:01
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
-- Base de données : `can_urgences`
--

-- --------------------------------------------------------

--
-- Structure de la table `contactss`
--

CREATE TABLE `contactss` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `message` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `hopitaux`
--

CREATE TABLE `hopitaux` (
  `id` int(11) NOT NULL,
  `ville_id` int(11) NOT NULL,
  `nom` varchar(255) NOT NULL,
  `adresse` varchar(255) NOT NULL,
  `telephone` varchar(20) NOT NULL,
  `services` text DEFAULT NULL,
  `horaires` varchar(50) DEFAULT NULL,
  `localisation` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `hopitaux`
--

INSERT INTO `hopitaux` (`id`, `ville_id`, `nom`, `adresse`, `telephone`, `services`, `horaires`, `localisation`) VALUES
(1, 1, 'CHU Ibn Tofail', 'Boulevard Mohamed VI, Tanger', '+212 539 32 42 10', 'Médecine générale, chirurgie, pédiatrie, urgences', '24h/24', 'https://www.bing.com/maps?q=CHU+Ibn+Tofail+tanger&FORM=HDRSC6&cp=35.762804%7E-5.830976&lvl=12.3'),
(2, 1, 'Hôpital privé de Tanger', 'Avenue Moulay Youssef, Tanger', '+212 539 92 22 10', 'Chirurgie, soins médicaux urgents', '24h/24', 'https://www.bing.com/maps?q=h%C3%B4pital+priv%C3%A9+de+tanger&FORM=HDRSC6&cp=35.774284%7E-5.815419&lvl=15.2'),
(3, 1, 'Clinique internationale de Tanger', 'Avenue Al Quds, Tanger', '+212 539 94 88 88', 'Soins d\'urgence, réanimation, soins généraux', '24h/24', 'https://www.bing.com/search?q=clinique+internationale+de+tanger&qs=LT&pq=clinique+internationale+de+tanger&sc=12-33&cvid=CA048AF96028444A8E1F5CE21CCC7236&FORM=QBRE&sp=1&lq=0'),
(4, 2, 'CHU Ibn Rochd', 'Boulevard Mohammed VI, Casablanca', '+212 522 48 20 80', 'Soins intensifs, cardiologie, chirurgie, pédiatrie', '24h/24', 'https://www.bing.com/maps?q=chu+ibn+rochd+casablanca&FORM=HDRSC6&cp=0%7E0&lvl=16.0'),
(5, 2, 'Hôpital Cheikh Khalifa Ibn Zaid', 'Avenue Hassan II, Casablanca', '+212 522 29 90 20', 'Soins d\'urgence, chirurgie, soins spécialisés', '24h/24', 'https://www.bing.com/maps?q=H%C3%B4pital+Cheikh+Khalifa+Ibn+Zaid+casablanca&FORM=HDRSC6&cp=33.550551%7E-7.674658&lvl=16.0'),
(6, 2, 'Hôpital 20 Août', 'Rue 20 Août, Casablanca', '+212 522 34 43 21', 'Médecine générale, soins d’urgence, chirurgie', '24h/24', 'https://www.bing.com/maps?q=H%C3%B4pital+20+Ao%C3%BBt+casablanca&FORM=HDRSC6&cp=33.574677~-7.618587&lvl=14.5'),
(7, 3, 'CHU Hassan II de Fès', 'Boulevard Mohamed V, Fès', '+212 535 63 30 00', 'Urgences, chirurgie, pédiatrie, soins spécialisés', '24h/24', 'https://www.bing.com/maps?q=CHU+Hassan+II+de+F%C3%A8s&FORM=HDRSC6&cp=34.054971%7E-4.98966&lvl=16.0'),
(8, 3, 'Hôpital Ibn al Khatib', 'Avenue Moulay Youssef, Fès', '+212 535 63 32 00', 'Médecine générale, soins d\'urgence', '24h/24', 'https://www.bing.com/maps?q=H%C3%B4pital+Ibn+al+Khatib+f%C3%A8s&FORM=HDRSC6&cp=34.07463%7E-4.983909&lvl=16.0'),
(9, 3, 'Hôpital Omar drissi', 'Batha, Fès-boulemane', '+212 535 65 50 56', 'Médecine générale, soins d\'urgence, réanimation', '24h/24', 'https://www.bing.com/maps?q=H%C3%B4pital+Omar+Drissi+-+F%C3%A8s&FORM=HDRSC6&cp=34.003364%7E-4.980283&lvl=16.0'),
(10, 4, 'CHU Mohammed VI', 'Boulevard Mohammed VI, Marrakech', '+212 524 43 75 11', 'Soins intensifs, cardiologie, chirurgie, pédiatrie', '24h/24', 'https://www.bing.com/maps?q=CHU+Mohammed+VI+marrakech&FORM=HDRSC6&cp=31.662295%7E-7.996159&lvl=16.0'),
(11, 4, 'Hôpital El Kherbouchi', 'Rue Moulay El Kherbouchi, Marrakech', '+212 524 44 00 11', 'Soins en chirurgie, médecine générale, réanimation', '24h/24', 'https://www.bing.com/maps?q=H%C3%B4pital+El+Kherbouchi+marrakech&FORM=HDRSC6&cp=31.62735%7E-7.987035&lvl=12.1'),
(12, 4, 'Hôpital Arrahma', 'Rue Arrahma, Marrakech', '+212 524 38 44 44', 'Soins urgents, médecine générale', '24h/24', 'https://www.bing.com/maps?q=H%C3%B4pital+Arrahma+marrakech&FORM=HDRSC6&cp=31.649673%7E-8.048365&lvl=16.0'),
(13, 5, 'CHU Hassan II d\'Agadir', 'Boulevard Mohammed V, Agadir', '+212 528 23 45 67', 'Urgences, soins d\'urgence, chirurgie', '24h/24', 'https://www.bing.com/maps?&ty=18&q=CHU%20Hassan%20II%20d%27Agadir&ss=ypid.YN8111x9570468914008007250&mb=30.44355~-9.601107~30.432412~-9.578791&description=Agadir%2C%20%D8%B3%D9%88%D8%B3-%D9%85%D8%A7%D8%B3%D8%A9%C2%B7Hospital&cardbg=%23DC5E62&dt=1745071200000&tt=H%C3%B4pital%20Hasan%20II&tsts1=%2526ty%253D18%2526q%253DCHU%252520Hassan%252520II%252520d%252527Agadir%2526ss%253Dypid.YN8111x9570468914008007250%2526mb%253D30.44355~-9.601107~30.432412~-9.578791%2526description%253DAgadir%25252C%252520%2525D8%2525B3%2525D9%252588%2525D8%2525B3-%2525D9%252585%2525D8%2525A7%2525D8%2525B3%2525D8%2525A9%2525C2%2525B7Hospital%2526cardbg%253D%252523DC5E62%2526dt%253D1745071200000&tstt1=H%C3%B4pital%20Hasan%20II&cp=30.437981~-9.59527&lvl=16&pi=0&ftst=1&ftics=True&v=2&sV=2&form=S00027'),
(14, 5, 'Clinique Al Firdaouss', ' Ida Ou Tanan , Agadir', '+212 528 22 43 40', 'Médecine générale, réanimation, soins d\'urgence', '24h/24', 'https://www.bing.com/maps?&ty=18&q=Clinique%20Al%20Firdaouss%20hopital&ss=ypid.YN8111x15805398669976305344&mb=30.457592~-9.650359~30.376717~-9.548164&description=ETAGE%203%20APPARTEMENT%203%20IMMEUBLE%203%2C%20Agadir%2C%20Agadir%20Ida%20Ou%20Tanan%2080010%C2%B7%D9%85%D8%B1%D9%83%D8%B2%20%D8%B7%D8%A8%D9%8A&dt=1745071200000&tt=Clinique%20Al%20Firdaouss&tsts2=%2526ty%253D18%2526q%253DClinique%252520Al%252520Firdaouss%252520hopital%2526ss%253Dypid.YN8111x15805398669976305344%2526mb%253D30.457592~-9.650359~30.376717~-9.548164%2526description%253DETAGE%2525203%252520APPARTEMENT%2525203%252520IMMEUBLE%2525203%25252C%252520Agadir%25252C%252520Agadir%252520Ida%252520Ou%252520Tanan%25252080010%2525C2%2525B7%2525D9%252585%2525D8%2525B1%2525D9%252583%2525D8%2525B2%252520%2525D8%2525B7%2525D8%2525A8%2525D9%25258A%2526dt%253D1745071200000&tstt2=Clinique%20Al%20Firdaouss&cp=30.417163~-9.667807&lvl=13.14&pi=0&ftst=2&ftics=True&v=2&sV=2&form=S00027'),
(15, 5, 'HOPITAL PRIVE DE TAROUDANT', 'RUE PRESIDENT BEKKAY, Agadir', '+212 528 84 16 18', 'Soins en obstétrique et gynécologie', '24h/24', 'https://www.bing.com/maps?&ty=18&ss=ypid.YN8111x5141381789740721634&mb=47.744439~-34.244397~9.323357~15.065211&description=N4%20BLOC%202%20ETAGE%201%20RUE%20PRESIDENT%20BEKKAY%2C%20Agadir%20%28M%29%C2%B7%D9%85%D8%B3%D8%AA%D8%B4%D9%81%D9%89&dt=1745071200000&tt=HOPITAL%20PRIVE%20DE%20TAROUDANT&tsts4=%2526ty%253D18%2526ss%253Dypid.YN8111x5141381789740721634%2526mb%253D47.744439~-34.244397~9.323357~15.065211%2526description%253DN4%252520BLOC%2525202%252520ETAGE%2525201%252520RUE%252520PRESIDENT%252520BEKKAY%25252C%252520Agadir%252520%252528M%252529%2525C2%2525B7%2525D9%252585%2525D8%2525B3%2525D8%2525AA%2525D8%2525B4%2525D9%252581%2525D9%252589%2526dt%253D1745071200000&tstt4=HOPITAL%20PRIVE%20DE%20TAROUDANT&cp=30.387543~-42.487644&lvl=4.23&pi=0&ftst=4&ftics=True&v=2&sV=2&form=S00027'),
(16, 6, 'Hôpital Cheikh Zayd', 'Route de Sidi Harazem, Rabat', '+212 535 61 85 00', 'Médecine générale, chirurgie, réanimation', '24h/24', 'https://maps.app.goo.gl/oia7YcZNgxy9ymeH8'),
(17, 6, 'Hôpital Ibn Sina', 'Avenue Mohammed VI, Rabat', '+212 537 76 90 10', 'Cardiologie, pédiatrie, soins intensifs', '24h/24', 'https://maps.app.goo.gl/ALqVERCiv3PsN5Cz5'),
(18, 6, 'Hôpital Moulay Youssef', 'Boulevard Al-Quds, Rabat', '+212 537 72 50 00', 'Soins chirurgicaux et médicaux spécialisés', '24h/24', 'https://maps.app.goo.gl/F637Y94kNyVeLED1A');

-- --------------------------------------------------------

--
-- Structure de la table `pharmaciens`
--

CREATE TABLE `pharmaciens` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(50) NOT NULL,
  `ville_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `pharmaciens`
--

INSERT INTO `pharmaciens` (`id`, `username`, `password`, `ville_id`) VALUES
(1, 'ali', 'wadi', NULL);

-- --------------------------------------------------------

--
-- Structure de la table `pharmacies`
--

CREATE TABLE `pharmacies` (
  `id` int(11) NOT NULL,
  `ville_id` int(11) NOT NULL,
  `nom` varchar(255) NOT NULL,
  `adresse` varchar(255) NOT NULL,
  `telephone` varchar(20) NOT NULL,
  `horaires` varchar(50) DEFAULT NULL,
  `localisation` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `pharmacies`
--

INSERT INTO `pharmacies` (`id`, `ville_id`, `nom`, `adresse`, `telephone`, `horaires`, `localisation`) VALUES
(1, 1, 'Pharmacie Lavie', 'HAY GUEMBOURIA LOTISSEMENT N 554, Tanger', '+212 539 92 90 10', 'Ouvert 24h/24', 'https://www.bing.com/maps?q=pharmacie+la+vie+tanger&FORM=HDRSC6&cp=35.770385%7E-5.803614&lvl=16.0'),
(2, 1, 'Pharmacie Al Amal', 'Rue Anoual, Tanger', '+212 539 92 56 99', 'Ouvert 24h/24', 'https://www.bing.com/maps?q=Pharmacie+Al+Amal+Tanger&FORM=HDRSC6&cp=35.762804%7E-5.830976&lvl=12.3'),
(3, 1, 'Pharmacie Sidi driss', 'Rue Sidi Bibi, Tanger', '+212 539 94 67 50', '24h/24', 'https://www.bing.com/maps?q=Pharmacie+Sidi+Driss+Tanger&FORM=HDRSC6&cp=35.762804%7E-5.830976&lvl=12.3'),
(4, 2, 'Pharmacie du Soleil', 'mohammed diouri, Casablanca', '+212 522 29 85 62', 'Ouvert 24h/24', 'https://www.bing.com/maps?q=Pharmacie++du+soleil+casablanca&FORM=HDRSC6&cp=33.589813%7E-7.604105&lvl=16.0'),
(5, 2, 'PHARMACIE WIAM MEDIOUNA', 'Rue Lalla Yacout, Casablanca', '+212 522 23 45 67', 'Ouvert 24h/24', 'https://www.bing.com/maps?q=Pharmacie+laimoune+casablanca&FORM=HDRSC6&cp=33.456132%7E-7.521687&lvl=16.0'),
(6, 2, 'Pharmacie les iris', 'Avenue Anfa, Casablanca', '+212 522 33 99 00', 'Ouvert 24h/24', 'https://www.bing.com/maps?q=Pharmacie+les+iris+casablanca&FORM=HDRSC6&cp=33.590027%7E-7.638867&lvl=16.0'),
(7, 3, 'Pharmacie Al WAFI FES', 'Avenue Al-Mohamedia, Fès', '+212 535 62 53 30', 'Ouvert 24h/24', 'https://www.bing.com/maps?q=Pharmacie+Al+WAFI+FES+&FORM=HDRSC6&cp=34.05977%7E-4.965305&lvl=16.0'),
(8, 3, 'Pharmacie Moulay Youssef', 'Rue Moulay Youssef, Fès', '+212 535 63 33 44', 'Ouvert 24h/24', 'https://www.bing.com/maps?q=Pharmacie+Moulay+Youssef+FES+&FORM=HDRSC6&cp=34.047252%7E-4.996219&lvl=16.5'),
(9, 3, 'Pharmacie Chouhada', 'Boulevard Mohammed V, Fès', '+212 535 63 13 21', 'Ouvert 24h/24', 'https://www.bing.com/maps?q=Pharmacie+Chouhada+FES+&FORM=HDRSC6&cp=34.020315%7E-4.972086&lvl=16.0'),
(10, 4, 'Pharmacie Chouhada', 'Avenue Hassan II, Marrakech', '+212 524 43 44 12', 'Ouvert 24h/24', 'https://maps.app.goo.gl/j1RYMzQS181rgdvu8'),
(11, 4, 'Pharmacie Gueliz', 'Avenue Mohammed V, Marrakech', '+212 524 43 54 30', 'Ouvert 24h/24', 'https://maps.app.goo.gl/b2h7BVukUxvtS6FM9'),
(12, 4, 'Pharmacie Al Yakout', 'Rue Mermoz, Marrakech', '+212 524 38 25 45', 'Ouvert 24h/24', 'https://maps.app.goo.gl/hvsLCs8GCz3z8MG19'),
(13, 5, 'Pharmacie Founty', 'Rue Al Rahma, Agadir', '+212 528 21 85 40', 'Ouvert 24h/24', 'https://maps.app.goo.gl/DwHr7i5aUS7KEHpN7'),
(14, 5, 'Pharmacie Hay Mohammadi', 'Avenue Mohammed V, Agadir', '+212 528 22 32 78', 'Ouvert 24h/24', 'https://maps.app.goo.gl/rjGrUKn6eNoWBurX9'),
(15, 5, 'Pharmacie Santacruz', 'Avenue Al-Moukhtar, Agadir', '+212 528 84 21 47', 'Ouvert 24h/24', 'https://maps.app.goo.gl/QSYMNEiqjzKZPXpG7'),
(16, 6, 'Pharmacie des orangers', 'Boulevard Mohammed V, Rabat', '+212 537 68 42 59', 'Ouvert 24h/24', 'https://maps.app.goo.gl/tcpnvM4DaMWiGLq3A'),
(17, 6, 'Pharmacie Rabat Ville', 'Avenue Mohamed VI, Rabat', '+212 537 70 50 00', 'Ouvert la nuit et pendant les jours fériés', 'https://maps.app.goo.gl/bSfDrWaYUPF2gcgr6'),
(18, 6, 'Pharmacie Les Almohades', 'Rue Souk Assafi, Rabat', '+212 537 68 73 72', 'Ouvert 24h/24', 'https://maps.app.goo.gl/mSECpDznMsc33ovx8');

-- --------------------------------------------------------

--
-- Structure de la table `urgences`
--

CREATE TABLE `urgences` (
  `id` int(11) NOT NULL,
  `service` varchar(100) NOT NULL,
  `numero` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `urgences`
--

INSERT INTO `urgences` (`id`, `service`, `numero`) VALUES
(1, 'Police', '190'),
(2, 'Pompiers', '150'),
(3, 'Gendarmerie Royale', '177'),
(4, 'Ambulance / Pompiers', '150'),
(5, 'Maroc Assistance', '05 22 30 30 30'),
(6, 'Mondial assistance', '05 22 31 31 50'),
(7, 'Institut Pasteur', '05 22 26 20 62'),
(8, 'SOS Médecins Maroc', '05 22 98 98 98'),
(9, 'Centre Antipoison', '05 37 68 64 64 / 08 '),
(10, 'Lutte contre la corruption', '08 00 100 76 76'),
(11, 'Gares ONCF', '0890 20 30 40'),
(12, 'Office national des Aéroports', '05 22 53 90 40 / 05 '),
(13, 'CTM Casa', '05 22 45 88 85'),
(14, 'CTM Rabat', '05 37 79 51 24'),
(15, 'SOS homophobie', '01 48 06 42 41'),
(16, 'SOS discrimination raciale', '114'),
(17, 'Renseignements', '160'),
(18, 'Renseignements internationaux', '120'),
(19, 'Dérangements', '110'),
(20, 'Réclamations', '130');

-- --------------------------------------------------------

--
-- Structure de la table `villes`
--

CREATE TABLE `villes` (
  `id` int(11) NOT NULL,
  `nom` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `villes`
--

INSERT INTO `villes` (`id`, `nom`) VALUES
(1, 'Tanger'),
(2, 'Casablanca'),
(3, 'Fès'),
(4, 'Marrakech'),
(5, 'Agadir'),
(6, 'Rabat');

-- --------------------------------------------------------

--
-- Structure de la table `visiteurss`
--

CREATE TABLE `visiteurss` (
  `id` int(11) NOT NULL,
  `ip_address` varchar(45) NOT NULL,
  `user_agent` varchar(255) NOT NULL,
  `page_visited` varchar(100) NOT NULL,
  `visit_time` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `visiteurss`
--

INSERT INTO `visiteurss` (`id`, `ip_address`, `user_agent`, `page_visited`, `visit_time`) VALUES
(2, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/135.0.0.0 Safari/537.36', 'index.php', '2025-04-29 18:57:38');

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `contactss`
--
ALTER TABLE `contactss`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `hopitaux`
--
ALTER TABLE `hopitaux`
  ADD PRIMARY KEY (`id`),
  ADD KEY `ville_id` (`ville_id`);

--
-- Index pour la table `pharmaciens`
--
ALTER TABLE `pharmaciens`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `pharmacies`
--
ALTER TABLE `pharmacies`
  ADD PRIMARY KEY (`id`),
  ADD KEY `ville_id` (`ville_id`);

--
-- Index pour la table `urgences`
--
ALTER TABLE `urgences`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `villes`
--
ALTER TABLE `villes`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `visiteurss`
--
ALTER TABLE `visiteurss`
  ADD PRIMARY KEY (`id`),
  ADD KEY `ip_address` (`ip_address`);

--
-- AUTO_INCREMENT pour les tables déchargées
--

--
-- AUTO_INCREMENT pour la table `contactss`
--
ALTER TABLE `contactss`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `hopitaux`
--
ALTER TABLE `hopitaux`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT pour la table `pharmaciens`
--
ALTER TABLE `pharmaciens`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT pour la table `pharmacies`
--
ALTER TABLE `pharmacies`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT pour la table `urgences`
--
ALTER TABLE `urgences`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT pour la table `villes`
--
ALTER TABLE `villes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT pour la table `visiteurss`
--
ALTER TABLE `visiteurss`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Contraintes pour les tables déchargées
--

--
-- Contraintes pour la table `hopitaux`
--
ALTER TABLE `hopitaux`
  ADD CONSTRAINT `hopitaux_ibfk_1` FOREIGN KEY (`ville_id`) REFERENCES `villes` (`id`);

--
-- Contraintes pour la table `pharmacies`
--
ALTER TABLE `pharmacies`
  ADD CONSTRAINT `pharmacies_ibfk_1` FOREIGN KEY (`ville_id`) REFERENCES `villes` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
