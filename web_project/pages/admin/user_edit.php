<?php
require_once '../../includes/functions.php';
require_once '../../config/database.php';
requireAdmin();

$conn = getConnection();
$id   = (int)($_GET['id'] ?? 0);

$stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$user) {
    setFlash('error', 'User tidak ditemukan.');
    header("Location: user_list.php"); exit;
}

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
    if (!empty($password) && strlen($password) < 6) $errors[] = 'Password minimal 6 karakter.';
    if (!empty($password) && $password !== $konfirm) $errors[] = 'Konfirmasi password tidak cocok.';

    if (!$errors) {
        $chk = $conn->prepare("SELECT id FROM users WHERE (username = ? OR email = ?) AND id != ?");
        $chk->bind_param("ssi", $username, $email, $id);
        $chk->execute();
        if ($chk->get_result()->num_rows > 0) $errors[] = 'Username atau email sudah digunakan user lain.';
        $chk->close();
    }

    if (!$errors) {
        if (!empty($password)) {
            $hash = password_hash($password, PASSWORD_BCRYPT);
            $stmt = $conn->prepare("UPDATE users SET nama=?, username=?, email=?, password=?, level=? WHERE id=?");
            $stmt->bind_param("sssssi", $nama, $username, $email, $hash, $level, $id);
        } else {
            $stmt = $conn->prepare("UPDATE users SET nama=?, username=?, email=?, level=? WHERE id=?");
            $stmt->bind_param("ssssi", $nama, $username, $email, $level, $id);
        }
        if ($stmt->execute()) {
            // Update session jika edit diri sendiri
            if ($id === (int)$_SESSION['user_id']) {
                $_SESSION['nama']     = $nama;
                $_SESSION['username'] = $username;
                $_SESSION['level']    = $level;
            }
            setFlash('success', 'User berhasil diperbarui!');
            header("Location: user_list.php"); exit;
        } else {
            $errors[] = 'Gagal memperbarui user.';
        }
        $stmt->close();
    }

    $user['nama']     = $_POST['nama'];
    $user['username'] = $_POST['username'];
    $user['email']    = $_POST['email'];
    $user['level']    = $_POST['level'];
}
$conn->close();

$pageTitle = 'Edit User';
include '../../includes/header.php';
?>

<?php include '../../includes/sidebar_admin.php'; ?>

<div class="main-content">
    <div class="top-header">
        <div class="d-flex align-items-center gap-3">
            <button class="btn btn-sm btn-outline-secondary d-lg-none" id="sidebarToggle"><i class="bi bi-list"></i></button>
            <h5 class="page-heading">Edit User</h5>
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
                                       value="<?= htmlspecialchars($user['nama']) ?>" required>
                            </div>
                            <div class="row g-3 mb-3">
                                <div class="col-md-6">
                                    <label class="form-label">Username <span class="text-danger">*</span></label>
                                    <input type="text" name="username" class="form-control"
                                           value="<?= htmlspecialchars($user['username']) ?>" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Level</label>
                                    <select name="level" class="form-select">
                                        <option value="user"  <?= $user['level'] === 'user'  ? 'selected':'' ?>>User</option>
                                        <option value="admin" <?= $user['level'] === 'admin' ? 'selected':'' ?>>Admin</option>
                                    </select>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Email <span class="text-danger">*</span></label>
                                <input type="email" name="email" class="form-control"
                                       value="<?= htmlspecialchars($user['email']) ?>" required>
                            </div>
                            <div class="row g-3 mb-4">
                                <div class="col-md-6">
                                    <label class="form-label">Password Baru</label>
                                    <input type="password" name="password" class="form-control"
                                           placeholder="Kosongkan jika tidak diubah">
                                    <div class="form-text">Isi hanya jika ingin mengganti password.</div>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Konfirmasi Password</label>
                                    <input type="password" name="konfirm" class="form-control">
                                </div>
                            </div>
                            <div class="d-flex gap-2">
                                <button type="submit" class="btn btn-accent">
                                    <i class="bi bi-save me-2"></i>Update User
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
