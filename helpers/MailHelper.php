<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require_once __DIR__ . '/../vendor/autoload.php';

function sendOTP($toEmail, $otpCode)
{
    $mail = new PHPMailer(true);

    try {
        // Configuración SMTP Gmail
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'aldairporrasubaldo@gmail.com';
        $mail->Password   = 'gbaabdwrkpjshgvp'; // SIN ESPACIOS
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = 587;

        // Remitente y destinatario
        $mail->setFrom('aldairporrasubaldo@gmail.com', 'Sistema OTP');
        $mail->addAddress($toEmail);

        // Contenido del correo
        $mail->isHTML(true);
        $mail->Subject = 'Codigo OTP';
        $mail->Body    = "
            <div style='font-family:Arial;padding:20px'>
                <h2>Tu codigo OTP</h2>
                <h1 style='color:#10b981;'>$otpCode</h1>
                <p>Este codigo expira en 5 minutos.</p>
            </div>
        ";

        $mail->send();
        return true;

    } catch (Exception $e) {
        echo "Error enviando correo: " . $mail->ErrorInfo;
        return false;
    }
}
