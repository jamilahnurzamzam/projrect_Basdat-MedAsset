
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

    <!-- NAVBAR -->
    <div class="navbar">
        <h2>Data Supplier</h2>

        <div class="user-info">
            <?= htmlspecialchars($_SESSION['nama_petugas']); ?>
            (<?= htmlspecialchars($_SESSION['role']); ?>)
        </div>
    </div>

    <section class="content asset-page">

        <!-- PAGE HEADING -->
        <div class="page-heading-row">

            <div>
                <span class="section-overline">MASTER DATA PENGADAAN</span>

                <h1 class="page-title">Data Supplier</h1>

                <p class="page-description">
                    Kelola informasi pemasok dan mitra penyedia
                    alat medis yang bekerja sama dengan fasilitas kesehatan.
                </p>
            </div>

            <div class="asset-total">
                <span class="asset-total-icon">♧</span>

                <div>
                    <strong><?= number_format(count($dataSupplier), 0, ',', '.'); ?></strong>
                    <small>Total Supplier</small>
                </div>
            </div>

        </div>

        <!-- TABLE CARD -->
        <div class="asset-table-card">

            <div class="asset-table-header">

                <div>
                    <span class="section-overline">SUPPLIER MANAGEMENT</span>

                    <h2>Daftar Supplier</h2>

                    <p>
                        Informasi pemasok yang tercatat dalam sistem MedAsset.
                    </p>
                </div>

                <a href="tambah_supplier.php" class="btn-add-asset">
                    <span class="btn-add-icon">+</span>
                    Tambah Supplier
                </a>

            </div>

            <!-- TABLE -->
            <div class="table-responsive">

                <table class="data-table asset-table">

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

                                    <td>
                                        <span class="row-number">
                                            <?= $no++; ?>
                                        </span>
                                    </td>

                                    <td>
                                        <span class="asset-code">
                                            <?= htmlspecialchars($supplier['id_supplier']); ?>
                                        </span>
                                    </td>

                                    <td>
                                        <strong class="asset-name">
                                            <?= htmlspecialchars($supplier['nama_supplier']); ?>
                                        </strong>
                                    </td>

                                    <td class="supplier-address">
                                        <?= htmlspecialchars($supplier['alamat'] ?? '-'); ?>
                                    </td>

                                    <td>
                                        <span class="supplier-phone">
                                            <?= htmlspecialchars($supplier['no_telp'] ?? '-'); ?>
                                        </span>
                                    </td>

                                    <td>
                                        <span class="supplier-email">
                                            <?= htmlspecialchars($supplier['email'] ?? '-'); ?>
                                        </span>
                                    </td>

                                    <td>
                                        <div class="asset-actions">

                                            <a
                                                href="edit_supplier.php?id=<?= urlencode($supplier['id_supplier']); ?>"
                                                class="btn-edit"
                                            >
                                                <span aria-hidden="true">✎</span>
                                                Edit
                                            </a>

                                            <form
                                                action="hapus_supplier.php"
                                                method="POST"
                                                onsubmit="return confirm('Yakin ingin menghapus supplier ini?');"
                                            >

                                                <input
                                                    type="hidden"
                                                    name="id_supplier"
                                                    value="<?= htmlspecialchars($supplier['id_supplier']); ?>"
                                                >

                                                <button type="submit" class="btn-hapus">
                                                    <span aria-hidden="true">×</span>
                                                    Hapus
                                                </button>

                                            </form>

                                        </div>
                                    </td>

                                </tr>

                            <?php endforeach; ?>

                        <?php else : ?>

                            <tr>
                                <td colspan="7" class="empty-table">

                                    <div class="empty-table-content">
                                        <span class="empty-table-icon">♧</span>

                                        <strong>Belum Ada Data Supplier</strong>

                                        <p>
                                            Tambahkan informasi pemasok alat medis.
                                        </p>
                                    </div>

                                </td>
                            </tr>

                        <?php endif; ?>

                    </tbody>

                </table>

            </div>

            <!-- TABLE FOOTER -->
            <div class="asset-table-footer">

                <span>
                    Menampilkan
                    <strong><?= count($dataSupplier); ?></strong>
                    supplier
                </span>

                <span class="table-footer-status">
                    <span></span>
                    Data Supplier
                </span>

            </div>

        </div>

    </section>

    <?php include '../includes/footer.php'; ?>

</main>
</div>

</body>
</html>
