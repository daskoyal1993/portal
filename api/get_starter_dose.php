<?php

include_once('database.php');
header('Content-Type: application/json');
$productName = $_GET['productName'] ?? '';
if (!$productName) {
    echo json_encode(["error" => "No product name provided"]);
    exit;
}
$productNameLower = strtolower($productName); // easier for matching
$variantCondition = "";
$defaultStrength = "NA"; // Instead of ""

if (strpos($productNameLower, 'semaglutide') !== false) {
    $variantCondition = "variant LIKE '%sema%'";
} elseif (strpos($productNameLower, 'tirzepatide') !== false) {
    $variantCondition = "variant LIKE '%tirz%'";
}

if ($variantCondition) {
    $sql = "SELECT strength FROM beluga_medication_data
            WHERE is_starter_dose = 1 AND $variantCondition
            ORDER BY id LIMIT 1";

    $result = $conn->query($sql);

    if ($result && $row = $result->fetch_assoc()) {
        echo json_encode(["strength" => $row['strength']]);
        exit;
    }
}
echo json_encode(["strength" => $defaultStrength]);
?>  
