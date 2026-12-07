<?php
$activePage = isset($activePage) ? $activePage : '';
?>
<header>
    <div class="header-left">
        <button
            class="menu-toggle"
            id="menuToggle"
            type="button"
            aria-label="Buka menu navigasi"
            aria-expanded="false"
            aria-controls="dashboardMenu"
        >
            <span aria-hidden="true">☰</span>
        </button>
        <a class="dashboard-brand" href="dashboard.php">
            <img src="logo.svg" alt="Logo UNG Bus Tracker">
            <span><strong>UNG</strong> Bus Tracker</span>
        </a>
        <nav class="dashboard-menu" id="dashboardMenu" aria-label="Navigasi utama" hidden>
            <p class="menu-title">MENU UTAMA</p>
            <a class="menu-item" href="dashboard.php"<?php if ($activePage === 'dashboard'): ?> aria-current="page"<?php endif; ?>>
                <span class="menu-icon" aria-hidden="true">▦</span>
                <span>Dashboard</span>
            </a>
            <a class="menu-item" href="jadwal_bus.php"<?php if ($activePage === 'jadwal'): ?> aria-current="page"<?php endif; ?>>
                <span class="menu-icon" aria-hidden="true">◷</span>
                <span>Jadwal Bus</span>
            </a>
            <a class="menu-item" href="riwayat_perjalanan.php"<?php if ($activePage === 'history'): ?> aria-current="page"<?php endif; ?>>
                <span class="menu-icon" aria-hidden="true">◷</span>
                <span>Riwayat Perjalanan</span>
            </a>
            <a class="menu-item" href="profil_sopir.php"<?php if ($activePage === 'drivers'): ?> aria-current="page"<?php endif; ?>>
                <span class="menu-icon" aria-hidden="true">♙</span>
                <span>Profil Pengguna</span>
            </a>
            <a class="menu-item" href="kelola_bus.php"<?php if ($activePage === 'buses'): ?> aria-current="page"<?php endif; ?>>
                <span class="menu-icon" aria-hidden="true">▣</span>
                <span>Kelola Bus</span>
            </a>
            <a class="menu-item" href="pengaturan.php"<?php if ($activePage === 'pengaturan'): ?> aria-current="page"<?php endif; ?>>
                <span class="menu-icon" aria-hidden="true">⚙</span>
                <span>Pengaturan</span>
            </a>
            <div class="menu-divider"></div>
            <a class="menu-item menu-logout" href="logout.php">
                <span class="menu-icon" aria-hidden="true">↪</span>
                <span>Keluar</span>
            </a>
        </nav>
    </div>
    <div class="header-right">
        <?php if ($activePage === 'dashboard'): ?>
            <div class="conn">
                <span class="dot" id="connDot"></span>
                <span id="connText">Menghubungkan...</span>
            </div>
            <span id="lastUpdate" class="last-update">—</span>
        <?php endif; ?>
        <span class="dashboard-user">
            Halo, <?php echo htmlspecialchars($_SESSION['user']['nama'], ENT_QUOTES, 'UTF-8'); ?>
        </span>
        <a class="dashboard-logout" href="logout.php">Keluar</a>
    </div>
</header>
<script src="dashboard-menu.js?v=<?php echo filemtime(__DIR__ . '/dashboard-menu.js'); ?>" defer></script>
