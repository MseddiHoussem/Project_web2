<?php
declare(strict_types=1);
require __DIR__.'/../config/db.php';
require __DIR__.'/../includes/auth.php';
require_admin();

$id = (int)($_GET['id'] ?? 0);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  csrf_verify();
  $stmt = $pdo->prepare("DELETE FROM products WHERE id=?");
  $stmt->execute([$id]);
  header("Location: /admin/produits_list.php");
  exit;
}

$title = "Admin - Supprimer";
include __DIR__.'/../includes/header.php';
?>
<h1>Supprimer produit #<?= (int)$id ?></h1>
<div class="card">
  <p>Confirmer la suppression ?</p>
  <form method="post">
    <input type="hidden" name="csrf" value="<?= htmlspecialchars(csrf_token()) ?>">
    <button class="btn" type="submit">Oui, supprimer</button>
    <a class="btn btn--ghost" href="/admin/produits_list.php">Annuler</a>
  </form>
</div>
<?php include __DIR__.'/../includes/footer.php'; ?>
