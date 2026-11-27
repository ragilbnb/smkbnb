<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/functions.php';

$pdo = getDB();
$slug = trim($_GET['slug'] ?? '');

if ($slug === '') {
    header('Location: ' . base_url('artikel.php'));
    exit;
}

$stmt = $pdo->prepare("
    SELECT a.*, k.nama AS kategori_nama, k.slug AS kategori_slug, u.nama_lengkap AS penulis_nama
    FROM artikel a
    JOIN kategori_artikel k ON a.kategori_id = k.id
    JOIN users u ON a.penulis_id = u.id
    WHERE a.slug = ? AND a.status = 'published'
    LIMIT 1
");
$stmt->execute([$slug]);
$artikel = $stmt->fetch();

if (!$artikel) {
    http_response_code(404);
    $pageTitle = 'Artikel Tidak Ditemukan';
    $activePage = 'artikel';
    include __DIR__ . '/includes/header.php';
    echo '<section class="section"><div class="container empty-state"><h2>Artikel Tidak Ditemukan</h2><p>Artikel yang Anda cari mungkin telah dihapus atau belum dipublikasikan.</p><a href="' . e(base_url('artikel.php')) . '" class="btn btn-primary">Kembali ke Daftar Artikel</a></div></section>';
    include __DIR__ . '/includes/footer.php';
    exit;
}

// Tambah jumlah pembaca
$updateView = $pdo->prepare('UPDATE artikel SET views = views + 1 WHERE id = ?');
$updateView->execute([$artikel['id']]);
$artikel['views']++;

// Ambil 4 artikel terkait
$relatedStmt = $pdo->prepare("
    SELECT a.judul, a.slug, a.created_at, k.nama AS kategori_nama
    FROM artikel a
    JOIN kategori_artikel k ON a.kategori_id = k.id
    WHERE a.status = 'published' AND a.id != ?
    ORDER BY (a.kategori_id = ?) DESC, a.created_at DESC
    LIMIT 4
");
$relatedStmt->execute([$artikel['id'], $artikel['kategori_id']]);
$artikelTerkait = $relatedStmt->fetchAll();

$pageTitle = $artikel['judul'];
$activePage = 'artikel';
include __DIR__ . '/includes/header.php';
?>

<section class="section">
    <div class="container article-detail-layout">
        <article class="article-detail-main card">
            <div class="breadcrumb">
                <a href="<?= e(base_url('index.php')) ?>">Beranda</a> &rsaquo;
                <a href="<?= e(base_url('artikel.php')) ?>">Artikel</a> &rsaquo;
                <span><?= e($artikel['kategori_nama']) ?></span>
            </div>

            <div class="article-detail-meta">
                <span class="badge"><?= e($artikel['kategori_nama']) ?></span>
                <span><?= e(format_tanggal_id($artikel['created_at'])) ?></span>
                <span>Oleh <strong><?= e($artikel['penulis_nama']) ?></strong></span>
                <span><?= (int) $artikel['views'] ?>x dibaca</span>
            </div>

            <h1 class="article-detail-title"><?= e($artikel['judul']) ?></h1>

            <?php if (!empty($artikel['gambar'])): ?>
                <div class="article-detail-image">
                    <img src="<?= e(base_url('uploads/artikel/' . $artikel['gambar'])) ?>" alt="<?= e($artikel['judul']) ?>">
                </div>
            <?php endif; ?>

            <p class="article-lead"><?= e($artikel['ringkasan']) ?></p>

            <div class="article-content">
                <?= nl2br(e($artikel['isi'])) ?>
            </div>

            <div class="article-detail-actions">
                <a href="<?= e(base_url('artikel.php')) ?>" class="btn btn-outline">&larr; Kembali ke Semua Artikel</a>
            </div>
        </article>

        <aside class="article-sidebar">
            <div class="card sidebar-box">
                <h3>Artikel Terkait</h3>
                <?php if (empty($artikelTerkait)): ?>
                    <p class="text-muted">Belum ada artikel lainnya.</p>
                <?php else: ?>
                    <ul class="related-list">
                        <?php foreach ($artikelTerkait as $rel): ?>
                            <li>
                                <a href="<?= e(base_url('artikel-detail.php?slug=' . urlencode($rel['slug']))) ?>">
                                    <strong><?= e($rel['judul']) ?></strong>
                                    <small><?= e($rel['kategori_nama']) ?> &bull; <?= e(format_tanggal_id($rel['created_at'])) ?></small>
                                </a>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>
            </div>

            <div class="card sidebar-box sidebar-cta">
                <h3>Info PPDB 2026/2027</h3>
                <p>Ingin mendaftar atau bertanya seputar program keahlian di SMK Bangun Nusa Bangsa?</p>
                <a href="<?= e(base_url('kontak.php')) ?>" class="btn btn-accent btn-block">Hubungi Kami</a>
            </div>
        </aside>
    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
