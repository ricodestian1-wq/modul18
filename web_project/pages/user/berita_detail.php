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
     WHERE b.id = ? AND b.status = 'publish'"
);
$stmt->bind_param("i", $id);
$stmt->execute();
$berita = $stmt->get_result()->fetch_assoc();
$stmt->close();

// Berita lain
$beritaLain = $conn->query(
    "SELECT id, judul, created_at FROM berita
     WHERE status='publish' AND id != $id
     ORDER BY created_at DESC LIMIT 4"
);
$conn->close();

if (!$berita) {
    setFlash('error', 'Berita tidak ditemukan.');
    header("Location: berita_list.php"); exit;
}

$pageTitle = htmlspecialchars($berita['judul']);
include '../../includes/header.php';
?>

<?php include '../../includes/sidebar_user.php'; ?>

<div class="main-content">
    <div class="top-header">
        <div class="d-flex align-items-center gap-3">
            <button class="btn btn-sm btn-outline-secondary d-lg-none" id="sidebarToggle"><i class="bi bi-list"></i></button>
            <h5 class="page-heading">Detail Berita</h5>
        </div>
        <a href="berita_list.php" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-arrow-left me-1"></i>Kembali
        </a>
    </div>

    <div class="content-area">
        <div class="row g-4">
            <div class="col-lg-8">
                <div class="card form-card">
                    <div class="card-body p-4 p-lg-5">
                        <div class="d-flex flex-wrap gap-2 mb-3">
                            <?php if ($berita['kategori']): ?>
                                <span class="badge bg-light text-dark px-3 py-2">
                                    <i class="bi bi-tag me-1"></i><?= htmlspecialchars($berita['kategori']) ?>
                                </span>
                            <?php endif; ?>
                        </div>
                        <h1 style="font-family:'Playfair Display',serif;font-size:1.75rem;line-height:1.3;color:#1a1a2e" class="mb-3">
                            <?= htmlspecialchars($berita['judul']) ?>
                        </h1>
                        <div class="d-flex flex-wrap gap-3 mb-4 pb-4" style="border-bottom:1px solid #f0f2f5">
                            <span style="font-size:.825rem;color:#888">
                                <i class="bi bi-person-circle me-1"></i><?= htmlspecialchars($berita['penulis'] ?? 'Anonim') ?>
                            </span>
                            <span style="font-size:.825rem;color:#888">
                                <i class="bi bi-calendar me-1"></i><?= formatTanggal($berita['created_at']) ?>
                            </span>
                        </div>
                        <div style="font-size:1rem;line-height:1.9;color:#333">
                            <?= nl2br(htmlspecialchars($berita['isi'])) ?>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Sidebar Berita Lain -->
            <div class="col-lg-4">
                <div class="card form-card">
                    <div class="card-body p-3">
                        <h6 class="fw-bold mb-3" style="font-family:'Playfair Display',serif">
                            <i class="bi bi-layout-text-sidebar me-2"></i>Berita Lainnya
                        </h6>
                        <?php while ($other = $beritaLain->fetch_assoc()): ?>
                            <a href="berita_detail.php?id=<?= $other['id'] ?>"
                               class="d-block text-decoration-none mb-3 p-2 rounded" style="transition:.2s"
                               onmouseover="this.style.background='#f8f9fc'" onmouseout="this.style.background=''">
                                <div class="fw-600 text-dark" style="font-size:.85rem;line-height:1.4">
                                    <?= htmlspecialchars(substr($other['judul'], 0, 60)) ?><?= strlen($other['judul']) > 60 ? '...' : '' ?>
                                </div>
                                <small class="text-muted"><?= formatTanggal($other['created_at']) ?></small>
                            </a>
                            <hr class="my-1">
                        <?php endwhile; ?>
                        <a href="berita_list.php" class="btn btn-accent w-100 mt-2">
                            Lihat Semua Berita
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php include '../../includes/footer.php'; ?>
