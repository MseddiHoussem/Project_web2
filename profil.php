<?php
declare(strict_types=1);
require __DIR__.'/config/db.php';
require __DIR__.'/includes/auth.php';
require_login();

$title = "Front-office (Profil)";
$userId = (int)$_SESSION['user']['id'];
$msg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  csrf_verify();
  $fullname = trim($_POST['fullname'] ?? '');
  if ($fullname !== '') {
    $stmt = $pdo->prepare("UPDATE users SET fullname=? WHERE id=?");
    $stmt->execute([$fullname, $userId]);
    $_SESSION['user']['fullname'] = $fullname;
    $msg = "Profil mis à jour.";
  }
}

include __DIR__.'/includes/header.php';
?>
<h1>Front-office</h1>

<?php if ($msg): ?><div class="alert"><?= htmlspecialchars($msg) ?></div><?php endif; ?>

<div class="card">
  <h2>Mon profil</h2>
  <form method="post">
    <input type="hidden" name="csrf" value="<?= htmlspecialchars(csrf_token()) ?>">
    <label>Nom & prénom</label>
    <input name="fullname" value="<?= htmlspecialchars($_SESSION['user']['fullname']) ?>" required>
    <button class="btn" type="submit">Enregistrer</button>
  </form>
</div>
<?php include __DIR__.'/includes/footer.php'; ?>
