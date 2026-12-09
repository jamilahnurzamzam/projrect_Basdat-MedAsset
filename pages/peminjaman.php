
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

    <section class="content loan-page">

        <div class="page-heading-row">
            <div>
                <span class="section-overline">MANAJEMEN INVENTARIS</span>
                <h1 class="page-title">Data Peminjaman</h1>
                <p class="page-description">
                    Pantau dan kelola aktivitas peminjaman alat medis.
                </p>
            </div>

            <div class="asset-total">
                <span class="asset-total-icon">↗</span>
                <div>
                    <strong><?= count($data); ?></strong>
                    <small>Total Peminjaman</small>
                </div>
            </div>
        </div>

        <div class="asset-table-card">

            <div class="asset-table-header">
                <div>
                    <h3>Daftar Peminjaman</h3>
                    <p>Informasi lengkap peminjaman alat medis.</p>
                </div>

                <a href="tambah_peminjaman.php" class="btn-add-asset">
                    <span>+</span> Tambah Peminjaman
                </a>
            </div>

            <div class="table-responsive">

                <table class="asset-table loan-table">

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

                                <?php
                                $status = strtolower(trim($row['status_peminjaman'] ?? ''));
                                $statusClass = 'status-neutral';

                                if (in_array($status, ['dikembalikan', 'selesai'])) {
                                    $statusClass = 'status-success';
                                } elseif (in_array($status, ['dipinjam', 'berlangsung'])) {
                                    $statusClass = 'status-process';
                                } elseif (in_array($status, ['terlambat'])) {
                                    $statusClass = 'status-cancelled';
                                }
                                ?>

                                <tr>
                                    <td>
                                        <span class="row-number"><?= $no++; ?></span>
                                    </td>

                                    <td>
                                        <span class="loan-id">
                                            <?= htmlspecialchars($row['id_peminjaman']); ?>
                                        </span>
                                    </td>

                                    <td>
                                        <div class="loan-asset">
                                            <strong><?= htmlspecialchars($row['nama_alat']); ?></strong>
                                            <small><?= htmlspecialchars($row['kode_alat']); ?></small>
                                        </div>
                                    </td>

                                    <td>
                                        <span class="loan-borrower">
                                            <?= htmlspecialchars($row['nama_peminjam']); ?>
                                        </span>
                                    </td>

                                    <td>
                                        <span class="loan-unit">
                                            <?= htmlspecialchars($row['unit_peminjam'] ?? '-'); ?>
                                        </span>
                                    </td>

                                    <td>
                                        <span class="loan-date">
                                            <?= htmlspecialchars($row['tanggal_pinjam']); ?>
                                        </span>
                                    </td>

                                    <td>
                                        <span class="loan-date">
                                            <?= htmlspecialchars($row['tanggal_jatuh_tempo']); ?>
                                        </span>
                                    </td>

                                    <td>
                                        <span class="loan-quantity">
                                            <?= htmlspecialchars($row['jumlah_pinjam']); ?>
                                        </span>
                                    </td>

                                    <td>
                                        <span class="loan-quantity">
                                            <?= htmlspecialchars($row['jumlah_kembali']); ?>
                                        </span>
                                    </td>

                                    <td>
                                        <span class="procurement-status <?= $statusClass; ?>">
                                            <?= htmlspecialchars($row['status_peminjaman']); ?>
                                        </span>
                                    </td>

                                    <td class="asset-actions loan-actions">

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
                                <td colspan="11" class="empty-table">
                                    <div class="empty-table-content">
                                        <span>Belum ada data peminjaman</span>
                                        <small>Data peminjaman akan ditampilkan di sini.</small>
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
                    Data peminjaman
                </span>

                <span>Total <?= count($data); ?> data</span>
            </div>

        </div>

    </section>

    <?php include '../includes/footer.php'; ?>

</main>
