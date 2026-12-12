<?php
require '../config/db.php';
require '../includes/auth.php';
require_role('warga');

$stmt = $pdo->prepare("
    SELECT c.*, cat.nama_kategori
    FROM complaints c
    JOIN categories cat ON c.category_id = cat.id
    WHERE c.warga_id = ?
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
    <title>Dashboard Warga - LaporWarga Tarakan</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
<div class="navbar">
    <strong>LaporWarga Tarakan (Warga)</strong>
    <div>
        <span>Halo, <?= e($_SESSION['user']['nama']) ?></span>
        <a href="buat_aduan.php">+ Buat Pengaduan</a>
        <a href="../logout.php">Logout</a>
    </div>
</div>
<div class="container">
    <h2>Riwayat Pengaduan Saya</h2>
    <?php if (isset($_GET['sukses'])): ?>
        <div class="alert-success">Pengaduan berhasil dikirim dengan Nomor Tiket: <strong><?= e($_GET['sukses']) ?></strong></div>
    <?php endif; ?>
    <table>
        <thead>
            <tr><th>No. Tiket</th><th>Tanggal</th><th>Kategori</th><th>Judul</th><th>Status</th><th>Aksi</th></tr>
        </thead>
        <tbody>
        <?php if (!$complaints): ?>
            <tr><td colspan="6" style="text-align:center;">Belum ada pengaduan.</td></tr>
        <?php endif; ?>
        <?php foreach ($complaints as $row): ?>
            <tr>
                <td><strong><?= e($row['nomor_tiket']) ?></strong></td>
                <td><?= date('d/m/Y H:i', strtotime($row['created_at'])) ?></td>
                <td><?= e($row['nama_kategori']) ?></td>
                <td><?= e($row['judul']) ?></td>
                <td><span class="badge badge-<?= e($row['status']) ?>"><?= e($row['status']) ?></span></td>
                <td><a href="detail.php?id=<?= (int) $row['id'] ?>">Detail &amp; Riwayat</a></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>
</body>
</html>
