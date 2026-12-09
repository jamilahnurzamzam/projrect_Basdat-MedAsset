
<?php

require_once '../includes/auth.php';
require_once '../config/koneksi.php';

$query = $pdo->query("
    SELECT * FROM lokasi
    ORDER BY id_lokasi ASC
");

$dataLokasi = $query->fetchAll();

include '../includes/header.php';
include '../includes/sidebar.php';

?>

<main class="main-content">

    <!-- NAVBAR -->
    <div class="navbar">
        <h2>Data Lokasi</h2>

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

                <h1 class="page-title">Data Lokasi</h1>

                <p class="page-description">
                    Kelola informasi gedung, lantai, dan lokasi
                    penyimpanan alat medis dalam sistem MedAsset.
                </p>
            </div>

            <div class="asset-total">
                <span class="asset-total-icon">⌖</span>

                <div>
                    <strong><?= number_format(count($dataLokasi), 0, ',', '.'); ?></strong>
                    <small>Total Lokasi</small>
                </div>
            </div>

        </div>

        <!-- TABLE CARD -->
        <div class="asset-table-card">

            <div class="asset-table-header">

                <div>
                    <span class="section-overline">LOCATION MANAGEMENT</span>

                    <h2>Daftar Lokasi</h2>

                    <p>
                        Informasi lokasi penyimpanan dan penggunaan alat medis.
                    </p>
                </div>

                <a href="tambah_lokasi.php" class="btn-add-asset">
                    <span class="btn-add-icon">+</span>
                    Tambah Lokasi
                </a>

            </div>

            <!-- TABLE -->
            <div class="table-responsive">

                <table class="data-table asset-table">

                    <thead>
                        <tr>
                            <th>No</th>
                            <th>ID Lokasi</th>
                            <th>Nama Lokasi</th>
                            <th>Gedung</th>
                            <th>Lantai</th>
                            <th>Keterangan</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php if (count($dataLokasi) > 0) : ?>

                            <?php $no = 1; ?>

                            <?php foreach ($dataLokasi as $lokasi) : ?>

                                <tr>

                                    <td>
                                        <span class="row-number">
                                            <?= $no++; ?>
                                        </span>
                                    </td>

                                    <td>
                                        <span class="asset-code">
                                            <?= htmlspecialchars($lokasi['id_lokasi']); ?>
                                        </span>
                                    </td>

                                    <td>
                                        <strong class="asset-name">
                                            <?= htmlspecialchars($lokasi['nama_lokasi']); ?>
                                        </strong>
                                    </td>

                                    <td>
                                        <span class="location-building">
                                            <?= htmlspecialchars($lokasi['gedung'] ?? '-'); ?>
                                        </span>
                                    </td>

                                    <td>
                                        <span class="location-floor">
                                            <?= htmlspecialchars($lokasi['lantai'] ?? '-'); ?>
                                        </span>
                                    </td>

                                    <td class="location-description">
                                        <?= htmlspecialchars($lokasi['keterangan'] ?? '-'); ?>
                                    </td>

                                    <td>
                                        <div class="asset-actions">

                                            <a
                                                href="edit_lokasi.php?id=<?= urlencode($lokasi['id_lokasi']); ?>"
                                                class="btn-edit"
                                            >
                                                <span aria-hidden="true">✎</span>
                                                Edit
                                            </a>

                                            <form
                                                action="hapus_lokasi.php"
                                                method="POST"
                                                onsubmit="return confirm('Yakin ingin menghapus lokasi ini?');"
                                            >

                                                <input
                                                    type="hidden"
                                                    name="id_lokasi"
                                                    value="<?= htmlspecialchars($lokasi['id_lokasi']); ?>"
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
                                        <span class="empty-table-icon">⌖</span>

                                        <strong>Belum Ada Data Lokasi</strong>

                                        <p>
                                            Tambahkan lokasi penyimpanan alat medis.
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
                    <strong><?= count($dataLokasi); ?></strong>
                    lokasi
                </span>

                <span class="table-footer-status">
                    <span></span>
                    Data Lokasi
                </span>

            </div>

        </div>

    </section>

    <?php include '../includes/footer.php'; ?>

</main>
</div>

</body>
</html>
