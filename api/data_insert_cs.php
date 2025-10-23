<?php
error_reporting(E_ALL);
ini_set('display_errors', 0);
include_once('database.php');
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
function submitPatientPhotos($visitId, $images) {
    $api_url = "https://api-staging.belugahealth.com/external/receivePhotos";
    $api_key = "YourKey";
    $formattedImages = [];
    foreach ($images as $image) {
        if (!empty($image)) {
            $formattedImages[] = [
                "mime" => "image/jpeg",
                "data" => base64_encode(file_get_contents($image))
            ];
        }
    }
    $postData = [
        "visitId" => $visitId,
        "images" => $formattedImages
    ];
    $ch = curl_init($api_url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        "Authorization: Bearer $api_key",
        "Content-Type: application/json"
    ]);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($postData));
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    return ($httpCode === 200) ? json_decode($response, true) : ["error" => "API call failed"];
}
$responseData = array();
$questionaire_data = json_decode($_POST['questionaire'], true);
if ($questionaire_data === null && json_last_error() !== JSON_ERROR_NONE) {
    die(json_encode(['status' => 'error', 'message' => 'Invalid JSON data received']));
}

//new question alloptions
$questionaire_dataopt = json_decode($_POST['questionaireAllOptionsByQuestion'], true);
if ($questionaire_dataopt === null && json_last_error() !== JSON_ERROR_NONE) {
    die(json_encode(['status' => 'error', 'message' => 'Invalid JSON data received']));
}


//to fetch medicine details and create patientPreference dynamically
$q15 = null;
$a15 = null;
$questionaire = [];
foreach ($questionaire_data as $key => $value) {
    $qKey = "Q" . ($key + 1);
    $aKey = "A" . ($key + 1);
    $questionaire[$qKey] = $value['Q'] ?? null;
    $questionaire[$aKey] = $value['A'] ?? null;
// Capture Q15 and A15 if found
if (!empty($value['Q']) && !empty($value['A']) && ($key + 1) == 15) {
    $q15 = trim($value['Q']); // Trim to remove unwanted spaces
    $a15 = trim($value['A']);
}
}
$quizProd = $_POST['productName'] ?? null;
// Check if $a15 doesn't contain (Oral) or (Injectable)
if (strpos($a15, '(Oral)') === false && strpos($a15, '(Injectable)') === false && $quizProd !== null) {
    // Check if $quizProd contains (Oral) or (Injectable) and insert it before the strength
    if (strpos($quizProd, '(Oral)') !== false) {
        // Insert (Oral) before the strength
        $a15 = preg_replace('/(\d+(\.\d+)?)mg/', ' (Oral) $1mg', $a15);
    } elseif (strpos($quizProd, '(Injectable)') !== false) {
        // Insert (Injectable) before the strength
        $a15 = preg_replace('/(\d+(\.\d+)?)mg/', ' (Injectable) $1mg', $a15);
    }
    // Else, default to adding (Injectable)
    else {
        $a15 = preg_replace('/(\d+(\.\d+)?)mg/', ' (Injectable) $1mg', $a15);
    }
    
}
// Check if Q15 and A15 were found
if ($q15 !== null && $a15 !== null) {
   // echo "Q15: $q15\n";
    //echo "A15: $a15\n";
 // Remove bracketed part (e.g., (Oral) or (Injectable))
 $a15_cleaned = preg_replace('/\s*\(.*?\)\s*/', ' ', $a15);
 $a15_cleaned = trim($a15_cleaned); // clean extra spaces if any
    // Query the database using A15
    $medquery = "SELECT medicine_id, strength, refills, quantity, pharmacy_id FROM beluga_medication_data WHERE favorite_name = ?";
    $stmtmed = mysqli_prepare($conn, $medquery);
    mysqli_stmt_bind_param($stmtmed, "s", $a15_cleaned);
    mysqli_stmt_execute($stmtmed);
    $result = mysqli_stmt_get_result($stmtmed);
    // Fetch and display relevant data
    if ($row = mysqli_fetch_assoc($result)) {
        // Store values as strings
        $medid = strval($row['medicine_id']);
        $strength = strval($row['strength']);
        $refills = strval($row['refills']);
        $quantity = strval($row['quantity']);
        $pharmaid = strval($row['pharmacy_id']);
        //echo "Medication Found: " . json_encode($row);
    } else {
        //echo "No relevant medication data found.";
    }
    mysqli_stmt_close($stmtmed);
} else {
    echo "Q15 and A15 not found.\n";
}
$userId = $_POST['userId'] ?? null;
if (!$userId) {
    die(json_encode(['status' => 'error', 'message' => 'User ID is required']));
}
function sanitize($value) {
    return htmlspecialchars(strip_tags($value));
}
$fields = [
    'consentsSigned', 'address', 'city', 'state', 'zip', 'selfReportedMeds',
    'allergies', 'medicalConditions', 'fullBodyImage',
    'identityVerification', 'prescriptionImage', 'sex', 'feet', 'inches', 'weight'
];
$data = [];
foreach ($fields as $field) {
    $data[$field] = isset($_POST[$field]) ? sanitize($_POST[$field]) : null;
}
$consentsSigned = !empty($data['consentsSigned']) ? $data['consentsSigned'] : 'true';
$selfReportedMeds = $data['selfReportedMeds'] ?? '';
$allergies = $data['allergies'] ?? '';
$medicalConditions = $data['medicalConditions'] ?? '';
$fullBodyImage = $data['fullBodyImage'] ?? '';
$identityVerification = $data['identityVerification'] ?? '';
$prescriptionImage = $data['prescriptionImage'] ?? '';
//$sex = $data['sex'] ?? '';
$sex = ucfirst(strtolower($data['sex'] ?? ''));
$feet = $data['feet'] ?? '';
$inches = $data['inches'] ?? '';
$weight = $data['weight'] ?? '';

$patientPreference = [
    [
        "name" => $a15 ?? "", // Ensure it's not null
        "strength" => $strength ?? "",
        "quantity" => $quantity ?? 0,
        "refills" => $refills ?? 0,
        "medId" => $medid ?? ""
    ]
];
// echo "<pre>";
// print_r($patientPreference);
// echo "</pre>";
//$pharmacyId = "264313";
$pharmacyId = $pharmaid;
$masterId = 'INV'.time();
$company = "YourCompany";
$visitType = "YourVisit";
// ✅ Update A15 in the questionaire array
$questionaire['A15'] = $a15;
$patientPreferenceJson = json_encode($patientPreference, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
$questionaireJson = json_encode($questionaire, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
$questionaireoptJson = json_encode($questionaire_dataopt, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
//New upload folder inside public_html/new/
$uploadDir = __DIR__ . "/../uploads/";
// Convert and save images
$fullBodyImagePath = saveBase64Image($fullBodyImage, $uploadDir, "fullBodyImage");
$identityVerificationPath = saveBase64Image($identityVerification, $uploadDir, "identityVerification");
$prescriptionImagePath = saveBase64Image($prescriptionImage, $uploadDir, "prescriptionImage");

$relativeFullBodyImagePath = $fullBodyImagePath ? "uploads/" . basename($fullBodyImagePath) : null;
$relativeIdentityVerificationPath = $identityVerificationPath ? "uploads/" . basename($identityVerificationPath) : null;
$relativePrescriptionImagePath = $prescriptionImagePath ? "uploads/" . basename($prescriptionImagePath) : null;
//Fetch adrress details from beluga_order_info wrt email
//$orderQuery = "SELECT bo.shippingDetails, bu.dob FROM beluga_order_info bo LEFT JOIN beluga_user_info bu ON bo.email = bu.email WHERE bo.email = ?";
$orderQuery = "SELECT bo.shippingDetails, bu.dob
FROM beluga_order_info bo
LEFT JOIN beluga_user_info bu ON bo.email = bu.email
WHERE bo.id = (
    SELECT MAX(id)
    FROM beluga_order_info
    WHERE email = ?
)";
$orderStmt = mysqli_prepare($conn, $orderQuery);
mysqli_stmt_bind_param($orderStmt, "s", $userId);
mysqli_stmt_execute($orderStmt);
mysqli_stmt_bind_result($orderStmt, $orderJson, $dob);
mysqli_stmt_fetch($orderStmt);
mysqli_stmt_close($orderStmt);
if (!$orderJson) {
    die(json_encode(['status' => 'error', 'message' => 'No order data found for this user']));
}
// Decode JSON data from beluga_order_info
$orderData = json_decode($orderJson, true);
if (!$orderData) {
    die(json_encode(['status' => 'error', 'message' => 'Invalid order data format']));
}
$dobFormatted = date("m/d/Y", strtotime($dob));
// Extract relevant address details and user details
$address = $orderData['shippingAddress1'] ?? '';
$city = $orderData['shippingCity'] ?? '';
$state = $orderData['shippingState'] ?? '';
$zip = $orderData['shippingZip'] ?? '';
$firstnm = $orderData['firstName'] ?? '';
$lastnm = $orderData['lastName'] ?? '';
$phn = $orderData['phone'] ?? '';
// Format phone number: Remove non-digit characters and ensure it's 10 digits
$phn = preg_replace('/\D/', '', $phn); //_
//New logic for custom state checking and skip the Beluga API
$customstates = ['TX', 'NY', 'FL', 'TN', 'NV'];
if(in_array($state, $customstates)) {
    $query = "UPDATE `beluga_user_info` SET
    consentsSigned = ?,
    address = ?,
    city = ?,
    state = ?,
    zip = ?,
    selfReportedMeds = ?,
    allergies = ?,
    medicalConditions = ?,
    patientPreference = ?,
    questionaire = ?,
    questionaireoptions = ?,
    pharmacyId = ?,
    masterId = ?,
    company = ?,
    visitType = ?,
    fullBodyImage = ?,
    identityVerificationImage = ?,
    prescriptionImage = ?,
    sex = ?,
    heightft = ?,
    heightinch = ?,
    weight = ?
WHERE `email` = ?";
$stmt = mysqli_prepare($conn, $query);
mysqli_stmt_bind_param($stmt, "sssssssssssssssssssssss",
    $consentsSigned,
    $address,
    $city,
    $state,
    $zip,
    $selfReportedMeds,
    $allergies,
    $medicalConditions,
    $patientPreferenceJson,
    $questionaireJson,
    $questionaireoptJson,
    $pharmacyId,
    $masterId,
    $company,
    $visitType,
    $relativeFullBodyImagePath,
    $relativeIdentityVerificationPath,
    $relativePrescriptionImagePath,
    $sex,
    $feet,
    $inches,
    $weight,
    $userId
);
// For debugging, print out the query with parameters
$debug_query = vsprintf(str_replace("?", "%s", $query), [
    $consentsSigned,
    $address,
    $city,
    $state,
    $zip,
    $selfReportedMeds,
    $allergies,
    $medicalConditions,
    $patientPreferenceJson,
    $questionaireJson,
    $questionaireoptJson,
    $pharmacyId,
    $masterId,
    $company,
    $visitType,
    $relativeFullBodyImagePath,
    $relativeIdentityVerificationPath,
    $relativePrescriptionImagePath,
    $sex,
    $feet,
    $inches,
    $weight,
    $userId
]);
// Log the SQL query to the PHP error log
error_log("Debug SQL Query: " . $debug_query);
$responsecnsl = [];
if (mysqli_stmt_execute($stmt)) {
    //echo json_encode(['status' => "updated"]);
    $responsecnsl['status'] = "Database updated";
} else {
    //echo json_encode(['status' => "pending", "error" => "Database update failed"]);
     $responsecnsl['status'] = "pending";
    $responsecnsl['error'] = "Database update failed";
}
  
} else {
//API call to create patient in Beluga
$api_url = "https://api-staging.belugahealth.com/visit/createNoPayPhotos";
$api_key = "YourKey";
// Prepare data array
$dataapi = [
    "formObj" => array_merge([
        "consentsSigned" => filter_var($consentsSigned, FILTER_VALIDATE_BOOLEAN),
        "firstName" => $firstnm,
        "lastName" => $lastnm,
        "dob" => $dobFormatted,
        "phone" => $phn,
        "email" => $userId,
        "address" => $address,
        "city" => $city,
        "state" => $state, // Hardcoded, should match dynamic value
        "zip" => $zip,
        "sex" => $sex,
        "selfReportedMeds" => $selfReportedMeds,
        "allergies" => $allergies,
        "medicalConditions" => $medicalConditions,
        "patientPreference" => $patientPreference
    ], $questionaire), // Merging questionaire array
    "pharmacyId" => $pharmacyId,
    "masterId" => $masterId,
    "company" => $company,
    "visitType" => $visitType
];
//echo json_encode($dataapi, JSON_PRETTY_PRINT);
// Initialize cURL
$ch = curl_init($api_url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    "Authorization: Bearer $api_key",
    "Content-Type: application/json"
]);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($dataapi));
// Execute API request
$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);
//echo "Patientpreference: $patientPreference\n";
// Log API errors
//$logFile = 'api_errors.log';
if ($httpCode !== 200 || !$response) {
    // Log the SQL query to the PHP error log
    error_log("API Error: " . $response);
    //file_put_contents($logFile, "API Error: $response\n", FILE_APPEND);
    die("Error: API call failed. Check logs.");
}

$responseData = json_decode($response, true);
// Extract visitId
$visitId = $responseData['data']['visitId'];
if ($visitId) {
    $images = [$fullBodyImagePath, $identityVerificationPath, $prescriptionImagePath];
        $photoResponse = submitPatientPhotos($visitId, $images);
$query = "UPDATE `beluga_user_info` SET
    consentsSigned = ?,
    address = ?,
    city = ?,
    state = ?,
    zip = ?,
    selfReportedMeds = ?,
    allergies = ?,
    medicalConditions = ?,
    patientPreference = ?,
    questionaire = ?,
    pharmacyId = ?,
    masterId = ?,
    visitId = ?,
    company = ?,
    visitType = ?,
    fullBodyImage = ?,
    identityVerificationImage = ?,
    prescriptionImage = ?,
    sex = ?,
    heightft = ?,
    heightinch = ?,
    weight = ?
WHERE `email` = ?";
$stmt = mysqli_prepare($conn, $query);
mysqli_stmt_bind_param($stmt, "sssssssssssssssssssssss",
    $consentsSigned,
    $address,
    $city,
    $state,
    $zip,
    $selfReportedMeds,
    $allergies,
    $medicalConditions,
    $patientPreferenceJson,
    $questionaireJson,
    $pharmacyId,
    $masterId,
    $visitId,
    $company,
    $visitType,
    $relativeFullBodyImagePath,
    $relativeIdentityVerificationPath,
    $relativePrescriptionImagePath,
    $sex,
    $feet,
    $inches,
    $weight,
    $userId
);
// For debugging, print out the query with parameters
$debug_query = vsprintf(str_replace("?", "%s", $query), [
    $consentsSigned,
    $address,
    $city,
    $state,
    $zip,
    $selfReportedMeds,
    $allergies,
    $medicalConditions,
    $patientPreferenceJson,
    $questionaireJson,
    $pharmacyId,
    $masterId,
    $visitId,
    $company,
    $visitType,
    $relativeFullBodyImagePath,
    $relativeIdentityVerificationPath,
    $relativePrescriptionImagePath,
    $sex,
    $feet,
    $inches,
    $weight,
    $userId
]);
// Log the SQL query to the PHP error log
error_log("Debug SQL Query: " . $debug_query);
$responsecnsl = [];
if (mysqli_stmt_execute($stmt)) {
    //echo json_encode(['status' => "updated"]);
    $responsecnsl['status'] = "Database updated";
} else {
    //echo json_encode(['status' => "pending", "error" => "Database update failed"]);
     $responsecnsl['status'] = "pending";
    $responsecnsl['error'] = "Database update failed";
}
  if (isset($photoResponse)) {
    $responsecnsl['photoResponse'] = $photoResponse; // Add the photo response inside the same JSON
}
} else {
    //echo json_encode(["error" => "visitId not found"]);
    $responsecnsl['error'] = "visitId not found";
}
}
echo json_encode($responsecnsl);
?>
