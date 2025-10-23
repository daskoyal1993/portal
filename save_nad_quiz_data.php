<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once "dbConfig.php";
require_once "kkconf.php";
global $con;

// Get POST data safely
$firstName = $_POST['firstName'] ?? null;
$lastName = $_POST['lastName'] ?? null;
$email = $_POST['email'] ?? null;
$phone = $_POST['phone'] ?? null;
$shippingAddress1 = $_POST['shippingAddress1'] ?? null;
$shippingCity = $_POST['shippingCity'] ?? null;
$shippingState = $_POST['shippingState'] ?? null;
$shippingZip = $_POST['shippingZip'] ?? null;
$customerId = $_POST['customerId'] ?? null;
$status = $_POST['status'] ?? null;
$role = $_POST['role'] ?? null;
$order_id = $_POST['orderid'] ?? null;
$items = $_POST['items'] ?? null;
$sourcedata = $_POST['sourcedata'] ?? null;
$currentProductId = null;
$productImage = " ";
if (is_array($items) && isset($items[0]['currentProductId'])) {
    $currentProductId = $items[0]['currentProductId'];
}

//..........
if (is_array($items) && isset($items[0]['name']) && strcasecmp($items[0]['name'], 'NAD+ 1000mg Injections') == 0) {
    $productImage = "https://inv-health.com/portal/nad-inj.png";
} else {
	$productImage = "https://inv-health.com/portal/nad-spray.png";
}

$alloptions = json_encode($_POST['alloptions'], JSON_UNESCAPED_UNICODE);

$quizObj = json_encode($_POST['quizObj'], JSON_UNESCAPED_UNICODE);
//......
//...........
$sex = $_POST['sex'] ?? null;
$feet = $_POST['feet'] ?? null;
$inches = $_POST['inches'] ?? null;
$weight = $_POST['weight'] ?? null;
//............
$uploadedFilePath = $_POST['uploadedFilePath'] ?? null;
$Idfilepath = $_POST['Idfilepath'] ?? null;

// Validate Email
if (!$email) {
    echo json_encode(['status' => 'error', 'message' => 'Invalid email address.']);
    exit;
}
//.............
$custom_fields = [
    //'ecu13Cc3fvwGnK3DPX5w' => $_POST['products_purchase'],
    'T0UA8nsjhM3eXB0qDYVQ' => $_POST['genderID'],
    'ZZNq9b8R1kUt1RPysh6d' => $_POST['pregnant'],
    'er6S8lckYaZskwKuvlVU' => $_POST['cancer'],
    'GwS6fRin97IBlUuiNbIE' => $_POST['current_height'],
    'XpnQMinI453rBokyW9YS' => $_POST['current_weight'],
    'lmed6ncassMMYdckGpV8' => $_POST['interested_areas'],
    'j5AaUerwbO0nSyH84HDP' => $_POST['selectedNAD'],
    'wNpYrK1OGMOaSXIvL1e2' => $_POST['selectedDoctorTime'],
    'VMF6ZaAuKzEdbXQ3bcg4' => $_POST['selectedKidneyValues'],
    'DdVNNnvZosWo1l0wicr4' => $_POST['selectedLiver'],
    '4mOnI5MsijL43J7xn4tJ' => $_POST['selectedMedicalProblems'],
    'xeS2EEtsMHnH596D1mCB' => $_POST['usingNadValue'],
    'YUYflRZiZZNBjC8f4AC0' => $_POST['medicationSelect'],
    'bCn8Z5SqZYaJXNFxFpDu' => $_POST['allergiesValue'],
    //..............
    'AHrFvew4h4p5kTRd2wGC' => $_POST['selectedKidneyMoreValues'],
    'FF2AyQ513J4zT93iMqzK' => $_POST['selectedkidneyLab'],
    'J0MmALzhZMcoGC3uK4AE' => $_POST['selectedMedicationVal'],
    'TFhXmJsNVQM2VBEANXxy' => $_POST['selectedalergyVal'],
    'c7zG9Ukr2lDHLBh4iRU5' => $_POST['selectedMessageVal'],
    'VKDseCz4KAUR3cdSBUYo' => $_POST['selectedLiverOther'],
    'u0WFqwmTpSiEYyTJYsDS' => $_POST['uploadedFilePath'],



];
//.... GHL data create entry....
$curl = curl_init();
curl_setopt_array($curl, array(
  CURLOPT_URL => 'https://rest.gohighlevel.com/v1/contacts/lookup?email='.$email.'&phone='.$phone,
  CURLOPT_RETURNTRANSFER => true,
  CURLOPT_ENCODING => '',
  CURLOPT_MAXREDIRS => 10,
  CURLOPT_TIMEOUT => 0,
  CURLOPT_FOLLOWLOCATION => true,
  CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
  CURLOPT_CUSTOMREQUEST => 'GET',
  CURLOPT_HTTPHEADER => array(
    'Authorization: Bearer '.$ghkKey
  ),
));
$response = curl_exec($curl);
curl_close($curl);
$data = json_decode($response, true);
// Get the contact ID
$contactId = $data['contacts'][0]['id'] ?? null;

$tags = $data['contacts'][0]['tags'] ?? [];

$removeTag = 'nad-purch-portal-incomplete';
$addTag = 'nad-purch-portal-complete';

// Remove tag
$tags = array_values(array_filter($tags, function($tag) use ($removeTag) {
    return $tag !== $removeTag;
}));

// Add new tag
if (!in_array($addTag, $tags)) {
    $tags[] = $addTag;
}

// Optional: update the original structure if needed
$data['contacts'][0]['tags'] = $tags;


if ($contactId) {
    //echo "Contact ID: " . $contactId;
    //....UPDATE contact ID...
    //array_push($tags, 'nad-purch-portal-complete');
    //$tagsUpdated = ['nad-purch-portal-complete'];
    $dataUpdated = array( 
      'tags' => $tags,
      'customField' => $custom_fields
    );
    $dataUpdated = json_encode($dataUpdated);
    
    $curl1 = curl_init();
    curl_setopt_array($curl1, array(
      CURLOPT_URL => 'https://rest.gohighlevel.com/v1/contacts/'.$contactId,
      CURLOPT_RETURNTRANSFER => true,
      CURLOPT_ENCODING => '',
      CURLOPT_MAXREDIRS => 10,
      CURLOPT_TIMEOUT => 0,
      CURLOPT_FOLLOWLOCATION => true,
      CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
      CURLOPT_CUSTOMREQUEST => 'PUT',
      CURLOPT_POSTFIELDS => $dataUpdated,
      CURLOPT_HTTPHEADER => array(
        'Authorization: Bearer '.$ghkKey,
        'Content-Type: application/json'
      ),
    ));
    $response1 = curl_exec($curl1);
    $response1 = json_decode($response1);


    curl_close($curl1);
    
} else {
}

//..............................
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
    'shippingCountry' => 'US',
    'billingSameAsShipping' => 'Yes',
], JSON_UNESCAPED_UNICODE);

$campaignPid = $currentProductId;
// Insert into beluga_order_info
$query = "INSERT INTO beluga_order_info
    (firstName, lastName, email, status, role, questionaire, shippingDetails, source, orderid, customerid, purchaseCamPID,imageUrl, questionaireoptions)
    VALUES (?, ?, ?, '1', 'user', ?, ?, 'nadquiz', ?, ?,?,?,?)";

$stmt_order = $con->prepare($query);
if (!$stmt_order) {
    echo json_encode(['status' => 'error', 'message' => 'Order info query failed: ' . $con->error]);
    exit;
}

$stmt_order->bind_param("ssssssssss", $firstName, $lastName, $email, $quizObj, $shippingdata, $order_id, $customerId,$campaignPid,$productImage, $alloptions);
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

$stmt_select = $con->prepare("SELECT * FROM beluga_user_info WHERE email = ? LIMIT 1");
$stmt_select->bind_param("s", $email);
$stmt_select->execute();
$result = $stmt_select->get_result();
$stmt_select->close();

if ($result && $result->num_rows > 0) {
    // Fetch existing user row to get ID
    $userRow = $result->fetch_assoc();
    $patientId = $userRow['id'];

    // Determine doctor name and user type
    $customstates = ['TX', 'NY', 'FL', 'TN', 'NV'];
    
    $userType = 'customuser';
        $doctorname = 'custom doctor';

    $source = "nadquiz";
    $nad_submitted = "1";

    $updateQuery = "UPDATE beluga_user_info 
        SET address = ?, city = ?, state = ?, zip = ?, source = ?,
            heightft = ?, heightinch = ?, weight = ?, docName = ?, userType = ?, sex = ?,identityVerificationImage =?, nad_submitted = ?, questionaireoptions = ?, ghl_tag = ?, questionaire = ?
        WHERE email = ?";

    $stmt_update = $con->prepare($updateQuery);
    if (!$stmt_update) {
        echo json_encode(['status' => 'error', 'message' => 'Update query failed: ' . $con->error]);
        exit;
    }

    $stmt_update->bind_param(
        "sssssssssssssssss",
        $shippingAddress1, $shippingCity, $shippingState, $shippingZip, $source,
        $feet, $inches, $weight, $doctorname, $userType, $sex, $Idfilepath, $nad_submitted, $alloptions, $addTag, $quizObj, $email
    );

    if ($stmt_update->execute()) {
        echo json_encode(['status' => 'success', 'message' => 'User info updated successfully']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'User update failed: ' . $stmt_update->error]);
    }

    $stmt_update->close();

    // Doctor assignment only for customuser
    if ($userType === 'customuser') {
        $doctorId = 169;
        $assignmentQuery = "INSERT INTO beluga_doctor_patient_assignments (patient_id, doctor_id) VALUES (?, ?)";
        $stmt_assignment = $con->prepare($assignmentQuery);
        if (!$stmt_assignment) {
            echo json_encode(['status' => 'error', 'message' => 'Doctor assignment query failed: ' . $con->error]);
            exit;
        }

        $stmt_assignment->bind_param("ii", $patientId, $doctorId);
        if ($stmt_assignment->execute()) {
            echo json_encode(['status' => 'success', 'message' => 'User and assignment added successfully']);
        } else {
            echo json_encode(['status' => 'success', 'message' => 'User updated but doctor assignment failed']);
        }

        $stmt_assignment->close();
    }
}


$con->close();
?>
