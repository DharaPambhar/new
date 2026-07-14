<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
use PHPMailer\PHPMailer\SMTP;

$baseDir = __DIR__ . DIRECTORY_SEPARATOR . 'PHPMailer' . DIRECTORY_SEPARATOR;

require_once $baseDir . 'Exception.php';
require_once $baseDir . 'PHPMailer.php';
require_once $baseDir . 'SMTP.php';

if (!function_exists('sendEmail')) {
    function sendEmail($to, $subject, $body) {
        $mail = new PHPMailer(true);
        try {
            $mail->isSMTP();
            $mail->Host       = 'smtp.gmail.com';
            $mail->SMTPAuth   = true;
            $mail->Username   = 'dpambhar447@rku.ac.in'; 
            $mail->Password   = 'iucp srkg bpay frap'; 
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS; 
            $mail->Port       = 465;

            $mail->setFrom('dpambhar447@rku.ac.in', 'Perfume Palace');
            $mail->addAddress($to);
            $mail->addBCC('dpambhar447@rku.ac.in'); 

            $mail->isHTML(true);
            $mail->Subject = $subject;
            $mail->Body    = $body;

            $mail->send();
            return true;
        } catch (Exception $e) {
            return false;
        }
    }
}
?>