
<?php
require_once '../includes/auth.php';
require_once '../config/koneksi.php';

if (!isset($_GET['id'])) {
    header('Location: pemeliharaan.php');
    exit;
}

$id = $_GET['id'];

$query = $pdo->prepare("
    SELECT * FROM pemeliharaan
    WHERE id_pemeliharaan = ?
");
$query->execute([$id]);
$data = $query->fetch();

if (!$data) {
    die('Data pemeliharaan tidak ditemukan.');
}

$alat = $pdo->query("
    SELECT id_alat, kode_alat, nama_alat
    FROM alat_medis
    ORDER BY nama_alat ASC
")->fetchAll();

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $id_alat = $_POST['id_alat'];
    $tanggal = $_POST['tanggal_pemeliharaan'];
    $jenis = $_POST['jenis_pemeliharaan'];
    $deskripsi = trim($_POST['deskripsi_singkat']);
    $biaya = (float) $_POST['biaya'];
    $status = $_POST['status_pemeliharaan'];

    if (
        $id_alat === '' ||
        $tanggal === '' ||
        !in_array($jenis, ['preventif', 'korektif']) ||
        $biaya < 0 ||
        !in_array($status, ['dijadwalkan', 'proses', 'selesai'])
    ) {
        $error = 'Mohon isi data dengan benar.';
    } else {
        try {
            $update = $pdo->prepare("
                UPDATE pemeliharaan
                SET id_alat = ?,
                    tanggal_pemeliharaan = ?,
                    jenis_pemeliharaan = ?,
                    deskripsi_singkat = ?,
                    biaya = ?,
                    status_pemeliharaan = ?
                WHERE id_pemeliharaan = ?
            ");

            $update->execute([
                $id_alat,
                $tanggal,
                $jenis,
                $deskripsi,
                $biaya,
                $status,
                $id
            ]);

            header('Location: pemeliharaan.php');
            exit;

        } catch (PDOException $e) {
            $error = 'Gagal memperbarui data pemeliharaan.';
        }
    }
}

include '../includes/header.php';
include '../includes/sidebar.php';
?>

<main class="main-content">

    <div class="navbar">
        <h2>Edit Pemeliharaan</h2>
        <div class="user-info">
            <?= htmlspecialchars($_SESSION['nama_petugas']); ?>
            (<?= htmlspecialchars($_SESSION['role']); ?>)
        </div>
    </div>

    <section class="content">

        <h1 class="page-title">Edit Data Pemeliharaan</h1>
        <p class="page-description">
            Ubah informasi pemeliharaan alat medis.
        </p>

        <div class="card">

            <?php if ($error !== '') : ?>
                <p class="pesan"><?= htmlspecialchars($error); ?></p>
            <?php endif; ?>

            <form method="POST">

                <div class="form-group">
                    <label>ID Pemeliharaan</label>
                    <input type="text"
                           value="<?= htmlspecialchars($data['id_pemeliharaan']); ?>"
                           disabled>
                </div>

                <div class="form-group">
                    <label>Alat Medis</label>
                    <select name="id_alat" required>
                        <?php foreach ($alat as $a) : ?>
                            <option value="<?= htmlspecialchars($a['id_alat']); ?>"
                                <?= $data['id_alat'] === $a['id_alat'] ? 'selected' : ''; ?>>
                                <?= htmlspecialchars($a['kode_alat'] . ' - ' . $a['nama_alat']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label>Tanggal Pemeliharaan</label>
                    <input type="date" name="tanggal_pemeliharaan"
                           value="<?= htmlspecialchars($data['tanggal_pemeliharaan']); ?>"
                           required>
                </div>

                <div class="form-group">
                    <label>Jenis Pemeliharaan</label>
                    <select name="jenis_pemeliharaan" required>
                        <option value="preventif"
                            <?= $data['jenis_pemeliharaan'] === 'preventif' ? 'selected' : ''; ?>>
                            Preventif
                        </option>
                        <option value="korektif"
                            <?= $data['jenis_pemeliharaan'] === 'korektif' ? 'selected' : ''; ?>>
                            Korektif
                        </option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Deskripsi Singkat</label>
                    <textarea name="deskripsi_singkat"><?= htmlspecialchars($data['deskripsi_singkat'] ?? ''); ?></textarea>
                </div>

                <div class="form-group">
                    <label>Biaya Pemeliharaan</label>
                    <input type="number" name="biaya"
                           min="0" step="0.01"
                           value="<?= htmlspecialchars($data['biaya']); ?>"
                           required>
                </div>

                <div class="form-group">
                    <label>Status Pemeliharaan</label>
                    <select name="status_pemeliharaan" required>
                        <option value="dijadwalkan"
                            <?= $data['status_pemeliharaan'] === 'dijadwalkan' ? 'selected' : ''; ?>>
                            Dijadwalkan
                        </option>
                        <option value="proses"
                            <?= $data['status_pemeliharaan'] === 'proses' ? 'selected' : ''; ?>>
                            Proses
                        </option>
                        <option value="selesai"
                            <?= $data['status_pemeliharaan'] === 'selesai' ? 'selected' : ''; ?>>
                            Selesai
                        </option>
                    </select>
                </div>

                <button type="submit" class="btn-primary">
                    Simpan Perubahan
                </button>

                <a href="pemeliharaan.php" class="btn-secondary">
                    Kembali
                </a>

            </form>
        </div>

    </section>

    <?php include '../includes/footer.php'; ?>

</main>
