<?php
session_start();
require 'config.php';
require 'vendor/autoload.php'; // Memanggil library Google yang baru diinstal

$client = new Google\Client();
$client->setClientId(GOOGLE_CLIENT_ID);
$client->setClientSecret(GOOGLE_CLIENT_SECRET);
$client->setRedirectUri('http://localhost/belajar_login/google_callback.php');
$client->addScope('email');
$client->addScope('profile');

// Buat URL otorisasi Google dan arahkan pengguna ke sana
$authUrl = $client->createAuthUrl();
header('Location: ' . filter_var($authUrl, FILTER_SANITIZE_URL));
exit;
?>
