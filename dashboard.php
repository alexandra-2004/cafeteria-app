<?php
require 'includes/auth.php';
requireRole('gerant');
$jour = $pdo->query("SELECT COALESCE(SUM(total),0) t, COUNT(*) n FROM ventes WHERE DATE(created_at) = CURDATE()")->fetch();
$mois = $pdo->query("SELECT COALESCE(SUM(total),0) t, COUNT(*) n FROM ventes
                     WHERE YEAR(created_at) = YEAR(CURDATE()) AND MONTH(created_at) = MONTH(CURDATE())")->fetch();
$top = $pdo->query("SELECT nom_produit, SUM(quantite) q, SUM(quantite * prix_unitaire) ca
                    FROM lignes_vente GROUP BY nom_produit ORDER BY q DESC LIMIT 5")->fetchAll();
$bas = $pdo->query('SELECT nom, stock, seuil_min FROM produits WHERE stock <= seuil_min ORDER BY stock')->fetchAll();
$titrePage = 'Tableau de bord';
require 'includes/header.php';
?>
<h1>Tableau de bord</h1>
<div class="stats">
  <div class="stat"><small>Ventes du jour</small><b><?= gdes((float) $jour['t']) ?></b><span><?= (int) $jour['n'] ?> vente(s)</span></div>
  <div class="stat"><small>Ventes du mois</small><b><?= gdes((float) $mois['t']) ?></b><span><?= (int) $mois['n'] ?> vente(s)</span></div>
</div>
<div class="cols">
  <section class="card"><h2>Produits les plus vendus</h2>
    <?php if (!$top): ?><p class="muted">Aucune vente pour le moment.</p><?php else: ?>
    <table><tr><th>Produit</th><th>Qté</th><th>Recettes</th></tr>
    <?php foreach ($top as $t): ?><tr><td><?= e($t['nom_produit']) ?></td><td><?= (int) $t['q'] ?></td><td><?= gdes((float) $t['ca']) ?></td></tr><?php endforeach; ?>
    </table><?php endif; ?></section>
  <section class="card"><h2>Alertes de stock</h2>
    <?php if (!$bas): ?><p class="muted">Tout est en ordre.</p><?php else: ?>
    <table><tr><th>Produit</th><th>Stock</th><th>Seuil</th></tr>
    <?php foreach ($bas as $b): ?><tr class="low"><td><?= e($b['nom']) ?></td><td><?= (int) $b['stock'] ?></td><td><?= (int) $b['seuil_min'] ?></td></tr><?php endforeach; ?>
    </table><?php endif; ?></section>
</div>
<?php require 'includes/footer.php'; ?>
