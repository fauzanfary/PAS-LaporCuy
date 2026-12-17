<?php
require '../config/db.php';
require '../includes/auth.php';
require_role('admin');

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf_token();
    if (($_POST['action'] ?? '') !== 'assign_petugas') {
        http_response_code(400);
        die('Aksi tidak dikenali.');
    }

    $complaintId = (int) ($_POST['complaint_id'] ?? 0);
    $petugasId = (int) ($_POST['petugas_id'] ?? 0);
    if ($complaintId < 1 || $petugasId < 1) {
        $error = 'Pilih pengaduan dan akun petugas yang valid.';
    } else {
        try {
            $pdo->beginTransaction();
            $complaintStmt = $pdo->prepare('SELECT id, status FROM complaints WHERE id = ? FOR UPDATE');
            $complaintStmt->execute([$complaintId]);
            $complaint = $complaintStmt->fetch();

            $petugasStmt = $pdo->prepare("SELECT id, nama FROM users WHERE id = ? AND role = 'petugas'");
            $petugasStmt->execute([$petugasId]);
            $petugas = $petugasStmt->fetch();

            if (!$complaint) {
                $pdo->rollBack();
                $error = 'Pengaduan tidak ditemukan.';
            } elseif (!$petugas) {
                $pdo->rollBack();
                $error = 'Akun petugas yang dipilih tidak valid.';
            } elseif (!in_array($complaint['status'], ['Diajukan', 'Diproses'], true)) {
                $pdo->rollBack();
                $error = 'Pengaduan yang sudah selesai atau ditolak tidak dapat ditugaskan ulang.';
            } else {
                $newStatus = $complaint['status'] === 'Diajukan' ? 'Diproses' : $complaint['status'];
                $update = $pdo->prepare('UPDATE complaints SET petugas_id = ?, status = ? WHERE id = ?');
                $update->execute([$petugasId, $newStatus, $complaintId]);

                $note = 'Admin menugaskan pengaduan kepada ' . $petugas['nama'] . '.';
                $log = $pdo->prepare('INSERT INTO complaint_logs (complaint_id, user_id, status_baru, catatan) VALUES (?, ?, ?, ?)');
                $log->execute([$complaintId, $_SESSION['user']['id'], $newStatus, $note]);
                $pdo->commit();

                $success = 'Pengaduan berhasil ditugaskan kepada ' . $petugas['nama'] . '.';
            }
        } catch (Throwable $exception) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            throw $exception;
        }
    }
}

$petugasList = $pdo->query("SELECT id, nama FROM users WHERE role = 'petugas' ORDER BY nama")->fetchAll();
$counts = [
    'total' => (int) $pdo->query('SELECT COUNT(*) FROM complaints')->fetchColumn(),
    'diajukan' => (int) $pdo->query("SELECT COUNT(*) FROM complaints WHERE status = 'Diajukan'")->fetchColumn(),
    'diproses' => (int) $pdo->query("SELECT COUNT(*) FROM complaints WHERE status = 'Diproses'")->fetchColumn(),
    'selesai' => (int) $pdo->query("SELECT COUNT(*) FROM complaints WHERE status = 'Selesai'")->fetchColumn(),
    'ditolak' => (int) $pdo->query("SELECT COUNT(*) FROM complaints WHERE status = 'Ditolak'")->fetchColumn(),
];
$complaints = $pdo->query("
    SELECT c.*, cat.nama_kategori, w.nama AS nama_warga, p.nama AS nama_petugas
    FROM complaints c
    JOIN categories cat ON c.category_id = cat.id
    JOIN users w ON c.warga_id = w.id
    LEFT JOIN users p ON c.petugas_id = p.id
    ORDER BY c.created_at DESC
")->fetchAll();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Ringkasan Pengaduan - LaporCuy Tarakan</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
<div class="admin-shell">
    <header class="admin-topbar">
        <a class="admin-brand" href="dashboard.php" aria-label="LaporCuy Tarakan, dashboard admin">
            <img class="admin-logo" src="../assets/img/logo-laporcuy-light.png" alt="LaporCuy">
        </a>
        <div class="admin-topbar-actions">
            <span class="admin-user">
                <span><small>Masuk sebagai</small><strong><?= e($_SESSION['user']['nama']) ?></strong></span>
                <span class="admin-avatar" aria-hidden="true"><?= e(strtoupper(substr($_SESSION['user']['nama'], 0, 1))) ?></span>
            </span>
            <a class="admin-logout" href="../logout.php">Keluar</a>
        </div>
    </header>

    <main class="admin-main">
        <?php if ($error): ?><div class="alert-error" role="alert"><?= e($error) ?></div><?php endif; ?>
        <?php if ($success): ?><div class="alert-success" role="status"><?= e($success) ?></div><?php endif; ?>
        <?php if (!$petugasList): ?><div class="alert-error" role="alert">Belum ada akun petugas. Tambahkan akun dengan peran Petugas melalui menu Kelola Data sebelum menugaskan pengaduan.</div><?php endif; ?>
        <section class="admin-welcome">
            <div>
                <p class="admin-eyebrow">DASHBOARD ADMINISTRATOR</p>
                <h1>Ringkasan Pengaduan</h1>
                <p class="admin-welcome-copy">Pantau laporan warga dan tindak lanjutnya dalam satu tempat.</p>
            </div>
            <a class="admin-primary-link" href="kelola.php">
                <span aria-hidden="true">＋</span> Kelola Data
            </a>
        </section>

        <section class="admin-stats" aria-label="Ringkasan status pengaduan">
            <article class="admin-stat-card admin-stat-total">
                <div class="admin-stat-heading"><span>Total Pengaduan</span><span class="admin-stat-icon" aria-hidden="true">▤</span></div>
                <strong><?= number_format($counts['total'], 0, ',', '.') ?></strong>
                <small>Seluruh laporan masuk</small>
            </article>
            <article class="admin-stat-card admin-stat-submitted">
                <div class="admin-stat-heading"><span>Diajukan</span><span class="admin-stat-icon" aria-hidden="true">＋</span></div>
                <strong><?= number_format($counts['diajukan'], 0, ',', '.') ?></strong>
                <small>Menunggu tindak lanjut</small>
            </article>
            <article class="admin-stat-card admin-stat-progress">
                <div class="admin-stat-heading"><span>Diproses</span><span class="admin-stat-icon" aria-hidden="true">↻</span></div>
                <strong><?= number_format($counts['diproses'], 0, ',', '.') ?></strong>
                <small>Sedang ditangani petugas</small>
            </article>
            <article class="admin-stat-card admin-stat-complete">
                <div class="admin-stat-heading"><span>Selesai</span><span class="admin-stat-icon" aria-hidden="true">✓</span></div>
                <strong><?= number_format($counts['selesai'], 0, ',', '.') ?></strong>
                <small>Telah ditindaklanjuti</small>
            </article>
        </section>

        <section class="admin-report">
            <div class="admin-report-heading">
                <div>
                    <p class="admin-eyebrow">MONITORING</p>
                    <h2>Seluruh Pengaduan</h2>
                    <p>Data laporan warga dan status penanganan terkini.</p>
                </div>
                <div class="admin-report-tools">
                    <label class="admin-search">
                        <span class="admin-visually-hidden">Cari pengaduan</span>
                        <span aria-hidden="true">⌕</span>
                        <input type="search" id="complaint-search" placeholder="Cari tiket, warga, judul...">
                    </label>
                    <label class="admin-visually-hidden" for="status-filter">Filter berdasarkan status</label>
                    <select class="admin-filter" id="status-filter">
                        <option value="">Semua status</option>
                        <option value="Diajukan">Diajukan</option>
                        <option value="Diproses">Diproses</option>
                        <option value="Selesai">Selesai</option>
                        <option value="Ditolak">Ditolak</option>
                    </select>
                </div>
            </div>

            <div class="admin-table-wrap">
                <table class="admin-table" id="complaints-table">
                    <thead>
                        <tr>
                            <th scope="col">Nomor Tiket</th>
                            <th scope="col">Pelapor</th>
                            <th scope="col">Kategori &amp; Judul</th>
                            <th scope="col">Petugas</th>
                            <th scope="col">Status</th>
                            <th scope="col">Penugasan</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($complaints as $row): ?>
                        <tr data-status="<?= e($row['status']) ?>" data-search="<?= e(strtolower($row['nomor_tiket'] . ' ' . $row['nama_warga'] . ' ' . $row['nama_kategori'] . ' ' . $row['judul'] . ' ' . ($row['nama_petugas'] ?? ''))) ?>">
                            <td><span class="admin-ticket"><?= e($row['nomor_tiket']) ?></span></td>
                            <td><?= e($row['nama_warga']) ?></td>
                            <td>
                                <span class="admin-category"><?= e($row['nama_kategori']) ?></span>
                                <span class="admin-complaint-title"><?= e($row['judul']) ?></span>
                            </td>
                            <td><a class="admin-text-link" href="detail.php?id=<?= (int) $row['id'] ?>"><?= e($row['nama_petugas'] ?? 'Belum ditugaskan') ?></a></td>
                            <td><span class="admin-status admin-status-<?= e(strtolower($row['status'])) ?>"><?= e($row['status']) ?></span></td>
                            <td>
                                <a class="admin-text-link" href="detail.php?id=<?= (int) $row['id'] ?>">Buka detail</a>
                                <?php if (in_array($row['status'], ['Diajukan', 'Diproses'], true) && $petugasList): ?>
                                    <form method="POST" class="admin-assignment-form">
                                        <input type="hidden" name="csrf_token" value="<?= e(generate_csrf_token()) ?>">
                                        <input type="hidden" name="action" value="assign_petugas">
                                        <input type="hidden" name="complaint_id" value="<?= (int) $row['id'] ?>">
                                        <label class="admin-visually-hidden" for="petugas-<?= (int) $row['id'] ?>">Pilih petugas untuk <?= e($row['nomor_tiket']) ?></label>
                                        <select id="petugas-<?= (int) $row['id'] ?>" name="petugas_id" required>
                                            <option value="">Pilih petugas</option>
                                            <?php foreach ($petugasList as $staff): ?>
                                                <option value="<?= (int) $staff['id'] ?>" <?= (int) $row['petugas_id'] === (int) $staff['id'] ? 'selected' : '' ?>><?= e($staff['nama']) ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                        <button type="submit"><?= $row['petugas_id'] ? 'Ubah' : 'Tugaskan' ?></button>
                                    </form>
                                <?php elseif (!$petugasList): ?>
                                    <span class="admin-assignment-note">Belum ada akun petugas</span>
                                <?php else: ?>
                                    <span class="admin-assignment-note">Tiket ditutup</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
                <div class="admin-empty" id="empty-state" <?= $complaints ? 'hidden' : '' ?>>
                    <span aria-hidden="true">▤</span>
                    <strong><?= $complaints ? 'Tidak ada hasil yang cocok' : 'Belum ada pengaduan' ?></strong>
                    <p><?= $complaints ? 'Coba ubah kata kunci atau filter status.' : 'Pengaduan warga akan tampil di halaman ini.' ?></p>
                </div>
            </div>
            <footer class="admin-report-footer">
                <span id="result-count"><?= count($complaints) ?> pengaduan</span>
                <span>Data diperbarui setiap kali halaman dimuat</span>
            </footer>
        </section>
        <footer class="admin-page-footer">LaporCuy Tarakan <span>·</span> Sistem Pengaduan dan Tindak Lanjut Masyarakat</footer>
    </main>
</div>
<script>
    (function () {
        var search = document.getElementById('complaint-search');
        var filter = document.getElementById('status-filter');
        var rows = Array.prototype.slice.call(document.querySelectorAll('#complaints-table tbody tr'));
        var emptyState = document.getElementById('empty-state');
        var resultCount = document.getElementById('result-count');

        function applyFilters() {
            var query = search.value.trim().toLowerCase();
            var status = filter.value;
            var visible = 0;

            rows.forEach(function (row) {
                var matchesQuery = row.getAttribute('data-search').indexOf(query) !== -1;
                var matchesStatus = !status || row.getAttribute('data-status') === status;
                var show = matchesQuery && matchesStatus;
                row.hidden = !show;
                if (show) visible += 1;
            });

            emptyState.hidden = visible !== 0;
            resultCount.textContent = visible + ' pengaduan';
        }

        search.addEventListener('input', applyFilters);
        filter.addEventListener('change', applyFilters);
    }());
</script>
</body>
</html>
