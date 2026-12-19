<?php
// Le gérant crée les comptes caissier / gérant et peut changer un rôle ou désactiver un compte.
require 'includes/auth.php';
requireRole('gerant');
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    checkCsrf();
    $action = $_POST['action'] ?? '';
    if ($action === 'creer') {
        $nom = trim($_POST['nom'] ?? ''); $email = trim($_POST['email'] ?? '');
        $mdp = $_POST['password'] ?? ''; $r = $_POST['role'] ?? '';
        if ($nom === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($mdp) < 8 || !isset(ROLES[$r])) {
            flash('err', 'Données invalides (mot de passe : 8 caractères minimum).');
        } else {
            try {
                $pdo->prepare('INSERT INTO users (nom, email, password, role) VALUES (?,?,?,?)')
                    ->execute([$nom, $email, password_hash($mdp, PASSWORD_DEFAULT), $r]);
                flash('ok', 'Compte créé.');
            } catch (PDOException $ex) { flash('err', 'Ce courriel existe déjà.'); }
        }
    } elseif ($action === 'role' && isset(ROLES[$_POST['role'] ?? ''])) {
        $uid = (int) $_POST['user_id'];
        if ($uid === $_SESSION['user_id']) flash('err', 'Vous ne pouvez pas modifier votre propre rôle.');
        else { $pdo->prepare('UPDATE users SET role=? WHERE id=?')->execute([$_POST['role'], $uid]); flash('ok', 'Rôle modifié.'); }
    } elseif ($action === 'actif') {
        $uid = (int) $_POST['user_id'];
        if ($uid === $_SESSION['user_id']) flash('err', 'Vous ne pouvez pas vous désactiver.');
        else { $pdo->prepare('UPDATE users SET actif = 1 - actif WHERE id=?')->execute([$uid]); flash('ok', 'Statut modifié.'); }
    }
    header('Location: utilisateurs.php'); exit;
}
$users = $pdo->query('SELECT * FROM users ORDER BY role, nom')->fetchAll();
$titrePage = 'Comptes';
require 'includes/header.php';
?>
<h1>Comptes utilisateurs</h1>
<section class="card">
  <h2>Créer un compte</h2>
  <form method="post" class="inline">
    <?= csrfField() ?><input type="hidden" name="action" value="creer">
    <input name="nom" placeholder="Nom" required>
    <input type="email" name="email" placeholder="Courriel" required>
    <input type="password" name="password" placeholder="Mot de passe" required>
    <select name="role"><?php foreach (ROLES as $k => $v): ?><option value="<?= $k ?>"><?= $v ?></option><?php endforeach; ?></select>
    <button class="btn">Créer</button>
  </form>
</section>
<div class="scroll"><table>
  <tr><th>Nom</th><th>Courriel</th><th>Rôle</th><th>Actif</th><th></th></tr>
  <?php foreach ($users as $u): ?>
  <tr>
    <td><?= e($u['nom']) ?></td><td><?= e($u['email']) ?></td>
    <td>
      <form method="post" class="inline"><?= csrfField() ?>
        <input type="hidden" name="action" value="role"><input type="hidden" name="user_id" value="<?= (int) $u['id'] ?>">
        <select name="role"><?php foreach (ROLES as $k => $v): ?><option value="<?= $k ?>" <?= $k === $u['role'] ? 'selected' : '' ?>><?= $v ?></option><?php endforeach; ?></select>
        <button class="link">OK</button>
      </form>
    </td>
    <td><?= $u['actif'] ? 'Oui' : 'Non' ?></td>
    <td><form method="post"><?= csrfField() ?><input type="hidden" name="action" value="actif"><input type="hidden" name="user_id" value="<?= (int) $u['id'] ?>">
      <button class="link"><?= $u['actif'] ? 'Désactiver' : 'Activer' ?></button></form></td>
  </tr>
  <?php endforeach; ?>
</table></div>
<?php require 'includes/footer.php'; ?>
