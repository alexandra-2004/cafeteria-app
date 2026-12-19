<?php
require 'includes/auth.php';
if (isLoggedIn()) { header('Location: index.php'); exit; }
$erreur = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    checkCsrf();
    $email = trim($_POST['email'] ?? '');
    $mdp   = $_POST['password'] ?? '';
    $st = $pdo->prepare('SELECT * FROM users WHERE email = ?');
    $st->execute([$email]);
    $u = $st->fetch();
    if ($u && $u['actif'] && password_verify($mdp, $u['password'])) {
        session_regenerate_id(true);
        $_SESSION['user_id'] = (int) $u['id'];
        $_SESSION['nom']     = $u['nom'];
        $_SESSION['role']    = $u['role'];
        header('Location: index.php');
        exit;
    }
    $erreur = 'Identifiants incorrects.';
}
$titrePage = 'Connexion';
require 'includes/header.php';
?>
<section class="card narrow">
  <h1>Connexion</h1>
  <?php if ($erreur): ?><div class="flash err"><?= e($erreur) ?></div><?php endif; ?>
  <form method="post">
    <?= csrfField() ?>
    <label>Courriel <input type="email" name="email" required value="<?= e($_POST['email'] ?? '') ?>"></label>
    <label>Mot de passe <input type="password" name="password" required></label>
    <button class="btn">Se connecter</button>
  </form>
  <p class="muted">Pas de compte ? <a href="register.php">S'inscrire</a> (étudiant ou professeur)</p>
</section>
<?php require 'includes/footer.php'; ?>
