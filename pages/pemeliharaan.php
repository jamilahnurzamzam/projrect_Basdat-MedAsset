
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

    <section class="content maintenance-page">

        <div class="page-heading-row">
            <div>
                <span class="section-overline">MANAJEMEN INVENTARIS</span>
                <h1 class="page-title">Data Pemeliharaan</h1>
                <p class="page-description">
                    Pantau riwayat perawatan dan perbaikan alat medis.
                </p>
            </div>

            <div class="asset-total">
                <span class="asset-total-icon">✦</span>
                <div>
                    <strong><?= count($data); ?></strong>
                    <small>Total Pemeliharaan</small>
                </div>
            </div>
        </div>

        <div class="asset-table-card">

            <div class="asset-table-header">
                <div>
                    <h3>Riwayat Pemeliharaan</h3>
                    <p>Informasi perawatan alat medis dan petugas yang menangani.</p>
                </div>

                <a href="tambah_pemeliharaan.php" class="btn-add-asset">
                    <span>+</span> Tambah Pemeliharaan
                </a>
            </div>

            <div class="table-responsive">

                <table class="asset-table maintenance-table">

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

                                <?php
                                $status = strtolower(trim($row['status_pemeliharaan'] ?? ''));
                                $statusClass = 'status-neutral';

                                if (in_array($status, ['selesai', 'baik'])) {
                                    $statusClass = 'status-success';
                                } elseif (in_array($status, ['proses', 'diproses', 'dalam proses'])) {
                                    $statusClass = 'status-process';
                                } elseif (in_array($status, ['tertunda', 'dibatalkan'])) {
                                    $statusClass = 'status-cancelled';
                                }
                                ?>

                                <tr>
                                    <td>
                                        <span class="row-number"><?= $no++; ?></span>
                                    </td>

                                    <td>
                                        <span class="maintenance-id">
                                            <?= htmlspecialchars($row['id_pemeliharaan']); ?>
                                        </span>
                                    </td>

                                    <td>
                                        <div class="maintenance-asset">
                                            <strong><?= htmlspecialchars($row['nama_alat']); ?></strong>
                                            <small><?= htmlspecialchars($row['kode_alat']); ?></small>
                                        </div>
                                    </td>

                                    <td>
                                        <span class="maintenance-staff">
                                            <?= htmlspecialchars($row['nama_petugas']); ?>
                                        </span>
                                    </td>

                                    <td>
                                        <span class="maintenance-date">
                                            <?= htmlspecialchars($row['tanggal_pemeliharaan']); ?>
                                        </span>
                                    </td>

                                    <td>
                                        <span class="maintenance-type">
                                            <?= htmlspecialchars($row['jenis_pemeliharaan']); ?>
                                        </span>
                                    </td>

                                    <td>
                                        <span class="maintenance-description">
                                            <?= htmlspecialchars($row['deskripsi_singkat'] ?? '-'); ?>
                                        </span>
                                    </td>

                                    <td>
                                        <span class="maintenance-cost">
                                            Rp<?= number_format($row['biaya'], 0, ',', '.'); ?>
                                        </span>
                                    </td>

                                    <td>
                                        <span class="procurement-status <?= $statusClass; ?>">
                                            <?= htmlspecialchars($row['status_pemeliharaan']); ?>
                                        </span>
                                    </td>

                                    <td class="asset-actions maintenance-actions">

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
                                <td colspan="10" class="empty-table">
                                    <div class="empty-table-content">
                                        <span>Belum ada data pemeliharaan</span>
                                        <small>Riwayat pemeliharaan akan ditampilkan di sini.</small>
                                    </div>
                                </td>
                            </tr>

                        <?php endif; ?>

                    </tbody>

                </table>

            </div>

            <div class="asset-table-footer">
                <span class="table-footer-status">
                    <span class="status-dot"></span>
                    Data pemeliharaan
                </span>

                <span>Total <?= count($data); ?> data</span>
            </div>

        </div>

    </section>

    <?php include '../includes/footer.php'; ?>

</main>
