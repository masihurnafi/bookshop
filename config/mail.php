<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require '../PHPMailer/src/Exception.php';
require '../PHPMailer/src/PHPMailer.php';
require '../PHPMailer/src/SMTP.php';

function sendVerificationEmail($email){

    $mail = new PHPMailer(true);

    try {

        // SMTP SETTINGS
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;

        // YOUR GMAIL
        $mail->Username = 'masihurrahmannafi23@gmail.com';

        // YOUR GOOGLE APP PASSWORD
        $mail->Password = 'lmsuwbwnfdmrdezn';

        $mail->SMTPSecure = 'tls';
        $mail->Port = 587;

        // FROM
        $mail->setFrom('masihurrahmannafi23@gmail.com', 'BookShop');

        // TO
        $mail->addAddress($email);

        // EMAIL CONTENT
        $mail->isHTML(true);

        $mail->Subject = 'Verify Your BookShop Account';

        $verify_link = "http://localhost/bookshop/auth/verify.php?email=$email";

        $mail->Body = "
            <h2>BookShop Email Verification</h2>

            <p>Click below to verify your account:</p>

            <a href='$verify_link'>Verify Account</a>
        ";

        $mail->send();

        return true;

    } catch (Exception $e) {

        return false;
    }
}
?>