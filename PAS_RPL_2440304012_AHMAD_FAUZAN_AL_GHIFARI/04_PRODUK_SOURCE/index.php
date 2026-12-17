<?php
require 'config/db.php';
require 'includes/auth.php';

if (isset($_SESSION['user'])) {
    header('Location: ' . $_SESSION['user']['role'] . '/dashboard.php');
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf_token();
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $stmt = $pdo->prepare('SELECT * FROM users WHERE username = ?');
    $stmt->execute([$username]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password_hash'])) {
        session_regenerate_id(true);
        unset($_SESSION['csrf_token']);
        $_SESSION['user'] = [
            'id' => (int) $user['id'],
            'nama' => $user['nama'],
            'role' => $user['role'],
        ];
        header('Location: ' . $user['role'] . '/dashboard.php');
        exit;
    }
    $error = 'Username atau password salah.';
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk - LaporCuy Tarakan</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<main class="login-page">
    <section class="login-card">
        <div class="login-intro">
            <img class="login-logo" src="assets/img/logo-laporcuy-dark.png" alt="LaporCuy">
            <p class="login-description">Sampaikan pengaduan dengan mudah, pantau prosesnya, dan lihat tindak lanjutnya secara transparan.</p>
            <div class="login-promise"><span aria-hidden="true">✓</span> Setiap laporan memiliki nomor tiket dan riwayat.</div>
        </div>
        <div class="login-form-panel">
            <p class="login-form-kicker">SELAMAT DATANG</p>
            <h2>Masuk ke akun Anda</h2>
            <p class="login-form-copy">Gunakan username dan password yang telah terdaftar.</p>
            <?php if ($error): ?>
                <div class="alert-error" role="alert"><?= e($error) ?></div>
            <?php endif; ?>
            <form method="POST" class="app-form login-form">
                <input type="hidden" name="csrf_token" value="<?= e(generate_csrf_token()) ?>">
                <label for="username">Username</label>
                <input id="username" type="text" name="username" autocomplete="username" required autofocus value="<?= e($_POST['username'] ?? '') ?>" placeholder="Masukkan username">
                <label for="password">Password</label>
                <input id="password" type="password" name="password" autocomplete="current-password" required placeholder="Masukkan password">
                <button type="submit" class="app-button login-submit">Masuk ke Dashboard <span aria-hidden="true">→</span></button>
            </form>
            <p class="login-footnote">LaporCuy Tarakan <span>·</span> Sistem Pengaduan dan Tindak Lanjut Masyarakat</p>
        </div>
    </section>
</main>
</body>
</html>
