<?php
session_start();
include 'koneksi.php';

// ==========================================
// 1. PROTEKSI: HANYA ADMIN YANG BOLEH MASUK
// ==========================================
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    // Jika bukan admin, tendang kembali ke halaman riwayat
    header('Location: riwayat_perjalanan.php?pesan=akses_ditolak');
    exit;
}

// ==========================================
// 2. PROSES HAPUS
// ==========================================
if (isset($_GET['tanggal']) && isset($_GET['bus_id'])) {
    $tanggal = $_GET['tanggal'];
    $bus_id = (int)$_GET['bus_id'];

    // Hapus data berdasarkan bus dan tanggal
    $query = "DELETE FROM riwayat_bus WHERE bus_id = $bus_id AND DATE(waktu) = '$tanggal'";
    
    if (mysqli_query($koneksi, $query)) {
        header("Location: riwayat_perjalanan.php?pesan=terhapus");
        exit;
    } else {
        die("Gagal menghapus riwayat: " . mysqli_error($koneksi));
    }
} 
// Hapus Semua Riwayat
elseif (isset($_GET['semua']) && $_GET['semua'] == 'ya') {
    mysqli_query($koneksi, "TRUNCATE TABLE riwayat_bus");
    header("Location: riwayat_perjalanan.php?pesan=semua_terhapus");
    exit;
} 
else {
    header("Location: riwayat_perjalanan.php");
    exit;
}
?>