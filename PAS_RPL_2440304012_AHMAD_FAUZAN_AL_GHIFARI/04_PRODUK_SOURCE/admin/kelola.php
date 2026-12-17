<?php
require '../config/db.php';
require '../includes/auth.php';
require_role('admin');

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf_token();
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
    <title>Kelola Data - LaporCuy Tarakan</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
<div class="app-shell">
<header class="app-header">
    <a class="app-brand" href="dashboard.php" aria-label="LaporCuy, dashboard admin"><img class="app-logo" src="../assets/img/logo-laporcuy-light.png" alt="LaporCuy"></a>
    <a class="app-logout" href="dashboard.php">← Kembali ke dashboard</a>
</header>
<main class="app-main">
    <section class="app-page-heading"><div><p class="app-eyebrow">PENGATURAN SISTEM</p><h1>Kelola Data</h1><p>Atur kategori pengaduan dan akun pengguna aplikasi.</p></div></section>
    <?php if ($error): ?><div class="alert-error" role="alert"><?= e($error) ?></div><?php endif; ?>
    <?php if ($success): ?><div class="alert-success" role="status"><?= e($success) ?></div><?php endif; ?>

    <div class="app-management-grid">
        <section class="app-panel app-form-panel">
            <div class="app-panel-heading"><div><h2>Kategori Pengaduan</h2><p><?= count($categories) ?> kategori tersedia.</p></div></div>
            <form method="POST" class="app-form app-inline-form">
                <input type="hidden" name="csrf_token" value="<?= e(generate_csrf_token()) ?>">
                <input type="hidden" name="action" value="add_category">
                <label for="nama_kategori">Tambah kategori</label>
                <div class="app-inline-fields"><input id="nama_kategori" type="text" name="nama_kategori" required maxlength="100" placeholder="Contoh: Penerangan Jalan"><button type="submit" class="app-button">Tambah</button></div>
            </form>
            <div class="app-category-list">
                <?php foreach ($categories as $category): ?>
                    <div class="app-category-item"><span class="app-category-dot" aria-hidden="true"></span><span><?= e($category['nama_kategori']) ?></span></div>
                <?php endforeach; ?>
                <?php if (!$categories): ?><p class="app-muted">Belum ada kategori.</p><?php endif; ?>
            </div>
        </section>

        <section class="app-panel app-form-panel">
            <div class="app-panel-heading"><div><h2>Tambah Pengguna</h2><p>Buat akun baru untuk warga, petugas, atau admin.</p></div></div>
            <form method="POST" class="app-form">
                <input type="hidden" name="csrf_token" value="<?= e(generate_csrf_token()) ?>">
                <input type="hidden" name="action" value="add_user">
                <label for="nama">Nama Lengkap</label>
                <input id="nama" type="text" name="nama" required maxlength="100" placeholder="Nama pengguna">
                <div class="app-field-row">
                    <div><label for="username">Username</label><input id="username" type="text" name="username" required maxlength="50" autocomplete="off"></div>
                    <div><label for="password">Password</label><input id="password" type="password" name="password" minlength="6" required autocomplete="new-password"></div>
                </div>
                <div class="app-field-row">
                    <div><label for="role">Role</label><select id="role" name="role" required><option value="warga">Warga</option><option value="petugas">Petugas</option><option value="admin">Admin</option></select></div>
                    <div><label for="rt_rw">RT/RW <span class="app-optional">Opsional</span></label><input id="rt_rw" type="text" name="rt_rw" maxlength="50" placeholder="Contoh: RT 15 / RW 03"></div>
                </div>
                <div class="app-form-actions"><button type="submit" class="app-button">Tambah Pengguna</button></div>
            </form>
        </section>
    </div>

    <section class="app-panel app-management-users">
        <div class="app-panel-heading"><div><h2>Daftar Pengguna</h2><p><?= count($users) ?> akun terdaftar.</p></div></div>
        <div class="app-table-wrap"><table class="app-table">
            <thead><tr><th scope="col">Nama</th><th scope="col">Username</th><th scope="col">Role</th><th scope="col">RT/RW</th></tr></thead>
            <tbody>
            <?php foreach ($users as $user): ?>
                <tr><td><strong class="app-table-title"><?= e($user['nama']) ?></strong></td><td><?= e($user['username']) ?></td><td><span class="app-role"><?= e(ucfirst($user['role'])) ?></span></td><td><?= e($user['rt_rw'] ?? '-') ?></td></tr>
            <?php endforeach; ?>
            </tbody>
        </table></div>
    </section>
    <footer class="app-footer">Akun pengguna dibuat oleh administrator sistem.</footer>
</main>
</div>
</body>
</html>
