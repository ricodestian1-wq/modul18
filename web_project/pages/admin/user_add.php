<?php
require_once '../../includes/functions.php';
require_once '../../config/database.php';
requireAdmin();

$conn   = getConnection();
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama     = clean($_POST['nama']     ?? '');
    $username = clean($_POST['username'] ?? '');
    $email    = clean($_POST['email']    ?? '');
    $password = $_POST['password']       ?? '';
    $konfirm  = $_POST['konfirm']        ?? '';
    $level    = in_array($_POST['level'] ?? '', ['admin','user']) ? $_POST['level'] : 'user';

    if (empty($nama))     $errors[] = 'Nama tidak boleh kosong.';
    if (empty($username)) $errors[] = 'Username tidak boleh kosong.';
    if (empty($email))    $errors[] = 'Email tidak boleh kosong.';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Format email tidak valid.';
    if (strlen($password) < 6)  $errors[] = 'Password minimal 6 karakter.';
    if ($password !== $konfirm)  $errors[] = 'Konfirmasi password tidak cocok.';

    if (!$errors) {
        // Cek duplikat username/email
        $chk = $conn->prepare("SELECT id FROM users WHERE username = ? OR email = ?");
        $chk->bind_param("ss", $username, $email);
        $chk->execute();
        if ($chk->get_result()->num_rows > 0) {
            $errors[] = 'Username atau email sudah terdaftar.';
        }
        $chk->close();
    }

    if (!$errors) {
        $hash = password_hash($password, PASSWORD_BCRYPT);
        $stmt = $conn->prepare("INSERT INTO users (nama, username, password, email, level) VALUES (?,?,?,?,?)");
        $stmt->bind_param("sssss", $nama, $username, $hash, $email, $level);
        if ($stmt->execute()) {
            setFlash('success', "User '$username' berhasil ditambahkan!");
            header("Location: user_list.php"); exit;
        } else {
            $errors[] = 'Gagal menyimpan user.';
        }
        $stmt->close();
    }
}
$conn->close();

$pageTitle = 'Tambah User';
include '../../includes/header.php';
?>

<?php include '../../includes/sidebar_admin.php'; ?>

<div class="main-content">
    <div class="top-header">
        <div class="d-flex align-items-center gap-3">
            <button class="btn btn-sm btn-outline-secondary d-lg-none" id="sidebarToggle"><i class="bi bi-list"></i></button>
            <h5 class="page-heading">Tambah User</h5>
        </div>
        <a href="user_list.php" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-arrow-left me-1"></i>Kembali
        </a>
    </div>

    <div class="content-area">
        <?php if ($errors): ?>
            <div class="alert alert-danger mb-3">
                <ul class="mb-0 ps-3">
                    <?php foreach ($errors as $e): ?><li><?= htmlspecialchars($e) ?></li><?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <div class="row justify-content-center">
            <div class="col-lg-7">
                <div class="card form-card">
                    <div class="card-body p-4">
                        <form method="POST" action="">
                            <div class="mb-3">
                                <label class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                                <input type="text" name="nama" class="form-control"
                                       value="<?= htmlspecialchars($_POST['nama'] ?? '') ?>" required>
                            </div>
                            <div class="row g-3 mb-3">
                                <div class="col-md-6">
                                    <label class="form-label">Username <span class="text-danger">*</span></label>
                                    <input type="text" name="username" class="form-control"
                                           value="<?= htmlspecialchars($_POST['username'] ?? '') ?>" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Level <span class="text-danger">*</span></label>
                                    <select name="level" class="form-select">
                                        <option value="user"  <?= (($_POST['level'] ?? 'user') === 'user')  ? 'selected':'' ?>>User</option>
                                        <option value="admin" <?= (($_POST['level'] ?? '') === 'admin') ? 'selected':'' ?>>Admin</option>
                                    </select>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Email <span class="text-danger">*</span></label>
                                <input type="email" name="email" class="form-control"
                                       value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required>
                            </div>
                            <div class="row g-3 mb-4">
                                <div class="col-md-6">
                                    <label class="form-label">Password <span class="text-danger">*</span></label>
                                    <input type="password" name="password" class="form-control"
                                           placeholder="Min. 6 karakter" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Konfirmasi Password <span class="text-danger">*</span></label>
                                    <input type="password" name="konfirm" class="form-control" required>
                                </div>
                            </div>
                            <div class="d-flex gap-2">
                                <button type="submit" class="btn btn-accent">
                                    <i class="bi bi-person-plus me-2"></i>Simpan User
                                </button>
                                <a href="user_list.php" class="btn btn-outline-secondary">Batal</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php include '../../includes/footer.php'; ?>
