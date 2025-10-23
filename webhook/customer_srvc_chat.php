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
    ]);
    exit; // Terminate the script if API key is invalid
 } 


// Read JSON data from POST request
$data = json_decode(file_get_contents('php://input'), true);

// Check if data is received properly
if (isset($data['masterId'], $data['event'], $data['content'])) {
    // Extract data
    $masterId = $conn->real_escape_string($data['masterId']);
    $event = $conn->real_escape_string($data['event']);
    $content = $conn->real_escape_string($data['content']);

    // Create a filename based on the masterId
    $filePath = 'chatdata/' . $masterId . '_cschat.txt';

    // Store content in a file
    if (file_put_contents($filePath, $content)) {
        // Update the database with new content
        $query = "INSERT INTO beluga_doctor_chat_data (masterId, event, content)
                  VALUES ('$masterId', '$event', '$content')";

        if ($conn->query($query) === TRUE) {
            // Respond with success
            echo json_encode(["status" => "success", "message" => "Data received and stored successfully."]);
        } else {
            // Respond with database error
            echo json_encode(["status" => "error", "message" => "Error updating database: " . $conn->error]);
        }
    } else {
        // Respond with file write error
        echo json_encode(["status" => "error", "message" => "Error writing content to file."]);
    }
} else {
    // Respond with missing data error
    echo json_encode(["status" => "error", "message" => "Missing required data in the request."]);
}

// Close the database connection
$conn->close();
?>
