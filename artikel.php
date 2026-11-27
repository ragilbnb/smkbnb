<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/functions.php';

$pdo = getDB();

// Filter & Pencarian
$search = trim($_GET['q'] ?? '');
$kategoriSlug = trim($_GET['kategori'] ?? '');
$page = max(1, (int) ($_GET['page'] ?? 1));
$perPage = 6;
$offset = ($page - 1) * $perPage;

// Ambil semua kategori untuk filter
$kategoriList = $pdo->query('SELECT id, nama, slug FROM kategori_artikel ORDER BY nama ASC')->fetchAll();

// Bangun query dinamis dengan prepared statement
$where = ["a.status = 'published'"];
$params = [];

if ($search !== '') {
    $where[] = '(a.judul LIKE ? OR a.ringkasan LIKE ? OR a.isi LIKE ?)';
    $like = '%' . $search . '%';
    $params[] = $like;
    $params[] = $like;
    $params[] = $like;
}

if ($kategoriSlug !== '') {
    $where[] = 'k.slug = ?';
    $params[] = $kategoriSlug;
}

$whereSql = implode(' AND ', $where);

// Hitung total artikel
$countStmt = $pdo->prepare("
    SELECT COUNT(*)
    FROM artikel a
    JOIN kategori_artikel k ON a.kategori_id = k.id
    WHERE $whereSql
");
$countStmt->execute($params);
$totalArtikel = (int) $countStmt->fetchColumn();
$totalPages = max(1, (int) ceil($totalArtikel / $perPage));
if ($page > $totalPages) {
    $page = $totalPages;
    $offset = ($page - 1) * $perPage;
}

// Ambil data artikel per halaman
$listSql = "
    SELECT a.id, a.judul, a.slug, a.ringkasan, a.gambar, a.created_at, a.views,
           k.nama AS kategori_nama, k.slug AS kategori_slug,
           u.nama_lengkap AS penulis_nama
    FROM artikel a
    JOIN kategori_artikel k ON a.kategori_id = k.id
    JOIN users u ON a.penulis_id = u.id
    WHERE $whereSql
    ORDER BY a.created_at DESC
    LIMIT $perPage OFFSET $offset
";
$listStmt = $pdo->prepare($listSql);
$listStmt->execute($params);
$artikelList = $listStmt->fetchAll();

$pageTitle = 'Berita & Artikel';
$activePage = 'artikel';
include __DIR__ . '/includes/header.php';
?>

<section class="page-header">
    <div class="container">
        <span class="section-tag">Publikasi Sekolah</span>
        <h1>Berita &amp; Artikel</h1>
        <p>Kabar terbaru seputar kegiatan, prestasi siswa, pengumuman akademik, dan info PPDB.</p>
    </div>
</section>

<section class="section">
    <div class="container">
        <!-- Bar Pencarian & Filter Kategori -->
        <form method="GET" action="<?= e(base_url('artikel.php')) ?>" class="filter-bar">
            <div class="filter-search">
                <input type="text" name="q" value="<?= e($search) ?>" placeholder="Cari judul atau topik artikel..." class="form-control">
            </div>
            <div class="filter-select">
                <select name="kategori" class="form-control">
                    <option value="">Semua Kategori</option>
                    <?php foreach ($kategoriList as $kat): ?>
                        <option value="<?= e($kat['slug']) ?>" <?= $kategoriSlug === $kat['slug'] ? 'selected' : '' ?>>
                            <?= e($kat['nama']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <button type="submit" class="btn btn-primary">Cari</button>
            <?php if ($search !== '' || $kategoriSlug !== ''): ?>
                <a href="<?= e(base_url('artikel.php')) ?>" class="btn btn-outline">Reset</a>
            <?php endif; ?>
        </form>

        <?php if (empty($artikelList)): ?>
            <div class="empty-state">
                <h3>Artikel tidak ditemukan</h3>
                <p>Coba gunakan kata kunci lain atau pilih kategori yang berbeda.</p>
                <a href="<?= e(base_url('artikel.php')) ?>" class="btn btn-primary">Lihat Semua Artikel</a>
            </div>
        <?php else: ?>
            <div class="cards-grid cards-3">
                <?php foreach ($artikelList as $item): ?>
                    <article class="card article-card">
                        <a href="<?= e(base_url('artikel-detail.php?slug=' . urlencode($item['slug']))) ?>" class="article-thumb">
                            <?php if (!empty($item['gambar'])): ?>
                                <img src="<?= e(base_url('uploads/artikel/' . $item['gambar'])) ?>" alt="<?= e($item['judul']) ?>">
                            <?php else: ?>
                                <div class="article-thumb-placeholder">
                                    <span><?= e($item['kategori_nama']) ?></span>
                                </div>
                            <?php endif; ?>
                        </a>
                        <div class="article-body">
                            <div class="article-meta">
                                <span class="badge"><?= e($item['kategori_nama']) ?></span>
                                <span><?= e(format_tanggal_id($item['created_at'])) ?></span>
                            </div>
                            <h3>
                                <a href="<?= e(base_url('artikel-detail.php?slug=' . urlencode($item['slug']))) ?>">
                                    <?= e($item['judul']) ?>
                                </a>
                            </h3>
                            <p><?= e(excerpt($item['ringkasan'], 125)) ?></p>
                            <div class="article-footer">
                                <small><?= (int) $item['views'] ?>x dibaca</small>
                                <a href="<?= e(base_url('artikel-detail.php?slug=' . urlencode($item['slug']))) ?>" class="card-link">Baca Selengkapnya &rarr;</a>
                            </div>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>

            <?php if ($totalPages > 1): ?>
                <nav class="pagination" aria-label="Navigasi Halaman Artikel">
                    <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                        <?php
                        $queryParams = array_filter([
                            'q'        => $search !== '' ? $search : null,
                            'kategori' => $kategoriSlug !== '' ? $kategoriSlug : null,
                            'page'     => $i,
                        ]);
                        $url = base_url('artikel.php?' . http_build_query($queryParams));
                        ?>
                        <a href="<?= e($url) ?>" class="page-link <?= $i === $page ? 'active' : '' ?>"><?= $i ?></a>
                    <?php endfor; ?>
                </nav>
            <?php endif; ?>
        <?php endif; ?>
    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
