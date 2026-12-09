<?php
session_start();

require_once 'config/koneksi.php';

// Jika sudah login, langsung ke dashboard
if (isset($_SESSION['id_petugas'])) {
    header('Location: index.php');
    exit;
}

$pesan = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    $query = $pdo->prepare(
        "SELECT * FROM petugas
        WHERE username = :username
        AND status = 1"
    );

    $query->execute([
        'username' => $username
    ]);

    $petugas = $query->fetch();

    // Memeriksa username dan password
    if ($petugas && password_verify($password, $petugas['password'])) {

        session_regenerate_id(true);

        $_SESSION['id_petugas'] = $petugas['id_petugas'];
        $_SESSION['nama_petugas'] = $petugas['nama_petugas'];
        $_SESSION['role'] = $petugas['role'];

        header('Location: index.php');
        exit;

    } else {
        $pesan = 'Username atau password salah!';
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - MedAsset</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>

<div class="login-container">

    <div class="login-card">

        <h1>Med<span>Asset</span></h1>

        <p class="login-subtitle">
            Sistem Informasi Inventaris Alat Medis
        </p>

        <h2>Selamat Datang!</h2>

        <p>Silakan masuk ke akun Anda.</p>

        <?php if ($pesan != ''): ?>
            <div class="login-error">
                <?= htmlspecialchars($pesan); ?>
            </div>
        <?php endif; ?>

        <form method="POST">

            <label>Username</label>

            <input
                type="text"
                name="username"
                placeholder="Masukkan username"
                required
            >

            <label>Password</label>

            <input
                type="password"
                name="password"
                placeholder="Masukkan password"
                required
            >

            <button type="submit">
                Masuk
            </button>

        </form>

    </div>

</div>

</body>
</html>