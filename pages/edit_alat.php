
<?php

require_once '../includes/auth.php';
require_once '../config/koneksi.php';

// Mengambil ID alat dari URL
$id_alat = $_GET['id'] ?? '';

// Mengambil data alat berdasarkan ID
$query = $pdo->prepare("
    SELECT * FROM alat_medis
    WHERE id_alat = :id_alat
");

$query->execute(['id_alat' => $id_alat]);
$alat = $query->fetch();

// Jika data tidak ditemukan
if (!$alat) {
    die('Data alat medis tidak ditemukan!');
}

// Mengambil data kategori dan lokasi
$kategori = $pdo->query(
    "SELECT * FROM kategori ORDER BY nama_kategori ASC"
)->fetchAll();

$lokasi = $pdo->query(
    "SELECT * FROM lokasi ORDER BY nama_lokasi ASC"
)->fetchAll();

$pesan = '';

// Memproses perubahan data
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $id_kategori = $_POST['id_kategori'] ?? '';
    $id_lokasi = $_POST['id_lokasi'] ?? '';
    $kode_alat = trim($_POST['kode_alat'] ?? '');
    $nama_alat = trim($_POST['nama_alat'] ?? '');
    $merek = trim($_POST['merek'] ?? '');
    $spesifikasi = trim($_POST['spesifikasi'] ?? '');
    $satuan = trim($_POST['satuan'] ?? '');

    if (
        $id_kategori === '' ||
        $id_lokasi === '' ||
        $kode_alat === '' ||
        $nama_alat === ''
    ) {
        $pesan = 'Mohon lengkapi seluruh data wajib!';

    } else {

        try {

            $update = $pdo->prepare("
                UPDATE alat_medis SET
                    id_kategori = :id_kategori,
                    id_lokasi = :id_lokasi,
                    kode_alat = :kode_alat,
                    nama_alat = :nama_alat,
                    merek = :merek,
                    spesifikasi = :spesifikasi,
                    satuan = :satuan
                WHERE id_alat = :id_alat
            ");

            $update->execute([
                'id_kategori' => $id_kategori,
                'id_lokasi' => $id_lokasi,
                'kode_alat' => $kode_alat,
                'nama_alat' => $nama_alat,
                'merek' => $merek,
                'spesifikasi' => $spesifikasi,
                'satuan' => $satuan,
                'id_alat' => $id_alat
            ]);

            header('Location: alat_medis.php');
            exit;

        } catch (PDOException $e) {
            $pesan = 'Gagal memperbarui data. Pastikan kode alat tidak digunakan oleh alat lain.';
        }
    }

    // Mempertahankan input jika terjadi kesalahan
    $alat['id_kategori'] = $id_kategori;
    $alat['id_lokasi'] = $id_lokasi;
    $alat['kode_alat'] = $kode_alat;
    $alat['nama_alat'] = $nama_alat;
    $alat['merek'] = $merek;
    $alat['spesifikasi'] = $spesifikasi;
    $alat['satuan'] = $satuan;
}

include '../includes/header.php';
include '../includes/sidebar.php';

?>

<main class="main-content">

    <div class="navbar">
        <h2>Edit Alat Medis</h2>

        <div class="user-info">
            <?= htmlspecialchars($_SESSION['nama_petugas']); ?>
            (<?= htmlspecialchars($_SESSION['role']); ?>)
        </div>
    </div>

    <section class="content">

        <h1 class="page-title">Edit Data Alat Medis</h1>

        <p class="page-description">
            Perbarui informasi alat medis.
        </p>

        <?php if ($pesan !== '') : ?>
            <div class="pesan error">
                <?= htmlspecialchars($pesan); ?>
            </div>
        <?php endif; ?>

        <div class="card">

            <form method="POST">

                <div class="form-group">
                    <label>ID Alat</label>
                    <input type="text"
                        value="<?= htmlspecialchars($alat['id_alat']); ?>"
                        disabled>
                </div>

                <div class="form-group">
                    <label>Kode Alat</label>
                    <input type="text" name="kode_alat"
                        value="<?= htmlspecialchars($alat['kode_alat']); ?>"
                        required>
                </div>

                <div class="form-group">
                    <label>Nama Alat</label>
                    <input type="text" name="nama_alat"
                        value="<?= htmlspecialchars($alat['nama_alat']); ?>"
                        required>
                </div>

                <div class="form-group">
                    <label>Kategori</label>
                    <select name="id_kategori" required>

                        <?php foreach ($kategori as $k) : ?>
                            <option value="<?= htmlspecialchars($k['id_kategori']); ?>"
                                <?= $alat['id_kategori'] == $k['id_kategori'] ? 'selected' : ''; ?>>
                                <?= htmlspecialchars($k['nama_kategori']); ?>
                            </option>
                        <?php endforeach; ?>

                    </select>
                </div>

                <div class="form-group">
                    <label>Lokasi</label>
                    <select name="id_lokasi" required>

                        <?php foreach ($lokasi as $l) : ?>
                            <option value="<?= htmlspecialchars($l['id_lokasi']); ?>"
                                <?= $alat['id_lokasi'] == $l['id_lokasi'] ? 'selected' : ''; ?>>
                                <?= htmlspecialchars($l['nama_lokasi']); ?>
                            </option>
                        <?php endforeach; ?>

                    </select>
                </div>

                <div class="form-group">
                    <label>Merek</label>
                    <input type="text" name="merek"
                        value="<?= htmlspecialchars($alat['merek'] ?? ''); ?>">
                </div>

                <div class="form-group">
                    <label>Spesifikasi</label>
                    <textarea name="spesifikasi"><?= htmlspecialchars($alat['spesifikasi'] ?? ''); ?></textarea>
                </div>

                <div class="form-group">
                    <label>Satuan</label>
                    <input type="text" name="satuan"
                        value="<?= htmlspecialchars($alat['satuan'] ?? ''); ?>">
                </div>

                <button type="submit" class="btn-primary">
                    Simpan Perubahan
                </button>

                <a href="alat_medis.php" class="btn-secondary">
                    Kembali
                </a>

            </form>

        </div>

    </section>

    <?php include '../includes/footer.php'; ?>

</main>
