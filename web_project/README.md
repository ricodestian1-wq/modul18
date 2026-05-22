# Portal Berita — Tugas Mandiri Pemrograman Web
## PHP + MySQL + Bootstrap 5 dengan Session Authentication

---

## Struktur Proyek

```
web_project/
├── index.php                  ← Halaman Login
├── logout.php                 ← Proses Logout (session destroy)
├── setup_database.sql         ← Script SQL untuk membuat database
│
├── config/
│   └── database.php           ← Konfigurasi koneksi MySQL
│
├── includes/
│   ├── functions.php          ← Helper functions (session, auth, dll)
│   ├── header.php             ← HTML head + CSS global
│   ├── sidebar_admin.php      ← Sidebar navigasi admin
│   ├── sidebar_user.php       ← Sidebar navigasi user
│   └── footer.php             ← Footer + Bootstrap JS
│
├── pages/
│   ├── admin/
│   │   ├── dashboard.php      ← Dashboard admin (statistik)
│   │   ├── berita_list.php    ← CRUD: Daftar berita
│   │   ├── berita_add.php     ← CRUD: Tambah berita
│   │   ├── berita_edit.php    ← CRUD: Edit berita
│   │   ├── berita_detail.php  ← CRUD: Detail berita
│   │   ├── user_list.php      ← CRUD: Daftar user
│   │   ├── user_add.php       ← CRUD: Tambah user
│   │   ├── user_edit.php      ← CRUD: Edit user
│   │   ├── user_detail.php    ← CRUD: Detail user
│   │   └── kategori_list.php  ← CRUD: Kategori (tambah/edit/hapus)
│   │
│   └── user/
│       ├── dashboard.php      ← Beranda user (baca-only)
│       ├── berita_list.php    ← Daftar berita (baca-only)
│       └── berita_detail.php  ← Detail berita (baca-only)
```

---

## Cara Setup

### 1. Prasyarat
- XAMPP / WAMP / Laragon terpasang
- PHP 7.4+ dan MySQL 5.7+

### 2. Letakkan di server lokal
```
Salin folder web_project ke:
  XAMPP  → C:/xampp/htdocs/web_project
  WAMP   → C:/wamp64/www/web_project
  Laragon → C:/laragon/www/web_project
```

### 3. Import database
1. Buka browser, akses: `http://localhost/phpmyadmin`
2. Buat database baru (nama bebas, atau biarkan dipakai `db_portal_berita`)
3. Klik tab **SQL**, paste isi file `setup_database.sql`, klik **Go**
4. Database otomatis terbuat beserta tabel dan data awal

### 4. Sesuaikan konfigurasi (jika perlu)
Buka `config/database.php`, sesuaikan:
```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');     // username MySQL Anda
define('DB_PASS', '');         // password MySQL Anda (default XAMPP: kosong)
define('DB_NAME', 'db_portal_berita');
```

### 5. Akses aplikasi
Buka browser: `http://localhost/web_project`

---

## Akun Demo

| Username | Password | Level | Akses |
|----------|----------|-------|-------|
| admin    | password | Admin | Full CRUD (berita, user, kategori) |
| user1    | password | User  | Baca berita saja |

---

## Fitur yang Diimplementasikan

### Autentikasi Session
- Login dengan username & password (password di-hash dengan `password_hash` + `PASSWORD_BCRYPT`)
- Redirect otomatis berdasarkan level (admin → halaman admin, user → halaman user)
- Session guard: `requireLogin()`, `requireAdmin()` di setiap halaman
- Logout: `session_destroy()` + redirect ke login
- Flash message: pesan sukses/error satu kali tampil

### Level Admin — Akses Penuh
| Fitur | List | Add | Edit | Delete | Detail |
|-------|------|-----|------|--------|--------|
| Berita | ✅ | ✅ | ✅ | ✅ | ✅ |
| User | ✅ | ✅ | ✅ | ✅ | ✅ |
| Kategori | ✅ | ✅ | ✅ | ✅ | — |

### Level User — Baca Saja
- Dashboard dengan statistik
- Daftar berita (filter kategori, pencarian)
- Detail berita
- TIDAK dapat mengakses halaman admin (redirect otomatis)

### UI/UX
- Bootstrap 5 + Bootstrap Icons
- Sidebar navigasi responsif
- Layout dua-kolom (sidebar + konten)
- Tabel dengan aksi (detail, edit, hapus)
- Formulir validasi sisi server
- Desain modern dengan CSS custom

---

## Konsep PHP yang Digunakan
- **Session**: `session_start()`, `$_SESSION`, `session_destroy()`
- **PDO/MySQLi**: prepared statements untuk keamanan SQL injection
- **Password hashing**: `password_hash()`, `password_verify()`
- **Sanitasi input**: `htmlspecialchars()`, `strip_tags()`, `trim()`
- **Redirect**: `header("Location: ...")`
- **Includes**: reusable komponen (header, footer, sidebar)

---

*Tugas Mandiri — Pemrograman Web*
