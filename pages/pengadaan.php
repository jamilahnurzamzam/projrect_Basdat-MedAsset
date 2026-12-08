<?php
require_once '../includes/auth.php';
require_once '../config/koneksi.php';

// Mengambil data pengadaan beserta nama supplier dan petugas
$query = $pdo->query("
    SELECT
        pengadaan.*,
        supplier.nama_supplier,
        petugas.nama_petugas
    FROM pengadaan
    INNER JOIN supplier
        ON pengadaan.id_supplier = supplier.id_supplier
    INNER JOIN petugas
        ON pengadaan.id_petugas = petugas.id_petugas
    ORDER BY pengadaan.tanggal_pengadaan DESC
");

$dataPengadaan = $query->fetchAll();

include '../includes/header.php';
include '../includes/sidebar.php';
?>

<main class="main-content">
    <div class="navbar">
        <h2>Data Pengadaan</h2>

        <div class="user-info">
            <?= htmlspecialchars($_SESSION['nama_petugas']); ?>
            (<?= htmlspecialchars($_SESSION['role']); ?>)
        </div>
    </div>

    <section class="content">
        <h1 class="page-title">Data Pengadaan</h1>

        <p class="page-description">
            Kelola pencatatan pengadaan alat medis dari supplier.
        </p>

        <div class="card">
            <a href="tambah_pengadaan.php" class="btn-primary">
                + Tambah Pengadaan
            </a>

            <table class="data-table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>ID Pengadaan</th>
                        <th>Tanggal</th>
                        <th>Supplier</th>
                        <th>Petugas</th>
                        <th>No. Faktur</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    <?php if (count($dataPengadaan) > 0) : ?>

                        <?php $no = 1; ?>

                        <?php foreach ($dataPengadaan as $pengadaan) : ?>
                            <tr>
                                <td><?= $no++; ?></td>

                                <td>
                                    <?= htmlspecialchars($pengadaan['id_pengadaan']); ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($pengadaan['tanggal_pengadaan']); ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($pengadaan['nama_supplier']); ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($pengadaan['nama_petugas']); ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($pengadaan['no_faktur'] ?? '-'); ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars(ucfirst($pengadaan['status_pengadaan'])); ?>
                                </td>

                                <td class="aksi-kategori">
                                    <a href="detail_pengadaan.php?id=<?= urlencode($pengadaan['id_pengadaan']); ?>"
                                        class="btn-edit">
                                        Detail
                                    </a>

                                    <a href="edit_pengadaan.php?id=<?= urlencode($pengadaan['id_pengadaan']); ?>"
                                        class="btn-edit">
                                        Edit
                                    </a>

                                    <form action="hapus_pengadaan.php" method="POST"
                                        onsubmit="return confirm('Yakin ingin menghapus pengadaan ini?')">

                                        <input type="hidden" name="id_pengadaan"
                                            value="<?= htmlspecialchars($pengadaan['id_pengadaan']); ?>">

                                        <button type="submit" class="btn-hapus">
                                            Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>

                    <?php else : ?>

                        <tr>
                            <td colspan="7">Belum ada data pengadaan.</td>
                        </tr>

                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </section>

    <?php include '../includes/footer.php'; ?>
</main>
