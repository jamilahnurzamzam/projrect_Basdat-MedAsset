
<?php
require_once '../includes/auth.php';
require_once '../includes/cek_admin.php';
require_once '../config/koneksi.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: petugas.php');
    exit;
}

if (!isset($_POST['id_petugas'])) {
    header('Location: petugas.php');
    exit;
}

$id_petugas = $_POST['id_petugas'];

// Mencegah admin menghapus akun yang sedang digunakan.
if ($id_petugas === $_SESSION['id_petugas']) {
    header('Location: petugas.php?pesan=akun_sendiri');
    exit;
}

try {
    $query = $pdo->prepare("
        DELETE FROM petugas
        WHERE id_petugas = ?
    ");

    $query->execute([$id_petugas]);

    header('Location: petugas.php');
    exit;

} catch (PDOException $e) {
    die('Akun tidak dapat dihapus karena masih memiliki data transaksi terkait.');
}
