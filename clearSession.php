<?php 
require_once "./dbConfig.php";
session_start();
global $con;
$email = $_SESSION['userData']['email'];
include 'PHPMailerAutoload.php';
include 'PHPMailer/class.phpmailer.php';
include 'PHPMailer/class.smtp.php';
require_once "vendor/autoload.php"; //PHPMailer Object 
    $mail = new PHPMailer; //From email address and name 
    $mail->From = "info@yourdomain.com"; 
    $mail->FromName = "info@yourdomain.com"; //To address and name 
    $mail->addAddress("doctor@yourdomain.com", "Recepient Name");//Recipient name is optional
    
    $mail->isHTML(true); 
    $mail->Subject = "NEW PATIENT PROFILE SET UP"; 
    $mail->Body = "<i>Check the portal for the new patient".$email."</i>";
    $mail->AltBody = ""; 
    if(!$mail->send()) 
    {
    //echo "Mailer Error: " . $mail->ErrorInfo; 
    } 
    else { 
        //echo "Message has been sent successfully"; 
    }
    
$query =   "UPDATE `user_info` SET `shippingDetails` = '".json_encode($_SESSION['unify-v4']['customer'])."' WHERE `email`='".$email."'";
$result = mysqli_query($con,$query);
if(!$result){
	echo "SOMETHING WENT WRONG WHILE UPDATING THE USER";
}else{
	$_SESSION['isLoggedIn'] = true;
	// 	
}
		$_SESSION["email"] = $email;
        $query = "SELECT * FROM `user_info` WHERE `email` = '".$email."' limit 1";
        $result = mysqli_query($con,$query);
        $currentUserData = [
            "email" => '',
            'firstName' => '',
            'lastName'  => '',
        ];
        while($row = mysqli_fetch_assoc($result)){
            $currentUserData['email'] = $row['email'];
            $currentUserData['firstName'] = $row['firstName'];
            $currentUserData['lastName'] = $row['lastName'];
            $currentUserData['role']     = $row['role'];
            $currentUserData['id']       = $row['id'];
            $currentUserData['status']   = $row['status'];
            $currentUserData['dob']   = $row['dateOfBirth'];
            $currentUserData['uploadedId'] = $row['uploadedId'];
        }
        if(mysqli_num_rows($result) == 0){
            echo json_encode([
                "status" => "error",
                "message" => "Invalid login credentials",
            ]);
            return;
        }
        if($currentUserData['status'] == 0){
            echo json_encode([
                "status" => "error",
                "message" => "This account has been cancelled"
            ]);
            return;
        }
        $_SESSION["isLoggedIn"] = true;
        $_SESSION['currentUserData'] = $currentUserData;
        $_SESSION["flashSession"] = json_encode([
            "type" => "success",
            "message" => "You are logged in",
        ]);
        $_SESSION["apiUserName"] = "allum-dev.api";
        $_SESSION["apiPassword"] = "C!SPL20!7";
		echo header("Location:/profile.php");
?>
