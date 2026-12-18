<?php
require 'includes/connect.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  foreach ($_POST['qty'] ?? [] as $id => $q) {
    $q = (int)$q;
    if ($q <= 0) unset($_SESSION['cart'][(int)$id]);
    else $_SESSION['cart'][(int)$id] = $q;
  }
  if (!empty($_POST['remove'])) unset($_SESSION['cart'][(int)$_POST['remove']]);
  header("Location: cart.php"); exit;
}

$items = []; $total = 0;
if (!empty($_SESSION['cart'])) {
  $ids = array_keys($_SESSION['cart']);
  $in = implode(',', array_fill(0, count($ids), '?'));
  $st = $pdo->prepare("SELECT * FROM products WHERE id IN ($in)");
  $st->execute($ids);
  foreach ($st->fetchAll() as $p) {
    $p['qty'] = $_SESSION['cart'][$p['id']];
    $p['sub'] = $p['qty'] * $p['price'];
    $total += $p['sub'];
    $items[] = $p;
  }
}
include 'includes/header.php';
?>
<h3>Your Cart</h3>
<?php if (!$items): ?>
  <p>Cart is empty. <a href="index.php">Go shopping</a></p>
<?php else: ?>
<form method="post">
  <table class="table table-bordered bg-white align-middle">
    <tr><th>Product</th><th>Price</th><th>Qty</th><th>Subtotal</th><th>Remove</th></tr>
    <?php foreach ($items as $i): ?>
    <tr>
      <td><img src="<?= BASE ?>/images/<?= e($i['image']) ?>" width="50"> <?= e($i['title']) ?></td>
      <td>₹<?= $i['price'] ?></td>
      <td><input type="number" name="qty[<?= $i['id'] ?>]" value="<?= $i['qty'] ?>" min="0" class="form-control" style="width:80px"></td>
      <td>₹<?= $i['sub'] ?></td>
      <td><button name="remove" value="<?= $i['id'] ?>" class="btn btn-sm btn-danger">X</button></td>
    </tr>
    <?php endforeach; ?>
  </table>
  <h4>Total: ₹<?= $total ?>/-</h4>
  <button class="btn btn-secondary">Update cart</button>
  <a href="checkout.php" class="btn btn-main">Checkout</a>
</form>
<?php endif; ?>
<?php include 'includes/footer.php'; ?>