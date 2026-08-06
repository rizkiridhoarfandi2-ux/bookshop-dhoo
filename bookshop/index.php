<?php
require_once 'config.php';

// ambil id buku yang jadi wishlist user (untuk render hati aktif)
$wishIds = [];
if (is_logged_in()) {
    $stmt = $pdo->prepare("SELECT book_id FROM wishlist WHERE user_id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    $wishIds = array_column($stmt->fetchAll(), 'book_id');
}

function fetch_section($pdo, $section, $limit = 6) {
    $stmt = $pdo->prepare("SELECT * FROM books WHERE section = ? ORDER BY created_at DESC LIMIT $limit");
    $stmt->execute([$section]);
    return $stmt->fetchAll();
}

$newBooks = fetch_section($pdo, 'new');
$bestSellers = fetch_section($pdo, 'bestseller');
$trending = fetch_section($pdo, 'trending');

// buku unggulan untuk banner (diskon terbesar)
$stmt = $pdo->query("SELECT * FROM books WHERE discount_percent > 0 ORDER BY discount_percent DESC LIMIT 1");
$bannerBook = $stmt->fetch();
if (!$bannerBook) {
    $stmt = $pdo->query("SELECT * FROM books ORDER BY created_at DESC LIMIT 1");
    $bannerBook = $stmt->fetch();
}

function render_book_grid($books, $wishIds) {
    if (empty($books)) {
        echo '<div class="empty-state">Belum ada buku di kategori ini.</div>';
        return;
    }
    echo '<div class="book-grid">';
    foreach ($books as $b) {
        $fp = final_price($b['price'], $b['discount_percent']);
        $isWished = in_array($b['id'], $wishIds);
        echo '<div class="book-card">';
        echo '<a href="' . BASE_URL . '/book_detail.php?id=' . $b['id'] . '">';
        echo '<div class="book-cover"><img src="' . book_image_url($b['image']) . '" alt="' . htmlspecialchars($b['title']) . '"></div>';
        echo '</a>';
        echo '<button class="wish-btn ' . ($isWished ? 'active' : '') . '" data-id="' . $b['id'] . '" onclick="toggleWish(this)">' . ($isWished ? '♥' : '♡') . '</button>';
        echo '<div class="book-info">';
        echo '<a href="' . BASE_URL . '/book_detail.php?id=' . $b['id'] . '"><h4>' . htmlspecialchars($b['title']) . '</h4></a>';
        echo '<div class="book-price">';
        if ($b['discount_percent'] > 0) {
            echo '<span class="old">' . rupiah($b['price']) . '</span>';
        }
        echo rupiah($fp);
        echo '</div>';
        echo '<form method="post" action="' . BASE_URL . '/cart.php">';
        echo '<input type="hidden" name="book_id" value="' . $b['id'] . '">';
        echo '<input type="hidden" name="action" value="add">';
        echo '<button type="submit" class="add-cart-btn">+ Add to Cart</button>';
        echo '</form>';
        echo '</div></div>';
    }
    echo '</div>';
}

$page_title = 'Home';
require_once 'includes/header.php';
?>

<?php if ($bannerBook): $fp = final_price($bannerBook['price'], $bannerBook['discount_percent']); ?>
<div class="banner">
  <div class="banner-text">
    <?php if ($bannerBook['discount_percent'] > 0): ?>
      <div style="font-weight:700;font-size:14px;">DISCOUNT<br>FOR NEW USER</div>
      <div class="discount"><?= $bannerBook['discount_percent'] ?>%</div>
    <?php else: ?>
      <div style="font-weight:700;font-size:14px;">FEATURED BOOK</div>
      <div class="discount">BARU</div>
    <?php endif; ?>
  </div>
  <div class="banner-book">
    <img src="<?= book_image_url($bannerBook['image']) ?>" alt="<?= htmlspecialchars($bannerBook['title']) ?>">
    <div class="banner-book-info">
      <h3><?= htmlspecialchars($bannerBook['title']) ?></h3>
      <p>By <?= htmlspecialchars($bannerBook['author']) ?></p>
      <p style="margin-top:8px;"><?= htmlspecialchars(mb_strimwidth($bannerBook['description'], 0, 110, '...')) ?></p>
      <a href="<?= BASE_URL ?>/book_detail.php?id=<?= $bannerBook['id'] ?>" class="btn btn-yellow" style="margin-top:10px;">Lihat Buku</a>
    </div>
  </div>
</div>
<?php endif; ?>

<div class="section">
  <div class="section-title">What's new?</div>
  <?php render_book_grid($newBooks, $wishIds); ?>
</div>

<div class="section">
  <div class="section-title">Best seller</div>
  <?php render_book_grid($bestSellers, $wishIds); ?>
</div>

<div class="section">
  <div class="section-title">Trending now</div>
  <?php render_book_grid($trending, $wishIds); ?>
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
    if (data.wished) {
      btn.classList.add('active');
      btn.textContent = '♥';
    } else {
      btn.classList.remove('active');
      btn.textContent = '♡';
    }
  });
}
</script>

<?php require_once 'includes/footer.php'; ?>
