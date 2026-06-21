<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'phpmailer/src/Exception.php';
require 'phpmailer/src/PHPMailer.php';
require 'phpmailer/src/SMTP.php';

header('Content-Type: application/json');

$mail = new PHPMailer(true);

try {
    // Ambil data dari form (sesuai field di index.html: name, email, phone, message)
    $name    = htmlspecialchars($_POST['name']    ?? '');
    $email   = htmlspecialchars($_POST['email']   ?? '');
    $phone   = htmlspecialchars($_POST['phone']   ?? '');
    $message = htmlspecialchars($_POST['message'] ?? '');

    // Validasi sederhana
    if (empty($name) || empty($email) || empty($message)) {
        echo json_encode(['status' => 'error', 'msg' => 'Mohon lengkapi semua field wajib.']);
        exit;
    }

    // Konfigurasi SMTP Gmail
    $mail->isSMTP();
    $mail->Host       = 'smtp.gmail.com';
    $mail->SMTPAuth   = true;
    $mail->Username   = 'henahong66@gmail.com';   // ← ganti dengan Gmail kamu
    $mail->Password   = 'cyrorhnvcemqgooq';   // ← App Password 16 digit
    $mail->SMTPSecure = 'tls';
    $mail->Port       = 587;

    // Pengirim & penerima
    $mail->setFrom('henahong66@gmail.com', $name); // pakai email sendiri sebagai From (Gmail tidak izinkan From sembarang)
    $mail->addReplyTo($email, $name);              // supaya saat dibalas, balasannya ke email pengisi form
    $mail->addAddress('henahong66@gmail.com');       // ← email tujuan (pemilik website)

    // Isi email
    $mail->Subject = "Pesan dari $name via Website";
    $mail->Body    = "Nama: $name\nEmail: $email\nTelepon: $phone\n\nPesan:\n$message";

    $mail->send();
    echo json_encode(['status' => 'success', 'msg' => 'Pesan berhasil dikirim! Terima kasih.']);

} catch (Exception $e) {
    echo json_encode(['status' => 'error', 'msg' => 'Gagal mengirim: ' . $mail->ErrorInfo]);
}
