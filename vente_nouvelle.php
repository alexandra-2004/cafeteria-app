<?php
require 'includes/auth.php';
requireRole('caissier', 'gerant');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    checkCsrf();
    $qtes = array_filter(array_map('intval', $_POST['qte'] ?? []), fn($q) => $q > 0);
    if (!$qtes) {
        flash('err', 'Choisissez au moins un produit.');
        header('Location: vente_nouvelle.php'); exit;
    }
    try {
        $pdo->beginTransaction();
        $total = 0.0; $lignes = [];
        foreach ($qtes as $pid => $q) {
            // Verrouille la ligne : le prix et le stock viennent TOUJOURS de la base
            $st = $pdo->prepare('SELECT id, nom, prix, stock FROM produits WHERE id = ? FOR UPDATE');
            $st->execute([(int) $pid]);
            $p = $st->fetch();
            if (!$p) throw new RuntimeException('Produit introuvable.');
            if ($p['stock'] < $q) throw new RuntimeException("Stock insuffisant pour « {$p['nom']} » (reste {$p['stock']}).");
            $total += $p['prix'] * $q;
            $lignes[] = [$p, $q];
        }
        $pdo->prepare('INSERT INTO ventes (caissier_id, total) VALUES (?, ?)')->execute([$_SESSION['user_id'], $total]);
        $venteId = (int) $pdo->lastInsertId();
        $insL = $pdo->prepare('INSERT INTO lignes_vente (vente_id, produit_id, nom_produit, prix_unitaire, quantite) VALUES (?,?,?,?,?)');
        $upd  = $pdo->prepare('UPDATE produits SET stock = stock - ? WHERE id = ?');
        foreach ($lignes as [$p, $q]) {
            $insL->execute([$venteId, $p['id'], $p['nom'], $p['prix'], $q]);
            $upd->execute([$q, $p['id']]);
        }
        $pdo->commit();
        header('Location: ticket.php?id=' . $venteId);
        exit;
    } catch (RuntimeException $ex) {
        $pdo->rollBack();
        flash('err', $ex->getMessage());
        header('Location: vente_nouvelle.php'); exit;
    } catch (PDOException $ex) {
        $pdo->rollBack();
        error_log($ex->getMessage());
        flash('err', 'Erreur lors de l\'enregistrement de la vente.');
        header('Location: vente_nouvelle.php'); exit;
    }
}
$prods = $pdo->query('SELECT * FROM produits WHERE stock > 0 ORDER BY categorie, nom')->fetchAll();
$titrePage = 'Nouvelle vente';
require 'includes/header.php';
?>
<h1>Nouvelle vente</h1>
<form method="post" id="vente">
  <?= csrfField() ?>
  <div class="scroll"><table>
    <tr><th>Produit</th><th>Prix</th><th>Stock</th><th>Quantité</th></tr>
    <?php foreach ($prods as $p): ?>
    <tr class="<?= $p['stock'] <= $p['seuil_min'] ? 'low' : '' ?>">
      <td><?= e($p['nom']) ?> <small class="muted"><?= e($p['categorie']) ?></small></td>
      <td><?= gdes((float) $p['prix']) ?></td>
      <td><?= (int) $p['stock'] ?></td>
      <td><input type="number" class="qte" name="qte[<?= (int) $p['id'] ?>]" min="0" max="<?= (int) $p['stock'] ?>"
                 value="0" data-prix="<?= e((string) $p['prix']) ?>"></td>
    </tr>
    <?php endforeach; ?>
  </table></div>
  <div class="total">Total : <b id="total">0,00 HTG</b></div>
  <button class="btn big">Valider la vente et imprimer le ticket</button>
</form>
<script>
const fmt = n => n.toLocaleString('fr-FR', {minimumFractionDigits: 2, maximumFractionDigits: 2}) + ' HTG';
function maj() {
  let t = 0;
  document.querySelectorAll('.qte').forEach(i => t += (parseInt(i.value) || 0) * parseFloat(i.dataset.prix));
  document.getElementById('total').textContent = fmt(t);
}
document.querySelectorAll('.qte').forEach(i => i.addEventListener('input', maj));
</script>
<?php require 'includes/footer.php'; ?>
