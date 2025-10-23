<?php
// Set headers to allow access
header("Content-Type: application/json");
require_once 'config/config.php';
// Define your API key
$validApiKey = '####';
// Function to get API key from the request header
function getApiKey() {
    // Check the Authorization header
    $headers = apache_request_headers();
   // error_log(json_encode($headers));
    if (isset($headers['Authorization'])) {
        return $headers['Authorization'];
    } else {
        return null;
    }
}
// Enforce HTTPS: Redirect to HTTPS if the request is over HTTP
if (empty($_SERVER['HTTPS']) || $_SERVER['HTTPS'] === "off") {
    // Redirect to HTTPS
    $url = "https://" . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
    header("Location: $url", true, 301); // Permanent redirect (301)
    exit;
}
// Check if API key is valid
$apiKey = getApiKey();
// Check if API key is valid
if ($apiKey !== $validApiKey) {
    // If the API key is not valid, return an error
    echo json_encode([
        "status" => "error",
        "message" => "Unauthorized access. Invalid API key.",
        //"receivedHeaders" => apache_request_headers(),
        //"receivedApiKey" => $apiKey
    ]);
    exit; // Terminate the script if API key is invalid
 } 

// Read JSON data from POST request
$data = json_decode(file_get_contents('php://input'), true);
// Check if the data is valid
if (json_last_error() !== JSON_ERROR_NONE) {
    echo json_encode(['error' => 'Invalid JSON']);
    exit;
}
// Check if necessary fields are present
if (!isset($data['masterId'], $data['event'], $data['docName'], $data['medsPrescribed'])) {
    echo json_encode(['error' => 'Missing required fields']);
    exit;
}
// Prepare main prescription data
$masterId = $conn->real_escape_string($data['masterId']);
$event = $conn->real_escape_string($data['event']);
$docName = $conn->real_escape_string($data['docName']);
// Store the data in a file
$filePath = 'prescriptiondata/' . $masterId . '_prescription_data.json';
//$filePath = 'webhook_data_' . $masterId . '.json';
file_put_contents($filePath, $input); // Save the raw data to a file
// Prepare and insert the main prescription data into the `prescriptions` table
$sql = "UPDATE beluga_user_info SET prescription_event = '$event', docName = '$docName', updated_at = CURRENT_TIMESTAMP WHERE masterId = '$masterId'";
if ($conn->query($sql) !== TRUE) {
    echo json_encode(['error' => 'Error inserting prescription: ' . $conn->error]);
    exit;
}
// Prepare and insert the medsPrescribed data into the `prescribed_meds` table
$medsPrescribed = $data['medsPrescribed'];
foreach ($medsPrescribed as $med) {
    // Escape the medication data
    $medName = $conn->real_escape_string($med['name']);
    $strength = $conn->real_escape_string($med['strength']);
    $refills = $conn->real_escape_string($med['refills']);
    $quantity = $conn->real_escape_string($med['quantity']);
    $medId = $conn->real_escape_string($med['medId']);
    $rxId = $conn->real_escape_string($med['rxId'] ?? 'N/A');  // Default to 'N/A' if rxId is missing
    // Insert medication data into the prescribed_meds table
    $medSql = "INSERT INTO beluga_prescribed_meds (masterId, medName, strength, refills, quantity, medId, rxId)
               VALUES ('$masterId', '$medName', '$strength', '$refills', '$quantity', '$medId', '$rxId')";
    if ($conn->query($medSql) !== TRUE) {
        echo json_encode(['error' => 'Error inserting medication: ' . $conn->error]);
        exit;
    }
}
// Success response
echo json_encode(['success' => 'Data processed successfully']);
// Close the connection
$conn->close();
?>
