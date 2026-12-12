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
    <title>Detail Tiket <?= e($data['nomor_tiket']) ?></title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
<div class="navbar">
    <strong>LaporWarga Tarakan</strong>
    <a href="dashboard.php">Kembali ke Dashboard</a>
</div>
<div class="container">
    <h2>Detail Pengaduan: <?= e($data['nomor_tiket']) ?></h2>
    <p><strong>Status:</strong> <span class="badge badge-<?= e($data['status']) ?>"><?= e($data['status']) ?></span></p>
    <p><strong>Judul:</strong> <?= e($data['judul']) ?></p>
    <p><strong>Kategori:</strong> <?= e($data['nama_kategori']) ?> | <strong>Lokasi:</strong> <?= e($data['lokasi']) ?></p>
    <p><strong>Deskripsi:</strong><br><?= nl2br(e($data['deskripsi'])) ?></p>
    <p><strong>Petugas Ditugaskan:</strong> <?= e($data['nama_petugas'] ?? 'Belum ditugaskan') ?></p>
    <?php if ($data['tanggapan_akhir']): ?>
        <div class="alert-success"><strong>Tanggapan Resmi Petugas:</strong><br><?= nl2br(e($data['tanggapan_akhir'])) ?></div>
    <?php endif; ?>
    <?php if ($data['lampiran_foto']): ?>
        <p><strong>Lampiran Bukti:</strong><br>
        <img src="../uploads/bukti/<?= e($data['lampiran_foto']) ?>" alt="Lampiran bukti" style="max-width:350px;border-radius:6px;margin-top:8px;">
        </p>
    <?php endif; ?>
    <h3>Kronologi Tindak Lanjut</h3>
    <table>
        <thead><tr><th>Waktu</th><th>Status</th><th>Oleh</th><th>Catatan</th></tr></thead>
        <tbody>
        <?php foreach ($riwayat as $r): ?>
            <tr>
                <td><?= date('d/m/Y H:i', strtotime($r['created_at'])) ?></td>
                <td><?= e($r['status_baru']) ?></td>
                <td><?= e($r['nama']) ?> (<?= e($r['role']) ?>)</td>
                <td><?= e($r['catatan']) ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>
</body>
</html>
