
<?php
require_once '../includes/auth.php';
require_once '../config/koneksi.php';

$query = $pdo->query("
    SELECT * FROM supplier
    ORDER BY id_supplier ASC
");

$dataSupplier = $query->fetchAll();

include '../includes/header.php';
include '../includes/sidebar.php';
?>

<main class="main-content">
    <div class="navbar">
        <h2>Data Supplier</h2>

        <div class="user-info">
            <?= htmlspecialchars($_SESSION['nama_petugas']); ?>
            (<?= htmlspecialchars($_SESSION['role']); ?>)
        </div>
    </div>

    <section class="content">
        <h1 class="page-title">Data Supplier</h1>

        <p class="page-description">
            Daftar pemasok alat medis yang bekerja sama dengan fasilitas kesehatan.
        </p>

        <div class="card">
            <h3>Daftar Supplier</h3>

            <a href="tambah_supplier.php" class="btn-primary">
                + Tambah Supplier
            </a>

            <table class="data-table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>ID Supplier</th>
                        <th>Nama Supplier</th>
                        <th>Alamat</th>
                        <th>No. Telepon</th>
                        <th>Email</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    <?php if (count($dataSupplier) > 0) : ?>
                        <?php $no = 1; ?>

                        <?php foreach ($dataSupplier as $supplier) : ?>
                            <tr>
                                <td><?= $no++; ?></td>

                                <td><?= htmlspecialchars($supplier['id_supplier']); ?></td>

                                <td><?= htmlspecialchars($supplier['nama_supplier']); ?></td>

                                <td><?= htmlspecialchars($supplier['alamat'] ?? '-'); ?></td>

                                <td><?= htmlspecialchars($supplier['no_telp'] ?? '-'); ?></td>

                                <td><?= htmlspecialchars($supplier['email'] ?? '-'); ?></td>

                                
                                <td>
                                    <div class="aksi-kategori">
                                        <a href="edit_supplier.php?id=<?= urlencode($supplier['id_supplier']); ?>"
                                            class="btn-edit">
                                            Edit
                                        </a>

                                        <form action="hapus_supplier.php" method="POST"
                                            onsubmit="return confirm('Yakin ingin menghapus supplier ini?');">

                                            <input type="hidden" name="id_supplier"
                                                value="<?= htmlspecialchars($supplier['id_supplier']); ?>">

                                            <button type="submit" class="btn-hapus">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>

                    <?php else : ?>
                        <tr>
                            <td colspan="6">Belum ada data supplier.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </section>

    <?php include '../includes/footer.php'; ?>
</main>
