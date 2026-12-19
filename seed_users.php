<?php
// À exécuter UNE SEULE FOIS après avoir importé sql/cafeteria.sql :
//   php seed_users.php      (ou ouvrir http://localhost/cafeteria/seed_users.php)
// Puis SUPPRIMEZ ce fichier.
require __DIR__ . '/config/db.php';
$comptes = [
    ['Gérant Test',   'gerant@chcl.test',   'gerant'],
    ['Caissier Test', 'caissier@chcl.test', 'caissier'],
    ['Étudiant Test', 'etudiant@chcl.test', 'etudiant'],
    ['Professeur Test', 'prof@chcl.test',   'professeur'],
];
$st = $pdo->prepare('INSERT IGNORE INTO users (nom, email, password, role) VALUES (?,?,?,?)');
foreach ($comptes as [$n, $e, $r]) $st->execute([$n, $e, password_hash('Passw0rd!', PASSWORD_DEFAULT), $r]);
echo "Comptes créés (mot de passe : Passw0rd!). Supprimez maintenant seed_users.php.\n";
