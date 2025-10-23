<?php
error_reporting(E_ALL);
ini_set('display_errors', 0);
include_once('database.php');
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
$orderid = $_POST['orderid'] ?? null;
$items = $_POST['items'] ?? null;
$sourcedata = $_POST['sourcedata'] ?? null;
$currentProductId = null;
$productImage = " ";
if (is_array($items) && isset($items[0]['currentProductId'])) {
    $currentProductId = $items[0]['currentProductId'];
}
//..........
if (is_array($items) && isset($items[0]['name']) && strcasecmp($items[0]['name'], 'Semaglutide') == 0) {
    $productImage = "YourProductImage";
} else {
	$productImage = "YourProductImage";
}
//...........
$sex = $_POST['sex'] ?? null;
$feet = $_POST['feet'] ?? null;
$inches = $_POST['inches'] ?? null;
$weight = $_POST['weight'] ?? null;
//.......
$doctorname;
//...adding usertype
$userType;
$customstates = ['TX', 'NY', 'FL', 'TN', 'NV'];
if(in_array($shippingState, $customstates)) {
    $userType = 'customuser';
    $doctorname ='custom doctor';
} else {
    $userType = 'belugauser';
}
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
$quizObj ="";
$campaignPid = $currentProductId;
//...................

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
    'Authorization: Bearer GHL-Key'
  ),
));
echo $response = curl_exec($curl);
curl_close($curl);
$data = json_decode($response, true);
// Get the contact ID
$contactId = $data['contacts'][0]['id'] ?? null;
if ($contactId) {
    //echo "Contact ID: " . $contactId;
    //....UPDATE contact ID...
    $tagsUpdated = ['portal questionnaire complete'];
    $dataUpdated = array( 
      'tags' => $tagsUpdated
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
        'Authorization: Bearer GHL-Key',
        'Content-Type: application/json'
      ),
    ));
    $response1 = curl_exec($curl1);
    $response1 = json_decode($response1);


    curl_close($curl1);
    echo "<pre>";
    print_r($response1);
    echo "</pre>";
} else {
    //echo "Contact ID not found.";
}


//........................
$query = "INSERT INTO beluga_order_info
    (firstName, lastName, email, status, role, questionaire, shippingDetails, source, orderid, customerid, purchaseCamPID, imageUrl)
    VALUES (?, ?, ?, '1', 'user', ?, ?, 'CS', ?, ?, ?, ?)";
$stmt_order = $conn->prepare($query);
if (!$stmt_order) {
    echo json_encode(['status' => 'error', 'message' => 'Order info query failed: ' . $conn->error]);
    exit;
}
$stmt_order->bind_param(
    "sssssssss",
    $firstName,
    $lastName,
    $email,
    $quizObj,
    $shippingdata,
    $orderid,
    $customerId,
    $campaignPid,
    $productImage
);
if ($stmt_order->execute()) {
    echo json_encode([
        "status" => "success",
        "message" => "User order information updated successfully"
    ]);
} else {
    echo json_encode([
        "status" => "error",
        "message" => "Something went wrong",
        "error" => $stmt_order->error
    ]);
}
$stmt_order->close();
//.............Userinfo...........
$stmt = $conn->prepare("
    UPDATE `beluga_user_info` 
    SET 
        `address` = ?, 
        `city` = ?, 
        `state` = ?, 
        `zip` = ?, 
        `sex` = ?, 
        `heightft` = ?, 
        `heightinch` = ?, 
        `weight` = ?, 
        `docName` = ?, 
        `userType` = ?, 
        `status` = '1' 
    WHERE 
        `email` = ?
");
$stmt->bind_param(
    "sssssssssss", 
    $shippingAddress1, 
    $shippingCity, 
    $shippingState, 
    $shippingZip, 
    $sex, 
    $feet, 
    $inches, 
    $weight, 
    $doctorname, 
    $userType, 
    $email
);
if ($stmt->execute()) {
    echo json_encode([
        "status" => "success",
        "message" => "User information updated successfully"
    ]);
} else {
    echo json_encode([
        "status" => "error",
        "message" => "Something went wrong",
        "error" => $stmt->error // More accurate than mysqli_error($conn)
    ]);
}
$stmt->close();
//..............GHL contact...

