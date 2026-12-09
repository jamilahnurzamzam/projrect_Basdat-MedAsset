
<?php

session_start();

require_once '../includes/auth.php';
require_once '../config/koneksi.php';

// ========================================
// RINGKASAN DATA MEDASSET
// ========================================

$totalAlat = $pdo->query(
    "SELECT COUNT(*) FROM alat_medis"
)->fetchColumn();

$totalKategori = $pdo->query(
    "SELECT COUNT(*) FROM kategori"
)->fetchColumn();

$totalLokasi = $pdo->query(
    "SELECT COUNT(*) FROM lokasi"
)->fetchColumn();

$totalSupplier = $pdo->query(
    "SELECT COUNT(*) FROM supplier"
)->fetchColumn();

$totalPetugas = $pdo->query(
    "SELECT COUNT(*) FROM petugas"
)->fetchColumn();


// ========================================
// RINGKASAN STATUS PENGADAAN
// ========================================

$laporanPengadaan = $pdo->query("
    SELECT status_pengadaan, COUNT(*) AS total
    FROM pengadaan
    GROUP BY status_pengadaan
    ORDER BY status_pengadaan ASC
")->fetchAll();


// ========================================
// RINGKASAN STATUS PEMINJAMAN
// ========================================

$laporanPeminjaman = $pdo->query("
    SELECT status_peminjaman, COUNT(*) AS total
    FROM peminjaman
    GROUP BY status_peminjaman
    ORDER BY status_peminjaman ASC
")->fetchAll();


// ========================================
// RINGKASAN STATUS PEMELIHARAAN
// ========================================

$laporanPemeliharaan = $pdo->query("
    SELECT status_pemeliharaan, COUNT(*) AS total
    FROM pemeliharaan
    GROUP BY status_pemeliharaan
    ORDER BY status_pemeliharaan ASC
")->fetchAll();


// ========================================
// RIWAYAT AKTIVITAS TERBARU
// ========================================

$riwayat = $pdo->query("
    SELECT *
    FROM (
        SELECT
            'Pengadaan' AS jenis,
            p.id_pengadaan AS kode,
            p.tanggal_pengadaan AS tanggal,
            s.nama_supplier AS keterangan,
            p.status_pengadaan AS status
        FROM pengadaan p
        LEFT JOIN supplier s
            ON p.id_supplier = s.id_supplier

        UNION ALL

        SELECT
            'Peminjaman' AS jenis,
            p.id_peminjaman AS kode,
            p.tanggal_pinjam AS tanggal,
            p.nama_peminjam AS keterangan,
            p.status_peminjaman AS status
        FROM peminjaman p

        UNION ALL

        SELECT
            'Pemeliharaan' AS jenis,
            p.id_pemeliharaan AS kode,
            p.tanggal_pemeliharaan AS tanggal,
            a.nama_alat AS keterangan,
            p.status_pemeliharaan AS status
        FROM pemeliharaan p
        LEFT JOIN alat_medis a
            ON p.id_alat = a.id_alat
    ) AS aktivitas
    ORDER BY tanggal DESC
    LIMIT 10
")->fetchAll();


// Memanggil header dan sidebar
include '../includes/header.php';
include '../includes/sidebar.php';

?>

<main class="main-content">

    <div class="navbar">
        <h2>Laporan</h2>

        <div class="user-info">
            <?= htmlspecialchars($_SESSION['nama_petugas']); ?>
            (<?= htmlspecialchars($_SESSION['role']); ?>)
        </div>
    </div>

    <section class="content report-page">

        <!-- JUDUL DAN TOMBOL CETAK -->

        <div class="report-heading">

            <div>
                <span class="report-overline">MEDASSET ANALYTICS</span>

                <h1 class="page-title">
                    Laporan MedAsset
                </h1>

                <p class="page-description">
                    Ringkasan informasi inventaris dan aktivitas
                    pengelolaan alat medis.
                </p>
            </div>

            <button
                type="button"
                class="btn-print-report"
                onclick="window.print()"
            >
                <span>⎙</span>
                Cetak Laporan
            </button>

        </div>


        <!-- RINGKASAN DATA -->

        <div class="report-section-heading">
            <h3>Ringkasan Data</h3>
            <p>Informasi keseluruhan data yang tersimpan.</p>
        </div>

        <div class="report-summary-grid">

            <div class="report-summary-card summary-mint">
                <div class="report-card-icon">♡</div>
                <p>Total Alat Medis</p>
                <h2><?= $totalAlat; ?></h2>
                <span>Data inventaris alat</span>
            </div>

            <div class="report-summary-card summary-blue">
                <div class="report-card-icon">▦</div>
                <p>Total Kategori</p>
                <h2><?= $totalKategori; ?></h2>
                <span>Kategori alat medis</span>
            </div>

            <div class="report-summary-card summary-purple">
                <div class="report-card-icon">⌖</div>
                <p>Total Lokasi</p>
                <h2><?= $totalLokasi; ?></h2>
                <span>Lokasi penyimpanan</span>
            </div>

            <div class="report-summary-card summary-peach">
                <div class="report-card-icon">▤</div>
                <p>Total Supplier</p>
                <h2><?= $totalSupplier; ?></h2>
                <span>Mitra penyedia alat</span>
            </div>

            <div class="report-summary-card summary-cyan">
                <div class="report-card-icon">♙</div>
                <p>Total Petugas</p>
                <h2><?= $totalPetugas; ?></h2>
                <span>Akun pengelola sistem</span>
            </div>

        </div>


        <!-- RINGKASAN STATUS -->

        <div class="report-section-heading">
            <h3>Ringkasan Aktivitas</h3>
            <p>Jumlah aktivitas berdasarkan status masing-masing.</p>
        </div>

        <div class="report-status-grid">

            <div class="report-status-card">
                <div class="report-status-title">
                    <span class="report-status-icon">▤</span>
                    <h4>Pengadaan</h4>
                </div>

                <?php if (count($laporanPengadaan) > 0): ?>
                    <?php foreach ($laporanPengadaan as $item): ?>
                        <div class="report-status-row">
                            <span>
                                <?= htmlspecialchars(ucfirst($item['status_pengadaan'])); ?>
                            </span>
                            <strong><?= $item['total']; ?></strong>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p class="report-empty">Belum ada data pengadaan.</p>
                <?php endif; ?>
            </div>


            <div class="report-status-card">
                <div class="report-status-title">
                    <span class="report-status-icon">↔</span>
                    <h4>Peminjaman</h4>
                </div>

                <?php if (count($laporanPeminjaman) > 0): ?>
                    <?php foreach ($laporanPeminjaman as $item): ?>
                        <div class="report-status-row">
                            <span>
                                <?= htmlspecialchars(ucfirst($item['status_peminjaman'])); ?>
                            </span>
                            <strong><?= $item['total']; ?></strong>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p class="report-empty">Belum ada data peminjaman.</p>
                <?php endif; ?>
            </div>


            <div class="report-status-card">
                <div class="report-status-title">
                    <span class="report-status-icon">⚙</span>
                    <h4>Pemeliharaan</h4>
                </div>

                <?php if (count($laporanPemeliharaan) > 0): ?>
                    <?php foreach ($laporanPemeliharaan as $item): ?>
                        <div class="report-status-row">
                            <span>
                                <?= htmlspecialchars(ucfirst($item['status_pemeliharaan'])); ?>
                            </span>
                            <strong><?= $item['total']; ?></strong>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p class="report-empty">Belum ada data pemeliharaan.</p>
                <?php endif; ?>
            </div>

        </div>


        <!-- RIWAYAT AKTIVITAS -->

        <div class="report-section-heading">
            <h3>Aktivitas Terbaru</h3>
            <p>Maksimal 10 aktivitas terakhir yang tercatat di sistem.</p>
        </div>

        <div class="report-history-card">

            <div class="report-history-header">
                <div>
                    <h3>Riwayat Aktivitas</h3>
                    <p>Pengadaan, peminjaman, dan pemeliharaan.</p>
                </div>

                <span class="report-history-count">
                    <?= count($riwayat); ?> Aktivitas
                </span>
            </div>

            <div class="table-responsive">

                <table class="report-history-table">

                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Jenis Aktivitas</th>
                            <th>Kode</th>
                            <th>Tanggal</th>
                            <th>Keterangan</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php if (count($riwayat) > 0): ?>

                            <?php foreach ($riwayat as $index => $item): ?>

                                <tr>
                                    <td><?= $index + 1; ?></td>

                                    <td>
                                        <span class="report-type">
                                            <?= htmlspecialchars($item['jenis']); ?>
                                        </span>
                                    </td>

                                    <td>
                                        <strong>
                                            <?= htmlspecialchars($item['kode']); ?>
                                        </strong>
                                    </td>

                                    <td>
                                        <?= date(
                                            'd/m/Y',
                                            strtotime($item['tanggal'])
                                        ); ?>
                                    </td>

                                    <td>
                                        <?= htmlspecialchars($item['keterangan'] ?? '-'); ?>
                                    </td>

                                    <td>
                                        <span class="report-status-badge">
                                            <?= htmlspecialchars(ucfirst($item['status'])); ?>
                                        </span>
                                    </td>
                                </tr>

                            <?php endforeach; ?>

                        <?php else: ?>

                            <tr>
                                <td colspan="6" class="report-empty-table">
                                    Belum ada aktivitas yang tercatat.
                                </td>
                            </tr>

                        <?php endif; ?>

                    </tbody>

                </table>

            </div>

        </div>

    </section>

    <?php include '../includes/footer.php'; ?>

</main>
