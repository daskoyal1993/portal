<?php

// Allow only specific origins
$allowed_origins = [
    "https://www.yourdomain.com",
   
];
// Check if the request's origin is in the allowed list
if (isset($_SERVER['HTTP_ORIGIN']) && in_array($_SERVER['HTTP_ORIGIN'], $allowed_origins)) {
    header("Access-Control-Allow-Origin: " . $_SERVER['HTTP_ORIGIN']);
    header("Access-Control-Allow-Methods: POST, GET, OPTIONS");
    header("Access-Control-Allow-Headers: Content-Type, Authorization");
    header("Access-Control-Allow-Credentials: true"); // Include this if using cookies or sessions
}
// Handle preflight (OPTIONS) requests early
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

error_reporting(E_ALL);
ini_set('display_errors', 1);

function saveBase64Image($base64String, $uploadDir, $prefix) {
    // 1. Check empty data
    if (empty($base64String)) {
        file_put_contents(__DIR__ . "/debug_upload_log.txt", "EMPTY BASE64\n", FILE_APPEND);
        return null;
    }

    // 2. Ensure upload folder exists
    if (!is_dir($uploadDir)) {
        if (!mkdir($uploadDir, 0777, true)) {
            return null;
        }
    }

    // 3. Validate base64 format
    if (!preg_match('/^data:image\/[a-zA-Z0-9+]+;base64,/', $base64String)) {
        return null;
    } else {
    }

    // 4. Remove prefix + decode
    $cleanBase64 = preg_replace('/^data:image\/[a-zA-Z0-9+]+;base64,/', '', $base64String);
    $decodedData = base64_decode($cleanBase64);

    if ($decodedData === false) {
        return null;
    } else {
    }

    // 5. Set filename
    $fileName = $prefix . "_" . uniqid() . ".jpeg";
    $filePath = $uploadDir . $fileName;

    // 6. Try to write file
    if (!file_put_contents($filePath, $decodedData)) {
        return null;
    } else {
        return $filePath;
    }
}



if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['image'])) {
    $imageData = $_POST['image'];
    $uploadDir = __DIR__ . "/uploads/";

    $identityVerificationPath = saveBase64Image($imageData, $uploadDir, "identityVerification");


$relativeIdentityVerificationPath = $identityVerificationPath ? "uploads/" . basename($identityVerificationPath) : null;


    if ($identityVerificationPath) {
        echo json_encode([
            "status" => "success",
            "url" => $relativeIdentityVerificationPath
        ]);
    } else {
        echo json_encode(["status" => "error", "message" => "Upload failed"]);
    }
} else {
    echo json_encode(["status" => "error", "message" => "No image provided"]);
}
?>
