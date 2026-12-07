<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header('Location: jadwal_bus.php');
    exit;
}

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$nama_bus = '';
$rute = '';
$jam = '';
$hari = '';

// Jika mode edit, ambil data dari database
if ($id > 0) {
    $query = mysqli_query($koneksi, "SELECT * FROM jadwal_bus WHERE id = $id");
    if ($data = mysqli_fetch_assoc($query)) {
        $nama_bus = $data['nama_bus'];
        $rute = $data['rute'];
        $jam = $data['jam_berangkat'];
        $hari = $data['hari'];
    }
}

// Proses Simpan
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama_bus = $_POST['nama_bus'];
    $rute = $_POST['rute'];
    $jam = $_POST['jam'];
    $hari = $_POST['hari'];

    if ($id > 0) {
        mysqli_query($koneksi, "UPDATE jadwal_bus SET nama_bus='$nama_bus', rute='$rute', jam_berangkat='$jam', hari='$hari' WHERE id=$id");
    } else {
        mysqli_query($koneksi, "INSERT INTO jadwal_bus (nama_bus, rute, jam_berangkat, hari) VALUES ('$nama_bus', '$rute', '$jam', '$hari')");
    }
    header('Location: jadwal_bus.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="theme.js?v=<?php echo filemtime(__DIR__ . '/theme.js'); ?>"></script>
    <link rel="icon" type="image/svg+xml" href="logo.svg">
    <title><?= $id > 0 ? 'Edit' : 'Tambah' ?> Jadwal - UNG Tracker</title>
    <link rel="stylesheet" href="dashboard.css?v=<?php echo filemtime(__DIR__ . '/dashboard.css'); ?>">
    <link rel="stylesheet" href="halaman_internal.css?v=<?php echo filemtime(__DIR__ . '/halaman_internal.css'); ?>">
    <style>
        .form-card { background:#fff; padding:30px; border-radius:10px; max-width:500px; margin:0 auto; border:1px solid #e2e8f0; }
        .form-group { margin-bottom: 15px; }
        .form-group label { display:block; font-weight:600; margin-bottom:8px; color:#475569;}
        .form-group input { width:100%; padding:10px; border:1px solid #cbd5e1; border-radius:6px; }
    </style>
    <link rel="stylesheet" href="theme.css?v=<?php echo filemtime(__DIR__ . '/theme.css'); ?>">
</head>
<body>
    <?php $activePage = 'jadwal'; include 'dashboard_navbar.php'; ?>

    <div class="container" style="justify-content:center; padding-top: 40px;">
        <div class="form-card">
            <h2 class="form-card-title"><?= $id > 0 ? 'Edit' : 'Tambah' ?> Jadwal Bus</h2>
            <form method="POST">
                <div class="form-group">
                    <label>Nama Bus</label>
                    <input type="text" name="nama_bus" value="<?= htmlspecialchars($nama_bus) ?>" required>
                </div>
                <div class="form-group">
                    <label>Rute (Contoh: Kampus - Limboto)</label>
                    <input type="text" name="rute" value="<?= htmlspecialchars($rute) ?>" required>
                </div>
                <div class="form-group">
                    <label>Jam Berangkat</label>
                    <input type="time" name="jam" value="<?= htmlspecialchars($jam) ?>" required>
                </div>
                <div class="form-group">
                    <label>Hari Operasional</label>
                    <input type="text" name="hari" value="<?= htmlspecialchars($hari) ?>" placeholder="Contoh: Senin-Jumat" required>
                </div>
                <button type="submit" class="btn-filter" style="width:100%; margin-top:10px;">Simpan Jadwal</button>
                <a href="jadwal_bus.php" class="form-cancel">Batal</a>
            </form>
        </div>
    </div>
</body>
</html>