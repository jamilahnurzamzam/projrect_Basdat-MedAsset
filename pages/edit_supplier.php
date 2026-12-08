
<?php
require_once '../includes/auth.php';
require_once '../config/koneksi.php';

$id = $_GET['id'] ?? '';

$query = $pdo->prepare("
    SELECT * FROM supplier
    WHERE id_supplier = ?
");
$query->execute([$id]);

$supplier = $query->fetch();

if (!$supplier) {
    die('Data supplier tidak ditemukan.');
}

$pesan = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama_supplier = trim($_POST['nama_supplier']);
    $alamat = trim($_POST['alamat']);
    $no_telp = trim($_POST['no_telp']);
    $email = trim($_POST['email']);

    if ($nama_supplier === '') {
        $pesan = 'Nama supplier wajib diisi.';
    } else {
        $query = $pdo->prepare("
            UPDATE supplier
            SET nama_supplier = ?,
                alamat = ?,
                no_telp = ?,
                email = ?
            WHERE id_supplier = ?
        ");

        $query->execute([
            $nama_supplier,
            $alamat,
            $no_telp,
            $email,
            $id
        ]);

        header('Location: supplier.php');
        exit;
    }
}

include '../includes/header.php';
include '../includes/sidebar.php';
?>

<main class="main-content">
    <div class="navbar">
        <h2>Edit Supplier</h2>

        <div class="user-info">
            <?= htmlspecialchars($_SESSION['nama_petugas']); ?>
            (<?= htmlspecialchars($_SESSION['role']); ?>)
        </div>
    </div>

    <section class="content">
        <h1 class="page-title">Edit Supplier</h1>

        <p class="page-description">
            Ubah informasi pemasok alat medis.
        </p>

        <div class="card">

            <?php if ($pesan !== '') : ?>
                <p class="pesan">
                    <?= htmlspecialchars($pesan); ?>
                </p>
            <?php endif; ?>

            <form method="POST">

                <div class="form-group">
                    <label>ID Supplier</label>
                    <input type="text"
                        value="<?= htmlspecialchars($supplier['id_supplier']); ?>"
                        disabled>
                </div>

                <div class="form-group">
                    <label>Nama Supplier</label>
                    <input type="text" name="nama_supplier"
                        value="<?= htmlspecialchars($supplier['nama_supplier']); ?>"
                        required>
                </div>

                <div class="form-group">
                    <label>Alamat</label>
                    <textarea name="alamat"><?= htmlspecialchars($supplier['alamat'] ?? ''); ?></textarea>
                </div>

                <div class="form-group">
                    <label>Nomor Telepon</label>
                    <input type="text" name="no_telp"
                        value="<?= htmlspecialchars($supplier['no_telp'] ?? ''); ?>">
                </div>

                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email"
                        value="<?= htmlspecialchars($supplier['email'] ?? ''); ?>">
                </div>

                <button type="submit" class="btn-primary">
                    Simpan Perubahan
                </button>

                <a href="supplier.php" class="btn-secondary">
                    Kembali
                </a>

            </form>
        </div>
    </section>

    <?php include '../includes/footer.php'; ?>
</main>
