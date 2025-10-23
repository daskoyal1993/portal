<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);
ini_set('log_errors', 1);
ini_set('error_log', __DIR__ . '/php-error.log');
session_start();

include_once('database.php');

$data = [
    "email" => filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL),
    // "firstName" => "Dr. " . filter_input(INPUT_POST, 'fName', FILTER_SANITIZE_STRING),
    "firstName" => filter_input(INPUT_POST, 'fName', FILTER_SANITIZE_STRING),
    "lastName" => filter_input(INPUT_POST, 'lName', FILTER_SANITIZE_STRING),
    "password" => $_POST['password'] ?? '',
    "phone" => filter_input(INPUT_POST, 'phone', FILTER_SANITIZE_STRING),
    "userStatus" => "Active",
    "isAdmin" => "Yes",
    //"userName" => "Dr. " . ($_POST['fName'] ?? '') . " " . ($_POST['lName'] ?? ''),
    "dob" => filter_input(INPUT_POST, 'dob', FILTER_SANITIZE_STRING),
   // "states" => filter_var($_POST['states'] ?? '', FILTER_SANITIZE_STRING),
    "credntls" => filter_var($_POST['cred'] ?? '', FILTER_SANITIZE_STRING)
];


if (!$conn) {
    echo json_encode(["status" => "error", "message" => "Database connection error"]);
    exit;
}



// Check if the email exists and retrieve password
//$query = "SELECT password FROM `beluga_user_info` WHERE `email` = ?";
$query = "SELECT * FROM `beluga_user_info` WHERE `email` = ? LIMIT 1";
$stmt = $conn->prepare($query);
$stmt->bind_param("s", $data['email']);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();



// if ($stmt->num_rows > 0) {
if ($user) {
    // if (!empty($existingPassword)) {
     if (!empty($user['password'])) {
        // If password is already set, exit
        echo json_encode(["status" => "error", "message" => "User already exists with a password."]);
        exit;
    }

    else {

    // If password is NULL, update the password
        $hashedPassword = password_hash($data['password'], PASSWORD_DEFAULT);


 $updateQuery = "UPDATE `beluga_user_info` SET `password` = ?, `dob` = ?, `phone` = ?  WHERE `email` = ?";
        $updateStmt = $conn->prepare($updateQuery);
        $updateStmt->bind_param("ssss", $hashedPassword, $data['dob'], $data['phone'],  $data['email']);

    if ($updateStmt->execute()) {
            echo json_encode(["status" => "success", "message" => "Password updated successfully"]);
        } else {
            echo json_encode(["status" => "error", "message" => "Failed to update password"]);
        }
     $updateStmt->close();
    }

    } else {
            // Email does not exist, insert new user
$hashedPassword = password_hash($data['password'], PASSWORD_DEFAULT);

 // Insert admin or customersupport with limited fields
        $insertQuery = "INSERT INTO beluga_user_info (firstName, lastName, password, email, role, status, dob)
                        VALUES (?, ?, ?, ?, ?, '1', ?)";
        $insertStmt = $conn->prepare($insertQuery);
        $insertStmt->bind_param(
            "ssssss",
            $data['firstName'],
            $data['lastName'],
            $hashedPassword,
            $data['email'],
            $data['credntls'],
            $data['dob']
        );

if ($insertStmt->execute()) {
     // Fetch the inserted user details
        $newUserId = $insertStmt->insert_id;


$_SESSION['userData'] = [

    "id" => $newUserId,
    "email" => $data['email'],
    "firstName" => $data['firstName'],
    "lastName" => $data['lastName'],
    "phone" => $data['phone'],
    "userStatus" => $data['userStatus'],
    "isAdmin" => $data['isAdmin'],
   // "userName" => $data['userName'],
    "dob" => $data['dob'],
    //"states" => $data['states'],
    "credntls" => $data['credntls']

];

        echo json_encode(["status" => "success", "message" => "User inserted successfully",     "userData" => $_SESSION['userData']]);
     //die;
    } else {
        echo json_encode(["status" => "error", "message" => "Failed to insert user"]);
    }
 $insertStmt->close();
}



?>

