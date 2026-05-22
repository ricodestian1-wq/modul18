<?php
// Mulai session jika belum aktif
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// =============================================
// CEK LOGIN — redirect ke login jika belum
// =============================================
function requireLogin() {
    if (!isset($_SESSION['user_id'])) {
        header("Location: " . BASE_URL . "/index.php");
        exit;
    }
}

// =============================================
// CEK LEVEL ADMIN — redirect jika bukan admin
// =============================================
function requireAdmin() {
    requireLogin();
    if ($_SESSION['level'] !== 'admin') {
        header("Location: " . BASE_URL . "/pages/user/dashboard.php");
        exit;
    }
}

// =============================================
// CEK APAKAH SUDAH LOGIN
// =============================================
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

// =============================================
// CEK APAKAH ADMIN
// =============================================
function isAdmin() {
    return isset($_SESSION['level']) && $_SESSION['level'] === 'admin';
}

// =============================================
// SET SESSION SETELAH LOGIN
// =============================================
function setUserSession($user) {
    $_SESSION['user_id']  = $user['id'];
    $_SESSION['username'] = $user['username'];
    $_SESSION['nama']     = $user['nama'];
    $_SESSION['level']    = $user['level'];
    $_SESSION['email']    = $user['email'];
    $_SESSION['foto']     = $user['foto'];
}

// =============================================
// DESTROY SESSION (LOGOUT)
// =============================================
function destroySession() {
    $_SESSION = [];
    if (ini_get("session.use_cookies")) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000,
            $params["path"], $params["domain"],
            $params["secure"], $params["httponly"]
        );
    }
    session_destroy();
}

// =============================================
// FLASH MESSAGE (sekali pakai)
// =============================================
function setFlash($type, $message) {
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

function getFlash() {
    if (isset($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $flash;
    }
    return null;
}

// =============================================
// SANITIZE INPUT
// =============================================
function clean($data) {
    return htmlspecialchars(strip_tags(trim($data)));
}

// =============================================
// GENERATE SLUG
// =============================================
function generateSlug($text) {
    $text = strtolower($text);
    $text = preg_replace('/[^a-z0-9\s-]/', '', $text);
    $text = preg_replace('/[\s-]+/', '-', $text);
    return trim($text, '-');
}

// =============================================
// FORMAT TANGGAL INDONESIA
// =============================================
function formatTanggal($date) {
    $bulan = [
        1 => 'Januari', 2 => 'Februari', 3 => 'Maret',
        4 => 'April', 5 => 'Mei', 6 => 'Juni',
        7 => 'Juli', 8 => 'Agustus', 9 => 'September',
        10 => 'Oktober', 11 => 'November', 12 => 'Desember'
    ];
    $d = date('j', strtotime($date));
    $m = $bulan[(int)date('n', strtotime($date))];
    $y = date('Y', strtotime($date));
    return "$d $m $y";
}

// BASE URL — sesuaikan jika folder berbeda
define('BASE_URL', '');
?>
