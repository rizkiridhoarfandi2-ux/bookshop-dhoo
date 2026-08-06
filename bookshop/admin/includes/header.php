<?php
$current = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= isset($page_title) ? htmlspecialchars($page_title) . ' - Admin Bookshop' : 'Admin Bookshop' ?></title>
<link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
<style>
.admin-wrap{display:flex;min-height:100vh;}
.admin-sidebar{width:220px;background:#1c1c1c;color:#eee;flex-shrink:0;}
.admin-sidebar .logo{padding:20px;font-weight:800;font-size:18px;color:#f5a623;border-bottom:1px solid #333;}
.admin-sidebar a{display:block;padding:12px 20px;color:#ccc;font-size:14px;border-left:3px solid transparent;}
.admin-sidebar a.active,.admin-sidebar a:hover{background:#2a2a2a;color:#f5a623;border-left-color:#f5a623;}
.admin-main{flex:1;padding:24px 30px;background:#f3f3f3;}
.admin-topbar{display:flex;justify-content:space-between;align-items:center;margin-bottom:20px;}
.stat-cards{display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:16px;margin-bottom:24px;}
.stat-card{background:#fff;border-radius:10px;padding:18px;border:1px solid #e4e4e4;}
.stat-card .num{font-size:26px;font-weight:800;}
.stat-card .label{font-size:12px;color:#777;}
</style>
</head>
<body>
<div class="admin-wrap">
  <div class="admin-sidebar">
    <div class="logo">BOOKSHOP ADMIN</div>
    <a href="<?= BASE_URL ?>/admin/index.php" class="<?= $current === 'index.php' ? 'active' : '' ?>">📊 Dashboard</a>
    <a href="<?= BASE_URL ?>/admin/books.php" class="<?= in_array($current, ['books.php','add_book.php','edit_book.php']) ? 'active' : '' ?>">📚 Kelola Buku</a>
    <a href="<?= BASE_URL ?>/admin/orders.php" class="<?= in_array($current, ['orders.php','order_detail.php']) ? 'active' : '' ?>">🧾 Kelola Pesanan</a>
    <a href="<?= BASE_URL ?>/index.php">🏬 Lihat Toko</a>
    <a href="<?= BASE_URL ?>/logout.php">🚪 Log out</a>
  </div>
  <div class="admin-main">
    <?php if ($m = flash('success')): ?><div class="alert alert-success"><?= htmlspecialchars($m) ?></div><?php endif; ?>
    <?php if ($m = flash('error')): ?><div class="alert alert-error"><?= htmlspecialchars($m) ?></div><?php endif; ?>
