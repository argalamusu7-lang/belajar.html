<?php
session_start();
include 'koneksi.php';

if (isset($_SESSION['user'])) {
    header('Location: dashboard.php');
    exit;
}

$emailInput = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['login'])) {
    $email = trim($_POST['email'] ?? '');
    $emailInput = $email;
    $password = $_POST['password'] ?? '';

    if ($email === '' || $password === '') {
        $_SESSION['login_error'] = 'Semua kolom wajib diisi!';
    } else {
        $stmt = mysqli_prepare($koneksi, "SELECT * FROM user WHERE email = ? LIMIT 1");
        mysqli_stmt_bind_param($stmt, 's', $email);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);

        if ($data = mysqli_fetch_assoc($result)) {
            // Verifikasi password manual
            if (password_verify($password, $data['password'])) {
                $_SESSION['user'] = [
                    'id' => $data['id'],
                    'nama' => $data['nama'],
                    'email' => $data['email'],
                    'role' => $data['role']
                ];
                mysqli_stmt_close($stmt);
                header('Location: dashboard.php');
                exit;
            }
        }
        $_SESSION['login_error'] = 'Email atau Password salah!';
        mysqli_stmt_close($stmt);
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="theme.js?v=<?php echo filemtime(__DIR__ . '/theme.js'); ?>"></script>
    <link rel="icon" type="image/svg+xml" href="logo.svg">
    <title>Login - UNG Bus Tracker</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="login.css?v=<?php echo filemtime(__DIR__ . '/login.css'); ?>">
    <link rel="stylesheet" href="theme.css?v=<?php echo filemtime(__DIR__ . '/theme.css'); ?>">
</head>
<body>

    <div class="auth-container">
        <div class="auth-header">
            <img src="logo.svg" alt="Logo UNG Bus Tracker">
            <h2>Selamat Datang</h2>
            <p>Masuk ke sistem UNG Bus Tracker</p>
        </div>

        <!-- Notifikasi Error -->
        <?php if (isset($_SESSION['login_error'])): ?>
            <div class="alert alert-danger" role="alert">
                <?php 
                    echo htmlspecialchars($_SESSION['login_error'], ENT_QUOTES, 'UTF-8'); 
                    unset($_SESSION['login_error']); 
                ?>
            </div>
        <?php endif; ?>

        <!-- Notifikasi Sukses (Jika baru saja daftar) -->
        <?php if (isset($_SESSION['register_success'])): ?>
            <div class="alert alert-success" role="status">
                <?php 
                    echo htmlspecialchars($_SESSION['register_success'], ENT_QUOTES, 'UTF-8'); 
                    unset($_SESSION['register_success']); 
                ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="">
            <div class="form-group">
                <label for="email">Alamat Email</label>
                <input type="email" id="email" name="email" placeholder="Masukkan email Anda" value="<?php echo htmlspecialchars($emailInput, ENT_QUOTES, 'UTF-8'); ?>" autocomplete="email" required autofocus>
            </div>
            
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" placeholder="Masukkan password" autocomplete="current-password" required>
            </div>

            <button type="submit" name="login" class="btn-submit">Masuk Sistem</button>
        </form>

        <div class="google-divider">
            <p>Atau masuk dengan</p>
            <a href="google_login.php" class="btn-google">
                <img src="https://developers.google.com/identity/images/g-logo.png" alt="Google">
                Login dengan Google
            </a>
        </div>

        <!-- Link Daftar -->
        <div class="auth-footer">
            Belum punya akun? <a href="daftar.php">Daftar di sini</a>
        </div>
        
        <a href="landing.php" class="back-link">← Kembali ke Halaman Utama</a>
    </div>

</body>
</html>