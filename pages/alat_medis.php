
<?php

require_once '../includes/auth.php';
require_once '../config/koneksi.php';

// Mengambil data alat medis beserta kategori dan lokasi
$query = $pdo->query("
    SELECT
        alat_medis.*,
        kategori.nama_kategori,
        lokasi.nama_lokasi
    FROM alat_medis
    INNER JOIN kategori
        ON alat_medis.id_kategori = kategori.id_kategori
    INNER JOIN lokasi
        ON alat_medis.id_lokasi = lokasi.id_lokasi
    ORDER BY alat_medis.id_alat ASC
");

$dataAlat = $query->fetchAll();

// Memanggil header dan sidebar
include '../includes/header.php';
include '../includes/sidebar.php';

?>

<main class="main-content">

    <!-- NAVBAR -->
    <div class="navbar">
        <h2>Data Alat Medis</h2>

        <div class="user-info">
            <?= htmlspecialchars($_SESSION['nama_petugas']); ?>
            (<?= htmlspecialchars($_SESSION['role']); ?>)
        </div>
    </div>

    <!-- KONTEN HALAMAN -->
    <section class="content asset-page">

        <!-- PAGE HEADING -->
        <div class="page-heading-row">

            <div>
                <span class="section-overline">MASTER DATA INVENTARIS</span>

                <h1 class="page-title">
                    Data Alat Medis
                </h1>

                <p class="page-description">
                    Kelola informasi, kategori, lokasi, dan inventaris
                    alat medis yang tercatat dalam sistem MedAsset.
                </p>
            </div>

            <div class="asset-total">
                <span class="asset-total-icon">+</span>

                <div>
                    <strong><?= number_format(count($dataAlat), 0, ',', '.'); ?></strong>
                    <small>Jenis Alat</small>
                </div>
            </div>

        </div>

        <!-- TABLE CARD -->
        <div class="asset-table-card">

            <!-- TABLE HEADER -->
            <div class="asset-table-header">

                <div>
                    <span class="section-overline">INVENTORY LIST</span>

                    <h2>Daftar Alat Medis</h2>

                    <p>
                        Informasi seluruh alat medis yang terdaftar.
                    </p>
                </div>

                <a
                    href="/projrect_Basdat-MedAsset/pages/tambah_alat.php"
                    class="btn-add-asset"
                >
                    <span class="btn-add-icon">+</span>
                    Tambah Alat Medis
                </a>

            </div>

            <!-- TABLE -->
            <div class="table-responsive">

                <table class="data-table asset-table">

                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Kode Alat</th>
                            <th>Nama Alat</th>
                            <th>Kategori</th>
                            <th>Lokasi</th>
                            <th>Merek</th>
                            <th>Satuan</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php if (count($dataAlat) > 0) : ?>

                            <?php $no = 1; ?>

                            <?php foreach ($dataAlat as $alat) : ?>

                                <tr>

                                    <td>
                                        <span class="row-number">
                                            <?= $no++; ?>
                                        </span>
                                    </td>

                                    <td>
                                        <span class="asset-code">
                                            <?= htmlspecialchars($alat['kode_alat']); ?>
                                        </span>
                                    </td>

                                    <td>
                                        <strong class="asset-name">
                                            <?= htmlspecialchars($alat['nama_alat']); ?>
                                        </strong>
                                    </td>

                                    <td>
                                        <span class="category-badge">
                                            <?= htmlspecialchars($alat['nama_kategori']); ?>
                                        </span>
                                    </td>

                                    <td>
                                        <span class="asset-location">
                                            <?= htmlspecialchars($alat['nama_lokasi']); ?>
                                        </span>
                                    </td>

                                    <td>
                                        <?= htmlspecialchars($alat['merek'] ?? '-'); ?>
                                    </td>

                                    <td>
                                        <span class="unit-label">
                                            <?= htmlspecialchars($alat['satuan'] ?? '-'); ?>
                                        </span>
                                    </td>

                                    <td>
                                        <div class="asset-actions">

                                            <a
                                                href="edit_alat.php?id=<?= urlencode($alat['id_alat']); ?>"
                                                class="btn-edit"
                                            >
                                                <span aria-hidden="true">✎</span>
                                                Edit
                                            </a>

                                            <form
                                                action="hapus_alat.php"
                                                method="POST"
                                                onsubmit="return confirm('Yakin ingin menghapus alat medis ini?');"
                                            >

                                                <input
                                                    type="hidden"
                                                    name="id_alat"
                                                    value="<?= htmlspecialchars($alat['id_alat']); ?>"
                                                >

                                                <button
                                                    type="submit"
                                                    class="btn-hapus"
                                                >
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
                                <td colspan="8" class="empty-table">
                                    <div class="empty-table-content">
                                        <span class="empty-table-icon">○</span>

                                        <strong>Belum Ada Data Alat Medis</strong>

                                        <p>
                                            Data alat medis belum tersedia dalam sistem.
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
                    <strong><?= count($dataAlat); ?></strong>
                    jenis alat medis
                </span>

                <span class="table-footer-status">
                    <span></span>
                    Data Inventaris
                </span>
            </div>

        </div>

    </section>

    <?php include '../includes/footer.php'; ?>

</main>
</div>

</body>
</html>
