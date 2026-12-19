<?php
require 'includes/auth.php';
requireLogin();
$prods = $pdo->query('SELECT nom, categorie, prix, stock, image_path FROM produits ORDER BY categorie, nom')->fetchAll();
$parCat = [];
foreach ($prods as $p) $parCat[$p['categorie']][] = $p;
$titrePage = 'Menu';
require 'includes/header.php';
?>
<h1>Menu & prix</h1>
<?php foreach ($parCat as $cat => $liste): ?>
  <h2><?= e($cat) ?></h2>
  <div class="grid menu-grid">
  <?php foreach ($liste as $p): ?>
    <article class="item menu-item <?= $p['stock'] <= 0 ? 'off' : '' ?>">
      <?php if (!empty($p['image_path']) && is_file(__DIR__ . '/' . $p['image_path'])): ?>
        <img class="product-photo" src="<?= e($p['image_path']) ?>" alt="<?= e($p['nom']) ?>">
      <?php else: ?>
        <div class="photo-placeholder"><span>Photo à ajouter</span></div>
      <?php endif; ?>
      <div class="product-info"><span><?= e($p['nom']) ?></span>
        <b><?= gdes((float) $p['prix']) ?></b>
        <?php if ($p['stock'] <= 0): ?><small>Épuisé</small><?php endif; ?>
      </div>
    </article>
  <?php endforeach; ?>
  </div>
<?php endforeach; ?>
<?php require 'includes/footer.php'; ?>
