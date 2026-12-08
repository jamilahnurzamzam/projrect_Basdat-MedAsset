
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

    $id_peminjaman = trim($_POST['id_peminjaman']);
    $id_alat = $_POST['id_alat'];
    $nama_peminjam = trim($_POST['nama_peminjam']);
    $unit_peminjam = trim($_POST['unit_peminjam']);
    $tanggal_pinjam = $_POST['tanggal_pinjam'];
    $tanggal_jatuh_tempo = $_POST['tanggal_jatuh_tempo'];
    $jumlah_pinjam = (int) $_POST['jumlah_pinjam'];

    if (
        $id_peminjaman === '' ||
        $id_alat === '' ||
        $nama_peminjam === '' ||
        $tanggal_pinjam === '' ||
        $tanggal_jatuh_tempo === '' ||
        $jumlah_pinjam <= 0 ||
        $tanggal_jatuh_tempo < $tanggal_pinjam
    ) {
        $error = 'Mohon isi data dengan benar.';
    } else {

        try {
            $query = $pdo->prepare("
                INSERT INTO peminjaman (
                    id_peminjaman,
                    id_alat,
                    id_petugas,
                    nama_peminjam,
                    unit_peminjam,
                    tanggal_pinjam,
                    tanggal_jatuh_tempo,
                    tanggal_kembali,
                    jumlah_pinjam,
                    jumlah_kembali,
                    status_peminjaman
                ) VALUES (?, ?, ?, ?, ?, ?, ?, NULL, ?, 0, 'dipinjam')
            ");

            $query->execute([
                $id_peminjaman,
                $id_alat,
                $_SESSION['id_petugas'],
                $nama_peminjam,
                $unit_peminjam,
                $tanggal_pinjam,
                $tanggal_jatuh_tempo,
                $jumlah_pinjam
            ]);

            header('Location: peminjaman.php');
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
        <h2>Tambah Peminjaman</h2>

        <div class="user-info">
            <?= htmlspecialchars($_SESSION['nama_petugas']); ?>
            (<?= htmlspecialchars($_SESSION['role']); ?>)
        </div>
    </div>

    <section class="content">

        <h1 class="page-title">Tambah Data Peminjaman</h1>

        <p class="page-description">
            Masukkan informasi peminjaman alat medis.
        </p>

        <div class="card">

            <?php if ($error !== '') : ?>
                <p class="pesan"><?= htmlspecialchars($error); ?></p>
            <?php endif; ?>

            <form method="POST">

                <div class="form-group">
                    <label>ID Peminjaman</label>
                    <input type="text"
                        name="id_peminjaman"
                        placeholder="Contoh: PJ004"
                        required>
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
                    <label>Nama Peminjam</label>
                    <input type="text"
                        name="nama_peminjam"
                        placeholder="Masukkan nama peminjam"
                        required>
                </div>

                <div class="form-group">
                    <label>Unit Peminjam</label>
                    <input type="text"
                        name="unit_peminjam"
                        placeholder="Contoh: Ruang Pemeriksaan">
                </div>

                <div class="form-group">
                    <label>Tanggal Pinjam</label>
                    <input type="date"
                        name="tanggal_pinjam"
                        required>
                </div>

                <div class="form-group">
                    <label>Tanggal Jatuh Tempo</label>
                    <input type="date"
                        name="tanggal_jatuh_tempo"
                        required>
                </div>

                <div class="form-group">
                    <label>Jumlah Pinjam</label>
                    <input type="number"
                        name="jumlah_pinjam"
                        min="1"
                        placeholder="Masukkan jumlah alat"
                        required>
                </div>

                <button type="submit" class="btn-primary">
                    Simpan Peminjaman
                </button>

                <a href="peminjaman.php" class="btn-secondary">
                    Kembali
                </a>

            </form>

        </div>
    </section>

    <?php include '../includes/footer.php'; ?>

</main>
