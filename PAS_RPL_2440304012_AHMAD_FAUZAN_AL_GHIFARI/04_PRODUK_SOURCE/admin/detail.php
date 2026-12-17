<?php
require '../config/db.php'; require '../includes/auth.php'; require_role('admin');
$id = (int) ($_GET['id'] ?? 0); $error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf_token(); $status = $_POST['status'] ?? ''; $catatan = trim($_POST['catatan'] ?? ''); $tanggapan = trim($_POST['tanggapan_akhir'] ?? '');
    if (!in_array($status, ['Diproses', 'Selesai', 'Ditolak'], true)) $error = 'Status tujuan tidak valid.';
    elseif ($status === 'Selesai' && $tanggapan === '') $error = 'Tanggapan akhir wajib diisi untuk menyelesaikan pengaduan.';
    elseif ($status === 'Ditolak' && $catatan === '') $error = 'Catatan alasan wajib diisi untuk menolak pengaduan.';
    else {
        $stmt = $pdo->prepare('SELECT status FROM complaints WHERE id = ?'); $stmt->execute([$id]); $current = $stmt->fetch();
        if (!$current) { http_response_code(404); die('Pengaduan tidak ditemukan.'); }
        if (in_array($current['status'], ['Selesai', 'Ditolak'], true)) $error = 'Pengaduan yang sudah ditutup tidak dapat diubah.';
        else {
            $update = $pdo->prepare('UPDATE complaints SET status = ?, tanggapan_akhir = ? WHERE id = ?');
            $update->execute([$status, $tanggapan !== '' ? $tanggapan : null, $id]);
            $log = $pdo->prepare('INSERT INTO complaint_logs (complaint_id, user_id, status_baru, catatan) VALUES (?, ?, ?, ?)');
            $log->execute([$id, $_SESSION['user']['id'], $status, $catatan !== '' ? $catatan : $tanggapan]);
            header('Location: detail.php?id=' . $id . '&sukses=Status pengaduan berhasil diperbarui'); exit;
        }
    }
}
$stmt = $pdo->prepare('SELECT c.*, cat.nama_kategori, w.nama AS nama_warga, p.nama AS nama_petugas FROM complaints c JOIN categories cat ON c.category_id = cat.id JOIN users w ON c.warga_id = w.id LEFT JOIN users p ON c.petugas_id = p.id WHERE c.id = ?'); $stmt->execute([$id]); $data = $stmt->fetch();
if (!$data) { http_response_code(404); die('Pengaduan tidak ditemukan.'); }
$logs = $pdo->prepare('SELECT l.*, u.nama, u.role FROM complaint_logs l JOIN users u ON l.user_id = u.id WHERE l.complaint_id = ? ORDER BY l.created_at ASC'); $logs->execute([$id]); $riwayat = $logs->fetchAll();
?>
<!DOCTYPE html><html lang="id"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Detail <?= e($data['nomor_tiket']) ?> - LaporCuy</title><link rel="stylesheet" href="../assets/style.css"></head>
<body><div class="app-shell"><header class="app-header"><a class="app-brand" href="dashboard.php"><img class="app-logo" src="../assets/img/logo-laporcuy-light.png" alt="LaporCuy"></a><a class="app-logout" href="dashboard.php">← Kembali ke dashboard</a></header><main class="app-main app-main-narrow">
<section class="app-page-heading app-detail-heading"><div><p class="app-eyebrow">RUANG KERJA ADMIN</p><h1><?= e($data['nomor_tiket']) ?></h1><p><?= e($data['judul']) ?></p></div><span class="app-status app-status-<?= e(strtolower($data['status'])) ?>"><?= e($data['status']) ?></span></section>
<?php if ($error): ?><div class="alert-error" role="alert"><?= e($error) ?></div><?php endif; ?><?php if (isset($_GET['sukses'])): ?><div class="alert-success" role="status"><?= e($_GET['sukses']) ?></div><?php endif; ?>
<section class="app-panel app-detail-panel"><div class="app-panel-heading"><div><h2>Informasi Laporan</h2><p>Admin dapat memantau sekaligus menindaklanjuti laporan ini.</p></div></div><dl class="app-detail-grid"><div><dt>Nama Pelapor</dt><dd><?= e($data['nama_warga']) ?></dd></div><div><dt>Kategori</dt><dd><?= e($data['nama_kategori']) ?></dd></div><div><dt>Lokasi</dt><dd><?= e($data['lokasi']) ?></dd></div><div><dt>Petugas</dt><dd><?= e($data['nama_petugas'] ?? 'Belum ditugaskan') ?></dd></div></dl><div class="app-description"><h3>Deskripsi Pengaduan</h3><p><?= nl2br(e($data['deskripsi'])) ?></p></div><?php if ($data['tanggapan_akhir']): ?><div class="app-response"><span class="app-eyebrow">TANGGAPAN RESMI</span><p><?= nl2br(e($data['tanggapan_akhir'])) ?></p></div><?php endif; ?><?php if ($data['lampiran_foto']): ?><div class="app-attachment"><h3>Lampiran Bukti</h3><a href="../uploads/bukti/<?= e($data['lampiran_foto']) ?>" target="_blank" rel="noopener"><img src="../uploads/bukti/<?= e($data['lampiran_foto']) ?>" alt="Foto bukti pengaduan"></a></div><?php endif; ?></section>
<?php if (!in_array($data['status'], ['Selesai', 'Ditolak'], true)): ?><section class="app-panel app-form-panel"><div class="app-panel-heading"><div><h2>Perbarui Tindak Lanjut</h2><p>Admin dapat membantu menyelesaikan laporan secara langsung.</p></div></div><form method="POST" class="app-form"><input type="hidden" name="csrf_token" value="<?= e(generate_csrf_token()) ?>"><label for="status">Status Baru</label><select id="status" name="status" required><option value="Diproses">Diproses</option><option value="Selesai">Selesai</option><option value="Ditolak">Ditolak</option></select><label for="catatan">Catatan Kronologi</label><textarea id="catatan" name="catatan" rows="3" placeholder="Tuliskan tindakan atau alasan penolakan..."></textarea><label for="tanggapan_akhir">Tanggapan Akhir <span class="app-optional">wajib saat Selesai</span></label><textarea id="tanggapan_akhir" name="tanggapan_akhir" rows="4" placeholder="Tulis tanggapan untuk warga..."></textarea><div class="app-form-actions"><button type="submit" class="app-button">Simpan Perubahan</button></div></form></section><?php else: ?><div class="alert-success" role="status">Pengaduan telah ditutup dengan status <?= e($data['status']) ?>.</div><?php endif; ?>
<section class="app-panel app-timeline-panel"><div class="app-panel-heading"><div><h2>Kronologi Laporan</h2><p>Riwayat perubahan status dan catatan.</p></div></div><div class="app-table-wrap"><table class="app-table"><thead><tr><th>Waktu</th><th>Status</th><th>Oleh</th><th>Catatan</th></tr></thead><tbody><?php foreach ($riwayat as $r): ?><tr><td><?= date('d M Y, H:i', strtotime($r['created_at'])) ?></td><td><span class="app-status app-status-<?= e(strtolower($r['status_baru'])) ?>"><?= e($r['status_baru']) ?></span></td><td><?= e($r['nama']) ?><small class="app-cell-subtitle"><?= e($r['role']) ?></small></td><td><?= e($r['catatan']) ?></td></tr><?php endforeach; ?></tbody></table></div></section>
</main></div></body></html>
