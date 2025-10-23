<?php 

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);


include 'PHPMailerAutoload.php';
include 'PHPMailer/class.phpmailer.php';
include 'PHPMailer/class.smtp.php';

require_once "vendor/autoload.php"; //PHPMailer Object 
    $mail = new PHPMailer; //From email address and name 
    $mail->From = "info@yourdomain.com"; 
    $mail->FromName = "info@yourdomain.com"; //To address and name 
    $mail->addAddress("email.com", "Recepient Name");//Recipient name is optional
    //$mail->addAddress("recepient1@example.com"); //Address to which recipient will reply 
    //$mail->addReplyTo("reply@yourdomain.com", "Reply"); //CC and BCC 
    //$mail->addCC("cc@example.com"); 
    //$mail->addBCC("bcc@example.com"); //Send HTML or Plain Text email 
    $mail->isHTML(true); 
    $mail->Subject = "NEW PATIENT PROFILE SET UP"; 
    $mail->Body = "<i>Check the portal for the new patient</i>";
    $mail->AltBody = ""; 
    if(!$mail->send()) 
    {
    //echo "Mailer Error: " . $mail->ErrorInfo; 
    } 
    else { 
        //echo "Message has been sent successfully"; 
    }
    if(!$mail->send()) 
    { 
    //echo "Mailer Error: " . $mail->ErrorInfo; 
    } 
    else 
    { 
    //echo "Message has been sent successfully"; 
    }