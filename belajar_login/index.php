<?php
session_start();
if (!isset($_SESSION['user'])) {
    header('Location: login.php');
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
    <title>Beranda - UNG Bus Tracker</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="index.css?v=<?php echo filemtime(__DIR__ . '/index.css'); ?>">
    <link rel="stylesheet" href="theme.css?v=<?php echo filemtime(__DIR__ . '/theme.css'); ?>">
</head>
<body>
    <nav class="site-nav" aria-label="Navigasi utama">
        <a class="site-brand" href="index.php">
            <img src="logo.svg" alt="Logo UNG Bus Tracker">
            <span><strong>UNG</strong> Bus Tracker</span>
        </a>
        <div class="nav-links">
            <a href="index.php" aria-current="page">Beranda</a>
            <a href="dashboard.php">Dashboard</a>
            <a class="logout-btn" href="logout.php">Keluar</a>
        </div>
    </nav>

    <main class="welcome-main">
        <section class="welcome-box">
            <span class="welcome-badge">Sistem Informasi Kampus</span>
            <h1>Selamat Datang, <span><?php echo htmlspecialchars($_SESSION['user']['nama'], ENT_QUOTES, 'UTF-8'); ?></span></h1>
            <p>Anda telah masuk ke UNG Bus Tracker. Pantau posisi dan status armada bus kampus secara real-time melalui dashboard.</p>
            <a class="dashboard-link" href="dashboard.php">Buka Dashboard</a>
        </section>
    </main>

    <footer class="site-footer">
        <p>&copy; <?php echo date('Y'); ?> Universitas Negeri Gorontalo. Sistem Pelacakan Bus Kampus.</p>
    </footer>
</body>
</html>
