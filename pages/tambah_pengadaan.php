
<?php
require_once '../includes/auth.php';
require_once '../config/koneksi.php';

// Mengambil daftar supplier
$supplier = $pdo->query("
    SELECT id_supplier, nama_supplier
    FROM supplier
    ORDER BY nama_supplier ASC
")->fetchAll();

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_pengadaan = trim($_POST['id_pengadaan']);
    $id_supplier = $_POST['id_supplier'];
    $tanggal_pengadaan = $_POST['tanggal_pengadaan'];
    $no_faktur = trim($_POST['no_faktur']);
    $status_pengadaan = $_POST['status_pengadaan'];

    if (
        $id_pengadaan === '' ||
        $id_supplier === '' ||
        $tanggal_pengadaan === '' ||
        !in_array($status_pengadaan, ['draft', 'diterima', 'dibatalkan'])
    ) {
        $error = 'Mohon lengkapi data dengan benar.';
    } else {
        try {
            $query = $pdo->prepare("
                INSERT INTO pengadaan
                (id_pengadaan, id_supplier, id_petugas,
                 tanggal_pengadaan, no_faktur, status_pengadaan)
                VALUES (?, ?, ?, ?, ?, ?)
            ");

            $query->execute([
                $id_pengadaan,
                $id_supplier,
                $_SESSION['id_petugas'],
                $tanggal_pengadaan,
                $no_faktur,
                $status_pengadaan
            ]);

            header('Location: pengadaan.php');
            exit;

        } catch (PDOException $e) {
            $error = 'Gagal menyimpan pengadaan. Pastikan ID belum digunakan dan supplier tersedia.';
        }
    }
}

include '../includes/header.php';
include '../includes/sidebar.php';
?>

<main class="main-content">
    <div class="navbar">
        <h2>Tambah Pengadaan</h2>
        <div class="user-info">
            <?= htmlspecialchars($_SESSION['nama_petugas']); ?>
            (<?= htmlspecialchars($_SESSION['role']); ?>)
        </div>
    </div>

    <section class="content">
        <h1 class="page-title">Tambah Pengadaan</h1>
        <p class="page-description">
            Masukkan informasi pengadaan alat medis.
        </p>

        <div class="card">
            <?php if ($error !== '') : ?>
                <p class="pesan"><?= htmlspecialchars($error); ?></p>
            <?php endif; ?>

            <form method="POST">
                <div class="form-group">
                    <label>ID Pengadaan</label>
                    <input type="text" name="id_pengadaan"
                           placeholder="Contoh: PG004" required>
                </div>

                <div class="form-group">
                    <label>Supplier</label>
                    <select name="id_supplier" required>
                        <option value="">-- Pilih Supplier --</option>
                        <?php foreach ($supplier as $s) : ?>
                            <option value="<?= htmlspecialchars($s['id_supplier']); ?>">
                                <?= htmlspecialchars($s['nama_supplier']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label>Tanggal Pengadaan</label>
                    <input type="date" name="tanggal_pengadaan" required>
                </div>

                <div class="form-group">
                    <label>Nomor Faktur</label>
                    <input type="text" name="no_faktur"
                           placeholder="Contoh: INV-004">
                </div>

                <div class="form-group">
                    <label>Status Pengadaan</label>
                    <select name="status_pengadaan" required>
                        <option value="">-- Pilih Status --</option>
                        <option value="draft">Draft</option>
                        <option value="diterima">Diterima</option>
                        <option value="dibatalkan">Dibatalkan</option>
                    </select>
                </div>

                <button type="submit" class="btn-primary">
                    Simpan Pengadaan
                </button>

                <a href="pengadaan.php" class="btn-secondary">
                    Kembali
                </a>
            </form>
        </div>
    </section>

    <?php include '../includes/footer.php'; ?>
</main>
