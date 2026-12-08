
<?php


session_start();

require_once 'includes/auth.php';

require_once 'config/koneksi.php';

// Mengambil jumlah data dari database
$totalAlat = $pdo->query(
    "SELECT COUNT(*) FROM alat_medis"
)->fetchColumn();

$totalKategori = $pdo->query(
    "SELECT COUNT(*) FROM kategori"
)->fetchColumn();

$totalPeminjaman = $pdo->query(
    "SELECT COUNT(*) FROM peminjaman"
)->fetchColumn();

// Memanggil bagian header
include 'includes/header.php';

// Memanggil sidebar
include 'includes/sidebar.php';

?>

<main class="main-content">

    <!-- Navbar -->
    <div class="navbar">
        <h2>Dashboard</h2>

        <div class="user-info">
            <?= htmlspecialchars($_SESSION['nama_petugas']); ?>
            (<?= htmlspecialchars($_SESSION['role']); ?>)
        </div>
    </div>

    <!-- Konten Dashboard -->
    <section class="content">

        <h1 class="page-title">
            Selamat Datang di MedAsset!
        </h1>

        <p class="page-description">
            Sistem Informasi Inventaris Alat Medis
        </p>

        <div class="card-container">

            <div class="card">
                <h3>Total Alat Medis</h3>
                <div class="number">
                    <?= $totalAlat; ?>
                </div>
            </div>

            <div class="card">
                <h3>Total Kategori</h3>
                <div class="number">
                    <?= $totalKategori; ?>
                </div>
            </div>

            <div class="card">
                <h3>Total Peminjaman</h3>
                <div class="number">
                    <?= $totalPeminjaman; ?>
                </div>
            </div>

        </div>

    </section>

    <?php include 'includes/footer.php'; ?>

</main>
