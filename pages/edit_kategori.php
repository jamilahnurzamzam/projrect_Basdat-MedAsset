
<?php
require_once '../includes/auth.php';
require_once '../config/koneksi.php';

$id = $_GET['id'] ?? '';

$query = $pdo->prepare("
    SELECT * FROM kategori
    WHERE id_kategori = ?
");
$query->execute([$id]);

$kategori = $query->fetch();

if (!$kategori) {
    die('Data kategori tidak ditemukan.');
}

$pesan = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama_kategori = trim($_POST['nama_kategori']);
    $deskripsi_singkat = trim($_POST['deskripsi_singkat']);

    if ($nama_kategori === '') {
        $pesan = 'Nama kategori wajib diisi.';
    } else {
        $query = $pdo->prepare("
            UPDATE kategori
            SET nama_kategori = ?, deskripsi_singkat = ?
            WHERE id_kategori = ?
        ");

        $query->execute([
            $nama_kategori,
            $deskripsi_singkat,
            $id
        ]);

        header('Location: kategori.php');
        exit;
    }
}

include '../includes/header.php';
include '../includes/sidebar.php';
?>

<main class="main-content">
    <div class="navbar">
        <h2>Edit Kategori</h2>
        <div class="user-info">
            <?= htmlspecialchars($_SESSION['nama_petugas']); ?>
            (<?= htmlspecialchars($_SESSION['role']); ?>)
        </div>
    </div>

    <section class="content">
        <h1 class="page-title">Edit Kategori</h1>
        <p class="page-description">Ubah informasi kategori alat medis.</p>

        <div class="card">
            <?php if ($pesan !== '') : ?>
                <p class="pesan"><?= htmlspecialchars($pesan); ?></p>
            <?php endif; ?>

            <form method="POST">
                <div class="form-group">
                    <label>ID Kategori</label>
                    <input type="text"
                        value="<?= htmlspecialchars($kategori['id_kategori']); ?>"
                        disabled>
                </div>

                <div class="form-group">
                    <label>Nama Kategori</label>
                    <input type="text" name="nama_kategori"
                        value="<?= htmlspecialchars($kategori['nama_kategori']); ?>"
                        required>
                </div>

                <div class="form-group">
                    <label>Deskripsi Singkat</label>
                    <textarea name="deskripsi_singkat"><?= htmlspecialchars($kategori['deskripsi_singkat'] ?? ''); ?></textarea>
                </div>

                <button type="submit" class="btn-primary">
                    Simpan Perubahan
                </button>

                <a href="kategori.php" class="btn-secondary">Kembali</a>
            </form>
        </div>
    </section>

    <?php include '../includes/footer.php'; ?>
</main>
