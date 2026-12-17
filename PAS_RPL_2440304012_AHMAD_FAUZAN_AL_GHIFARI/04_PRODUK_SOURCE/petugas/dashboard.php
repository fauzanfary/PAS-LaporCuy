<?php
require '../config/db.php';
require '../includes/auth.php';
require_role('petugas');

$stmt = $pdo->prepare("
    SELECT c.*, cat.nama_kategori, w.nama AS nama_warga
    FROM complaints c
    JOIN categories cat ON c.category_id = cat.id
    JOIN users w ON c.warga_id = w.id
    WHERE c.petugas_id = ?
    ORDER BY c.created_at DESC
");
$stmt->execute([$_SESSION['user']['id']]);
$complaints = $stmt->fetchAll();
$pendingCount = 0;
$inProgressCount = 0;
foreach ($complaints as $complaint) {
    if ($complaint['status'] === 'Diajukan') {
        $pendingCount++;
    } elseif ($complaint['status'] === 'Diproses') {
        $inProgressCount++;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard Petugas - LaporCuy Tarakan</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
<div class="app-shell">
<header class="app-header">
    <a class="app-brand" href="dashboard.php" aria-label="LaporCuy, panel petugas"><img class="app-logo" src="../assets/img/logo-laporcuy-light.png" alt="LaporCuy"></a>
    <nav class="app-header-actions" aria-label="Navigasi utama"><span class="app-account"><span class="app-welcome"><small>Masuk sebagai</small><strong><?= e($_SESSION['user']['nama']) ?></strong></span><span class="app-avatar" aria-hidden="true"><?= e(strtoupper(substr($_SESSION['user']['nama'], 0, 1))) ?></span></span><a class="app-logout" href="../logout.php">Keluar</a></nav>
</header>
<main class="app-main">
    <section class="app-page-heading"><div><p class="app-eyebrow">RUANG KERJA PETUGAS</p><h1>Tindak Lanjut Pengaduan</h1><p>Pantau laporan yang ditugaskan kepada Anda dan perbarui hasil tindak lanjutnya.</p></div></section>
    <?php if (isset($_GET['error'])): ?>
        <div class="alert-error" role="alert"><?= e($_GET['error']) ?></div>
    <?php endif; ?>
    <?php if (isset($_GET['sukses'])): ?>
        <div class="alert-success" role="status"><?= e($_GET['sukses']) ?></div>
    <?php endif; ?>
    <section class="app-mini-stats">
        <article><span>Total dalam daftar</span><strong><?= count($complaints) ?></strong></article>
        <article><span>Menunggu ditangani</span><strong><?= $pendingCount ?></strong></article>
        <article><span>Sedang diproses</span><strong><?= $inProgressCount ?></strong></article>
    </section>
    <section class="app-panel">
        <div class="app-panel-heading"><div><h2>Daftar Laporan</h2><p>Pengaduan yang ditugaskan kepada akun Anda.</p></div></div>
        <div class="app-table-wrap"><table class="app-table">
            <thead><tr><th scope="col">Nomor Tiket</th><th scope="col">Pelapor</th><th scope="col">Kategori</th><th scope="col">Judul</th><th scope="col">Status</th><th scope="col">Aksi</th></tr></thead>
            <tbody>
            <?php if (!$complaints): ?>
                <tr><td colspan="6" class="app-empty-cell">Tidak ada pengaduan yang perlu ditindaklanjuti saat ini.</td></tr>
            <?php endif; ?>
            <?php foreach ($complaints as $row): ?>
                <tr>
                    <td><span class="app-ticket"><?= e($row['nomor_tiket']) ?></span></td>
                    <td><?= e($row['nama_warga']) ?></td>
                    <td><?= e($row['nama_kategori']) ?></td>
                    <td><strong class="app-table-title"><?= e($row['judul']) ?></strong></td>
                    <td><span class="app-status app-status-<?= e(strtolower($row['status'])) ?>"><?= e($row['status']) ?></span></td>
                    <td><a class="app-text-link" href="detail.php?id=<?= (int) $row['id'] ?>">Tinjau →</a></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table></div>
    </section>
    <footer class="app-footer">Pastikan setiap perubahan status disertai catatan tindak lanjut yang jelas.</footer>
</main>
</div>
</body>
</html>
