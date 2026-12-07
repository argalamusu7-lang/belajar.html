<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['user'])) {
    header('Location: login.php');
    exit;
}

$is_admin = ($_SESSION['user']['role'] === 'admin');

// Proses Ubah Role (Hanya Admin)
if (isset($_GET['ubah_role']) && isset($_GET['id']) && $is_admin) {
    $id = (int)$_GET['id'];
    $role_baru = $_GET['ubah_role'] === 'admin' ? 'admin' : 'sopir';
    
    // Cegah admin mengubah role dirinya sendiri agar tidak terkunci
    if ($id !== $_SESSION['user']['id']) {
        mysqli_query($koneksi, "UPDATE user SET role='$role_baru' WHERE id=$id");
    }
    header('Location: profil_sopir.php');
    exit;
}

$result = mysqli_query($koneksi, "SELECT * FROM user ORDER BY role ASC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="theme.js?v=<?php echo filemtime(__DIR__ . '/theme.js'); ?>"></script>
    <link rel="icon" type="image/svg+xml" href="logo.svg">
    <title>Profil Sopir - UNG Tracker</title>
    <link rel="stylesheet" href="dashboard.css?v=<?php echo filemtime(__DIR__ . '/dashboard.css'); ?>">
    <link rel="stylesheet" href="halaman_internal.css?v=<?php echo filemtime(__DIR__ . '/halaman_internal.css'); ?>">
    <link rel="stylesheet" href="theme.css?v=<?php echo filemtime(__DIR__ . '/theme.css'); ?>">
</head>
<body>
    <?php $activePage = 'drivers'; include 'dashboard_navbar.php'; ?>

    <div class="container">
        <div class="content">
            <div class="page-heading">
                <h1>Profil Pengguna & Sopir</h1>
            </div>
            <div class="table-container">
                <h2>Data Akun Terdaftar</h2>
                <p>Daftar pengguna yang memiliki akses ke sistem pelacakan.</p>
                <table>
                    <thead>
                        <tr>
                            <th>Nama</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th>Tipe Login</th>
                            <?php if($is_admin): ?>
                                <th>Aksi (Admin)</th>
                            <?php endif; ?>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($user = mysqli_fetch_assoc($result)): ?>
                        <tr>
                            <td><b><?= htmlspecialchars($user['nama']) ?></b></td>
                            <td><?= htmlspecialchars($user['email']) ?></td>
                            <td><span class="role-badge"><?= strtoupper($user['role']) ?></span></td>
                            <td>
                                <?php if(!empty($user['google_id'])): ?>
                                    <span class="google-badge">Google OAuth</span>
                                <?php else: ?>
                                    <span class="table-muted">Manual</span>
                                <?php endif; ?>
                            </td>
                            
                            <?php if($is_admin): ?>
                            <td>
                                <?php if($user['id'] == $_SESSION['user']['id']): ?>
                                    <span class="table-muted table-muted-italic">(Anda)</span>
                                <?php else: ?>
                                    <?php if($user['role'] === 'sopir'): ?>
                                        <a href="profil_sopir.php?id=<?= $user['id'] ?>&ubah_role=admin" class="btn-action btn-edit" onclick="return confirm('Jadikan user ini sebagai Admin?')">Jadikan Admin</a>
                                    <?php else: ?>
                                        <a href="profil_sopir.php?id=<?= $user['id'] ?>&ubah_role=sopir" class="btn-action btn-hapus" onclick="return confirm('Turunkan role menjadi Sopir?')">Jadikan Sopir</a>
                                    <?php endif; ?>
                                <?php endif; ?>
                            </td>
                            <?php endif; ?>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>