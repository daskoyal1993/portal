<?php 
require_once "./dbConfig.php";
global $con;
session_start();

$data = mysqli_real_escape_string($con,$_POST['questionaires']);
$query =   "UPDATE `user_info` SET `questionaire` = '".$data."' WHERE `email` = '".$_SESSION['userData']['email']."'";
$res = mysqli_query($con,$query);
if($res){
	echo json_encode(['status'=>"updated"]);
}else{
	$error = mysqli_error($con);
	echo json_encode(['status'=>"pending","error" => $error]);
}

