<?php
declare(strict_types=1);
require __DIR__.'/../includes/auth.php';
require_admin();
$title = "Back-office";
include __DIR__.'/../includes/header.php';
?>
<h1>Back-office (Admin)</h1>
<div class="card">
  <p>Gestion des produits : ajout, modification, suppression.</p>
  <a class="btn" href="/admin/produits_list.php">Gérer les produits</a>
</div>
<?php include __DIR__.'/../includes/footer.php'; ?>
