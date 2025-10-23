<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
ini_set('log_errors', 1);
ini_set('error_log', __DIR__ . '/php-error.log');
session_start();

include_once('database.php'); // This file should define $server, $user, $pass, $db

header('Content-Type: application/json');

// ✅ Connect using MySQLi
//$conn = mysqli_connect($server, $user, $pass, $db);

if (!$conn) {
    http_response_code(500);
    echo json_encode(["status" => "error", "message" => "Database connection failed"]);
    exit;
}

// ✅ Get POST data
$email = $_POST['email'] ?? '';
$disqualified_reasons = $_POST['disqualified_reasons'] ?? '';

// ✅ Validate required fields
if (empty($email) || empty($disqualified_reasons)) {
    echo json_encode(["status" => "error", "message" => "Missing required fields"]);
    exit;
}

// ✅ Optional: Validate JSON
if (json_decode($disqualified_reasons) === null && json_last_error() !== JSON_ERROR_NONE) {
    echo json_encode(["status" => "error", "message" => "Invalid JSON in disqualified_reasons"]);
    exit;
}

// ✅ Escape inputs
$email_safe = mysqli_real_escape_string($conn, $email);
$reasons_safe = mysqli_real_escape_string($conn, $disqualified_reasons);

// ✅ Ensure UNIQUE constraint on email exists in the table
// ALTER TABLE beluga_disqualify_answers ADD UNIQUE (email);

// ✅ Run INSERT or UPDATE
$sql = "
    INSERT INTO beluga_disqualify_answers (email, disqualified_reasons)
    VALUES ('$email_safe', '$reasons_safe')
    ON DUPLICATE KEY UPDATE
        disqualified_reasons = VALUES(disqualified_reasons),
        updated_at = CURRENT_TIMESTAMP
";

if (mysqli_query($conn, $sql)) {
    echo json_encode([
        "status" => "disqualified",
        "action" => (mysqli_insert_id($conn) > 0) ? "inserted" : "updated"
    ]);
} else {
    http_response_code(500);
    echo json_encode([
        "status" => "error",
        "message" => "Query failed: " . mysqli_error($conn)
    ]);
}

mysqli_close($conn);
