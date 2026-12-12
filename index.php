<?php
require 'config/db.php';
require 'includes/auth.php';

if (isset($_SESSION['user'])) {
    header('Location: ' . $_SESSION['user']['role'] . '/dashboard.php');
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $stmt = $pdo->prepare('SELECT * FROM users WHERE username = ?');
    $stmt->execute([$username]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password_hash'])) {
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
    <title>Login - LaporWarga Tarakan</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<div class="card-login">
    <h2>LaporWarga Tarakan</h2>
    <p style="font-size:13px;color:#555;">Sistem Pengaduan &amp; Tindak Lanjut Warga</p>
    <?php if ($error): ?>
        <div class="alert-error"><?= e($error) ?></div>
    <?php endif; ?>
    <form method="POST">
        <label>Username</label>
        <input type="text" name="username" required autofocus value="<?= e($_POST['username'] ?? '') ?>">
        <label>Password</label>
        <input type="password" name="password" required>
        <button type="submit" style="width:100%;">Masuk</button>
    </form>
</div>
</body>
</html>
