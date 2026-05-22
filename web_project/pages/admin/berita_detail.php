<?php
require_once '../../includes/functions.php';
require_once '../../config/database.php';
requireLogin();

$conn = getConnection();
$id   = (int)($_GET['id'] ?? 0);

$stmt = $conn->prepare(
    "SELECT b.*, u.nama AS penulis, k.nama AS kategori
     FROM berita b
     LEFT JOIN users u ON b.id_penulis = u.id
     LEFT JOIN kategori k ON b.id_kategori = k.id
     WHERE b.id = ?"
);
$stmt->bind_param("i", $id);
$stmt->execute();
$berita = $stmt->get_result()->fetch_assoc();
$stmt->close();
$conn->close();

if (!$berita) {
    setFlash('error', 'Berita tidak ditemukan.');
    $back = isAdmin() ? 'berita_list.php' : '../user/berita_list.php';
    header("Location: $back"); exit;
}

$pageTitle = htmlspecialchars($berita['judul']);
include '../../includes/header.php';
?>

<?php if (isAdmin()): ?>
    <?php include '../../includes/sidebar_admin.php'; ?>
<?php else: ?>
    <?php include '../../includes/sidebar_user.php'; ?>
<?php endif; ?>

<div class="main-content">
    <div class="top-header">
        <div class="d-flex align-items-center gap-3">
            <button class="btn btn-sm btn-outline-secondary d-lg-none" id="sidebarToggle"><i class="bi bi-list"></i></button>
            <h5 class="page-heading">Detail Berita</h5>
        </div>
        <?php if (isAdmin()): ?>
            <div class="d-flex gap-2">
                <a href="berita_edit.php?id=<?= $berita['id'] ?>" class="btn btn-warning btn-sm">
                    <i class="bi bi-pencil me-1"></i>Edit
                </a>
                <a href="berita_list.php" class="btn btn-outline-secondary btn-sm">
                    <i class="bi bi-arrow-left me-1"></i>Kembali
                </a>
            </div>
        <?php else: ?>
            <a href="../user/berita_list.php" class="btn btn-outline-secondary btn-sm">
                <i class="bi bi-arrow-left me-1"></i>Kembali
            </a>
        <?php endif; ?>
    </div>

    <div class="content-area">
        <div class="row justify-content-center">
            <div class="col-lg-9">
                <div class="card form-card">
                    <div class="card-body p-4 p-lg-5">
                        <!-- Meta -->
                        <div class="d-flex flex-wrap align-items-center gap-2 mb-3">
                            <span class="badge <?= $berita['status'] === 'publish' ? 'badge-publish' : 'badge-draft' ?> px-3 py-2">
                                <i class="bi bi-circle-fill me-1" style="font-size:.5rem"></i>
                                <?= ucfirst($berita['status']) ?>
                            </span>
                            <?php if ($berita['kategori']): ?>
                                <span class="badge bg-light text-dark px-3 py-2">
                                    <i class="bi bi-tag me-1"></i><?= htmlspecialchars($berita['kategori']) ?>
                                </span>
                            <?php endif; ?>
                        </div>

                        <!-- Judul -->
                        <h1 style="font-family:'Playfair Display',serif;font-size:1.8rem;line-height:1.3;color:#1a1a2e" class="mb-3">
                            <?= htmlspecialchars($berita['judul']) ?>
                        </h1>

                        <!-- Info -->
                        <div class="d-flex flex-wrap gap-3 mb-4 pb-4" style="border-bottom:1px solid #f0f2f5">
                            <span style="font-size:.825rem;color:#888">
                                <i class="bi bi-person-circle me-1"></i>
                                <?= htmlspecialchars($berita['penulis'] ?? 'Anonim') ?>
                            </span>
                            <span style="font-size:.825rem;color:#888">
                                <i class="bi bi-calendar me-1"></i>
                                <?= formatTanggal($berita['created_at']) ?>
                            </span>
                            <?php if ($berita['updated_at'] !== $berita['created_at']): ?>
                                <span style="font-size:.825rem;color:#888">
                                    <i class="bi bi-pencil-square me-1"></i>
                                    Diperbarui <?= formatTanggal($berita['updated_at']) ?>
                                </span>
                            <?php endif; ?>
                        </div>

                        <!-- Isi -->
                        <div style="font-size:1rem;line-height:1.85;color:#333">
                            <?= nl2br(htmlspecialchars($berita['isi'])) ?>
                        </div>

                        <!-- Admin Actions -->
                        <?php if (isAdmin()): ?>
                            <hr class="my-4">
                            <div class="d-flex gap-2">
                                <a href="berita_edit.php?id=<?= $berita['id'] ?>" class="btn btn-warning">
                                    <i class="bi bi-pencil me-2"></i>Edit Berita
                                </a>
                                <a href="berita_list.php?delete=<?= $berita['id'] ?>"
                                   class="btn btn-outline-danger"
                                   onclick="return confirm('Yakin ingin menghapus berita ini?')">
                                    <i class="bi bi-trash me-2"></i>Hapus
                                </a>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php include '../../includes/footer.php'; ?>
