<?php
require_once '../config.php';
require_admin();

$id = (int)($_GET['id'] ?? 0);
$stmt = $pdo->prepare("SELECT * FROM books WHERE id = ?");
$stmt->execute([$id]);
$book = $stmt->fetch();

if (!$book) {
    header('Location: ' . BASE_URL . '/admin/books.php');
    exit;
}

$categories = $pdo->query("SELECT * FROM categories ORDER BY name")->fetchAll();
$error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $author = trim($_POST['author'] ?? '');
    $category_id = (int)($_POST['category_id'] ?? 0) ?: null;
    $price = (float)($_POST['price'] ?? 0);
    $discount = (int)($_POST['discount_percent'] ?? 0);
    $stock = (int)($_POST['stock'] ?? 0);
    $description = trim($_POST['description'] ?? '');
    $section = $_POST['section'] ?? 'none';

    if ($title === '' || $author === '' || $price <= 0) {
        $error = 'Judul, penulis, dan harga wajib diisi dengan benar.';
    } else {
        $imageName = $book['image'];

        if (!empty($_FILES['image']['name'])) {
            $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
            $allowed = ['jpg','jpeg','png','webp'];
            if (in_array($ext, $allowed) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
                $newImage = 'book_' . time() . '_' . rand(1000,9999) . '.' . $ext;
                move_uploaded_file($_FILES['image']['tmp_name'], UPLOAD_DIR . $newImage);

                if ($imageName !== 'no-image.png' && file_exists(UPLOAD_DIR . $imageName)) {
                    @unlink(UPLOAD_DIR . $imageName);
                }
                $imageName = $newImage;
            } else {
                $error = 'Format gambar harus jpg, jpeg, png, atau webp.';
            }
        }

        if (!$error) {
            $stmt = $pdo->prepare("UPDATE books SET title=?, author=?, category_id=?, price=?, discount_percent=?, stock=?, description=?, image=?, section=? WHERE id=?");
            $stmt->execute([$title, $author, $category_id, $price, $discount, $stock, $description, $imageName, $section, $id]);
            flash('success', 'Buku berhasil diperbarui.');
            header('Location: ' . BASE_URL . '/admin/books.php');
            exit;
        }
    }
}

$page_title = 'Edit Buku';
require_once 'includes/header.php';
?>

<h1>Edit Buku</h1>

<?php if ($error): ?><div class="alert alert-error"><?= htmlspecialchars($error) ?></div><?php endif; ?>

<form method="post" enctype="multipart/form-data" style="background:#fff;padding:24px;border-radius:10px;border:1px solid #e4e4e4;max-width:600px;">
  <div class="form-group">
    <label>Judul Buku</label>
    <input type="text" name="title" required value="<?= htmlspecialchars($_POST['title'] ?? $book['title']) ?>">
  </div>
  <div class="form-group">
    <label>Penulis</label>
    <input type="text" name="author" required value="<?= htmlspecialchars($_POST['author'] ?? $book['author']) ?>">
  </div>
  <div class="form-group">
    <label>Kategori</label>
    <select name="category_id">
      <option value="">-- Pilih Kategori --</option>
      <?php foreach ($categories as $c): ?>
        <option value="<?= $c['id'] ?>" <?= $c['id'] == $book['category_id'] ? 'selected' : '' ?>><?= htmlspecialchars($c['name']) ?></option>
      <?php endforeach; ?>
    </select>
  </div>
  <div style="display:flex;gap:12px;">
    <div class="form-group" style="flex:1;">
      <label>Harga (Rp)</label>
      <input type="number" name="price" min="0" step="1" required value="<?= htmlspecialchars($_POST['price'] ?? $book['price']) ?>">
    </div>
    <div class="form-group" style="flex:1;">
      <label>Diskon (%)</label>
      <input type="number" name="discount_percent" min="0" max="100" value="<?= htmlspecialchars($_POST['discount_percent'] ?? $book['discount_percent']) ?>">
    </div>
    <div class="form-group" style="flex:1;">
      <label>Stok</label>
      <input type="number" name="stock" min="0" required value="<?= htmlspecialchars($_POST['stock'] ?? $book['stock']) ?>">
    </div>
  </div>
  <div class="form-group">
    <label>Tampil di Section</label>
    <select name="section">
      <?php $curSection = $_POST['section'] ?? $book['section']; ?>
      <option value="none" <?= $curSection === 'none' ? 'selected' : '' ?>>Tidak ditampilkan di beranda</option>
      <option value="new" <?= $curSection === 'new' ? 'selected' : '' ?>>What's New</option>
      <option value="bestseller" <?= $curSection === 'bestseller' ? 'selected' : '' ?>>Best Seller</option>
      <option value="trending" <?= $curSection === 'trending' ? 'selected' : '' ?>>Trending Now</option>
    </select>
  </div>
  <div class="form-group">
    <label>Deskripsi</label>
    <textarea name="description" rows="4"><?= htmlspecialchars($_POST['description'] ?? $book['description']) ?></textarea>
  </div>
  <div class="form-group">
    <label>Cover Saat Ini</label><br>
    <img src="<?= book_image_url($book['image']) ?>" style="width:80px;border-radius:6px;margin-bottom:8px;">
    <label>Ganti Cover (kosongkan jika tidak ingin mengubah)</label>
    <input type="file" name="image" accept=".jpg,.jpeg,.png,.webp">
  </div>
  <button type="submit" class="btn btn-yellow">Simpan Perubahan</button>
  <a href="<?= BASE_URL ?>/admin/books.php" class="btn btn-outline">Batal</a>
</form>

<?php require_once 'includes/footer.php'; ?>
