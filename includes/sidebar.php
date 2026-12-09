
<?php

$currentPage = basename($_SERVER['PHP_SELF'] ?? '');
$currentRole = $_SESSION['role'] ?? '';

$baseUrl = '/projrect_Basdat-MedAsset';

$menus = [
    [
        'label' => 'Dashboard',
        'url' => $baseUrl . '/index.php',
        'pages' => ['index.php'],
        'icon' => '<rect x="3" y="3" width="7" height="9" rx="1.5"/><rect x="14" y="3" width="7" height="5" rx="1.5"/><rect x="14" y="12" width="7" height="9" rx="1.5"/><rect x="3" y="16" width="7" height="5" rx="1.5"/>'
    ],
    [
        'label' => 'Data Kategori',
        'url' => $baseUrl . '/pages/kategori.php',
        'pages' => ['kategori.php', 'tambah_kategori.php', 'edit_kategori.php', 'hapus_kategori.php'],
        'icon' => '<path d="M12 3 3 8l9 5 9-5-9-5Z"/><path d="m3 12 9 5 9-5"/><path d="m3 16 9 5 9-5"/>'
    ],
    [
        'label' => 'Data Lokasi',
        'url' => $baseUrl . '/pages/lokasi.php',
        'pages' => ['lokasi.php', 'tambah_lokasi.php', 'edit_lokasi.php', 'hapus_lokasi.php'],
        'icon' => '<path d="M20 10c0 5-8 11-8 11S4 15 4 10a8 8 0 1 1 16 0Z"/><circle cx="12" cy="10" r="2.5"/>'
    ],
    [
        'label' => 'Data Supplier',
        'url' => $baseUrl . '/pages/supplier.php',
        'pages' => ['supplier.php', 'tambah_supplier.php', 'edit_supplier.php', 'hapus_supplier.php'],
        'icon' => '<path d="M3 7h11v11H3z"/><path d="M14 11h4l3 3v4h-7z"/><circle cx="7.5" cy="19" r="2"/><circle cx="17.5" cy="19" r="2"/>'
    ],
    [
        'label' => 'Data Alat Medis',
        'url' => $baseUrl . '/pages/alat_medis.php',
        'pages' => ['alat_medis.php', 'tambah_alat.php', 'edit_alat.php', 'hapus_alat.php'],
        'icon' => '<path d="M12 21s-8-4.5-8-11a4.5 4.5 0 0 1 8-2.8A4.5 4.5 0 0 1 20 10c0 6.5-8 11-8 11Z"/><path d="M8 12h2l1.3-2.5L13 15l1.3-3H16"/>'
    ],
    [
        'label' => 'Data Pengadaan',
        'url' => $baseUrl . '/pages/pengadaan.php',
        'pages' => [
            'pengadaan.php',
            'tambah_pengadaan.php',
            'edit_pengadaan.php',
            'hapus_pengadaan.php',
            'detail_pengadaan.php',
            'tambah_detail_pengadaan.php',
            'edit_detail_pengadaan.php',
            'hapus_detail_pengadaan.php'
        ],
        'icon' => '<rect x="5" y="3" width="14" height="18" rx="2"/><path d="M9 3.5h6"/><path d="M9 10h6M9 14h6M9 18h3"/>'
    ],
    [
        'label' => 'Data Peminjaman',
        'url' => $baseUrl . '/pages/peminjaman.php',
        'pages' => ['peminjaman.php', 'tambah_peminjaman.php', 'edit_peminjaman.php', 'hapus_peminjaman.php'],
        'icon' => '<path d="M17 2l4 4-4 4"/><path d="M3 11V9a3 3 0 0 1 3-3h15"/><path d="m7 22-4-4 4-4"/><path d="M21 13v2a3 3 0 0 1-3 3H3"/>'
    ],
    [
        'label' => 'Data Pemeliharaan',
        'url' => $baseUrl . '/pages/pemeliharaan.php',
        'pages' => ['pemeliharaan.php', 'tambah_pemeliharaan.php', 'edit_pemeliharaan.php', 'hapus_pemeliharaan.php'],
        'icon' => '<path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.7-3.7a6 6 0 0 1-7.9 7.9l-6.9 6.9a2.1 2.1 0 0 1-3-3l6.9-6.9a6 6 0 0 1 7.9-7.9Z"/>'
    ],
    [
        'label' => 'Laporan',
        'url' => $baseUrl . '/pages/laporan.php',
        'pages' => ['laporan.php'],
        'icon' => '<path d="M4 19V5M4 19h17"/><path d="M8 16v-4M13 16V7M18 16v-7"/>'
    ]
];

?>

<aside class="sidebar">

    <!-- LOGO MEDASSET -->
    <div class="logo">

        <span class="logo-symbol">
            <svg viewBox="0 0 24 24" fill="none"
                 stroke="currentColor" stroke-width="2"
                 stroke-linecap="round" stroke-linejoin="round">
                <path d="M12 21s-8-4.5-8-11a4.5 4.5 0 0 1 8-2.8A4.5 4.5 0 0 1 20 10c0 6.5-8 11-8 11Z"/>
                <path d="M12 8v7M8.5 11.5h7"/>
            </svg>
        </span>

        <span class="logo-name">
            Med<span>Asset</span>
        </span>

    </div>


    <!-- MENU UTAMA -->
    <p class="menu-label">Menu Utama</p>

    <ul class="menu">

        <?php foreach ($menus as $menu): ?>

            <?php
                $isActive = in_array(
                    $currentPage,
                    $menu['pages'],
                    true
                );

                $activeClass = $isActive ? 'active' : '';
            ?>

            <li>

                <a
                    href="<?= htmlspecialchars($menu['url'], ENT_QUOTES, 'UTF-8'); ?>"
                    class="<?= $activeClass; ?>"
                    <?= $isActive ? 'aria-current="page"' : ''; ?>
                    title="<?= htmlspecialchars($menu['label'], ENT_QUOTES, 'UTF-8'); ?>"
                >

                    <span class="menu-icon" aria-hidden="true">

                        <svg viewBox="0 0 24 24"
                             fill="none"
                             stroke="currentColor"
                             stroke-width="1.8"
                             stroke-linecap="round"
                             stroke-linejoin="round">

                            <?= $menu['icon']; ?>

                        </svg>

                    </span>

                    <span class="menu-text">
                        <?= htmlspecialchars($menu['label'], ENT_QUOTES, 'UTF-8'); ?>
                    </span>

                    <?php if ($isActive): ?>
                        <span class="menu-active-indicator"></span>
                    <?php endif; ?>

                </a>

            </li>

        <?php endforeach; ?>

    </ul>


    <!-- MENU PENGATURAN KHUSUS ADMIN -->
    <?php if ($currentRole === 'admin'): ?>

        <p class="menu-label menu-label-settings">
            Pengaturan
        </p>

        <ul class="menu">

            <?php

                $petugasActive = in_array(
                    $currentPage,
                    [
                        'petugas.php',
                        'tambah_petugas.php',
                        'edit_petugas.php',
                        'hapus_petugas.php'
                    ],
                    true
                );

            ?>

            <li>

                <a
                    href="<?= $baseUrl; ?>/pages/petugas.php"
                    class="<?= $petugasActive ? 'active' : ''; ?>"
                    <?= $petugasActive ? 'aria-current="page"' : ''; ?>
                    title="Akun Petugas"
                >

                    <span class="menu-icon" aria-hidden="true">

                        <svg viewBox="0 0 24 24"
                             fill="none"
                             stroke="currentColor"
                             stroke-width="1.8"
                             stroke-linecap="round"
                             stroke-linejoin="round">

                            <path d="M16 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
                            <circle cx="10" cy="7" r="4"/>
                            <path d="M20 8v6M17 11h6"/>

                        </svg>

                    </span>

                    <span class="menu-text">
                        Akun Petugas
                    </span>

                    <?php if ($petugasActive): ?>
                        <span class="menu-active-indicator"></span>
                    <?php endif; ?>

                </a>

            </li>

        </ul>

    <?php endif; ?>


    <!-- MENU LOGOUT -->
    <div class="sidebar-logout">

        <a href="<?= $baseUrl; ?>/logout.php"
           class="logout-link"
           title="Logout"
           onclick="return confirm('Apakah kamu yakin ingin keluar dari akun?');">

            <span class="menu-icon" aria-hidden="true">

                <svg viewBox="0 0 24 24"
                     fill="none"
                     stroke="currentColor"
                     stroke-width="1.8"
                     stroke-linecap="round"
                     stroke-linejoin="round">

                    <path d="M10 17l5-5-5-5"/>
                    <path d="M15 12H3"/>
                    <path d="M12 3h6a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-6"/>

                </svg>

            </span>

            <span class="menu-text">
                Logout
            </span>

        </a>

    </div>


    <!-- SIDEBAR FOOTER -->
    <div class="sidebar-footer">

        <span class="sidebar-footer-dot"></span>

        <span>MedAsset Management System</span>

    </div>

</aside>
