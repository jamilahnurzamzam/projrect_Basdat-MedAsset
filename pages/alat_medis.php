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

    <div class="navbar">
        <h2>Data Alat Medis</h2>

        <div class="user-info">
            <?= htmlspecialchars($_SESSION['nama_petugas']); ?>
            (<?= htmlspecialchars($_SESSION['role']); ?>)
        </div>
    </div>

    <section class="content">

        <h1 class="page-title">Data Alat Medis</h1>

        <p class="page-description">
            Daftar inventaris alat medis yang tersedia dalam sistem.
        </p>

        <div class="card">

            <h3>Daftar Alat Medis</h3>

            <a href="/projrect_Basdat-MedAsset/pages/tambah_alat.php"
                class="btn-primary">
                + Tambah Alat Medis
            </a>

            <table class="data-table">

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
                                <td><?= $no++; ?></td>

                                <td>
                                    <?= htmlspecialchars($alat['kode_alat']); ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($alat['nama_alat']); ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($alat['nama_kategori']); ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($alat['nama_lokasi']); ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($alat['merek'] ?? '-'); ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($alat['satuan'] ?? '-'); ?>
                                </td>

                                <td>
                                    <a href="edit_alat.php?id=<?= urlencode($alat['id_alat']); ?>"class="btn-primary">
                                    Edit
                                    </a>

                                    <form action="hapus_alat.php" method="POST"
                                    style="display: inline;"
                                    onsubmit="return confirm('Yakin ingin menghapus alat medis ini?');">

                                    <input type="hidden" name="id_alat"
                                    value="<?= htmlspecialchars($alat['id_alat']); ?>">

                                    <button type="submit" class="btn-hapus">
                                        Hapus
                                    </button>

                                    </form>
                                </td>
                            </tr>

                        <?php endforeach; ?>

                    <?php else : ?>

                        <tr>
                            <td colspan="8">
                                Belum ada data alat medis.
                            </td>
                        </tr>

                    <?php endif; ?>

                </tbody>

            </table>

        </div>

    </section>

    <?php include '../includes/footer.php'; ?>

</main>
