<?php
// ============================================
// KONFIGURASI DATABASE & SESSION
// ============================================
session_start();

$DB_HOST = 'localhost';
$DB_NAME = 'bookshop';
$DB_USER = 'root';
$DB_PASS = ''; // default XAMPP kosong

try {
    $pdo = new PDO(
        "mysql:host=$DB_HOST;dbname=$DB_NAME;charset=utf8mb4",
        $DB_USER,
        $DB_PASS,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]
    );
} catch (PDOException $e) {
    die("Koneksi database gagal. Pastikan XAMPP (Apache & MySQL) aktif dan database 'bookshop' sudah di-import. Detail: " . $e->getMessage());
}

define('BASE_URL', '/bookshop'); // ganti jika nama folder di htdocs berbeda
define('UPLOAD_DIR', __DIR__ . '/assets/images/uploads/');
define('UPLOAD_URL', BASE_URL . '/assets/images/uploads/');

// ============================================
// HELPER FUNCTIONS
// ============================================

function is_logged_in() {
    return isset($_SESSION['user_id']);
}

function is_admin() {
    return is_logged_in() && $_SESSION['role'] === 'admin';
}

function require_login() {
    if (!is_logged_in()) {
        header('Location: ' . BASE_URL . '/login.php');
        exit;
    }
}

function require_admin() {
    if (!is_admin()) {
        header('Location: ' . BASE_URL . '/login.php');
        exit;
    }
}

function rupiah($num) {
    return 'Rp' . number_format($num, 0, ',', '.');
}

function final_price($price, $discount_percent) {
    if ($discount_percent > 0) {
        return $price - ($price * $discount_percent / 100);
    }
    return $price;
}

function book_image_url($image) {
    if (empty($image) || $image === 'no-image.png') {
        return BASE_URL . '/assets/images/no-image.png';
    }
    return UPLOAD_URL . $image;
}

function cart_count($pdo) {
    if (!is_logged_in()) return 0;
    $stmt = $pdo->prepare("SELECT COALESCE(SUM(quantity),0) AS c FROM cart WHERE user_id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    return (int) $stmt->fetch()['c'];
}

function flash($key, $msg = null) {
    if ($msg !== null) {
        $_SESSION['flash'][$key] = $msg;
        return;
    }
    if (isset($_SESSION['flash'][$key])) {
        $val = $_SESSION['flash'][$key];
        unset($_SESSION['flash'][$key]);
        return $val;
    }
    return null;
}

function csrf_token() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function csrf_check($token) {
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token ?? '');
}
