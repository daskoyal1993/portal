<?php
header('Content-Type: application/json'); // 👈 VERY IMPORTANT

if (isset($_POST['image'])) {
    $data = $_POST['image'];

    if (preg_match('/^data:image\/(\w+);base64,/', $data, $type)) {
        $data = substr($data, strpos($data, ',') + 1);
        $type = strtolower($type[1]); // jpg, png, gif, etc.

        if (!in_array($type, ['jpg', 'jpeg', 'png', 'gif'])) {
            echo json_encode(['status' => 'error', 'message' => 'Invalid image type']);
            exit;
        }

        $data = base64_decode($data);

        if ($data === false) {
            echo json_encode(['status' => 'error', 'message' => 'Base64 decode failed']);
            exit;
        }
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Invalid base64 format']);
        exit;
    }

    // Make sure 'uploads' directory exists and is writable
    $filename = 'uploads/' . uniqid() . '.' . $type;

    if (file_put_contents($filename, $data)) {
        echo json_encode(['status' => 'success', 'url' => $filename]);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Failed to save file']);
    }
} else {
    echo json_encode(['status' => 'error', 'message' => 'No image data received']);
}
