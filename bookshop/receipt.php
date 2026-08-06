<?php
require_once 'config.php';
require_login();

$orderId = (int)($_GET['order_id'] ?? 0);

$stmt = $pdo->prepare("SELECT o.*, u.name AS customer_name, u.email FROM orders o JOIN users u ON o.user_id = u.id WHERE o.id = ?");
$stmt->execute([$orderId]);
$order = $stmt->fetch();

if (!$order || ($order['user_id'] != $_SESSION['user_id'] && !is_admin())) {
    header('Location: ' . BASE_URL . '/index.php');
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM order_items WHERE order_id = ?");
$stmt->execute([$orderId]);
$items = $stmt->fetchAll();

$subtotal = array_sum(array_column($items, 'subtotal'));
$shipping = $order['total'] - $subtotal;

$page_title = 'Struk Pembayaran';
require_once 'includes/header.php';
?>

<div class="receipt">
  <h2>BOOKSHOP</h2>
  <p class="center" style="margin:0 0 10px;color:#555;">Bukti Pembayaran / Struk</p>
  <hr>
  <table>
    <tr><td>No. Invoice</td><td class="r"><?= htmlspecialchars($order['receipt_no']) ?></td></tr>
    <tr><td>Tanggal</td><td class="r"><?= date('d M Y, H:i', strtotime($order['order_date'])) ?></td></tr>
    <tr><td>Pelanggan</td><td class="r"><?= htmlspecialchars($order['customer_name']) ?></td></tr>
    <tr><td>Pembayaran</td><td class="r"><?= htmlspecialchars($order['payment_method']) ?></td></tr>
    <tr><td>Status</td><td class="r"><?= strtoupper($order['status']) ?></td></tr>
  </table>
  <hr>
  <table>
    <?php foreach ($items as $it): ?>
      <tr><td colspan="2"><?= htmlspecialchars($it['title']) ?></td></tr>
      <tr><td><?= $it['quantity'] ?> x <?= rupiah($it['price']) ?></td><td class="r"><?= rupiah($it['subtotal']) ?></td></tr>
    <?php endforeach; ?>
  </table>
  <hr>
  <table>
    <tr><td>Subtotal</td><td class="r"><?= rupiah($subtotal) ?></td></tr>
    <tr><td>Ongkos Kirim</td><td class="r"><?= rupiah($shipping) ?></td></tr>
    <tr><td><strong>TOTAL</strong></td><td class="r"><strong><?= rupiah($order['total']) ?></strong></td></tr>
  </table>
  <hr>
  <p class="center" style="margin:0;">Terima kasih telah berbelanja di Bookshop!</p>

  <button class="btn btn-yellow print-btn no-print" onclick="window.print()">🖨️ Cetak Struk</button>
  <a href="<?= BASE_URL ?>/orders.php" class="btn btn-outline print-btn no-print" style="text-align:center;">Lihat Semua Pesanan</a>
</div>

<?php require_once 'includes/footer.php'; ?>
