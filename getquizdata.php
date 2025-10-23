<?php
session_start();
include_once('dbConfig.php');
// Set JSON header
header('Content-Type: application/json');
// Get email from POST
$email = $_POST['email'] ?? '';
// Return early if email is missing
if (empty($email)) {
    echo json_encode(["error" => "Email is required"]);
    exit;
}
// Prepare SQL query
$query = "SELECT * FROM `beluga_order_info` WHERE `email` = ?";
$stmt = $con->prepare($query);
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();
// Initialize response array
$data = [];
if ($result->num_rows > 0) {
    $rows = $result->fetch_all(MYSQLI_ASSOC);
    // Mapping purchaseCamPID to product name
    $campaignMap = [
        CRMPRoductID => "CRMPRoductName",
        
    ];
     // Upsell campaign ID to product name map
    $upsellCampaignMap = [
        CRMPRoductID => "CRMPRoductName",
        
    ];
    foreach ($rows as $row) {
    $questionaire = $row['questionaire'];
    $decoded = json_decode($questionaire, true);
    // Use purchaseUpsellCamPID if not null, else purchaseCamPID
    $camPID = !empty($row['purchaseUpsellCamPID']) ? (int)$row['purchaseUpsellCamPID'] : (int)$row['purchaseCamPID'];
    // Choose appropriate map
    $productName =
        isset($row['purchaseUpsellCamPID']) && $row['purchaseUpsellCamPID'] !== null
            ? ($upsellCampaignMap[$camPID] ?? "")
            : ($campaignMap[$camPID] ?? "");
    // If no questionnaire, build a bare object
    if (!is_array($decoded)) {
        $decoded = [];
    }
    $decoded['productName'] = $productName;
    $data[] = $decoded;
}
    echo json_encode($data);
} else {
    echo json_encode([]);
}
?>
