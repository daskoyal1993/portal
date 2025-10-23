<?php
require_once 'config/config.php';


$email = $_POST['email'] ?? '';

if ($email) {
    $stmt = $con->prepare("SELECT offertype FROM beluga_user_info WHERE email = ? ORDER BY id DESC LIMIT 1");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
    echo json_encode(["offertype" => $row['offertype'] ?? null]);
} else {
    echo json_encode(["error" => "Email missing"]);
}
?>
