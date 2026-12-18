<?php
require 'includes/connect.php';
require_login();
$st = $pdo->prepare("SELECT * FROM orders WHERE user_id = ? ORDER BY id DESC");
$st->execute([$_SESSION['uid']]);
$orders = $st->fetchAll();
include 'includes/header.php';
?>
<h3>My Orders</h3>
<?php if (isset($_GET['placed'])): ?><div class="alert alert-success">Order #<?= (int)$_GET['placed'] ?> placed! 🎉</div><?php endif; ?>
<table class="table table-bordered bg-white">
  <tr><th>Order #</th><th>Date</th><th>Total</th><th>Status</th></tr>
  <?php foreach ($orders as $o): ?>
  <tr><td><?= $o['id'] ?></td><td><?= $o['created_at'] ?></td><td>₹<?= $o['total'] ?></td><td><?= $o['status'] ?></td></tr>
  <?php endforeach; ?>
</table>
<?php include 'includes/footer.php'; ?>