<?php
require '../includes/connect.php';
require_admin();
if (isset($_GET['delete']) && (int)$_GET['delete'] !== $_SESSION['uid']) {
  $pdo->prepare("DELETE FROM users WHERE id = ?")->execute([(int)$_GET['delete']]);
  header("Location: users.php"); exit;
}
$users = $pdo->query("SELECT * FROM users")->fetchAll();
include '../includes/header.php';
?>
<h3 class="text-center">All Users</h3>
<table class="table table-bordered bg-white">
  <tr><th>Sl no</th><th>Username</th><th>Email</th><th>Address</th><th>Mobile</th><th>Role</th><th>Delete</th></tr>
  <?php foreach ($users as $i => $u): ?>
  <tr><td><?= $i + 1 ?></td><td><?= e($u['username']) ?></td><td><?= e($u['email']) ?></td>
      <td><?= e($u['address']) ?></td><td><?= e($u['mobile']) ?></td><td><?= $u['role'] ?></td>
      <td><a class="btn btn-sm btn-danger" onclick="return confirm('Delete user?')" href="?delete=<?= $u['id'] ?>">🗑</a></td></tr>
  <?php endforeach; ?>
</table>
<?php include '../includes/footer.php'; ?>