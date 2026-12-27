<?php
require_once 'config.php';
if (!empty($_SESSION['user_id'])) { header('Location: dashboard.php'); exit; }
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare('SELECT * FROM users WHERE username = ? LIMIT 1');
    $stmt->execute([trim($_POST['username'] ?? '')]);
    $user = $stmt->fetch();
    if ($user && password_verify($_POST['password'] ?? '', $user['password'])) {
        session_regenerate_id(true);
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['full_name'] = $user['full_name'];
        header('Location: dashboard.php'); exit;
    }
    $error = 'Username atau password tidak sesuai.';
}
?>
<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><meta name="theme-color" content="#123d2d"><title>Masuk | NutriDecision</title><link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin><link rel="stylesheet" href="assets/style.css"></head>
<body class="login-page"><main class="login-card"><div class="brand-mark">ND</div><span class="eyebrow" style="display:block;margin-top:22px">NUTRIDE​CISION · SPK</span><h1>Selamat datang kembali</h1><p class="muted">Masuk untuk mengelola data dan melihat hasil pemilihan makanan sehat.</p>
<?php if ($error): ?><div class="alert danger"><?=e($error)?></div><?php endif; ?>
<form method="post"><label for="username">Username</label><input id="username" name="username" autocomplete="username" placeholder="Masukkan username" required autofocus><label for="password">Password</label><input id="password" type="password" name="password" autocomplete="current-password" placeholder="Masukkan password" required><button class="btn primary full">Masuk ke aplikasi <span>→</span></button></form>
<p class="hint">Akun demo: <b>admin</b> / <b>admin123</b></p></main></body></html>
