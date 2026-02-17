<?php
declare(strict_types=1);
$user = $_SESSION['user'] ?? null;
?>
<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title><?= htmlspecialchars($title ?? 'Mini Shop') ?></title>
  <link rel="stylesheet" href="/public/assets/style.css">
</head>
<body>
<header class="topbar">
  <div class="container topbar__row">
    <a class="brand" href="/index.php">MiniShop</a>

    <nav class="nav">
      <a href="/index.php">Accueil</a>
      <a href="/produits.php">Liste des produits</a>
      <a href="/profil.php">Front-office</a>
      <?php if ($user && ($user['role'] ?? '') === 'admin'): ?>
        <a href="/admin/index.php">Back-office</a>
      <?php endif; ?>
    </nav>

    <div class="auth">
      <?php if ($user): ?>
        <span class="muted"><?= htmlspecialchars($user['fullname']) ?></span>
        <a class="btn btn--ghost" href="/logout.php">Logout</a>
      <?php else: ?>
        <a class="btn btn--ghost" href="/login.php">Login</a>
        <a class="btn" href="/register.php">Créer compte</a>
      <?php endif; ?>
    </div>
  </div>
</header>

<main class="container">
