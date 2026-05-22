<?php
require_once '../../includes/functions.php';
require_once '../../config/database.php';
requireAdmin();

$conn = getConnection();

// Hapus user
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    if ($id === (int)$_SESSION['user_id']) {
        setFlash('error', 'Tidak dapat menghapus akun yang sedang aktif.');
    } else {
        $stmt = $conn->prepare("DELETE FROM users WHERE id = ?");
        $stmt->bind_param("i", $id);
        if ($stmt->execute()) setFlash('success', 'User berhasil dihapus.');
        else                   setFlash('error', 'Gagal menghapus user.');
        $stmt->close();
    }
    header("Location: user_list.php"); exit;
}

$search = clean($_GET['search'] ?? '');
$where  = $search ? "WHERE nama LIKE '%$search%' OR username LIKE '%$search%' OR email LIKE '%$search%'" : '';
$users  = $conn->query("SELECT * FROM users $where ORDER BY created_at DESC");
$conn->close();

$flash     = getFlash();
$pageTitle = 'Kelola Users';
include '../../includes/header.php';
?>

<?php include '../../includes/sidebar_admin.php'; ?>

<div class="main-content">
    <div class="top-header">
        <div class="d-flex align-items-center gap-3">
            <button class="btn btn-sm btn-outline-secondary d-lg-none" id="sidebarToggle"><i class="bi bi-list"></i></button>
            <h5 class="page-heading">Kelola Users</h5>
        </div>
        <a href="user_add.php" class="btn btn-accent btn-sm">
            <i class="bi bi-person-plus me-1"></i>Tambah User
        </a>
    </div>

    <div class="content-area">
        <?php if ($flash): ?>
            <div class="alert alert-<?= $flash['type'] === 'success' ? 'success' : 'danger' ?> d-flex align-items-center gap-2 mb-3">
                <i class="bi bi-<?= $flash['type'] === 'success' ? 'check-circle' : 'exclamation-circle' ?>-fill"></i>
                <?= htmlspecialchars($flash['message']) ?>
            </div>
        <?php endif; ?>

        <form method="GET" class="mb-3 d-flex gap-2">
            <input type="text" name="search" class="form-control" placeholder="Cari nama, username, email..."
                   value="<?= htmlspecialchars($search) ?>" style="max-width:300px">
            <button type="submit" class="btn btn-outline-secondary"><i class="bi bi-search"></i></button>
            <?php if ($search): ?>
                <a href="user_list.php" class="btn btn-outline-danger"><i class="bi bi-x"></i></a>
            <?php endif; ?>
        </form>

        <div class="card table-card">
            <div class="card-header"><i class="bi bi-people me-2"></i>Daftar User</div>
            <div class="table-responsive">
                <table class="table mb-0">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Nama</th>
                            <th>Username</th>
                            <th>Email</th>
                            <th>Level</th>
                            <th>Bergabung</th>
                            <th width="160">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php $no = 1; while ($u = $users->fetch_assoc()): ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <div style="width:32px;height:32px;border-radius:50%;background:var(--accent);
                                                display:flex;align-items:center;justify-content:center;
                                                color:#fff;font-weight:700;font-size:.75rem;flex-shrink:0">
                                        <?= strtoupper(substr($u['nama'], 0, 1)) ?>
                                    </div>
                                    <?= htmlspecialchars($u['nama']) ?>
                                    <?php if ($u['id'] == $_SESSION['user_id']): ?>
                                        <span class="badge bg-success" style="font-size:.6rem">Anda</span>
                                    <?php endif; ?>
                                </div>
                            </td>
                            <td><code><?= htmlspecialchars($u['username']) ?></code></td>
                            <td><?= htmlspecialchars($u['email']) ?></td>
                            <td>
                                <span class="badge <?= $u['level'] === 'admin' ? 'badge-admin' : 'badge-user' ?>">
                                    <?= ucfirst($u['level']) ?>
                                </span>
                            </td>
                            <td style="font-size:.8rem"><?= formatTanggal($u['created_at']) ?></td>
                            <td>
                                <a href="user_detail.php?id=<?= $u['id'] ?>" class="btn btn-sm btn-outline-info" title="Detail">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <a href="user_edit.php?id=<?= $u['id'] ?>" class="btn btn-sm btn-outline-warning" title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <?php if ($u['id'] != $_SESSION['user_id']): ?>
                                    <a href="user_list.php?delete=<?= $u['id'] ?>"
                                       class="btn btn-sm btn-outline-danger" title="Hapus"
                                       onclick="return confirm('Yakin ingin menghapus user <?= htmlspecialchars($u['username']) ?>?')">
                                        <i class="bi bi-trash"></i>
                                    </a>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <?php include '../../includes/footer.php'; ?>
