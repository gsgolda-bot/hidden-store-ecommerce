<?php
require '../includes/connect.php';
require_admin();
$stats = [
  'Products' => $pdo->query("SELECT COUNT(*) FROM products")->fetchColumn(),
  'Orders'   => $pdo->query("SELECT COUNT(*) FROM orders")->fetchColumn(),
  'Users'    => $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn(),
  'Revenue ₹'=> $pdo->query("SELECT COALESCE(SUM(total),0) FROM orders WHERE status<>'Cancelled'")->fetchColumn(),
];
include '../includes/header.php';
?>
<h3 class="text-center">Manage Details</h3>
<div class="mb-3 text-center">
  <a class="btn btn-main" href="products.php">Products</a>
  <a class="btn btn-main" href="orders.php">All Orders</a>
  <a class="btn btn-main" href="users.php">List Users</a>
</div>
<div class="row text-center">
  <?php foreach ($stats as $k => $v): ?>
  <div class="col-md-3 mb-3"><div class="card p-3"><h6><?= $k ?></h6><h2><?= $v ?></h2></div></div>
  <?php endforeach; ?>
</div>
<?php include '../includes/footer.php'; ?>