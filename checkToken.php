<?php 
	session_start();
	require_once "./dbConfig.php";
	$token = $_GET['token'];
	$query = "SELECT * FROM `beluga_rest_password` WHERE `token` = '".$token."'";
	$res = mysqli_query($con,$query);

	$email = '';
	$createdDate = '';

	while($row = mysqli_fetch_assoc($res)){
		$email = $row['email'];
		$createdDate = $row['created_at'];
	}

	// echo $email." | ".$createdDate;

	$date1 = new DateTime($createdDate);
	$temp  = date("Y-m-d H:i:s");

	$date2 = new DateTime($temp);
	$diff_mins = abs($date2->getTimestamp() - $date1->getTimestamp()) / 60;
	$diff =  (int)$diff_mins;

	if($diff <= 5){
		$_SESSION['resetEmail'] = $email;
		header("Location: "."/reset.php?token=".$token);
	}
	else {
		$query = "DELETE FROM `beluga_rest_password` WHERE `token` = '".$token."'";
		mysqli_query($con,$query);
		$_SESSION['flashSession'] = json_encode(["type" => "error", "message" => "Token is expired"]);
    	header("Location: "."/recover.php");
	}


?>