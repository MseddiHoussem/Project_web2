<?php
declare(strict_types=1);
require __DIR__.'/config/db.php';
require __DIR__.'/includes/auth.php';

$title = "Créer un compte";
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  csrf_verify();
  $fullname = trim($_POST['fullname'] ?? '');
  $email = trim($_POST['email'] ?? '');
  $pass = (string)($_POST['password'] ?? '');

  if ($fullname === '' || $email === '' || strlen($pass) < 6) {
    $error = "Champs invalides (mdp >= 6).";
  } else {
    $stmt = $pdo->prepare("SELECT id FROM users WHERE email=?");
    $stmt->execute([$email]);
    if ($stmt->fetch()) {
      $error = "Email déjà utilisé.";
    } else {
      $hash = password_hash($pass, PASSWORD_BCRYPT);
      $stmt = $pdo->prepare("INSERT INTO users(fullname,email,password_hash,role) VALUES (?,?,?, 'user')");
      $stmt->execute([$fullname, $email, $hash]);
      header("Location: /login.php");
      exit;
    }
  }
}

include __DIR__.'/includes/header.php';
?>
<h1>Créer un compte</h1>
<p class="muted">NB: l’accès au site est autorisé après création du compte.</p>

<?php if ($error): ?><div class="alert"><?= htmlspecialchars($error) ?></div><?php endif; ?>

<div class="card">
  <form method="post">
    <input type="hidden" name="csrf" value="<?= htmlspecialchars(csrf_token()) ?>">
    <label>Nom & prénom</label>
    <input name="fullname" required>
    <label>Email</label>
    <input name="email" type="email" required>
    <label>Mot de passe</label>
    <input name="password" type="password" minlength="6" required>
    <button class="btn" type="submit">Créer</button>
  </form>
</div>
<?php include __DIR__.'/includes/footer.php'; ?>
