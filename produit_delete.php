<?php
require 'includes/auth.php';
requireRole('gerant');
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: produits.php'); exit; }
checkCsrf();
$pdo->prepare('DELETE FROM produits WHERE id = ?')->execute([(int) ($_POST['id'] ?? 0)]);
flash('ok', 'Produit supprimé.');
header('Location: produits.php');
exit;
