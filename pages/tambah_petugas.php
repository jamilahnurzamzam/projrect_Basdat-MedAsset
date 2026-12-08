
<?php
require_once '../includes/auth.php';
require_once '../includes/cek_admin.php';
require_once '../config/koneksi.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_petugas = trim($_POST['id_petugas']);
    $nama_petugas = trim($_POST['nama_petugas']);
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    $no_telp = trim($_POST['no_telp']);
    $role = $_POST['role'];

    if (
        $id_petugas === '' ||
        $nama_petugas === '' ||
        $username === '' ||
        $password === '' ||
        !in_array($role, ['admin', 'petugas'])
    ) {
        $error = 'Semua kolom wajib harus diisi dengan benar.';
    } else {
        try {
            $password_hash = password_hash($password, PASSWORD_DEFAULT);

            $query = $pdo->prepare("
                INSERT INTO petugas
                (id_petugas, nama_petugas, username, password, no_telp, role, status)
                VALUES (?, ?, ?, ?, ?, ?, 1)
            ");

            $query->execute([
                $id_petugas,
                $nama_petugas,
                $username,
                $password_hash,
                $no_telp,
                $role
            ]);

            header('Location: petugas.php');
            exit;

        } catch (PDOException $e) {
            $error = 'Gagal menambahkan petugas. Pastikan ID dan username belum digunakan.';
        }
    }
}

include '../includes/header.php';
include '../includes/sidebar.php';
?>

<main class="main-content">
    <div class="navbar">
        <h2>Tambah Petugas</h2>
        <div class="user-info">
            <?= htmlspecialchars($_SESSION['nama_petugas']); ?>
            (<?= htmlspecialchars($_SESSION['role']); ?>)
        </div>
    </div>

    <section class="content">
        <h1 class="page-title">Tambah Petugas</h1>
        <p class="page-description">
            Masukkan informasi akun petugas baru.
        </p>

        <div class="card">
            <?php if ($error !== '') : ?>
                <p class="pesan"><?= htmlspecialchars($error); ?></p>
            <?php endif; ?>

            <form method="POST">
                <div class="form-group">
                    <label>ID Petugas</label>
                    <input type="text" name="id_petugas"
                           placeholder="Contoh: PT004" required>
                </div>

                <div class="form-group">
                    <label>Nama Petugas</label>
                    <input type="text" name="nama_petugas"
                           placeholder="Masukkan nama lengkap" required>
                </div>

                <div class="form-group">
                    <label>Username</label>
                    <input type="text" name="username"
                           placeholder="Masukkan username" required>
                </div>

                <div class="form-group">
                    <label>Password</label>
                    <input type="password" name="password"
                           placeholder="Masukkan password" required>
                </div>

                <div class="form-group">
                    <label>Nomor Telepon</label>
                    <input type="text" name="no_telp"
                           placeholder="Contoh: +628123456789">
                </div>

                <div class="form-group">
                    <label>Role</label>
                    <select name="role" required>
                        <option value="">-- Pilih Role --</option>
                        <option value="admin">Admin</option>
                        <option value="petugas">Petugas</option>
                    </select>
                </div>

                <button type="submit" class="btn-primary">
                    Simpan Petugas
                </button>

                <a href="petugas.php" class="btn-secondary">
                    Kembali
                </a>
            </form>
        </div>
    </section>

    <?php include '../includes/footer.php'; ?>
</main>
