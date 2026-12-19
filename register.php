<?php
require 'includes/auth.php';
$erreur = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    checkCsrf();
    $nom   = trim($_POST['nom'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $mdp   = $_POST['password'] ?? '';
    $type  = $_POST['role'] ?? 'etudiant';
    if (!in_array($type, ['etudiant', 'professeur'], true)) $type = 'etudiant'; // jamais gérant/caissier ici
    if ($nom === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erreur = 'Nom ou courriel invalide.';
    } elseif (strlen($mdp) < 8) {
        $erreur = 'Le mot de passe doit contenir au moins 8 caractères.';
    } elseif ($mdp !== ($_POST['password2'] ?? '')) {
        $erreur = 'Les mots de passe ne correspondent pas.';
    } else {
        $st = $pdo->prepare('SELECT id FROM users WHERE email = ?');
        $st->execute([$email]);
        if ($st->fetch()) {
            $erreur = 'Ce courriel est déjà utilisé.';
        } else {
            $pdo->prepare('INSERT INTO users (nom, email, password, role) VALUES (?, ?, ?, ?)')
                ->execute([$nom, $email, password_hash($mdp, PASSWORD_DEFAULT), $type]);
            flash('ok', 'Compte créé. Vous pouvez vous connecter.');
            header('Location: login.php');
            exit;
        }
    }
}
$titrePage = 'Inscription';
require 'includes/header.php';
?>
<section class="card narrow">
  <h1>Inscription</h1>
  <?php if ($erreur): ?><div class="flash err"><?= e($erreur) ?></div><?php endif; ?>
  <form method="post">
    <?= csrfField() ?>
    <label>Nom complet <input name="nom" required value="<?= e($_POST['nom'] ?? '') ?>"></label>
    <label>Courriel <input type="email" name="email" required value="<?= e($_POST['email'] ?? '') ?>"></label>
    <label>Je suis
      <select name="role"><option value="etudiant">Étudiant</option><option value="professeur">Professeur</option></select></label>
    <label>Mot de passe (8 caractères min.) <input type="password" name="password" required></label>
    <label>Confirmer le mot de passe <input type="password" name="password2" required></label>
    <button class="btn">Créer mon compte</button>
  </form>
  <p class="muted">Les comptes gérant et caissier sont créés par le gérant.</p>
</section>
<?php require 'includes/footer.php'; ?>
