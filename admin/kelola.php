<?php
require '../config/db.php';
require '../includes/auth.php';
require_role('admin');

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $action = $_POST['action'] ?? '';

    if ($action === 'add_category') {
        $nama = trim($_POST['nama_kategori'] ?? '');
        if ($nama === '') {
            $error = 'Nama kategori wajib diisi.';
        } else {
            $stmt = $pdo->prepare('INSERT INTO categories (nama_kategori) VALUES (?)');
            $stmt->execute([$nama]);
            $success = 'Kategori berhasil ditambahkan.';
        }
    }

    if ($action === 'add_user') {
        $nama = trim($_POST['nama'] ?? '');
        $username = trim($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';
        $role = $_POST['role'] ?? '';
        $rt_rw = trim($_POST['rt_rw'] ?? '');

        if ($nama === '' || $username === '' || $password === '' || !in_array($role, ['admin', 'petugas', 'warga'], true)) {
            $error = 'Nama, username, password, dan role wajib diisi dengan benar.';
        } elseif (strlen($password) < 6) {
            $error = 'Password minimal 6 karakter.';
        } else {
            $check = $pdo->prepare('SELECT id FROM users WHERE username = ?');
            $check->execute([$username]);
            if ($check->fetch()) {
                $error = 'Username sudah digunakan.';
            } else {
                $stmt = $pdo->prepare('INSERT INTO users (nama, username, password_hash, role, rt_rw) VALUES (?, ?, ?, ?, ?)');
                $stmt->execute([$nama, $username, password_hash($password, PASSWORD_DEFAULT), $role, $rt_rw !== '' ? $rt_rw : null]);
                $success = 'Pengguna berhasil ditambahkan.';
            }
        }
    }
}

$categories = $pdo->query('SELECT * FROM categories ORDER BY nama_kategori')->fetchAll();
$users = $pdo->query('SELECT id, nama, username, role, rt_rw, created_at FROM users ORDER BY nama')->fetchAll();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Kelola Data - LaporWarga Tarakan</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
<div class="navbar">
    <strong>LaporWarga Tarakan (Admin)</strong>
    <a href="dashboard.php">Kembali ke Dashboard</a>
</div>
<div class="container">
    <?php if ($error): ?><div class="alert-error"><?= e($error) ?></div><?php endif; ?>
    <?php if ($success): ?><div class="alert-success"><?= e($success) ?></div><?php endif; ?>

    <h2>Kelola Kategori</h2>
    <form method="POST">
        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
        <input type="hidden" name="action" value="add_category">
        <label>Nama Kategori</label>
        <input type="text" name="nama_kategori" required>
        <button type="submit">Tambah Kategori</button>
    </form>
    <table>
        <thead><tr><th>ID</th><th>Nama Kategori</th></tr></thead>
        <tbody>
        <?php foreach ($categories as $category): ?>
            <tr><td><?= (int) $category['id'] ?></td><td><?= e($category['nama_kategori']) ?></td></tr>
        <?php endforeach; ?>
        </tbody>
    </table>

    <h2>Tambah Pengguna</h2>
    <form method="POST">
        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
        <input type="hidden" name="action" value="add_user">
        <label>Nama</label>
        <input type="text" name="nama" required>
        <label>Username</label>
        <input type="text" name="username" required>
        <label>Password</label>
        <input type="password" name="password" minlength="6" required>
        <label>Role</label>
        <select name="role" required>
            <option value="warga">Warga</option>
            <option value="petugas">Petugas</option>
            <option value="admin">Admin</option>
        </select>
        <label>RT/RW</label>
        <input type="text" name="rt_rw">
        <button type="submit">Tambah Pengguna</button>
    </form>

    <h2>Daftar Pengguna</h2>
    <table>
        <thead><tr><th>Nama</th><th>Username</th><th>Role</th><th>RT/RW</th></tr></thead>
        <tbody>
        <?php foreach ($users as $user): ?>
            <tr>
                <td><?= e($user['nama']) ?></td>
                <td><?= e($user['username']) ?></td>
                <td><?= e($user['role']) ?></td>
                <td><?= e($user['rt_rw'] ?? '-') ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>
</body>
</html>
