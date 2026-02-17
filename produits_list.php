<?php
declare(strict_types=1);
require __DIR__.'/../config/db.php';
require __DIR__.'/../includes/auth.php';
require_admin();

$title = "Admin - Produits";
$products = $pdo->query("SELECT id,name,price FROM products ORDER BY id DESC")->fetchAll();

include __DIR__.'/../includes/header.php';
?>
<h1>Produits</h1>
<p><a class="btn" href="/admin/produits_add.php">+ Ajouter</a></p>

<div class="card">
  <?php foreach ($products as $p): ?>
    <div style="display:flex;justify-content:space-between;gap:10px;align-items:center;padding:10px 0;border-bottom:1px solid rgba(255,255,255,.08)">
      <div>
        <b><?= htmlspecialchars($p['name']) ?></b>
        <span class="muted">— <?= number_format((float)$p['price'], 2) ?> TND</span>
      </div>
      <div style="display:flex;gap:8px">
        <a class="btn btn--ghost" href="/admin/produits_edit.php?id=<?= (int)$p['id'] ?>">Modifier</a>
        <a class="btn btn--ghost" href="/admin/produits_delete.php?id=<?= (int)$p['id'] ?>">Supprimer</a>
      </div>
    </div>
  <?php endforeach; ?>
</div>

<?php include __DIR__.'/../includes/footer.php'; ?>
