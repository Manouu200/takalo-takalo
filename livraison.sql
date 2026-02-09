CREATE DATABASE livraison;
use livraison;


CREATE TABLE Chauffeur (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    salaire_journalier DECIMAL(10,2) NOT NULL
);

CREATE TABLE Vehicule (
    id INT AUTO_INCREMENT PRIMARY KEY,
    immatriculation VARCHAR(20) NOT NULL,
    type VARCHAR(50)
);

CREATE TABLE Colis (
    id INT AUTO_INCREMENT PRIMARY KEY,
    description VARCHAR(255),
    poids_kg DECIMAL(5,2) NOT NULL,
    cout_par_kg DECIMAL(10,2) NOT NULL
);

CREATE TABLE Livraison (
    id INT AUTO_INCREMENT PRIMARY KEY,
    colis_id INT NOT NULL,
    vehicule_id INT NOT NULL,
    chauffeur_id INT NOT NULL,
    date_livraison DATE NOT NULL,
    adresse_depart VARCHAR(255) NOT NULL DEFAULT 'Entrepot',
    adresse_destination VARCHAR(255) NOT NULL,
    statut ENUM('en_attente','livre','annule') DEFAULT 'en_attente',
    cout_revient DECIMAL(10,2),
    FOREIGN KEY (colis_id) REFERENCES Colis(id),
    FOREIGN KEY (vehicule_id) REFERENCES Vehicule(id),
    FOREIGN KEY (chauffeur_id) REFERENCES Chauffeur(id)
);

CREATE TABLE ZoneLivraison (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    ville VARCHAR(100)
);


INSERT INTO Chauffeur (nom, salaire_journalier) VALUES
('Rakoto', 25000),
('Rabe', 20000),
('Ando', 22000);

INSERT INTO Vehicule (immatriculation, type) VALUES
('123ABC', 'Camion'),
('456DEF', 'Fourgon'),
('789GHI', 'Moto');

INSERT INTO Colis (description, poids_kg, cout_par_kg) VALUES
('Ordinateur portable', 2.5, 5000),
('Meubles', 20.0, 3000),
('Livre', 1.0, 2000),
('Téléphone', 0.5, 4000);

INSERT INTO ZoneLivraison (nom, ville) VALUES
('Zone 1', 'Antananarivo'),
('Zone 2', 'Antsirabe'),
('Zone 3', 'Fianarantsoa');

INSERT INTO Livraison (colis_id, vehicule_id, chauffeur_id, date_livraison, adresse_destination, statut, cout_revient) VALUES
(1, 1, 1, '2025-12-16', 'Ambohijatovo', 'en_attente', 2500),
(2, 2, 2, '2025-12-16', 'Andoharanofotsy', 'livre', 60000),
(3, 3, 3, '2025-12-16', 'Isoraka', 'annule', 2000),
(4, 1, 1, '2025-12-17', 'Ankadivato', 'en_attente', 2000);

ALTER TABLE Colis
ADD COLUMN poids DECIMAL(10,2) DEFAULT 0,
ADD COLUMN prix_kg DECIMAL(10,2) DEFAULT 0;

-- Pour les véhicules
ALTER TABLE Vehicule ADD COLUMN cout_journalier DECIMAL(10,2) DEFAULT 0;

-- Pour les chauffeurs
ALTER TABLE Chauffeur ADD COLUMN salaire_journalier DECIMAL(10,2) DEFAULT 0;

UPDATE Vehicule SET cout_journalier = 50000 WHERE id = 1;
UPDATE Vehicule SET cout_journalier = 35000 WHERE id = 2;
UPDATE Vehicule SET cout_journalier = 15000 WHERE id = 3;

ALTER TABLE Livraison
ADD COLUMN adresse_depart VARCHAR(255);

CREATE TABLE Parametres (
    id INT PRIMARY KEY,
    adresse_entrepot VARCHAR(255)
);

INSERT INTO Parametres VALUES (1, 'Entrepôt central – Anosizato');

UPDATE Colis
SET poids = 2, prix_kg = 15000
WHERE description = 'Livre';
