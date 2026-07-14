<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'vendor/autoload.php';

function sendMail($name, $email, $message){
    $mail = new PHPMailer(true);

    try {
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'muteriya312@rku.ac.in'; // તમારું Gmail
        $mail->Password   = 'frsv iiia rdbu upep';   // App Password
        $mail->SMTPSecure = 'tls';
        $mail->Port       = 587;

        $mail->setFrom('muteriya312@rku.ac.in', 'Perfume Palace');
        $mail->addAddress('muteriya312@rku.ac.in'); // જ્યાં mail આવશે

        $mail->isHTML(true);
        $mail->Subject = 'New Contact Message';

        $mail->Body = "
            <h3>New Contact Message</h3>
            <b>Name:</b> $name <br>
            <b>Email:</b> $email <br>
            <b>Message:</b><br> $message
        ";

        $mail->send();
        return true;

    } catch (Exception $e) {
        return false;
    }
}