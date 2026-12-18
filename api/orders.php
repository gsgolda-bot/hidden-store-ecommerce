<?php
require '../includes/connect.php';
header('Content-Type: application/json');
if (empty($_SESSION['uid'])) { http_response_code(401); echo json_encode(['error' => 'Login required']); exit; }

if (is_admin()) {
  $rows = $pdo->query("SELECT * FROM orders ORDER BY id DESC")->fetchAll();
} else {
  $st = $pdo->prepare("SELECT * FROM orders WHERE user_id = ? ORDER BY id DESC");
  $st->execute([$_SESSION['uid']]);
  $rows = $st->fetchAll();
}
echo json_encode($rows);