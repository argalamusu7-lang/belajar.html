<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['user'])) {
    header('Location: login.php');
    exit;
}

$is_admin = ($_SESSION['user']['role'] === 'admin');

// Proses Hapus Jadwal (Hanya Admin)
if (isset($_GET['hapus']) && $is_admin) {
    $id = (int)$_GET['hapus'];
    mysqli_query($koneksi, "DELETE FROM jadwal_bus WHERE id = $id");
    header('Location: jadwal_bus.php');
    exit;
}

$result = mysqli_query($koneksi, "SELECT * FROM jadwal_bus ORDER BY jam_berangkat ASC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="theme.js?v=<?php echo filemtime(__DIR__ . '/theme.js'); ?>"></script>
    <link rel="icon" type="image/svg+xml" href="logo.svg">
    <title>Jadwal Bus - UNG Tracker</title>
    <link rel="stylesheet" href="dashboard.css?v=<?php echo filemtime(__DIR__ . '/dashboard.css'); ?>">
    <link rel="stylesheet" href="halaman_internal.css?v=<?php echo filemtime(__DIR__ . '/halaman_internal.css'); ?>">
    <link rel="stylesheet" href="theme.css?v=<?php echo filemtime(__DIR__ . '/theme.css'); ?>">
</head>
<body>
    <?php $activePage = 'jadwal'; include 'dashboard_navbar.php'; ?>

    <div class="container">
        <div class="content">
            <div class="table-container">
                <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom: 20px;">
                    <div>
                        <h2>Jadwal Keberangkatan Bus</h2>
                        <p>Daftar jadwal resmi armada bus kampus.</p>
                    </div>
                    <?php if($is_admin): ?>
                        <a href="edit_jadwal.php" class="btn-filter" style="text-decoration:none;">+ Tambah Jadwal</a>
                    <?php endif; ?>
                </div>
                
                <table>
                    <thead>
                        <tr>
                            <th>Hari</th>
                            <th>Jam</th>
                            <th>Nama Bus</th>
                            <th>Rute Perjalanan</th>
                            <?php if($is_admin): ?><th>Aksi</th><?php endif; ?>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($row = mysqli_fetch_assoc($result)): ?>
                        <tr>
                            <td><b><?= htmlspecialchars($row['hari']) ?></b></td>
                            <td><span class="badge badge-on"><?= date('H:i', strtotime($row['jam_berangkat'])) ?> WIB</span></td>
                            <td><?= htmlspecialchars($row['nama_bus']) ?></td>
                            <td><?= htmlspecialchars($row['rute']) ?></td>
                            <?php if($is_admin): ?>
                            <td>
                                <a href="edit_jadwal.php?id=<?= $row['id'] ?>" class="btn-action btn-edit">Edit</a>
                                <a href="jadwal_bus.php?hapus=<?= $row['id'] ?>" class="btn-action btn-hapus" onclick="return confirm('Hapus jadwal ini?')">Hapus</a>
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