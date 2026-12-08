
<?php
require_once '../includes/auth.php';
require_once '../config/koneksi.php';

$query = $pdo->query("
    SELECT
        pm.*,
        a.kode_alat,
        a.nama_alat,
        pt.nama_petugas
    FROM pemeliharaan pm
    JOIN alat_medis a ON pm.id_alat = a.id_alat
    JOIN petugas pt ON pm.id_petugas = pt.id_petugas
    ORDER BY pm.tanggal_pemeliharaan DESC
");

$data = $query->fetchAll();

include '../includes/header.php';
include '../includes/sidebar.php';
?>

<main class="main-content">

    <div class="navbar">
        <h2>Data Pemeliharaan</h2>

        <div class="user-info">
            <?= htmlspecialchars($_SESSION['nama_petugas']); ?>
            (<?= htmlspecialchars($_SESSION['role']); ?>)
        </div>
    </div>

    <section class="content">

        <h1 class="page-title">Data Pemeliharaan</h1>

        <p class="page-description">
            Mengelola pemeliharaan dan perbaikan alat medis.
        </p>

        <div class="card">

            <a href="tambah_pemeliharaan.php" class="btn-primary">
                + Tambah Pemeliharaan
            </a>

            <div style="overflow-x: auto; margin-top: 20px;">

                <table class="data-table">

                    <thead>
                        <tr>
                            <th>No</th>
                            <th>ID Pemeliharaan</th>
                            <th>Alat Medis</th>
                            <th>Petugas</th>
                            <th>Tanggal</th>
                            <th>Jenis</th>
                            <th>Deskripsi</th>
                            <th>Biaya</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php if (count($data) > 0) : ?>

                            <?php $no = 1; ?>

                            <?php foreach ($data as $row) : ?>

                                <tr>
                                    <td><?= $no++; ?></td>

                                    <td><?= htmlspecialchars($row['id_pemeliharaan']); ?></td>

                                    <td>
                                        <?= htmlspecialchars($row['kode_alat'] . ' - ' . $row['nama_alat']); ?>
                                    </td>

                                    <td><?= htmlspecialchars($row['nama_petugas']); ?></td>

                                    <td><?= htmlspecialchars($row['tanggal_pemeliharaan']); ?></td>

                                    <td><?= htmlspecialchars($row['jenis_pemeliharaan']); ?></td>

                                    <td><?= htmlspecialchars($row['deskripsi_singkat'] ?? '-'); ?></td>

                                    <td>
                                        Rp<?= number_format($row['biaya'], 0, ',', '.'); ?>
                                    </td>

                                    <td><?= htmlspecialchars($row['status_pemeliharaan']); ?></td>

                                    <td class="aksi-kategori">

                                        <a href="edit_pemeliharaan.php?id=<?= urlencode($row['id_pemeliharaan']); ?>"
                                           class="btn-edit">
                                            Edit
                                        </a>

                                        <form action="hapus_pemeliharaan.php" method="POST"
                                              onsubmit="return confirm('Yakin ingin menghapus data pemeliharaan ini?');">

                                            <input type="hidden" name="id_pemeliharaan"
                                                   value="<?= htmlspecialchars($row['id_pemeliharaan']); ?>">

                                            <button type="submit" class="btn-hapus">
                                                Hapus
                                            </button>

                                        </form>

                                    </td>
                                </tr>

                            <?php endforeach; ?>

                        <?php else : ?>

                            <tr>
                                <td colspan="10">
                                    Belum ada data pemeliharaan.
                                </td>
                            </tr>

                        <?php endif; ?>

                    </tbody>

                </table>

            </div>
        </div>

    </section>

    <?php include '../includes/footer.php'; ?>

</main>
