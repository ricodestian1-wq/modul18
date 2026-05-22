<?php
require_once '../../includes/functions.php';
require_once '../../config/database.php';
requireAdmin();

$conn = getConnection();

// Statistik
$totalBerita   = $conn->query("SELECT COUNT(*) c FROM berita")->fetch_assoc()['c'];
$totalPublish  = $conn->query("SELECT COUNT(*) c FROM berita WHERE status='publish'")->fetch_assoc()['c'];
$totalUsers    = $conn->query("SELECT COUNT(*) c FROM users")->fetch_assoc()['c'];
$totalKategori = $conn->query("SELECT COUNT(*) c FROM kategori")->fetch_assoc()['c'];

// Berita terbaru
$recentBerita = $conn->query(
    "SELECT b.*, u.nama AS penulis, k.nama AS kategori
     FROM berita b
     LEFT JOIN users u ON b.id_penulis = u.id
     LEFT JOIN kategori k ON b.id_kategori = k.id
     ORDER BY b.created_at DESC LIMIT 5"
);

$conn->close();

$flash     = getFlash();
$pageTitle = 'Dashboard Admin';
include '../../includes/header.php';
?>

<?php include '../../includes/sidebar_admin.php'; ?>

<div class="main-content">
    <div class="top-header">
        <div class="d-flex align-items-center gap-3">
            <button class="btn btn-sm btn-outline-secondary d-lg-none" id="sidebarToggle">
                <i class="bi bi-list"></i>
            </button>
            <h5 class="page-heading">Dashboard Admin</h5>
        </div>
        <div class="d-flex align-items-center gap-2">
            <span class="badge bg-success">Online</span>
            <span style="font-size:.8rem;color:#888"><?= date('d M Y') ?></span>
        </div>
    </div>

    <div class="content-area">
        <?php if ($flash): ?>
            <div class="alert alert-<?= $flash['type'] === 'success' ? 'success' : 'danger' ?> d-flex align-items-center gap-2 mb-3">
                <i class="bi bi-<?= $flash['type'] === 'success' ? 'check-circle' : 'exclamation-circle' ?>-fill"></i>
                <?= htmlspecialchars($flash['message']) ?>
            </div>
        <?php endif; ?>

        <!-- Welcome Banner -->
        <div class="p-4 mb-4 rounded-3" style="background:linear-gradient(135deg,#1a1a2e,#0f3460);color:#fff;">
            <h4 class="mb-1" style="font-family:'Playfair Display',serif">
                Selamat Datang, <?= htmlspecialchars($_SESSION['nama']) ?>! 👋
            </h4>
            <p class="mb-0" style="opacity:.7;font-size:.875rem">
                Anda masuk sebagai <strong>Administrator</strong>. Kelola konten dan pengguna dari sini.
            </p>
        </div>

        <!-- Stat Cards -->
        <div class="row g-3 mb-4">
            <div class="col-6 col-lg-3">
                <div class="card stat-card h-100">
                    <div class="card-body d-flex align-items-center gap-3">
                        <div class="icon-box" style="background:#ede9fe">
                            <i class="bi bi-file-earmark-text" style="color:#7c3aed"></i>
                        </div>
                        <div>
                            <div class="fs-2 fw-bold lh-1"><?= $totalBerita ?></div>
                            <small class="text-muted">Total Berita</small>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="card stat-card h-100">
                    <div class="card-body d-flex align-items-center gap-3">
                        <div class="icon-box" style="background:#d1fae5">
                            <i class="bi bi-check-circle" style="color:#059669"></i>
                        </div>
                        <div>
                            <div class="fs-2 fw-bold lh-1"><?= $totalPublish ?></div>
                            <small class="text-muted">Dipublish</small>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="card stat-card h-100">
                    <div class="card-body d-flex align-items-center gap-3">
                        <div class="icon-box" style="background:#dbeafe">
                            <i class="bi bi-people" style="color:#2563eb"></i>
                        </div>
                        <div>
                            <div class="fs-2 fw-bold lh-1"><?= $totalUsers ?></div>
                            <small class="text-muted">Total User</small>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="card stat-card h-100">
                    <div class="card-body d-flex align-items-center gap-3">
                        <div class="icon-box" style="background:#fef3c7">
                            <i class="bi bi-tags" style="color:#d97706"></i>
                        </div>
                        <div>
                            <div class="fs-2 fw-bold lh-1"><?= $totalKategori ?></div>
                            <small class="text-muted">Kategori</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Actions + Recent News -->
        <div class="row g-3">
            <div class="col-lg-8">
                <div class="card table-card">
                    <div class="card-header d-flex align-items-center justify-content-between">
                        <span><i class="bi bi-clock-history me-2"></i>Berita Terbaru</span>
                        <a href="berita_list.php" class="btn btn-sm btn-accent">Lihat Semua</a>
                    </div>
                    <div class="table-responsive">
                        <table class="table mb-0">
                            <thead>
                                <tr>
                                    <th>Judul</th>
                                    <th>Kategori</th>
                                    <th>Status</th>
                                    <th>Tanggal</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while ($row = $recentBerita->fetch_assoc()): ?>
                                <tr>
                                    <td>
                                        <a href="berita_detail.php?id=<?= $row['id'] ?>"
                                           class="text-decoration-none fw-600 text-dark">
                                            <?= htmlspecialchars(substr($row['judul'], 0, 45)) ?>
                                            <?= strlen($row['judul']) > 45 ? '...' : '' ?>
                                        </a>
                                        <small class="d-block text-muted"><?= htmlspecialchars($row['penulis'] ?? '-') ?></small>
                                    </td>
                                    <td><span class="badge bg-light text-dark"><?= htmlspecialchars($row['kategori'] ?? '-') ?></span></td>
                                    <td>
                                        <span class="badge <?= $row['status'] === 'publish' ? 'badge-publish' : 'badge-draft' ?>">
                                            <?= ucfirst($row['status']) ?>
                                        </span>
                                    </td>
                                    <td style="white-space:nowrap"><?= formatTanggal($row['created_at']) ?></td>
                                </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="card form-card h-100">
                    <div class="card-body">
                        <h6 class="fw-bold mb-3" style="font-family:'Playfair Display',serif">
                            <i class="bi bi-lightning-charge me-2 text-warning"></i>Aksi Cepat
                        </h6>
                        <div class="d-grid gap-2">
                            <a href="berita_add.php" class="btn btn-accent">
                                <i class="bi bi-plus-circle me-2"></i>Tambah Berita
                            </a>
                            <a href="user_add.php" class="btn btn-outline-primary">
                                <i class="bi bi-person-plus me-2"></i>Tambah User
                            </a>
                            <a href="kategori_list.php" class="btn btn-outline-secondary">
                                <i class="bi bi-tags me-2"></i>Kelola Kategori
                            </a>
                            <a href="berita_list.php" class="btn btn-outline-secondary">
                                <i class="bi bi-list-ul me-2"></i>Semua Berita
                            </a>
                            <a href="user_list.php" class="btn btn-outline-secondary">
                                <i class="bi bi-people me-2"></i>Semua User
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php include '../../includes/footer.php'; ?>
