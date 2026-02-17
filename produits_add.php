<?php
declare(strict_types=1);
require __DIR__.'/../config/db.php';
require __DIR__.'/../includes/auth.php';
require_admin();

$title = "Admin - Ajouter produit";
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  csrf_verify();
  $name = trim($_POST['name'] ?? '');
  $desc = trim($_POST['description'] ?? '');
  $char = trim($_POST['characteristics'] ?? '');
  $price = (float)($_POST['price'] ?? 0);
  $img = trim($_POST['image_url'] ?? '');

  if ($name === '' || $desc === '' || $price <= 0) {
    $error = "Champs invalides (prix > 0).";
  } else {
    $stmt = $pdo->prepare("INSERT INTO products(name,description,characteristics,price,image_url) VALUES (?,?,?,?,?)");
    $stmt->execute([$name,$desc,$char,$price,$img]);
    header("Location: /admin/produits_list.php");
    exit;
  }
}

include __DIR__.'/../includes/header.php';
?>
<h1>Ajouter un produit</h1>
<?php if ($error): ?><div class="alert"><?= htmlspecialchars($error) ?></div><?php endif; ?>

<div class="card">
  <form method="post">
    <input type="hidden" name="csrf" value="<?= htmlspecialchars(csrf_token()) ?>">
    <label>Nom</label><input name="name" required>
    <label>Description</label><textarea name="description" rows="5" required></textarea>
    <label>Caractéristiques</label><textarea name="characteristics" rows="4"></textarea>
    <label>Prix (TND)</label><input name="price" type="number" step="0.01" min="0.01" required>
    <label>Image URL (optionnel)</label><input name="image_url" placeholder="https://...">
    <button class="btn" type="submit">Enregistrer</button>
  </form>
</div>
<?php include __DIR__.'/../includes/footer.php'; ?>
