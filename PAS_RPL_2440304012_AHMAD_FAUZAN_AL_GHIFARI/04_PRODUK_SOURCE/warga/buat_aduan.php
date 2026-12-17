<?php
require '../config/db.php';
require '../includes/auth.php';
require_role('warga');

$categories = $pdo->query('SELECT * FROM categories ORDER BY nama_kategori')->fetchAll();
$error = '';
$uploadedPath = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf_token();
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
            if ($finfo === false) {
                $error = 'Server tidak dapat memvalidasi tipe file.';
            } else {
                $mime = finfo_file($finfo, $file['tmp_name']);
                unset($finfo);

                if (!is_string($mime) || !in_array($mime, $allowedMime, true)) {
                    $error = 'Format file ditolak. Hanya diperbolehkan gambar JPG atau PNG.';
                } elseif ($file['size'] > $maxSize) {
                    $error = 'Ukuran file melebihi batas maksimal 2 MB.';
                } else {
                    $ext = $mime === 'image/png' ? 'png' : 'jpg';
                    $namaFile = 'bukti_' . time() . '_' . bin2hex(random_bytes(12)) . '.' . $ext;
                    $uploadedPath = __DIR__ . '/../uploads/bukti/' . $namaFile;
                    if (!move_uploaded_file($file['tmp_name'], $uploadedPath)) {
                        $error = 'File gagal disimpan.';
                        $namaFile = null;
                        $uploadedPath = null;
                    }
                }
            }
        }
    }

    if ($error === '') {
        try {
            $pdo->beginTransaction();

            $temporaryTicket = 'TMP-' . bin2hex(random_bytes(12));
            $stmt = $pdo->prepare("
                INSERT INTO complaints
                (nomor_tiket, warga_id, category_id, judul, deskripsi, lokasi, lampiran_foto, status)
                VALUES (?, ?, ?, ?, ?, ?, ?, 'Diajukan')
            ");
            $stmt->execute([
                $temporaryTicket,
                $_SESSION['user']['id'],
                $category_id,
                $judul,
                $deskripsi,
                $lokasi,
                $namaFile,
            ]);
            $complaintId = (int) $pdo->lastInsertId();

            $nomorTiket = 'ADU-' . date('Y') . '-' . str_pad((string) $complaintId, 5, '0', STR_PAD_LEFT);
            $ticketUpdate = $pdo->prepare('UPDATE complaints SET nomor_tiket = ? WHERE id = ?');
            $ticketUpdate->execute([$nomorTiket, $complaintId]);
            if ($ticketUpdate->rowCount() !== 1) {
                throw new RuntimeException('Nomor tiket gagal ditetapkan.');
            }

            $logStmt = $pdo->prepare("
                INSERT INTO complaint_logs (complaint_id, user_id, status_baru, catatan)
                VALUES (?, ?, 'Diajukan', 'Pengaduan dibuat oleh warga.')
            ");
            $logStmt->execute([$complaintId, $_SESSION['user']['id']]);
            $pdo->commit();
        } catch (Throwable $exception) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            if ($uploadedPath !== null && is_file($uploadedPath) && !unlink($uploadedPath)) {
                error_log('Gagal menghapus lampiran yatim setelah transaksi pengaduan gagal: ' . $uploadedPath);
            }
            throw $exception;
        }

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
    <title>Buat Pengaduan - LaporCuy Tarakan</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
<div class="app-shell">
<header class="app-header">
    <a class="app-brand" href="dashboard.php" aria-label="LaporCuy, portal warga"><img class="app-logo" src="../assets/img/logo-laporcuy-light.png" alt="LaporCuy"></a>
    <a class="app-logout" href="dashboard.php">← Kembali ke pengaduan</a>
</header>
<main class="app-main app-main-narrow app-main-form">
    <section class="app-page-heading"><div><p class="app-eyebrow">LAPORAN BARU</p><h1>Buat Pengaduan</h1><p>Jelaskan masalah dengan lengkap agar petugas dapat menindaklanjuti.</p></div></section>
    <section class="app-panel app-form-panel">
        <?php if ($error): ?><div class="alert-error" role="alert"><?= e($error) ?></div><?php endif; ?>
        <form method="POST" enctype="multipart/form-data" class="app-form">
            <input type="hidden" name="csrf_token" value="<?= e(generate_csrf_token()) ?>">
            <div class="app-form-section"><h2>Informasi Pengaduan</h2><p>Kolom bertanda wajib harus diisi.</p></div>
            <label for="judul">Judul Pengaduan <span class="app-required">*</span></label>
            <input id="judul" type="text" name="judul" required maxlength="150" value="<?= e($_POST['judul'] ?? '') ?>" placeholder="Contoh: Lampu jalan mati di sekitar rumah">
            <label for="category_id">Kategori <span class="app-required">*</span></label>
            <select id="category_id" name="category_id" required>
                <option value="">Pilih kategori pengaduan</option>
                <?php foreach ($categories as $cat): ?>
                    <option value="<?= (int) $cat['id'] ?>" <?= (isset($_POST['category_id']) && (int) $_POST['category_id'] === (int) $cat['id']) ? 'selected' : '' ?>><?= e($cat['nama_kategori']) ?></option>
                <?php endforeach; ?>
            </select>
            <label for="lokasi">Lokasi Kejadian <span class="app-required">*</span></label>
            <input id="lokasi" type="text" name="lokasi" required maxlength="255" value="<?= e($_POST['lokasi'] ?? '') ?>" placeholder="Nama jalan, RT/RW, atau patokan lokasi">
            <label for="deskripsi">Deskripsi Lengkap <span class="app-required">*</span></label>
            <textarea id="deskripsi" name="deskripsi" rows="5" required placeholder="Ceritakan kejadian, waktu, dan dampaknya..."><?= e($_POST['deskripsi'] ?? '') ?></textarea>
            <label for="foto">Foto Bukti <span class="app-optional">Opsional</span></label>
            <div class="app-upload-field"><input id="foto" type="file" name="foto" accept=".jpg,.jpeg,.png,image/jpeg,image/png"><small>Format JPG atau PNG, ukuran maksimal 2 MB.</small></div>
            <div class="app-form-actions"><a class="app-secondary-link" href="dashboard.php">Batal</a><button type="submit" class="app-button">Kirim Pengaduan <span aria-hidden="true">→</span></button></div>
        </form>
    </section>
    <footer class="app-footer">Informasi laporan digunakan untuk keperluan tindak lanjut pengaduan.</footer>
</main>
</div>
</body>
</html>
