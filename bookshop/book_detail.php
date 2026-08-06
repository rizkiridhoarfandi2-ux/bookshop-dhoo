<?php
require_once 'config.php';

$id = (int)($_GET['id'] ?? 0);
$stmt = $pdo->prepare("SELECT b.*, c.name AS category_name FROM books b LEFT JOIN categories c ON b.category_id = c.id WHERE b.id = ?");
$stmt->execute([$id]);
$book = $stmt->fetch();

if (!$book) {
    header('Location: ' . BASE_URL . '/category.php');
    exit;
}

$isWished = false;
if (is_logged_in()) {
    $stmt2 = $pdo->prepare("SELECT id FROM wishlist WHERE user_id = ? AND book_id = ?");
    $stmt2->execute([$_SESSION['user_id'], $id]);
    $isWished = (bool) $stmt2->fetch();
}

$fp = final_price($book['price'], $book['discount_percent']);
$page_title = $book['title'];
require_once 'includes/header.php';
?>

<div class="page-header">
  <div class="breadcrumb"><a href="<?= BASE_URL ?>/index.php">Home</a> / <a href="<?= BASE_URL ?>/category.php">Books</a> / <?= htmlspecialchars($book['title']) ?></div>
</div>

<div style="display:flex;gap:32px;flex-wrap:wrap;background:#fff;padding:24px;border-radius:10px;border:1px solid #e4e4e4;margin-bottom:30px;">
  <div style="flex:0 0 260px;">
    <img src="<?= book_image_url($book['image']) ?>" style="width:100%;border-radius:8px;" alt="<?= htmlspecialchars($book['title']) ?>">
  </div>
  <div style="flex:1;min-width:260px;">
    <h1 style="margin:0 0 6px;"><?= htmlspecialchars($book['title']) ?></h1>
    <p style="color:#777;margin:0 0 4px;">by <?= htmlspecialchars($book['author']) ?></p>
    <?php if ($book['category_name']): ?><p style="color:#777;font-size:13px;">Kategori: <?= htmlspecialchars($book['category_name']) ?></p><?php endif; ?>

    <div style="margin:16px 0;">
      <?php if ($book['discount_percent'] > 0): ?>
        <span style="text-decoration:line-through;color:#999;margin-right:8px;"><?= rupiah($book['price']) ?></span>
        <span style="background:#fdecea;color:#c0392b;padding:2px 8px;border-radius:6px;font-size:12px;margin-right:8px;">-<?= $book['discount_percent'] ?>%</span>
      <?php endif; ?>
      <span style="font-size:24px;font-weight:800;"><?= rupiah($fp) ?></span>
    </div>

    <p style="line-height:1.7;color:#333;"><?= nl2br(htmlspecialchars($book['description'])) ?></p>
    <p style="font-size:13px;color:<?= $book['stock'] > 0 ? '#127a3e' : '#c0392b' ?>;">
      <?= $book['stock'] > 0 ? 'Stok tersedia: ' . $book['stock'] : 'Stok habis' ?>
    </p>

    <div style="display:flex;gap:10px;margin-top:20px;">
      <form method="post" action="<?= BASE_URL ?>/cart.php">
        <input type="hidden" name="book_id" value="<?= $book['id'] ?>">
        <input type="hidden" name="action" value="add">
        <button type="submit" class="btn btn-yellow" <?= $book['stock'] <= 0 ? 'disabled' : '' ?>>+ Add to Cart</button>
      </form>
      <?php if (is_logged_in()): ?>
        <button class="btn btn-outline" onclick="toggleWish(this)" data-id="<?= $book['id'] ?>">
          <?= $isWished ? '♥ Wishlisted' : '♡ Add to Wishlist' ?>
        </button>
      <?php else: ?>
        <a class="btn btn-outline" href="<?= BASE_URL ?>/login.php">♡ Add to Wishlist</a>
      <?php endif; ?>
    </div>
  </div>
</div>

<script>
function toggleWish(btn) {
  const id = btn.dataset.id;
  fetch('<?= BASE_URL ?>/wishlist.php', {
    method: 'POST',
    headers: {'Content-Type': 'application/x-www-form-urlencoded'},
    body: 'action=toggle&book_id=' + id
  })
  .then(r => r.json())
  .then(data => {
    btn.innerHTML = data.wished ? '♥ Wishlisted' : '♡ Add to Wishlist';
  });
}
</script>

<?php require_once 'includes/footer.php'; ?>
