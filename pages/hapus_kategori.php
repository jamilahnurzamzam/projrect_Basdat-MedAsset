
<?php
require_once '../includes/auth.php';
require_once '../config/koneksi.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: kategori.php');
    exit;
}

$id = $_POST['id_kategori'] ?? '';

$query = $pdo->prepare("
    DELETE FROM kategori
    WHERE id_kategori = ?
");

try {
    $query->execute([$id]);
    header('Location: kategori.php');
    exit;
} catch (PDOException $e) {
    die('Kategori tidak dapat dihapus karena masih digunakan oleh data alat medis.');
}
