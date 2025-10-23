<?php
$uid = $_GET['uid'] ?? '';
if (!$uid) die('Missing UID');

$con = new mysqli("localhost", "DB_user", "DB_password", "DBname");
$stmt = $con->prepare("SELECT full_data FROM short_urls WHERE uid = ?");
$stmt->bind_param("s", $uid);
$stmt->execute();
$res = $stmt->get_result();

if ($res->num_rows > 0) {
    $row = $res->fetch_assoc();
    $data = json_decode($row['full_data'], true);

    $lang = strtolower($data['lang'] ?? 'en');
    unset($data['lang']); // exclude from encoded payload

    $encoded = base64_encode(json_encode($data));

    if ($lang === 'es') {
        header("Location: /spanish/questionaire_beluga.php?data=$encoded");
    } else {
        header("Location: /questionaire_beluga.php?data=$encoded");
    }
    exit;
}

echo "Invalid or expired link.";
