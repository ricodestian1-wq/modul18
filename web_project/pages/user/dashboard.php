<?php
require_once '../../includes/functions.php';
require_once '../../config/database.php';
requireLogin();

// Jika admin mencoba masuk halaman user, arahkan ke admin
if (isAdmin()) { header("Location: ../admin/dashboard.php"); exit; }

$conn = getConnection();
$totalBerita = $conn->query("SELECT COUNT(*) c FROM berita WHERE status='publish'")->fetch_assoc()['c'];
$totalKat    = $conn->query("SELECT COUNT(*) c FROM kategori")->fetch_assoc()['c'];

// Berita terbaru untuk user
$beritaTerbaru = $conn->query(
    "SELECT b.*, k.nama AS kategori
     FROM berita b
     LEFT JOIN kategori k ON b.id_kategori = k.id
     WHERE b.status = 'publish'
     ORDER BY b.created_at DESC LIMIT 6"
);
$conn->close();

$flash     = getFlash();
$pageTitle = 'Beranda';
include '../../includes/header.php';
?>

<?php include '../../includes/sidebar_user.php'; ?>

<div class="main-content">
    <div class="top-header">
        <div class="d-flex align-items-center gap-3">
            <button class="btn btn-sm btn-outline-secondary d-lg-none" id="sidebarToggle"><i class="bi bi-list"></i></button>
            <h5 class="page-heading">Beranda</h5>
        </div>
        <span style="font-size:.8rem;color:#888"><?= date('l, d M Y') ?></span>
    </div>

    <div class="content-area">
        <?php if ($flash): ?>
            <div class="alert alert-success d-flex align-items-center gap-2 mb-3">
                <i class="bi bi-check-circle-fill"></i>
                <?= htmlspecialchars($flash['message']) ?>
            </div>
        <?php endif; ?>

        <!-- Welcome -->
        <div class="p-4 mb-4 rounded-3" style="background:linear-gradient(135deg,#1a1a2e,#0f3460);color:#fff">
            <h4 class="mb-1" style="font-family:'Playfair Display',serif">
                Halo, <?= htmlspecialchars($_SESSION['nama']) ?>! 👋
            </h4>
            <p class="mb-0" style="opacity:.7;font-size:.875rem">
                Anda terdaftar sebagai <strong>User</strong>. Baca dan nikmati berita terkini kami.
            </p>
        </div>

        <!-- Stats -->
        <div class="row g-3 mb-4">
            <div class="col-6 col-md-4">
                <div class="card stat-card">
                    <div class="card-body d-flex align-items-center gap-3">
                        <div class="icon-box" style="background:#ede9fe">
                            <i class="bi bi-newspaper" style="color:#7c3aed"></i>
                        </div>
                        <div>
                            <div class="fs-2 fw-bold lh-1"><?= $totalBerita ?></div>
                            <small class="text-muted">Berita Tersedia</small>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-md-4">
                <div class="card stat-card">
                    <div class="card-body d-flex align-items-center gap-3">
                        <div class="icon-box" style="background:#fef3c7">
                            <i class="bi bi-tags" style="color:#d97706"></i>
                        </div>
                        <div>
                            <div class="fs-2 fw-bold lh-1"><?= $totalKat ?></div>
                            <small class="text-muted">Kategori</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Berita Terbaru -->
        <div class="card table-card mb-3">
            <div class="card-header d-flex align-items-center justify-content-between">
                <span><i class="bi bi-fire me-2 text-danger"></i>Berita Terbaru</span>
                <a href="berita_list.php" class="btn btn-sm btn-accent">Lihat Semua</a>
            </div>
            <div class="row g-0 p-3">
                <?php while ($b = $beritaTerbaru->fetch_assoc()): ?>
                    <div class="col-md-6 col-lg-4 p-2">
                        <div class="h-100 p-3 rounded-3 border" style="transition:.2s" onmouseover="this.style.background='#f8f9fc'" onmouseout="this.style.background=''">
                            <?php if ($b['kategori']): ?>
                                <span class="badge bg-light text-dark mb-2" style="font-size:.7rem"><?= htmlspecialchars($b['kategori']) ?></span>
                            <?php endif; ?>
                            <h6 class="mb-2" style="font-family:'Playfair Display',serif;line-height:1.4">
                                <a href="berita_detail.php?id=<?= $b['id'] ?>"
                                   class="text-decoration-none text-dark">
                                    <?= htmlspecialchars(substr($b['judul'], 0, 65)) ?><?= strlen($b['judul']) > 65 ? '...' : '' ?>
                                </a>
                            </h6>
                            <p class="text-muted mb-0" style="font-size:.775rem;line-height:1.5">
                                <?= htmlspecialchars(substr(strip_tags($b['isi']), 0, 80)) ?>...
                            </p>
                            <div class="mt-2 d-flex align-items-center justify-content-between">
                                <small class="text-muted" style="font-size:.7rem">
                                    <i class="bi bi-calendar me-1"></i><?= formatTanggal($b['created_at']) ?>
                                </small>
                                <a href="berita_detail.php?id=<?= $b['id'] ?>"
                                   class="btn btn-sm btn-outline-secondary py-0" style="font-size:.75rem">
                                    Baca
                                </a>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>
        </div>
    </div>
    <?php include '../../includes/footer.php'; ?>
