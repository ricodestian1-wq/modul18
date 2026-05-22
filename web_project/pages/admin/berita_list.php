<?php
require_once '../../includes/functions.php';
require_once '../../config/database.php';
requireAdmin();

$conn = getConnection();

// Hapus berita
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $id   = (int)$_GET['delete'];
    $stmt = $conn->prepare("DELETE FROM berita WHERE id = ?");
    $stmt->bind_param("i", $id);
    if ($stmt->execute()) setFlash('success', 'Berita berhasil dihapus.');
    else                   setFlash('error', 'Gagal menghapus berita.');
    $stmt->close();
    header("Location: berita_list.php");
    exit;
}

// Ambil data
$search = clean($_GET['search'] ?? '');
$where  = $search ? "WHERE b.judul LIKE '%$search%'" : '';
$beritaList = $conn->query(
    "SELECT b.*, u.nama AS penulis, k.nama AS kategori
     FROM berita b
     LEFT JOIN users u ON b.id_penulis = u.id
     LEFT JOIN kategori k ON b.id_kategori = k.id
     $where
     ORDER BY b.created_at DESC"
);
$conn->close();

$flash     = getFlash();
$pageTitle = 'Kelola Berita';
include '../../includes/header.php';
?>

<?php include '../../includes/sidebar_admin.php'; ?>

<div class="main-content">
    <div class="top-header">
        <div class="d-flex align-items-center gap-3">
            <button class="btn btn-sm btn-outline-secondary d-lg-none" id="sidebarToggle"><i class="bi bi-list"></i></button>
            <h5 class="page-heading">Kelola Berita</h5>
        </div>
        <a href="berita_add.php" class="btn btn-accent btn-sm">
            <i class="bi bi-plus-circle me-1"></i>Tambah Berita
        </a>
    </div>

    <div class="content-area">
        <?php if ($flash): ?>
            <div class="alert alert-<?= $flash['type'] === 'success' ? 'success' : 'danger' ?> d-flex align-items-center gap-2 mb-3">
                <i class="bi bi-<?= $flash['type'] === 'success' ? 'check-circle' : 'exclamation-circle' ?>-fill"></i>
                <?= htmlspecialchars($flash['message']) ?>
            </div>
        <?php endif; ?>

        <!-- Search -->
        <form method="GET" class="mb-3 d-flex gap-2">
            <input type="text" name="search" class="form-control" placeholder="Cari judul berita..."
                   value="<?= htmlspecialchars($search) ?>" style="max-width:300px">
            <button type="submit" class="btn btn-outline-secondary"><i class="bi bi-search"></i></button>
            <?php if ($search): ?>
                <a href="berita_list.php" class="btn btn-outline-danger"><i class="bi bi-x"></i></a>
            <?php endif; ?>
        </form>

        <div class="card table-card">
            <div class="card-header">
                <i class="bi bi-file-earmark-text me-2"></i>Daftar Berita
                <?php if ($search): ?>
                    <small class="text-muted ms-2">— Hasil pencarian: "<?= htmlspecialchars($search) ?>"</small>
                <?php endif; ?>
            </div>
            <div class="table-responsive">
                <table class="table mb-0">
                    <thead>
                        <tr>
                            <th width="40">#</th>
                            <th>Judul</th>
                            <th>Kategori</th>
                            <th>Penulis</th>
                            <th>Status</th>
                            <th>Tanggal</th>
                            <th width="160">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php $no = 1; while ($row = $beritaList->fetch_assoc()): ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td>
                                <strong><?= htmlspecialchars(substr($row['judul'], 0, 55)) ?><?= strlen($row['judul']) > 55 ? '...' : '' ?></strong>
                            </td>
                            <td><span class="badge bg-light text-dark"><?= htmlspecialchars($row['kategori'] ?? '-') ?></span></td>
                            <td><?= htmlspecialchars($row['penulis'] ?? '-') ?></td>
                            <td>
                                <span class="badge <?= $row['status'] === 'publish' ? 'badge-publish' : 'badge-draft' ?>">
                                    <?= ucfirst($row['status']) ?>
                                </span>
                            </td>
                            <td style="white-space:nowrap;font-size:.8rem"><?= formatTanggal($row['created_at']) ?></td>
                            <td>
                                <a href="berita_detail.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-outline-info" title="Detail">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <a href="berita_edit.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-outline-warning" title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <a href="berita_list.php?delete=<?= $row['id'] ?>"
                                   class="btn btn-sm btn-outline-danger"
                                   title="Hapus"
                                   onclick="return confirm('Yakin ingin menghapus berita ini?')">
                                    <i class="bi bi-trash"></i>
                                </a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                    <?php if ($beritaList->num_rows === 0): ?>
                        <tr><td colspan="7" class="text-center text-muted py-4">
                            <i class="bi bi-inbox fs-3 d-block mb-2"></i>Belum ada data berita.
                        </td></tr>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <?php include '../../includes/footer.php'; ?>
