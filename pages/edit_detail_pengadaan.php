
<?php
require_once '../includes/auth.php';
require_once '../config/koneksi.php';

if (!isset($_GET['id'])) {
    header('Location: pengadaan.php');
    exit;
}

$id_detail = $_GET['id'];

// Mengambil data detail pengadaan
$query = $pdo->prepare("
    SELECT *
    FROM detail_pengadaan
    WHERE id_detail = ?
");

$query->execute([$id_detail]);
$detail = $query->fetch();

if (!$detail) {
    die('Data detail pengadaan tidak ditemukan.');
}

$id_pengadaan = $detail['id_pengadaan'];

// Mengambil daftar alat medis
$alat = $pdo->query("
    SELECT id_alat, kode_alat, nama_alat
    FROM alat_medis
    ORDER BY nama_alat ASC
")->fetchAll();

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_alat = $_POST['id_alat'];
    $jumlah = (int) $_POST['jumlah'];
    $harga_satuan = (float) $_POST['harga_satuan'];

    if (
        $id_alat === '' ||
        $jumlah <= 0 ||
        $harga_satuan < 0
    ) {
        $error = 'Mohon isi data dengan benar.';
    } else {
        try {
            $update = $pdo->prepare("
                UPDATE detail_pengadaan
                SET id_alat = ?,
                    jumlah = ?,
                    harga_satuan = ?
                WHERE id_detail = ?
            ");

            $update->execute([
                $id_alat,
                $jumlah,
                $harga_satuan,
                $id_detail
            ]);

            header('Location: detail_pengadaan.php?id=' . urlencode($id_pengadaan));
            exit;

        } catch (PDOException $e) {
            $error = 'Gagal memperbarui detail pengadaan.';
        }
    }
}

include '../includes/header.php';
include '../includes/sidebar.php';
?>

<main class="main-content">
    <div class="navbar">
        <h2>Edit Detail Pengadaan</h2>

        <div class="user-info">
            <?= htmlspecialchars($_SESSION['nama_petugas']); ?>
            (<?= htmlspecialchars($_SESSION['role']); ?>)
        </div>
    </div>

    <section class="content">
        <h1 class="page-title">Edit Detail Pengadaan</h1>

        <p class="page-description">
            Ubah informasi alat medis dalam pengadaan.
        </p>

        <div class="card">

            <?php if ($error !== '') : ?>
                <p class="pesan"><?= htmlspecialchars($error); ?></p>
            <?php endif; ?>

            <form method="POST">

                <div class="form-group">
                    <label>ID Detail</label>
                    <input type="text"
                        value="<?= htmlspecialchars($detail['id_detail']); ?>"
                        disabled>
                </div>

                <div class="form-group">
                    <label>Alat Medis</label>
                    <select name="id_alat" required>
                        <?php foreach ($alat as $a) : ?>
                            <option
                                value="<?= htmlspecialchars($a['id_alat']); ?>"
                                <?= $detail['id_alat'] === $a['id_alat'] ? 'selected' : ''; ?>>
                                <?= htmlspecialchars($a['kode_alat'] . ' - ' . $a['nama_alat']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label>Jumlah</label>
                    <input type="number" name="jumlah"
                        min="1"
                        value="<?= htmlspecialchars($detail['jumlah']); ?>"
                        required>
                </div>

                <div class="form-group">
                    <label>Harga Satuan</label>
                    <input type="number" name="harga_satuan"
                        min="0" step="0.01"
                        value="<?= htmlspecialchars($detail['harga_satuan']); ?>"
                        required>
                </div>

                <button type="submit" class="btn-primary">
                    Simpan Perubahan
                </button>

                <a href="detail_pengadaan.php?id=<?= urlencode($id_pengadaan); ?>"
                    class="btn-secondary">
                    Kembali
                </a>

            </form>
        </div>
    </section>

    <?php include '../includes/footer.php'; ?>
</main>
