<?php
require_once '../../includes/functions.php';
require_once '../../config/database.php';
requireAdmin();

$conn      = getConnection();
$kategori  = $conn->query("SELECT * FROM kategori ORDER BY nama");
$errors    = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $judul   = clean($_POST['judul']   ?? '');
    $isi     = trim($_POST['isi']      ?? '');
    $id_kat  = (int)($_POST['id_kategori'] ?? 0);
    $status  = in_array($_POST['status'] ?? '', ['draft','publish']) ? $_POST['status'] : 'draft';

    if (empty($judul)) $errors[] = 'Judul tidak boleh kosong.';
    if (empty($isi))   $errors[] = 'Isi berita tidak boleh kosong.';

    if (!$errors) {
        $slug = generateSlug($judul);
        // Pastikan slug unik
        $chk = $conn->prepare("SELECT id FROM berita WHERE slug = ?");
        $chk->bind_param("s", $slug);
        $chk->execute();
        if ($chk->get_result()->num_rows > 0) $slug .= '-' . time();
        $chk->close();

        $id_penulis = $_SESSION['user_id'];
        $id_kat_val = $id_kat ?: null;
        $stmt = $conn->prepare(
            "INSERT INTO berita (judul, slug, isi, id_kategori, id_penulis, status)
             VALUES (?, ?, ?, ?, ?, ?)"
        );
        $stmt->bind_param("sssiss", $judul, $slug, $isi, $id_kat_val, $id_penulis, $status);

        if ($stmt->execute()) {
            setFlash('success', 'Berita berhasil ditambahkan!');
            header("Location: berita_list.php");
            exit;
        } else {
            $errors[] = 'Gagal menyimpan berita. Coba lagi.';
        }
        $stmt->close();
    }
}
$conn->close();

$pageTitle = 'Tambah Berita';
include '../../includes/header.php';
?>

<?php include '../../includes/sidebar_admin.php'; ?>

<div class="main-content">
    <div class="top-header">
        <div class="d-flex align-items-center gap-3">
            <button class="btn btn-sm btn-outline-secondary d-lg-none" id="sidebarToggle"><i class="bi bi-list"></i></button>
            <h5 class="page-heading">Tambah Berita</h5>
        </div>
        <a href="berita_list.php" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-arrow-left me-1"></i>Kembali
        </a>
    </div>

    <div class="content-area">
        <?php if ($errors): ?>
            <div class="alert alert-danger mb-3">
                <ul class="mb-0 ps-3">
                    <?php foreach ($errors as $e): ?>
                        <li><?= htmlspecialchars($e) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <div class="card form-card">
            <div class="card-body p-4">
                <form method="POST" action="">
                    <div class="mb-3">
                        <label class="form-label">Judul Berita <span class="text-danger">*</span></label>
                        <input type="text" name="judul" class="form-control"
                               placeholder="Masukkan judul berita"
                               value="<?= htmlspecialchars($_POST['judul'] ?? '') ?>" required>
                    </div>
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Kategori</label>
                            <select name="id_kategori" class="form-select">
                                <option value="">— Pilih Kategori —</option>
                                <?php while ($kat = $kategori->fetch_assoc()): ?>
                                    <option value="<?= $kat['id'] ?>"
                                        <?= (($_POST['id_kategori'] ?? '') == $kat['id']) ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($kat['nama']) ?>
                                    </option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Status</label>
                            <select name="status" class="form-select">
                                <option value="draft"   <?= (($_POST['status'] ?? 'draft') === 'draft')   ? 'selected' : '' ?>>Draft</option>
                                <option value="publish" <?= (($_POST['status'] ?? '') === 'publish') ? 'selected' : '' ?>>Publish</option>
                            </select>
                        </div>
                    </div>
                    <div class="mb-4">
                        <label class="form-label">Isi Berita <span class="text-danger">*</span></label>
                        <textarea name="isi" class="form-control" rows="12"
                                  placeholder="Tulis isi berita di sini..."
                                  required><?= htmlspecialchars($_POST['isi'] ?? '') ?></textarea>
                    </div>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-accent">
                            <i class="bi bi-save me-2"></i>Simpan Berita
                        </button>
                        <a href="berita_list.php" class="btn btn-outline-secondary">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <?php include '../../includes/footer.php'; ?>
