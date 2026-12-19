<?php
require 'includes/auth.php';
requireRole('caissier', 'gerant');
$where = role() === 'caissier' ? 'WHERE v.caissier_id = ?' : '';
$st = $pdo->prepare("SELECT v.id, v.total, v.created_at, u.nom AS caissier FROM ventes v
    JOIN users u ON u.id = v.caissier_id $where ORDER BY v.created_at DESC LIMIT 100");
$st->execute(role() === 'caissier' ? [$_SESSION['user_id']] : []);
$ventes = $st->fetchAll();
$titrePage = 'Ventes';
require 'includes/header.php';
?>
<h1><?= role() === 'gerant' ? 'Historique des ventes' : 'Mes ventes' ?></h1>
<div class="scroll"><table>
  <tr><th>Ticket</th><th>Date</th><th>Caissier</th><th>Total</th><th></th></tr>
  <?php foreach ($ventes as $v): ?>
  <tr><td><?= str_pad((string) $v['id'], 6, '0', STR_PAD_LEFT) ?></td>
      <td><?= e(date('d/m/Y H:i', strtotime($v['created_at']))) ?></td>
      <td><?= e($v['caissier']) ?></td><td><?= gdes((float) $v['total']) ?></td>
      <td><a href="ticket.php?id=<?= (int) $v['id'] ?>">Voir</a></td></tr>
  <?php endforeach; ?>
</table></div>
<?php require 'includes/footer.php'; ?>
