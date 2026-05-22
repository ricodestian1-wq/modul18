<?php
require_once '../../includes/functions.php';
require_once '../../config/database.php';
requireAdmin();

$conn   = getConnection();
$errors = [];

// Hapus
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $id   = (int)$_GET['delete'];
    $stmt = $conn->prepare("DELETE FROM kategori WHERE id = ?");
    $stmt->bind_param("i", $id);
    if ($stmt->execute()) setFlash('success', 'Kategori berhasil dihapus.');
    else                   setFlash('error', 'Gagal. Mungkin masih ada berita di kategori ini.');
    $stmt->close();
    header("Location: kategori_list.php"); exit;
}

// Edit — ambil data untuk form
$editData = null;
if (isset($_GET['edit']) && is_numeric($_GET['edit'])) {
    $id   = (int)$_GET['edit'];
    $stmt = $conn->prepare("SELECT * FROM kategori WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $editData = $stmt->get_result()->fetch_assoc();
    $stmt->close();
}

// POST: tambah atau update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = clean($_POST['nama'] ?? '');
    $mode = $_POST['mode'] ?? 'add';
    $eId  = (int)($_POST['edit_id'] ?? 0);

    if (empty($nama)) $errors[] = 'Nama kategori tidak boleh kosong.';

    if (!$errors) {
        $slug = generateSlug($nama);
        if ($mode === 'edit' && $eId > 0) {
            $stmt = $conn->prepare("UPDATE kategori SET nama=?, slug=? WHERE id=?");
            $stmt->bind_param("ssi", $nama, $slug, $eId);
            $ok = $stmt->execute();
            $stmt->close();
            setFlash($ok ? 'success' : 'error', $ok ? 'Kategori diperbarui!' : 'Gagal update.');
        } else {
            $stmt = $conn->prepare("INSERT INTO kategori (nama, slug) VALUES (?,?)");
            $stmt->bind_param("ss", $nama, $slug);
            $ok = $stmt->execute();
            $stmt->close();
            setFlash($ok ? 'success' : 'error', $ok ? 'Kategori ditambahkan!' : 'Gagal tambah (mungkin duplikat).');
        }
        header("Location: kategori_list.php"); exit;
    }
}

$kategoriList = $conn->query(
    "SELECT k.*, COUNT(b.id) AS jumlah_berita
     FROM kategori k
     LEFT JOIN berita b ON k.id = b.id_kategori
     GROUP BY k.id ORDER BY k.nama"
);
$conn->close();

$flash     = getFlash();
$pageTitle = 'Kelola Kategori';
include '../../includes/header.php';
?>

<?php include '../../includes/sidebar_admin.php'; ?>

<div class="main-content">
    <div class="top-header">
        <div class="d-flex align-items-center gap-3">
            <button class="btn btn-sm btn-outline-secondary d-lg-none" id="sidebarToggle"><i class="bi bi-list"></i></button>
            <h5 class="page-heading">Kelola Kategori</h5>
        </div>
    </div>

    <div class="content-area">
        <?php if ($flash): ?>
            <div class="alert alert-<?= $flash['type'] === 'success' ? 'success' : 'danger' ?> d-flex align-items-center gap-2 mb-3">
                <i class="bi bi-<?= $flash['type'] === 'success' ? 'check-circle' : 'exclamation-circle' ?>-fill"></i>
                <?= htmlspecialchars($flash['message']) ?>
            </div>
        <?php endif; ?>

        <div class="row g-4">
            <!-- Form Tambah/Edit -->
            <div class="col-lg-4">
                <div class="card form-card">
                    <div class="card-body p-4">
                        <h6 class="fw-bold mb-3" style="font-family:'Playfair Display',serif">
                            <i class="bi bi-<?= $editData ? 'pencil' : 'plus-circle' ?> me-2"></i>
                            <?= $editData ? 'Edit Kategori' : 'Tambah Kategori' ?>
                        </h6>
                        <?php if ($errors): ?>
                            <div class="alert alert-danger py-2 small"><?= implode('<br>', array_map('htmlspecialchars', $errors)) ?></div>
                        <?php endif; ?>
                        <form method="POST" action="">
                            <input type="hidden" name="mode" value="<?= $editData ? 'edit' : 'add' ?>">
                            <?php if ($editData): ?>
                                <input type="hidden" name="edit_id" value="<?= $editData['id'] ?>">
                            <?php endif; ?>
                            <div class="mb-3">
                                <label class="form-label">Nama Kategori <span class="text-danger">*</span></label>
                                <input type="text" name="nama" class="form-control"
                                       value="<?= htmlspecialchars($editData['nama'] ?? ($_POST['nama'] ?? '')) ?>"
                                       placeholder="Contoh: Teknologi" required>
                            </div>
                            <div class="d-flex gap-2">
                                <button type="submit" class="btn btn-accent">
                                    <i class="bi bi-save me-1"></i><?= $editData ? 'Update' : 'Simpan' ?>
                                </button>
                                <?php if ($editData): ?>
                                    <a href="kategori_list.php" class="btn btn-outline-secondary">Batal</a>
                                <?php endif; ?>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Daftar Kategori -->
            <div class="col-lg-8">
                <div class="card table-card">
                    <div class="card-header"><i class="bi bi-tags me-2"></i>Daftar Kategori</div>
                    <div class="table-responsive">
                        <table class="table mb-0">
                            <thead>
                                <tr><th>#</th><th>Nama</th><th>Slug</th><th>Berita</th><th>Aksi</th></tr>
                            </thead>
                            <tbody>
                            <?php $no = 1; while ($k = $kategoriList->fetch_assoc()): ?>
                                <tr>
                                    <td><?= $no++ ?></td>
                                    <td><strong><?= htmlspecialchars($k['nama']) ?></strong></td>
                                    <td><code style="font-size:.75rem"><?= htmlspecialchars($k['slug']) ?></code></td>
                                    <td><span class="badge bg-light text-dark"><?= $k['jumlah_berita'] ?></span></td>
                                    <td>
                                        <a href="kategori_list.php?edit=<?= $k['id'] ?>" class="btn btn-sm btn-outline-warning">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <a href="kategori_list.php?delete=<?= $k['id'] ?>"
                                           class="btn btn-sm btn-outline-danger"
                                           onclick="return confirm('Yakin hapus kategori ini?')">
                                            <i class="bi bi-trash"></i>
                                        </a>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php include '../../includes/footer.php'; ?>
