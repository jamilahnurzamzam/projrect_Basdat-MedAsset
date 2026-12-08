
<?php
require_once '../includes/auth.php';
require_once '../config/koneksi.php';

if (!isset($_GET['id'])) {
    header('Location: peminjaman.php');
    exit;
}

$id_peminjaman = $_GET['id'];

// Mengambil data peminjaman
$query = $pdo->prepare("
    SELECT *
    FROM peminjaman
    WHERE id_peminjaman = ?
");
$query->execute([$id_peminjaman]);
$data = $query->fetch();

if (!$data) {
    die('Data peminjaman tidak ditemukan.');
}

// Mengambil daftar alat medis
$alat = $pdo->query("
    SELECT id_alat, kode_alat, nama_alat
    FROM alat_medis
    ORDER BY nama_alat ASC
")->fetchAll();

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_alat = $_POST['id_alat'];
    $nama_peminjam = trim($_POST['nama_peminjam']);
    $unit_peminjam = trim($_POST['unit_peminjam']);
    $tanggal_pinjam = $_POST['tanggal_pinjam'];
    $tanggal_jatuh_tempo = $_POST['tanggal_jatuh_tempo'];
    $tanggal_kembali = $_POST['tanggal_kembali'] !== ''
        ? $_POST['tanggal_kembali']
        : null;
    $jumlah_pinjam = (int) $_POST['jumlah_pinjam'];
    $jumlah_kembali = (int) $_POST['jumlah_kembali'];
    $status_peminjaman = $_POST['status_peminjaman'];

    $status_valid = [
        'dipinjam',
        'sebagian kembali',
        'selesai'
    ];

    if (
        $id_alat === '' ||
        $nama_peminjam === '' ||
        $tanggal_pinjam === '' ||
        $tanggal_jatuh_tempo === '' ||
        $jumlah_pinjam <= 0 ||
        $jumlah_kembali < 0 ||
        $jumlah_kembali > $jumlah_pinjam ||
        !in_array($status_peminjaman, $status_valid) ||
        $tanggal_jatuh_tempo < $tanggal_pinjam
    ) {
        $error = 'Data tidak valid. Periksa kembali isian kamu.';
    } else {
        try {
            $update = $pdo->prepare("
                UPDATE peminjaman
                SET id_alat = ?,
                    nama_peminjam = ?,
                    unit_peminjam = ?,
                    tanggal_pinjam = ?,
                    tanggal_jatuh_tempo = ?,
                    tanggal_kembali = ?,
                    jumlah_pinjam = ?,
                    jumlah_kembali = ?,
                    status_peminjaman = ?
                WHERE id_peminjaman = ?
            ");

            $update->execute([
                $id_alat,
                $nama_peminjam,
                $unit_peminjam,
                $tanggal_pinjam,
                $tanggal_jatuh_tempo,
                $tanggal_kembali,
                $jumlah_pinjam,
                $jumlah_kembali,
                $status_peminjaman,
                $id_peminjaman
            ]);

            header('Location: peminjaman.php');
            exit;

        } catch (PDOException $e) {
            $error = 'Gagal memperbarui data peminjaman.';
        }
    }
}

include '../includes/header.php';
include '../includes/sidebar.php';
?>

<main class="main-content">

    <div class="navbar">
        <h2>Edit Peminjaman</h2>

        <div class="user-info">
            <?= htmlspecialchars($_SESSION['nama_petugas']); ?>
            (<?= htmlspecialchars($_SESSION['role']); ?>)
        </div>
    </div>

    <section class="content">

        <h1 class="page-title">Edit Data Peminjaman</h1>

        <p class="page-description">
            Ubah informasi peminjaman alat medis.
        </p>

        <div class="card">

            <?php if ($error !== '') : ?>
                <p class="pesan"><?= htmlspecialchars($error); ?></p>
            <?php endif; ?>

            <form method="POST">

                <div class="form-group">
                    <label>ID Peminjaman</label>
                    <input type="text"
                        value="<?= htmlspecialchars($data['id_peminjaman']); ?>"
                        disabled>
                </div>

                <div class="form-group">
                    <label>Alat Medis</label>
                    <select name="id_alat" required>
                        <?php foreach ($alat as $a) : ?>
                            <option
                                value="<?= htmlspecialchars($a['id_alat']); ?>"
                                <?= $data['id_alat'] === $a['id_alat'] ? 'selected' : ''; ?>>
                                <?= htmlspecialchars($a['kode_alat'] . ' - ' . $a['nama_alat']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label>Nama Peminjam</label>
                    <input type="text" name="nama_peminjam"
                        value="<?= htmlspecialchars($data['nama_peminjam']); ?>"
                        required>
                </div>

                <div class="form-group">
                    <label>Unit Peminjam</label>
                    <input type="text" name="unit_peminjam"
                        value="<?= htmlspecialchars($data['unit_peminjam'] ?? ''); ?>">
                </div>

                <div class="form-group">
                    <label>Tanggal Pinjam</label>
                    <input type="date" name="tanggal_pinjam"
                        value="<?= htmlspecialchars($data['tanggal_pinjam']); ?>"
                        required>
                </div>

                <div class="form-group">
                    <label>Tanggal Jatuh Tempo</label>
                    <input type="date" name="tanggal_jatuh_tempo"
                        value="<?= htmlspecialchars($data['tanggal_jatuh_tempo']); ?>"
                        required>
                </div>

                <div class="form-group">
                    <label>Tanggal Kembali</label>
                    <input type="date" name="tanggal_kembali"
                        value="<?= htmlspecialchars($data['tanggal_kembali'] ?? ''); ?>">
                </div>

                <div class="form-group">
                    <label>Jumlah Pinjam</label>
                    <input type="number" name="jumlah_pinjam"
                        min="1"
                        value="<?= htmlspecialchars($data['jumlah_pinjam']); ?>"
                        required>
                </div>

                <div class="form-group">
                    <label>Jumlah Kembali</label>
                    <input type="number" name="jumlah_kembali"
                        min="0"
                        value="<?= htmlspecialchars($data['jumlah_kembali']); ?>"
                        required>
                </div>

                <div class="form-group">
                    <label>Status Peminjaman</label>
                    <select name="status_peminjaman" required>
                        <option value="dipinjam"
                            <?= $data['status_peminjaman'] === 'dipinjam' ? 'selected' : ''; ?>>
                            Dipinjam
                        </option>

                        <option value="sebagian kembali"
                            <?= $data['status_peminjaman'] === 'sebagian kembali' ? 'selected' : ''; ?>>
                            Sebagian Kembali
                        </option>

                        <option value="selesai"
                            <?= $data['status_peminjaman'] === 'selesai' ? 'selected' : ''; ?>>
                            Selesai
                        </option>
                    </select>
                </div>

                <button type="submit" class="btn-primary">
                    Simpan Perubahan
                </button>

                <a href="peminjaman.php" class="btn-secondary">
                    Kembali
                </a>

            </form>

        </div>
    </section>

    <?php include '../includes/footer.php'; ?>

</main>
