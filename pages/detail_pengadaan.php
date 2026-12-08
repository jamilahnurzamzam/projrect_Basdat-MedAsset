
<?php
require_once '../includes/auth.php';
require_once '../config/koneksi.php';

// Memastikan ID pengadaan tersedia
if (!isset($_GET['id'])) {
    header('Location: pengadaan.php');
    exit;
}

$id_pengadaan = $_GET['id'];

// Mengambil informasi utama pengadaan
$queryPengadaan = $pdo->prepare("
    SELECT pengadaan.*, supplier.nama_supplier
    FROM pengadaan
    INNER JOIN supplier
        ON pengadaan.id_supplier = supplier.id_supplier
    WHERE pengadaan.id_pengadaan = ?
");

$queryPengadaan->execute([$id_pengadaan]);
$pengadaan = $queryPengadaan->fetch();

if (!$pengadaan) {
    die('Data pengadaan tidak ditemukan.');
}

// Mengambil daftar detail alat medis
$queryDetail = $pdo->prepare("
    SELECT
        detail_pengadaan.*,
        alat_medis.kode_alat,
        alat_medis.nama_alat
    FROM detail_pengadaan
    INNER JOIN alat_medis
        ON detail_pengadaan.id_alat = alat_medis.id_alat
    WHERE detail_pengadaan.id_pengadaan = ?
    ORDER BY detail_pengadaan.id_detail ASC
");

$queryDetail->execute([$id_pengadaan]);
$dataDetail = $queryDetail->fetchAll();

// Menghitung total pengadaan
$totalPengadaan = 0;

foreach ($dataDetail as $detail) {
    $totalPengadaan += $detail['jumlah'] * $detail['harga_satuan'];
}

include '../includes/header.php';
include '../includes/sidebar.php';
?>

<main class="main-content">
    <div class="navbar">
        <h2>Detail Pengadaan</h2>

        <div class="user-info">
            <?= htmlspecialchars($_SESSION['nama_petugas']); ?>
            (<?= htmlspecialchars($_SESSION['role']); ?>)
        </div>
    </div>

    <section class="content">
        <h1 class="page-title">Detail Pengadaan</h1>

        <p class="page-description">
            Informasi alat medis yang dibeli dalam pengadaan.
        </p>

        <div class="card">
            <h3>Informasi Pengadaan</h3>

            <p>
                <strong>ID Pengadaan:</strong>
                <?= htmlspecialchars($pengadaan['id_pengadaan']); ?>
            </p>

            <p>
                <strong>Supplier:</strong>
                <?= htmlspecialchars($pengadaan['nama_supplier']); ?>
            </p>

            <p>
                <strong>Tanggal:</strong>
                <?= htmlspecialchars($pengadaan['tanggal_pengadaan']); ?>
            </p>

            <p>
                <strong>Nomor Faktur:</strong>
                <?= htmlspecialchars($pengadaan['no_faktur'] ?? '-'); ?>
            </p>

            <p>
                <strong>Status:</strong>
                <?= htmlspecialchars(ucfirst($pengadaan['status_pengadaan'])); ?>
            </p>
        </div>

        <div class="card">
            <a href="tambah_detail_pengadaan.php?id=<?= urlencode($id_pengadaan); ?>"
                class="btn-primary">
                + Tambah Alat Medis
            </a>

            <table class="data-table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>ID Detail</th>
                        <th>Kode Alat</th>
                        <th>Nama Alat</th>
                        <th>Jumlah</th>
                        <th>Harga Satuan</th>
                        <th>Subtotal</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    <?php if (count($dataDetail) > 0) : ?>

                        <?php $no = 1; ?>

                        <?php foreach ($dataDetail as $detail) : ?>
                            <tr>
                                <td><?= $no++; ?></td>

                                <td>
                                    <?= htmlspecialchars($detail['id_detail']); ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($detail['kode_alat']); ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($detail['nama_alat']); ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($detail['jumlah']); ?>
                                </td>

                                <td>
                                    Rp<?= number_format($detail['harga_satuan'], 0, ',', '.'); ?>
                                </td>

                                <td>
                                    Rp<?= number_format(
                                        $detail['jumlah'] * $detail['harga_satuan'],
                                        0, ',', '.'
                                    ); ?>
                                </td>

                                <td class="aksi-kategori">
                                    <a href="edit_detail_pengadaan.php?id=<?= urlencode($detail['id_detail']); ?>"
                                        class="btn-edit">
                                        Edit
                                    </a>

                                    <form action="hapus_detail_pengadaan.php" method="POST"
                                        onsubmit="return confirm('Yakin ingin menghapus detail pengadaan ini?');">

                                        <input type="hidden" name="id_detail"
                                            value="<?= htmlspecialchars($detail['id_detail']); ?>">

                                        <button type="submit" class="btn-hapus">
                                            Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>

                    <?php else : ?>

                        <tr>
                            <td colspan="8">
                                Belum ada detail alat medis pada pengadaan ini.
                            </td>
                        </tr>

                    <?php endif; ?>
                </tbody>
            </table>

            <h3>
                Total Pengadaan:
                Rp<?= number_format($totalPengadaan, 0, ',', '.'); ?>
            </h3>

            <a href="pengadaan.php" class="btn-secondary">
                Kembali
            </a>
        </div>
    </section>

    <?php include '../includes/footer.php'; ?>
</main>
