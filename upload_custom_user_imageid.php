<?php
ini_set("display_errors", 1);
ini_set("display_startup_errors", 1);
error_reporting(E_ALL);

require_once "dbConfig.php";
global $con;

$email = $_POST['email'] ?? null;

if (!$email) {
    echo "Email is required.";
    exit;
}


function uploadFile($fileKey, $uploadDir = 'uploads/') {
    if (!empty($_FILES[$fileKey]['name'])) {
        $filename = basename($_FILES[$fileKey]['name']);
        $timestamp = date("Y-m-d_His"); // readable timestamp
        $targetFile = $uploadDir . $timestamp . "_" . $filename;

        if (!file_exists($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }

        if (move_uploaded_file($_FILES[$fileKey]['tmp_name'], $targetFile)) {
            return $targetFile;
        }
    }
    return null;
}

$identityPath = uploadFile('identity_verification');
$fullBodyPath = uploadFile('full_body_image');
$prescription = uploadFile('prescription');
$reuploadprescription = uploadFile('reuploadprescription');

$fields = [];
$types = '';
$params = [];

if ($prescription) {
    $fields[] = "prescriptionImage = ?";
    $types .= "s";
    $params[] = $prescription;
}
if ($identityPath) {
    $fields[] = "identityVerificationImage = ?";
    $types .= "s";
    $params[] = $identityPath;
}
if ($fullBodyPath) {
    $fields[] = "fullBodyImage = ?";
    $types .= "s";
    $params[] = $fullBodyPath;
}
if ($reuploadprescription) {
    $fields[] = "represcriptionImage = ?";
    $types .= "s";
    $params[] = $reuploadprescription;
}

if ($email && !empty($fields)) {
    $query = "UPDATE beluga_user_info SET " . implode(", ", $fields) . " WHERE email = ?";
    $types .= "s";
    $params[] = $email;

    $stmt = $con->prepare($query);
    if (!$stmt) {
        die("Prepare failed: " . $con->error);
    }

    $stmt->bind_param($types, ...$params);

    if ($stmt->execute()) {
        echo "Updated successfully.";
    } else {
        echo "Execute failed: " . $stmt->error;
    }

    $stmt->close();
} else {
    echo "Missing email or no valid fields to update.";
}