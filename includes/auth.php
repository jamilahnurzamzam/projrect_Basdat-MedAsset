
<?php

// Memulai session jika belum aktif
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Memeriksa apakah pengguna sudah login
if (!isset($_SESSION['id_petugas'])) {
    header('Location: login.php');
    exit;
}

// Fungsi untuk memeriksa hak akses berdasarkan role
function cekRole($roleDiizinkan)
{
    if (!in_array($_SESSION['role'], (array) $roleDiizinkan)) {
        http_response_code(403);
        echo "<h2>Akses Ditolak!</h2>";
        echo "<p>Maaf, kamu tidak memiliki izin untuk membuka halaman ini.</p>";
        echo '<a href="index.php">Kembali ke Dashboard</a>';
        exit;
    }
}
