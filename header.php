<?php require_once 'config.php'; $SITE = 'Golden Crust Bakery'; ?>
<!DOCTYPE html>
<html lang="en"><head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($title ?? 'Home') ?> · <?= e($SITE) ?></title>
<link rel="stylesheet" href="style.css">
</head><body>
<header class="top">
  <a class="logo" href="index.php"><span>🥖</span> <?= e($SITE) ?></a>
  <p class="tag">Baked fresh · Ordered online</p>
  <nav class="pills">
    <a href="index.php">Home</a>
    <a href="menu.php">Our Bakes</a>
    <a href="cart.php">🧺 Basket <b><?= cart_count() ?></b></a>
    <?php if (is_staff()): ?><a href="staff.php">Dashboard</a><a href="staff_products.php">Products</a><?php endif; ?>
    <?php if (isset($_SESSION['user'])): ?>
      <a href="logout.php">Log out</a>
    <?php else: ?>
      <a href="login.php">Log in</a><a class="hot" href="signup.php">Join us</a>
    <?php endif; ?>
  </nav>
</header>
<main>
