
<?php
require_once '../includes/auth.php';
require_once '../config/koneksi.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: pengadaan.php');
    exit;
}

if (!isset($_POST['id_pengadaan'])) {
    header('Location: pengadaan.php');
    exit;
}

$id_pengadaan = $_POST['id_pengadaan'];

try {
    // Menghapus data pengadaan
    $query = $pdo->prepare("
        DELETE FROM pengadaan
        WHERE id_pengadaan = ?
    ");

    $query->execute([$id_pengadaan]);

    header('Location: pengadaan.php');
    exit;

} catch (PDOException $e) {
    die('Pengadaan tidak dapat dihapus karena masih memiliki detail pengadaan terkait.');
}
