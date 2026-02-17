<?php
declare(strict_types=1);
require __DIR__.'/config/db.php';
require __DIR__.'/includes/auth.php';
require_login();

$title = "Liste des produits";
$products = $pdo->query("SELECT id,name,price,image_url,LEFT(description,120) AS short_desc FROM products ORDER BY id DESC")->fetchAll();

include __DIR__.'/includes/header.php';
?>
<h1>Liste des produits</h1>

<div class="grid">
  <?php foreach ($products as $p): ?>
    <article class="card">
      <div class="badge">#<?= (int)$p['id'] ?></div>
      <h2><?= htmlspecialchars($p['name']) ?></h2>
      <p class="muted"><?= htmlspecialchars($p['short_desc']) ?>...</p>
      <p><b><?= number_format((float)$p['price'], 2) ?> TND</b></p>
      <a class="btn" href="/produit.php?id=<?= (int)$p['id'] ?>">Détails</a>
    </article>
  <?php endforeach; ?>
</div>

<?php include __DIR__.'/includes/footer.php'; ?>
