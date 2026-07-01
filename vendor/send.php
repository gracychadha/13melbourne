<?php
session_start();

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

error_reporting(0);
require("db/config.php");

    $mail = new PHPMailer(true);

    //Enable SMTP debugging.

    $mail->SMTPDebug = 0;


    //Set PHPMailer to use SMTP.

    $mail->isSMTP();

    //Set SMTP host name                      

    $mail->Host = "smtp.gmail.com";

    //Set this to true if SMTP host requires authentication to send email

    $mail->SMTPAuth = true;

    //Provide username and password

    $mail->Username = "vibrantick@gmail.com";

    $mail->Password = "ejzbqwbjjoaosxqh";

    //If SMTP requires TLS encryption then set it

    $mail->SMTPSecure = "tls";

    //Set TCP port to connect to

    $mail->Port = 587;

    $mail->From = "info@quotender.com";

    $mail->FromName = "Quote Tender  ";

    $mail->addAddress($email1, "Recepient Name");

    $mail->isHTML(true);

    $activationLink = 'https://quotetender.in/login/activate.php?token=' . $activationToken;
    $mail->Subject = "User Account Activation";

    $mail->Body =  "<p> Dear Admin, <br/>" .
        "The " . " $name " . " has been requested to create the account. Click the following link to activate this account: <a href='$activationLink' style='background-color:green; color:#fff; padding:10px; text-decoration:none;'>Click Here</a> <br/><br/>
                <strong>Quote Tender</strong> <br/>
            Mobile: +91-9870443528 | Email: info@quotender.com ";



    if (!$mail->send()) {

        echo "Mailer Error: " . $mail->ErrorInfo;
    }




    if ($quuery > 0) {
        $msg =  "Thank you for registering with us! We will provide further details shortly. Please keep an eye on your email!";
    }



?>