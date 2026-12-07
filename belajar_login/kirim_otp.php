<?php
session_start(); // Wajib paling atas
include 'koneksi.php';
require 'vendor/autoload.php'; // Memanggil Composer Autoload

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

header('Content-Type: application/json');

// ... (sisa kode kirim_otp.php di bawahnya) ...

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo json_encode(['status' => 'error', 'message' => 'Format email tidak valid']);
        exit;
    }

    // Cek apakah email sudah terdaftar
    $cek = mysqli_query($koneksi, "SELECT id FROM user WHERE email = '$email'");
    if (mysqli_num_rows($cek) > 0) {
        echo json_encode(['status' => 'error', 'message' => 'Email sudah terdaftar. Silakan login.']);
        exit;
    }

    // Buat OTP 6 digit
    $otp = sprintf("%06d", mt_rand(1, 999999));
    $expiry = date("Y-m-d H:i:s", strtotime("+5 minutes"));

    // Simpan OTP sementara ke session
    $_SESSION['otp_data'] = [
        'email' => $email,
        'code' => $otp,
        'expiry' => $expiry
    ];

    // Kirim Email
    $mail = new PHPMailer(true);
    try {
        // Di dalam blok try { ... } pada kirim_otp.php
        $mail->isSMTP();
        $mail->Host       = SMTP_HOST;      // smtp.resend.com
        $mail->SMTPAuth   = true;
        $mail->Username   = SMTP_USER;      // resend
        $mail->Password   = SMTP_PASS;      // API Key Resend Anda
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS; // Resend menggunakan TLS
        $mail->Port       = SMTP_PORT;      // 587

        // Gunakan email pengirim dari Resend (harus domain terverifikasi)
        $mail->setFrom(MAIL_FROM, MAIL_FROM_NAME); 
        $mail->addAddress($email);
// ... sisa kode (Subject, Body, send) tetap sama
        $mail->isHTML(true);
        $mail->Subject = 'Kode Verifikasi Pendaftaran';
        $mail->Body    = "Kode OTP pendaftaran Anda adalah: <h2 style='color:blue;'>$otp</h2><br>Berlaku selama 5 menit.";

        $mail->send();
        echo json_encode(['status' => 'success', 'message' => 'Kode OTP telah dikirim ke email Anda.']);
    } catch (Exception $e) {
        echo json_encode(['status' => 'error', 'message' => "Gagal mengirim email: {$mail->ErrorInfo}"]);
    }
} else {
    echo json_encode(['status' => 'error', 'message' => 'Metode request tidak valid.']);
}
?>