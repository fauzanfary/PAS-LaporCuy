<?php
require '../config/db.php';
require '../includes/auth.php';
require_role('petugas');

$id = (int) ($_GET['id'] ?? 0);
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $action = $_POST['action'] ?? '';

    $check = $pdo->prepare('SELECT * FROM complaints WHERE id = ?');
    $check->execute([$id]);
    $complaint = $check->fetch();

    if (!$complaint) {
        http_response_code(404);
        die('Pengaduan tidak ditemukan.');
    }

    if ($action === 'assign') {
        $pdo->beginTransaction();
        $update = $pdo->prepare('UPDATE complaints SET petugas_id = ?, status = CASE WHEN status = \'Diajukan\' THEN \'Diproses\' ELSE status END WHERE id = ?');
        $update->execute([$_SESSION['user']['id'], $id]);
        $log = $pdo->prepare("INSERT INTO complaint_logs (complaint_id, user_id, status_baru, catatan) VALUES (?, ?, 'Diproses', 'Pengaduan ditugaskan kepada petugas.')");
        $log->execute([$id, $_SESSION['user']['id']]);
        $pdo->commit();
        header('Location: detail.php?id=' . $id . '&sukses=Pengaduan berhasil ditugaskan');
        exit;
    }

    if ($action === 'update_status') {
        $status = $_POST['status'] ?? '';
        $catatan = trim($_POST['catatan'] ?? '');
        $tanggapan = trim($_POST['tanggapan_akhir'] ?? '');
        $allowed = ['Diproses', 'Selesai', 'Ditolak'];

        if (!in_array($status, $allowed, true)) {
            $error = 'Status tidak valid.';
        } elseif ($status === 'Selesai' && $tanggapan === '') {
            $error = 'Tanggapan akhir wajib diisi untuk menyelesaikan pengaduan.';
        } else {
            $pdo->beginTransaction();
            $update = $pdo->prepare('UPDATE complaints SET petugas_id = ?, status = ?, tanggapan_akhir = ? WHERE id = ?');
            $update->execute([$_SESSION['user']['id'], $status, $tanggapan !== '' ? $tanggapan : null, $id]);
            $log = $pdo->prepare('INSERT INTO complaint_logs (complaint_id, user_id, status_baru, catatan) VALUES (?, ?, ?, ?)');
            $log->execute([$id, $_SESSION['user']['id'], $status, $catatan !== '' ? $catatan : 'Status pengaduan diperbarui oleh petugas.']);
            $pdo->commit();
            header('Location: detail.php?id=' . $id . '&sukses=Status pengaduan berhasil diperbarui');
            exit;
        }
    }
}

$stmt = $pdo->prepare("
    SELECT c.*, cat.nama_kategori, w.nama AS nama_warga, p.nama AS nama_petugas
    FROM complaints c
    JOIN categories cat ON c.category_id = cat.id
    JOIN users w ON c.warga_id = w.id
    LEFT JOIN users p ON c.petugas_id = p.id
    WHERE c.id = ?
");
$stmt->execute([$id]);
$data = $stmt->fetch();
if (!$data) {
    http_response_code(404);
    die('Pengaduan tidak ditemukan.');
}

$logs = $pdo->prepare("
    SELECT l.*, u.nama
    FROM complaint_logs l JOIN users u ON l.user_id = u.id
    WHERE l.complaint_id = ? ORDER BY l.created_at ASC
");
$logs->execute([$id]);
$riwayat = $logs->fetchAll();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Kelola Pengaduan - <?= e($data['nomor_tiket']) ?></title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
<div class="navbar">
    <strong>LaporWarga Tarakan (Petugas)</strong>
    <a href="dashboard.php">Kembali</a>
</div>
<div class="container">
    <h2><?= e($data['nomor_tiket']) ?></h2>
    <?php if ($error): ?><div class="alert-error"><?= e($error) ?></div><?php endif; ?>
    <?php if (isset($_GET['sukses'])): ?><div class="alert-success"><?= e($_GET['sukses']) ?></div><?php endif; ?>
    <p><strong>Warga:</strong> <?= e($data['nama_warga']) ?></p>
    <p><strong>Kategori:</strong> <?= e($data['nama_kategori']) ?></p>
    <p><strong>Lokasi:</strong> <?= e($data['lokasi']) ?></p>
    <p><strong>Judul:</strong> <?= e($data['judul']) ?></p>
    <p><strong>Deskripsi:</strong><br><?= nl2br(e($data['deskripsi'])) ?></p>
    <p><strong>Status:</strong> <span class="badge badge-<?= e($data['status']) ?>"><?= e($data['status']) ?></span></p>
    <p><strong>Petugas:</strong> <?= e($data['nama_petugas'] ?? 'Belum ditugaskan') ?></p>
    <?php if ($data['lampiran_foto']): ?>
        <img src="../uploads/bukti/<?= e($data['lampiran_foto']) ?>" alt="Lampiran bukti" style="max-width:350px;border-radius:6px;">
    <?php endif; ?>

    <?php if (!$data['petugas_id']): ?>
        <form method="POST">
            <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
            <input type="hidden" name="action" value="assign">
            <button type="submit">Ambil &amp; Tugaskan Pengaduan</button>
        </form>
    <?php else: ?>
        <h3>Perbarui Status</h3>
        <form method="POST">
            <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
            <input type="hidden" name="action" value="update_status">
            <label>Status Baru</label>
            <select name="status" required>
                <option value="Diproses">Diproses</option>
                <option value="Selesai">Selesai</option>
                <option value="Ditolak">Ditolak</option>
            </select>
            <label>Catatan Kronologi</label>
            <textarea name="catatan" rows="3"></textarea>
            <label>Tanggapan Akhir (wajib jika Selesai)</label>
            <textarea name="tanggapan_akhir" rows="3"><?= e($data['tanggapan_akhir'] ?? '') ?></textarea>
            <button type="submit">Simpan Perubahan</button>
        </form>
    <?php endif; ?>

    <h3>Kronologi</h3>
    <table>
        <thead><tr><th>Waktu</th><th>Status</th><th>Oleh</th><th>Catatan</th></tr></thead>
        <tbody>
        <?php foreach ($riwayat as $r): ?>
            <tr>
                <td><?= date('d/m/Y H:i', strtotime($r['created_at'])) ?></td>
                <td><?= e($r['status_baru']) ?></td>
                <td><?= e($r['nama']) ?></td>
                <td><?= e($r['catatan']) ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>
</body>
</html>
