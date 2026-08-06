<?php
require_once 'config.php';

if (is_logged_in()) {
    header('Location: ' . BASE_URL . '/index.php');
    exit;
}

$error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($email === '' || $password === '') {
        $error = 'Email dan password wajib diisi.';
    } else {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['name'] = $user['name'];
            $_SESSION['role'] = $user['role'];

            if ($user['role'] === 'admin') {
                header('Location: ' . BASE_URL . '/admin/index.php');
            } else {
                header('Location: ' . BASE_URL . '/index.php');
            }
            exit;
        } else {
            $error = 'Email atau password salah.';
        }
    }
}

$page_title = 'Login';
require_once 'includes/header.php';
?>

<div class="auth-wrap">
  <h2>Log in</h2>
  <?php if ($error): ?>
    <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
  <?php endif; ?>
  <form method="post">
    <div class="form-group">
      <label>Email</label>
      <input type="email" name="email" required value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
    </div>
    <div class="form-group">
      <label>Password</label>
      <input type="password" name="password" required>
    </div>
    <button type="submit" class="btn btn-yellow btn-block">Log in</button>
  </form>
  <p class="muted-link">Belum punya akun? <a href="<?= BASE_URL ?>/register.php">Daftar di sini</a></p>
  <p class="muted-link">Demo: admin@bookshop.com / admin123 &middot; user@bookshop.com / user123<br>
  (Jalankan <a href="<?= BASE_URL ?>/setup.php">setup.php</a> sekali dulu untuk membuat akun demo ini)</p>
</div>

<?php require_once 'includes/footer.php'; ?>
