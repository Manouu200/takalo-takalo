DROP DATABASE IF EXISTS takalo_takalo;
CREATE DATABASE takalo_takalo;
USE takalo_takalo;

CREATE TABLE IF NOT EXISTS user (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL,
    password VARCHAR(255) NOT NULL
);

CREATE TABLE IF NOT EXISTS categorie_objet (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL
);

CREATE TABLE IF NOT EXISTS objet (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_categorie INT NOT NULL,
    nom VARCHAR(150) NOT NULL,
    image VARCHAR(255),
    description TEXT,
    FOREIGN KEY (id_categorie) REFERENCES categorie_objet(id)
);

CREATE TABLE IF NOT EXISTS user_objet (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_user INT NOT NULL,
    id_objet INT NOT NULL,
    FOREIGN KEY (id_user) REFERENCES user(id),
    FOREIGN KEY (id_objet) REFERENCES objet(id)
);


INSERT INTO categorie_objet (nom) VALUES
('Électronique'),
('Vêtements'),
('Maison'),
('Livres'),
('Sports');

INSERT INTO objet (id_categorie, nom, image, description) VALUES
(1, 'Téléphone Samsung', 'samsung.jpg', 'Smartphone Android avec écran AMOLED'),
(2, 'Veste en jean', 'veste.jpg', 'Veste tendance pour toutes saisons'),
(3, 'Table en bois', 'table.jpg', 'Table solide en bois massif'),
(4, 'Roman policier', 'roman.jpg', 'Livre de suspense et enquête'),
(5, 'Ballon de football', 'ballon.jpg', 'Ballon officiel taille 5');

INSERT INTO user (username, email, password) VALUES
('alice', 'alice@gmail.com', 'alice123'),
('bob', 'bob@gmail.com', 'bob123'),
('charlie', 'charlie@gmail.com', 'charlie123'),
('david', 'david@gmail.com', 'david123');

INSERT INTO user_objet (id_user, id_objet) VALUES
(1, 1), -- Alice possède Téléphone Samsung
(2, 2), -- Bob possède Veste en jean
(3, 3), -- Charlie possède Table en bois
(4, 4), -- David possède Roman policier
(1, 5); -- Alice possède Ballon de football

