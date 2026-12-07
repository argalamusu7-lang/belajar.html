<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['user'])) {
    header('Location: login.php');
    exit;
}

// Cek apakah user adalah admin
$is_admin = ($_SESSION['user']['role'] === 'admin');
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="theme.js?v=<?php echo filemtime(__DIR__ . '/theme.js'); ?>"></script>
    <link rel="icon" type="image/svg+xml" href="logo.svg">
    <title>Riwayat Rute - UNG Tracker</title>
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <link rel="stylesheet" href="dashboard.css?v=<?php echo filemtime(__DIR__ . '/dashboard.css'); ?>">
    <link rel="stylesheet" href="halaman_internal.css?v=<?php echo filemtime(__DIR__ . '/halaman_internal.css'); ?>">
    <link rel="stylesheet" href="theme.css?v=<?php echo filemtime(__DIR__ . '/theme.css'); ?>">
</head>
<body>
    <?php $activePage = 'history'; include 'dashboard_navbar.php'; ?>

    <div class="container">
        <div class="content">
            <div class="page-heading">
                <h1>Riwayat Perjalanan Bus</h1>
            </div>
            <!-- NOTIFIKASI -->
            <?php if(isset($_GET['pesan']) && $_GET['pesan'] == 'terhapus'): ?>
                <div class="history-alert history-alert-success" role="status">
                    ✅ Riwayat rute pada tanggal tersebut berhasil dihapus.
                </div>
            <?php endif; ?>
            
            <?php if(isset($_GET['pesan']) && $_GET['pesan'] == 'semua_terhapus'): ?>
                <div class="history-alert history-alert-error" role="status">
                    🗑️ Semua riwayat perjalanan berhasil dibersihkan.
                </div>
            <?php endif; ?>

            <?php if(isset($_GET['pesan']) && $_GET['pesan'] == 'akses_ditolak'): ?>
                <div class="history-alert history-alert-error" role="alert">
                    🚫 Akses Ditolak! Hanya Admin yang dapat menghapus riwayat.
                </div>
            <?php endif; ?>

            <!-- FILTER & TOMBOL HAPUS -->
            <div class="filter-box">
                <label>Pilih Tanggal:</label>
                <input type="date" id="tanggal">
                <button class="btn-filter">Tampilkan Rute</button>

                <!-- TOMBOL INI HANYA MUNCUL JIKA ADMIN -->
                <?php if($is_admin): ?>
                    <button class="btn-filter" style="background: #ef4444;" onclick="hapusRiwayat()">Hapus Tanggal Ini</button>
                    <button class="btn-filter" style="background: #475569;" onclick="hapusSemuaRiwayat()">Bersihkan Semua</button>
                <?php endif; ?>
            </div>
            
            <div id="map-history"></div>
        </div>
    </div>

    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script>
        const map = L.map('map-history').setView([0.5435, 123.0568], 11);
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png').addTo(map);
        
        let ruteGaris = null;

        async function tampilkanRiwayat() {
            const tanggal = document.getElementById('tanggal').value;
            const busId = 1; // Sesuaikan dengan bus yang dipilih

            if (!tanggal) {
                alert("Pilih tanggal terlebih dahulu!");
                return;
            }

            try {
                const response = await fetch(`get_riwayat.php?tanggal=${tanggal}&bus_id=${busId}`);
                const koordinat = await response.json();

                if (ruteGaris) map.removeLayer(ruteGaris);

                if (koordinat.length > 0) {
                    ruteGaris = L.polyline(koordinat, {color: '#2563eb', weight: 4}).addTo(map);
                    L.marker(koordinat[0]).bindPopup('Titik Awal').addTo(map);
                    L.marker(koordinat[koordinat.length - 1]).bindPopup('Titik Akhir').addTo(map);
                    map.fitBounds(ruteGaris.getBounds());
                } else {
                    alert("Tidak ada data rute pada tanggal tersebut.");
                }
            } catch (error) {
                console.error("Gagal memuat riwayat:", error);
            }
        }

        document.querySelector('.btn-filter').addEventListener('click', tampilkanRiwayat);

        // Fungsi Hapus (Hanya dipanggil oleh Admin)
        function hapusRiwayat() {
            const tanggal = document.getElementById('tanggal').value;
            const busId = 1;
            
            if (!tanggal) {
                alert("Pilih tanggal yang ingin dihapus terlebih dahulu!");
                return;
            }

            if (confirm(`Yakin ingin menghapus riwayat bus pada tanggal ${tanggal}?`)) {
                window.location.href = `hapus_riwayat.php?tanggal=${tanggal}&bus_id=${busId}`;
            }
        }

        function hapusSemuaRiwayat() {
            if (confirm("⚠️ PERINGATAN: Ini akan menghapus SELURUH riwayat perjalanan semua bus. Lanjutkan?")) {
                window.location.href = 'hapus_riwayat.php?semua=ya';
            }
        }
    </script>
</body>
</html>