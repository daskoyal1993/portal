<?php
include('dbConfig.php');

$stateMap = [
    "AL" => "ALABAMA", "AK" => "ALASKA", "AS" => "AMERICAN SAMOA", "AZ" => "ARIZONA", "AR" => "ARKANSAS",
    "CA" => "CALIFORNIA", "CO" => "COLORADO", "CT" => "CONNECTICUT", "DE" => "DELAWARE", "DC" => "DISTRICT OF COLUMBIA",
    "FL" => "FLORIDA", "GA" => "GEORGIA", "GU" => "GUAM", "HI" => "HAWAII", "ID" => "IDAHO", "IL" => "ILLINOIS",
    "IN" => "INDIANA", "IA" => "IOWA", "KS" => "KANSAS", "KY" => "KENTUCKY", "LA" => "LOUISIANA", "ME" => "MAINE",
    "MD" => "MARYLAND", "MA" => "MASSACHUSETTS", "MI" => "MICHIGAN", "MN" => "MINNESOTA", "MS" => "MISSISSIPPI",
    "MO" => "MISSOURI", "MT" => "MONTANA", "NE" => "NEBRASKA", "NV" => "NEVADA", "NH" => "NEW HAMPSHIRE",
    "NJ" => "NEW JERSEY", "NM" => "NEW MEXICO", "NY" => "NEW YORK", "NC" => "NORTH CAROLINA", "ND" => "NORTH DAKOTA",
    "MP" => "NORTHERN MARIANA ISLANDS", "OH" => "OHIO", "OK" => "OKLAHOMA", "OR" => "OREGON", "PA" => "PENNSYLVANIA",
    "PR" => "PUERTO RICO", "RI" => "RHODE ISLAND", "SC" => "SOUTH CAROLINA", "SD" => "SOUTH DAKOTA",
    "TN" => "TENNESSEE", "TX" => "TEXAS", "UT" => "UTAH", "VT" => "VERMONT", "VA" => "VIRGINIA",
    "VI" => "VIRGIN ISLANDS", "WA" => "WASHINGTON", "WV" => "WEST VIRGINIA", "WI" => "WISCONSIN", "WY" => "WYOMING"
];

$sql = "SELECT id, firstName, lastName, email, state, priority, cap FROM beluga_user_info WHERE role = 'doc'";
$result = $con->query($sql);
$data = [];

while ($row = $result->fetch_assoc()) {
    $doctorId = $row['id'];
    $doctorName = $row['firstName'] . ' ' . $row['lastName'];
    $doctorEmail = $row['email'];
    $stateAbbrs = $row['state'];
    $priority = $row['priority'] ?? '';
    $cap = $row['cap'] ?? '';

    // Convert state abbreviations to full names
    $stateAbbreviations = explode(',', $stateAbbrs);
    $fullStates = [];
    foreach ($stateAbbreviations as $abbr) {
        $abbr = trim($abbr);
        $fullStates[] = $stateMap[$abbr] ?? $abbr;
    }
    $assignedStates = implode(', ', $fullStates);

    // Fetch assigned patients for this doctor
    $assignedpatientQuery = "SELECT u.firstName, u.lastName 
                             FROM beluga_doctor_patient_assignments AS a 
                             JOIN beluga_user_info AS u ON a.patient_id = u.id 
                             WHERE a.doctor_id = {$doctorId}";
    $assignedpatientResult = $con->query($assignedpatientQuery);
    $assignedNames = [];
    if ($assignedpatientResult && $assignedpatientResult->num_rows > 0) {
        while ($pat = $assignedpatientResult->fetch_assoc()) {
            $assignedNames[] = $pat['firstName'] . ' ' . $pat['lastName'];
        }
    }
    $assignedCount = count($assignedNames);
    $assignedUsersHtml = "<div class='tooltip-container assigned-count' data-names=\"" . htmlspecialchars(implode(', ', $assignedNames)) . "\" style='cursor:pointer; color:#d62828; font-weight:bold;'>
    {$assignedCount}
    </div>";

    $data[] = [
        'DT_RowAttr' => [
            'data-id' => $doctorId
        ],
        '0' => $doctorId,
        '1' => "<td data-field='name'>
                    <span class='name-text'>{$doctorName}</span>
                    <input type='text' class='name-input' value='{$doctorName}' style='display:none; width: 100%; font-size: 14px; padding: 6px;' />
                    <button class='save-name' style='display:none;'>💾</button>
                    <button class='cancel-name' style='display:none;'>✖</button>
                    <button class='edit-name'>✏️</button>
                </td>",
        '2' => "<td data-field='email'>
                    <span class='email-text'>{$doctorEmail}</span>
                    <input type='text' class='email-input' value='{$doctorEmail}' style='display:none; width: 95%; font-size: 14px; padding: 6px;'/>
                    <button class='save-email' style='display:none;'>💾</button>
                    <button class='cancel-email' style='display:none;'>✖</button>
                    <button class='edit-email'>✏️</button>
                </td>",
        '3' => "<td data-field='states'>{$assignedStates}
                    <button class='edit-states-btn btn' data-id='{$doctorId}' data-states='{$stateAbbrs}'>✏️</button>
                </td>",
        '4' => $assignedUsersHtml,
        '5' => "<input type='number' class='priority-input' data-id='{$doctorId}' value='{$priority}' style='width: 60px;' />",
        '6' => "<input type='number' class='cap-input' data-id='{$doctorId}' value='{$cap}' style='width: 60px;' />",
        '7' => "<button class='delete-doctor btn btn-sm btn-danger' data-id='{$doctorId}' style='font-size: 14px;'>🗑️ Delete</button>"
    ];
}

echo json_encode(["data" => $data]);
$con->close();
?>
