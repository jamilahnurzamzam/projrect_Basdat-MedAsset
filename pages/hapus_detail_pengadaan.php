
<?php
require_once '../includes/auth.php';
require_once '../config/koneksi.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: pengadaan.php');
    exit;
}

$id_detail = $_POST['id_detail'] ?? '';

if ($id_detail === '') {
    header('Location: pengadaan.php');
    exit;
}

// Ambil ID pengadaan sebelum menghapus detail
$query = $pdo->prepare("
    SELECT id_pengadaan
    FROM detail_pengadaan
    WHERE id_detail = ?
");

$query->execute([$id_detail]);
$detail = $query->fetch();

if (!$detail) {
    die('Data detail pengadaan tidak ditemukan.');
}

$id_pengadaan = $detail['id_pengadaan'];

// Hapus detail pengadaan
$hapus = $pdo->prepare("
    DELETE FROM detail_pengadaan
    WHERE id_detail = ?
");

$hapus->execute([$id_detail]);

header('Location: detail_pengadaan.php?id=' . urlencode($id_pengadaan));
exit;
