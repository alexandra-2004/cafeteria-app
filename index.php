<?php
require 'includes/auth.php';
$plats = $pdo->query("SELECT nom, stock, image_path FROM produits WHERE categorie = 'plat' AND du_jour = 1
                      ORDER BY (stock > 0) DESC, nom")->fetchAll();
$boissons = $pdo->query("SELECT nom, stock, image_path FROM produits WHERE categorie = 'boisson'
                         ORDER BY (stock > 0) DESC, nom")->fetchAll();
$pt = prixTicket($pdo);
$pb = prixBoisson($pdo);
$titrePage = 'Accueil';
$pleinePage = true;
require 'includes/header.php';
?>
<section class="hero">
  <div class="pano" aria-hidden="true"><img src="img/panorama.jpg" alt=""></div>
  <div class="hero-in">
    <h1>La cafétéria du campus</h1>
    <p>Un ticket à <b><?= gdes($pt) ?></b> : un plat et une boisson de votre choix, servis chaque jour au campus de Limonade.</p>
    <div class="actions">
      <a class="cta" href="menu.php">Voir le menu</a>
      <?php if (!isLoggedIn()): ?><a class="btn light" href="login.php" style="padding:.8rem 1.4rem;font-weight:700">Se connecter</a><?php endif; ?>
    </div>
  </div>
</section>

<section class="sec"><div class="in">
  <h2>Comment ça marche</h2>
  <div class="infos">
    <div><strong>1. Achetez un ticket</strong>À la caisse, un ticket coûte <?= gdes($pt) ?>.</div>
    <div><strong>2. Choisissez au service</strong>Un ticket donne droit à <b>un plat</b> et <b>une boisson</b> du menu.</div>
    <div><strong>3. Besoin de plus ?</strong>Un autre plat demande un autre ticket. Une boisson en plus coûte <?= gdes($pb) ?>.</div>
  </div>
</div></section>

<section class="sec" style="padding-top:0"><div class="in">
  <h2>Plats du jour</h2>
  <?php if (!$plats): ?>
    <p class="muted">Le menu du jour n'est pas encore publié. Revenez un peu plus tard.</p>
  <?php else: ?>
  <p class="muted">Quantités limitées. Quand un plat est épuisé, la cuisine peut en préparer d'autres dans la journée.</p>
  <div class="pgrid">
    <?php foreach ($plats as $p): ?>
    <article class="pcard <?= $p['stock'] <= 0 ? 'off' : '' ?>">
      <?= photoTag($p) ?>
      <div class="body"><span class="nom"><?= e($p['nom']) ?></span>
        <?php if ($p['stock'] <= 0): ?><span class="badge">Épuisé</span><?php else: ?><small>Il en reste <?= (int) $p['stock'] ?></small><?php endif; ?>
      </div>
    </article>
    <?php endforeach; ?>
  </div>
  <?php endif; ?>
</div></section>

<section class="sec" style="padding-top:0"><div class="in">
  <h2>Boissons</h2>
  <p class="muted">Une boisson est comprise dans le ticket. Une boisson supplémentaire coûte <b><?= gdes($pb) ?></b>.</p>
  <div class="pgrid">
    <?php foreach ($boissons as $p): ?>
    <article class="pcard <?= $p['stock'] <= 0 ? 'off' : '' ?>">
      <?= photoTag($p) ?>
      <div class="body"><span class="nom"><?= e($p['nom']) ?></span>
        <?php if ($p['stock'] <= 0): ?><span class="badge">Épuisé</span><?php endif; ?>
      </div>
    </article>
    <?php endforeach; ?>
  </div>
</div></section>
<?php require 'includes/footer.php'; ?>
