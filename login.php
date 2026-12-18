<?php
require 'includes/connect.php';
$err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $st = $pdo->prepare("SELECT * FROM users WHERE email = ?");
  $st->execute([trim($_POST['email'])]);
  $u = $st->fetch();
  if ($u && password_verify($_POST['password'], $u['password'])) {
    session_regenerate_id(true);
    $_SESSION['uid'] = $u['id'];
    $_SESSION['username'] = $u['username'];
    $_SESSION['role'] = $u['role'];
    header("Location: " . ($u['role'] === 'admin' ? "admin/index.php" : "index.php")); exit;
  }
  $err = 'Wrong email or password.';
}
include 'includes/header.php';
?>
<div class="col-md-4 mx-auto">
  <h3>Login</h3>
  <?php if (isset($_GET['registered'])): ?><div class="alert alert-success">Registered! Please login.</div><?php endif; ?>
  <?php if ($err): ?><div class="alert alert-danger"><?= e($err) ?></div><?php endif; ?>
  <form method="post">
    <input class="form-control mb-2" name="email" type="email" placeholder="Email" required>
    <input class="form-control mb-2" name="password" type="password" placeholder="Password" required>
    <button class="btn btn-main">Login</button>
  </form>
</div>
<?php include 'includes/footer.php'; ?>