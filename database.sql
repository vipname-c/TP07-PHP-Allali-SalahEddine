-- Étape 2 : création de la base et de la table (à coller dans phpMyAdmin > SQL)
CREATE DATABASE IF NOT EXISTS biblio_mvc
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci; -- utf8mb4 : accents et arabe OK
USE biblio_mvc; -- on travaille dans cette base
CREATE TABLE livre (
  id INT AUTO_INCREMENT PRIMARY KEY,           -- identifiant attribué par MySQL
  titre VARCHAR(150) NOT NULL,                 -- obligatoire
  auteur VARCHAR(100) NOT NULL,                -- obligatoire
  annee YEAR NULL,                             -- facultatif
  cree_le TIMESTAMP DEFAULT CURRENT_TIMESTAMP  -- date d'insertion automatique
);
INSERT INTO livre (titre, auteur, annee) VALUES
('Le Petit Prince', 'Antoine de Saint-Exupéry', 1943),
('L''Alchimiste', 'Paulo Coelho', 1988), -- '' = apostrophe échappée
('Clean Code', 'Robert C. Martin', 2008);
