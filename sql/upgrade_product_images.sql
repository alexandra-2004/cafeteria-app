-- Migration non destructive : ajoute le champ photo aux produits existants.
-- À exécuter une seule fois dans phpMyAdmin sur la base cafeteria_chcl.
USE cafeteria_chcl;
ALTER TABLE produits ADD COLUMN image_path VARCHAR(255) NULL AFTER seuil_min;
