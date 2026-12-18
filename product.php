<?php
require 'includes/connect.php';
$st = $pdo->prepare("SELECT * FROM products WHERE id = ?");
$st->execute([(int)($_GET['id'] ?? 0)]);
$p = $st->fetch();
if (!$p) { header("Location: index.php"); exit; }
include 'includes/header.php';
?>
<div class="row">
  <div class="col-md-5"><img class="img-fluid" src="<?= BASE ?>/images/<?= e($p['image']) ?>"></div>
  <div class="col-md-7">
    <h2><?= e($p['title']) ?></h2>
    <p><?= e($p['description']) ?></p>
    <h4>₹<?= e($p['price']) ?>/-</h4>
    <a href="add_to_cart.php?id=<?= $p['id'] ?>" class="btn btn-main">Add to cart</a>
    <a href="index.php" class="btn btn-secondary">Back</a>
  </div>
</div>
<?php include 'includes/footer.php'; ?>