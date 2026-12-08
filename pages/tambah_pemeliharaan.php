
<?php
require_once '../includes/auth.php';
require_once '../config/koneksi.php';

$alat = $pdo->query("
    SELECT id_alat, kode_alat, nama_alat
    FROM alat_medis
    ORDER BY nama_alat ASC
")->fetchAll();

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $id = trim($_POST['id_pemeliharaan']);
    $id_alat = $_POST['id_alat'];
    $tanggal = $_POST['tanggal_pemeliharaan'];
    $jenis = $_POST['jenis_pemeliharaan'];
    $deskripsi = trim($_POST['deskripsi_singkat']);
    $biaya = (float) $_POST['biaya'];
    $status = $_POST['status_pemeliharaan'];

    if (
        $id === '' ||
        $id_alat === '' ||
        $tanggal === '' ||
        !in_array($jenis, ['preventif', 'korektif']) ||
        $biaya < 0 ||
        !in_array($status, ['dijadwalkan', 'proses', 'selesai'])
    ) {
        $error = 'Mohon isi data dengan benar.';
    } else {
        try {
            $query = $pdo->prepare("
                INSERT INTO pemeliharaan (
                    id_pemeliharaan,
                    id_alat,
                    id_petugas,
                    tanggal_pemeliharaan,
                    jenis_pemeliharaan,
                    deskripsi_singkat,
                    biaya,
                    status_pemeliharaan
                ) VALUES (?, ?, ?, ?, ?, ?, ?, ?)
            ");

            $query->execute([
                $id,
                $id_alat,
                $_SESSION['id_petugas'],
                $tanggal,
                $jenis,
                $deskripsi,
                $biaya,
                $status
            ]);

            header('Location: pemeliharaan.php');
            exit;

        } catch (PDOException $e) {
            $error = 'Gagal menambahkan data. Pastikan ID belum digunakan.';
        }
    }
}

include '../includes/header.php';
include '../includes/sidebar.php';
?>

<main class="main-content">

    <div class="navbar">
        <h2>Tambah Pemeliharaan</h2>
        <div class="user-info">
            <?= htmlspecialchars($_SESSION['nama_petugas']); ?>
            (<?= htmlspecialchars($_SESSION['role']); ?>)
        </div>
    </div>

    <section class="content">

        <h1 class="page-title">Tambah Data Pemeliharaan</h1>
        <p class="page-description">
            Masukkan informasi pemeliharaan alat medis.
        </p>

        <div class="card">

            <?php if ($error !== '') : ?>
                <p class="pesan"><?= htmlspecialchars($error); ?></p>
            <?php endif; ?>

            <form method="POST">

                <div class="form-group">
                    <label>ID Pemeliharaan</label>
                    <input type="text" name="id_pemeliharaan"
                           placeholder="Contoh: PM004" required>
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
                    <label>Tanggal Pemeliharaan</label>
                    <input type="date" name="tanggal_pemeliharaan" required>
                </div>

                <div class="form-group">
                    <label>Jenis Pemeliharaan</label>
                    <select name="jenis_pemeliharaan" required>
                        <option value="">-- Pilih Jenis --</option>
                        <option value="preventif">Preventif</option>
                        <option value="korektif">Korektif</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Deskripsi Singkat</label>
                    <textarea name="deskripsi_singkat"
                              placeholder="Masukkan deskripsi pemeliharaan"></textarea>
                </div>

                <div class="form-group">
                    <label>Biaya Pemeliharaan</label>
                    <input type="number" name="biaya"
                           min="0" step="0.01" value="0" required>
                </div>

                <div class="form-group">
                    <label>Status Pemeliharaan</label>
                    <select name="status_pemeliharaan" required>
                        <option value="dijadwalkan">Dijadwalkan</option>
                        <option value="proses">Proses</option>
                        <option value="selesai">Selesai</option>
                    </select>
                </div>

                <button type="submit" class="btn-primary">
                    Simpan Pemeliharaan
                </button>

                <a href="pemeliharaan.php" class="btn-secondary">
                    Kembali
                </a>

            </form>
        </div>

    </section>

    <?php include '../includes/footer.php'; ?>

</main>
