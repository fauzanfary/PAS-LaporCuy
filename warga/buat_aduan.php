<?php
require '../config/db.php';
require '../includes/auth.php';
require_role('warga');

$categories = $pdo->query('SELECT * FROM categories ORDER BY nama_kategori')->fetchAll();
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $judul = trim($_POST['judul'] ?? '');
    $category_id = (int) ($_POST['category_id'] ?? 0);
    $lokasi = trim($_POST['lokasi'] ?? '');
    $deskripsi = trim($_POST['deskripsi'] ?? '');
    $namaFile = null;

    if ($judul === '' || $category_id === 0 || $lokasi === '' || $deskripsi === '') {
        $error = 'Semua kolom wajib diisi.';
    } else {
        $categoryStmt = $pdo->prepare('SELECT id FROM categories WHERE id = ?');
        $categoryStmt->execute([$category_id]);
        if (!$categoryStmt->fetch()) {
            $error = 'Kategori tidak valid.';
        }
    }

    if ($error === '' && isset($_FILES['foto']) && $_FILES['foto']['error'] !== UPLOAD_ERR_NO_FILE) {
        $file = $_FILES['foto'];
        $maxSize = 2 * 1024 * 1024;
        $allowedMime = ['image/jpeg', 'image/png'];

        if ($file['error'] !== UPLOAD_ERR_OK) {
            $error = 'Terjadi kesalahan saat mengunggah file.';
        } elseif (!is_uploaded_file($file['tmp_name'])) {
            $error = 'File upload tidak valid.';
        } else {
            $finfo = finfo_open(FILEINFO_MIME_TYPE);
            $mime = finfo_file($finfo, $file['tmp_name']);
            finfo_close($finfo);

            if (!in_array($mime, $allowedMime, true)) {
                $error = 'Format file ditolak. Hanya diperbolehkan gambar JPG atau PNG.';
            } elseif ($file['size'] > $maxSize) {
                $error = 'Ukuran file melebihi batas maksimal 2 MB.';
            } else {
                $ext = $mime === 'image/png' ? 'png' : 'jpg';
                $namaFile = 'bukti_' . time() . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
                if (!move_uploaded_file($file['tmp_name'], '../uploads/bukti/' . $namaFile)) {
                    $error = 'File gagal disimpan.';
                    $namaFile = null;
                }
            }
        }
    }

    if ($error === '') {
        $nomorTiket = 'ADU-' . date('Y') . '-' . strtoupper(bin2hex(random_bytes(3)));
        $stmt = $pdo->prepare("
            INSERT INTO complaints
            (nomor_tiket, warga_id, category_id, judul, deskripsi, lokasi, lampiran_foto, status)
            VALUES (?, ?, ?, ?, ?, ?, ?, 'Diajukan')
        ");
        $stmt->execute([
            $nomorTiket,
            $_SESSION['user']['id'],
            $category_id,
            $judul,
            $deskripsi,
            $lokasi,
            $namaFile,
        ]);
        $complaintId = (int) $pdo->lastInsertId();

        $logStmt = $pdo->prepare("
            INSERT INTO complaint_logs (complaint_id, user_id, status_baru, catatan)
            VALUES (?, ?, 'Diajukan', 'Pengaduan dibuat oleh warga.')
        ");
        $logStmt->execute([$complaintId, $_SESSION['user']['id']]);

        header('Location: dashboard.php?sukses=' . urlencode($nomorTiket));
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Buat Pengaduan - LaporWarga Tarakan</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
<div class="navbar">
    <strong>LaporWarga Tarakan</strong>
    <a href="dashboard.php">Kembali ke Dashboard</a>
</div>
<div class="container">
    <h2>Buat Pengaduan Baru</h2>
    <?php if ($error): ?>
        <div class="alert-error"><?= e($error) ?></div>
    <?php endif; ?>
    <form method="POST" enctype="multipart/form-data">
        <label>Judul Pengaduan</label>
        <input type="text" name="judul" required value="<?= e($_POST['judul'] ?? '') ?>">
        <label>Kategori</label>
        <select name="category_id" required>
            <option value="">-- Pilih Kategori --</option>
            <?php foreach ($categories as $cat): ?>
                <option value="<?= (int) $cat['id'] ?>" <?= (isset($_POST['category_id']) && (int) $_POST['category_id'] === (int) $cat['id']) ? 'selected' : '' ?>><?= e($cat['nama_kategori']) ?></option>
            <?php endforeach; ?>
        </select>
        <label>Lokasi Kejadian</label>
        <input type="text" name="lokasi" required value="<?= e($_POST['lokasi'] ?? '') ?>">
        <label>Deskripsi Lengkap</label>
        <textarea name="deskripsi" rows="4" required><?= e($_POST['deskripsi'] ?? '') ?></textarea>
        <label>Lampiran Foto Bukti (Opsional, JPG/PNG, Maks 2 MB)</label>
        <input type="file" name="foto" accept=".jpg,.jpeg,.png,image/jpeg,image/png">
        <button type="submit">Kirim Pengaduan</button>
    </form>
</div>
</body>
</html>
