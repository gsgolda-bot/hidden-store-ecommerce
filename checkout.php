<?php
require 'includes/connect.php';
require_login();
if (empty($_SESSION['cart'])) { header("Location: cart.php"); exit; }

$ids = array_keys($_SESSION['cart']);
$in = implode(',', array_fill(0, count($ids), '?'));
$st = $pdo->prepare("SELECT * FROM products WHERE id IN ($in)");
$st->execute($ids);
$products = $st->fetchAll();
$total = 0;
foreach ($products as $p) $total += $p['price'] * $_SESSION['cart'][$p['id']];

$u = $pdo->prepare("SELECT address FROM users WHERE id = ?");
$u->execute([$_SESSION['uid']]);
$addr = $u->fetchColumn();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $address = trim($_POST['address']);
  if ($address) {
    $pdo->beginTransaction();
    $pdo->prepare("INSERT INTO orders (user_id,total,address) VALUES (?,?,?)")
        ->execute([$_SESSION['uid'], $total, $address]);
    $oid = $pdo->lastInsertId();
    $ins = $pdo->prepare("INSERT INTO order_items (order_id,product_id,quantity,price) VALUES (?,?,?,?)");
    foreach ($products as $p) $ins->execute([$oid, $p['id'], $_SESSION['cart'][$p['id']], $p['price']]);
    $pdo->commit();
    unset($_SESSION['cart']);
    header("Location: orders.php?placed=$oid"); exit;
  }
}
include 'includes/header.php';
?>
<h3>Checkout</h3>
<table class="table bg-white">
  <?php foreach ($products as $p): ?>
  <tr><td><?= e($p['title']) ?> × <?= $_SESSION['cart'][$p['id']] ?></td>
      <td>₹<?= $p['price'] * $_SESSION['cart'][$p['id']] ?></td></tr>
  <?php endforeach; ?>
  <tr><th>Total</th><th>₹<?= $total ?></th></tr>
</table>
<form method="post" class="col-md-6">
  <label>Delivery address</label>
  <textarea name="address" class="form-control mb-2" required><?= e($addr) ?></textarea>
  <p>Payment: <strong>Cash on Delivery</strong></p>
  <button class="btn btn-main">Place Order</button>
</form>
<?php include 'includes/footer.php'; ?>