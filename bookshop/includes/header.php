<?php
// pastikan config sudah di-load oleh halaman pemanggil sebelum include ini
$current = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= isset($page_title) ? htmlspecialchars($page_title) . ' - Bookshop' : 'Bookshop' ?></title>
<link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
</head>
<body>

<div class="topbar">
  <div class="container" style="display:flex;align-items:center;width:100%;">
    <a href="<?= BASE_URL ?>/index.php" class="logo">BOOKSHOP</a>
    <form class="search-box" action="<?= BASE_URL ?>/category.php" method="get">
      <input type="text" name="q" placeholder="Search book..." value="<?= htmlspecialchars($_GET['q'] ?? '') ?>">
      <button type="submit" style="border:none;background:none;cursor:pointer;">🔍</button>
    </form>
    <div class="top-icons">
      <?php if (is_logged_in()): ?>
        <a href="<?= BASE_URL ?>/cart.php" title="Keranjang">
          🛒 Cart
          <?php $cc = cart_count($pdo); if ($cc > 0): ?><span class="badge"><?= $cc ?></span><?php endif; ?>
        </a>
        <a href="<?= BASE_URL ?>/orders.php" title="Pesanan Saya">🧾 Pesanan</a>
        <?php if (is_admin()): ?>
          <a href="<?= BASE_URL ?>/admin/index.php" title="Admin Panel">🛠 Admin</a>
        <?php endif; ?>
        <a href="<?= BASE_URL ?>/logout.php">👤 <?= htmlspecialchars($_SESSION['name']) ?> (Log out)</a>
      <?php else: ?>
        <a href="<?= BASE_URL ?>/login.php">👤 Log in</a>
      <?php endif; ?>
    </div>
  </div>
</div>

<div class="navbar">
  <div class="container">
    <a href="<?= BASE_URL ?>/index.php" class="<?= $current === 'index.php' ? 'active' : '' ?>">Home</a>
    <a href="<?= BASE_URL ?>/category.php" class="<?= $current === 'category.php' ? 'active' : '' ?>">Books</a>
    <a href="<?= BASE_URL ?>/wishlist.php" class="<?= $current === 'wishlist.php' ? 'active' : '' ?>">Wishlist</a>
    <a href="#" class="<?= $current === 'forum.php' ? 'active' : '' ?>">Forum</a>
  </div>
</div>

<div class="container">
<?php if ($m = flash('success')): ?>
  <div class="alert alert-success" style="margin-top:16px;"><?= htmlspecialchars($m) ?></div>
<?php endif; ?>
<?php if ($m = flash('error')): ?>
  <div class="alert alert-error" style="margin-top:16px;"><?= htmlspecialchars($m) ?></div>
<?php endif; ?>
