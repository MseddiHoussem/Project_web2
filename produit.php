<?php
declare(strict_types=1);
require __DIR__.'/config/db.php';
require __DIR__.'/includes/auth.php';
require_login();

$id = (int)($_GET['id'] ?? 0);
$stmt = $pdo->prepare("SELECT * FROM products WHERE id=?");
$stmt->execute([$id]);
$p = $stmt->fetch();
if (!$p) { http_response_code(404); exit("Produit introuvable"); }

$title = $p['name'];
include __DIR__.'/includes/header.php';
?>
<h1><?= htmlspecialchars($p['name']) ?></h1>

<div class="card">
  <p class="muted"><?= nl2br(htmlspecialchars($p['description'])) ?></p>
  <?php if (!empty($p['characteristics'])): ?>
    <h3>Caractéristiques</h3>
    <p><?= nl2br(htmlspecialchars($p['characteristics'])) ?></p>
  <?php endif; ?>
  <p><b>Prix: <?= number_format((float)$p['price'], 2) ?> TND</b></p>

  <form method="post" action="/commande.php">
    <input type="hidden" name="csrf" value="<?= htmlspecialchars(csrf_token()) ?>">
    <input type="hidden" name="product_id" value="<?= (int)$p['id'] ?>">
    <div class="row">
      <div>
        <label>Quantité</label>
        <input type="number" name="quantity" min="1" value="1" required>
      </div>
      <div style="display:flex;align-items:end">
        <button class="btn" type="submit">Commander</button>
      </div>
    </div>
  </form>
</div>
<?php include __DIR__.'/includes/footer.php'; ?>
