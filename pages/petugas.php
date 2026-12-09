
<?php
require_once '../includes/auth.php';
require_once '../includes/cek_admin.php';
require_once '../config/koneksi.php';

$query = $pdo->query("
    SELECT id_petugas, nama_petugas, username,
           no_telp, role, status
    FROM petugas
    ORDER BY id_petugas ASC
");

$dataPetugas = $query->fetchAll();

include '../includes/header.php';
include '../includes/sidebar.php';
?>

<main class="main-content">

    <div class="navbar">
        <h2>Data Petugas</h2>

        <div class="user-info">
            <?= htmlspecialchars($_SESSION['nama_petugas']); ?>
            (<?= htmlspecialchars($_SESSION['role']); ?>)
        </div>
    </div>

    <section class="content staff-page">

        <div class="page-heading-row">
            <div>
                <span class="section-overline">MANAJEMEN PENGGUNA</span>
                <h1 class="page-title">Data Petugas</h1>
                <p class="page-description">
                    Kelola akun admin dan petugas yang menggunakan sistem MedAsset.
                </p>
            </div>

            <div class="asset-total">
                <span class="asset-total-icon">♙</span>
                <div>
                    <strong><?= count($dataPetugas); ?></strong>
                    <small>Total Pengguna</small>
                </div>
            </div>
        </div>

        <div class="asset-table-card">

            <div class="asset-table-header">
                <div>
                    <h3>Daftar Petugas</h3>
                    <p>Informasi akun dan hak akses pengguna sistem.</p>
                </div>

                <a href="tambah_petugas.php" class="btn-add-asset">
                    <span>+</span> Tambah Petugas
                </a>
            </div>

            <div class="table-responsive">

                <table class="asset-table staff-table">

                    <thead>
                        <tr>
                            <th>No</th>
                            <th>ID Petugas</th>
                            <th>Nama Petugas</th>
                            <th>Username</th>
                            <th>No. Telepon</th>
                            <th>Role</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php if (count($dataPetugas) > 0) : ?>

                            <?php $no = 1; ?>

                            <?php foreach ($dataPetugas as $petugas) : ?>

                                <tr>
                                    <td>
                                        <span class="row-number"><?= $no++; ?></span>
                                    </td>

                                    <td>
                                        <span class="staff-id">
                                            <?= htmlspecialchars($petugas['id_petugas']); ?>
                                        </span>
                                    </td>

                                    <td>
                                        <div class="staff-name">
                                            <span class="staff-avatar">
                                                <?= htmlspecialchars(strtoupper(substr($petugas['nama_petugas'], 0, 1))); ?>
                                            </span>

                                            <strong>
                                                <?= htmlspecialchars($petugas['nama_petugas']); ?>
                                            </strong>
                                        </div>
                                    </td>

                                    <td>
                                        <span class="staff-username">
                                            @<?= htmlspecialchars($petugas['username']); ?>
                                        </span>
                                    </td>

                                    <td>
                                        <span class="staff-phone">
                                            <?= htmlspecialchars($petugas['no_telp'] ?? '-'); ?>
                                        </span>
                                    </td>

                                    <td>
                                        <?php if ($petugas['role'] === 'admin') : ?>
                                            <span class="staff-role staff-role-admin">
                                                Admin
                                            </span>
                                        <?php else : ?>
                                            <span class="staff-role staff-role-petugas">
                                                Petugas
                                            </span>
                                        <?php endif; ?>
                                    </td>

                                    <td>
                                        <?php if ($petugas['status'] == 1) : ?>
                                            <span class="staff-status staff-active">
                                                <span></span> Aktif
                                            </span>
                                        <?php else : ?>
                                            <span class="staff-status staff-inactive">
                                                <span></span> Nonaktif
                                            </span>
                                        <?php endif; ?>
                                    </td>

                                    <td class="asset-actions staff-actions">

                                        <a href="edit_petugas.php?id=<?= urlencode($petugas['id_petugas']); ?>"
                                            class="btn-edit">
                                            Edit
                                        </a>

                                        <form action="hapus_petugas.php" method="POST"
                                            onsubmit="return confirm('Yakin ingin menghapus akun petugas ini?')">

                                            <input type="hidden" name="id_petugas"
                                                value="<?= htmlspecialchars($petugas['id_petugas']); ?>">

                                            <button type="submit" class="btn-hapus">
                                                Hapus
                                            </button>
                                        </form>

                                    </td>
                                </tr>

                            <?php endforeach; ?>

                        <?php else : ?>

                            <tr>
                                <td colspan="8" class="empty-table">
                                    <div class="empty-table-content">
                                        <span>Belum ada data petugas</span>
                                        <small>Akun pengguna akan ditampilkan di sini.</small>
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
                    Manajemen pengguna
                </span>

                <span>Total <?= count($dataPetugas); ?> pengguna</span>
            </div>

        </div>

    </section>

    <?php include '../includes/footer.php'; ?>

</main>
