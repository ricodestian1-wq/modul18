<?php
// Tentukan halaman aktif
$currentPage = basename($_SERVER['PHP_SELF']);
$currentDir  = basename(dirname($_SERVER['PHP_SELF']));
?>
<!-- SIDEBAR -->
<nav class="sidebar d-flex flex-column" id="sidebar">
    <div class="sidebar-brand">
        <h4><i class="bi bi-newspaper me-2"></i>Portal<span>Berita</span></h4>
        <small style="color:rgba(255,255,255,.4);font-size:.7rem;">Sistem Manajemen Konten</small>
    </div>

    <div class="sidebar-user d-flex align-items-center gap-2 mt-2">
        <div class="avatar"><?= strtoupper(substr($_SESSION['nama'], 0, 1)) ?></div>
        <div class="user-info">
            <strong><?= htmlspecialchars($_SESSION['nama']) ?></strong>
            <small>
                <span class="badge-level"><?= strtoupper($_SESSION['level']) ?></span>
            </small>
        </div>
    </div>

    <div class="sidebar-nav flex-grow-1 overflow-auto">
        <div class="nav-section-title">Utama</div>
        <a href="../../pages/admin/dashboard.php"
           class="nav-link <?= ($currentPage === 'dashboard.php' && $currentDir === 'admin') ? 'active' : '' ?>">
            <i class="bi bi-speedometer2"></i> Dashboard
        </a>

        <div class="nav-section-title">Manajemen</div>
        <a href="../../pages/admin/berita_list.php"
           class="nav-link <?= (strpos($currentPage, 'berita') !== false) ? 'active' : '' ?>">
            <i class="bi bi-file-earmark-text"></i> Berita
        </a>
        <a href="../../pages/admin/user_list.php"
           class="nav-link <?= (strpos($currentPage, 'user') !== false) ? 'active' : '' ?>">
            <i class="bi bi-people"></i> Users
        </a>
        <a href="../../pages/admin/kategori_list.php"
           class="nav-link <?= (strpos($currentPage, 'kategori') !== false) ? 'active' : '' ?>">
            <i class="bi bi-tags"></i> Kategori
        </a>

        <div class="nav-section-title">Akun</div>
        <a href="../../logout.php" class="nav-link text-danger">
            <i class="bi bi-box-arrow-left"></i> Logout
        </a>
    </div>

    <div class="p-3" style="border-top:1px solid rgba(255,255,255,.08)">
        <small style="color:rgba(255,255,255,.3);font-size:.65rem;">
            &copy; <?= date('Y') ?> PortalBerita v1.0
        </small>
    </div>
</nav>
