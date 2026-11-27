<?php
require_once dirname(__DIR__) . '/config/database.php';
require_once dirname(__DIR__) . '/includes/auth.php';

require_login();
$pdo = getDB();

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id) {
    set_flash('error', 'ID artikel tidak valid.');
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare('SELECT * FROM artikel WHERE id = ? LIMIT 1');
$stmt->execute([$id]);
$artikel = $stmt->fetch();

if (!$artikel) {
    set_flash('error', 'Artikel tidak ditemukan.');
    header('Location: index.php');
    exit;
}

$kategoriList = $pdo->query('SELECT id, nama FROM kategori_artikel ORDER BY nama ASC')->fetchAll();
$errors = [];

$old = [
    'judul'       => $artikel['judul'],
    'kategori_id' => (string) $artikel['kategori_id'],
    'ringkasan'   => $artikel['ringkasan'],
    'isi'         => $artikel['isi'],
    'status'      => $artikel['status'],
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf($_POST['csrf_token'] ?? null)) {
        $errors[] = 'Sesi formulir tidak valid. Silakan muat ulang halaman.';
    } else {
        $old['judul'] = trim($_POST['judul'] ?? '');
        $old['kategori_id'] = trim($_POST['kategori_id'] ?? '');
        $old['ringkasan'] = trim($_POST['ringkasan'] ?? '');
        $old['isi'] = trim($_POST['isi'] ?? '');
        $old['status'] = in_array($_POST['status'] ?? '', ['published', 'draft'], true) ? $_POST['status'] : 'published';
        $hapusGambar = !empty($_POST['hapus_gambar']);

        if ($old['judul'] === '') {
            $errors[] = 'Judul artikel wajib diisi.';
        }
        if (!ctype_digit($old['kategori_id']) || (int) $old['kategori_id'] <= 0) {
            $errors[] = 'Silakan pilih kategori artikel.';
        }
        if ($old['ringkasan'] === '') {
            $errors[] = 'Ringkasan artikel wajib diisi.';
        }
        if ($old['isi'] === '') {
            $errors[] = 'Isi artikel wajib diisi.';
        }

        $gambarBaru = $artikel['gambar'];

        if (empty($errors) && isset($_FILES['gambar']) && $_FILES['gambar']['error'] !== UPLOAD_ERR_NO_FILE) {
            $upload = upload_gambar_artikel($_FILES['gambar']);
            if (!$upload['success']) {
                $errors[] = $upload['error'];
            } else {
                hapus_gambar_artikel($artikel['gambar']);
                $gambarBaru = $upload['filename'];
            }
        } elseif (empty($errors) && $hapusGambar) {
            hapus_gambar_artikel($artikel['gambar']);
            $gambarBaru = null;
        }

        if (empty($errors)) {
            $slug = unique_artikel_slug($pdo, $old['judul'], (int) $artikel['id']);
            $update = $pdo->prepare("
                UPDATE artikel
                SET judul = ?, slug = ?, kategori_id = ?, ringkasan = ?, isi = ?, gambar = ?, status = ?
                WHERE id = ?
            ");
            $update->execute([
                $old['judul'],
                $slug,
                (int) $old['kategori_id'],
                $old['ringkasan'],
                $old['isi'],
                $gambarBaru,
                $old['status'],
                (int) $artikel['id'],
            ]);

            set_flash('success', 'Artikel berhasil diperbarui.');
            header('Location: index.php');
            exit;
        }
    }
}

$adminTitle = 'Edit Artikel';
$adminMenu = 'artikel';
include __DIR__ . '/includes/header.php';
?>

<div class="card admin-panel">
    <div class="admin-panel-header">
        <h2>Edit Artikel</h2>
        <a href="index.php" class="btn btn-outline">&larr; Kembali</a>
    </div>

    <?php if (!empty($errors)): ?>
        <div class="alert alert-error">
            <ul>
                <?php foreach ($errors as $err): ?>
                    <li><?= e($err) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form method="POST" action="artikel-edit.php?id=<?= (int) $artikel['id'] ?>" enctype="multipart/form-data" class="form-stack">
        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">

        <div class="form-group">
            <label for="judul">Judul Artikel</label>
            <input type="text" id="judul" name="judul" class="form-control" value="<?= e($old['judul']) ?>" required>
        </div>

        <div class="form-row-2">
            <div class="form-group">
                <label for="kategori_id">Kategori</label>
                <select id="kategori_id" name="kategori_id" class="form-control" required>
                    <option value="">-- Pilih Kategori --</option>
                    <?php foreach ($kategoriList as $kat): ?>
                        <option value="<?= (int) $kat['id'] ?>" <?= (string) $kat['id'] === (string) $old['kategori_id'] ? 'selected' : '' ?>>
                            <?= e($kat['nama']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label for="status">Status Publikasi</label>
                <select id="status" name="status" class="form-control">
                    <option value="published" <?= $old['status'] === 'published' ? 'selected' : '' ?>>Published</option>
                    <option value="draft" <?= $old['status'] === 'draft' ? 'selected' : '' ?>>Draft</option>
                </select>
            </div>
        </div>

        <div class="form-group">
            <label for="gambar">Ganti Gambar Thumbnail (Opsional, JPG/PNG/WebP maks. 2 MB)</label>
            <?php if (!empty($artikel['gambar'])): ?>
                <div class="current-image-box">
                    <img src="<?= e(base_url('uploads/artikel/' . $artikel['gambar'])) ?>" alt="Thumbnail saat ini">
                    <label class="checkbox-inline">
                        <input type="checkbox" name="hapus_gambar" value="1"> Hapus gambar saat ini
                    </label>
                </div>
            <?php endif; ?>
            <input type="file" id="gambar" name="gambar" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp" class="form-control">
        </div>

        <div class="form-group">
            <label for="ringkasan">Ringkasan Singkat</label>
            <textarea id="ringkasan" name="ringkasan" rows="3" class="form-control" required><?= e($old['ringkasan']) ?></textarea>
        </div>

        <div class="form-group">
            <label for="isi">Isi Lengkap Artikel</label>
            <textarea id="isi" name="isi" rows="10" class="form-control" required><?= e($old['isi']) ?></textarea>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary btn-lg">Simpan Perubahan</button>
            <a href="index.php" class="btn btn-outline btn-lg">Batal</a>
        </div>
    </form>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
