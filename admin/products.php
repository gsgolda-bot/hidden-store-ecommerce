<?php
require '../includes/connect.php';
require_admin();
$msg = '';

if (isset($_GET['delete'])) {
  $pdo->prepare("DELETE FROM products WHERE id = ?")->execute([(int)$_GET['delete']]);
  header("Location: products.php"); exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $img = '';
  if (!empty($_FILES['image']['name'])) {
    $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
    if (in_array($ext, ['jpg','jpeg','png','webp'])) {
      $img = uniqid() . '.' . $ext;
      move_uploaded_file($_FILES['image']['tmp_name'], '../images/' . $img);
    } else { $msg = 'Only jpg, jpeg, png, webp allowed.'; }
  }
  if (!$msg) {
    $pdo->prepare("INSERT INTO products (category_id,title,description,price,image) VALUES (?,?,?,?,?)")
        ->execute([(int)$_POST['category_id'], trim($_POST['title']), trim($_POST['description']), (float)$_POST['price'], $img]);
    $msg = 'Product added ✅';
  }
}
$cats = $pdo->query("SELECT * FROM categories")->fetchAll();
$products = $pdo->query("SELECT p.*, c.name cat FROM products p LEFT JOIN categories c ON c.id=p.category_id ORDER BY p.id DESC")->fetchAll();
include '../includes/header.php';
?>
<h3>Insert Product</h3>
<?php if ($msg): ?><div class="alert alert-info"><?= e($msg) ?></div><?php endif; ?>
<form method="post" enctype="multipart/form-data" class="row g-2 mb-4">
  <div class="col-md-4"><input class="form-control" name="title" placeholder="Title" required></div>
  <div class="col-md-4"><input class="form-control" name="price" type="number" step="0.01" placeholder="Price" required></div>
  <div class="col-md-4">
    <select class="form-select" name="category_id">
      <?php foreach ($cats as $c): ?><option value="<?= $c['id'] ?>"><?= e($c['name']) ?></option><?php endforeach; ?>
    </select>
  </div>
  <div class="col-md-8"><input class="form-control" name="description" placeholder="Description"></div>
  <div class="col-md-4"><input class="form-control" type="file" name="image"></div>
  <div class="col-12"><button class="btn btn-main">Add Product</button></div>
</form>

<h3>All Products</h3>
<table class="table table-bordered bg-white align-middle">
  <tr><th>ID</th><th>Image</th><th>Title</th><th>Category</th><th>Price</th><th>Delete</th></tr>
  <?php foreach ($products as $p): ?>
  <tr><td><?= $p['id'] ?></td>
      <td><img src="../images/<?= e($p['image']) ?>" width="50"></td>
      <td><?= e($p['title']) ?></td><td><?= e($p['cat']) ?></td><td>₹<?= $p['price'] ?></td>
      <td><a class="btn btn-sm btn-danger" onclick="return confirm('Delete?')" href="?delete=<?= $p['id'] ?>">Delete</a></td></tr>
  <?php endforeach; ?>
</table>
<?php include '../includes/footer.php'; ?>