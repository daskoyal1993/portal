<?php
// Enable error reporting (for debugging; disable in production)
ini_set('display_errors', 1);
error_reporting(E_ALL);



require_once "dbConfig.php";// your DB connection



// Sanitize and validate inputs
$id    = isset($_POST['id']) ? (int) $_POST['id'] : 0;
$field = isset($_POST['field']) ? $_POST['field'] : '';
$value = isset($_POST['value']) ? trim($_POST['value']) : '';



//$allowedFields = ['firstName', 'lastName', 'email', 'name']; // whitelist



$allowedFields = ['firstName', 'lastName', 'email', 'name', 'states'];




if (in_array($field, $allowedFields)) {

    if ($field === 'name') {

        // Optional: Handle full name updates by splitting

       // Expect value to be: "First Last"
    $nameParts = explode(' ', $value, 2);
    $firstName = trim($nameParts[0]);
    $lastName = isset($nameParts[1]) ? trim($nameParts[1]) : '';




    $query = "UPDATE beluga_user_info SET firstName = ?, lastName = ? WHERE id = ?";
    $stmt1 = $con->prepare($query);
    $stmt1->bind_param("ssi", $firstName, $lastName, $id);

       // $stmt1->execute();
       if (!$stmt1->execute()) {
    echo json_encode(['status' => 'error', 'message' => 'User info update failed: ' . $stmt1->error]);
    $stmt1->close();
    exit;
}

if ($stmt1->affected_rows === 0) {
    echo json_encode(['status' => 'error', 'message' => 'No rows were updated in beluga_user_info. Possibly same value or invalid ID.']);
    $stmt1->close();
    exit;
}



$stmt1->close();

// Now update beluga_custom_doctor_chat with the combined name
    $fullName = $firstName . ' ' . $lastName;
    $query2 = "UPDATE beluga_custom_doctor_chat SET textedBy = ? WHERE user_id = ? AND doc_id = ?";
    $stmt2 = $con->prepare($query2);
    $stmt2->bind_param("sii", $fullName, $id, $id);

    if (!$stmt2->execute()) {
        echo json_encode(['status' => 'error', 'message' => 'Chat name update failed: ' . $stmt2->error]);
        $stmt2->close();
        exit;
    }
    $stmt2->close();


        echo json_encode(["status" => "success"]);

    } // Handle email updates with validation
    elseif ($field === 'email') {
        if (!filter_var($value, FILTER_VALIDATE_EMAIL)) {
            http_response_code(400);
            echo json_encode(['error' => 'Invalid email address']);
            exit;
        }

        $stmt = $con->prepare("UPDATE beluga_user_info SET email = ? WHERE id = ?");
        $stmt->bind_param("si", $value, $id);
        $stmt->execute();

        echo json_encode(["status" => "success"]);
    }

    // Handle states field (if the field is 'states', assume it's a comma-separated list of state abbreviations)
    elseif ($field === 'states') {
        // Ensure that 'states' field is a valid comma-separated string
        $states = explode(',', $value); // split by comma
        $states = array_map('trim', $states); // clean spaces around states
        $states = implode(',', $states); // rejoin into a clean string

        // Update the states field
        $stmt = $con->prepare("UPDATE beluga_user_info SET state = ? WHERE id = ?");
        $stmt->bind_param("si", $states, $id);
        $stmt->execute();

        echo json_encode(["status" => "success"]);
    }

}

 else {

    http_response_code(400);

    echo json_encode(["error" => "Invalid field"]);

}

