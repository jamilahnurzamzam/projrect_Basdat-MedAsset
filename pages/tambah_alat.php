<?php

require_once '../includes/auth.php';
require_once '../config/koneksi.php';

$pesan = '';
$jenisPesan = '';

/* Mengambil data kategori */
$kategori = $pdo->query(
    "SELECT * FROM kategori ORDER BY nama_kategori ASC"
)->fetchAll();

/* Mengambil data lokasi */
$lokasi = $pdo->query(
    "SELECT * FROM lokasi ORDER BY nama_lokasi ASC"
)->fetchAll();

/* Memproses formulir */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $id_alat = trim($_POST['id_alat'] ?? '');
    $id_kategori = $_POST['id_kategori'] ?? '';
    $id_lokasi = $_POST['id_lokasi'] ?? '';
    $kode_alat = trim($_POST['kode_alat'] ?? '');
    $nama_alat = trim($_POST['nama_alat'] ?? '');
    $merek = trim($_POST['merek'] ?? '');
    $spesifikasi = trim($_POST['spesifikasi'] ?? '');
    $satuan = trim($_POST['satuan'] ?? '');

    if (
        $id_alat === '' ||
        $id_kategori === '' ||
        $id_lokasi === '' ||
        $kode_alat === '' ||
        $nama_alat === ''
    ) {
        $pesan = 'Mohon lengkapi seluruh data wajib!';
        $jenisPesan = 'error';

    } else {

        try {

            $query = $pdo->prepare("
                INSERT INTO alat_medis
                (
                    id_alat,
                    id_kategori,
                    id_lokasi,
                    kode_alat,
                    nama_alat,
                    merek,
                    spesifikasi,
                    satuan
                )
                VALUES
                (
                    :id_alat,
                    :id_kategori,
                    :id_lokasi,
                    :kode_alat,
                    :nama_alat,
                    :merek,
                    :spesifikasi,
                    :satuan
                )
            ");

            $query->execute([
                'id_alat' => $id_alat,
                'id_kategori' => $id_kategori,
                'id_lokasi' => $id_lokasi,
                'kode_alat' => $kode_alat,
                'nama_alat' => $nama_alat,
                'merek' => $merek,
                'spesifikasi' => $spesifikasi,
                'satuan' => $satuan
            ]);

            $pesan = 'Data alat medis berhasil ditambahkan!';
            $jenisPesan = 'success';

        } catch (PDOException $e) {

            if ($e->getCode() == '23000') {
                $pesan = 'ID alat atau kode alat sudah digunakan!';
            } else {
                $pesan = 'Terjadi kesalahan saat menyimpan data.';
            }

            $jenisPesan = 'error';
        }
    }
}

include '../includes/header.php';
include '../includes/sidebar.php';

?>

<main class="main-content">

    <div class="navbar">
        <h2>Tambah Alat Medis</h2>

        <div class="user-info">
            <?= htmlspecialchars($_SESSION['nama_petugas']); ?>
            (<?= htmlspecialchars($_SESSION['role']); ?>)
        </div>
    </div>

    <section class="content">

        <h1 class="page-title">Tambah Data Alat Medis</h1>

        <p class="page-description">
            Masukkan informasi alat medis baru ke dalam sistem.
        </p>

        <?php if ($pesan !== '') : ?>
            <div class="pesan <?= $jenisPesan; ?>">
                <?= htmlspecialchars($pesan); ?>
            </div>
        <?php endif; ?>

        <div class="card">

            <form method="POST">

                <div class="form-group">
                    <label>ID Alat</label>
                    <input type="text" name="id_alat"
                        maxlength="10" placeholder="Contoh: AL004"
                        value="<?= htmlspecialchars($_POST['id_alat'] ?? ''); ?>"
                        required>
                </div>

                <div class="form-group">
                    <label>Kode Alat</label>
                    <input type="text" name="kode_alat"
                        maxlength="30" placeholder="Contoh: ALK-004"
                        value="<?= htmlspecialchars($_POST['kode_alat'] ?? ''); ?>"
                        required>
                </div>

                <div class="form-group">
                    <label>Nama Alat</label>
                    <input type="text" name="nama_alat"
                        maxlength="100" placeholder="Masukkan nama alat"
                        value="<?= htmlspecialchars($_POST['nama_alat'] ?? ''); ?>"
                        required>
                </div>

                <div class="form-group">
                    <label>Kategori</label>
                    <select name="id_kategori" required>
                        <option value="">-- Pilih Kategori --</option>

                        <?php foreach ($kategori as $k) : ?>
                            <option value="<?= htmlspecialchars($k['id_kategori']); ?>"
                                <?= (($_POST['id_kategori'] ?? '') == $k['id_kategori']) ? 'selected' : ''; ?>>
                                <?= htmlspecialchars($k['nama_kategori']); ?>
                            </option>
                        <?php endforeach; ?>

                    </select>
                </div>

                <div class="form-group">
                    <label>Lokasi</label>
                    <select name="id_lokasi" required>
                        <option value="">-- Pilih Lokasi --</option>

                        <?php foreach ($lokasi as $l) : ?>
                            <option value="<?= htmlspecialchars($l['id_lokasi']); ?>"
                                <?= (($_POST['id_lokasi'] ?? '') == $l['id_lokasi']) ? 'selected' : ''; ?>>
                                <?= htmlspecialchars($l['nama_lokasi']); ?>
                            </option>
                        <?php endforeach; ?>

                    </select>
                </div>

                <div class="form-group">
                    <label>Merek</label>
                    <input type="text" name="merek"
                        maxlength="100" placeholder="Masukkan merek alat"
                        value="<?= htmlspecialchars($_POST['merek'] ?? ''); ?>">
                </div>

                <div class="form-group">
                    <label>Spesifikasi</label>
                    <textarea name="spesifikasi"
                        placeholder="Masukkan spesifikasi alat"><?= htmlspecialchars($_POST['spesifikasi'] ?? ''); ?></textarea>
                </div>

                <div class="form-group">
                    <label>Satuan</label>
                    <input type="text" name="satuan"
                        maxlength="30" placeholder="Contoh: Unit"
                        value="<?= htmlspecialchars($_POST['satuan'] ?? ''); ?>">
                </div>

                <button type="submit" class="btn-primary">
                    Simpan Data
                </button>

                <a href="/projrect_Basdat-MedAsset/pages/alat_medis.php"
                    class="btn-secondary">
                    Kembali
                </a>

            </form>

        </div>

    </section>

    <?php include '../includes/footer.php'; ?>

</main>
