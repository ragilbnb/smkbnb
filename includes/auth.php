<?php
/**
 * Middleware Autentikasi Admin
 * SMK Bangun Nusa Bangsa
 */

require_once __DIR__ . '/functions.php';

/**
 * Mengecek apakah admin sudah login.
 */
function is_logged_in(): bool
{
    return !empty($_SESSION['user_id']) && !empty($_SESSION['username']);
}

/**
 * Mewajibkan login untuk mengakses halaman admin.
 */
function require_login(): void
{
    if (!is_logged_in()) {
        set_flash('error', 'Silakan login terlebih dahulu untuk mengakses panel admin.');
        header('Location: login.php');
        exit;
    }
}
