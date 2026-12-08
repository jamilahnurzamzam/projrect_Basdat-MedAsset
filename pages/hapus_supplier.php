
<?php
require_once '../includes/auth.php';
require_once '../config/koneksi.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: supplier.php');
    exit;
}

$id = $_POST['id_supplier'] ?? '';

$query = $pdo->prepare("
    DELETE FROM supplier
    WHERE id_supplier = ?
");

try {
    $query->execute([$id]);
    header('Location: supplier.php');
    exit;
} catch (PDOException $e) {
    die('Supplier tidak dapat dihapus karena masih digunakan dalam data pengadaan.');
}
