-- ============================================
-- Database Setup: db_portal_berita
-- Jalankan script ini di phpMyAdmin / MySQL
-- ============================================

CREATE DATABASE IF NOT EXISTS db_portal_berita
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE db_portal_berita;

-- ============================================
-- Tabel: users
-- ============================================
CREATE TABLE IF NOT EXISTS users (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    nama       VARCHAR(100)        NOT NULL,
    username   VARCHAR(50)         NOT NULL UNIQUE,
    password   VARCHAR(255)        NOT NULL,
    email      VARCHAR(100)        NOT NULL UNIQUE,
    level      ENUM('admin','user') NOT NULL DEFAULT 'user',
    foto       VARCHAR(255)        DEFAULT NULL,
    created_at TIMESTAMP           DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP           DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ============================================
-- Tabel: kategori
-- ============================================
CREATE TABLE IF NOT EXISTS kategori (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    nama       VARCHAR(100) NOT NULL,
    slug       VARCHAR(100) NOT NULL UNIQUE,
    created_at TIMESTAMP    DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ============================================
-- Tabel: berita
-- ============================================
CREATE TABLE IF NOT EXISTS berita (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    judul       VARCHAR(255) NOT NULL,
    slug        VARCHAR(255) NOT NULL UNIQUE,
    isi         TEXT         NOT NULL,
    gambar      VARCHAR(255) DEFAULT NULL,
    id_kategori INT          DEFAULT NULL,
    id_penulis  INT          DEFAULT NULL,
    status      ENUM('draft','publish') NOT NULL DEFAULT 'draft',
    created_at  TIMESTAMP    DEFAULT CURRENT_TIMESTAMP,
    updated_at  TIMESTAMP    DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (id_kategori) REFERENCES kategori(id) ON DELETE SET NULL,
    FOREIGN KEY (id_penulis)  REFERENCES users(id)    ON DELETE SET NULL
) ENGINE=InnoDB;

-- ============================================
-- Data Awal: Kategori
-- ============================================
INSERT INTO kategori (nama, slug) VALUES
  ('Teknologi',  'teknologi'),
  ('Olahraga',   'olahraga'),
  ('Politik',    'politik'),
  ('Hiburan',    'hiburan'),
  ('Pendidikan', 'pendidikan');

-- ============================================
-- Data Awal: Users
-- Password: admin123  → password_hash PHP
-- Password: user123   → password_hash PHP
-- ============================================
INSERT INTO users (nama, username, password, email, level) VALUES
  ('Administrator', 'admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin@portal.com', 'admin'),
  ('Budi Santoso',  'user1', '$2y$10$TKh8H1.PFbuSpgzjSSvlDO.N/s8y4IimjVn5JvUWaE3XVpGTLJRNG', 'budi@portal.com',  'user');
-- admin password: password  |  user password: password
-- Untuk generate hash baru gunakan: password_hash('passwordmu', PASSWORD_BCRYPT)

-- ============================================
-- Data Awal: Berita
-- ============================================
INSERT INTO berita (judul, slug, isi, id_kategori, id_penulis, status) VALUES
  (
    'Perkembangan Kecerdasan Buatan di Era Modern',
    'perkembangan-kecerdasan-buatan-era-modern',
    'Kecerdasan buatan (AI) telah berkembang dengan pesat dalam beberapa tahun terakhir. Teknologi ini kini digunakan di berbagai sektor seperti kesehatan, pendidikan, dan bisnis. Para ahli memprediksi bahwa AI akan terus mengubah cara kita bekerja dan berinteraksi sehari-hari.\n\nBeberapa perusahaan teknologi besar seperti Google, Microsoft, dan Meta terus berinvestasi besar-besaran dalam pengembangan AI. Inovasi terbaru mencakup model bahasa besar (LLM) yang mampu menghasilkan teks, gambar, dan bahkan kode pemrograman.\n\nNamun, perkembangan AI juga menimbulkan berbagai kekhawatiran terkait privasi data, keamanan siber, dan dampaknya terhadap lapangan pekerjaan. Para pemangku kepentingan terus berdiskusi untuk merumuskan regulasi yang tepat.',
    1, 1, 'publish'
  ),
  (
    'Tim Nasional Indonesia Lolos ke Semifinal',
    'tim-nasional-indonesia-lolos-semifinal',
    'Tim Nasional sepak bola Indonesia berhasil melaju ke babak semifinal setelah mengalahkan Thailand dengan skor 3-1 pada pertandingan yang berlangsung kemarin malam di Stadion Gelora Bung Karno, Jakarta.\n\nGol-gol Indonesia dicetak oleh Egy Maulana Vikri pada menit ke-23, Witan Sulaeman pada menit ke-56, dan Marselino Ferdinan pada menit ke-78. Sementara Thailand membalas melalui tendangan bebas Teerasil Dangda pada menit ke-65.\n\nPelatih timnas, Shin Tae-yong, mengungkapkan kebanggaannya atas performa anak asuhnya. Di babak semifinal, Indonesia akan menghadapi Vietnam yang juga menampilkan permainan impresif sepanjang turnamen.',
    2, 1, 'publish'
  ),
  (
    'Kebijakan Baru Pendidikan Nasional 2025',
    'kebijakan-baru-pendidikan-nasional-2025',
    'Kementerian Pendidikan dan Kebudayaan resmi meluncurkan kebijakan baru untuk tahun ajaran 2025/2026. Kebijakan ini mencakup perubahan kurikulum, sistem evaluasi siswa, dan program beasiswa yang diperluas.\n\nSalah satu perubahan paling signifikan adalah pengenalan mata pelajaran kecakapan digital yang wajib diajarkan mulai dari tingkat sekolah dasar. Selain itu, sistem penilaian berbasis portofolio akan mulai diterapkan secara bertahap untuk menggantikan ujian konvensional.\n\nProgram beasiswa untuk mahasiswa berprestasi dari keluarga kurang mampu juga diperluas dengan anggaran yang ditingkatkan hingga 40 persen dari tahun sebelumnya. Diharapkan kebijakan ini dapat meningkatkan kualitas dan pemerataan pendidikan di seluruh Indonesia.',
    5, 1, 'publish'
  ),
  (
    'Festival Film Indonesia 2025 Dibuka Meriah',
    'festival-film-indonesia-2025',
    'Festival Film Indonesia (FFI) 2025 resmi dibuka dengan upacara yang meriah di Balai Sidang Jakarta Convention Center. Tahun ini, lebih dari 150 film dari seluruh penjuru nusantara terdaftar sebagai peserta.\n\nKategori baru seperti Film Pendek Dokumenter dan Film Animasi ditambahkan untuk mengakomodasi perkembangan industri perfilman nasional. Beberapa nama sutradara ternama seperti Riri Riza dan Angga Dwimas Sasongko dipilih sebagai juri utama.\n\nMasyarakat dapat menyaksikan pemutaran film secara gratis di beberapa bioskop yang telah bekerjasama dengan panitia. Festival ini akan berlangsung selama dua minggu dan diharapkan dapat mendorong apresiasi terhadap karya sinema anak bangsa.',
    4, 1, 'publish'
  ),
  (
    'Pemerintah Umumkan Paket Stimulus Ekonomi',
    'pemerintah-umumkan-paket-stimulus-ekonomi',
    'Pemerintah Indonesia melalui Kementerian Keuangan mengumumkan paket stimulus ekonomi senilai Rp 500 triliun untuk mendorong pertumbuhan ekonomi nasional. Paket ini mencakup berbagai program mulai dari insentif pajak, subsidi UMKM, hingga percepatan proyek infrastruktur.\n\nMenteri Keuangan menyatakan bahwa paket stimulus ini dirancang untuk memperkuat fondasi ekonomi dan menciptakan lapangan kerja baru. Sektor prioritas yang akan mendapat perhatian khusus antara lain industri manufaktur, pariwisata, dan ekonomi digital.\n\nKalangan pengusaha menyambut positif kebijakan ini, meski beberapa ekonom mengingatkan perlunya pengawasan ketat agar dana stimulus benar-benar tepat sasaran dan tidak menimbulkan kebocoran anggaran.',
    3, 1, 'publish'
  );
