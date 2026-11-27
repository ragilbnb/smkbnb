<?php
require_once dirname(__DIR__) . '/config/database.php';
require_once dirname(__DIR__) . '/includes/auth.php';

require_login();
$pdo = getDB();

$pesanList = $pdo->query('SELECT * FROM pesan_kontak ORDER BY created_at DESC')->fetchAll();

$adminTitle = 'Pesan Masuk';
$adminMenu = 'pesan';
include __DIR__ . '/includes/header.php';
?>

<div class="card admin-panel">
    <div class="table-responsive">
        <table class="data-table">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Pengirim</th>
                    <th>Subjek &amp; Pesan</th>
                    <th>Tanggal</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($pesanList)): ?>
                    <tr>
                        <td colspan="4" class="text-center">Belum ada pesan masuk.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($pesanList as $idx => $msg): ?>
                        <tr>
                            <td><?= $idx + 1 ?></td>
                            <td>
                                <strong><?= e($msg['nama']) ?></strong>
                                <div class="text-muted small"><?= e($msg['email']) ?></div>
                            </td>
                            <td>
                                <strong><?= e($msg['subjek']) ?></strong>
                                <p class="small"><?= nl2br(e($msg['pesan'])) ?></p>
                            </td>
                            <td><?= e(format_tanggal_id($msg['created_at'])) ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
