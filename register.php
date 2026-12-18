<?php
require 'includes/connect.php';
$err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $u = trim($_POST['username']); $m = trim($_POST['email']); $p = $_POST['password'];
  $a = trim($_POST['address']);  $mob = trim($_POST['mobile']);
  if (!$u || !filter_var($m, FILTER_VALIDATE_EMAIL) || strlen($p) < 6) {
    $err = 'Fill all fields. Password must be at least 6 characters.';
  } else {
    $c = $pdo->prepare("SELECT id FROM users WHERE email = ?");
    $c->execute([$m]);
    if ($c->fetch()) { $err = 'Email already registered.'; }
    else {
      $pdo->prepare("INSERT INTO users (username,email,password,address,mobile) VALUES (?,?,?,?,?)")
          ->execute([$u, $m, password_hash($p, PASSWORD_DEFAULT), $a, $mob]);
      header("Location: login.php?registered=1"); exit;
    }
  }
}
include 'includes/header.php';
?>
<div class="col-md-5 mx-auto">
  <h3>Register</h3>
  <?php if ($err): ?><div class="alert alert-danger"><?= e($err) ?></div><?php endif; ?>
  <form method="post">
    <input class="form-control mb-2" name="username" placeholder="Username" required>
    <input class="form-control mb-2" name="email" type="email" placeholder="Email" required>
    <input class="form-control mb-2" name="password" type="password" placeholder="Password (min 6)" required>
    <input class="form-control mb-2" name="address" placeholder="Address">
    <input class="form-control mb-2" name="mobile" placeholder="Mobile">
    <button class="btn btn-main">Register</button>
  </form>
</div>
<?php include 'includes/footer.php'; ?>