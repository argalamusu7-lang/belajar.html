<?php
include 'koneksi.php';
header('Content-Type: application/json');

$query = "SELECT * FROM bus";
$result = mysqli_query($koneksi, $query);

$buses = [];
$current_time = time();

while ($row = mysqli_fetch_assoc($result)) {
    // Cek apakah bus aktif (punya lat/lon) DAN terakhir update kurang dari 120 detik (2 menit)
    $last_update_time = strtotime($row['last_update']);
    $selisih_detik = $current_time - $last_update_time;
    
    // Jika selisih waktu lebih dari 2 menit, anggap offline (kosongkan lat/lon)
    if ($selisih_detik > 120 || empty($row['lat']) || empty($row['lon'])) {
        $row['lat'] = null;
        $row['lon'] = null;
        $row['status'] = 'offline';
    } else {
        $row['status'] = 'online';
    }
    
    $buses[] = $row;
}

echo json_encode($buses);
?>