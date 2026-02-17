<?php
declare(strict_types=1);
require __DIR__.'/config/db.php';
require __DIR__.'/includes/auth.php';
require_login();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header("Location: /produits.php"); exit; }
csrf_verify();

$product_id = (int)($_POST['product_id'] ?? 0);
$quantity   = max(1, (int)($_POST['quantity'] ?? 1));

$title = "Commande";
$error = '';
$done = false;

if (isset($_POST['address'])) {
  // étape 2 : valider et enregistrer
  $address = trim($_POST['address'] ?? '');
  $phone   = trim($_POST['phone'] ?? '');
  if ($address === '' || $phone === '') {
    $error = "Adresse et téléphone obligatoires.";
  } else {
    $stmt = $pdo->prepare("INSERT INTO orders(user_id, product_id, quantity, address, phone) VALUES (?,?,?,?,?)");
    $stmt->execute([$_SESSION['user']['id'], $product_id, $quantity, $address, $phone]);
    $done = true;
  }
}

$stmt = $pdo->prepare("SELECT id,name,price FROM products WHERE id=?");
$stmt->execute([$product_id]);
$p = $stmt->fetch();
if (!$p) { http_response_code(404); exit("Produit introuvable"); }

include __DIR__.'/includes/header.php';
?>
<h1>Commande</h1>

<?php if ($done): ?>
  <div class="alert">Commande enregistrée ✅</div>
  <a class="btn" href="/produits.php">Retour produits</a>
<?php else: ?>
  <?php if ($error): ?><div class="alert"><?= htmlspecialchars($error) ?></div><?php endif; ?>
  <div class="card">
    <p><b>Produit:</b> <?= htmlspecialchars($p['name']) ?></p>
    <p><b>Quantité:</b> <?= (int)$quantity ?></p>
    <p><b>Total:</b> <?= number_format((float)$p['price'] * $quantity, 2) ?> TND</p>

    <form method="post">
      <input type="hidden" name="csrf" value="<?= htmlspecialchars(csrf_token()) ?>">
      <input type="hidden" name="product_id" value="<?= (int)$product_id ?>">
      <input type="hidden" name="quantity" value="<?= (int)$quantity ?>">

      <label>Adresse</label>
      <input name="address" required>

      <label>Téléphone</label>
      <input name="phone" required>

      <button class="btn" type="submit">Valider</button>
    </form>
  </div>
<?php endif; ?>

<?php include __DIR__.'/includes/footer.php'; ?>
