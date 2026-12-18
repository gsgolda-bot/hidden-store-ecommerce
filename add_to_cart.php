<?php
require 'includes/connect.php';
$id = (int)($_GET['id'] ?? 0);
$st = $pdo->prepare("SELECT id FROM products WHERE id = ?");
$st->execute([$id]);
if ($st->fetch()) {
  $_SESSION['cart'][$id] = ($_SESSION['cart'][$id] ?? 0) + 1;
}
header("Location: " . ($_SERVER['HTTP_REFERER'] ?? 'index.php'));
exit;