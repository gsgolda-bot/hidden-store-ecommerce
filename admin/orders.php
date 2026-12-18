<?php
require '../includes/connect.php';
require_admin();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $allowed = ['Pending','Shipped','Delivered','Cancelled'];
  if (in_array($_POST['status'], $allowed)) {
    $pdo->prepare("UPDATE orders SET status = ? WHERE id = ?")->execute([$_POST['status'], (int)$_POST['id']]);
  }
  header("Location: orders.php"); exit;
}
$orders = $pdo->query("SELECT o.*, u.username FROM orders o JOIN users u ON u.id=o.user_id ORDER BY o.id DESC")->fetchAll();
include '../includes/header.php';
?>
<h3>All Orders</h3>
<table class="table table-bordered bg-white align-middle">
  <tr><th>#</th><th>User</th><th>Total</th><th>Address</th><th>Date</th><th>Status</th></tr>
  <?php foreach ($orders as $o): ?>
  <tr><td><?= $o['id'] ?></td><td><?= e($o['username']) ?></td><td>₹<?= $o['total'] ?></td>
      <td><?= e($o['address']) ?></td><td><?= $o['created_at'] ?></td>
      <td>
        <form method="post" class="d-flex">
          <input type="hidden" name="id" value="<?= $o['id'] ?>">
          <select name="status" class="form-select form-select-sm me-1">
            <?php foreach (['Pending','Shipped','Delivered','Cancelled'] as $s): ?>
              <option <?= $o['status'] === $s ? 'selected' : '' ?>><?= $s ?></option>
            <?php endforeach; ?>
          </select>
          <button class="btn btn-sm btn-main">Save</button>
        </form>
      </td></tr>
  <?php endforeach; ?>
</table>
<?php include '../includes/footer.php'; ?>