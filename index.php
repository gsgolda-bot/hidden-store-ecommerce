<?php
require 'includes/connect.php';

$sql = "SELECT * FROM products WHERE 1=1";
$params = [];
if (!empty($_GET['cat'])) { $sql .= " AND category_id = ?"; $params[] = (int)$_GET['cat']; }
if (!empty($_GET['q']))   { $sql .= " AND (title LIKE ? OR description LIKE ?)"; $params[] = "%{$_GET['q']}%"; $params[] = "%{$_GET['q']}%"; }
$sql .= " ORDER BY id DESC";
$st = $pdo->prepare($sql);
$st->execute($params);
$products = $st->fetchAll();
$cats = $pdo->query("SELECT * FROM categories")->fetchAll();

include 'includes/header.php';
?>
<h2 class="text-center">Hidden Store</h2>
<p class="text-center">Communications is at the heart of e-commerce and community</p>

<div class="row">
  <div class="col-md-9">
    <div class="row">
      <?php foreach ($products as $p): ?>
      <div class="col-md-4 mb-4">
        <div class="card h-100">
          <img src="<?= BASE ?>/images/<?= e($p['image']) ?>" alt="<?= e($p['title']) ?>">
          <div class="card-body">
            <h5><?= e($p['title']) ?></h5>
            <p><?= e($p['description']) ?></p>
            <p><strong>Price: ₹<?= e($p['price']) ?>/-</strong></p>
            <a href="add_to_cart.php?id=<?= $p['id'] ?>" class="btn btn-main">Add to cart</a>
            <a href="product.php?id=<?= $p['id'] ?>" class="btn btn-secondary">View more</a>
          </div>
        </div>
      </div>
      <?php endforeach; ?>
      <?php if (!$products): ?><p class="text-center">No products found 😕</p><?php endif; ?>
    </div>
  </div>
  <div class="col-md-3">
    <div class="side-head">Categories</div>
    <div class="side-list">
      <a href="index.php">All</a>
      <?php foreach ($cats as $c): ?>
        <a href="index.php?cat=<?= $c['id'] ?>"><?= e($c['name']) ?></a>
      <?php endforeach; ?>
    </div>
  </div>
</div>
<?php include 'includes/footer.php'; ?>