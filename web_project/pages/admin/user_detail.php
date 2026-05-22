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

// Jumlah berita user ini
$beritaCount = $conn->query("SELECT COUNT(*) c FROM berita WHERE id_penulis = $id")->fetch_assoc()['c'];
$recentBerita = $conn->query("SELECT * FROM berita WHERE id_penulis = $id ORDER BY created_at DESC LIMIT 5");
$conn->close();

$pageTitle = 'Detail User';
include '../../includes/header.php';
?>

<?php include '../../includes/sidebar_admin.php'; ?>

<div class="main-content">
    <div class="top-header">
        <div class="d-flex align-items-center gap-3">
            <button class="btn btn-sm btn-outline-secondary d-lg-none" id="sidebarToggle"><i class="bi bi-list"></i></button>
            <h5 class="page-heading">Detail User</h5>
        </div>
        <div class="d-flex gap-2">
            <a href="user_edit.php?id=<?= $user['id'] ?>" class="btn btn-warning btn-sm">
                <i class="bi bi-pencil me-1"></i>Edit
            </a>
            <a href="user_list.php" class="btn btn-outline-secondary btn-sm">
                <i class="bi bi-arrow-left me-1"></i>Kembali
            </a>
        </div>
    </div>

    <div class="content-area">
        <div class="row g-4">
            <div class="col-lg-4">
                <div class="card form-card text-center p-4">
                    <div class="mx-auto mb-3" style="width:80px;height:80px;border-radius:24px;
                         background:linear-gradient(135deg,var(--primary),var(--accent2));
                         display:flex;align-items:center;justify-content:center;
                         font-size:2rem;color:#fff;font-weight:700;font-family:'Playfair Display',serif">
                        <?= strtoupper(substr($user['nama'], 0, 1)) ?>
                    </div>
                    <h5 class="mb-1" style="font-family:'Playfair Display',serif"><?= htmlspecialchars($user['nama']) ?></h5>
                    <p class="text-muted mb-2">@<?= htmlspecialchars($user['username']) ?></p>
                    <span class="badge <?= $user['level'] === 'admin' ? 'badge-admin' : 'badge-user' ?> px-3 py-2 mb-3">
                        <?= ucfirst($user['level']) ?>
                    </span>
                    <hr>
                    <div class="text-start">
                        <small class="text-muted d-block mb-1">Email</small>
                        <p class="mb-2"><?= htmlspecialchars($user['email']) ?></p>
                        <small class="text-muted d-block mb-1">Bergabung</small>
                        <p class="mb-2"><?= formatTanggal($user['created_at']) ?></p>
                        <small class="text-muted d-block mb-1">Total Berita</small>
                        <p class="mb-0"><strong><?= $beritaCount ?></strong> berita</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-8">
                <div class="card table-card">
                    <div class="card-header">
                        <i class="bi bi-file-earmark-text me-2"></i>Berita Ditulis oleh <?= htmlspecialchars($user['nama']) ?>
                    </div>
                    <div class="table-responsive">
                        <table class="table mb-0">
                            <thead>
                                <tr><th>Judul</th><th>Status</th><th>Tanggal</th></tr>
                            </thead>
                            <tbody>
                            <?php while ($b = $recentBerita->fetch_assoc()): ?>
                                <tr>
                                    <td>
                                        <a href="berita_detail.php?id=<?= $b['id'] ?>" class="text-decoration-none text-dark">
                                            <?= htmlspecialchars(substr($b['judul'], 0, 50)) ?><?= strlen($b['judul']) > 50 ? '...' : '' ?>
                                        </a>
                                    </td>
                                    <td><span class="badge <?= $b['status'] === 'publish' ? 'badge-publish' : 'badge-draft' ?>"><?= ucfirst($b['status']) ?></span></td>
                                    <td style="font-size:.8rem"><?= formatTanggal($b['created_at']) ?></td>
                                </tr>
                            <?php endwhile; ?>
                            <?php if ($beritaCount === 0): ?>
                                <tr><td colspan="3" class="text-center text-muted py-3">Belum menulis berita.</td></tr>
                            <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php include '../../includes/footer.php'; ?>
