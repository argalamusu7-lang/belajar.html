<?php
include 'koneksi.php';
header('Content-Type: application/json');

// Tangkap parameter tanggal dari URL, format: YYYY-MM-DD
$tanggal = isset($_GET['tanggal']) ? $_GET['tanggal'] : date('Y-m-d');
$bus_id = isset($_GET['bus_id']) ? (int)$_GET['bus_id'] : 1; // Default Bus ID 1

// Ambil koordinat berdasarkan tanggal dan ID bus
$query = "SELECT lat, lon FROM riwayat_bus 
          WHERE bus_id = $bus_id AND DATE(waktu) = '$tanggal' 
          ORDER BY waktu ASC";

$result = mysqli_query($koneksi, $query);
$koordinat = [];

while ($row = mysqli_fetch_assoc($result)) {
    $koordinat[] = [(float)$row['lat'], (float)$row['lon']];
}

echo json_encode($koordinat);
?>