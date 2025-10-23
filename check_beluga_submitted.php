<?php
require_once 'dbConfig.php'; // include your DB connection file

header('Content-Type: application/json');

$email = $_POST['email'] ?? '';

if (!$email) {
    echo json_encode(['status' => 'error', 'message' => 'Missing email']);
    exit;
}

$query = "SELECT beluga_submitted FROM beluga_user_info WHERE email = ?";
$stmt = $con->prepare($query);
$stmt->bind_param('s', $email);
$stmt->execute();
$result = $stmt->get_result();
$data = $result->fetch_assoc();

if ($data && $data['beluga_submitted'] == 1) {
    echo json_encode(['status' => 'submitted']);
} else {
    echo json_encode(['status' => 'not_submitted']);
}
