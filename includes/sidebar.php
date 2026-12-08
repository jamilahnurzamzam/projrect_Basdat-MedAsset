
<aside class="sidebar">

    <div class="logo">
        Med<span>Asset</span>
    </div>

    <p class="menu-label">Menu Utama</p>

    <ul class="menu">

        <li>
            <a href="/Project-MedAsset/index.php">
                Dashboard
            </a>
        </li>

        <li><a href="/Project-MedAsset/pages/kategori.php">
                Data Kategori
            </a>
        </li>

        <li>
            <a href="/Project-MedAsset/pages/lokasi.php">
                Data Lokasi
            </a>
        </li>

        <li>
            <a href="/Project-MedAsset/pages/supplier.php">
                Data Supplier
            </a>
        </li>

        <li>
            <a href="/Project-MedAsset/pages/alat_medis.php">
                Data Alat Medis
            </a>
        </li>

        <li>
            <a href="/Project-MedAsset/pages/pengadaan.php">
                Data Pengadaan
            </a>
        </li>

        <li>
            <a href="/Project-MedAsset/pages/peminjaman.php">
                Data Peminjaman
            </a>
        </li>

        <li>
            <a href="/Project-MedAsset/pages/pemeliharaan.php">
                Data Pemeliharaan
            </a>
        </li>

        <li>
            <a href="#">
                Laporan
            </a>
        </li>

    </ul>

    <?php if ($_SESSION['role'] === 'admin') : ?>

        <p class="menu-label">Pengaturan</p>

        <ul class="menu">
            <li>
                <a href="/Project-MedAsset/pages/petugas.php">
                    Akun Petugas
                </a>
            </li>
        </ul>

    <?php endif; ?>

</aside>
