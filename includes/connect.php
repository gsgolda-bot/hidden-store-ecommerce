<?php
if (session_status() === PHP_SESSION_NONE) session_start();

$pdo = new PDO("mysql:host=localhost;dbname=hidden_store;charset=utf8mb4", "root", "", [
  PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
  PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
]);

define('BASE', '/HiddenStore');   // change to /HiddenStore if your port is 8080 too (keep same)

function e($s) { return htmlspecialchars((string)$s, ENT_QUOTES); }
function is_admin() { return ($_SESSION['role'] ?? '') === 'admin'; }
function require_login() {
  if (empty($_SESSION['uid'])) { header("Location: " . BASE . "/login.php"); exit; }
}
function require_admin() {
  if (!is_admin()) { header("Location: " . BASE . "/login.php"); exit; }
}