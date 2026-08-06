<?php
require_once 'config.php';
require_login();

$userId = $_SESSION['user_id'];

$stmt = $pdo->prepare("SELECT c.quantity, b.* FROM cart c JOIN books b ON c.book_id = b.id WHERE c.user_id = ?");
$stmt->execute([$userId]);
$items = $stmt->fetchAll();

if (empty($items)) {
    header('Location: ' . BASE_URL . '/cart.php');
    exit;
}

$subtotal = 0;
foreach ($items as $it) {
    $subtotal += final_price($it['price'], $it['discount_percent']) * $it['quantity'];
}
$shipping = 15000;
$grandTotal = $subtotal + $shipping;

$error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $payment = $_POST['payment_method'] ?? 'Transfer Bank';

    // cek stok sekali lagi sebelum commit transaksi
    $outOfStock = [];
    foreach ($items as $it) {
        if ($it['quantity'] > $it['stock']) {
            $outOfStock[] = $it['title'];
        }
    }

    if (!empty($outOfStock)) {
        $error = 'Stok tidak cukup untuk: ' . implode(', ', $outOfStock);
    } else {
        try {
            $pdo->beginTransaction();

            $receiptNo = 'INV-' . date('Ymd') . '-' . strtoupper(substr(uniqid(), -6));

            $stmt = $pdo->prepare("INSERT INTO orders (receipt_no, user_id, total, payment_method, status) VALUES (?,?,?,?,'paid')");
            $stmt->execute([$receiptNo, $userId, $grandTotal, $payment]);
            $orderId = $pdo->lastInsertId();

            foreach ($items as $it) {
                $fp = final_price($it['price'], $it['discount_percent']);
                $stmt = $pdo->prepare("INSERT INTO order_items (order_id, book_id, title, price, quantity, subtotal) VALUES (?,?,?,?,?,?)");
                $stmt->execute([$orderId, $it['id'], $it['title'], $fp, $it['quantity'], $fp * $it['quantity']]);

                $pdo->prepare("UPDATE books SET stock = stock - ? WHERE id = ?")->execute([$it['quantity'], $it['id']]);
            }

            $pdo->prepare("DELETE FROM cart WHERE user_id = ?")->execute([$userId]);

            $pdo->commit();

            header('Location: ' . BASE_URL . '/receipt.php?order_id=' . $orderId);
            exit;
        } catch (Exception $e) {
            $pdo->rollBack();
            $error = 'Transaksi gagal, silakan coba lagi.';
        }
    }
}

$stmt = $pdo->prepare("SELECT name, email FROM users WHERE id = ?");
$stmt->execute([$userId]);
$user = $stmt->fetch();

$page_title = 'Checkout';
require_once 'includes/header.php';
?>

<div class="page-header"><h1>Checkout</h1></div>

<?php if ($error): ?>
  <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
<?php endif; ?>

<div style="display:flex;gap:24px;flex-wrap:wrap;align-items:flex-start;padding-bottom:40px;">
  <div style="flex:2;min-width:320px;">
    <div class="cart-summary" style="margin-bottom:20px;">
      <h3 style="margin-top:0;">Data Penerima</h3>
      <p style="margin:4px 0;"><strong><?= htmlspecialchars($user['name']) ?></strong></p>
      <p style="margin:4px 0;color:#777;font-size:13px;"><?= htmlspecialchars($user['email']) ?></p>
    </div>

    <div class="cart-summary">
      <h3 style="margin-top:0;">Item Pesanan</h3>
      <table class="cart-table" style="border:none;">
        <?php foreach ($items as $it): $fp = final_price($it['price'], $it['discount_percent']); ?>
          <tr>
            <td><?= htmlspecialchars($it['title']) ?> x<?= $it['quantity'] ?></td>
            <td style="text-align:right;"><?= rupiah($fp * $it['quantity']) ?></td>
          </tr>
        <?php endforeach; ?>
      </table>
    </div>
  </div>

  <div style="flex:1;min-width:260px;">
    <form method="post" class="cart-summary">
      <h3 style="margin-top:0;">Pembayaran</h3>
      <div class="form-group">
        <label>Metode Pembayaran</label>
        <select name="payment_method">
          <option>Transfer Bank</option>
          <option>E-Wallet</option>
          <option>Bayar di Tempat (COD)</option>
        </select>
      </div>
      <div class="row"><span>Subtotal</span><span><?= rupiah($subtotal) ?></span></div>
      <div class="row"><span>Ongkos Kirim</span><span><?= rupiah($shipping) ?></span></div>
      <div class="row total"><span>Total</span><span><?= rupiah($grandTotal) ?></span></div>
      <button type="submit" class="btn btn-yellow btn-block" style="margin-top:14px;">Bayar Sekarang</button>
    </form>
  </div>
</div>

<?php require_once 'includes/footer.php'; ?>
