<?php

// API URL
$api_url = "https://api-staging.belugahealth.com/visit/createNoPayPhotos";
$api_key = "Your-Key";

// Get POST data dynamically
$consentsSigned = $_POST['consentsSigned'] ?? true;
$firstName = $_POST['firstName'] ?? '';
$lastName = $_POST['lastName'] ?? '';
$dob = $_POST['dob'] ?? '';
$phone = $_POST['phone'] ?? '';
$email = $_POST['email'] ?? '';
$address = $_POST['address'] ?? '';
$city = $_POST['city'] ?? '';
$state = $_POST['state'] ?? '';
$zip = $_POST['zip'] ?? '';
$sex = $_POST['sex'] ?? '';
$selfReportedMeds = $_POST['selfReportedMeds'] ?? '';
$allergies = $_POST['allergies'] ?? '';
$medicalConditions = $_POST['medicalConditions'] ?? '';
$patientPreference = json_decode($_POST['patientPreference'] ?? '[]', true);
$pharmacyId = $_POST['pharmacyId'] ?? '';
$masterId = $_POST['masterId'] ?? '';
$company = "invigorate";
$visitType = $_POST['visitType'] ?? '';

// Extract questionnaire dynamically
$questionnaire = [];
foreach ($_POST as $key => $value) {
    if (strpos($key, 'Q') === 0 || strpos($key, 'A') === 0) {
        $questionnaire[$key] = $value;
    }
}

// Prepare data array
$data = [
    "formObj" => [
        "consentsSigned" => filter_var($consentsSigned, FILTER_VALIDATE_BOOLEAN),
        "firstName" => $firstName,
        "lastName" => $lastName,
        "dob" => $dob,
        "phone" => $phone,
        "email" => $email,
        "address" => $address,
        "city" => $city,
        "state" => $state,
        "zip" => $zip,
        "sex" => $sex,
        "selfReportedMeds" => $selfReportedMeds,
        "allergies" => $allergies,
        "medicalConditions" => $medicalConditions,
        "patientPreference" => $patientPreference,
    ] + $questionnaire,
    "pharmacyId" => $pharmacyId,
    "masterId" => $masterId,
    "company" => $company,
    "visitType" => $visitType
];

// Initialize cURL
$ch = curl_init($api_url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    "Authorization: Bearer $api_key",
    "Content-Type: application/json"
]);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));

// Execute API request
$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

// Output API response
echo "Status Code: $httpCode\n";
echo "Response: $response\n";
?>
