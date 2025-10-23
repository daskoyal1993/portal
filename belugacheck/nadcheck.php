<?php
file_put_contents("log.txt", "Cron job executed at: " . date("Y-m-d H:i:s") . PHP_EOL, FILE_APPEND);

require_once '/home/yourdomain/public_html/config/config.php';
$baseDomain = 'https://yourdomain.com';
$sql = "SELECT * FROM `beluga_user_info` WHERE source = 'nadquiz' AND ghl_tag IS NULL AND (ghl_portal_pushed IS NULL OR ghl_portal_pushed = 0) ORDER BY id DESC LIMIT 5";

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
            $quizData = json_decode($quizRow['questionaire'], true);
        }
        // Construct parameters
        $params = [
            'firstName' => $row['firstName'],
            'lastName'  => $row['lastName'],
            'email'     => $row['email'],
            'phone'     => $row['phone'],
            'dob'       => $row['dob'],
            'shippingAddress1'  => $row['address'],
            'shippingCity'  => $row['city'],
            'shippingState'  => $row['state'],
            'shippingZip'  => $row['zip'],
            'quizDt'    => $quizData,
            'lang'      => $row['lang'] ?? 'en'
        ];
        // Store data in short_urls table
        $uid = substr(md5(uniqid($email, true)), 0, 8);
        $jsonData = json_encode($params);
        $insertShortUrl = $con->prepare("INSERT INTO short_urls (uid, full_data) VALUES (?, ?)");
        $insertShortUrl->bind_param("ss", $uid, $jsonData);
        $insertShortUrl->execute();
        // Generate short link
        $portalLink = "$baseDomain/gonad.php?uid=$uid";
            print_r($jsonData);
         //exit();
        // GHL contact lookup
        $curl = curl_init();
        curl_setopt_array($curl, array(
            CURLOPT_URL => 'https://rest.gohighlevel.com/v1/contacts/lookup?email=' . urlencode($email),
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HTTPHEADER => array(
                'Authorization: Bearer '.$ghkKey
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
                    "GHLCustomFieldID" => $portalLink
                ]
            ];
            $ch = curl_init($updateUrl);
            curl_setopt($ch, CURLOPT_HTTPHEADER, [
                'Authorization: Bearer GHL-Key',
                "Content-Type: application/json"
            ]);
            curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "PUT");
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            $updateResponse = curl_exec($ch);
            $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            curl_close($ch);
            if ($httpCode < 400) {
                echo "✅ Updated portal link for: $email\n";
                $tagPayload = json_encode(["tags" => ["nad-purch-portal-incomplete"]]);
                $tagCurl = curl_init("https://rest.gohighlevel.com/v1/contacts/{$contactId}/tags/");
                curl_setopt_array($tagCurl, [
                    CURLOPT_RETURNTRANSFER => true,
                    CURLOPT_CUSTOMREQUEST => "POST",
                    CURLOPT_POSTFIELDS => $tagPayload,
                    CURLOPT_HTTPHEADER => [
                        'Authorization: Bearer '.$ghkKey,
                        'Content-Type: application/json'
                    ]
                ]);
                $tagResponse = curl_exec($tagCurl);
                curl_close($tagCurl);
                // Update DB flag
                $flag = 'nad-purch-portal-incomplete';
                $updatePass = "UPDATE `beluga_user_info` SET `ghl_tag` = ?, `ghl_portal_pushed` = 1, `ghl_push_at` = NOW() WHERE email = ?";
                $stmt = $con->prepare($updatePass);
                $stmt->bind_param("ss", $flag, $email);
                $stmt->execute();
                echo "✅ Database updated for $email\n";
            }
        }
    }
}
