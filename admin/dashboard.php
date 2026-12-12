<?php
require '../config/db.php';
require '../includes/auth.php';
require_role('admin');

$counts = [
    'total' => (int) $pdo->query('SELECT COUNT(*) FROM complaints')->fetchColumn(),
    'diajukan' => (int) $pdo->query("SELECT COUNT(*) FROM complaints WHERE status = 'Diajukan'")->fetchColumn(),
    'diproses' => (int) $pdo->query("SELECT COUNT(*) FROM complaints WHERE status = 'Diproses'")->fetchColumn(),
    'selesai' => (int) $pdo->query("SELECT COUNT(*) FROM complaints WHERE status = 'Selesai'")->fetchColumn(),
];
$complaints = $pdo->query("
    SELECT c.*, cat.nama_kategori, w.nama AS nama_warga, p.nama AS nama_petugas
    FROM complaints c
    JOIN categories cat ON c.category_id = cat.id
    JOIN users w ON c.warga_id = w.id
    LEFT JOIN users p ON c.petugas_id = p.id
    ORDER BY c.created_at DESC
")->fetchAll();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard Admin - LaporWarga Tarakan</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
<div class="navbar">
    <strong>LaporWarga Tarakan (Admin)</strong>
    <div>
        <span>Halo, <?= e($_SESSION['user']['nama']) ?></span>
        <a href="kelola.php">Kelola Data</a>
        <a href="../logout.php">Logout</a>
    </div>
</div>
<div class="container">
    <h2>Ringkasan Sistem</h2>
    <p><strong>Total:</strong> <?= $counts['total'] ?> |
       <strong>Diajukan:</strong> <?= $counts['diajukan'] ?> |
       <strong>Diproses:</strong> <?= $counts['diproses'] ?> |
       <strong>Selesai:</strong> <?= $counts['selesai'] ?></p>
    <h3>Seluruh Pengaduan</h3>
    <table>
        <thead><tr><th>No. Tiket</th><th>Warga</th><th>Kategori</th><th>Judul</th><th>Petugas</th><th>Status</th></tr></thead>
        <tbody>
        <?php if (!$complaints): ?>
            <tr><td colspan="6" style="text-align:center;">Belum ada pengaduan.</td></tr>
        <?php endif; ?>
        <?php foreach ($complaints as $row): ?>
            <tr>
                <td><strong><?= e($row['nomor_tiket']) ?></strong></td>
                <td><?= e($row['nama_warga']) ?></td>
                <td><?= e($row['nama_kategori']) ?></td>
                <td><?= e($row['judul']) ?></td>
                <td><?= e($row['nama_petugas'] ?? 'Belum ditugaskan') ?></td>
                <td><span class="badge badge-<?= e($row['status']) ?>"><?= e($row['status']) ?></span></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>
</body>
</html>
