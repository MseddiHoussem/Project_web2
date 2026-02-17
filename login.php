<?php
declare(strict_types=1);
require __DIR__.'/config/db.php';
require __DIR__.'/includes/auth.php';

$title = "Login";
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  csrf_verify();
  $email = trim($_POST['email'] ?? '');
  $pass = (string)($_POST['password'] ?? '');

  $stmt = $pdo->prepare("SELECT id, fullname, email, password_hash, role FROM users WHERE email=?");
  $stmt->execute([$email]);
  $u = $stmt->fetch();

  if (!$u || !password_verify($pass, $u['password_hash'])) {
    $error = "Email ou mot de passe incorrect.";
  } else {
    $_SESSION['user'] = [
      'id' => (int)$u['id'],
      'fullname' => $u['fullname'],
      'email' => $u['email'],
      'role' => $u['role'],
    ];
    header("Location: /index.php");
    exit;
  }
}

include __DIR__.'/includes/header.php';
?>
<h1>Connexion</h1>
<?php if ($error): ?><div class="alert"><?= htmlspecialchars($error) ?></div><?php endif; ?>

<div class="card">
  <form method="post">
    <input type="hidden" name="csrf" value="<?= htmlspecialchars(csrf_token()) ?>">
    <label>Email</label>
    <input name="email" type="email" required>
    <label>Mot de passe</label>
    <input name="password" type="password" required>
    <button class="btn" type="submit">Se connecter</button>
    <p class="muted">Pas de compte ? <a class="badge" href="/register.php">Créer un compte</a></p>
  </form>
</div>
<?php include __DIR__.'/includes/footer.php'; ?>
