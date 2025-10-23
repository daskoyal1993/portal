<?php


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
    if (empty($base64String)) {
        return null; // No image provided
    }
    // Ensure the upload directory exists
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }
    // Extract Base64 data (remove `data:image/png;base64,` or similar)
    if (preg_match('/^data:image\/(\w+);base64,/', $base64String, $matches)) {
        //$imageType = $matches[1]; // jpg, png, gif, etc.
        $imageType = 'jpeg'; // Convert all images to JPEG
        $base64String = substr($base64String, strpos($base64String, ',') + 1);
        $base64String = base64_decode($base64String);
        if ($base64String === false) {
            return null; // Decoding failed
        }
        // Generate unique filename
        $fileName = $prefix . "_" . uniqid() . "." . $imageType;
        $filePath = $uploadDir . $fileName;
        // Save the image file
        if (file_put_contents($filePath, $base64String)) {
            return $filePath; // Return the file path to store in the database
        }
    }
    return null; // Invalid image data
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
