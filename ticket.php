<?php
require 'includes/auth.php';
requireRole('caissier', 'gerant');
$id = (int) ($_GET['id'] ?? 0);
$st = $pdo->prepare('SELECT v.*, u.nom AS caissier FROM ventes v JOIN users u ON u.id = v.caissier_id WHERE v.id = ?');
$st->execute([$id]);
$v = $st->fetch();
if (!$v || (role() === 'caissier' && (int) $v['caissier_id'] !== $_SESSION['user_id'])) {
    http_response_code(404); exit('Ticket introuvable.');
}
$st = $pdo->prepare('SELECT * FROM lignes_vente WHERE vente_id = ?');
$st->execute([$id]);
$lignes = $st->fetchAll();
$titrePage = 'Ticket n° ' . str_pad((string) $id, 6, '0', STR_PAD_LEFT);
require 'includes/header.php';
?>
<section class="ticket">
  <h2>Cafétéria CHCL</h2>
  <p>Ticket n° <b><?= str_pad((string) $id, 6, '0', STR_PAD_LEFT) ?></b><br>
     <?= e(date('d/m/Y H:i', strtotime($v['created_at']))) ?><br>Caissier : <?= e($v['caissier']) ?></p>
  <table>
    <?php foreach ($lignes as $l): ?>
    <tr><td><?= e($l['nom_produit']) ?><br><small><?= (int) $l['quantite'] ?> × <?= gdes((float) $l['prix_unitaire']) ?></small></td>
        <td class="r"><?= gdes($l['quantite'] * $l['prix_unitaire']) ?></td></tr>
    <?php endforeach; ?>
    <tr class="tot"><td>TOTAL</td><td class="r"><?= gdes((float) $v['total']) ?></td></tr>
  </table>
  <p class="muted">Mèsi ! Merci de votre visite.</p>
</section>
<p class="noprint center">
  <button class="btn" onclick="window.print()">Imprimer</button>
  <a class="btn alt" href="vente_nouvelle.php">Nouvelle vente</a>
</p>
<?php require 'includes/footer.php'; ?>
