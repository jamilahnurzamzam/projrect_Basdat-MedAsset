
<?php

require_once '../includes/auth.php';
require_once '../config/koneksi.php';

// Mengambil seluruh data kategori
$query = $pdo->query("
    SELECT * FROM kategori
    ORDER BY id_kategori ASC
");

$dataKategori = $query->fetchAll();

include '../includes/header.php';
include '../includes/sidebar.php';

?>

<main class="main-content">

    <!-- NAVBAR -->
    <div class="navbar">
        <h2>Data Kategori</h2>

        <div class="user-info">
            <?= htmlspecialchars($_SESSION['nama_petugas']); ?>
            (<?= htmlspecialchars($_SESSION['role']); ?>)
        </div>
    </div>

    <section class="content asset-page">

        <!-- PAGE HEADING -->
        <div class="page-heading-row">

            <div>
                <span class="section-overline">MASTER DATA INVENTARIS</span>

                <h1 class="page-title">Data Kategori</h1>

                <p class="page-description">
                    Kelola pengelompokan kategori untuk setiap alat medis
                    agar data inventaris lebih terorganisir.
                </p>
            </div>

            <div class="asset-total">
                <span class="asset-total-icon">▦</span>

                <div>
                    <strong><?= number_format(count($dataKategori), 0, ',', '.'); ?></strong>
                    <small>Total Kategori</small>
                </div>
            </div>

        </div>

        <!-- TABLE CARD -->
        <div class="asset-table-card">

            <div class="asset-table-header">

                <div>
                    <span class="section-overline">CATEGORY MANAGEMENT</span>

                    <h2>Daftar Kategori</h2>

                    <p>
                        Informasi kategori alat medis yang terdaftar dalam sistem.
                    </p>
                </div>

                <a href="tambah_kategori.php" class="btn-add-asset">
                    <span class="btn-add-icon">+</span>
                    Tambah Kategori
                </a>

            </div>

            <!-- TABLE -->
            <div class="table-responsive">

                <table class="data-table asset-table">

                    <thead>
                        <tr>
                            <th>No</th>
                            <th>ID Kategori</th>
                            <th>Nama Kategori</th>
                            <th>Deskripsi</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php if (count($dataKategori) > 0) : ?>

                            <?php $no = 1; ?>

                            <?php foreach ($dataKategori as $kategori) : ?>

                                <tr>

                                    <td>
                                        <span class="row-number">
                                            <?= $no++; ?>
                                        </span>
                                    </td>

                                    <td>
                                        <span class="asset-code">
                                            <?= htmlspecialchars($kategori['id_kategori']); ?>
                                        </span>
                                    </td>

                                    <td>
                                        <strong class="asset-name">
                                            <?= htmlspecialchars($kategori['nama_kategori']); ?>
                                        </strong>
                                    </td>

                                    <td class="category-description">
                                        <?= htmlspecialchars($kategori['deskripsi_singkat'] ?? '-'); ?>
                                    </td>

                                    <td>
                                        <div class="asset-actions aksi-kategori">

                                            <a
                                                href="edit_kategori.php?id=<?= urlencode($kategori['id_kategori']); ?>"
                                                class="btn-edit"
                                            >
                                                <span aria-hidden="true">✎</span>
                                                Edit
                                            </a>

                                            <form
                                                action="hapus_kategori.php"
                                                method="POST"
                                                onsubmit="return confirm('Yakin ingin menghapus kategori ini?');"
                                            >

                                                <input
                                                    type="hidden"
                                                    name="id_kategori"
                                                    value="<?= htmlspecialchars($kategori['id_kategori']); ?>"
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
                                <td colspan="5" class="empty-table">

                                    <div class="empty-table-content">
                                        <span class="empty-table-icon">▦</span>

                                        <strong>Belum Ada Data Kategori</strong>

                                        <p>
                                            Tambahkan kategori alat medis untuk mulai mengelola inventaris.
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
                    <strong><?= count($dataKategori); ?></strong>
                    kategori
                </span>

                <span class="table-footer-status">
                    <span></span>
                    Data Kategori
                </span>

            </div>

        </div>

    </section>

    <?php include '../includes/footer.php'; ?>

</main>
</div>

</body>
</html>
