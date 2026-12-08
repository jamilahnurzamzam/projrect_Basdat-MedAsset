
<?php

require_once '../includes/auth.php';
require_once '../config/koneksi.php';

// Mengambil seluruh data kategori
$query = $pdo->query("
    SELECT * FROM kategori
    ORDER BY id_kategori ASC
");

$dataKategori = $query->fetchAll();

include '../includes/header.php';
include '../includes/sidebar.php';

?>

<main class="main-content">

    <div class="navbar">
        <h2>Data Kategori</h2>

        <div class="user-info">
            <?= htmlspecialchars($_SESSION['nama_petugas']); ?>
            (<?= htmlspecialchars($_SESSION['role']); ?>)
        </div>
    </div>

    <section class="content">

        <h1 class="page-title">Data Kategori</h1>

        <p class="page-description">
            Daftar kategori alat medis yang digunakan dalam sistem.
        </p>

        <div class="card">

            <h3>Daftar Kategori</h3>

            <a href="tambah_kategori.php" class="btn-primary">
                + Tambah Kategori
            </a>

            <table class="data-table">

                <thead>
                    <tr>
                        <th>No</th>
                        <th>ID Kategori</th>
                        <th>Nama Kategori</th>
                        <th>Deskripsi</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    <?php if (count($dataKategori) > 0) : ?>

                        <?php $no = 1; ?>

                        <?php foreach ($dataKategori as $kategori) : ?>

                            <tr>
                                <td><?= $no++; ?></td>

                                <td>
                                    <?= htmlspecialchars($kategori['id_kategori']); ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($kategori['nama_kategori']); ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($kategori['deskripsi_singkat'] ?? '-'); ?>
                                </td>

                                
                                <td>
                                    <div class="aksi-kategori">
                                        <a href="edit_kategori.php?id=<?= urlencode($kategori['id_kategori']); ?>"
                                            class="btn-edit">
                                            Edit
                                        </a>

                                        <form action="hapus_kategori.php" method="POST"
                                            onsubmit="return confirm('Yakin ingin menghapus kategori ini?');">
                                            <input type="hidden" name="id_kategori"
                                                value="<?= htmlspecialchars($kategori['id_kategori']); ?>">
                                            <button type="submit" class="btn-hapus">Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>

                        <?php endforeach; ?>

                    <?php else : ?>

                        <tr>
                            <td colspan="5">
                                Belum ada data kategori.
                            </td>
                        </tr>

                    <?php endif; ?>

                </tbody>

            </table>

        </div>

    </section>

    <?php include '../includes/footer.php'; ?>

</main>
