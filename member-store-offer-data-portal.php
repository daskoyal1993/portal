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
//.............
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
require_once "portalbConfig.php";
global $con;
// Get POST data safely
$firstName = trim($_POST['firstName']);
$lastName = trim($_POST['lastName']);
$email = filter_var($_POST['email'], FILTER_VALIDATE_EMAIL);
$phone = trim($_POST['phone']);
$dob = trim($_POST['dob']);
$shippingAddress1 = trim($_POST['shippingAddress1']);
$shippingZip = trim($_POST['shippingZip']);
$shippingCity = trim($_POST['shippingCity']);
$shippingState = trim($_POST['shippingState']);
$shippingCountry = trim($_POST['shippingCountry']);
$billingSameAsShipping = isset($_POST['billingSameAsShipping']) ? 1 : 0;
$order_id = trim($_POST['order_id']);
$customerId = trim($_POST['customerId']);
//...campaign productID...
$campaignPid = trim($_POST['campaignPid']);
$quizObj = json_encode($_POST['quizObj'], JSON_UNESCAPED_UNICODE);
//....Height weight calculation...
$quizObjj = $_POST['quizObj'];
$productImage = $_POST['productImage'];
//....language...
$lang;
if($_POST['lang']) {
    $lang = $_POST['lang'];
} else {
    $lang = "ENG";
}
$height = null;
$weight = null;
$feet = null;
$inches = null;
$sex = null;
foreach ($quizObjj as $question) {
    if (is_array($question)) {
        if (isset($question['Height'])) {
            $height = (int) $question['Height'];
        }
        if (isset($question['Weight'])) {
            $weight = $question['Weight'];
        }
        //......
        if (isset($question['What was your gender at birth?'])) {
            $sex = $question['What was your gender at birth?'];
        }
    }
}
if ($height !== null) {
    $feet = intdiv($height, 12);
    $inches = $height % 12;
    //echo "Height: {$feet} ft {$inches} in<br>";
}
if ($weight !== null) {
    //echo "Weight: {$weight} lbs";
}
//....
$doctorname = trim($_POST['doctorname']);
//...adding usertype
$userType;
$customstates = ['TX', 'NY', 'FL', 'TN', 'NV'];


$userType = 'customuser';
//.....Upse...
$offertype = $_POST['offertype'];
$Upsellproductid = trim($_POST['Upsellproductid']);

$UpsellimgUrl = $_POST['UpsellimgUrl'];


// Validate Email
if (!$email) {
    echo json_encode(['status' => 'error', 'message' => 'Invalid email address.']);
    exit;
}

// Prepare shipping details as JSON
$shippingdata = json_encode([
    'firstName' => $firstName,
    'lastName' => $lastName,
    'email' => $email,
    'phone' => $phone,
    'shippingAddress1' => $shippingAddress1,
    'shippingZip' => $shippingZip,
    'shippingCity' => $shippingCity,
    'shippingState' => $shippingState,
    'shippingCountry' => $shippingCountry,
    'billingSameAsShipping' => $billingSameAsShipping,
], JSON_UNESCAPED_UNICODE);
// Insert into beluga_order_info
$query = "INSERT INTO beluga_order_info
    (firstName, lastName, email, status, role, questionaire, shippingDetails, source, orderid, customerid, purchaseCamPID,imageUrl, purchaseUpsellCamPID,imageUrlUpsell)
    VALUES (?, ?, ?, '1', 'user', ?, ?, 'belugaquiz', ?, ?,?,?,?,?)";
$stmt_order = $con->prepare($query);
if (!$stmt_order) {
    echo json_encode(['status' => 'error', 'message' => 'Order info query failed: ' . $con->error]);
    exit;
}
$stmt_order->bind_param("sssssssssss", $firstName, $lastName, $email, $quizObj, $shippingdata, $order_id, $customerId,$campaignPid,$productImage,$Upsellproductid,$UpsellimgUrl);
if ($stmt_order->execute()) {
    // Check if a row was inserted
    if ($stmt_order->affected_rows > 0) {
        echo json_encode(['status' => 'success', 'message' => 'Orderinfo inserted successfully']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'No rows at orderinfo inserted']);
    }
} else {
    echo json_encode(['status' => 'error', 'message' => 'orderinfo Execute failed: ' . $stmt_order->error]);
}
$stmt_order->close();
// Check if the user already exists
$stmt_select = $con->prepare("SELECT * FROM beluga_user_info WHERE email = ? LIMIT 1");
$stmt_select->bind_param("s", $email);
$stmt_select->execute();
$result = $stmt_select->get_result();
$stmt_select->close();
if ($result && $result->num_rows > 0) {

// new logic if email exists in user info we just update the shipping address details of the user


$orderQuery = "SELECT bo.shippingDetails, bu.dob
FROM beluga_order_info bo
LEFT JOIN beluga_user_info bu ON bo.email = bu.email
WHERE bo.id = (
    SELECT MAX(id)
    FROM beluga_order_info
    WHERE email = ?
)";

$orderStmt = mysqli_prepare($con, $orderQuery);
mysqli_stmt_bind_param($orderStmt, "s", $email);
mysqli_stmt_execute($orderStmt);
mysqli_stmt_bind_result($orderStmt, $orderJson, $dob);
mysqli_stmt_fetch($orderStmt);
mysqli_stmt_close($orderStmt);
if (!$orderJson) {
    echo json_encode(['status' => 'error', 'message' => 'No order data found for this user']);
    exit;  // stop further processing
}
// Decode JSON data from beluga_order_info
$orderData = json_decode($orderJson, true);
if (!$orderData) {
    echo json_encode(['status' => 'error', 'message' => 'Invalid order data format']);
    exit;  // stop further processing
}
//$dobFormatted = date("m/d/Y", strtotime($dob));
// Extract relevant address details and user details
$address = $orderData['shippingAddress1'] ?? '';
$city = $orderData['shippingCity'] ?? '';
$state = $orderData['shippingState'] ?? '';
$zip = $orderData['shippingZip'] ?? '';

    $query = "UPDATE `beluga_user_info` SET
    address = ?,
    city = ?,
    state = ?,
    zip = ?
WHERE `email` = ?";
$stmt = mysqli_prepare($con, $query);
mysqli_stmt_bind_param($stmt, "sssss",
    $address,
    $city,
    $state,
    $zip,
    $email
);

$responsecnsl = [];
if (mysqli_stmt_execute($stmt)) {
    //echo json_encode(['status' => "updated"]);
    $responsecnsl['status'] = "Database updated";
} else {
    //echo json_encode(['status' => "pending", "error" => "Database update failed"]);
     $responsecnsl['status'] = "pending";
    $responsecnsl['error'] = "Database update failed";
}



    echo json_encode(['status' => 'found', 'message' => 'User already exists!']);
} else {
    // Insert into beluga_user_info
    $secondQuery = "INSERT INTO beluga_user_info (firstName, lastName, email, status, dob, phone,address,city,state,zip,source,docName,heightft,heightinch,weight,userType,sex,lang,offertype) VALUES (?, ?, ?, '1', ?, ?, ?, ?, ?, ?,'belugaquiz',?, ?, ?, ?, ?,?,?,?)";
    $stmt_user = $con->prepare($secondQuery);
    if (!$stmt_user) {
        echo json_encode(['status' => 'error', 'message' => 'User info query failed: ' . $con->error]);
        exit;
    }
    //$stmt_user->bind_param("ssssssssss", $firstName, $lastName, $email, $dob, $phone, $shippingAddress1, $shippingCity, $shippingState, $shippingZip);
    $stmt_user->bind_param("sssssssssssssssss", $firstName, $lastName, $email, $dob, $phone, $shippingAddress1, $shippingCity, $shippingState, $shippingZip,$doctorname,$feet,$inches,$weight,$userType,$sex,$lang,$offertype);
    //if ($stmt_user->execute() && in_array($shippingState, $customstates) ) {
    if ($stmt_user->execute() ) {   
            //insert data in doctor patient assignment table
            
              $patientId = $con->insert_id;
           

                $doctorQuery = "SELECT d.id,d.priority,d.cap,COUNT(u.id) AS assigned_count FROM beluga_user_info d 
                LEFT JOIN beluga_doctor_patient_assignments a ON d.id = a.doctor_id 
                LEFT JOIN beluga_user_info u ON a.patient_id = u.id 
                WHERE d.role = 'doc' AND d.priority > 0 
                GROUP BY d.id 
                ORDER BY d.priority ASC
                ";

                $doctorResult = $con->query($doctorQuery);

                $assignedDoctorId = null;

                if ($doctorResult && $doctorResult->num_rows > 0) {
                    while ($row = $doctorResult->fetch_assoc()) {
                        $cap = (int)$row['cap'];
                        $assignedCount = (int)$row['assigned_count'];

                        if ($assignedCount < $cap) {
                            $assignedDoctorId = $row['id'];
                            break; // First eligible doctor found
                        }
                    }
                }

                if ($assignedDoctorId !== null) {
                    // Proceed to insert assignment as before
                    $assignmentQuery = "INSERT INTO beluga_doctor_patient_assignments (patient_id, doctor_id) VALUES (?, ?)";
                    $stmt_assignment = $con->prepare($assignmentQuery);
                    if (!$stmt_assignment) {
                        echo json_encode(['status' => 'error', 'message' => 'Doctor assignment query failed: ' . $con->error]);
                        exit;
                    }

                    $stmt_assignment->bind_param("ii", $patientId, $assignedDoctorId);
                    if ($stmt_assignment->execute()) {
                        echo json_encode(['status' => 'success', 'message' => 'User and assignment added successfully']);
                    } else {
                        echo json_encode(['status' => 'success', 'message' => 'User added but failed to assign doctor']);
                    }

                    $stmt_assignment->close();
                } else {
                    //echo json_encode(['status' => 'error', 'message' => 'No available doctor to assign']);
                    // Fallback to doctor ID 169
                    $fallbackDoctorId = 169;
                    $assignmentQuery = "INSERT INTO beluga_doctor_patient_assignments (patient_id, doctor_id) VALUES (?, ?)";
                    $stmt_assignment = $con->prepare($assignmentQuery);
                    if (!$stmt_assignment) {
                        echo json_encode(['status' => 'error', 'message' => 'Fallback doctor assignment failed: ' . $con->error]);
                        exit;
                    }

                    $stmt_assignment->bind_param("ii", $patientId, $fallbackDoctorId);
                    if ($stmt_assignment->execute()) {
                        echo json_encode(['status' => 'success', 'message' => 'User assigned to fallback doctor (ID 169)']);
                    } else {
                        echo json_encode(['status' => 'error', 'message' => 'Failed to assign fallback doctor']);
                    }

                    $stmt_assignment->close();
                }


                
                    //New logic to assign Docotrs the shippingstate
                        // Step 1: Fetch existing state(s) for the user
                        $currentState = '';
                        $fetchStateQuery = "SELECT state FROM beluga_user_info WHERE id = ?";
                        $stmt_fetch_state = $con->prepare($fetchStateQuery);
                        if ($stmt_fetch_state) {
                            $stmt_fetch_state->bind_param("i", $assignedDoctorId);
                            $stmt_fetch_state->execute();
                            $stmt_fetch_state->bind_result($currentState);
                            $stmt_fetch_state->fetch();
                            $stmt_fetch_state->close();
                            
                            // Step 2: Append new state if not already present
                            $stateArray = array_filter(array_map('trim', explode(',', $currentState)));
                            if (!in_array($shippingState, $stateArray)) {
                                $stateArray[] = $shippingState;
                                $updatedState = implode(',', $stateArray);

                                // Step 3: Update the user record
                                $updateStateQuery = "UPDATE beluga_user_info SET state = ? WHERE id = ?";
                                $stmt_update_state = $con->prepare($updateStateQuery);
                                if ($stmt_update_state) {
                                    $stmt_update_state->bind_param("si", $updatedState, $assignedDoctorId);
                                    if ($stmt_update_state->execute()) {
                                        echo json_encode(['status' => 'success', 'message' => 'State updated for Avisha']);
                                    } else {
                                        echo json_encode(['status' => 'success', 'message' => 'failed to update state']);
                                    }
                                    $stmt_update_state->close();
                                } else {
                                    echo json_encode(['status' => 'error', 'message' => 'Failed to prepare state update query']);
                                }
                            } else {
                                // State already exists
                                echo json_encode(['status' => 'success', 'message' => 'State already exists, no update needed']);
                            }
                        } else {
                            echo json_encode(['status' => 'error', 'message' => 'Failed to prepare fetch state query']);
                        }


    } else {
        echo json_encode(['status' => 'success', 'message' => 'User added in order info but not in user info']);
    }
    $stmt_user->close();
}
$con->close();
?>
