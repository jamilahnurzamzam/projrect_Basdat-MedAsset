
<?php
require_once '../includes/auth.php';
require_once '../config/koneksi.php';

$id = $_GET['id'] ?? '';

$query = $pdo->prepare("
    SELECT * FROM lokasi
    WHERE id_lokasi = ?
");
$query->execute([$id]);

$lokasi = $query->fetch();

if (!$lokasi) {
    die('Data lokasi tidak ditemukan.');
}

$pesan = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama_lokasi = trim($_POST['nama_lokasi']);
    $gedung = trim($_POST['gedung']);
    $lantai = trim($_POST['lantai']);
    $keterangan = trim($_POST['keterangan']);

    if ($nama_lokasi === '') {
        $pesan = 'Nama lokasi wajib diisi.';
    } else {
        $query = $pdo->prepare("
            UPDATE lokasi
            SET nama_lokasi = ?,
                gedung = ?,
                lantai = ?,
                keterangan = ?
            WHERE id_lokasi = ?
        ");

        $query->execute([
            $nama_lokasi,
            $gedung,
            $lantai,
            $keterangan,
            $id
        ]);

        header('Location: lokasi.php');
        exit;
    }
}

include '../includes/header.php';
include '../includes/sidebar.php';
?>

<main class="main-content">
    <div class="navbar">
        <h2>Edit Lokasi</h2>

        <div class="user-info">
            <?= htmlspecialchars($_SESSION['nama_petugas']); ?>
            (<?= htmlspecialchars($_SESSION['role']); ?>)
        </div>
    </div>

    <section class="content">
        <h1 class="page-title">Edit Lokasi</h1>

        <p class="page-description">
            Ubah informasi lokasi alat medis.
        </p>

        <div class="card">

            <?php if ($pesan !== '') : ?>
                <p class="pesan">
                    <?= htmlspecialchars($pesan); ?>
                </p>
            <?php endif; ?>

            <form method="POST">

                <div class="form-group">
                    <label>ID Lokasi</label>
                    <input type="text"
                        value="<?= htmlspecialchars($lokasi['id_lokasi']); ?>"
                        disabled>
                </div>

                <div class="form-group">
                    <label>Nama Lokasi</label>
                    <input type="text" name="nama_lokasi"
                        value="<?= htmlspecialchars($lokasi['nama_lokasi']); ?>"
                        required>
                </div>

                <div class="form-group">
                    <label>Gedung</label>
                    <input type="text" name="gedung"
                        value="<?= htmlspecialchars($lokasi['gedung'] ?? ''); ?>">
                </div>

                <div class="form-group">
                    <label>Lantai</label>
                    <input type="text" name="lantai"
                        value="<?= htmlspecialchars($lokasi['lantai'] ?? ''); ?>">
                </div>

                <div class="form-group">
                    <label>Keterangan</label>
                    <textarea name="keterangan"><?= htmlspecialchars($lokasi['keterangan'] ?? ''); ?></textarea>
                </div>

                <button type="submit" class="btn-primary">
                    Simpan Perubahan
                </button>

                <a href="lokasi.php" class="btn-secondary">
                    Kembali
                </a>

            </form>
        </div>
    </section>

    <?php include '../includes/footer.php'; ?>
</main>
