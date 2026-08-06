<?php
require_once 'config.php';
require_login();

// ===== AJAX: toggle wishlist =====
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'toggle') {
    header('Content-Type: application/json');
    $bookId = (int)($_POST['book_id'] ?? 0);

    $stmt = $pdo->prepare("SELECT id FROM wishlist WHERE user_id = ? AND book_id = ?");
    $stmt->execute([$_SESSION['user_id'], $bookId]);
    $existing = $stmt->fetch();

    if ($existing) {
        $pdo->prepare("DELETE FROM wishlist WHERE id = ?")->execute([$existing['id']]);
        echo json_encode(['wished' => false]);
    } else {
        $pdo->prepare("INSERT INTO wishlist (user_id, book_id) VALUES (?,?)")->execute([$_SESSION['user_id'], $bookId]);
        echo json_encode(['wished' => true]);
    }
    exit;
}

// ===== Remove via normal form (fallback) =====
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'remove') {
    $bookId = (int)($_POST['book_id'] ?? 0);
    $pdo->prepare("DELETE FROM wishlist WHERE user_id = ? AND book_id = ?")->execute([$_SESSION['user_id'], $bookId]);
    header('Location: ' . BASE_URL . '/wishlist.php');
    exit;
}

$stmt = $pdo->prepare("SELECT b.* FROM wishlist w JOIN books b ON w.book_id = b.id WHERE w.user_id = ? ORDER BY w.created_at DESC");
$stmt->execute([$_SESSION['user_id']]);
$books = $stmt->fetchAll();

$page_title = 'Wishlist';
require_once 'includes/header.php';
?>

<div class="page-header"><h1>Wishlist Saya</h1></div>

<div class="section" style="padding-top:0;">
<?php if (empty($books)): ?>
  <div class="empty-state">Wishlist kamu masih kosong. Yuk cari buku favoritmu!</div>
<?php else: ?>
  <div class="book-grid">
  <?php foreach ($books as $b): $fp = final_price($b['price'], $b['discount_percent']); ?>
    <div class="book-card">
      <a href="<?= BASE_URL ?>/book_detail.php?id=<?= $b['id'] ?>">
        <div class="book-cover"><img src="<?= book_image_url($b['image']) ?>" alt="<?= htmlspecialchars($b['title']) ?>"></div>
      </a>
      <form method="post" style="position:absolute;top:8px;right:8px;">
        <input type="hidden" name="book_id" value="<?= $b['id'] ?>">
        <input type="hidden" name="action" value="remove">
        <button type="submit" class="wish-btn active" title="Hapus dari wishlist">♥</button>
      </form>
      <div class="book-info">
        <a href="<?= BASE_URL ?>/book_detail.php?id=<?= $b['id'] ?>"><h4><?= htmlspecialchars($b['title']) ?></h4></a>
        <div class="book-price">
          <?php if ($b['discount_percent'] > 0): ?><span class="old"><?= rupiah($b['price']) ?></span><?php endif; ?>
          <?= rupiah($fp) ?>
        </div>
        <form method="post" action="<?= BASE_URL ?>/cart.php">
          <input type="hidden" name="book_id" value="<?= $b['id'] ?>">
          <input type="hidden" name="action" value="add">
          <button type="submit" class="add-cart-btn">+ Add to Cart</button>
        </form>
      </div>
    </div>
  <?php endforeach; ?>
  </div>
<?php endif; ?>
</div>

<?php require_once 'includes/footer.php'; ?>
