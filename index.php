<?php
declare(strict_types=1);
require __DIR__.'/includes/auth.php';
require_login();
$title = "Accueil";
include __DIR__.'/includes/header.php';
?>
<h1>Accueil</h1>
<div class="card">
  <p>Bienvenue sur <b>MiniShop</b> : site de vente en ligne (PHP + MySQL).</p>
  <p class="muted">Utilise sessions, formulaires, liste dynamique et back-office.</p>
  <a class="btn" href="/produits.php">Voir les produits</a>
</div>
<?php include __DIR__.'/includes/footer.php'; ?>
