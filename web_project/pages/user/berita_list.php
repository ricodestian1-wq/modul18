<?php
require_once '../../includes/functions.php';
require_once '../../config/database.php';
requireLogin();

$conn   = getConnection();
$search = clean($_GET['search'] ?? '');
$kat_id = (int)($_GET['kat'] ?? 0);

$where = "WHERE b.status = 'publish'";
if ($search) $where .= " AND b.judul LIKE '%$search%'";
if ($kat_id) $where .= " AND b.id_kategori = $kat_id";

$beritaList = $conn->query(
    "SELECT b.*, u.nama AS penulis, k.nama AS kategori
     FROM berita b
     LEFT JOIN users u ON b.id_penulis = u.id
     LEFT JOIN kategori k ON b.id_kategori = k.id
     $where
     ORDER BY b.created_at DESC"
);
$kategori = $conn->query("SELECT * FROM kategori ORDER BY nama");
$conn->close();

$pageTitle = 'Semua Berita';
include '../../includes/header.php';
?>

<?php include '../../includes/sidebar_user.php'; ?>

<div class="main-content">
    <div class="top-header">
        <div class="d-flex align-items-center gap-3">
            <button class="btn btn-sm btn-outline-secondary d-lg-none" id="sidebarToggle"><i class="bi bi-list"></i></button>
            <h5 class="page-heading">Semua Berita</h5>
        </div>
    </div>

    <div class="content-area">
        <!-- Filter -->
        <form method="GET" class="mb-4 d-flex flex-wrap gap-2">
            <input type="text" name="search" class="form-control" placeholder="Cari judul berita..."
                   value="<?= htmlspecialchars($search) ?>" style="max-width:240px">
            <select name="kat" class="form-select" style="max-width:180px">
                <option value="">Semua Kategori</option>
                <?php while ($k = $kategori->fetch_assoc()): ?>
                    <option value="<?= $k['id'] ?>" <?= $kat_id == $k['id'] ? 'selected':'' ?>>
                        <?= htmlspecialchars($k['nama']) ?>
                    </option>
                <?php endwhile; ?>
            </select>
            <button type="submit" class="btn btn-accent"><i class="bi bi-search me-1"></i>Cari</button>
            <?php if ($search || $kat_id): ?>
                <a href="berita_list.php" class="btn btn-outline-danger"><i class="bi bi-x me-1"></i>Reset</a>
            <?php endif; ?>
        </form>

        <!-- Daftar Berita -->
        <div class="row g-3">
            <?php $found = false; while ($b = $beritaList->fetch_assoc()): $found = true; ?>
                <div class="col-md-6 col-lg-4">
                    <div class="card form-card h-100">
                        <div class="card-body p-4 d-flex flex-column">
                            <?php if ($b['kategori']): ?>
                                <span class="badge bg-light text-dark mb-2 align-self-start"><?= htmlspecialchars($b['kategori']) ?></span>
                            <?php endif; ?>
                            <h6 class="mb-2 flex-grow-1" style="font-family:'Playfair Display',serif;line-height:1.4">
                                <?= htmlspecialchars(substr($b['judul'], 0, 70)) ?><?= strlen($b['judul']) > 70 ? '...' : '' ?>
                            </h6>
                            <p class="text-muted mb-3" style="font-size:.8rem;line-height:1.6">
                                <?= htmlspecialchars(substr(strip_tags($b['isi']), 0, 100)) ?>...
                            </p>
                            <div class="d-flex align-items-center justify-content-between mt-auto">
                                <small class="text-muted" style="font-size:.7rem">
                                    <i class="bi bi-calendar me-1"></i><?= formatTanggal($b['created_at']) ?>
                                </small>
                                <a href="berita_detail.php?id=<?= $b['id'] ?>" class="btn btn-sm btn-accent">
                                    Baca <i class="bi bi-arrow-right"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
            <?php if (!$found): ?>
                <div class="col-12 text-center py-5">
                    <i class="bi bi-inbox fs-1 text-muted d-block mb-2"></i>
                    <p class="text-muted">Tidak ada berita yang ditemukan.</p>
                    <a href="berita_list.php" class="btn btn-outline-secondary">Tampilkan Semua</a>
                </div>
            <?php endif; ?>
        </div>
    </div>
    <?php include '../../includes/footer.php'; ?>
