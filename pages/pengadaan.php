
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

    <!-- NAVBAR -->
    <div class="navbar">
        <h2>Data Pengadaan</h2>

        <div class="user-info">
            <?= htmlspecialchars($_SESSION['nama_petugas']); ?>
            (<?= htmlspecialchars($_SESSION['role']); ?>)
        </div>
    </div>

    <section class="content asset-page">

        <!-- PAGE HEADING -->
        <div class="page-heading-row">

            <div>
                <span class="section-overline">MANAJEMEN INVENTARIS</span>

                <h1 class="page-title">Data Pengadaan</h1>

                <p class="page-description">
                    Kelola pencatatan transaksi pengadaan alat medis
                    beserta supplier dan petugas yang bertanggung jawab.
                </p>
            </div>

            <div class="asset-total">
                <span class="asset-total-icon">↗</span>

                <div>
                    <strong><?= number_format(count($dataPengadaan), 0, ',', '.'); ?></strong>
                    <small>Total Pengadaan</small>
                </div>
            </div>

        </div>

        <!-- TABLE CARD -->
        <div class="asset-table-card">

            <div class="asset-table-header">

                <div>
                    <span class="section-overline">PROCUREMENT MANAGEMENT</span>

                    <h2>Riwayat Pengadaan</h2>

                    <p>
                        Daftar transaksi pengadaan alat medis yang tercatat.
                    </p>
                </div>

                <a href="tambah_pengadaan.php" class="btn-add-asset">
                    <span class="btn-add-icon">+</span>
                    Tambah Pengadaan
                </a>

            </div>

            <!-- TABLE -->
            <div class="table-responsive">

                <table class="data-table asset-table procurement-table">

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

                                    <td>
                                        <span class="row-number">
                                            <?= $no++; ?>
                                        </span>
                                    </td>

                                    <td>
                                        <span class="asset-code">
                                            <?= htmlspecialchars($pengadaan['id_pengadaan']); ?>
                                        </span>
                                    </td>

                                    <td>
                                        <span class="procurement-date">
                                            <?= htmlspecialchars($pengadaan['tanggal_pengadaan']); ?>
                                        </span>
                                    </td>

                                    <td>
                                        <strong class="asset-name">
                                            <?= htmlspecialchars($pengadaan['nama_supplier']); ?>
                                        </strong>
                                    </td>

                                    <td>
                                        <span class="procurement-staff">
                                            <?= htmlspecialchars($pengadaan['nama_petugas']); ?>
                                        </span>
                                    </td>

                                    <td>
                                        <span class="invoice-number">
                                            <?= htmlspecialchars($pengadaan['no_faktur'] ?? '-'); ?>
                                        </span>
                                    </td>

                                    <td>
                                        <?php
                                        $status = strtolower($pengadaan['status_pengadaan']);
                                        $statusClass = 'status-neutral';

                                        if ($status === 'selesai') {
                                            $statusClass = 'status-success';
                                        } elseif ($status === 'proses' || $status === 'diproses') {
                                            $statusClass = 'status-process';
                                        } elseif ($status === 'dibatalkan') {
                                            $statusClass = 'status-cancelled';
                                        }
                                        ?>

                                        <span class="procurement-status <?= $statusClass; ?>">
                                            <span></span>
                                            <?= htmlspecialchars(ucfirst($pengadaan['status_pengadaan'])); ?>
                                        </span>
                                    </td>

                                    <td>
                                        <div class="asset-actions procurement-actions">

                                            <a
                                                href="detail_pengadaan.php?id=<?= urlencode($pengadaan['id_pengadaan']); ?>"
                                                class="btn-detail"
                                            >
                                                Detail
                                            </a>

                                            <a
                                                href="edit_pengadaan.php?id=<?= urlencode($pengadaan['id_pengadaan']); ?>"
                                                class="btn-edit"
                                            >
                                                <span aria-hidden="true">✎</span>
                                                Edit
                                            </a>

                                            <form
                                                action="hapus_pengadaan.php"
                                                method="POST"
                                                onsubmit="return confirm('Yakin ingin menghapus pengadaan ini?')"
                                            >

                                                <input
                                                    type="hidden"
                                                    name="id_pengadaan"
                                                    value="<?= htmlspecialchars($pengadaan['id_pengadaan']); ?>"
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
                                <td colspan="8" class="empty-table">

                                    <div class="empty-table-content">
                                        <span class="empty-table-icon">↗</span>

                                        <strong>Belum Ada Data Pengadaan</strong>

                                        <p>
                                            Belum ada transaksi pengadaan yang tercatat.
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
                    <strong><?= count($dataPengadaan); ?></strong>
                    transaksi pengadaan
                </span>

                <span class="table-footer-status">
                    <span></span>
                    Riwayat Pengadaan
                </span>

            </div>

        </div>

    </section>

    <?php include '../includes/footer.php'; ?>

</main>
</div>

</body>
</html>
