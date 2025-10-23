<?php
ini_set('display_errors', 1);
ini_set('log_errors', 1);
ini_set('error_log', __DIR__ . '/php_error.log');
error_reporting(E_ALL);
require_once 'config/config.php';
$uid = $_GET['uid'] ?? '';
//echo $uid;
if (!$uid) die('Missing UID');

// Database connection


$stmt = $con->prepare("SELECT full_data FROM short_urls WHERE uid = ?");
$stmt->bind_param("s", $uid);
$stmt->execute();
$stmt->store_result();

if ($stmt->num_rows > 0) {
    $stmt->bind_result($full_data);
    $stmt->fetch();

    $data = json_decode($full_data, true);
    $lang = strtolower($data['lang'] ?? 'en');
    unset($data['lang']);

    $encoded = base64_encode(json_encode($data));

    if ($lang === 'es') {
        header("Location: $baseUrl/spanish/questionaire_beluga.php?data=$encoded");
    } else {
        header("Location: $baseUrl/questionaire_beluga.php?data=$encoded");
    }
    exit;
}

echo "Invalid or expired link.";
