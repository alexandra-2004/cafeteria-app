-- Cafétéria CHCL — script de création + données de test
CREATE DATABASE IF NOT EXISTS cafeteria_chcl CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE cafeteria_chcl;

DROP TABLE IF EXISTS lignes_vente;
DROP TABLE IF EXISTS ventes;
DROP TABLE IF EXISTS produits;
DROP TABLE IF EXISTS users;

CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nom VARCHAR(100) NOT NULL,
  email VARCHAR(150) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  role ENUM('gerant','caissier','etudiant','professeur') NOT NULL DEFAULT 'etudiant',
  actif TINYINT(1) NOT NULL DEFAULT 1,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE produits (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nom VARCHAR(120) NOT NULL,
  categorie VARCHAR(60) NOT NULL,
  prix DECIMAL(10,2) NOT NULL CHECK (prix >= 0),
  stock INT NOT NULL DEFAULT 0 CHECK (stock >= 0),
  seuil_min INT NOT NULL DEFAULT 5,
  image_path VARCHAR(255) NULL,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE ventes (
  id INT AUTO_INCREMENT PRIMARY KEY,          -- numéro du ticket
  caissier_id INT NOT NULL,
  total DECIMAL(10,2) NOT NULL,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (caissier_id) REFERENCES users(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE lignes_vente (
  id INT AUTO_INCREMENT PRIMARY KEY,
  vente_id INT NOT NULL,
  produit_id INT NULL,
  nom_produit VARCHAR(120) NOT NULL,          -- copie : le ticket reste valable si le produit est supprimé
  prix_unitaire DECIMAL(10,2) NOT NULL,
  quantite INT NOT NULL CHECK (quantite > 0),
  FOREIGN KEY (vente_id) REFERENCES ventes(id) ON DELETE CASCADE,
  FOREIGN KEY (produit_id) REFERENCES produits(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE INDEX idx_ventes_date ON ventes(created_at);

INSERT INTO produits (nom, categorie, prix, stock, seuil_min) VALUES
('Pain au poulet', 'Repas', 150.00, 40, 10),
('Riz et pois', 'Repas', 250.00, 30, 8),
('Spaghetti', 'Repas', 200.00, 25, 8),
('Pâté kodé', 'Snack', 50.00, 60, 15),
('Banane pesée', 'Snack', 75.00, 20, 5),
('Jus de fruit', 'Boisson', 100.00, 35, 10),
('Eau 500 ml', 'Boisson', 50.00, 80, 20),
('Café', 'Boisson', 40.00, 6, 10),
('Biscuit', 'Snack', 25.00, 4, 10);
