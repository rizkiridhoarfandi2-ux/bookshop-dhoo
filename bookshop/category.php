<?php
require_once 'config.php';

$catId = isset($_GET['cat']) ? (int)$_GET['cat'] : 0;
$q = trim($_GET['q'] ?? '');

$categories = $pdo->query("SELECT * FROM categories ORDER BY name")->fetchAll();

$sql = "SELECT * FROM books WHERE 1=1";
$params = [];
if ($catId > 0) {
    $sql .= " AND category_id = ?";
    $params[] = $catId;
}
if ($q !== '') {
    $sql .= " AND (title LIKE ? OR author LIKE ?)";
    $params[] = "%$q%";
    $params[] = "%$q%";
}
$sql .= " ORDER BY created_at DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$books = $stmt->fetchAll();

$wishIds = [];
if (is_logged_in()) {
    $stmt2 = $pdo->prepare("SELECT book_id FROM wishlist WHERE user_id = ?");
    $stmt2->execute([$_SESSION['user_id']]);
    $wishIds = array_column($stmt2->fetchAll(), 'book_id');
}

$page_title = 'Books';
require_once 'includes/header.php';
?>

<div class="page-header">
  <h1><?= $q !== '' ? 'Hasil pencarian: "' . htmlspecialchars($q) . '"' : 'Semua Buku' ?></h1>
</div>

<div class="tabs">
  <a href="<?= BASE_URL ?>/category.php" class="<?= $catId === 0 ? 'active' : '' ?>">Semua</a>
  <?php foreach ($categories as $c): ?>
    <a href="<?= BASE_URL ?>/category.php?cat=<?= $c['id'] ?>" class="<?= $catId === (int)$c['id'] ? 'active' : '' ?>"><?= htmlspecialchars($c['name']) ?></a>
  <?php endforeach; ?>
</div>

<div class="section" style="padding-top:0;">
<?php if (empty($books)): ?>
  <div class="empty-state">Buku tidak ditemukan.</div>
<?php else: ?>
  <div class="book-grid">
  <?php foreach ($books as $b): $fp = final_price($b['price'], $b['discount_percent']); $isWished = in_array($b['id'], $wishIds); ?>
    <div class="book-card">
      <a href="<?= BASE_URL ?>/book_detail.php?id=<?= $b['id'] ?>">
        <div class="book-cover"><img src="<?= book_image_url($b['image']) ?>" alt="<?= htmlspecialchars($b['title']) ?>"></div>
      </a>
      <button class="wish-btn <?= $isWished ? 'active' : '' ?>" data-id="<?= $b['id'] ?>" onclick="toggleWish(this)"><?= $isWished ? '♥' : '♡' ?></button>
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

<script>
function toggleWish(btn) {
  <?php if (!is_logged_in()): ?>
    window.location.href = '<?= BASE_URL ?>/login.php';
    return;
  <?php endif; ?>
  const id = btn.dataset.id;
  fetch('<?= BASE_URL ?>/wishlist.php', {
    method: 'POST',
    headers: {'Content-Type': 'application/x-www-form-urlencoded'},
    body: 'action=toggle&book_id=' + id
  })
  .then(r => r.json())
  .then(data => {
    btn.classList.toggle('active', data.wished);
    btn.textContent = data.wished ? '♥' : '♡';
  });
}
</script>

<?php require_once 'includes/footer.php'; ?>
