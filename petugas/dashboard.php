<?php
require '../config/db.php';
require '../includes/auth.php';
require_role('petugas');

$stmt = $pdo->prepare("
    SELECT c.*, cat.nama_kategori, w.nama AS nama_warga
    FROM complaints c
    JOIN categories cat ON c.category_id = cat.id
    JOIN users w ON c.warga_id = w.id
    WHERE c.petugas_id = ? OR c.petugas_id IS NULL
    ORDER BY c.created_at DESC
");
$stmt->execute([$_SESSION['user']['id']]);
$complaints = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard Petugas - LaporWarga Tarakan</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
<div class="navbar">
    <strong>LaporWarga Tarakan (Petugas)</strong>
    <div><span>Halo, <?= e($_SESSION['user']['nama']) ?></span><a href="../logout.php">Logout</a></div>
</div>
<div class="container">
    <h2>Daftar Pengaduan</h2>
    <?php if (isset($_GET['sukses'])): ?>
        <div class="alert-success"><?= e($_GET['sukses']) ?></div>
    <?php endif; ?>
    <table>
        <thead><tr><th>No. Tiket</th><th>Warga</th><th>Kategori</th><th>Judul</th><th>Status</th><th>Aksi</th></tr></thead>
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
                <td><span class="badge badge-<?= e($row['status']) ?>"><?= e($row['status']) ?></span></td>
                <td><a href="detail.php?id=<?= (int) $row['id'] ?>">Kelola</a></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>
</body>
</html>
