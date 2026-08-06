<?php
require_once 'config.php';
require_login();

$userId = $_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $bookId = (int)($_POST['book_id'] ?? 0);

    if ($action === 'add') {
        $stmt = $pdo->prepare("SELECT stock FROM books WHERE id = ?");
        $stmt->execute([$bookId]);
        $book = $stmt->fetch();

        if ($book && $book['stock'] > 0) {
            $stmt = $pdo->prepare("SELECT id, quantity FROM cart WHERE user_id = ? AND book_id = ?");
            $stmt->execute([$userId, $bookId]);
            $existing = $stmt->fetch();

            if ($existing) {
                $newQty = min($existing['quantity'] + 1, $book['stock']);
                $pdo->prepare("UPDATE cart SET quantity = ? WHERE id = ?")->execute([$newQty, $existing['id']]);
            } else {
                $pdo->prepare("INSERT INTO cart (user_id, book_id, quantity) VALUES (?,?,1)")->execute([$userId, $bookId]);
            }
            flash('success', 'Buku ditambahkan ke keranjang.');
        } else {
            flash('error', 'Stok buku habis.');
        }
    } elseif ($action === 'update') {
        $qty = max(1, (int)($_POST['quantity'] ?? 1));
        $stmt = $pdo->prepare("SELECT stock FROM books WHERE id = ?");
        $stmt->execute([$bookId]);
        $book = $stmt->fetch();
        if ($book) {
            $qty = min($qty, $book['stock']);
            $pdo->prepare("UPDATE cart SET quantity = ? WHERE user_id = ? AND book_id = ?")->execute([$qty, $userId, $bookId]);
        }
    } elseif ($action === 'remove') {
        $pdo->prepare("DELETE FROM cart WHERE user_id = ? AND book_id = ?")->execute([$userId, $bookId]);
    }

    header('Location: ' . BASE_URL . '/cart.php');
    exit;
}

$stmt = $pdo->prepare("SELECT c.quantity, b.* FROM cart c JOIN books b ON c.book_id = b.id WHERE c.user_id = ? ORDER BY c.created_at DESC");
$stmt->execute([$userId]);
$items = $stmt->fetchAll();

$subtotal = 0;
foreach ($items as $it) {
    $subtotal += final_price($it['price'], $it['discount_percent']) * $it['quantity'];
}
$shipping = $subtotal > 0 ? 15000 : 0;
$grandTotal = $subtotal + $shipping;

$page_title = 'Keranjang';
require_once 'includes/header.php';
?>

<div class="page-header"><h1>Keranjang Belanja</h1></div>

<?php if (empty($items)): ?>
  <div class="empty-state">Keranjang kamu masih kosong. <a href="<?= BASE_URL ?>/category.php">Mulai belanja</a></div>
<?php else: ?>
<div style="display:flex;gap:24px;flex-wrap:wrap;align-items:flex-start;padding-bottom:40px;">
  <div style="flex:2;min-width:320px;">
    <table class="cart-table">
      <thead><tr><th>Buku</th><th>Harga</th><th>Jumlah</th><th>Subtotal</th><th></th></tr></thead>
      <tbody>
      <?php foreach ($items as $it): $fp = final_price($it['price'], $it['discount_percent']); ?>
        <tr>
          <td>
            <div class="cart-row-book">
              <img src="<?= book_image_url($it['image']) ?>" alt="">
              <div><?= htmlspecialchars($it['title']) ?><br><span style="color:#777;font-size:12px;"><?= htmlspecialchars($it['author']) ?></span></div>
            </div>
          </td>
          <td><?= rupiah($fp) ?></td>
          <td>
            <form method="post" style="display:flex;gap:6px;align-items:center;">
              <input type="hidden" name="book_id" value="<?= $it['id'] ?>">
              <input type="hidden" name="action" value="update">
              <input type="number" name="quantity" value="<?= $it['quantity'] ?>" min="1" max="<?= $it['stock'] ?>" class="qty-input">
              <button type="submit" class="btn btn-outline" style="padding:6px 10px;font-size:12px;">Update</button>
            </form>
          </td>
          <td><?= rupiah($fp * $it['quantity']) ?></td>
          <td>
            <form method="post">
              <input type="hidden" name="book_id" value="<?= $it['id'] ?>">
              <input type="hidden" name="action" value="remove">
              <button type="submit" class="btn btn-danger" style="padding:6px 10px;font-size:12px;">Hapus</button>
            </form>
          </td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>

  <div style="flex:1;min-width:260px;">
    <div class="cart-summary">
      <h3 style="margin-top:0;">Ringkasan Pesanan</h3>
      <div class="row"><span>Subtotal</span><span><?= rupiah($subtotal) ?></span></div>
      <div class="row"><span>Ongkos Kirim</span><span><?= rupiah($shipping) ?></span></div>
      <div class="row total"><span>Total</span><span><?= rupiah($grandTotal) ?></span></div>
      <a href="<?= BASE_URL ?>/checkout.php" class="btn btn-yellow btn-block" style="text-align:center;margin-top:14px;">Checkout</a>
    </div>
  </div>
</div>
<?php endif; ?>

<?php require_once 'includes/footer.php'; ?>
