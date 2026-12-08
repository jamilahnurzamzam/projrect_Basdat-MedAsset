
<?php
require_once '../includes/auth.php';
require_once '../includes/cek_admin.php';
require_once '../config/koneksi.php';

if (!isset($_GET['id'])) {
    header('Location: petugas.php');
    exit;
}

$id_petugas = $_GET['id'];

$query = $pdo->prepare("SELECT * FROM petugas WHERE id_petugas = ?");
$query->execute([$id_petugas]);
$petugas = $query->fetch();

if (!$petugas) {
    die('Data petugas tidak ditemukan.');
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama_petugas = trim($_POST['nama_petugas']);
    $username = trim($_POST['username']);
    $no_telp = trim($_POST['no_telp']);
    $role = $_POST['role'];
    $status = $_POST['status'];
    $password = $_POST['password'];

    if (
        $nama_petugas === '' ||
        $username === '' ||
        !in_array($role, ['admin', 'petugas']) ||
        !in_array($status, ['0', '1'])
    ) {
        $error = 'Periksa kembali data yang kamu masukkan.';
    } else {
        try {
            if ($password !== '') {
                $password_hash = password_hash($password, PASSWORD_DEFAULT);

                $update = $pdo->prepare("
                    UPDATE petugas
                    SET nama_petugas = ?, username = ?, password = ?,
                        no_telp = ?, role = ?, status = ?
                    WHERE id_petugas = ?
                ");

                $update->execute([
                    $nama_petugas, $username, $password_hash,
                    $no_telp, $role, $status, $id_petugas
                ]);
            } else {
                $update = $pdo->prepare("
                    UPDATE petugas
                    SET nama_petugas = ?, username = ?,
                        no_telp = ?, role = ?, status = ?
                    WHERE id_petugas = ?
                ");

                $update->execute([
                    $nama_petugas, $username,
                    $no_telp, $role, $status, $id_petugas
                ]);
            }

            header('Location: petugas.php');
            exit;

        } catch (PDOException $e) {
            $error = 'Gagal memperbarui data. Pastikan username belum digunakan.';
        }
    }
}

include '../includes/header.php';
include '../includes/sidebar.php';
?>

<main class="main-content">
    <div class="navbar">
        <h2>Edit Petugas</h2>
        <div class="user-info">
            <?= htmlspecialchars($_SESSION['nama_petugas']); ?>
            (<?= htmlspecialchars($_SESSION['role']); ?>)
        </div>
    </div>

    <section class="content">
        <h1 class="page-title">Edit Petugas</h1>
        <p class="page-description">
            Ubah informasi akun petugas.
        </p>

        <div class="card">
            <?php if ($error !== '') : ?>
                <p class="pesan"><?= htmlspecialchars($error); ?></p>
            <?php endif; ?>

            <form method="POST">
                <div class="form-group">
                    <label>ID Petugas</label>
                    <input type="text"
                           value="<?= htmlspecialchars($petugas['id_petugas']); ?>"
                           disabled>
                </div>

                <div class="form-group">
                    <label>Nama Petugas</label>
                    <input type="text" name="nama_petugas"
                           value="<?= htmlspecialchars($petugas['nama_petugas']); ?>"
                           required>
                </div>

                <div class="form-group">
                    <label>Username</label>
                    <input type="text" name="username"
                           value="<?= htmlspecialchars($petugas['username']); ?>"
                           required>
                </div>

                <div class="form-group">
                    <label>Password Baru</label>
                    <input type="password" name="password"
                           placeholder="Kosongkan jika tidak ingin mengubah password">
                </div>

                <div class="form-group">
                    <label>Nomor Telepon</label>
                    <input type="text" name="no_telp"
                           value="<?= htmlspecialchars($petugas['no_telp'] ?? ''); ?>">
                </div>

                <div class="form-group">
                    <label>Role</label>
                    <select name="role" required>
                        <option value="admin" <?= $petugas['role'] === 'admin' ? 'selected' : ''; ?>>Admin</option>
                        <option value="petugas" <?= $petugas['role'] === 'petugas' ? 'selected' : ''; ?>>Petugas</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Status</label>
                    <select name="status" required>
                        <option value="1" <?= $petugas['status'] == 1 ? 'selected' : ''; ?>>Aktif</option>
                        <option value="0" <?= $petugas['status'] == 0 ? 'selected' : ''; ?>>Nonaktif</option>
                    </select>
                </div>

                <button type="submit" class="btn-primary">
                    Simpan Perubahan
                </button>

                <a href="petugas.php" class="btn-secondary">Kembali</a>
            </form>
        </div>
    </section>

    <?php include '../includes/footer.php'; ?>
</main>
