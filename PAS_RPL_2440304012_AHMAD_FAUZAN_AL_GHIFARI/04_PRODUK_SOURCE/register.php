<?php
require 'config/db.php';
require 'includes/auth.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf_token();
    $nama = trim($_POST['nama'] ?? '');
    $username = trim($_POST['username'] ?? '');
    $rtRw = trim($_POST['rt_rw'] ?? '');
    $password = $_POST['password'] ?? '';
    $konfirmasi = $_POST['konfirmasi_password'] ?? '';

    if ($nama === '' || $username === '' || $password === '') {
        $error = 'Nama, username, dan password wajib diisi.';
    } elseif (strlen($password) < 6) {
        $error = 'Password minimal 6 karakter.';
    } elseif ($password !== $konfirmasi) {
        $error = 'Konfirmasi password tidak sama.';
    } else {
        $cek = $pdo->prepare('SELECT id FROM users WHERE username = ?');
        $cek->execute([$username]);
        if ($cek->fetch()) {
            $error = 'Username sudah digunakan.';
        } else {
            $stmt = $pdo->prepare('INSERT INTO users (nama, username, password_hash, role, rt_rw) VALUES (?, ?, ?, ?, ?)');
            $stmt->execute([$nama, $username, password_hash($password, PASSWORD_DEFAULT), 'warga', $rtRw !== '' ? $rtRw : null]);
            $success = 'Akun warga berhasil dibuat. Silakan masuk.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Daftar Akun - LaporCuy Tarakan</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<main class="card-login">
    <h1>Daftar Akun Warga</h1>
    <p>Akun yang dibuat melalui halaman ini selalu memiliki akses sebagai warga.</p>
    <?php if ($error): ?><div class="alert-error"><?= e($error) ?></div><?php endif; ?>
    <?php if ($success): ?><div class="alert-success"><?= e($success) ?></div><?php endif; ?>
    <form method="POST">
        <input type="hidden" name="csrf_token" value="<?= e(generate_csrf_token()) ?>">
        <label for="nama">Nama lengkap</label>
        <input id="nama" name="nama" required value="<?= e($_POST['nama'] ?? '') ?>">
        <label for="username">Username</label>
        <input id="username" name="username" required value="<?= e($_POST['username'] ?? '') ?>">
        <label for="rt_rw">RT/RW <small>(opsional)</small></label>
        <input id="rt_rw" name="rt_rw" value="<?= e($_POST['rt_rw'] ?? '') ?>">
        <label for="password">Password</label>
        <input id="password" type="password" name="password" minlength="6" required>
        <label for="konfirmasi_password">Konfirmasi password</label>
        <input id="konfirmasi_password" type="password" name="konfirmasi_password" minlength="6" required>
        <button type="submit">Buat Akun Warga</button>
    </form>
    <p><a href="index.php">Kembali ke halaman masuk</a></p>
</main>
</body>
</html>
