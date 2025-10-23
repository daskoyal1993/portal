<?php 
//ini_set('display_errors', 1);
//ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
include 'PHPMailerAutoload.php';
include 'PHPMailer/class.phpmailer.php';
include 'PHPMailer/class.smtp.php';
	$email = $_POST['email'];
	$name  = $_POST['name'];
	$phone = $_POST['phone'];
	$message = $_POST['message'];
	$from = "info@yourdomain.com";
	$to   = $from;
	$mailBody = "
		<p>
			Dear Admin ,
			<br>
			<b>$email</b> is just sent you a message.
			<br>
			Message : <b> $message</b>
			<br>
			<hr>
			</br>
			<b> Details : </b><br>
			Name : $name <br>
			Email : $email <br>
			Phone : $phone <br>
			<br>
			<br>
			Thank you
		</p>
	";
	$mail = new PHPMailer(true);
            $mail->SMTPDebug = 2; // Enable verbose debug output
            $mail->isSMTP(); // Set mailer to use SMTP
            $mail->Host = "smtp.gmail.com";
            $mail->SMTPAuth = true;
            $mail->Username = "info@yourdomain.com";
            $mail->Password = "####";
            $mail->SMTPSecure = "ssl";
            $mail->Port = 465;
            $mail->setFrom($from);
            $mail->addAddress($to);
            $mail->isHTML(true); // Set email format to HTML
            $mail->Subject = "Contact Form ";
            $mail->Body = $mailBody;
            if(!$mail->send()){
                echo "Something went wrong";
            }
            else{
                echo "Success";
            }
