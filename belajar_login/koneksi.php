<?php
// Panggil file konfigurasi
require_once 'config.php';

// Mengaktifkan mode exception agar error mudah dilacak
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {
    // Membuat koneksi ke database
    $koneksi = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    
    // Set charset ke utf8mb4 agar mendukung emoji (seperti 🚌)
    $koneksi->set_charset("utf8mb4");
    
} catch (mysqli_sql_exception $e) {
    // Jika koneksi gagal, tampilkan pesan error yang rapi
    die("
    <div style='font-family:sans-serif; text-align:center; margin-top:50px;'>
        <h2 style='color:red;'>Koneksi Database Gagal!</h2>
        <p>Pastikan MySQL di XAMPP sudah berjalan (warna hijau).</p>
        <p>Pesan Error: " . $e->getMessage() . "</p>
    </div>
    ");
}
?>