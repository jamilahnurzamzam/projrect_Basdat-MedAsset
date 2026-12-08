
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

    <section class="content">
        <h1 class="page-title">Data Petugas</h1>

        <p class="page-description">
            Kelola akun admin dan petugas yang menggunakan sistem MedAsset.
        </p>

        <div class="card">
            <h3>Daftar Petugas</h3>

            <a href="tambah_petugas.php" class="btn-primary">
                + Tambah Petugas
            </a>

            <table class="data-table">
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
                                <td><?= $no++; ?></td>

                                <td>
                                    <?= htmlspecialchars($petugas['id_petugas']); ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($petugas['nama_petugas']); ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($petugas['username']); ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($petugas['no_telp'] ?? '-'); ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars(ucfirst($petugas['role'])); ?>
                                </td>

                                <td>
                                    <?= $petugas['status'] == 1 ? 'Aktif' : 'Nonaktif'; ?>
                                </td>

                                <td class="aksi-kategori">
                                    <a href="edit_petugas.php?id=<?= urlencode($petugas['id_petugas']); ?>"
                                        class="btn-edit">Edit</a>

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
                            <td colspan="8">Belum ada data petugas.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </section>

    <?php include '../includes/footer.php'; ?>
</main>
