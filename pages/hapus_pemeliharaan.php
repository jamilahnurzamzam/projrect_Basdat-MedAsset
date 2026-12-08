
<?php
require_once '../includes/auth.php';
require_once '../config/koneksi.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: pemeliharaan.php');
    exit;
}

$id = $_POST['id_pemeliharaan'] ?? '';

if ($id === '') {
    header('Location: pemeliharaan.php');
    exit;
}

try {
    $hapus = $pdo->prepare("
        DELETE FROM pemeliharaan
        WHERE id_pemeliharaan = ?
    ");

    $hapus->execute([$id]);

    header('Location: pemeliharaan.php');
    exit;

} catch (PDOException $e) {
    die('Data pemeliharaan gagal dihapus.');
}
