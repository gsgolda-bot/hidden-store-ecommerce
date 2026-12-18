<?php
require '../includes/connect.php';
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
  if (isset($_GET['id'])) {
    $st = $pdo->prepare("SELECT * FROM products WHERE id = ?");
    $st->execute([(int)$_GET['id']]);
    echo json_encode($st->fetch() ?: ['error' => 'Not found']);
  } else {
    echo json_encode($pdo->query("SELECT * FROM products")->fetchAll());
  }
  exit;
}

if (!is_admin()) { http_response_code(403); echo json_encode(['error' => 'Admin only']); exit; }
$d = json_decode(file_get_contents('php://input'), true);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $pdo->prepare("INSERT INTO products (category_id,title,description,price,image) VALUES (?,?,?,?,?)")
      ->execute([$d['category_id'], $d['title'], $d['description'] ?? '', $d['price'], $d['image'] ?? '']);
  echo json_encode(['success' => true, 'id' => $pdo->lastInsertId()]);
} elseif ($_SERVER['REQUEST_METHOD'] === 'DELETE') {
  $pdo->prepare("DELETE FROM products WHERE id = ?")->execute([(int)($_GET['id'] ?? 0)]);
  echo json_encode(['success' => true]);
}