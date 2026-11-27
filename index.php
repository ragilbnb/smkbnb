<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/functions.php';

$pdo = getDB();

// Ambil 3 artikel terbaru yang berstatus published
$stmt = $pdo->prepare("
    SELECT a.id, a.judul, a.slug, a.ringkasan, a.gambar, a.created_at, a.views,
           k.nama AS kategori_nama, k.slug AS kategori_slug,
           u.nama_lengkap AS penulis_nama
    FROM artikel a
    JOIN kategori_artikel k ON a.kategori_id = k.id
    JOIN users u ON a.penulis_id = u.id
    WHERE a.status = 'published'
    ORDER BY a.created_at DESC
    LIMIT 3
");
$stmt->execute();
$artikelTerbaru = $stmt->fetchAll();

$pageTitle = 'Beranda';
$activePage = 'beranda';
include __DIR__ . '/includes/header.php';
?>

<!-- Hero Section -->
<section class="hero">
    <div class="container hero-grid">
        <div class="hero-content">
            <span class="hero-badge">SMK Pusat Keunggulan &bull; Terakreditasi A</span>
            <h1>Membangun Generasi Vokasi Unggul, Kompeten &amp; Siap Kerja</h1>
            <p>
                SMK Bangun Nusa Bangsa memadukan kurikulum berbasis industri, fasilitas praktik modern, dan pembinaan karakter untuk mempersiapkan lulusan menghadapi tantangan era digital dan dunia kerja global.
            </p>
            <div class="hero-actions">
                <a href="<?= e(base_url('jurusan.php')) ?>" class="btn btn-accent btn-lg">Lihat Program Keahlian</a>
                <a href="<?= e(base_url('artikel.php')) ?>" class="btn btn-outline-light btn-lg">Berita &amp; Artikel</a>
            </div>
        </div>
        <div class="hero-card">
            <div class="hero-card-header">
                <span class="dot-live"></span> Informasi PPDB 2026/2027
            </div>
            <h3>Pendaftaran Siswa Baru Telah Dibuka</h3>
            <p>Dapatkan kesempatan beasiswa prestasi akademik, olahraga, dan tahfidz hingga 100% biaya pendidikan.</p>
            <ul class="hero-checklist">
                <li>4 Kompetensi Keahlian Favorit</li>
                <li>Guru &amp; Instruktur Bersertifikat Industri</li>
                <li>Penyaluran Kerja melalui BKK Sekolah</li>
            </ul>
            <a href="<?= e(base_url('kontak.php')) ?>" class="btn btn-primary btn-block">Hubungi Panitia PPDB</a>
        </div>
    </div>
</section>

<!-- Statistik Sekolah -->
<section class="stats-bar">
    <div class="container stats-grid">
        <div class="stat-item">
            <strong>4</strong>
            <span>Kompetensi Keahlian</span>
        </div>
        <div class="stat-item">
            <strong>1.250+</strong>
            <span>Siswa Aktif</span>
        </div>
        <div class="stat-item">
            <strong>45+</strong>
            <span>Mitra Industri (DUDI)</span>
        </div>
        <div class="stat-item">
            <strong>95%</strong>
            <span>Lulusan Terserap Kerja</span>
        </div>
    </div>
</section>

<!-- Sambutan Kepala Sekolah -->
<section class="section">
    <div class="container welcome-grid">
        <div class="welcome-visual">
            <div class="welcome-box">
                <div class="welcome-monogram">BNB</div>
                <p class="welcome-quote">"Pendidikan vokasi bukan sekadar mencetak tenaga kerja, melainkan membentuk inovator yang berintegritas."</p>
                <div class="welcome-author">
                    <strong>Drs. H. Ahmad Fauzi, M.Pd.</strong>
                    <span>Kepala SMK Bangun Nusa Bangsa</span>
                </div>
            </div>
        </div>
        <div class="welcome-text">
            <span class="section-tag">Sambutan Kepala Sekolah</span>
            <h2>Selamat Datang di Portal Resmi SMK Bangun Nusa Bangsa</h2>
            <p>
                Puji syukur kita panjatkan ke hadirat Tuhan Yang Maha Esa atas rahmat dan karunia-Nya. Website ini hadir sebagai jendela informasi bagi siswa, orang tua, alumni, serta mitra industri untuk mengenal lebih dekat aktivitas akademik dan prestasi sekolah kami.
            </p>
            <p>
                Melalui pembelajaran berbasis proyek (<em>Teaching Factory</em>) dan kerja sama erat dengan dunia usaha dan dunia industri, kami terus berinovasi memastikan setiap lulusan memiliki kompetensi teknis yang relevan dan karakter yang tangguh.
            </p>
            <a href="<?= e(base_url('profil.php')) ?>" class="btn btn-primary">Selengkapnya Tentang Kami</a>
        </div>
    </div>
</section>

<!-- Kompetensi Keahlian -->
<section class="section section-alt">
    <div class="container">
        <div class="section-header">
            <span class="section-tag">Program Unggulan</span>
            <h2>Kompetensi Keahlian</h2>
            <p>Pilih bidang keahlian sesuai minat dan bakat untuk masa depan karier yang cerah.</p>
        </div>
        <div class="cards-grid cards-4">
            <article class="card jurusan-card">
                <div class="jurusan-icon">TKJ</div>
                <h3>Teknik Komputer &amp; Jaringan</h3>
                <p>Mempelajari administrasi server, jaringan fiber optik, routing, switching, dan keamanan siber.</p>
                <a href="<?= e(base_url('jurusan.php#tkj')) ?>" class="card-link">Pelajari Jurusan &rarr;</a>
            </article>
            <article class="card jurusan-card">
                <div class="jurusan-icon">RPL</div>
                <h3>Rekayasa Perangkat Lunak</h3>
                <p>Fokus pada pemrograman web, aplikasi mobile, desain basis data, dan pengembangan sistem informasi.</p>
                <a href="<?= e(base_url('jurusan.php#rpl')) ?>" class="card-link">Pelajari Jurusan &rarr;</a>
            </article>
            <article class="card jurusan-card">
                <div class="jurusan-icon">AKL</div>
                <h3>Akuntansi &amp; Keuangan Lembaga</h3>
                <p>Membekali keahlian pembukuan, perpajakan, audit dasar, dan komputer akuntansi perusahaan.</p>
                <a href="<?= e(base_url('jurusan.php#akl')) ?>" class="card-link">Pelajari Jurusan &rarr;</a>
            </article>
            <article class="card jurusan-card">
                <div class="jurusan-icon">TKRO</div>
                <h3>Teknik Kendaraan Ringan Otomotif</h3>
                <p>Menguasai perawatan mesin, sistem kelistrikan otomotif, injeksi EFI, dan diagnostik kendaraan modern.</p>
                <a href="<?= e(base_url('jurusan.php#tkro')) ?>" class="card-link">Pelajari Jurusan &rarr;</a>
            </article>
        </div>
    </div>
</section>

<!-- Berita & Artikel Terbaru -->
<section class="section">
    <div class="container">
        <div class="section-header-row">
            <div>
                <span class="section-tag">Informasi Terkini</span>
                <h2>Berita &amp; Artikel Terbaru</h2>
            </div>
            <a href="<?= e(base_url('artikel.php')) ?>" class="btn btn-outline">Lihat Semua Artikel</a>
        </div>

        <?php if (empty($artikelTerbaru)): ?>
            <div class="empty-state">
                <p>Belum ada artikel yang dipublikasikan.</p>
            </div>
        <?php else: ?>
            <div class="cards-grid cards-3">
                <?php foreach ($artikelTerbaru as $item): ?>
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
                                <small>Oleh <?= e($item['penulis_nama']) ?></small>
                                <a href="<?= e(base_url('artikel-detail.php?slug=' . urlencode($item['slug']))) ?>" class="card-link">Baca &rarr;</a>
                            </div>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>

<!-- CTA Banner -->
<section class="cta-banner">
    <div class="container cta-inner">
        <div>
            <h2>Siap Bergabung Bersama SMK Bangun Nusa Bangsa?</h2>
            <p>Konsultasikan pilihan jurusan atau informasi pendaftaran langsung dengan tim kami.</p>
        </div>
        <a href="<?= e(base_url('kontak.php')) ?>" class="btn btn-accent btn-lg">Hubungi Kami Sekarang</a>
    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
