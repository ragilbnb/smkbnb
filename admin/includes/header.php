<?php
/**
 * Header Panel Admin
 * SMK Bangun Nusa Bangsa
 */
$adminTitle = $adminTitle ?? 'Dashboard Admin';
$adminMenu = $adminMenu ?? 'artikel';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($adminTitle) ?> | Admin SMK Bangun Nusa Bangsa</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= e(base_url('assets/css/style.css')) ?>">
</head>
<body class="admin-body">
    <div class="admin-layout">
        <aside class="admin-sidebar">
            <div class="admin-brand">
                <strong>SMK Bangun Nusa</strong>
                <small>Panel Manajemen Konten</small>
            </div>
            <nav class="admin-nav">
                <a href="index.php" class="<?= $adminMenu === 'artikel' ? 'active' : '' ?>">Kelola Artikel</a>
                <a href="artikel-tambah.php" class="<?= $adminMenu === 'tambah' ? 'active' : '' ?>">+ Tambah Artikel</a>
                <a href="pesan.php" class="<?= $adminMenu === 'pesan' ? 'active' : '' ?>">Pesan Masuk</a>
                <a href="<?= e(base_url('index.php')) ?>" target="_blank">Lihat Website &nearr;</a>
                <a href="logout.php" class="admin-logout">Keluar (<?= e($_SESSION['username'] ?? '') ?>)</a>
            </nav>
        </aside>
        <div class="admin-main">
            <header class="admin-topbar">
                <h1><?= e($adminTitle) ?></h1>
                <div class="admin-user">
                    Halo, <strong><?= e($_SESSION['nama_lengkap'] ?? 'Admin') ?></strong>
                </div>
            </header>
            <div class="admin-content">
