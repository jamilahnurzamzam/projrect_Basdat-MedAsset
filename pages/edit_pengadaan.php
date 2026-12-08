
<?php
require_once '../includes/auth.php';
require_once '../config/koneksi.php';

if (!isset($_GET['id'])) {
    header('Location: pengadaan.php');
    exit;
}

$id_pengadaan = $_GET['id'];

// Mengambil data pengadaan
$query = $pdo->prepare("
    SELECT * FROM pengadaan
    WHERE id_pengadaan = ?
");
$query->execute([$id_pengadaan]);
$pengadaan = $query->fetch();

if (!$pengadaan) {
    die('Data pengadaan tidak ditemukan.');
}

// Mengambil daftar supplier
$supplier = $pdo->query("
    SELECT id_supplier, nama_supplier
    FROM supplier
    ORDER BY nama_supplier ASC
")->fetchAll();

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_supplier = $_POST['id_supplier'];
    $tanggal_pengadaan = $_POST['tanggal_pengadaan'];
    $no_faktur = trim($_POST['no_faktur']);
    $status_pengadaan = $_POST['status_pengadaan'];

    if (
        $id_supplier === '' ||
        $tanggal_pengadaan === '' ||
        !in_array($status_pengadaan, ['draft', 'diterima', 'dibatalkan'])
    ) {
        $error = 'Mohon lengkapi data dengan benar.';
    } else {
        try {
            $update = $pdo->prepare("
                UPDATE pengadaan
                SET id_supplier = ?,
                    tanggal_pengadaan = ?,
                    no_faktur = ?,
                    status_pengadaan = ?
                WHERE id_pengadaan = ?
            ");

            $update->execute([
                $id_supplier,
                $tanggal_pengadaan,
                $no_faktur,
                $status_pengadaan,
                $id_pengadaan
            ]);

            header('Location: pengadaan.php');
            exit;

        } catch (PDOException $e) {
            $error = 'Gagal memperbarui data pengadaan.';
        }
    }
}

include '../includes/header.php';
include '../includes/sidebar.php';
?>

<main class="main-content">
    <div class="navbar">
        <h2>Edit Pengadaan</h2>
        <div class="user-info">
            <?= htmlspecialchars($_SESSION['nama_petugas']); ?>
            (<?= htmlspecialchars($_SESSION['role']); ?>)
        </div>
    </div>

    <section class="content">
        <h1 class="page-title">Edit Pengadaan</h1>
        <p class="page-description">
            Ubah informasi pengadaan alat medis.
        </p>

        <div class="card">

            <?php if ($error !== '') : ?>
                <p class="pesan"><?= htmlspecialchars($error); ?></p>
            <?php endif; ?>

            <form method="POST">

                <div class="form-group">
                    <label>ID Pengadaan</label>
                    <input type="text"
                        value="<?= htmlspecialchars($pengadaan['id_pengadaan']); ?>"
                        disabled>
                </div>

                <div class="form-group">
                    <label>Supplier</label>
                    <select name="id_supplier" required>
                        <?php foreach ($supplier as $s) : ?>
                            <option
                                value="<?= htmlspecialchars($s['id_supplier']); ?>"
                                <?= $pengadaan['id_supplier'] === $s['id_supplier'] ? 'selected' : ''; ?>>
                                <?= htmlspecialchars($s['nama_supplier']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label>Tanggal Pengadaan</label>
                    <input type="date" name="tanggal_pengadaan"
                        value="<?= htmlspecialchars($pengadaan['tanggal_pengadaan']); ?>"
                        required>
                </div>

                <div class="form-group">
                    <label>Nomor Faktur</label>
                    <input type="text" name="no_faktur"
                        value="<?= htmlspecialchars($pengadaan['no_faktur'] ?? ''); ?>">
                </div>

                <div class="form-group">
                    <label>Status Pengadaan</label>
                    <select name="status_pengadaan" required>
                        <option value="draft" <?= $pengadaan['status_pengadaan'] === 'draft' ? 'selected' : ''; ?>>Draft</option>
                        <option value="diterima" <?= $pengadaan['status_pengadaan'] === 'diterima' ? 'selected' : ''; ?>>Diterima</option>
                        <option value="dibatalkan" <?= $pengadaan['status_pengadaan'] === 'dibatalkan' ? 'selected' : ''; ?>>Dibatalkan</option>
                    </select>
                </div>

                <button type="submit" class="btn-primary">
                    Simpan Perubahan
                </button>

                <a href="pengadaan.php" class="btn-secondary">
                    Kembali
                </a>

            </form>
        </div>
    </section>

    <?php include '../includes/footer.php'; ?>
</main>
