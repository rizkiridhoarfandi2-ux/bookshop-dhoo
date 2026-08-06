<?php
require_once 'config.php';
require_login();

$stmt = $pdo->prepare("SELECT * FROM orders WHERE user_id = ? ORDER BY order_date DESC");
$stmt->execute([$_SESSION['user_id']]);
$orders = $stmt->fetchAll();

$page_title = 'Pesanan Saya';
require_once 'includes/header.php';
?>

<div class="page-header"><h1>Pesanan Saya</h1></div>

<div class="section" style="padding-top:0;">
<?php if (empty($orders)): ?>
  <div class="empty-state">Kamu belum punya pesanan.</div>
<?php else: ?>
  <table class="data-table">
    <thead><tr><th>No. Invoice</th><th>Tanggal</th><th>Total</th><th>Status</th><th></th></tr></thead>
    <tbody>
    <?php foreach ($orders as $o): ?>
      <tr>
        <td><?= htmlspecialchars($o['receipt_no']) ?></td>
        <td><?= date('d M Y, H:i', strtotime($o['order_date'])) ?></td>
        <td><?= rupiah($o['total']) ?></td>
        <td><span class="status-tag status-<?= $o['status'] ?>"><?= strtoupper($o['status']) ?></span></td>
        <td><a href="<?= BASE_URL ?>/receipt.php?order_id=<?= $o['id'] ?>" class="btn btn-outline" style="padding:6px 12px;font-size:12px;">Lihat Struk</a></td>
      </tr>
    <?php endforeach; ?>
    </tbody>
  </table>
<?php endif; ?>
</div>

<?php require_once 'includes/footer.php'; ?>
