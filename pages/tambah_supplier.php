
<?php
require_once '../includes/auth.php';
require_once '../config/koneksi.php';

$pesan = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_supplier = trim($_POST['id_supplier']);
    $nama_supplier = trim($_POST['nama_supplier']);
    $alamat = trim($_POST['alamat']);
    $no_telp = trim($_POST['no_telp']);
    $email = trim($_POST['email']);

    if ($id_supplier === '' || $nama_supplier === '') {
        $pesan = 'ID dan nama supplier wajib diisi.';
    } else {
        try {
            $query = $pdo->prepare("
                INSERT INTO supplier
                (id_supplier, nama_supplier, alamat, no_telp, email)
                VALUES (?, ?, ?, ?, ?)
            ");

            $query->execute([
                $id_supplier,
                $nama_supplier,
                $alamat,
                $no_telp,
                $email
            ]);

            header('Location: supplier.php');
            exit;

        } catch (PDOException $e) {
            $pesan = 'Gagal menyimpan data. Pastikan ID supplier belum digunakan.';
        }
    }
}

include '../includes/header.php';
include '../includes/sidebar.php';
?>

<main class="main-content">
    <div class="navbar">
        <h2>Tambah Supplier</h2>

        <div class="user-info">
            <?= htmlspecialchars($_SESSION['nama_petugas']); ?>
            (<?= htmlspecialchars($_SESSION['role']); ?>)
        </div>
    </div>

    <section class="content">
        <h1 class="page-title">Tambah Supplier</h1>

        <p class="page-description">
            Masukkan informasi pemasok alat medis.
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
                    <input type="text" name="id_supplier"
                           placeholder="Contoh: SP004" required>
                </div>

                <div class="form-group">
                    <label>Nama Supplier</label>
                    <input type="text" name="nama_supplier"
                           placeholder="Masukkan nama supplier" required>
                </div>

                <div class="form-group">
                    <label>Alamat</label>
                    <textarea name="alamat"
                              placeholder="Masukkan alamat supplier"></textarea>
                </div>

                <div class="form-group">
                    <label>Nomor Telepon</label>
                    <input type="text" name="no_telp"
                           placeholder="Contoh: +6281234567890">
                </div>

                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email"
                           placeholder="Contoh: supplier@gmail.com">
                </div>

                <button type="submit" class="btn-primary">
                    Simpan Supplier
                </button>

                <a href="supplier.php" class="btn-secondary">
                    Kembali
                </a>

            </form>
        </div>
    </section>

    <?php include '../includes/footer.php'; ?>
</main>
