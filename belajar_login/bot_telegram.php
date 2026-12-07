<?php
// 1. PASTIKAN INI MENGGUNAKAN koneksi.php
include 'koneksi.php'; 

    $token = TELEGRAM_TOKEN;
$api_url = "https://api.telegram.org/bot" . $token . "/";

$content = file_get_contents("php://input");
$update = json_decode($content, true);
if (!$update) { exit; }

$chat_id = $update['message']['chat']['id'] ?? null;
$text = $update['message']['text'] ?? null;
$location = $update['message']['location'] ?? null;

// ==========================================
// 1. JIKA MENGIRIM PESAN TEKS
// ==========================================
if ($text) {
    if ($text == '/start') {
        $pesan = "Halo! Sistem siap.\n\n1. MENDAFTARKAN BUS: `Daftar [Nama Bus]`\n2. MEMILIH BUS: Ketik nama busnya saja\n3. MENGHAPUS BUS: `Hapus [Nama Bus]`";
        file_get_contents($api_url . "sendMessage?chat_id=" . $chat_id . "&text=" . urlencode($pesan));
    } 
    
    // Fitur Daftarkan Bus Baru
    elseif (stripos($text, 'Daftar ') === 0) {
        $nama_bus = trim(str_ireplace('Daftar', '', $text));
        
        if (!empty($nama_bus)) {
            $cek = mysqli_query($koneksi, "SELECT id FROM bus WHERE nama_bus = '$nama_bus'");
            if (mysqli_num_rows($cek) > 0) {
                $balasan = "⚠️ Bus *$nama_bus* sudah ada di database.";
            } else {
                mysqli_query($koneksi, "INSERT INTO bus (nama_bus) VALUES ('$nama_bus')");
                $balasan = "✅ Bus *$nama_bus* berhasil didaftarkan ke sistem!";
            }
        } else {
            $balasan = "⚠️ Format salah. Ketik: `Daftar Nama Bus`";
        }
        file_get_contents($api_url . "sendMessage?chat_id=" . $chat_id . "&text=" . urlencode($balasan));
    }

    // Fitur Hapus Bus (BARU)
    elseif (stripos($text, 'Hapus ') === 0) {
        $nama_bus = trim(str_ireplace('Hapus', '', $text));
        
        if (!empty($nama_bus)) {
            $cek = mysqli_query($koneksi, "SELECT id FROM bus WHERE nama_bus = '$nama_bus'");
            if (mysqli_num_rows($cek) > 0) {
                mysqli_query($koneksi, "DELETE FROM bus WHERE nama_bus = '$nama_bus'");
                $balasan = "🗑️ Bus *$nama_bus* berhasil dihapus dari sistem.";
            } else {
                $balasan = "⚠️ Bus *$nama_bus* tidak ditemukan.";
            }
        } else {
            $balasan = "⚠️ Format salah. Ketik: `Hapus Nama Bus`";
        }
        file_get_contents($api_url . "sendMessage?chat_id=" . $chat_id . "&text=" . urlencode($balasan));
    }
    
    // Fitur Memilih Bus
    else {
        $nama_bus = mysqli_real_escape_string($koneksi, $text);
        $cek = mysqli_query($koneksi, "SELECT id FROM bus WHERE nama_bus = '$nama_bus' LIMIT 1");
        
        if (mysqli_num_rows($cek) > 0) {
            $row = mysqli_fetch_assoc($cek);
            $id_bus = $row['id'];
            
            mysqli_query($koneksi, "UPDATE bus SET telegram_chat_id='$chat_id' WHERE id=$id_bus");
            
            $keyboard = ['keyboard' => [[['text' => '📍 Kirim Lokasi Bus', 'request_location' => true]]], 'resize_keyboard' => true];
            $replyMarkup = json_encode($keyboard);
            
            $pesan = "✅ Anda sekarang terhubung dengan *$nama_bus*.\nSilakan tekan tombol di bawah untuk mengirim lokasi.";
            file_get_contents($api_url . "sendMessage?chat_id=" . $chat_id . "&text=" . urlencode($pesan) . "&reply_markup=" . urlencode($replyMarkup));
        } else {
            $pesan = "❌ Bus tidak ditemukan. Pastikan Anda sudah mendaftarkannya dengan format `Daftar Nama Bus`.";
            file_get_contents($api_url . "sendMessage?chat_id=" . $chat_id . "&text=" . urlencode($pesan));
        }
    }
}
// 2. JIKA MENGIRIM LOKASI
// ==========================================
if ($location) {
    $lat = $location['latitude'];
    $lon = $location['longitude'];
    
    $cek = mysqli_query($koneksi, "SELECT id, nama_bus FROM bus WHERE telegram_chat_id='$chat_id' LIMIT 1");
    
    if (mysqli_num_rows($cek) > 0) {
        $row = mysqli_fetch_assoc($cek);
        $id_bus = $row['id'];
        $nama_bus = $row['nama_bus'];
        
        // 1. Update posisi terakhir di tabel bus (yang tampil di live map)
        mysqli_query($koneksi, "UPDATE bus SET lat='$lat', lon='$lon', last_update=NOW() WHERE id=$id_bus");
        
        // 2. SIMPAN KE TABEL RIWAYAT (Agar terekam di halaman riwayat)
        mysqli_query($koneksi, "INSERT INTO riwayat_bus (bus_id, lat, lon) VALUES ($id_bus, '$lat', '$lon')");
        
        $balasan = "✅ Lokasi *$nama_bus* diterima dan dicatat ke riwayat!";
    } else {
        $balasan = "⚠️ Anda belum memilih bus. Ketik nama bus Anda terlebih dahulu.";
    }
    file_get_contents($api_url . "sendMessage?chat_id=" . $chat_id . "&text=" . urlencode($balasan));
}
