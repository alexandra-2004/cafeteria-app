<?php
require_once __DIR__ . '/auth.php';
$titrePage = $titrePage ?? 'Cafétéria CHCL';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($titrePage) ?> — Cafétéria CHCL</title>
  <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<header class="top">
  <a class="brand" href="index.php">Cafétéria <b>CHCL</b></a>
  <?php if (isLoggedIn()): ?>
  <nav>
    <a href="menu.php">Menu</a>
    <?php if (role() === 'gerant'): ?>
      <a href="dashboard.php">Tableau de bord</a>
      <a href="produits.php">Produits</a>
      <a href="ventes.php">Ventes</a>
    <?php elseif (role() === 'caissier'): ?>
      <a href="vente_nouvelle.php">Nouvelle vente</a>
      <a href="ventes.php">Mes ventes</a>
    <?php endif; ?>
    <span class="who"><?= e($_SESSION['nom']) ?> · <?= e(ROLES[role()] ?? '') ?></span>
    <a href="logout.php">Déconnexion</a>
  </nav>
  <?php endif; ?>
</header>
<main>
<?php if (!empty($_SESSION['flash'])): [$ft, $fm] = $_SESSION['flash']; unset($_SESSION['flash']); ?>
  <div class="flash <?= e($ft) ?>"><?= e($fm) ?></div>
<?php endif; ?>
<?php if (isLoggedIn() && in_array(role(), ['gerant', 'caissier'], true) && ($n = lowStockCount($pdo)) > 0): ?>
  <div class="flash warn">⚠ Alerte stock : <?= $n ?> produit(s) sous le seuil minimum.
    <?php if (role() === 'gerant'): ?><a href="produits.php?alerte=1">Voir</a><?php endif; ?></div>
<?php endif; ?>
