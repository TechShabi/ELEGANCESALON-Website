<?php
// EmailJS configured for demo
// Keys removed for security

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require_once __DIR__ . '/../vendor/autoload.php';

function sendEmail($to, $subject, $htmlMessage)
{
    $mail = new PHPMailer(true);

    try {
        // SMTP config
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = "YOUR_PUBLIC_EMAIL";   // 👈 apna gmail
        $mail->Password   = "YOUR_PUBLIC_KEY";   // 👈 Gmail App Password
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = 587;

        // Email details
        $mail->setFrom('YOUR_PUBLIC_EMAIL', 'Elegance Salon');   // 👈 apna gmail
        $mail->addAddress($to);

        $mail->isHTML(true); // plain text
        $mail->Subject = $subject;
        $mail->Body    = $htmlMessage;

        $mail->send();
        return true;

    } catch (Exception $e) {
        return false;
    }
}
