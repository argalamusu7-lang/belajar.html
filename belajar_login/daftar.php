<?php
session_start();
include 'koneksi.php';

if (isset($_SESSION['user'])) {
    header('Location: dashboard.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['register'])) {
    $nama = trim($_POST['nama'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $konfirmasi = $_POST['konfirmasi'] ?? '';
    $otp_input = trim($_POST['otp_input'] ?? '');

    // Validasi Input
    if ($nama === '' || $email === '' || $password === '' || $konfirmasi === '' || $otp_input === '') {
        $_SESSION['register_error'] = 'Semua kolom wajib diisi, termasuk OTP!';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $_SESSION['register_error'] = 'Format email tidak valid!';
    } elseif ($password !== $konfirmasi) {
        $_SESSION['register_error'] = 'Password tidak cocok!';
    } elseif (strlen($password) < 6) {
        $_SESSION['register_error'] = 'Password minimal 6 karakter!';
    } 
    // Validasi OTP dari Session
    elseif (!isset($_SESSION['otp_data']) || $_SESSION['otp_data']['email'] !== $email) {
        $_SESSION['register_error'] = 'Silakan klik tombol "Kirim OTP" di samping email terlebih dahulu.';
    }
    elseif ($_SESSION['otp_data']['code'] !== $otp_input) {
        $_SESSION['register_error'] = 'Kode OTP yang Anda masukkan salah!';
    }
    elseif (strtotime($_SESSION['otp_data']['expiry']) < time()) {
        $_SESSION['register_error'] = 'Kode OTP sudah kadaluarsa. Silakan kirim ulang.';
    }
    else {
        // Cek duplikat email
        $checkStmt = mysqli_prepare($koneksi, "SELECT id FROM user WHERE email = ? LIMIT 1");
        mysqli_stmt_bind_param($checkStmt, 's', $email);
        mysqli_stmt_execute($checkStmt);
        mysqli_stmt_store_result($checkStmt);

        if (mysqli_stmt_num_rows($checkStmt) > 0) {
            $_SESSION['register_error'] = 'Email sudah terdaftar. Silakan login.';
        } else {
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
            $role = 'sopir'; // Default role

            $stmt = mysqli_prepare($koneksi, "INSERT INTO user (nama, email, password, role) VALUES (?, ?, ?, ?)");
            mysqli_stmt_bind_param($stmt, 'ssss', $nama, $email, $hashedPassword, $role);

            if (mysqli_stmt_execute($stmt)) {
                // Hapus session OTP jika sudah tidak dipakai
                unset($_SESSION['otp_data']); 
                
                $_SESSION['register_success'] = 'Pendaftaran berhasil! Silakan login dengan email dan password Anda.';
                mysqli_stmt_close($stmt);
                header('Location: login.php');
                exit;
            } else {
                $_SESSION['register_error'] = 'Terjadi kesalahan sistem.';
            }
            mysqli_stmt_close($stmt);
        }
        mysqli_stmt_close($checkStmt);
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
    <title>Daftar Akun - UNG Bus Tracker</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="daftar.css?v=<?php echo filemtime(__DIR__ . '/daftar.css'); ?>">
    <link rel="stylesheet" href="theme.css?v=<?php echo filemtime(__DIR__ . '/theme.css'); ?>">
</head>
<body>

    <div class="auth-container">
        <div class="auth-header">
            <img src="logo.svg" alt="Logo UNG Bus Tracker">
            <h2>Daftar Akun</h2>
            <p>Bergabunglah untuk memantau bus kampus</p>
        </div>

        <?php if (isset($_SESSION['register_error'])): ?>
            <div class="alert alert-danger">
                <?php 
                    echo htmlspecialchars($_SESSION['register_error'], ENT_QUOTES, 'UTF-8'); 
                    unset($_SESSION['register_error']); 
                ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="">
            <div class="form-group">
                <label>Nama Lengkap</label>
                <input type="text" name="nama" placeholder="Masukkan nama lengkap" required autofocus>
            </div>

            <!-- BAGIAN EMAIL + TOMBOL OTP -->
            <div class="form-group">
                <label>Alamat Email</label>
                <div class="email-otp-row">
                    <input type="email" name="email" id="email" placeholder="contoh: nama@gmail.com" required style="flex: 1;">
                    <button type="button" id="btnKirimOtp" onclick="kirimOTP()" style="padding: 0 15px; background: linear-gradient(135deg, #1e40af, #0f172a); color: white; border: none; border-radius: 8px; cursor: pointer; font-weight: 600;">Kirim OTP</button>
                </div>
                <small id="otpStatus" style="display: none; margin-top: 5px; font-weight: 600;"></small>
            </div>

            <!-- BAGIAN INPUT KODE OTP -->
            <div class="form-group">
                <label>Kode OTP (Cek Email)</label>
                <input type="text" name="otp_input" placeholder="Masukkan 6 digit kode dari email" maxlength="6" required>
            </div>
            
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" placeholder="Minimal 6 karakter" required>
            </div>

            <div class="form-group">
                <label>Konfirmasi Password</label>
                <input type="password" name="konfirmasi" placeholder="Ketik ulang password" required>
            </div>

            <button type="submit" name="register" class="btn-submit">Buat Akun</button>
        </form>

        <div class="google-divider">
            <p>Atau daftar dengan</p>
            <a href="google_login.php" class="btn-google">
                <img src="https://developers.google.com/identity/images/g-logo.png" alt="Google">
                Daftar dengan Google
            </a>
        </div>

        <div class="auth-footer">
            Sudah punya akun? <a href="login.php">Masuk di sini</a>
        </div>
        
        <a href="landing.php" class="back-link">← Kembali ke Halaman Utama</a>
    </div>

    <!-- SCRIPT AJAX UNTUK KIRIM OTP -->
    <script>
        async function kirimOTP() {
            const email = document.getElementById('email').value;
            const btn = document.getElementById('btnKirimOtp');
            const status = document.getElementById('otpStatus');

            if (!email) {
                alert('Masukkan email Anda terlebih dahulu!');
                return;
            }

            btn.disabled = true;
            btn.textContent = 'Mengirim...';
            status.style.display = 'block';
            status.style.color = '#64748b';
            status.textContent = 'Sedang memproses...';

            try {
                const response = await fetch('kirim_otp.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                    body: 'email=' + encodeURIComponent(email)
                });
                const result = await response.json();

                if (result.status === 'success') {
                    status.style.color = '#16a34a';
                    status.textContent = '✅ ' + result.message;
                    btn.textContent = 'Kirim Ulang';
                    btn.disabled = false;
                } else {
                    status.style.color = '#dc2626';
                    status.textContent = '❌ ' + result.message;
                    btn.textContent = 'Kirim OTP';
                    btn.disabled = false;
                }
            } catch (error) {
                status.style.color = '#dc2626';
                status.textContent = '❌ Gagal terhubung ke server.';
                btn.textContent = 'Kirim OTP';
                btn.disabled = false;
            }
        }
    </script>
</body>
</html>