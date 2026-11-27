<?php
require_once dirname(__DIR__) . '/config/database.php';
require_once dirname(__DIR__) . '/includes/auth.php';

require_login();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

if (!verify_csrf($_POST['csrf_token'] ?? null)) {
    set_flash('error', 'Token keamanan tidak valid.');
    header('Location: index.php');
    exit;
}

$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
if (!$id) {
    set_flash('error', 'ID artikel tidak valid.');
    header('Location: index.php');
    exit;
}

$pdo = getDB();
$stmt = $pdo->prepare('SELECT gambar FROM artikel WHERE id = ? LIMIT 1');
$stmt->execute([$id]);
$artikel = $stmt->fetch();

if (!$artikel) {
    set_flash('error', 'Artikel tidak ditemukan.');
    header('Location: index.php');
    exit;
}

$del = $pdo->prepare('DELETE FROM artikel WHERE id = ?');
$del->execute([$id]);

hapus_gambar_artikel($artikel['gambar']);

set_flash('success', 'Artikel berhasil dihapus.');
header('Location: index.php');
exit;
