<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once 'config/config.php';


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['disqualifiedAnswers'])) {
        $rawData = $_POST['disqualifiedAnswers'];
        
        // Decode JSON to PHP associative array
        $disqualifiedAnswers = json_decode($rawData, true);

        $currentuser_email = $_POST['email'];
        $createdAt = date("Y-m-d H:i:s");

        // Insert into beluga_order_info
        $query = "INSERT INTO beluga_disqualify_answers (email, disqualified_reasons, updated_at) 
        VALUES (?, ?, ?)";

        $stmt_order = $con->prepare($query);
        if (!$stmt_order) {
            echo json_encode(['status' => 'error', 'message' => 'Order info query failed: ' . $con->error]);
            exit;
        }

        $stmt_order->bind_param("sss", $currentuser_email, $rawData, $createdAt);
        if ($stmt_order->execute()) {
            // Check if a row was inserted
            if ($stmt_order->affected_rows > 0) {
                echo json_encode(['status' => 'success', 'message' => 'beluga_order_info inserted successfully']);
            } else {
                echo json_encode(['status' => 'error', 'message' => 'No rows at beluga_order_info inserted']);
            }
        } else {
            echo json_encode(['status' => 'error', 'message' => 'orderinfo Execute failed: ' . $stmt_order->error]);
        }

        $stmt_order->close();
        //echo "Disqualified answers stored successfully.";
    } else {
        //echo "No disqualified answers received.";
    }
}
?>
