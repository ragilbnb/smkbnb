<?php
/**
 * Fungsi Helper Umum & Keamanan
 * SMK Bangun Nusa Bangsa
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/**
 * Escape output HTML untuk mencegah XSS.
 */
function e(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

/**
 * Menghasilkan URL dasar aplikasi secara dinamis.
 */
function base_url(string $path = ''): string
{
    $scriptName = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '');
    $dir = dirname($scriptName);

    // Jika dipanggil dari dalam folder /admin, naik satu tingkat
    if (basename($dir) === 'admin') {
        $dir = dirname($dir);
    }

    $base = rtrim($dir, '/');
    if ($base === '.') {
        $base = '';
    }

    $cleanPath = ltrim($path, '/');
    return $cleanPath !== '' ? $base . '/' . $cleanPath : ($base !== '' ? $base . '/' : '/');
}

/**
 * Membuat atau mengambil CSRF token dari session.
 */
function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/**
 * Memvalidasi CSRF token dari request POST.
 */
function verify_csrf(?string $token): bool
{
    return !empty($token)
        && !empty($_SESSION['csrf_token'])
        && hash_equals($_SESSION['csrf_token'], $token);
}

/**
 * Menyimpan pesan flash di session.
 */
function set_flash(string $type, string $message): void
{
    $_SESSION['flash'] = [
        'type'    => $type,
        'message' => $message,
    ];
}

/**
 * Mengambil dan menghapus pesan flash dari session.
 */
function get_flash(): ?array
{
    if (!empty($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $flash;
    }
    return null;
}

/**
 * Membuat slug URL-friendly dari teks.
 */
function create_slug(string $text): string
{
    $text = strtolower(trim($text));
    $text = preg_replace('/[^a-z0-9\s-]/', '', $text);
    $text = preg_replace('/[\s-]+/', '-', $text);
    return trim($text, '-') ?: 'artikel';
}

/**
 * Memastikan slug unik di tabel artikel.
 */
function unique_artikel_slug(PDO $pdo, string $judul, ?int $excludeId = null): string
{
    $baseSlug = create_slug($judul);
    $slug = $baseSlug;
    $counter = 1;

    while (true) {
        if ($excludeId !== null) {
            $stmt = $pdo->prepare('SELECT COUNT(*) FROM artikel WHERE slug = ? AND id != ?');
            $stmt->execute([$slug, $excludeId]);
        } else {
            $stmt = $pdo->prepare('SELECT COUNT(*) FROM artikel WHERE slug = ?');
            $stmt->execute([$slug]);
        }

        if ((int) $stmt->fetchColumn() === 0) {
            return $slug;
        }

        $slug = $baseSlug . '-' . $counter;
        $counter++;
    }
}

/**
 * Format tanggal ke Bahasa Indonesia.
 */
function format_tanggal_id(string $datetime): string
{
    $bulan = [
        1  => 'Januari',
        2  => 'Februari',
        3  => 'Maret',
        4  => 'April',
        5  => 'Mei',
        6  => 'Juni',
        7  => 'Juli',
        8  => 'Agustus',
        9  => 'September',
        10 => 'Oktober',
        11 => 'November',
        12 => 'Desember',
    ];

    $timestamp = strtotime($datetime);
    if ($timestamp === false) {
        return $datetime;
    }

    $tgl = (int) date('j', $timestamp);
    $bln = $bulan[(int) date('n', $timestamp)] ?? '';
    $thn = date('Y', $timestamp);

    return "$tgl $bln $thn";
}

/**
 * Memotong teks secara rapi.
 */
function excerpt(string $text, int $limit = 140): string
{
    $clean = trim(strip_tags($text));
    if (mb_strlen($clean) <= $limit) {
        return $clean;
    }
    return mb_substr($clean, 0, $limit) . '...';
}

/**
 * Upload gambar artikel dengan validasi MIME & ukuran.
 * Mengembalikan array ['success' => bool, 'filename' => ?string, 'error' => ?string].
 */
function upload_gambar_artikel(array $file): array
{
    if ($file['error'] === UPLOAD_ERR_NO_FILE) {
        return ['success' => true, 'filename' => null, 'error' => null];
    }

    if ($file['error'] !== UPLOAD_ERR_OK) {
        return ['success' => false, 'filename' => null, 'error' => 'Gagal mengunggah gambar (kode error: ' . $file['error'] . ').'];
    }

    $maxBytes = 2 * 1024 * 1024; // 2 MB
    if ($file['size'] > $maxBytes) {
        return ['success' => false, 'filename' => null, 'error' => 'Ukuran gambar maksimal 2 MB.'];
    }

    $allowedMime = [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'image/webp' => 'webp',
    ];

    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime = $finfo->file($file['tmp_name']);

    if (!isset($allowedMime[$mime])) {
        return ['success' => false, 'filename' => null, 'error' => 'Format gambar harus JPG, PNG, atau WebP.'];
    }

    $uploadDir = dirname(__DIR__) . '/uploads/artikel';
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }

    $filename = 'artikel_' . date('Ymd_His') . '_' . bin2hex(random_bytes(4)) . '.' . $allowedMime[$mime];
    $destination = $uploadDir . '/' . $filename;

    if (!move_uploaded_file($file['tmp_name'], $destination)) {
        return ['success' => false, 'filename' => null, 'error' => 'Tidak dapat menyimpan file gambar ke server.'];
    }

    return ['success' => true, 'filename' => $filename, 'error' => null];
}

/**
 * Menghapus file gambar artikel lama jika ada.
 */
function hapus_gambar_artikel(?string $filename): void
{
    if (empty($filename)) {
        return;
    }
    $path = dirname(__DIR__) . '/uploads/artikel/' . basename($filename);
    if (is_file($path)) {
        unlink($path);
    }
}
