<?php
require_once '../../includes/functions.php';
require_once '../../config/database.php';
requireAdmin();

$conn = getConnection();
$id   = (int)($_GET['id'] ?? 0);

// Ambil data berita
$stmt = $conn->prepare("SELECT * FROM berita WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$berita = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$berita) {
    setFlash('error', 'Berita tidak ditemukan.');
    header("Location: berita_list.php");
    exit;
}

$kategori = $conn->query("SELECT * FROM kategori ORDER BY nama");
$errors   = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $judul  = clean($_POST['judul']  ?? '');
    $isi    = trim($_POST['isi']     ?? '');
    $id_kat = (int)($_POST['id_kategori'] ?? 0);
    $status = in_array($_POST['status'] ?? '', ['draft','publish']) ? $_POST['status'] : 'draft';

    if (empty($judul)) $errors[] = 'Judul tidak boleh kosong.';
    if (empty($isi))   $errors[] = 'Isi berita tidak boleh kosong.';

    if (!$errors) {
        $id_kat_val = $id_kat ?: null;
        $stmt = $conn->prepare(
            "UPDATE berita SET judul=?, isi=?, id_kategori=?, status=?, updated_at=NOW() WHERE id=?"
        );
        $stmt->bind_param("ssisi", $judul, $isi, $id_kat_val, $status, $id);
        if ($stmt->execute()) {
            setFlash('success', 'Berita berhasil diperbarui!');
            header("Location: berita_list.php");
            exit;
        } else {
            $errors[] = 'Gagal memperbarui berita.';
        }
        $stmt->close();
    }

    // Update lokal untuk repopulate form
    $berita['judul']       = $_POST['judul'];
    $berita['isi']         = $_POST['isi'];
    $berita['id_kategori'] = $_POST['id_kategori'];
    $berita['status']      = $_POST['status'];
}
$conn->close();

$pageTitle = 'Edit Berita';
include '../../includes/header.php';
?>

<?php include '../../includes/sidebar_admin.php'; ?>

<div class="main-content">
    <div class="top-header">
        <div class="d-flex align-items-center gap-3">
            <button class="btn btn-sm btn-outline-secondary d-lg-none" id="sidebarToggle"><i class="bi bi-list"></i></button>
            <h5 class="page-heading">Edit Berita</h5>
        </div>
        <a href="berita_list.php" class="btn btn-outline-secondary btn-sm">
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

        <div class="card form-card">
            <div class="card-body p-4">
                <form method="POST" action="">
                    <div class="mb-3">
                        <label class="form-label">Judul Berita <span class="text-danger">*</span></label>
                        <input type="text" name="judul" class="form-control"
                               value="<?= htmlspecialchars($berita['judul']) ?>" required>
                    </div>
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Kategori</label>
                            <select name="id_kategori" class="form-select">
                                <option value="">— Pilih Kategori —</option>
                                <?php while ($kat = $kategori->fetch_assoc()): ?>
                                    <option value="<?= $kat['id'] ?>"
                                        <?= $berita['id_kategori'] == $kat['id'] ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($kat['nama']) ?>
                                    </option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Status</label>
                            <select name="status" class="form-select">
                                <option value="draft"   <?= $berita['status'] === 'draft'   ? 'selected' : '' ?>>Draft</option>
                                <option value="publish" <?= $berita['status'] === 'publish' ? 'selected' : '' ?>>Publish</option>
                            </select>
                        </div>
                    </div>
                    <div class="mb-4">
                        <label class="form-label">Isi Berita <span class="text-danger">*</span></label>
                        <textarea name="isi" class="form-control" rows="12" required><?= htmlspecialchars($berita['isi']) ?></textarea>
                    </div>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-accent">
                            <i class="bi bi-save me-2"></i>Update Berita
                        </button>
                        <a href="berita_list.php" class="btn btn-outline-secondary">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <?php include '../../includes/footer.php'; ?>
