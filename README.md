# Cafétéria CHCL — PHP / MySQL

Application web pour enregistrer les ventes, suivre le stock et connaître les recettes.

## Installation (XAMPP / Laragon)
1. Copier le dossier `cafeteria/` dans `htdocs` (XAMPP) ou `www` (Laragon).
2. Dans phpMyAdmin, importer `sql/cafeteria.sql` (crée la base `cafeteria_chcl` + produits de test).
3. Pour une base déjà installée, sélectionner `cafeteria_chcl`, ouvrir l’onglet SQL et exécuter le contenu de `sql/upgrade_product_images.sql` (une seule fois, sans réimporter le script initial).
4. Adapter `config/db.php` si besoin (utilisateur / mot de passe MySQL).
5. Créer les comptes de test : ouvrir `http://localhost/cafeteria/seed_users.php` **une fois**, puis supprimer ce fichier.
6. Ouvrir `http://localhost/cafeteria/`.

## Comptes de test (mot de passe : `Passw0rd!`)
| Rôle | Courriel |
|---|---|
| Gérant | gerant@chcl.test |
| Caissier | caissier@chcl.test |
| Étudiant | etudiant@chcl.test |
| Professeur | prof@chcl.test |

## Droits par rôle
| Page | Gérant | Caissier | Étudiant / Professeur |
|---|---|---|---|
| Menu & prix | ✔ | ✔ | ✔ |
| Produits (ajout / modif. / suppr.), comptes | ✔ | — | — |
| Nouvelle vente + ticket numéroté | ✔ | ✔ | — |
| Historique des ventes | tout | les siennes | — |
| Tableau de bord, alertes de stock | ✔ | alerte seulement | — |

## Modèle de données
- `users` (id, nom, email, password haché, role, actif)
- `produits` (id, nom, categorie, prix, stock, seuil_min)
- `ventes` (id = n° de ticket, caissier_id → users, total, created_at)
- `lignes_vente` (vente_id → ventes, produit_id → produits, nom_produit, prix_unitaire, quantite)

## Sécurité
PDO + requêtes préparées partout, `password_hash` / `password_verify`, `htmlspecialchars` sur tout affichage,
jeton CSRF sur chaque POST, `session_regenerate_id`, contrôle de rôle côté serveur sur chaque page,
vente dans une transaction avec `SELECT ... FOR UPDATE` (pas de stock négatif, prix lus en base).

## Photos des produits
Depuis le compte Gérant, ouvrir Produits → Ajouter ou Modifier. Choisir une photo JPG, PNG ou WEBP de 5 Mo maximum, puis enregistrer. Les fichiers sont stockés dans `uploads/products/`.
