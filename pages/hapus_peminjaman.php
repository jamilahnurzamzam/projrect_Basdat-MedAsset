
<?php
require_once '../includes/auth.php';
require_once '../config/koneksi.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: peminjaman.php');
    exit;
}

$id_peminjaman = $_POST['id_peminjaman'] ?? '';

if ($id_peminjaman === '') {
    header('Location: peminjaman.php');
    exit;
}

try {
    $hapus = $pdo->prepare("
        DELETE FROM peminjaman
        WHERE id_peminjaman = ?
    ");

    $hapus->execute([$id_peminjaman]);

    header('Location: peminjaman.php');
    exit;

} catch (PDOException $e) {
    die('Data peminjaman gagal dihapus.');
}
