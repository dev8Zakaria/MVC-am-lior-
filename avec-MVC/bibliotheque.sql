CREATE DATABASE IF NOT EXISTS bibliotheque CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE bibliotheque;

CREATE TABLE IF NOT EXISTS livres (
    id INT PRIMARY KEY AUTO_INCREMENT,
    titre VARCHAR(200) NOT NULL,
    auteur VARCHAR(100) NOT NULL,
    annee INT NOT NULL,
    disponible BOOLEAN DEFAULT TRUE
);

INSERT INTO livres (titre, auteur, annee, disponible) VALUES 
('Le Petit Prince', 'Antoine de Saint-Exupéry', 1943, TRUE),
('Les Misérables', 'Victor Hugo', 1862, FALSE),
('1984', 'George Orwell', 1949, TRUE),
('L\'Étranger', 'Albert Camus', 1942, TRUE),
('Candide', 'Voltaire', 1759, FALSE);