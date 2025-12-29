<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';

function sendEmail($to, $subject, $body) {
    $mail = new PHPMailer(true);
    try {
        // Nastavitve SMTP
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;
        $mail->Username = 'tvoj.email@gmail.com'; // tvoj email
        $mail->Password = 'tvoje_geslo'; // geslo ali App Password
        $mail->SMTPSecure = 'tls';
        $mail->Port = 587;

        // Prejemnik
        $mail->setFrom('tvoj.email@gmail.com', 'Moja aplikacija');
        $mail->addAddress($to);

        // Vsebina
        $mail->isHTML(true);
        $mail->Subject = $subject;
        $mail->Body    = $body;

        $mail->send();
        return true;
    } catch (Exception $e) {
        return false;
    }
}
?>
