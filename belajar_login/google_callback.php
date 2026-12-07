<?php
session_start();
require 'vendor/autoload.php';
include 'koneksi.php';

$client = new Google\Client();
$client->setClientId(GOOGLE_CLIENT_ID);
$client->setClientSecret(GOOGLE_CLIENT_SECRET);
$client->setRedirectUri('http://localhost/belajar_login/google_callback.php');

if (isset($_GET['code'])) {
    // Tukar kode dari Google dengan Token Akses
    $token = $client->fetchAccessTokenWithAuthCode($_GET['code']);
    
    if (isset($token['error'])) {
        $_SESSION['login_error'] = 'Gagal mendapatkan token dari Google.';
        header('Location: login.php');
        exit;
    }

    $client->setAccessToken($token);

    // Ambil info user (Nama, Email, ID Google)
    $google_oauth = new Google\Service\Oauth2($client);
    $google_account_info = $google_oauth->userinfo->get();
    
    $google_id = $google_account_info->id; 
    $email = $google_account_info->email;
    $nama = $google_account_info->name;

    // Cek apakah user sudah pernah daftar
    $stmt = mysqli_prepare($koneksi, "SELECT * FROM user WHERE google_id = ? OR email = ? LIMIT 1");
    mysqli_stmt_bind_param($stmt, 'ss', $google_id, $email);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if ($data = mysqli_fetch_assoc($result)) {
        // Jika user SUDAH TERDAFTAR, arahkan ke login
        $_SESSION['register_success'] = 'Email Anda sudah terdaftar. Silakan login.';
    } else {
        // Jika user BELUM TERDAFTAR, daftarkan otomatis ke database
        $role = 'sopir'; 
        $stmt_insert = mysqli_prepare($koneksi, "INSERT INTO user (nama, email, google_id, role) VALUES (?, ?, ?, ?)");
        mysqli_stmt_bind_param($stmt_insert, 'ssss', $nama, $email, $google_id, $role);
        mysqli_stmt_execute($stmt_insert);
        
        // Beri pesan sukses untuk login
        $_SESSION['register_success'] = 'Pendaftaran dengan Google berhasil! Silakan login.';
    }

    // Arahkan ke halaman Login
    header('Location: login.php');
    exit;
} else {
    // Jika gagal atau user membatalkan
    $_SESSION['login_error'] = 'Pendaftaran Google dibatalkan atau gagal.';
    header('Location: login.php');
    exit;
}
?>
