<?php
require_once dirname(__DIR__) . '/config/database.php';
require_once dirname(__DIR__) . '/includes/auth.php';

require_login();
$pdo = getDB();

// Statistik Ringkas
$totalArtikel = (int) $pdo->query('SELECT COUNT(*) FROM artikel')->fetchColumn();
$totalPublished = (int) $pdo->query("SELECT COUNT(*) FROM artikel WHERE status = 'published'")->fetchColumn();
$totalDraft = (int) $pdo->query("SELECT COUNT(*) FROM artikel WHERE status = 'draft'")->fetchColumn();
$totalPesan = (int) $pdo->query('SELECT COUNT(*) FROM pesan_kontak')->fetchColumn();

// Filter pencarian admin
$search = trim($_GET['q'] ?? '');
$statusFilter = trim($_GET['status'] ?? '');

$where = ['1=1'];
$params = [];

if ($search !== '') {
    $where[] = 'a.judul LIKE ?';
    $params[] = '%' . $search . '%';
}
if (in_array($statusFilter, ['published', 'draft'], true)) {
    $where[] = 'a.status = ?';
    $params[] = $statusFilter;
}

$sql = "
    SELECT a.id, a.judul, a.slug, a.status, a.views, a.created_at, a.gambar,
           k.nama AS kategori_nama,
           u.nama_lengkap AS penulis_nama
    FROM artikel a
    JOIN kategori_artikel k ON a.kategori_id = k.id
    JOIN users u ON a.penulis_id = u.id
    WHERE " . implode(' AND ', $where) . "
    ORDER BY a.created_at DESC
";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$artikelList = $stmt->fetchAll();

$flash = get_flash();
$adminTitle = 'Kelola Artikel';
$adminMenu = 'artikel';
include __DIR__ . '/includes/header.php';
?>

<?php if ($flash): ?>
    <div class="alert alert-<?= e($flash['type']) ?>"><?= e($flash['message']) ?></div>
<?php endif; ?>

<!-- Statistik -->
<div class="admin-stats">
    <div class="card stat-card">
        <span>Total Artikel</span>
        <strong><?= $totalArtikel ?></strong>
    </div>
    <div class="card stat-card">
        <span>Dipublikasikan</span>
        <strong><?= $totalPublished ?></strong>
    </div>
    <div class="card stat-card">
        <span>Draft</span>
        <strong><?= $totalDraft ?></strong>
    </div>
    <div class="card stat-card">
        <span>Pesan Masuk</span>
        <strong><?= $totalPesan ?></strong>
    </div>
</div>

<!-- Toolbar -->
<div class="card admin-panel">
    <div class="admin-toolbar">
        <form method="GET" action="index.php" class="admin-filter-form">
            <input type="text" name="q" value="<?= e($search) ?>" placeholder="Cari judul artikel..." class="form-control">
            <select name="status" class="form-control">
                <option value="">Semua Status</option>
                <option value="published" <?= $statusFilter === 'published' ? 'selected' : '' ?>>Published</option>
                <option value="draft" <?= $statusFilter === 'draft' ? 'selected' : '' ?>>Draft</option>
            </select>
            <button type="submit" class="btn btn-outline">Filter</button>
        </form>
        <a href="artikel-tambah.php" class="btn btn-primary">+ Tambah Artikel</a>
    </div>

    <div class="table-responsive">
        <table class="data-table">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Judul Artikel</th>
                    <th>Kategori</th>
                    <th>Status</th>
                    <th>Dibaca</th>
                    <th>Tanggal</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($artikelList)): ?>
                    <tr>
                        <td colspan="7" class="text-center">Belum ada artikel yang sesuai.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($artikelList as $idx => $row): ?>
                        <tr>
                            <td><?= $idx + 1 ?></td>
                            <td>
                                <strong><?= e($row['judul']) ?></strong>
                                <div class="text-muted small">Oleh <?= e($row['penulis_nama']) ?></div>
                            </td>
                            <td><span class="badge"><?= e($row['kategori_nama']) ?></span></td>
                            <td>
                                <span class="status-pill status-<?= e($row['status']) ?>">
                                    <?= $row['status'] === 'published' ? 'Published' : 'Draft' ?>
                                </span>
                            </td>
                            <td><?= (int) $row['views'] ?></td>
                            <td><?= e(format_tanggal_id($row['created_at'])) ?></td>
                            <td class="actions-cell">
                                <?php if ($row['status'] === 'published'): ?>
                                    <a href="<?= e(base_url('artikel-detail.php?slug=' . urlencode($row['slug']))) ?>" target="_blank" class="btn btn-xs btn-outline">Lihat</a>
                                <?php endif; ?>
                                <a href="artikel-edit.php?id=<?= (int) $row['id'] ?>" class="btn btn-xs btn-accent">Edit</a>
                                <form method="POST" action="artikel-hapus.php" class="inline-form" onsubmit="return confirm('Yakin ingin menghapus artikel ini?');">
                                    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                                    <input type="hidden" name="id" value="<?= (int) $row['id'] ?>">
                                    <button type="submit" class="btn btn-xs btn-danger">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
