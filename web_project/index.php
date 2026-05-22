<?php
require_once 'includes/functions.php';
require_once 'config/database.php';

// Kalau sudah login, redirect
if (isLoggedIn()) {
    if (isAdmin()) header("Location: pages/admin/dashboard.php");
    else           header("Location: pages/user/dashboard.php");
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = clean($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($username) || empty($password)) {
        $error = 'Username dan password wajib diisi.';
    } else {
        $conn = getConnection();
        $stmt = $conn->prepare("SELECT * FROM users WHERE username = ? LIMIT 1");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();
        $user   = $result->fetch_assoc();
        $stmt->close();
        $conn->close();

        if ($user && password_verify($password, $user['password'])) {
            setUserSession($user);
            setFlash('success', 'Selamat datang, ' . $user['nama'] . '!');
            if ($user['level'] === 'admin') header("Location: pages/admin/dashboard.php");
            else                            header("Location: pages/user/dashboard.php");
            exit;
        } else {
            $error = 'Username atau password salah.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — Portal Berita</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;900&family=Source+Sans+3:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #1a1a2e;
            --accent:  #e94560;
        }
        body {
            font-family: 'Source Sans 3', sans-serif;
            background: linear-gradient(135deg, #1a1a2e 0%, #16213e 50%, #0f3460 100%);
            min-height: 100vh;
            display: flex; align-items: center; justify-content: center;
            padding: 1rem;
        }
        .login-wrapper { width: 100%; max-width: 440px; }
        .login-card {
            background: #fff;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 30px 80px rgba(0,0,0,.4);
        }
        .login-header {
            background: linear-gradient(135deg, var(--primary), #0f3460);
            padding: 2.5rem 2rem 2rem;
            text-align: center;
            position: relative;
        }
        .login-header::after {
            content: '';
            position: absolute;
            bottom: -1px; left: 0; right: 0;
            height: 30px;
            background: #fff;
            border-radius: 20px 20px 0 0;
        }
        .login-header h2 {
            font-family: 'Playfair Display', serif;
            color: #fff; font-size: 2rem; margin: 0;
        }
        .login-header h2 span { color: var(--accent); }
        .login-header p { color: rgba(255,255,255,.6); margin: .25rem 0 0; font-size: .875rem; }
        .login-icon {
            width: 70px; height: 70px;
            background: var(--accent);
            border-radius: 20px;
            display: flex; align-items: center; justify-content: center;
            font-size: 2rem; color: #fff;
            margin: 0 auto 1.25rem;
            box-shadow: 0 8px 24px rgba(233,69,96,.4);
        }
        .login-body { padding: 1.75rem 2rem 2rem; }
        .form-label { font-weight: 600; font-size: .85rem; color: #555; }
        .input-group-text {
            background: #f8f9fc; border-color: #e0e4ea;
            color: #888;
        }
        .form-control {
            border-color: #e0e4ea; font-size: .875rem;
        }
        .form-control:focus {
            border-color: var(--accent);
            box-shadow: 0 0 0 3px rgba(233,69,96,.12);
        }
        .btn-login {
            background: linear-gradient(135deg, var(--accent), #c73652);
            border: none; color: #fff; font-weight: 700;
            padding: .75rem; font-size: 1rem;
            border-radius: 10px; width: 100%;
            transition: transform .2s, box-shadow .2s;
        }
        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(233,69,96,.4);
            color: #fff;
        }
        .demo-box {
            background: #f8f9fc; border-radius: 10px;
            padding: 1rem; margin-top: 1.25rem;
            border-left: 3px solid var(--accent);
        }
        .demo-box h6 { font-size: .75rem; font-weight: 700; color: #888; text-transform: uppercase; letter-spacing: 1px; }
        .demo-box code { font-size: .8rem; background: #fff; padding: .1em .4em; border-radius: 4px; color: var(--primary); }
        .alert { border-radius: 10px; border: none; font-size: .875rem; }
    </style>
</head>
<body>
<div class="login-wrapper">
    <div class="login-card">
        <div class="login-header">
            <div class="login-icon">
                <i class="bi bi-newspaper"></i>
            </div>
            <h2>Portal<span>Berita</span></h2>
            <p>Sistem Informasi Berita</p>
        </div>

        <div class="login-body">
            <?php if ($error): ?>
                <div class="alert alert-danger d-flex align-items-center gap-2 mb-3">
                    <i class="bi bi-exclamation-circle-fill"></i>
                    <?= htmlspecialchars($error) ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="">
                <div class="mb-3">
                    <label class="form-label">Username</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-person"></i></span>
                        <input type="text" name="username" class="form-control"
                               placeholder="Masukkan username"
                               value="<?= htmlspecialchars($_POST['username'] ?? '') ?>"
                               required autofocus>
                    </div>
                </div>
                <div class="mb-4">
                    <label class="form-label">Password</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-lock"></i></span>
                        <input type="password" name="password" class="form-control"
                               id="passwordInput" placeholder="Masukkan password" required>
                        <button class="btn btn-outline-secondary" type="button"
                                onclick="togglePass()" tabindex="-1">
                            <i class="bi bi-eye" id="passIcon"></i>
                        </button>
                    </div>
                </div>
                <button type="submit" class="btn-login">
                    <i class="bi bi-box-arrow-in-right me-2"></i>Masuk
                </button>
            </form>

            <div class="demo-box">
                <h6><i class="bi bi-info-circle me-1"></i>Akun Demo</h6>
                <div class="row g-1 mt-1">
                    <div class="col-6">
                        <strong style="font-size:.75rem">Admin:</strong><br>
                        <code>admin</code> / <code>password</code>
                    </div>
                    <div class="col-6">
                        <strong style="font-size:.75rem">User:</strong><br>
                        <code>user1</code> / <code>password</code>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <p class="text-center mt-3" style="color:rgba(255,255,255,.4);font-size:.75rem;">
        &copy; <?= date('Y') ?> Portal Berita — Tugas Mandiri Pemrograman Web
    </p>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
function togglePass() {
    const inp  = document.getElementById('passwordInput');
    const icon = document.getElementById('passIcon');
    if (inp.type === 'password') {
        inp.type = 'text';
        icon.className = 'bi bi-eye-slash';
    } else {
        inp.type = 'password';
        icon.className = 'bi bi-eye';
    }
}
</script>
</body>
</html>
