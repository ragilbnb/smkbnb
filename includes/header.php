<?php
/**
 * Header & Navigasi Publik
 * SMK Bangun Nusa Bangsa
 */
$pageTitle = $pageTitle ?? 'SMK Bangun Nusa Bangsa';
$activePage = $activePage ?? '';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Website Resmi SMK Bangun Nusa Bangsa - Sekolah Menengah Kejuruan Unggulan Berbasis Teknologi dan Karakter.">
    <title><?= e($pageTitle) ?> | SMK Bangun Nusa Bangsa</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= e(base_url('assets/css/style.css')) ?>">
</head>
<body>
    <!-- Top Info Bar -->
    <div class="topbar">
        <div class="container topbar-inner">
            <div class="topbar-left">
                <span>&#128222; (021) 8899-1234</span>
                <span>&#9993; info@smkbangunnusabangsa.sch.id</span>
            </div>
            <div class="topbar-right">
                <span>Jl. Pendidikan Raya No. 45, Nusantara</span>
            </div>
        </div>
    </div>

    <!-- Main Navbar -->
    <header class="navbar">
        <div class="container navbar-inner">
            <a href="<?= e(base_url('index.php')) ?>" class="brand">
                <div class="brand-logo" aria-hidden="true">
                    <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M22 10v6M2 10l10-5 10 5-10 5z"/>
                        <path d="M6 12v5c3 3 9 3 12 0v-5"/>
                    </svg>
                </div>
                <div class="brand-text">
                    <strong>SMK Bangun Nusa Bangsa</strong>
                    <small>Terakreditasi A &bull; Sekolah Pusat Keunggulan</small>
                </div>
            </a>

            <button class="nav-toggle" id="navToggle" aria-label="Buka Menu Navigasi" aria-expanded="false">
                <span></span><span></span><span></span>
            </button>

            <nav class="nav-menu" id="navMenu">
                <a href="<?= e(base_url('index.php')) ?>" class="nav-link <?= $activePage === 'beranda' ? 'active' : '' ?>">Beranda</a>
                <a href="<?= e(base_url('profil.php')) ?>" class="nav-link <?= $activePage === 'profil' ? 'active' : '' ?>">Profil</a>
                <a href="<?= e(base_url('jurusan.php')) ?>" class="nav-link <?= $activePage === 'jurusan' ? 'active' : '' ?>">Jurusan</a>
                <a href="<?= e(base_url('artikel.php')) ?>" class="nav-link <?= $activePage === 'artikel' ? 'active' : '' ?>">Artikel</a>
                <a href="<?= e(base_url('kontak.php')) ?>" class="nav-link <?= $activePage === 'kontak' ? 'active' : '' ?>">Kontak</a>
                <a href="<?= e(base_url('admin/login.php')) ?>" class="btn btn-sm btn-accent">Portal Admin</a>
            </nav>
        </div>
    </header>
    <main>
