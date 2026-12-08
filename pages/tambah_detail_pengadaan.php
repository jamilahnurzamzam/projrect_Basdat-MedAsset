
<?php
require_once '../includes/auth.php';
require_once '../config/koneksi.php';

if (!isset($_GET['id'])) {
    header('Location: pengadaan.php');
    exit;
}

$id_pengadaan = $_GET['id'];

// Memastikan pengadaan tersedia
$cekPengadaan = $pdo->prepare("
    SELECT id_pengadaan
    FROM pengadaan
    WHERE id_pengadaan = ?
");
$cekPengadaan->execute([$id_pengadaan]);
$pengadaan = $cekPengadaan->fetch();

if (!$pengadaan) {
    die('Data pengadaan tidak ditemukan.');
}

// Mengambil daftar alat medis
$alat = $pdo->query("
    SELECT id_alat, kode_alat, nama_alat
    FROM alat_medis
    ORDER BY nama_alat ASC
")->fetchAll();

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_detail = trim($_POST['id_detail']);
    $id_alat = $_POST['id_alat'];
    $jumlah = (int) $_POST['jumlah'];
    $harga_satuan = (float) $_POST['harga_satuan'];

    if (
        $id_detail === '' ||
        $id_alat === '' ||
        $jumlah <= 0 ||
        $harga_satuan < 0
    ) {
        $error = 'Mohon isi semua data dengan benar.';
    } else {
        try {
            $query = $pdo->prepare("
                INSERT INTO detail_pengadaan
                (id_detail, id_pengadaan, id_alat, jumlah, harga_satuan)
                VALUES (?, ?, ?, ?, ?)
            ");

            $query->execute([
                $id_detail,
                $id_pengadaan,
                $id_alat,
                $jumlah,
                $harga_satuan
            ]);

            header('Location: detail_pengadaan.php?id=' . urlencode($id_pengadaan));
            exit;

        } catch (PDOException $e) {
            $error = 'Gagal menambahkan detail. Pastikan ID detail belum digunakan dan alat tersedia.';
        }
    }
}

include '../includes/header.php';
include '../includes/sidebar.php';
?>

<main class="main-content">
    <div class="navbar">
        <h2>Tambah Detail Pengadaan</h2>

        <div class="user-info">
            <?= htmlspecialchars($_SESSION['nama_petugas']); ?>
            (<?= htmlspecialchars($_SESSION['role']); ?>)
        </div>
    </div>

    <section class="content">
        <h1 class="page-title">Tambah Detail Pengadaan</h1>

        <p class="page-description">
            Tambahkan alat medis ke dalam pengadaan
            <?= htmlspecialchars($id_pengadaan); ?>.
        </p>

        <div class="card">

            <?php if ($error !== '') : ?>
                <p class="pesan"><?= htmlspecialchars($error); ?></p>
            <?php endif; ?>

            <form method="POST">

                <div class="form-group">
                    <label>ID Detail</label>
                    <input type="text" name="id_detail"
                           placeholder="Contoh: DT005" required>
                </div>

                <div class="form-group">
                    <label>Alat Medis</label>
                    <select name="id_alat" required>
                        <option value="">-- Pilih Alat Medis --</option>

                        <?php foreach ($alat as $a) : ?>
                            <option value="<?= htmlspecialchars($a['id_alat']); ?>">
                                <?= htmlspecialchars($a['kode_alat'] . ' - ' . $a['nama_alat']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label>Jumlah</label>
                    <input type="number" name="jumlah"
                           min="1" placeholder="Masukkan jumlah" required>
                </div>

                <div class="form-group">
                    <label>Harga Satuan</label>
                    <input type="number" name="harga_satuan"
                           min="0" step="0.01"
                           placeholder="Masukkan harga satuan" required>
                </div>

                <button type="submit" class="btn-primary">
                    Simpan Detail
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
