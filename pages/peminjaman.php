
<?php
require_once '../includes/auth.php';
require_once '../config/koneksi.php';

$query = $pdo->query("
    SELECT
        p.*,
        a.kode_alat,
        a.nama_alat,
        pt.nama_petugas
    FROM peminjaman p
    JOIN alat_medis a ON p.id_alat = a.id_alat
    JOIN petugas pt ON p.id_petugas = pt.id_petugas
    ORDER BY p.tanggal_pinjam DESC
");

$data = $query->fetchAll();

include '../includes/header.php';
include '../includes/sidebar.php';
?>

<main class="main-content">

    <div class="navbar">
        <h2>Data Peminjaman</h2>

        <div class="user-info">
            <?= htmlspecialchars($_SESSION['nama_petugas']); ?>
            (<?= htmlspecialchars($_SESSION['role']); ?>)
        </div>
    </div>

    <section class="content">

        <h1 class="page-title">Data Peminjaman</h1>

        <p class="page-description">
            Mengelola data peminjaman alat medis.
        </p>

        <div class="card">

            <a href="tambah_peminjaman.php" class="btn-primary">
                + Tambah Peminjaman
            </a>

            <div style="overflow-x: auto; margin-top: 20px;">

                <table class="data-table">

                    <thead>
                        <tr>
                            <th>No</th>
                            <th>ID Peminjaman</th>
                            <th>Alat Medis</th>
                            <th>Nama Peminjam</th>
                            <th>Unit</th>
                            <th>Tanggal Pinjam</th>
                            <th>Jatuh Tempo</th>
                            <th>Jumlah Pinjam</th>
                            <th>Jumlah Kembali</th>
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

                                    <td><?= htmlspecialchars($row['id_peminjaman']); ?></td>

                                    <td>
                                        <?= htmlspecialchars($row['kode_alat'] . ' - ' . $row['nama_alat']); ?>
                                    </td>

                                    <td><?= htmlspecialchars($row['nama_peminjam']); ?></td>

                                    <td><?= htmlspecialchars($row['unit_peminjam'] ?? '-'); ?></td>

                                    <td><?= htmlspecialchars($row['tanggal_pinjam']); ?></td>

                                    <td><?= htmlspecialchars($row['tanggal_jatuh_tempo']); ?></td>

                                    <td><?= htmlspecialchars($row['jumlah_pinjam']); ?></td>

                                    <td><?= htmlspecialchars($row['jumlah_kembali']); ?></td>

                                    <td><?= htmlspecialchars($row['status_peminjaman']); ?></td>

                                    <td class="aksi-kategori">

                                        <a href="edit_peminjaman.php?id=<?= urlencode($row['id_peminjaman']); ?>"
                                            class="btn-edit">
                                            Edit
                                        </a>

                                        <form action="hapus_peminjaman.php" method="POST"
                                            onsubmit="return confirm('Yakin ingin menghapus data peminjaman ini?');">

                                            <input type="hidden" name="id_peminjaman"
                                                value="<?= htmlspecialchars($row['id_peminjaman']); ?>">

                                            <button type="submit" class="btn-hapus">
                                                    Hapus
                                            </button>
                                        </form>
                                    </td>
                                </tr>

                            <?php endforeach; ?>

                        <?php else : ?>

                            <tr>
                                <td colspan="11">Belum ada data peminjaman.</td>
                            </tr>

                        <?php endif; ?>

                    </tbody>

                </table>

            </div>

        </div>

    </section>

    <?php include '../includes/footer.php'; ?>

</main>
