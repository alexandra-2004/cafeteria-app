<?php
require 'includes/auth.php';
requireRole('gerant');
$id = (int) ($_GET['id'] ?? $_POST['id'] ?? 0);
$p = ['nom' => '', 'categorie' => '', 'prix' => '', 'stock' => 0, 'seuil_min' => 5, 'image_path' => null];
if ($id) {
    $st = $pdo->prepare('SELECT * FROM produits WHERE id = ?');
    $st->execute([$id]);
    $p = $st->fetch();
    if (!$p) { http_response_code(404); exit('Produit introuvable.'); }
}
$erreurs = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    checkCsrf();
    $p['nom']       = trim($_POST['nom'] ?? '');
    $p['categorie'] = trim($_POST['categorie'] ?? '');
    $prix  = filter_var($_POST['prix'] ?? '', FILTER_VALIDATE_FLOAT);
    $stock = filter_var($_POST['stock'] ?? '', FILTER_VALIDATE_INT, ['options' => ['min_range' => 0]]);
    $seuil = filter_var($_POST['seuil_min'] ?? '', FILTER_VALIDATE_INT, ['options' => ['min_range' => 0]]);
    $p['prix'] = $_POST['prix'] ?? ''; $p['stock'] = $_POST['stock'] ?? ''; $p['seuil_min'] = $_POST['seuil_min'] ?? '';
    if ($p['nom'] === '') $erreurs[] = 'Le nom est obligatoire.';
    if ($p['categorie'] === '') $erreurs[] = 'La catégorie est obligatoire.';
    if ($prix === false || $prix < 0) $erreurs[] = 'Prix invalide.';
    if ($stock === false) $erreurs[] = 'Stock invalide (entier ≥ 0).';
    if ($seuil === false) $erreurs[] = 'Seuil invalide (entier ≥ 0).';

    $nouvelleImage = null;
    $fichier = $_FILES['photo'] ?? null;
    if ($fichier && $fichier['error'] !== UPLOAD_ERR_NO_FILE) {
        if ($fichier['error'] !== UPLOAD_ERR_OK) {
            $erreurs[] = 'Le téléversement de la photo a échoué.';
        } elseif ($fichier['size'] > 5 * 1024 * 1024) {
            $erreurs[] = 'La photo doit peser 5 Mo maximum.';
        } else {
            $info = @getimagesize($fichier['tmp_name']);
            $mime = $info['mime'] ?? '';
            $extensions = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
            if (!$info || !isset($extensions[$mime])) {
                $erreurs[] = 'Format non accepté. Utilisez une image JPG, PNG ou WEBP.';
            } else {
                $dossier = __DIR__ . '/uploads/products';
                if (!is_dir($dossier) && !mkdir($dossier, 0755, true) && !is_dir($dossier)) {
                    $erreurs[] = 'Impossible de créer le dossier des photos.';
                } else {
                    $nomFichier = bin2hex(random_bytes(16)) . '.' . $extensions[$mime];
                    if (move_uploaded_file($fichier['tmp_name'], $dossier . '/' . $nomFichier)) {
                        $nouvelleImage = 'uploads/products/' . $nomFichier;
                    } else {
                        $erreurs[] = 'Impossible d’enregistrer la photo sur le serveur.';
                    }
                }
            }
        }
    }

    if (!$erreurs) {
        $ancienneImage = $p['image_path'] ?? null;
        $imageFinale = $nouvelleImage ?: $ancienneImage;
        if ($id) {
            $pdo->prepare('UPDATE produits SET nom=?, categorie=?, prix=?, stock=?, seuil_min=?, image_path=? WHERE id=?')
                ->execute([$p['nom'], $p['categorie'], $prix, $stock, $seuil, $imageFinale, $id]);
            flash('ok', 'Produit modifié.');
        } else {
            $pdo->prepare('INSERT INTO produits (nom, categorie, prix, stock, seuil_min, image_path) VALUES (?,?,?,?,?,?)')
                ->execute([$p['nom'], $p['categorie'], $prix, $stock, $seuil, $imageFinale]);
            flash('ok', 'Produit ajouté.');
        }
        if ($nouvelleImage && $ancienneImage && strpos($ancienneImage, 'uploads/products/') === 0) {
            $ancienFichier = __DIR__ . '/' . $ancienneImage;
            if (is_file($ancienFichier)) @unlink($ancienFichier);
        }
        header('Location: produits.php');
        exit;
    }
    if ($nouvelleImage) {
        $tempImage = __DIR__ . '/' . $nouvelleImage;
        if (is_file($tempImage)) @unlink($tempImage);
    }
}
$titrePage = $id ? 'Modifier un produit' : 'Nouveau produit';
require 'includes/header.php';
?>
<section class="card narrow">
  <h1><?= e($titrePage) ?></h1>
  <?php foreach ($erreurs as $er): ?><div class="flash err"><?= e($er) ?></div><?php endforeach; ?>
  <form method="post" enctype="multipart/form-data">
    <?= csrfField() ?><input type="hidden" name="id" value="<?= $id ?>">
    <label>Nom <input name="nom" required value="<?= e((string) $p['nom']) ?>"></label>
    <label>Catégorie <input name="categorie" list="cats" required value="<?= e((string) $p['categorie']) ?>"></label>
    <datalist id="cats"><option>Repas</option><option>Snack</option><option>Boisson</option></datalist>
    <label>Prix (HTG) <input type="number" step="0.01" min="0" name="prix" required value="<?= e((string) $p['prix']) ?>"></label>
    <label>Quantité en stock <input type="number" min="0" name="stock" required value="<?= e((string) $p['stock']) ?>"></label>
    <label>Seuil minimum (alerte) <input type="number" min="0" name="seuil_min" required value="<?= e((string) $p['seuil_min']) ?>"></label>
    <label>Photo du produit <input type="file" name="photo" accept="image/jpeg,image/png,image/webp"></label>
    <small class="muted">Formats acceptés : JPG, PNG, WEBP · 5 Mo maximum.</small>
    <?php if (!empty($p['image_path']) && is_file(__DIR__ . '/' . $p['image_path'])): ?>
      <p>Photo actuelle :</p><img class="form-preview" src="<?= e($p['image_path']) ?>" alt="Photo actuelle du produit">
    <?php endif; ?>
    <button class="btn">Enregistrer</button> <a href="produits.php">Annuler</a>
  </form>
</section>
<?php require 'includes/footer.php'; ?>
