
<?php

require_once '../includes/auth.php';
require_once '../config/koneksi.php';

// Memeriksa apakah permintaan menggunakan POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: alat_medis.php');
    exit;
}

// Mengambil ID alat
$id_alat = $_POST['id_alat'] ?? '';

if ($id_alat === '') {
    header('Location: alat_medis.php');
    exit;
}

try {

    // Menghapus data berdasarkan ID
    $query = $pdo->prepare("
        DELETE FROM alat_medis
        WHERE id_alat = :id_alat
    ");

    $query->execute([
        'id_alat' => $id_alat
    ]);

    header('Location: alat_medis.php?pesan=hapus_berhasil');
    exit;

} catch (PDOException $e) {

    header('Location: alat_medis.php?pesan=hapus_gagal');
    exit;
}
