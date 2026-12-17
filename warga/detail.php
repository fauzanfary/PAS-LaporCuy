<?php
require '../config/db.php';
require '../includes/auth.php';
require_role('warga');

$id = (int) ($_GET['id'] ?? 0);
$stmt = $pdo->prepare("
    SELECT c.*, cat.nama_kategori, p.nama AS nama_petugas
    FROM complaints c
    JOIN categories cat ON c.category_id = cat.id
    LEFT JOIN users p ON c.petugas_id = p.id
    WHERE c.id = ? AND c.warga_id = ?
");
$stmt->execute([$id, $_SESSION['user']['id']]);
$data = $stmt->fetch();

if (!$data) {
    http_response_code(404);
    die('Data pengaduan tidak ditemukan atau bukan milik Anda.');
}

$logs = $pdo->prepare("
    SELECT l.*, u.nama, u.role
    FROM complaint_logs l
    JOIN users u ON l.user_id = u.id
    WHERE l.complaint_id = ?
    ORDER BY l.created_at ASC
");
$logs->execute([$id]);
$riwayat = $logs->fetchAll();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Detail Tiket <?= e($data['nomor_tiket']) ?> - LaporCuy</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
<div class="app-shell">
<header class="app-header">
    <a class="app-brand" href="dashboard.php" aria-label="LaporCuy, portal warga"><img class="app-logo" src="../assets/img/logo-laporcuy-light.png" alt="LaporCuy"></a>
    <a class="app-logout" href="dashboard.php">← Kembali ke pengaduan</a>
</header>
<main class="app-main app-main-narrow">
    <section class="app-page-heading app-detail-heading">
        <div><p class="app-eyebrow">TINDAK LANJUT LAPORAN</p><h1><?= e($data['nomor_tiket']) ?></h1><p><?= e($data['judul']) ?></p></div>
        <span class="app-status app-status-<?= e(strtolower($data['status'])) ?>"><?= e($data['status']) ?></span>
    </section>
    <?php if (in_array($data['status'], ['Selesai', 'Ditolak'], true)): ?>
        <div class="alert-success app-closed-banner" role="status">Pengaduan ini telah ditutup dengan status <?= e($data['status']) ?>.</div>
    <?php endif; ?>
    <section class="app-panel app-detail-panel">
        <div class="app-panel-heading"><div><h2>Informasi Laporan</h2><p>Rincian pengaduan dan penanggung jawab.</p></div></div>
        <dl class="app-detail-grid">
            <div><dt>Nama Pelapor</dt><dd><?= e($_SESSION['user']['nama']) ?></dd></div>
            <div><dt>Kategori</dt><dd><?= e($data['nama_kategori']) ?></dd></div>
            <div><dt>Lokasi</dt><dd><?= e($data['lokasi']) ?></dd></div>
            <div><dt>Petugas</dt><dd><?= e($data['nama_petugas'] ?? 'Belum ditugaskan') ?></dd></div>
        </dl>
        <div class="app-description"><h3>Deskripsi</h3><p><?= nl2br(e($data['deskripsi'])) ?></p></div>
        <?php if ($data['tanggapan_akhir']): ?>
            <div class="app-response"><span class="app-eyebrow">TANGGAPAN RESMI PETUGAS</span><p><?= nl2br(e($data['tanggapan_akhir'])) ?></p></div>
        <?php endif; ?>
        <?php if ($data['lampiran_foto']): ?>
            <div class="app-attachment"><h3>Lampiran Bukti</h3><a href="../uploads/bukti/<?= e($data['lampiran_foto']) ?>" target="_blank" rel="noopener"><img src="../uploads/bukti/<?= e($data['lampiran_foto']) ?>" alt="Foto bukti pengaduan"></a></div>
        <?php endif; ?>
    </section>
    <section class="app-panel app-timeline-panel">
        <div class="app-panel-heading"><div><h2>Kronologi Laporan</h2><p>Riwayat perubahan status dan catatan.</p></div></div>
        <div class="app-table-wrap"><table class="app-table">
            <thead><tr><th scope="col">Waktu</th><th scope="col">Status</th><th scope="col">Oleh</th><th scope="col">Catatan</th></tr></thead>
            <tbody>
            <?php foreach ($riwayat as $r): ?>
                <tr><td><?= date('d M Y, H:i', strtotime($r['created_at'])) ?></td><td><span class="app-status app-status-<?= e(strtolower($r['status_baru'])) ?>"><?= e($r['status_baru']) ?></span></td><td><?= e($r['nama']) ?><small class="app-cell-subtitle"><?= e($r['role']) ?></small></td><td><?= e($r['catatan']) ?></td></tr>
            <?php endforeach; ?>
            </tbody>
        </table></div>
    </section>
</main>
</div>
</body>
</html>
