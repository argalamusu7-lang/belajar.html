<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['user'])) {
    header('Location: login.php');
    exit;
}

// Cek apakah yang login adalah admin
$is_admin = ($_SESSION['user']['role'] === 'admin');

// Proses Hapus Bus (Hanya bisa diakses jika admin)
if (isset($_GET['hapus']) && $is_admin) {
    $id = (int)$_GET['hapus'];
    mysqli_query($koneksi, "DELETE FROM bus WHERE id = $id");
    header('Location: kelola_bus.php');
    exit;
}

$result = mysqli_query($koneksi, "SELECT id, nama_bus, lat, lon FROM bus");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="theme.js?v=<?php echo filemtime(__DIR__ . '/theme.js'); ?>"></script>
    <link rel="icon" type="image/svg+xml" href="logo.svg">
    <title>Kelola Bus - UNG Tracker</title>
    <link rel="stylesheet" href="dashboard.css?v=<?php echo filemtime(__DIR__ . '/dashboard.css'); ?>">
    <link rel="stylesheet" href="halaman_internal.css?v=<?php echo filemtime(__DIR__ . '/halaman_internal.css'); ?>">
    <link rel="stylesheet" href="theme.css?v=<?php echo filemtime(__DIR__ . '/theme.css'); ?>">
</head>
<body>
    <?php $activePage = 'buses'; include 'dashboard_navbar.php'; ?>

    <div class="container">
        <div class="content">
            <div class="page-heading">
                <h1>Kelola Armada Bus</h1>
            </div>
            <div class="table-container">
                <h2>Daftar Kendaraan</h2>
                <p>Untuk menambah bus baru, silakan gunakan Bot Telegram dengan format: <b>Daftar [Nama Bus]</b>.</p>
                
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nama Bus</th>
                            <th>Status</th>
                            <?php if($is_admin): ?>
                                <th>Aksi (Admin)</th>
                            <?php endif; ?>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($bus = mysqli_fetch_assoc($result)): ?>
                        <tr>
                            <td><?= $bus['id'] ?></td>
                            <td><b><?= htmlspecialchars($bus['nama_bus']) ?></b></td>
                            <td>
                                <?php if($bus['lat'] && $bus['lon']): ?>
                                    <span class="badge badge-on">Siap / Melapor</span>
                                <?php else: ?>
                                    <span class="badge badge-off">Belum Ada Sinyal</span>
                                <?php endif; ?>
                            </td>
                            <?php if($is_admin): ?>
                            <td>
                                <a href="kelola_bus.php?hapus=<?= $bus['id'] ?>" class="btn-hapus" onclick="return confirm('Yakin ingin menghapus bus ini?')">Hapus</a>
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