<?php
// Fungsi untuk mengecek apakah user sudah login
function auth_login()
{
    if (!isset($_SESSION['login'])) {
        header("Location: " . BASE_URL . "/users/auth/login.php");
        exit;
    }
}

// Fungsi untuk mengecek apakah user adalah admin
function auth_admin()
{
    auth_login();
    if ($_SESSION['role'] !== 'admin') {
        die('<div style="text-align:center;margin-top:50px;">
                <h2>⛔ Akses Ditolak</h2>
                <p>Anda tidak memiliki hak akses ke halaman ini.</p>
                <a href="' . BASE_URL . '/index.php">Kembali ke Beranda</a>
             </div>');
    }
}

// Fungsi untuk mengecek apakah user adalah petugas atau admin
function auth_petugas()
{
    auth_login();
    if (!in_array($_SESSION['role'], ['admin', 'petugas'])) {
        die('<div style="text-align:center;margin-top:50px;">
                <h2>⛔ Akses Ditolak</h2>
                <p>Halaman ini hanya untuk petugas dan admin.</p>
                <a href="' . BASE_URL . '/index.php">Kembali ke Beranda</a>
             </div>');
    }
}
