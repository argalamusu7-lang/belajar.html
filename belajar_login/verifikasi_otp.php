<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['verify_email'])) {
    header('Location: login.php');
    exit;
}

$email = $_SESSION['verify_email'];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['verifikasi'])) {
    $otp_input = trim($_POST['otp'] ?? '');

    if ($otp_input !== '') {
        // Cek apakah OTP cocok dan belum kadaluarsa (maksimal 5 menit)
        $stmt = mysqli_prepare($koneksi, "SELECT * FROM user WHERE email = ? AND otp_code = ? AND otp_expiry >= NOW() LIMIT 1");
        mysqli_stmt_bind_param($stmt, 'ss', $email, $otp_input);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);

        if ($data = mysqli_fetch_assoc($result)) {
            // OTP Benar! Buat Session Login
            $_SESSION['user'] = [
                'id' => $data['id'],
                'nama' => $data['nama'],
                'email' => $data['email'],
                'role' => $data['role']
            ];
            unset($_SESSION['verify_email']);
            
            // Hapus OTP agar tidak bisa dipakai lagi
            mysqli_query($koneksi, "UPDATE user SET otp_code=NULL, otp_expiry=NULL WHERE id={$data['id']}");
            
            header('Location: dashboard.php');
            exit;
        } else {
            $_SESSION['otp_error'] = 'Kode OTP salah atau sudah kadaluarsa!';
        }
        mysqli_stmt_close($stmt);
    } else {
        $_SESSION['otp_error'] = 'Masukkan kode OTP!';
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
    <title>Verifikasi OTP - UNG Bus Tracker</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="login.css?v=<?php echo filemtime(__DIR__ . '/login.css'); ?>">
    <style>
        .otp-input {
            text-align: center;
            font-size: 24px;
            letter-spacing: 5px;
            font-weight: 800;
            padding: 15px;
        }
    </style>
    <link rel="stylesheet" href="theme.css?v=<?php echo filemtime(__DIR__ . '/theme.css'); ?>">
</head>
<body>

    <div class="auth-container">
        <div class="auth-header">
            <img src="logo.svg" alt="Logo UNG Bus Tracker">
            <h2>Cek Email Anda</h2>
            <p>Kami telah mengirim 6 digit kode ke<br><b><?php echo htmlspecialchars($email); ?></b></p>
        </div>

        <?php if (isset($_SESSION['otp_error'])): ?>
            <div class="alert alert-danger">
                <?php 
                    echo htmlspecialchars($_SESSION['otp_error'], ENT_QUOTES, 'UTF-8'); 
                    unset($_SESSION['otp_error']); 
                ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="">
            <div class="form-group">
                <label>Kode OTP (6 Digit)</label>
                <input type="text" name="otp" class="otp-input" maxlength="6" placeholder="000000" required autofocus autocomplete="off">
            </div>

            <button type="submit" name="verifikasi" class="btn-submit">Verifikasi & Masuk</button>
        </form>

        <a href="login.php" class="back-link">← Batal dan Kembali</a>
    </div>

</body>
</html>