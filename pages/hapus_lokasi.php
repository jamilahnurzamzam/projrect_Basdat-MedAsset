
<?php
require_once '../includes/auth.php';
require_once '../config/koneksi.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: lokasi.php');
    exit;
}

$id = $_POST['id_lokasi'] ?? '';

$query = $pdo->prepare("
    DELETE FROM lokasi
    WHERE id_lokasi = ?
");

try {
    $query->execute([$id]);
    header('Location: lokasi.php');
    exit;
} catch (PDOException $e) {
    die('Lokasi tidak dapat dihapus karena masih digunakan oleh data alat medis.');
}
