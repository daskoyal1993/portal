<?php
file_put_contents("log.txt", "Cron job executed at: " . date("Y-m-d H:i:s") . PHP_EOL, FILE_APPEND);
 require_once '../config/config.php';
$baseDomain = 'https://yourdomain.com';
$sql = "SELECT * FROM `beluga_user_info` WHERE source = 'belugaquiz' AND ghl_tag = 'mwl-purch-portal-incomplete' AND (ghl_portal_pushed IS NULL OR ghl_portal_pushed = 0) ORDER BY id DESC LIMIT 5";
$result = mysqli_query($con, $sql);
if (mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        $email = $row['email'];
        // Fetch questionnaire data
        $quizSql = "SELECT questionaire FROM beluga_order_info WHERE email = ? ORDER BY id DESC LIMIT 1";
        $quizStmt = $con->prepare($quizSql);
        $quizStmt->bind_param("s", $email);
        $quizStmt->execute();
        $quizResult = $quizStmt->get_result();
        $quizData = null;
        if ($quizResult->num_rows > 0) {
            $quizRow = $quizResult->fetch_assoc();
           // $quizData = $quizRow; // Optional: json_decode($quizRow['questionaire'], true);
            $quizData = json_decode($quizRow['questionaire'], true);
        }
        // Construct parameters
        $params = [
            'firstName' => $row['firstName'],
            'lastName'  => $row['lastName'],
            'email'     => $row['email'],
            'phone'     => $row['phone'],
            'dob'       => $row['dob'],
            'quizDt'    => $quizData
        ];
        $encodedParams = base64_encode(json_encode($params));
        // Language-based link
        $lang = strtolower($row['lang'] ?? '');
        $portalLink = ($lang === 'es')
            ? "$baseDomain/spanish/questionaire_beluga.php?data={$encodedParams}"
            : "$baseDomain/questionaire_beluga.php?data={$encodedParams}";
        // GHL contact lookup
        $curl = curl_init();
        curl_setopt_array($curl, array(
            CURLOPT_URL => 'https://rest.gohighlevel.com/v1/contacts/lookup?email=' . urlencode($email),
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HTTPHEADER => array(
                'Authorization: Bearer '.$ghkKey // <-- replace with your actual token
            ),
        ));
        $response = curl_exec($curl);
        curl_close($curl);
        $data = json_decode($response, true);
        $contactId = $data['contacts'][0]['id'] ?? null;
        if ($contactId) {
            // Step 1: Update custom field with portal link
            $updateUrl = "https://rest.gohighlevel.com/v1/contacts/$contactId";
            $payload = [
                "customField" => [
                    "customFieldID" => $portalLink // <-- Replace with your actual field ID
                ]
            ];
            $ch = curl_init($updateUrl);
            curl_setopt($ch, CURLOPT_HTTPHEADER, [
                'Authorization: Bearer '.$ghkKey,
                "Content-Type: application/json"
            ]);
            curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "PUT");
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            $updateResponse = curl_exec($ch);
            $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            $curlError = curl_error($ch);
            curl_close($ch);
            if ($updateResponse === false) {
                echo "❌ cURL Error: $curlError\n";
            } elseif ($httpCode >= 400) {
                echo "❌ HTTP Error [$httpCode] while updating contact: $email\n";
                echo "Response: $updateResponse\n";
            } else {
                echo "✅ Updated portal link for: $email\n";
                // Step 2: Append the tag using POST (to preserve existing tags)
                $tagPayload = json_encode([
                    "tags" => ["mwl-purch-portal-incomplete"]
                ]);
                $tagCurl = curl_init("https://rest.gohighlevel.com/v1/contacts/{$contactId}/tags/");
                curl_setopt_array($tagCurl, [
                    CURLOPT_RETURNTRANSFER => true,
                    CURLOPT_CUSTOMREQUEST => "POST",
                    CURLOPT_POSTFIELDS => $tagPayload,
                    CURLOPT_HTTPHEADER => [
                        'Authorization: Bearer GHL-Key',
                        'Content-Type: application/json'
                    ]
                ]);
                $tagResponse = curl_exec($tagCurl);
                $tagHttpCode = curl_getinfo($tagCurl, CURLINFO_HTTP_CODE);
                curl_close($tagCurl);
                if ($tagHttpCode >= 400) {
                    echo "❌ Failed to append tag for: $email\nResponse: $tagResponse\n";
                } else {
                    echo "✅ Tag appended for: $email\n";
                    // Step 3: Mark in DB
                    $flag = 'mwl-purch-portal-incomplete';
                    $updatePass = "UPDATE `beluga_user_info` SET `ghl_tag` = ?, `ghl_portal_pushed` = 1, `ghl_push_at` = NOW() WHERE email = ?";
                    $stmt = $con->prepare($updatePass);
                    $stmt->bind_param("ss", $flag, $email);
                    if ($stmt->execute()) {
                        echo "✅ Database updated for $email\n";
                    } else {
                        echo "❌ DB update failed for $email: " . $stmt->error . "\n";
                    }
                }
            }
        }
        // Log email
        file_put_contents("log.txt", "User email: " . $email . PHP_EOL, FILE_APPEND);
    }
}
?>
