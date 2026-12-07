<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['user'])) {
    header('Location: login.php');
    exit;
}

// Proses Update Password
$pesan = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['ubah_password'])) {
    $pass_lama = $_POST['pass_lama'];
    $pass_baru = $_POST['pass_baru'];
    
    $user_id = $_SESSION['user']['id'];
    $query = mysqli_query($koneksi, "SELECT password FROM user WHERE id = $user_id");
    $data = mysqli_fetch_assoc($query);

    if (password_verify($pass_lama, $data['password'])) {
        $hash = password_hash($pass_baru, PASSWORD_DEFAULT);
        mysqli_query($koneksi, "UPDATE user SET password='$hash' WHERE id=$user_id");
        $pesan = '<div class="settings-alert settings-alert-success" role="status">Password berhasil diubah.</div>';
    } else {
        $pesan = '<div class="settings-alert settings-alert-error" role="alert">Password lama salah. Silakan coba kembali.</div>';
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
    <title>Pengaturan - UNG Tracker</title>
    <link rel="stylesheet" href="dashboard.css?v=<?php echo filemtime(__DIR__ . '/dashboard.css'); ?>">
    <link rel="stylesheet" href="halaman_internal.css?v=<?php echo filemtime(__DIR__ . '/halaman_internal.css'); ?>">
    <link rel="stylesheet" href="pengaturan.css?v=<?php echo filemtime(__DIR__ . '/pengaturan.css'); ?>">
    <link rel="stylesheet" href="theme.css?v=<?php echo filemtime(__DIR__ . '/theme.css'); ?>">
</head>
<body>
    <?php $activePage = 'pengaturan'; include 'dashboard_navbar.php'; ?>

    <main class="settings-page">
        <div class="settings-shell">
            <div class="settings-heading">
                <p class="settings-eyebrow">PREFERENSI AKUN</p>
                <h1>Pengaturan</h1>
                <p>Atur tampilan aplikasi dan jaga keamanan akun Anda.</p>
            </div>

            <div class="settings-grid">
                <section class="settings-card" aria-labelledby="appearanceTitle">
                    <div class="settings-card-heading">
                        <span class="settings-icon" aria-hidden="true">◐</span>
                        <div>
                            <h2 id="appearanceTitle">Tampilan aplikasi</h2>
                            <p>Pilih suasana tampilan yang nyaman untuk Anda.</p>
                        </div>
                    </div>

                    <div class="theme-option">
                        <div>
                            <h3>Mode warna</h3>
                            <p>Preferensi ini tersimpan di perangkat Anda.</p>
                        </div>
                        <button class="theme-toggle" id="themeToggle" data-theme-toggle type="button" aria-pressed="false">
                            <span class="theme-toggle-icon" aria-hidden="true">◐</span>
                            <span data-theme-label>Aktifkan tema gelap</span>
                        </button>
                    </div>

                    <div class="theme-status" role="status" aria-live="polite">
                        <span class="theme-status-dot" aria-hidden="true"></span>
                        <span data-theme-status>Mode terang sedang aktif</span>
                    </div>
                </section>

                <section class="settings-card" aria-labelledby="securityTitle">
                    <div class="settings-card-heading">
                        <span class="settings-icon" aria-hidden="true">◇</span>
                        <div>
                            <h2 id="securityTitle">Keamanan akun</h2>
                            <p>Perbarui kata sandi secara berkala untuk melindungi akun.</p>
                        </div>
                    </div>

                    <?= $pesan ?>

                    <form method="POST" class="password-form">
                        <div class="settings-field">
                            <label for="passLama">Kata sandi saat ini</label>
                            <input type="password" id="passLama" name="pass_lama" autocomplete="current-password" required>
                        </div>
                        <div class="settings-field">
                            <label for="passBaru">Kata sandi baru</label>
                            <input type="password" id="passBaru" name="pass_baru" autocomplete="new-password" minlength="6" required>
                            <small>Gunakan minimal 6 karakter.</small>
                        </div>
                        <button type="submit" name="ubah_password" class="settings-submit">Simpan kata sandi</button>
                    </form>
                </section>
            </div>
        </div>
    </main>

</body>
</html>