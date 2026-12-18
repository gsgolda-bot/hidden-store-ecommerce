<?php
require_once __DIR__ . '/connect.php';
$cartCount = array_sum($_SESSION['cart'] ?? []);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Hidden Store</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="<?= BASE ?>/style.css">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-main">
  <div class="container-fluid">
    <a class="navbar-brand fw-bold" href="<?= BASE ?>/index.php">🛒 Hidden Store</a>
    <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#nav"><span class="navbar-toggler-icon"></span></button>
    <div class="collapse navbar-collapse" id="nav">
      <ul class="navbar-nav me-auto">
        <li class="nav-item"><a class="nav-link" href="<?= BASE ?>/index.php">Home</a></li>
        <li class="nav-item"><a class="nav-link" href="<?= BASE ?>/cart.php">Cart (<?= $cartCount ?>)</a></li>
        <?php if (!empty($_SESSION['uid'])): ?>
          <li class="nav-item"><a class="nav-link" href="<?= BASE ?>/orders.php">My Orders</a></li>
        <?php endif; ?>
        <?php if (is_admin()): ?>
          <li class="nav-item"><a class="nav-link" href="<?= BASE ?>/admin/index.php">Admin Panel</a></li>
        <?php endif; ?>
      </ul>
      <form class="d-flex me-3" action="<?= BASE ?>/index.php" method="get">
        <input class="form-control me-2" name="q" placeholder="Search" value="<?= e($_GET['q'] ?? '') ?>">
        <button class="btn btn-outline-light">Search</button>
      </form>
      <span class="navbar-text">
        <?php if (!empty($_SESSION['uid'])): ?>
          Welcome <?= e($_SESSION['username']) ?> |
          <a href="<?= BASE ?>/logout.php" class="text-white">Logout</a>
        <?php else: ?>
          Welcome Guest |
          <a href="<?= BASE ?>/login.php" class="text-white">Login</a> |
          <a href="<?= BASE ?>/register.php" class="text-white">Register</a>
        <?php endif; ?>
      </span>
    </div>
  </div>
</nav>
<div class="container my-4">