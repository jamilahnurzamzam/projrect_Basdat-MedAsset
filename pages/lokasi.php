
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
    <div class="navbar">
        <h2>Data Lokasi</h2>

        <div class="user-info">
            <?= htmlspecialchars($_SESSION['nama_petugas']); ?>
            (<?= htmlspecialchars($_SESSION['role']); ?>)
        </div>
    </div>

    <section class="content">
        <h1 class="page-title">Data Lokasi</h1>

        <p class="page-description">
            Daftar lokasi penyimpanan dan penggunaan alat medis.
        </p>

        <div class="card">
            <h3>Daftar Lokasi</h3>

            <a href="tambah_lokasi.php" class="btn-primary">
                + Tambah Lokasi
            </a>

            <table class="data-table">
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
                                <td><?= $no++; ?></td>

                                <td>
                                    <?= htmlspecialchars($lokasi['id_lokasi']); ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($lokasi['nama_lokasi']); ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($lokasi['gedung'] ?? '-'); ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($lokasi['lantai'] ?? '-'); ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($lokasi['keterangan'] ?? '-'); ?>
                                </td>

                                
                                <td>
                                    <div class="aksi-kategori">
                                        <a href="edit_lokasi.php?id=<?= urlencode($lokasi['id_lokasi']); ?>"
                                            class="btn-edit">
                                            Edit
                                        </a>

                                        <form action="hapus_lokasi.php" method="POST"
                                            onsubmit="return confirm('Yakin ingin menghapus lokasi ini?');">

                                        <input type="hidden" name="id_lokasi"
                                            value="<?= htmlspecialchars($lokasi['id_lokasi']); ?>">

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
                            <td colspan="6">Belum ada data lokasi.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </section>

    <?php include '../includes/footer.php'; ?>
</main>
