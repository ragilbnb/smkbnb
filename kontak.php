<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/functions.php';

$pdo = getDB();
$errors = [];
$old = ['nama' => '', 'email' => '', 'subjek' => '', 'pesan' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf($_POST['csrf_token'] ?? null)) {
        $errors[] = 'Sesi formulir tidak valid. Silakan muat ulang halaman.';
    } else {
        $old['nama'] = trim($_POST['nama'] ?? '');
        $old['email'] = trim($_POST['email'] ?? '');
        $old['subjek'] = trim($_POST['subjek'] ?? '');
        $old['pesan'] = trim($_POST['pesan'] ?? '');

        if ($old['nama'] === '') {
            $errors[] = 'Nama lengkap wajib diisi.';
        }
        if ($old['email'] === '' || !filter_var($old['email'], FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Alamat email tidak valid.';
        }
        if ($old['subjek'] === '') {
            $errors[] = 'Subjek pesan wajib diisi.';
        }
        if ($old['pesan'] === '') {
            $errors[] = 'Isi pesan wajib diisi.';
        }

        if (empty($errors)) {
            $stmt = $pdo->prepare('INSERT INTO pesan_kontak (nama, email, subjek, pesan) VALUES (?, ?, ?, ?)');
            $stmt->execute([$old['nama'], $old['email'], $old['subjek'], $old['pesan']]);
            set_flash('success', 'Terima kasih! Pesan Anda telah kami terima dan akan segera ditindaklanjuti.');
            header('Location: ' . base_url('kontak.php'));
            exit;
        }
    }
}

$flash = get_flash();
$pageTitle = 'Kontak';
$activePage = 'kontak';
include __DIR__ . '/includes/header.php';
?>

<section class="page-header">
    <div class="container">
        <span class="section-tag">Hubungi Kami</span>
        <h1>Kontak SMK Bangun Nusa Bangsa</h1>
        <p>Sampaikan pertanyaan mengenai PPDB, kerja sama industri, maupun informasi sekolah lainnya.</p>
    </div>
</section>

<section class="section">
    <div class="container contact-grid">
        <div class="card contact-info">
            <h2>Informasi Alamat</h2>
            <ul class="contact-list">
                <li>
                    <strong>Alamat Kampus</strong>
                    <span>Jl. Pendidikan Raya No. 45, Kec. Harapan Baru, Kota Nusantara 17111</span>
                </li>
                <li>
                    <strong>Telepon</strong>
                    <span>(021) 8899-1234</span>
                </li>
                <li>
                    <strong>Email Resmi</strong>
                    <span>info@smkbangunnusabangsa.sch.id</span>
                </li>
                <li>
                    <strong>Jam Layanan</strong>
                    <span>Senin - Jumat: 07.00 - 15.30 WIB<br>Sabtu: 08.00 - 12.00 WIB</span>
                </li>
            </ul>
        </div>

        <div class="card contact-form-card">
            <h2>Kirim Pesan</h2>

            <?php if ($flash): ?>
                <div class="alert alert-<?= e($flash['type']) ?>"><?= e($flash['message']) ?></div>
            <?php endif; ?>

            <?php if (!empty($errors)): ?>
                <div class="alert alert-error">
                    <ul>
                        <?php foreach ($errors as $err): ?>
                            <li><?= e($err) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <form method="POST" action="<?= e(base_url('kontak.php')) ?>" class="form-stack">
                <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">

                <div class="form-group">
                    <label for="nama">Nama Lengkap</label>
                    <input type="text" id="nama" name="nama" class="form-control" value="<?= e($old['nama']) ?>" required>
                </div>

                <div class="form-group">
                    <label for="email">Alamat Email</label>
                    <input type="email" id="email" name="email" class="form-control" value="<?= e($old['email']) ?>" required>
                </div>

                <div class="form-group">
                    <label for="subjek">Subjek</label>
                    <input type="text" id="subjek" name="subjek" class="form-control" value="<?= e($old['subjek']) ?>" placeholder="Contoh: Informasi PPDB 2026" required>
                </div>

                <div class="form-group">
                    <label for="pesan">Pesan</label>
                    <textarea id="pesan" name="pesan" rows="5" class="form-control" required><?= e($old['pesan']) ?></textarea>
                </div>

                <button type="submit" class="btn btn-primary btn-lg">Kirim Pesan</button>
            </form>
        </div>
    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
