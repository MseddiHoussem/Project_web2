<?php
declare(strict_types=1);
require __DIR__.'/../config/db.php';
require __DIR__.'/../includes/auth.php';
require_admin();

$id = (int)($_GET['id'] ?? 0);
$stmt = $pdo->prepare("SELECT * FROM products WHERE id=?");
$stmt->execute([$id]);
$p = $stmt->fetch();
if (!$p) { http_response_code(404); exit("Produit introuvable"); }

$title = "Admin - Modifier produit";
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  csrf_verify();
  $name = trim($_POST['name'] ?? '');
  $desc = trim($_POST['description'] ?? '');
  $char = trim($_POST['characteristics'] ?? '');
  $price = (float)($_POST['price'] ?? 0);
  $img = trim($_POST['image_url'] ?? '');

  if ($name === '' || $desc === '' || $price <= 0) {
    $error = "Champs invalides.";
  } else {
    $stmt = $pdo->prepare("UPDATE products SET name=?, description=?, characteristics=?, price=?, image_url=? WHERE id=?");
    $stmt->execute([$name,$desc,$char,$price,$img,$id]);
    header("Location: /admin/produits_list.php");
    exit;
  }
}

include __DIR__.'/../includes/header.php';
?>
<h1>Modifier</h1>
<?php if ($error): ?><div class="alert"><?= htmlspecialchars($error) ?></div><?php endif; ?>

<div class="card">
  <form method="post">
    <input type="hidden" name="csrf" value="<?= htmlspecialchars(csrf_token()) ?>">
    <label>Nom</label><input name="name" value="<?= htmlspecialchars($p['name']) ?>" required>
    <label>Description</label><textarea name="description" rows="5" required><?= htmlspecialchars($p['description']) ?></textarea>
    <label>Caractéristiques</label><textarea name="characteristics" rows="4"><?= htmlspecialchars($p['characteristics'] ?? '') ?></textarea>
    <label>Prix (TND)</label><input name="price" type="number" step="0.01" min="0.01" value="<?= htmlspecialchars((string)$p['price']) ?>" required>
    <label>Image URL</label><input name="image_url" value="<?= htmlspecialchars($p['image_url'] ?? '') ?>">
    <button class="btn" type="submit">Mettre à jour</button>
  </form>
</div>
<?php include __DIR__.'/../includes/footer.php'; ?>
