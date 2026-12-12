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
<div class="app-shell">
<header class="app-header">
    <a class="app-brand" href="dashboard.php"><span class="app-brand-mark">LW</span><span><strong>LaporWarga</strong><small>Tarakan · Portal Warga</small></span></a>
    <nav class="app-header-actions" aria-label="Navigasi utama">
        <span class="app-welcome">Halo, <strong><?= e($_SESSION['user']['nama']) ?></strong></span>
        <a class="app-button app-button-small" href="buat_aduan.php">＋ Buat Pengaduan</a>
        <a class="app-logout" href="../logout.php">Keluar</a>
    </nav>
</header>
<main class="app-main">
    <section class="app-page-heading">
        <div><p class="app-eyebrow">PORTAL MASYARAKAT</p><h1>Pengaduan Saya</h1><p>Pantau status dan riwayat tindak lanjut laporan Anda.</p></div>
    </section>
    <?php if (isset($_GET['sukses'])): ?>
        <div class="alert-success" role="status">Pengaduan berhasil dikirim. Nomor tiket Anda: <strong><?= e($_GET['sukses']) ?></strong></div>
    <?php endif; ?>
    <section class="app-panel">
        <div class="app-panel-heading"><div><h2>Riwayat Pengaduan</h2><p><?= count($complaints) ?> laporan tercatat pada akun Anda.</p></div></div>
        <div class="app-table-wrap"><table class="app-table">
            <thead><tr><th scope="col">Nomor Tiket</th><th scope="col">Tanggal</th><th scope="col">Kategori</th><th scope="col">Judul</th><th scope="col">Status</th><th scope="col">Aksi</th></tr></thead>
            <tbody>
            <?php if (!$complaints): ?>
                <tr><td colspan="6" class="app-empty-cell">Belum ada pengaduan. Gunakan tombol “Buat Pengaduan” untuk mengirim laporan pertama Anda.</td></tr>
            <?php endif; ?>
            <?php foreach ($complaints as $row): ?>
                <tr>
                    <td><span class="app-ticket"><?= e($row['nomor_tiket']) ?></span></td>
                    <td><?= date('d M Y, H:i', strtotime($row['created_at'])) ?></td>
                    <td><?= e($row['nama_kategori']) ?></td>
                    <td><strong class="app-table-title"><?= e($row['judul']) ?></strong></td>
                    <td><span class="app-status app-status-<?= e(strtolower($row['status'])) ?>"><?= e($row['status']) ?></span></td>
                    <td><a class="app-text-link" href="detail.php?id=<?= (int) $row['id'] ?>">Lihat detail →</a></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table></div>
    </section>
    <footer class="app-footer">LaporWarga Tarakan <span>·</span> Layanan Pengaduan Masyarakat</footer>
</main>
</div>
</body>
</html>
