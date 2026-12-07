<?php
session_start();
// Jika sudah login, langsung lempar ke dashboard
if (isset($_SESSION['user'])) {
    header('Location: dashboard.php');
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
    <title>UNG Bus Tracker - Universitas Negeri Gorontalo</title>
    
    <!-- Leaflet CSS (Untuk Peta) -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;800&display=swap" rel="stylesheet">
    
    <!-- CSS Kustom -->
    <link rel="stylesheet" href="landing.css?v=<?php echo filemtime(__DIR__ . '/landing.css'); ?>">
    <link rel="stylesheet" href="theme.css?v=<?php echo filemtime(__DIR__ . '/theme.css'); ?>">
</head>
<body>

    <!-- NAVBAR -->
    <nav class="navbar">
        <div class="logo">
            <img src="logo.svg" alt="Logo UNG Bus Tracker"> 
            <div class="logo-text">
                <span>UNG</span> Bus Tracker
            </div>
        </div>
        <div class="nav-links">
            <a href="login.php" class="btn-login">Masuk</a>
            <a href="daftar.php" class="btn-register">Daftar</a>
        </div>
    </nav>

    <!-- HERO SECTION -->
    <header class="hero">
        <div class="hero-content">
            <div class="badge">Sistem Informasi Kampus</div>
            <h1>Lacak <span>Bus Kampus UNG</span><br>Secara Real-Time</h1>
            <p>Platform pemantauan armada bus Universitas Negeri Gorontalo. Pantau posisi bus, rute perjalanan, dan estimasi kedatangan secara akurat langsung dari perangkat Anda.</p>
            <div class="hero-buttons">
                <a href="login.php" class="btn-hero">Mulai Lacak Sekarang</a>
                <a href="#fitur" class="btn-hero-outline">Pelajari Fitur</a>
            </div>
        </div>
        <div class="hero-image">
            <!-- KOTAK PETA -->
            <div class="mockup-map">
                <!-- Div untuk Leaflet -->
                <div id="peta-landing"></div>
                
                <!-- Indikator Live -->
                <div class="live-indicator">
                    <span class="live-dot"></span> Live Tracking
                </div>
            </div>
        </div>
    </header>

    <!-- FITUR SECTION -->
    <section class="features" id="fitur">
        <h2>Mengapa Menggunakan Sistem Ini?</h2>
        <p class="subtitle">Dirancang khusus untuk mendukung mobilitas sivitas akademika UNG.</p>
        
        <div class="feature-grid">
            <div class="feature-card">
                <div class="icon">🚌</div>
                <h3>Pantau Posisi Bus</h3>
                <p>Ketahui posisi armada bus kampus secara langsung (live) saat mengantar atau menjemput mahasiswa.</p>
            </div>
            <div class="feature-card">
                <div class="icon">📡</div>
                <h3>Integrasi Telegram</h3>
                <p>Sopir bus tidak perlu repot membuka web. Cukup gunakan Bot Telegram untuk mengirim titik lokasi.</p>
            </div>
            <div class="feature-card">
                <div class="icon">🗺️</div>
                <h3>Fokus Area Kampus</h3>
                <p>Peta telah dikunci di area Gorontalo, memastikan tampilan yang bersih tanpa distorsi area luar.</p>
            </div>
        </div>
    </section>

    <footer>
        <p>&copy; <?php echo date('Y'); ?> Universitas Negeri Gorontalo. Sistem Pelacakan Bus Kampus.</p>
    </footer>

    <!-- Panggil Leaflet JS -->
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    
    <!-- Panggil File JavaScript Kustom -->
    <script src="landing.js"></script>
</body>
</html>