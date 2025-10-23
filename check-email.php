<?php
require_once "dbConfig.php";

header("Content-Type: application/json");

if (!$con) {
    echo json_encode(["status" => "error", "message" => "Database connection failed"]);
    exit;
}

$email = isset($_POST["email"]) ? trim($_POST["email"]) : "";

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo json_encode(["status" => "error", "message" => "Invalid email"]);
    exit;
}

$query = "SELECT * FROM beluga_user_info WHERE email = ? and password is not null";
$stmt = $con->prepare($query);
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    echo json_encode(["status" => "found"]);
} else {
    echo json_encode(["status" => "not_found"]);
}

$stmt->close();
$con->close();
?>
