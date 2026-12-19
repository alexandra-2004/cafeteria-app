<?php
require 'includes/auth.php';
requireRole('gerant');
$alerte = isset($_GET['alerte']);
$sql = 'SELECT * FROM produits' . ($alerte ? ' WHERE stock <= seuil_min' : '') . ' ORDER BY categorie, nom';
$prods = $pdo->query($sql)->fetchAll();
$titrePage = 'Produits';
require 'includes/header.php';
?>
<div class="bar">
  <h1>Produits <?= $alerte ? '(stock bas)' : '' ?></h1>
  <span>
    <?php if ($alerte): ?><a href="produits.php">Tout voir</a> · <?php endif; ?>
    <a class="btn" href="produit_form.php">+ Ajouter</a>
    <a class="btn alt" href="utilisateurs.php">Comptes</a>
  </span>
</div>
<div class="scroll"><table>
  <tr><th>Photo</th><th>Nom</th><th>Catégorie</th><th>Prix</th><th>Stock</th><th>Seuil</th><th></th></tr>
  <?php foreach ($prods as $p): $bas = $p['stock'] <= $p['seuil_min']; ?>
  <tr class="<?= $bas ? 'low' : '' ?>">
    <td><?php if (!empty($p['image_path']) && is_file(__DIR__ . '/' . $p['image_path'])): ?><img class="table-photo" src="<?= e($p['image_path']) ?>" alt="<?= e($p['nom']) ?>"><?php else: ?><span class="muted">—</span><?php endif; ?></td>
    <td><?= e($p['nom']) ?></td><td><?= e($p['categorie']) ?></td>
    <td><?= gdes((float) $p['prix']) ?></td>
    <td><?= (int) $p['stock'] ?> <?= $bas ? '⚠' : '' ?></td><td><?= (int) $p['seuil_min'] ?></td>
    <td class="act">
      <a href="produit_form.php?id=<?= (int) $p['id'] ?>">Modifier</a>
      <form method="post" action="produit_delete.php" onsubmit="return confirm('Supprimer ce produit ?');">
        <?= csrfField() ?><input type="hidden" name="id" value="<?= (int) $p['id'] ?>">
        <button class="link danger">Supprimer</button>
      </form>
    </td>
  </tr>
  <?php endforeach; ?>
</table></div>
<?php require 'includes/footer.php'; ?>
