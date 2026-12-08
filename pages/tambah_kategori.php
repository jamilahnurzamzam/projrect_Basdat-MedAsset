
<?php
require_once '../includes/auth.php';
require_once '../config/koneksi.php';

$pesan = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_kategori = trim($_POST['id_kategori']);
    $nama_kategori = trim($_POST['nama_kategori']);
    $deskripsi_singkat = trim($_POST['deskripsi_singkat']);

    if ($id_kategori === '' || $nama_kategori === '') {
        $pesan = 'ID dan nama kategori wajib diisi.';
    } else {
        $query = $pdo->prepare("
            INSERT INTO kategori
            (id_kategori, nama_kategori, deskripsi_singkat)
            VALUES (?, ?, ?)
        ");

        $query->execute([
            $id_kategori,
            $nama_kategori,
            $deskripsi_singkat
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
        <h2>Tambah Kategori</h2>
        <div class="user-info">
            <?= htmlspecialchars($_SESSION['nama_petugas']); ?>
            (<?= htmlspecialchars($_SESSION['role']); ?>)
        </div>
    </div>

    <section class="content">
        <h1 class="page-title">Tambah Kategori</h1>
        <p class="page-description">Masukkan informasi kategori alat medis.</p>

        <div class="card">
            <?php if ($pesan !== '') : ?>
                <p class="pesan"><?= htmlspecialchars($pesan); ?></p>
            <?php endif; ?>

            <form method="POST">
                <div class="form-group">
                    <label>ID Kategori</label>
                    <input type="text" name="id_kategori"
                        placeholder="Contoh: KT004" required>
                </div>

                <div class="form-group">
                    <label>Nama Kategori</label>
                    <input type="text" name="nama_kategori"
                        placeholder="Masukkan nama kategori" required>
                </div>

                <div class="form-group">
                    <label>Deskripsi Singkat</label>
                    <textarea name="deskripsi_singkat"
                        placeholder="Masukkan deskripsi kategori"></textarea>
                </div>

                <button type="submit" class="btn-primary">
                    Simpan Kategori
                </button>

                <a href="kategori.php" class="btn-secondary">
                    Kembali
                </a>
            </form>
        </div>
    </section>

    <?php include '../includes/footer.php'; ?>
</main>