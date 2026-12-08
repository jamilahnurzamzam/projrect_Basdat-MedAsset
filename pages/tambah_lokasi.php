
<?php
require_once '../includes/auth.php';
require_once '../config/koneksi.php';

$pesan = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_lokasi = trim($_POST['id_lokasi']);
    $nama_lokasi = trim($_POST['nama_lokasi']);
    $gedung = trim($_POST['gedung']);
    $lantai = trim($_POST['lantai']);
    $keterangan = trim($_POST['keterangan']);

    if ($id_lokasi === '' || $nama_lokasi === '') {
        $pesan = 'ID dan nama lokasi wajib diisi.';
    } else {
        try {
            $query = $pdo->prepare("
                INSERT INTO lokasi
                (id_lokasi, nama_lokasi, gedung, lantai, keterangan)
                VALUES (?, ?, ?, ?, ?)
            ");

            $query->execute([
                $id_lokasi,
                $nama_lokasi,
                $gedung,
                $lantai,
                $keterangan
            ]);

            header('Location: lokasi.php');
            exit;

        } catch (PDOException $e) {
            $pesan = 'Gagal menyimpan data. Pastikan ID lokasi belum digunakan.';
        }
    }
}

include '../includes/header.php';
include '../includes/sidebar.php';
?>

<main class="main-content">
    <div class="navbar">
        <h2>Tambah Lokasi</h2>

        <div class="user-info">
            <?= htmlspecialchars($_SESSION['nama_petugas']); ?>
            (<?= htmlspecialchars($_SESSION['role']); ?>)
        </div>
    </div>

    <section class="content">
        <h1 class="page-title">Tambah Lokasi</h1>

        <p class="page-description">
            Masukkan informasi lokasi penyimpanan alat medis.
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
                    <input type="text" name="id_lokasi"
                           placeholder="Contoh: LK004" required>
                </div>

                <div class="form-group">
                    <label>Nama Lokasi</label>
                    <input type="text" name="nama_lokasi"
                           placeholder="Masukkan nama lokasi" required>
                </div>

                <div class="form-group">
                    <label>Gedung</label>
                    <input type="text" name="gedung"
                           placeholder="Contoh: Gedung A">
                </div>

                <div class="form-group">
                    <label>Lantai</label>
                    <input type="text" name="lantai"
                           placeholder="Contoh: Lantai 2">
                </div>

                <div class="form-group">
                    <label>Keterangan</label>
                    <textarea name="keterangan"
                              placeholder="Masukkan keterangan lokasi"></textarea>
                </div>

                <button type="submit" class="btn-primary">
                    Simpan Lokasi
                </button>

                <a href="lokasi.php" class="btn-secondary">
                    Kembali
                </a>

            </form>
        </div>
    </section>

    <?php include '../includes/footer.php'; ?>
</main>
