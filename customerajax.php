<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
ini_set("display_errors", 1);
ini_set("display_startup_errors", 1);
error_reporting(E_ALL);
require_once "./vendor/autoload.php";
require_once "./dbConfig.php";
require "PHPMailer-master/src/Exception.php";
require "PHPMailer-master/src/PHPMailer.php";
require "PHPMailer-master/src/SMTP.php";
use Firebase\JWT\JWT;
use Firebase\JWT\Key;
session_start();
$action = $_POST["action"];
$tableName = "beluga_user_info";
//...

require_once "kkconf.php";
if ($action == 1) {
    $email = $_POST["email"];
    $pass = $_POST["pass"];
    global $con;
    if ($email != "" && $pass != "") {
        $_SESSION["email"] = $email;
        $query = "SELECT * FROM `beluga_user_info` WHERE `email` = ? LIMIT 1";
        $stmt = $con->prepare($query);
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        $currentUserData = [
            "email" => "",
            "firstName" => "",
            "lastName" => "",
            "role" => "",
        ];
        if ($row = $result->fetch_assoc()) {
            if (password_verify($pass, $row["password"])) {
                $currentUserData["email"] = $row["email"];
                $currentUserData["firstName"] = $row["firstName"];
                $currentUserData["lastName"] = $row["lastName"];
                $currentUserData["role"] = $row["role"];
                $currentUserData["consentsSigned"] = $row["consentsSigned"];
                $currentUserData["phone"] = $row["phone"];
                $currentUserData["id"] = $row["id"];
                $currentUserData["status"] = $row["status"];
                $currentUserData["dob"] = $row["dob"];
                $currentUserData["sex"] = $row["sex"];
                if ($currentUserData["status"] == 0) {
                    echo json_encode([
                        "status" => "error",
                        "message" => "This account has been cancelled",
                    ]);
                    return;
                }
                $_SESSION["isLoggedIn"] = true;
                $_SESSION["currentUserData"] = $currentUserData;
                $_SESSION["userData"] = $currentUserData;
                $_SESSION["flashSession"] = json_encode([
                    "type" => "success",
                    "message" => "You are logged in",
                ]);
                $_SESSION["apiUserName"] = $apiUser;
                $_SESSION["apiPassword"] = $apiPass;
                echo json_encode([
                    "status" => "success",
                    "message" => "Logging you in...",
                ]);
            } else {
                echo json_encode([
                    "status" => "error",
                    "message" => "Invalid login credentials",
                ]);
            }
        } else {
            echo json_encode([
                "status" => "error",
                "message" => "Invalid login credentials",
            ]);
        }
        $stmt->close();
    } else {
        echo json_encode([
            "status" => "error",
            "message" => "Invalid login credentials",
        ]);
    }
} elseif ($action == 2) {
    //  Change the Gsuit for the below.
    $email = $_POST["email"];
    $token = getRandomString(20);
    $createdAt = date("Y-m-d H:i:s");
    $query =
        "INSERT INTO `beluga_rest_password` (`email` , `token` , `created_at`) VALUES('" .
        $email .
        "','" .
        $token .
        "','" .
        $createdAt .
        "');";
    if (!mysqli_query($con, $query)) {
        echo json_encode([
            "sttaus" => "error",
            "message" => "Something went wrong",
        ]);
        return;
    }
    try {
        // $to = "saurav.kumar@codeclouds.in";
        $to = $email;
        $subject = "Subject";
        $from = "info@yourdomain.com";
        $message =
            '
        <table cellspacing="0" cellpadding="0" border="0" width="600" style="max-width: 600px; margin: 0 auto; border-collapse: collapse;">
            <tbody>
            <tr>
            <td>
            </td>
            </tr>
            <tr>
            <td height="12">
            <br>
            </td>
            </tr>
            <tr>
            <td>
            <table cellspacing="0" cellpadding="0" border="0" align="center" width="600" style="max-width: 600px; margin: 0 auto; border-collapse: collapse;border: 1px solid rgb(221, 221, 221);">
                <tbody>
                <tr style="background: #e9e9e9;">
                    <td colspan="8">
                        <h4 style="margin-bottom: 0px;padding:5px 10px;font-size: 14px;">Reset Your Password</h4>
                    </td>
                </tr>
                <tr>
                    <td colspan="32">
                        &nbsp;
                    </td>
                </tr>
                <tr>
                    <td colspan="8" style="border-right: 1px solid rgb(221, 221, 221);">
                        <h4 style="margin-bottom: 0px;padding: 0 10px;font-size: 14px;">Please click this <a href="https://saxumdurum.com/new/checkToken.php?token=' .
            $token .
            '" target="_blank">link</a> , to reset your password<span style="font-weight: 100"> </span></h4>
                 <center><p style="color:red">The link is valid for 5 minutes</p></center>
                </td>
                </tr>
                </tbody>
            </table>
            </td>
            </tr>
            </tbody>
        </table>
        ';
        $mail = new PHPMailer(true);
        //$mail->SMTPDebug = 2; // Enable verbose debug output
        $mail->isSMTP(); // Set mailer to use SMTP
        //$mail->Host = "smtp.gmail.com";
        $mail->Host = "localhost";
        $mail->SMTPAuth = false;
        //$mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
        $mail->Username = "info@yourdomain.com";
        $mail->Password = "####";
    
        $mail->Port = 25;
        $mail->setFrom($from);
        $mail->addAddress($to);
        $mail->isHTML(true); // Set email format to HTML
        $mail->Subject = $subject;
        $mail->Body = $message;
        // Disable SSL certificate verification
        $mail->SMTPOptions = [
            "ssl" => [
                "verify_peer" => false,
                "verify_peer_name" => false,
                "allow_self_signed" => true,
            ],
        ];
        $mail->SMTPDebug = 3; // Full debug output
        $mail->Debugoutput = function ($str, $level) {
            echo "Debug level $level: $str\n";
        };
        if ($mail->send()) {
            echo json_encode([
                "status" => "success",
                "message" => "Reset mail has been sent.",
            ]);
        }
    } catch (Exception $e) {
        echo json_encode([
            "status" => "error",
            "message" => "Mail could not be sent. Error: " . $mail->ErrorInfo,
        ]);
    }
} elseif ($action == 3) {
    $requestFor = $_POST["requestFor"];
    $curntemail = $_POST["curntemail"];
    echo returnUserProfile($curntemail);
} elseif ($action == 4) {
    $requestFor = $_POST["requestFor"];
    $firstName = $_POST["firstName"];
    $lastName = $_POST["lastName"];
    $dob = $_POST["dob"];
    $uploadedIdPath = ""; // Initialize variable for the uploaded file path
    //if (checkIfTokenIsAlive() == 1) {
    if (isset($_FILES["file"])) {
        $uploadDir = "uploads/ids/";
        $fileName = basename($_FILES["file"]["name"]);
        $targetFilePath = $uploadDir . $fileName;
        $filePath = "ids/" . $fileName;
        // Move uploaded file to the target directory
        if (move_uploaded_file($_FILES["file"]["tmp_name"], $targetFilePath)) {
            $uploadedIdPath = $filePath; // Store the file path
        } else {
            echo json_encode([
                "status" => "error",
                "message" => "File upload failed.",
            ]);
            exit();
        }
    }
} elseif ($action == 5) {
    $requestFor = $_POST["requestFor"];
    $shippingAddress = $_POST["shippingAddress"];
    //if (checkIfTokenIsAlive() == 1) {
    echo updateUserAddress($shippingAddress);
} elseif ($action == 6) {
    $requestFor = $_POST["requestFor"];
    $ccnum = $_POST["ccnum"];
    $month = $_POST["month"];
    $year = $_POST["year"];
    $paysourceid = $_POST["paysourceid"];
    //if (checkIfTokenIsAlive() == 1) {
    echo updateUserCardDetails($ccnum, $month, $year, $paysourceid);
   
} elseif ($action == 7) {
    $data = [
        "email" => $_POST["email"],
        "firstName" => $_POST["fName"],
        "middleName" => "",
        "lastName" => $_POST["lName"],
        "password" => $_POST["password"],
        "phone" => $_POST["phone"],
        "userStatus" => "Active",
        "isAdmin" => "Yes",
        "userName" => $_POST["fName"] . " " . $_POST["lName"],
        "dob" => $_POST["dob"],
    ];
    if (checkForExistingEmail($_POST["email"]) == true) {
        echo json_encode([
            "status" => "failed",
            "message" => "The email already exists",
        ]);
        return false;
    }
    $_SESSION["userData"] = $data;
    $_SESSION["currentUserData"] = $data;
    $apiKey = "klaviyo API KEY";
    $klaviyoData = [
        "api_key" => $apiKey,
        "profiles" => [
            "0" => [
                "email" => $_POST["email"],
                "first_name" => $_POST["fName"],
                "last_name" => $_POST["lName"],
            ],
        ],
    ];
    $curl = curl_init();
    curl_setopt_array($curl, [
        CURLOPT_URL =>
            "https://a.klaviyo.com/api/v2/list/RRcgNA/members?api_key=" .
            $apiKey,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_CUSTOMREQUEST => "POST",
        CURLOPT_POSTFIELDS => json_encode($klaviyoData),
        CURLOPT_HTTPHEADER => [
            "cache-control: no-cache",
            "content-type: application/json",
        ],
    ]);
    $response = curl_exec($curl);
    echo addNewUser($data);
} elseif ($action == 8) {
    $orderIds = $_POST["orderId"]; // Array of order IDs
    $results = [];
    if (!is_array($orderIds)) {
        $orderIds = [$orderIds]; // Ensure it's an array
    }
    foreach ($orderIds as $orderId) {
        $curl = curl_init();
        curl_setopt_array($curl, [
            CURLOPT_URL =>
                "https://api.konnektive.com/order/query/?loginId=".$apiUser."&password=".$apiPass."&orderId=" .
                urlencode($orderId),
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => "",
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => "POST",
        ]);
        $response = curl_exec($curl);
        curl_close($curl);
        $decodedResponse = json_decode($response, true); // Convert to associative array
        if (
            !isset($decodedResponse["result"]) ||
            $decodedResponse["result"] !== "ERROR"
        ) {
            $results[$orderId] = $decodedResponse; // Store only successful results
        }

        //...get order image...$orderId
                $queryimg = "SELECT `imageUrl`, `imageUrlUpsell` FROM `beluga_order_info` WHERE `orderid`='" . $orderId . "' LIMIT 1";
                $resAlt = mysqli_fetch_assoc(mysqli_query($con, $queryimg));
                $imageUrl = $resAlt['imageUrl'] ?? null;
                $imageUrlUpsell = $resAlt['imageUrlUpsell'] ?? null;
                
                $results[$orderId]['imageUrl'] = $imageUrl;
                $results[$orderId]['imageUrlUpsell'] = $imageUrlUpsell;
    }
    ////..........
    

    // Return JSON response
    echo json_encode($results, JSON_PRETTY_PRINT);
} elseif ($action == 9) {
    $apiUrl = "https://api-staging.belugahealth.com/external/receiveChat";
    // For sending message
    $email = $_SESSION["currentUserData"]["email"];
    $query =
        "SELECT * FROM `beluga_user_info` WHERE `email` = '" .
        $email .
        "' limit 1";
    $result = mysqli_query($con, $query);
    $row = mysqli_fetch_assoc($result);
    $text = mysqli_real_escape_string($con, $_POST["text"]);
    $data = [
        "firstName" => $row["firstName"],
        "lastName" => $row["lastName"],
        "content" => $text,
        "isMedia" => false,
        "masterId" => $row["masterId"],
    ];
    // Send the data to the API
    $apiKeyBeluga = $apiKeyBeluga;
    $response = sendDataToApi($apiUrl, $data, $apiKeyBeluga);
    // Check the API response
    $apiResponse = json_decode($response, true); // Decode the API response to an array
    // Check if the API response contains 'status' 200 and the success message
    if (
        $apiResponse["status"] == 200 &&
        $apiResponse["info"] == "Message received successfully"
    ) {
        // Insert data into the chat_responses table
        $stmt = $conn->prepare(
            "INSERT INTO beluga_doctor_chat_data (firstName, lastName, content, isMedia, masterId, event) VALUES (?, ?, ?, ?, ?, ?)"
        );
        $stmt->bind_param(
            "ssssss",
            $row["firstName"],
            $row["lastName"],
            $text,
            false,
            $row["masterId"],
            PATIENT_CHAT
        );
        if ($stmt->execute()) {
            echo "Data inserted successfully for masterId: " .
                $row["masterId"] .
                "\n";
        } else {
            echo "Error inserting data for masterId: " .
                $row["masterId"] .
                ": " .
                $stmt->error .
                "\n";
        }
        $stmt->close();
    } else {
        echo "Failed to send data for masterId: " .
            $row["masterId"] .
            ". API Response: " .
            $response .
            "\n";
    }
    function sendDataToApi($apiUrl, $data, $apiKeyBeluga)
    {
        // Initialize cURL session
        $ch = curl_init();
        // Set cURL options
        curl_setopt($ch, CURLOPT_URL, $apiUrl);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($data)); // Encode the data array as a query string
        // Set content type to application/x-www-form-urlencoded
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            "Content-Type: application/x-www-form-urlencoded",
            "Authorization: Bearer " . $apiKeyBeluga,
        ]);
        // Execute cURL request and capture response
        $response = curl_exec($ch);
        // Check if cURL encountered an error
        if (curl_errno($ch)) {
            echo "cURL Error: " . curl_error($ch);
        }
        // Close cURL session
        curl_close($ch);
        // Return the response from the API
        return $response;
    }
    
} elseif ($action == 10) {
    $allChats = [];
    $email = $_SESSION["currentUserData"]["email"];
    $query =
        "SELECT * FROM `beluga_user_info` WHERE `email` = '" .
        $email .
        "' limit 1";
    $result = mysqli_query($con, $query);
    $row = mysqli_fetch_assoc($result);
    $mstrid = $row["masterId"];
    $fetchChat =
        "SELECT * FROM `beluga_doctor_chat_data` WHERE `masterId` =  " .
        $mstrid .
        " AND `event` = 'DOCTOR_CHAT' ORDER BY createdAt DESC";
    $chatResult = mysqli_query($con, $fetchChat);
    while ($row = mysqli_fetch_assoc($chatResult)) {
        $data = [
            "id" => $row["id"],
            "message" => $row["content"],
            "sentBy" => $row["textedBy"],
            "date" => $row["createdAt"],
        ];
        if ($row["textedBy"] == "client") {
            $data["textedBy"] =
                $_SESSION["currentUserData"]["firstName"] .
                " " .
                $_SESSION["currentUserData"]["lastName"];
        } else {
            $data["textedBy"] = "Doctor";
        }
        array_push($allChats, $data);
    }
    echo json_encode($allChats);
} elseif ($action == 11) {
    $query = "DELETE FROM `chat_history` WHERE `id` = " . $_POST["id"];
    if (mysqli_query($con, $query)) {
        echo json_encode(["result" => "success"]);
    }
} elseif ($action == 12) {
    // Get the current logged-in doctor's email
    $email = $_SESSION["currentUserData"]["email"];
    // Fetch the current doctor's states (which may be multiple)
    $querys = "SELECT * FROM `user_info` WHERE `email` = '" . $email . "'";
    $resstate = mysqli_fetch_assoc(mysqli_query($con, $querys));
    $currentDocStates = $resstate["state"]; // This is a comma-separated string of states for the doctor
    // Fetch patients who belong to any of the doctor's states
    $query =
        "SELECT * FROM `user_info`
            WHERE `id` != " .
        $_SESSION["currentUserData"]["id"] .
        " AND `role` = 'user'
        AND (FIND_IN_SET(`state`, '" .
        $currentDocStates .
        "') OR `state` = '')";
    $result = mysqli_query($con, $query);
    $allUsers = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $user = [
            "id" => $row["id"],
            "name" => $row["firstName"] . " " . $row["lastName"],
            "email" => $row["email"],
        ];
        array_push($allUsers, $user);
    }
    
    echo json_encode($allUsers);
} elseif ($action == 13) {
    $allChats = [];
    $user_id = $_POST["userId"];
    $user_name = "SELECT * FROM `user_info` WHERE `id`=" . $user_id;
    $res = mysqli_query($con, $user_name);
    while ($row = mysqli_fetch_assoc($res)) {
        $user_name = $row["firstName"] . " " . $row["lastName"];
    }
    $fetchChat =
        "SELECT * FROM `chat_history` WHERE `user_id` =  " .
        $user_id .
        " ORDER BY createdAt DESC";
    $chatResult = mysqli_query($con, $fetchChat);
    while ($row = mysqli_fetch_assoc($chatResult)) {
        $data = [
            "id" => $row["id"],
            "message" => $row["message"],
            "sentBy" => $row["textedBy"],
            "date" => $row["createdAt"],
        ];
        if ($row["textedBy"] == "client") {
            $data["textedBy"] = $user_name;
        } else {
            $data["textedBy"] = "Doctor";
        }
        array_push($allChats, $data);
    }
    echo json_encode($allChats);
} elseif ($action == 14) {
    $id = $_POST["userId"];
    $docid = $_POST["docid"];
    $text = mysqli_real_escape_string($con, $_POST["text"]);
    $chatInsert =
        "INSERT INTO `chat_history` (`user_id`,`message`,`textedBy`,`doc_id`) VALUES(" .
        $id .
        ",'" .
        $text .
        "','doc','" .
        $docid .
        "')";
    if (mysqli_query($con, $chatInsert)) {
        echo json_encode(["status" => "success"]);
    } else {
        echo json_encode(["status" => "error"]);
    }
} elseif ($action == 15) {
    $email = $_SESSION["currentUserData"]["email"];
    $query = "SELECT * FROM `user_info` WHERE `email` = '" . $email . "'";
    $res = mysqli_query($con, $query);
    $userData = [];
    while ($row = mysqli_fetch_assoc($res)) {
        $userData["email"] = $row["email"];
        $userData["password"] = $row["password"];
    }
    if ($userData["password"] != $_POST["oldPassword"]) {
        echo json_encode([
            "status" => "error",
            "message" => "Old Password is not matching",
        ]);
    } else {
        $updatePass =
            "UPDATE `user_info` SET `password` = '" .
            $_POST["newPassword"] .
            "' WHERE email = '" .
            $userData["email"] .
            "'";
        if (mysqli_query($con, $updatePass)) {
            echo json_encode([
                "status" => "success",
                "message" => "Password is updated",
            ]);
        } else {
            echo json_encode([
                "status" => "error",
                "message" => "Something went wrong",
            ]);
        }
    }
} elseif ($action == 16) {
    $reason = str_replace("'", "\'", $_POST["reason"]);
    $reason = str_replace(" ", "%20", $reason);
    $url =
        "https://api.konnektive.com/order/cancel/?loginId=".$apiUser."&password=".$apiPass."&orderId=" .
        $_POST["orderId"] .
        "&cancelReason=" .
        $reason;
    $curl = curl_init();
    curl_setopt_array($curl, [
        CURLOPT_URL => $url,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_ENCODING => "",
        CURLOPT_MAXREDIRS => 10,
        CURLOPT_TIMEOUT => 0,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
        CURLOPT_CUSTOMREQUEST => "POST",
    ]);
    $response = curl_exec($curl);
    curl_close($curl);
    echo $response;
    
} elseif ($action == 17) {
    $email = $_SESSION["resetEmail"];
    $pass = $_POST["newPassword"];
    $hashed_pass = password_hash($pass, PASSWORD_DEFAULT);
    $query =
        "UPDATE `beluga_user_info` SET `password`='" .
        $hashed_pass .
        "' WHERE `email` = '" .
        $email .
        "'";
    mysqli_query($con, $query);
    echo json_encode([
        "status" => "success",
        "message" => "Password is updated",
    ]);
} elseif ($action == 18) {
    global $con;
    $email = $_SESSION["currentUserData"]["email"];
    $ID = isset($_POST["ID"]) ? $_POST["ID"] : "";
    $text = isset($_POST["text"]) ? $_POST["text"] : "";
    $name = isset($_POST["name"]) ? $_POST["name"] : "";
    $createdAt = date("Y-m-d H:i:s");
    $seen = "No";
    //...Insert into DB.......
    $query =
        "INSERT INTO `beluga_customer_chat` (`user_id`, `message`, `createdAt`, `seen`,`textedBy`) VALUES (?, ?, ?, ?, ?)";
    $stmt = $con->prepare($query);
    if (!$stmt) {
        $responsecnsl["status"] = "error";
        $responsecnsl["message"] = "customer_chat Query preparation failed";
        exit();
    }
    $stmt->bind_param("sssss", $ID, $text, $createdAt, $seen, $name);
    // Execute the statement
    if ($stmt->execute()) {
        $responsecnsl["status"] = "success";
        $responsecnsl["message"] = "Data inserted successfully";
    } else {
        $responsecnsl["status"] = "error";
        $responsecnsl["message"] = "Insert failed: " . $stmt->error;
    }
    $stmt->close();
    echo json_encode($responsecnsl);
    //...Insert into DB.......
    $subject = "Subject";
    $to = "info@yourdomain.com";
    $from = $email;
    $message =
        '
                <table cellspacing="0" cellpadding="0" border="0" width="600" style="max-width: 600px; margin: 0 auto; border-collapse: collapse;">
                    <tbody>
                    <tr>
                    <td>
                    </td>
                    </tr>
                    <tr>
                    <td height="12">
                    <br>
                    </td>
                    </tr>
                    <tr>
                    <td>
                    <table cellspacing="0" cellpadding="0" border="0" align="center" width="600" style="max-width: 600px; margin: 0 auto; border-collapse: collapse;border: 1px solid rgb(221, 221, 221);">
                        <tbody>
                        <tr style="">
                         <td colspan="8">
                           <h4 style="margin-bottom: 0px;padding:5px 10px;font-size: 14px;">' .
        $email .
        ' is just tried to contact.</h4>
                                            <p style="padding:5px 10px">Please check the message below</p>
                                <div style="width : 100% ; padding:5px 5px; height : auto ; border-radius:12px;font-weight:bolder" >
                                    Message : ' .
        $_POST["text"] .
        '</div><br>
                         </td>
                        </tr>
                            <tr>
                                <td colspan="32">
                                    &nbsp;
                                </td>
                            </tr>
                            <tr>
                            <td colspan="8" style="border-right: 1px solid rgb(221, 221, 221);">
                           </td>
                            </tr>
                            </tbody>
                        </table>
                        </td>
                        </tr>
                    </tbody>
                </table>
                ';
    $mail = new PHPMailer(true);
    $mail->SMTPDebug = 2; // Enable verbose debug output
    $mail->isSMTP(); // Set mailer to use SMTP
    $mail->Host = "smtp.gmail.com";
    $mail->SMTPAuth = true;
    $mail->Username = "info@yourdomain.com";
    $mail->Password = "####";
    $mail->SMTPSecure = "ssl";
    $mail->Port = 465;
    $mail->setFrom($from);
    $mail->addAddress($to);
    $mail->isHTML(true); // Set email format to HTML
    $mail->Subject = $subject;
    $mail->Body = $message;
    
} elseif ($action == 19) {
    $allUsers = json_decode($_POST["users"], true);
    foreach ($allUsers as $user) {
        $query = "DELETE FROM `chat_history` WHERE `user_id` = '" . $user . "'";
        $deleteUser = "DELETE FROM `user_info` WHERE `id` = '" . $user . "'";
        if (!mysqli_query($con, $query) || !mysqli_query($con, $deleteUser)) {
            echo json_encode([
                "status" => "error",
                "message" => "Something went wrong while deletion",
            ]);
        }
    }
    echo json_encode([
        "status" => "success",
        "message" => "Selected user(s) deleted successfully!",
    ]);
} elseif ($action == 20) {
    header("Content-Type: application/json; charset=UTF-8");
    $query =
        "SELECT * FROM `beluga_user_info` WHERE `id` = '" .
        $_POST["userId"] .
        "'";
    $result = mysqli_fetch_assoc(mysqli_query($con, $query));
    $currdate = date("m/d/y");
    $_SESSION["apiUserName"] = "allum-dev.api";
    $_SESSION["apiPassword"] = "C!SPL20!7";
    $curl = curl_init();
    curl_setopt_array($curl, [
        CURLOPT_URL =>
            "https://api.konnektive.com/order/query/?loginId=" .
            $_SESSION["apiUserName"] .
            "&password=" .
            $_SESSION["apiPassword"] .
            "&startDate=09/09/14&endDate=" .
            $currdate .
            "&emailAddress=" .
            $result["email"],
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_ENCODING => "",
        CURLOPT_MAXREDIRS => 10,
        CURLOPT_TIMEOUT => 0,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
        CURLOPT_CUSTOMREQUEST => "POST",
    ]);
    $response1 = curl_exec($curl);
    curl_close($curl);
    //print_r($response1);
    if (
        $result &&
        isset($result["questionaire"]) &&
        count(json_decode($result["questionaire"], true)) > 0
    ) {
        $questionaire = json_decode($result["questionaire"], true);
        $response1Array = json_decode($response1, true);
        // Get prescription image path from DB
        $prescriptionImage = !empty($result["prescriptionImage"])
            ? $result["prescriptionImage"]
            : "";
        // Construct the full URL if needed (assuming image is stored in `uploads/` directory)
        if (!empty($prescriptionImage)) {
            $prescriptionImage =
                "https://yourdomain.com/new/api/" . $prescriptionImage; // Change domain accordingly
        }
        $response = [
            "status" => "success",
            "message" => $response1Array,
            "data" => $questionaire,
            "firstName" => $result["firstName"],
            "lastName" => $result["lastName"],
            "email" => $result["email"],
            "dateOfBirth" => $result["dob"],
            "uploadedId" => $result["identityVerificationImage"],
            "prescriptionImage" => $prescriptionImage, // Add prescription image to response
        ];
        echo json_encode($response);
    } else {
        echo json_encode([
            "status" => "error",
            "message" => "No questionnaire found",
        ]);
    }
} elseif ($action == 21) {
    $query = "SELECT * FROM `user_info` WHERE `id` = '" . $_POST["email"] . "'";
    $result = mysqli_fetch_assoc(mysqli_query($con, $query));
    if ($result && $result["is_reviewed"] == 0) {
        $to = "doctor@yourdomain.com";
        $subject = "Patient Review Notification";
        $from = "info@yourdomain.com";
        $message =
            '
                <table cellspacing="0" cellpadding="0" border="0" width="600" style="max-width: 600px; margin: 0 auto; border-collapse: collapse;">
              <tbody>
                    <tr>
                    <td>
                  </td>
                </tr>
                 <tr>
                    <td height="12">
                    <br>
                 </td>
                    </tr>
                    <tr>
                    <td>
                    <table cellspacing="0" cellpadding="0" border="0" align="center" width="600" style="max-width: 600px; margin: 0 auto; border-collapse: collapse;border: 1px solid rgb(221, 221, 221);">
                        <tbody>
                        <tr style="background: #e9e9e9;">
                <td colspan="8">
             <h4 style="margin-bottom: 0px;padding:5px 10px;font-size: 14px;">Below Patient Profile is Reviewed By Doctor !</h4>
                            </td>
                        </tr>
                        <tr>
                            <td colspan="32">
                                &nbsp;
                            </td>
                        </tr>
                        <tr>
                            <td colspan="8" style="border-right: 1px solid rgb(221, 221, 221);">
                                <p style="margin-bottom: 0px;padding:5px 10px;font-size: 14px;"> Patient Name: ' .
            $result["firstName"] .
            " " .
            $result["lastName"] .
            ' </p>
                                <p style="margin-bottom: 0px;padding:5px 10px;font-size: 14px;"> Patient DOB: ' .
            $result["dateOfBirth"] .
            ' </p>
                                <p style="margin-bottom: 0px;padding:5px 10px;font-size: 14px;"> Patient Email: ' .
            $result["email"] .
            ' </p>
                            </td>
                        </tr>
                        </tbody>
                    </table>
                    </td>
                    </tr>
                 </tbody>
                </table>
                  ';
        $mail = new PHPMailer(true);
        //$mail->SMTPDebug = 2; // Enable verbose debug output
        $mail->isSMTP(); // Set mailer to use SMTP
        $mail->Host = "smtp.gmail.com";
        $mail->SMTPAuth = true;
        $mail->Username = "info@yourdomain.com";
        $mail->Password = "####";
        $mail->SMTPSecure = "ssl";
        $mail->Port = 465;
        $mail->setFrom($from);
        $mail->addAddress($to);
        $mail->isHTML(true); // Set email format to HTML
        $mail->Subject = $subject;
        $mail->Body = $message;
        if ($mail->send()) {
            $updateQuery =
                "UPDATE `user_info` SET `is_reviewed` = 1 WHERE `id` = '" .
                $_POST["email"] .
                "'";
            if (!mysqli_query($con, $updateQuery)) {
                echo json_encode([
                    "sttaus" => "error",
                    "message" =>
                        "Notification sent successfully but could not able to update the DB",
                ]);
                return;
            }
            echo json_encode([
                "status" => "success",
                "message" => "Notification Sent Successfully!",
            ]);
        }
    } else {
        echo json_encode([
            "status" => "error",
            "message" => "Notification Already Sent!",
        ]);
    }
} elseif ($action == 22) {
    $state = $_POST["state"];
    $patientsQuery = "SELECT id, firstName, lastName FROM user_info WHERE state = '$state' AND role = 'user'";
    $patientsResult = $con->query($patientsQuery);
    if (!$patientsResult) {
        echo json_encode([
            "status" => "error",
            "message" => "Error fetching patients.",
        ]);
        exit();
    }
    $output = "<h2>Patients from {$state}</h2>
                    <table border='1' cellpadding='5' cellspacing='0' style='border-collapse: collapse; width: 100%;'>
                    <thead>
                        <tr><th>Patient Name</th><th>Assigned Doctor</th><th>Action</th></tr>
                    </thead>
                    <tbody>";
    while ($patient = $patientsResult->fetch_assoc()) {
        $patientName = $patient["firstName"] . " " . $patient["lastName"];
        $patientId = $patient["id"];
        // Check if the patient already has an assigned doctor in chat_history
        $assignmentQuery =
            "SELECT `doc_id` FROM `chat_history` WHERE `user_id` = " .
            $patientId .
            " AND `textedBy` = 'doc' ORDER BY createdAt DESC";
        $assignmentResult = $con->query($assignmentQuery);
        $output .= "<tr>
                            <td>{$patientName}</td>
                            <td>";
        if ($assignmentResult->num_rows > 0) {
            // If a doctor is assigned, fetch and display the doctor's name
            $assignmentData = $assignmentResult->fetch_assoc();
            $doctorId = $assignmentData["doc_id"];
            // Fetch doctor's name
            $doctorQuery =
                "SELECT `firstName`, `lastName` FROM `user_info` WHERE `id` = " .
                $doctorId .
                "";
            $doctorResult = $con->query($doctorQuery);
            if ($doctorData = $doctorResult->fetch_assoc()) {
                $doctorName =
                    $doctorData["firstName"] . " " . $doctorData["lastName"];
                $output .= $doctorName;
                // Include the common doctor in the dropdown
                $output .= "<select class='doctorSelect'>
                                    <option value='{$doctorId}'>{$doctorName} (Current)</option>
                                    <option value='8'>Doctor Erwin</option>
                                </select>";
            } else {
                $output .= "Doctor Not Found";
            }
        } else {
            // No doctor assigned in chat_history
            $output .= "No Doctor Assigned";
            // Check for available doctors in the same state
            $doctorQuery = "SELECT `id`, `firstName`, `lastName` FROM `user_info` WHERE FIND_IN_SET('$state', state) AND `role` = 'doc'";
            $doctorResult = $con->query($doctorQuery);
            if ($doctorResult->num_rows > 0) {
                // Fetch doctors from the same state
                $output .= "<select class='doctorSelect'>
                                    <option value=''>Select Doctor</option>";
                while ($doctor = $doctorResult->fetch_assoc()) {
                    $doctorName =
                        $doctor["firstName"] . " " . $doctor["lastName"];
                    $output .= "<option value='{$doctor["id"]}'>{$doctorName}</option>";
                }
                $output .= "</select>";
            } else {
                // If no doctor is available, assign the common doctor with ID 8
                $output .= "<select class='doctorSelect'>
                                    <option value='8'>Doctor Erwin</option>
                                </select>";
            }
        }
        // Action to assign or change doctor
        $output .= "</td>
                            <td>
                                <button class='assignDoctorBtn' data-patient-id='{$patientId}'>Assign/Change Doctor</button>
                            </td>
                        </tr>";
    }
    $output .= "</tbody></table>";
    echo $output;
    exit();
} elseif ($action == 23) {
    //$email = $_SESSION['currentUserData']['email'];
    $patientId = $_POST["patient_id"];
    $doctorId = $_POST["doctor_id"];
    // Fetch the doctor's full name from user_info
    $doctorQuery = "SELECT firstName, lastName FROM user_info WHERE id = '$doctorId'";
    $doctorResult = $con->query($doctorQuery);
    if ($doctorResult->num_rows > 0) {
        $doctorData = $doctorResult->fetch_assoc();
        $doctorName = $doctorData["firstName"] . " " . $doctorData["lastName"];
        // Construct the message with the doctor's name
        $message = "Doctor $doctorName has been assigned to this patient.";
        $createdAt = date("Y-m-d H:i:s");
        // Insert the assignment into chat_history
        $insertQuery =
            "INSERT INTO `chat_history` (`user_id`, `message`, `textedBy`, `doc_id`)
                            VALUES (" .
            $patientId .
            ", '" .
            $message .
            "', 'doc', " .
            $doctorId .
            ")";
        
        if (mysqli_query($con, $insertQuery)) {
            echo json_encode([
                "status" => "success",
                "message" => "Doctor assigned successfully.",
            ]);
        } else {
            echo json_encode([
                "status" => "error",
                "message" => "Error inserting data: " . $con->error,
            ]);
        }
    } else {
        echo json_encode([
            "status" => "error",
            "message" => "Doctor not found.",
        ]);
    }
    exit();
} elseif ($action == 24) {
    $requestFor = $_POST["requestFor"];
    echo returnDoctorProfile();
} elseif ($action == 25) {
    $requestFor = $_POST["requestFor"];
    $state = $_POST["state"];
    echo updateDoctorAddress($state);
    
} elseif ($action == 26) {
    $requestFor = $_POST["requestFor"];
    $firstName = $_POST["firstName"];
    $lastName = $_POST["lastName"];
    $dob = $_POST["dob"];
    updateDoctorProfile($firstName, $lastName, $dob);
} elseif ($action == 27) {
    global $con;
    $requestFor = isset($_POST["requestFor"]) ? $_POST["requestFor"] : "";
    $fname = isset($_POST["fname"])
        ? mysqli_real_escape_string($con, $_POST["fname"])
        : "";
    $lname = isset($_POST["lname"])
        ? mysqli_real_escape_string($con, $_POST["lname"])
        : "";
    $useremail = isset($_POST["useremail"])
        ? mysqli_real_escape_string($con, $_POST["useremail"])
        : "";
    $phno1 = isset($_POST["phno1"]) ? $_POST["phno1"] : "";
    $phno2 = isset($_POST["phno2"]) ? $_POST["phno2"] : "";
    $phno3 = isset($_POST["phno3"]) ? $_POST["phno3"] : "";
    $gender = isset($_POST["gender"])
        ? mysqli_real_escape_string($con, $_POST["gender"])
        : "";
    $userweight = isset($_POST["userweight"])
        ? mysqli_real_escape_string($con, $_POST["userweight"])
        : "";
    $userfeet = isset($_POST["userfeet"]) ? (int) $_POST["userfeet"] : 0;
    $userinch = isset($_POST["userinch"]) ? (int) $_POST["userinch"] : 0;
    // Combine phone number
    $phone = trim($phno1 . "-" . $phno2 . "-" . $phno3, "-");
    // Convert height to inches
    $totalInches = $userfeet * 12 + $userinch;
    $shipData = null;
    $quizData = null;
    $updatedShipData = null;
    $updatedQuizData = null;
    $responsecnsl = [];
    $query = "SELECT * FROM `beluga_order_info` WHERE `email` = ?";
    $stmt = $con->prepare($query);
    if (!$stmt) {
        $responsecnsl["status"] = "error";
        $responsecnsl["message"] = "Query preparation failed";
        
        exit();
    }
    $stmt->bind_param("s", $useremail);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $shipData = $row["shippingDetails"];
        $quizData = $row["questionaire"];
        // Decode shipping details
        $shipDataArray = json_decode($shipData, true);
        if (!is_array($shipDataArray)) {
            $shipDataArray = []; // Fallback to an empty array if decoding fails
        }
        $shipDataArray["firstName"] = $fname;
        $shipDataArray["lastName"] = $lname;
        $shipDataArray["email"] = $useremail;
        $shipDataArray["phone"] = $phone;
        // Decode quiz details
        $quizDataArray = json_decode($quizData, true);
        if (!is_array($quizDataArray)) {
            $quizDataArray = []; // Fallback to an empty array if decoding fails
        }
        $quizDataArray["q1"] = ["What was your gender at birth?" => $gender];
        $quizDataArray["q16a"] = ["Height" => $totalInches];
        $quizDataArray["q16b"] = ["Weight" => $userweight];
        // Encode to JSON and check for errors
        $updatedShipData = json_encode($shipDataArray, JSON_UNESCAPED_SLASHES);
        if ($updatedShipData === false) {
            $responsecnsl["status"] = "error";
            $responsecnsl["message"] = "Failed to encode shipping details";
            
            exit();
        }
        $updatedQuizData = json_encode($quizDataArray, JSON_UNESCAPED_SLASHES);
        if ($updatedQuizData === false) {
            $responsecnsl["status"] = "error";
            $responsecnsl["message"] = "Failed to encode quiz details";
            
            exit();
        }
    }
    // Prepare the update query UPDATE beluga_order_info table...
    $query =
        "UPDATE `beluga_order_info` SET `firstName` = ?, `lastName` = ?, `shippingDetails` = ?, `questionaire` = ? WHERE `email` = ?";
    $stmt = mysqli_prepare($con, $query);
    if (!$stmt) {
        $responsecnsl["status"] = "error";
        $responsecnsl["message"] = "Query preparation failed";
       
        exit();
    }
    // Bind parameters
    mysqli_stmt_bind_param(
        $stmt,
        "sssss",
        $fname,
        $lname,
        $updatedShipData,
        $updatedQuizData,
        $useremail
    );
    // Execute the statement
    if (mysqli_stmt_execute($stmt)) {
        $responsecnsl["status"] = "success";
        $responsecnsl["message"] =
            "User profile and questionnaire updated successfully";
        
    } else {
        $responsecnsl["status"] = "error";
        $responsecnsl["message"] = "Failed to update user profile";
        
    }
    //.... UPDATE beluga_user_info table..
    $query_user =
        "SELECT * FROM `beluga_user_info` WHERE `email` = '" .
        $useremail .
        "' limit 1";
    $result = mysqli_query($con, $query_user);
    $row = mysqli_fetch_assoc($result);
    $mstrid = $row["masterId"];
    $query2 =
        "UPDATE `beluga_user_info` SET `firstName` = ?, `lastName` = ?, `phone` = ? WHERE `email` = ?";
    $stmt2 = mysqli_prepare($con, $query2);
    if (!$stmt2) {
        $responsecnsl["status"] = "error";
        $responsecnsl["message"] = "Query smt2 preparation failed";
        
        exit();
    }
    mysqli_stmt_bind_param($stmt2, "ssss", $fname, $lname, $phone, $useremail);
    //...........
    if (mysqli_stmt_execute($stmt2)) {
        $responsecnsl["status"] = "success";
        $responsecnsl["message"] =
            "User profile and questionnaire updated at user_info successfully";
       
        //New addition to update firstname lastname in Beluga
        // Prepare API request data
        $apiUrl = "https://api-staging.belugahealth.com/external/patientName";
        $api_key = $apiKeyBeluga;
        $postData = [
            "masterId" => $mstrid,
            "firstName" => $fname,
            "lastName" => $lname,
        ];
        // Convert data to JSON
        $jsonData = json_encode($postData);
        // Initialize cURL
        $ch = curl_init($apiUrl);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            "Authorization: Bearer $api_key",
            "Content-Type: application/json",
        ]);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $jsonData);
        // Execute cURL request
        $apiResponse = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        // Check if the request was successful
        if ($httpCode === 200) {
            $responsecnsl["status"] = "success";
            $responsecnsl["message"] = "Beluga API updated successfully";
            $responsecnsl["response"] = json_decode($apiResponse, true);
           
        } else {
            $responsecnsl["status"] = "error";
            $responsecnsl["message"] = "Failed to update Beluga API";
            $responsecnsl["response"] = $apiResponse;
            
        }
        // Close cURL session
        curl_close($ch);
    } else {
        $responsecnsl["status"] = "error";
        $responsecnsl["message"] = "Failed to update user profile at user_info";
       
    }
    // Close the statement
    mysqli_stmt_close($stmt);
    echo json_encode($responsecnsl);
} elseif ($action == 28) {
    $street = isset($_POST["street"])
        ? mysqli_real_escape_string($con, $_POST["street"])
        : "";
    $city = isset($_POST["city"])
        ? mysqli_real_escape_string($con, $_POST["city"])
        : "";
    $state = isset($_POST["state"])
        ? mysqli_real_escape_string($con, $_POST["state"])
        : "";
    $country = isset($_POST["country"]) ? $_POST["country"] : "";
    $zip = isset($_POST["zip"]) ? $_POST["zip"] : "";
    $email = isset($_POST["email"]) ? $_POST["email"] : "";
    $updatedShipData = null;
    $query = "SELECT * FROM `beluga_order_info` WHERE `email` = ?";
    $stmt = $con->prepare($query);
    if (!$stmt) {
        echo json_encode([
            "status" => "error",
            "message" => "Query preparation failed: " . mysqli_error($con),
        ]);
        exit();
    }
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $shipData = $row["shippingDetails"];
        $quizData = $row["questionaire"];
        // Decode shipping details
        $shipDataArray = json_decode($shipData, true);
        if (!is_array($shipDataArray)) {
            $shipDataArray = []; // Fallback to an empty array if decoding fails
        }
        $shipDataArray["shippingAddress1"] = $street;
        $shipDataArray["shippingZip"] = $zip;
        $shipDataArray["shippingCity"] = $city;
        $shipDataArray["shippingState"] = $state;
        $shipDataArray["shippingCountry"] = $country;
        $updatedShipData = json_encode($shipDataArray, JSON_UNESCAPED_SLASHES);
        if ($updatedShipData === false) {
            echo json_encode([
                "status" => "error",
                "message" =>
                    "Failed to encode shipping details: " .
                    json_last_error_msg(),
            ]);
            exit();
        }
    }
    //new logic to update adress reviewed by admin
    $updateaddradm =
        "UPDATE `beluga_user_info` SET `is_reviewed` = 1, `updatesShippingAddress`  = '" .
        $updatedShipData .
        "' WHERE `email` = '" .
        $email .
        "'";
    if (!mysqli_query($con, $updateaddradm)) {
        echo json_encode([
            "status" => "error",
            "message" => "Address updation failed",
        ]);
        return;
    } else {
        echo json_encode([
            "status" => "success",
            "message" => "Address updation to be reviwed by Admin",
        ]);
    }
    die();
              "Failed to update user profile at user_info: " .
    
    //...........
    // Close the statement
    //mysqli_stmt_close($stmt);
} elseif ($action == 29) {
    //...update password.....
    $updatedPass = isset($_POST["updatedPass"])
        ? mysqli_real_escape_string($con, $_POST["updatedPass"])
        : "";
    $updatedConfPass = isset($_POST["updatedConfPass"])
        ? mysqli_real_escape_string($con, $_POST["updatedConfPass"])
        : "";
    $email = isset($_POST["email"])
        ? mysqli_real_escape_string($con, $_POST["email"])
        : "";
    $hashed_Updatedpass = password_hash($updatedPass, PASSWORD_DEFAULT);
    if ($updatedPass === $updatedConfPass) {
        $query =
            "UPDATE `beluga_user_info` SET `password` = ? WHERE `email` = ?";
        $stmt = mysqli_prepare($con, $query);
        if (!$stmt) {
            echo json_encode([
                "status" => "error",
                "message" =>
                    "Password Query preparation failed: " . mysqli_error($con),
            ]);
            exit();
        }
        // Bind parameters
        mysqli_stmt_bind_param($stmt, "ss", $hashed_Updatedpass, $email);
        // Execute the statement
        if (mysqli_stmt_execute($stmt)) {
            echo json_encode([
                "status" => "success",
                "message" => "Password updated successfully",
            ]);
        } else {
            echo json_encode([
                "status" => "error",
                "message" =>
                    "Failed to update user password: " .
                    mysqli_stmt_error($stmt),
            ]);
        }
    } else {
        echo json_encode([
            "status" => "error",
            "message" => "Password and confirm Password is not same.",
        ]);
        exit();
    }
} elseif ($action == 30) {
    global $con;
    $customerId = isset($_POST["customerId"]) ? $_POST["customerId"] : "";
    $orderid = isset($_POST["orderid"]) ? $_POST["orderid"] : "";
    $purchaseId = isset($_POST["purchaseId"]) ? $_POST["purchaseId"] : "";
    $curl1 = curl_init();
    curl_setopt_array($curl1, [
        CURLOPT_URL =>
            "https://api.konnektive.com/purchase/cancel/?loginId=".$apiUser."&password=".$apiPass."&fullRefund=false&priorToNextBill=true&purchaseId=" .
            $purchaseId .
            "&cancelReason=Do+not+receive+product",
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_ENCODING => "",
        CURLOPT_MAXREDIRS => 10,
        CURLOPT_TIMEOUT => 0,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
        CURLOPT_CUSTOMREQUEST => "POST",
    ]);
    $response1 = curl_exec($curl1);
    curl_close($curl1);
    //echo $response1;
    if ($response1) {
        $responseData = json_decode($response1, true);
        if (
            isset($responseData["result"]) &&
            $responseData["result"] === "SUCCESS"
        ) {
            echo json_encode([
                "status" => "success",
                "message" => "Subscription cancelled successfully.",
            ]);
        } else {
            echo json_encode([
                "status" => "error",
                "message" =>
                    $responseData["message"] ??
                    "Failed to cancel subscription.",
            ]);
        }
    } else {
        echo json_encode([
            "status" => "error",
            "message" => "API request failed. No response received.",
        ]);
    }
} elseif ($action == 31) {
    global $con;
    $loginId = "cispl-dev-api-user";
    $password = "C!SPL2024";
    $customeremail = isset($_POST["customeremail"])
        ? $_POST["customeremail"]
        : "";
    $currdate = date("m/d/y");
    $url =
        "https://api.konnektive.com/customer/query/?startDate=09/09/14&endDate=" .
        $currdate .
        "&loginId=".$apiUser."&password=".$apiPass."&emailAddress=" .
        urlencode($customeremail);
    echo $respnce = getCurlresponse($url);
} elseif ($action == 32) {
    global $con;
    $clientID = isset($_POST["clientID"]) ? $_POST["clientID"] : "";
    $cardinputValue = isset($_POST["cardinputValue"])
        ? $_POST["cardinputValue"]
        : "";
    $mnthselectedValue = isset($_POST["mnthselectedValue"])
        ? $_POST["mnthselectedValue"]
        : "";
    $yearselectedValue = isset($_POST["yearselectedValue"])
        ? $_POST["yearselectedValue"]
        : "";
    $paySourceId = isset($_POST["paySourceId"]) ? $_POST["paySourceId"] : "";
    $ccUrl =
        "https://api.konnektive.com/customer/cardupdate/?loginId=".$apiUser."&password=".$apiPass."&paySourceId=" .
        $paySourceId .
        "&cardNumber=" .
        $cardinputValue .
        "&cardMonth=" .
        $mnthselectedValue .
        "&cardYear=" .
        $yearselectedValue;
    echo $respnce = getCurlresponse($ccUrl);
} elseif ($action == 33) {
    global $con;
    $allOrder = [];
    $key = 1;
    $currentdate = date("m/d/y");
    $customerid = isset($_POST["customerid"]) ? $_POST["customerid"] : "";
    $customeremail = isset($_POST["customeremail"])
        ? $_POST["customeremail"]
        : "";
    $query = "SELECT * FROM `beluga_order_info` WHERE `email` = ?";
    $stmt = $con->prepare($query);
    $stmt->bind_param("s", $customeremail);
    $stmt->execute();
    $result = $stmt->get_result();
    while ($row = $result->fetch_assoc()) {
        $orderID = $row["orderid"];
        $allOrder[] = $orderID;
    }
    foreach ($allOrder as $orderId) {
        $curl = curl_init();
        curl_setopt_array($curl, [
            CURLOPT_URL =>
                "https://api.konnektive.com/transactions/query/?loginId=".$apiUser."&password=".$apiPass."&txnType=SALE&customerId=" .
                $customerid .
                "&emailAddress=" .
                $customeremail .
                "&responseType=SUCCESS&startDate=09/09/14&endDate=" .
                $currentdate .
                "&orderId=" .
                urlencode($orderId),
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => "",
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => "POST",
        ]);
        $response = curl_exec($curl);
        curl_close($curl);
        $responses[] = json_decode($response, true);
    }
    echo json_encode($responses);
} elseif ($action == 34) {
    global $con;
    $fetchUserId = isset($_POST["fetchUserId"]) ? $_POST["fetchUserId"] : "";
    $seen = 'Yes';
    $query2 = "UPDATE `beluga_customer_chat` SET `seen` = ? WHERE `user_id` = ?";
    $stmt2 = mysqli_prepare($con, $query2);
    if (!$stmt2) {
        
        exit();
    }
    mysqli_stmt_bind_param($stmt2, "ss", $seen, $fetchUserId); // now both parameters are variables
    if (mysqli_stmt_execute($stmt2)) {
        
    } else {
        
    }
    //.......................

    $supportchatdata = [];
   
    $query =
        "SELECT * FROM `beluga_customer_chat` WHERE `user_id` = '" .
        $fetchUserId .
        "' OR `inresponce` = '" .
        $fetchUserId .
        "'";
    $result = mysqli_query($con, $query);
   // $supportchatdata = [];
    if ($result && mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
            //$supportchatdata[] = $row;
            array_push($supportchatdata, $row);
        }
    } else {
        $supportchatdata = [];
    }

// new change to include provider chats too
 $query1 =
        "SELECT * FROM `beluga_custom_doctor_chat` WHERE `user_id` = '" .
        $fetchUserId .
        "' OR `inresponce` = '" .
        $fetchUserId .
        "'";
    $result1 = mysqli_query($con, $query1);
   // $supportchatdata = [];
    if ($result1 && mysqli_num_rows($result1) > 0) {
        while ($row1 = mysqli_fetch_assoc($result1)) {
             array_push($supportchatdata, $row1);
            //$supportchatdata[] = $row1;
        }
    } else {
        //$supportchatdata = [];
    }


    echo json_encode($supportchatdata);
} elseif ($action == 35) {
    global $con;
    $fetchUserId = isset($_POST["fetchUserId"]) ? $_POST["fetchUserId"] : "";
    $chatreplyVal = isset($_POST["chatreplyVal"]) ? $_POST["chatreplyVal"] : "";
    $createdAt = date("Y-m-d H:i:s");
    $seen = "Yes";
    $name = "Support";
    $query = "INSERT INTO `beluga_customer_chat` (`message`, `createdAt`, `seen`,`textedBy`,`inresponce`) VALUES (?, ?, ?, ?, ?)";
    $stmt = $con->prepare($query);
    if (!$stmt) {
        $responsecnsl["status"] = "error";
        $responsecnsl["message"] = "customer_chat Query preparation failed";
        exit();
    }
    $stmt->bind_param(
        "sssss",
        $chatreplyVal,
        $createdAt,
        $seen,
        $name,
        $fetchUserId
    );
    // Execute the statement
    if ($stmt->execute()) {
        $responsecnsl["status"] = "success";
        $responsecnsl["message"] = "Data inserted successfully";

$responsecnsl["html"] = '
   <div class="chat-message support">
      <div class="chat-bubble bg-light text-dark p-2 rounded mb-2">
         <strong>Support:</strong> ' . htmlspecialchars($chatreplyVal) . '
         <br><small>' . date("g:i A", strtotime($createdAt)) . '</small>
      </div>
   </div>';

    } else {
        $responsecnsl["status"] = "error";
        $responsecnsl["message"] = "Insert failed: " . $stmt->error;
    }
    //........second update..
    $query = "
      UPDATE `beluga_customer_chat`
      SET `seen` = ?
      WHERE `id` = (
        SELECT id FROM (
          SELECT id FROM `beluga_customer_chat`
          WHERE `user_id` = ?
          ORDER BY `id` DESC
          LIMIT 1
        ) as sub
      )
    ";
    $stmt = $con->prepare($query);
    $stmt->bind_param("si", $seen, $fetchUserId); // "s" = string, "i" = integer
    $stmt->execute();
    if ($stmt->affected_rows > 0) {
        echo "Row(s) updated successfully.";
    } else {
        echo "No rows updated or user not found.";
    }
    $stmt->close();
    echo json_encode($responsecnsl);
} elseif ($action == 36) {
    global $con;
    $currPdate = date("m/d/y");
    $puserId = isset($_POST["puserId"]) ? $_POST["puserId"] : "";
    $pemail = isset($_POST["pemail"]) ? $_POST["pemail"] : "";
    $profileuserID = isset($_POST["profileuserID"]) ? $_POST["profileuserID"] : "";
    $profileurl =
        "https://api.konnektive.com/customer/query/?loginId=" .
        $apiUser .
        "&password=" .
        $apiPass .
        "&startDate=09/09/14&endDate=" .
        $currPdate .
        "&emailAddress=" .
        $pemail;
    $respnceProfile = getCurlresponse($profileurl);
    $customerdata = json_decode($respnceProfile, true);
    $customerId = $firstName = $lastName = $phoneNumber = $emailAddress = "";
    if (
        isset($customerdata["message"]["data"]) &&
        is_array($customerdata["message"]["data"]) &&
        count($customerdata["message"]["data"]) > 0
    ) {
        $customer = $customerdata["message"]["data"][0];
        $customerId = isset($customer["customerId"])
            ? $customer["customerId"]
            : "";
        $firstName = isset($customer["firstName"])
            ? $customer["firstName"]
            : "";
        $lastName = isset($customer["lastName"]) ? $customer["lastName"] : "";
        $phoneNumber = isset($customer["phoneNumber"])
            ? $customer["phoneNumber"]
            : "";
        $emailAddress = isset($customer["emailAddress"])
            ? $customer["emailAddress"]
            : "";
    }
    //...query transaction..
    foreach ($profileuserID as $orderId) {
        $queryorder = "https://api.konnektive.com/order/query/?loginId=".$apiUser."&password=".$apiPass."&emailAddress=".$pemail."&customerId=".$customerId."&includeCustomFields=1&orderId=" .urlencode($orderId);
        $allorder = getCurlresponse($queryorder);
        $allorder = json_decode($allorder, true);
    }
    $alltranscURL =
        "https://api.konnektive.com/transactions/query/?loginId=".$apiUser."&password=".$apiPass."&txnType=SALE&customerId=" .
        $customerId .
        "&emailAddress=" .
        $pemail .
        "&responseType=SUCCESS&startDate=09/09/14&endDate=" .
        $currPdate;
    $allTran = getCurlresponse($alltranscURL);
    $allTran = json_decode($allTran, true);
    $response = [
        "customer" => [
            "customerId" => $customerId,
            "firstName" => $firstName,
            "lastName" => $lastName,
            "phoneNumber" => $phoneNumber,
            "emailAddress" => $emailAddress,
        ],
    ];
    if (!empty($allTran)) {
        $response["transactions"] = $allTran;
    }
    //.........
    if (!empty($allorder)) {
        $response["allorder"] = $allorder;
    }
    // Output as JSON
    header("Content-Type: application/json");
    echo json_encode($response);
    //echo json_encode($allTran);
} elseif ($action == 37) {
    $requestFor = $_POST["requestFor"];
    $shippingAddress = $_POST["shippingAddress"];
    $usrEmail = $_POST["userEmail"];
    //if (checkIfTokenIsAlive() == 1) {
    echo updateUserAddress($shippingAddress);
} elseif ($action == 38) {
    $street = isset($_POST["street"])
        ? mysqli_real_escape_string($con, $_POST["street"])
        : "";
    $city = isset($_POST["city"])
        ? mysqli_real_escape_string($con, $_POST["city"])
        : "";
    $state = isset($_POST["state"])
        ? mysqli_real_escape_string($con, $_POST["state"])
        : "";
    $country = isset($_POST["country"]) ? $_POST["country"] : "";
    $zip = isset($_POST["zip"]) ? $_POST["zip"] : "";
    $email = isset($_POST["email"]) ? $_POST["email"] : "";
    $updatedShipData = null;
    $query = "SELECT * FROM `beluga_order_info` WHERE `email` = ?";
    $stmt = $con->prepare($query);
    if (!$stmt) {
        echo json_encode([
            "status" => "error",
            "message" => "Query preparation failed: " . mysqli_error($con),
        ]);
        exit();
    }
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $shipData = $row["shippingDetails"];
        $quizData = $row["questionaire"];
        // Decode shipping details
        $shipDataArray = json_decode($shipData, true);
        if (!is_array($shipDataArray)) {
            $shipDataArray = []; // Fallback to an empty array if decoding fails
        }
        $shipDataArray["shippingAddress1"] = $street;
        $shipDataArray["shippingZip"] = $zip;
        $shipDataArray["shippingCity"] = $city;
        $shipDataArray["shippingState"] = $state;
        $shipDataArray["shippingCountry"] = $country;
        $updatedShipData = json_encode($shipDataArray, JSON_UNESCAPED_SLASHES);
        if ($updatedShipData === false) {
            echo json_encode([
                "status" => "error",
                "message" =>
                    "Failed to encode shipping details: " .
                    json_last_error_msg(),
            ]);
            exit();
        }
    }
    //new logic to update adress reviewed by admin
    $updateaddradm =
        "UPDATE `beluga_user_info` SET `is_reviewed` = 0  WHERE `email` = '" .
        $email .
        "'";
    if (!mysqli_query($con, $updateaddradm)) {
        echo json_encode([
            "status" => "error",
            "message" => "Address approval failed",
        ]);
        return;
    } else {
        echo json_encode([
            "status" => "success",
            "message" => "Shipping address approved by Admin",
        ]);
    }
    // Prepare the update query
    $query =
        "UPDATE `beluga_order_info` SET `shippingDetails` = ? WHERE `email` = ?";
    $stmt = mysqli_prepare($con, $query);
    if (!$stmt) {
        echo json_encode([
            "status" => "error",
            "message" => "Query preparation failed: " . mysqli_error($con),
        ]);
        exit();
    }
    // Bind parameters
    mysqli_stmt_bind_param($stmt, "ss", $updatedShipData, $email);
    // Execute the statement
    if (mysqli_stmt_execute($stmt)) {
        echo json_encode([
            "status" => "success",
            "message" => "address updated successfully",
        ]);
    } else {
        echo json_encode([
            "status" => "error",
            "message" =>
                "Failed to update user address: " . mysqli_stmt_error($stmt),
        ]);
    }
    //.........
    //.... UPDATE beluga_user_info table..
    $query2 =
        "UPDATE `beluga_user_info` SET `address` = ?, `city` = ?, `state` = ?, `zip` = ? WHERE `email` = ?";
    $stmt2 = mysqli_prepare($con, $query2);
    if (!$stmt2) {
        echo json_encode([
            "status" => "error",
            "message" => "Query smt2 preparation failed: " . mysqli_error($con),
        ]);
        exit();
    }
    mysqli_stmt_bind_param(
        $stmt2,
        "sssss",
        $street,
        $city,
        $state,
        $zip,
        $email
    );
    //...........
    if (mysqli_stmt_execute($stmt2)) {
        echo json_encode([
            "status" => "success",
            "message" =>
                "User profile and questionnaire updated at user_info successfully",
        ]);
    } else {
        echo json_encode([
            "status" => "error",
            "message" =>
                "Failed to update user profile at user_info: " .
                mysqli_stmt_error($stmt),
        ]);
    }
    //...........
    // Close the statement
    mysqli_stmt_close($stmt);
} elseif ($action == 39) {
    global $con;
    $alluserId = isset($_POST["alluserId"]) ? $_POST["alluserId"] : "";
    $seen ="No";
    $query = "SELECT COUNT(*) as total FROM `beluga_customer_chat` WHERE `user_id` = ? AND `seen` = ?";
    $stmt = $con->prepare($query);
    $stmt->bind_param("is", $alluserId, $seen);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
    // Output the total
    echo $row['total'];
} elseif ($action == 40) {
    global $con;
    $requestFor = isset($_POST["requestFor"]) ? $_POST["requestFor"] : "";
    $camPID = isset($_POST["camPID"]) ? $_POST["camPID"] : "";
    $billmnth = isset($_POST["billmnth"]) ? $_POST["billmnth"] : "";
    $billday = isset($_POST["billday"]) ? $_POST["billday"] : "";
    $billyear = isset($_POST["billyear"]) ? $_POST["billyear"] : "";
    $daysinterval = isset($_POST["daysinterval"]) ? $_POST["daysinterval"] : "";
    $billprice = isset($_POST["billprice"]) ? $_POST["billprice"] : "";
    $shippingPrice = isset($_POST["shippingPrice"]) ? $_POST["shippingPrice"] : "";
    $updatePurchaseVal = isset($_POST["updatePurchaseVal"]) ? $_POST["updatePurchaseVal"] : "";
    $nextBillDate=$billmnth."/".$billday."/".$billyear;
    $subUpdateUrl =
        "https://api.konnektive.com/purchase/update/?loginId=" .$apiUser ."&password=" .$apiPass ."&purchaseId=" .$updatePurchaseVal."&productId=".$camPID."&nextBillDate=".$nextBillDate."&price=".$billprice."&shippingPrice=".$shippingPrice."&billingIntervalDays=".$daysinterval;
    echo $respncesubUpdte = getCurlresponse($subUpdateUrl);
} elseif ($action == 41) {
    global $con;
    $selectedapprovedValue = isset($_POST["selectedapprovedValue"]) ? $_POST["selectedapprovedValue"] : "";
    $choosedUserEmail = isset($_POST["choosedUserEmail"]) ? $_POST["choosedUserEmail"] : "";
    $query2 = "UPDATE `beluga_user_info` SET `prescriptionApproved` = ? WHERE `email` = ?";
    $stmt2 = mysqli_prepare($con, $query2);
    if (!$stmt2) {
        echo json_encode([
            "status" => "error",
            "message" => "Query stmt2 preparation failed: " . mysqli_error($con),
        ]);
        exit();
    }
    mysqli_stmt_bind_param($stmt2, "ss", $selectedapprovedValue, $choosedUserEmail);
    if (mysqli_stmt_execute($stmt2)) {
        echo json_encode([
            "status" => "success",
            "message" => $selectedapprovedValue,
        ]);
    } else {
        echo json_encode([
            "status" => "error",
            "message" => "Failed to update prescription: " . mysqli_stmt_error($stmt2),
        ]);
    }
} elseif ($action == 42) {
     header("Content-Type: application/json; charset=UTF-8");
    // First query from beluga_user_info
    $query = "SELECT * FROM `beluga_user_info` WHERE `id` = '" . $_POST["userId"] . "'";
    $result = mysqli_fetch_assoc(mysqli_query($con, $query));
    // echo "<pre>";
    // print_r($result);
    // echo "</pre>";
    $questionaire = [];
    $source = 'beluga_user_info';
    $currdate = date("m/d/y");
     $_SESSION["apiUserName"] = "allum-dev.api";
        $_SESSION["apiPassword"] = "C!SPL20!7";
        $curl = curl_init();
        curl_setopt_array($curl, [
            CURLOPT_URL =>
                "https://api.konnektive.com/order/query/?loginId=".$apiUser."&password=".$apiPass."&startDate=09/09/14&endDate=" .
                $currdate .
                "&emailAddress=" .
                $result["email"],
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => "",
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => "POST",
        ]);
        $response1 = curl_exec($curl);
        curl_close($curl);
    if ($result && isset($result["questionaire"]) && count(json_decode($result["questionaire"], true)) > 0) {
        $questionaire = json_decode($result["questionaire"], true);
    } else {
        // Second query fallback to another table
        $fallbackQuery = "SELECT * FROM `beluga_order_info` WHERE `email` = '" . $result["email"] . "'";
        $fallbackResult = mysqli_fetch_assoc(mysqli_query($con, $fallbackQuery));
    //Restore the details from beluga user info table
            $originalDob = $result["dob"] ?? '';
            $originalidverfiimg = $result["identityVerificationImage"] ?? '';
        if ($fallbackResult && isset($fallbackResult["questionaire"]) && count(json_decode($fallbackResult["questionaire"], true)) > 0) {
            $questionaire = json_decode($fallbackResult["questionaire"], true);
            $result = $fallbackResult;
            $result["dob"] = $originalDob; // Restore dob from original result
            $result["identityVerificationImage"] = $originalidverfiimg; // Restore identity image from original result
            $source = 'beluga_order_info';
        }
    }
    if (!empty($questionaire)) {

         $questionaireAllOptions = [];

    if (isset($result['questionaireoptions']) && !empty($result['questionaireoptions'])) {
        $decodedOptions = json_decode($result['questionaireoptions'], true);
        if (json_last_error() === JSON_ERROR_NONE) {
            $questionaireAllOptions = $decodedOptions;
        }
    }

        $response1Array = json_decode($response1 ?? '[]', true);
        $prescriptionImage = !empty($result["prescriptionImage"]) ? "https://yourdomain.com/new/api/" . $result["prescriptionImage"] : "";
        echo json_encode([
            "status" => "success",
            "message" => $response1Array,
            "data" => $questionaire,
            "allOptions" => $questionaireAllOptions,
            "firstName" => $result["firstName"],
            "lastName" => $result["lastName"],
            "email" => $result["email"],
            "dateOfBirth" => $result["dob"] ?? '',
            "uploadedId" => $result["identityVerificationImage"] ?? '',
            "prescriptionImage" => $prescriptionImage,
            //"userType" => $result["userType"],
            "source" => $source // Optional: helpful for debugging
        ]);
    } else {
        echo json_encode([
            "status" => "error",
            "message" => "No questionnaire found"
        ]);
    }
} elseif ($action == 43) {
     global $con;
    $userID = isset($_POST["userID"]) ? $_POST["userID"] : "";
    $userEmail = isset($_POST["userEmail"]) ? $_POST["userEmail"] : "";
    $userAddress = isset($_POST["useradress"]) ? $_POST["useradress"] : "";
    $userCity = isset($_POST["usercity"]) ? $_POST["usercity"] : "";
    $userState = isset($_POST["userstate"]) ? $_POST["userstate"] : "";
    $userZip = isset($_POST["userzip"]) ? $_POST["userzip"] : "";
    $userCountry = isset($_POST["usercuntry"]) ? $_POST["usercuntry"] : "";
    //...............
    $CusfirstName = isset($_POST["CusfirstName"]) ? $_POST["CusfirstName"] : "";
    $CuslastName = isset($_POST["CuslastName"]) ? $_POST["CuslastName"] : "";
    // Prepare and execute the update query
    $query = "UPDATE `beluga_user_info` SET `address` = ?, `city` = ?, `state` = ?, `zip` = ? WHERE `email` = ?";
    $stmt = mysqli_prepare($con, $query);
    if (!$stmt) {
        $responsecnsl["status"] = "error";
        $responsecnsl["message"] = "Query preparation failed";
        echo json_encode($responsecnsl);
        exit();
    }
    mysqli_stmt_bind_param($stmt, "sssss", $userAddress, $userCity, $userState, $userZip, $userEmail);
    if (mysqli_stmt_execute($stmt)) {
        $responsecnsl["status"] = "success";
        $responsecnsl["message"] = "User profile updated successfully";
    } else {
        $responsecnsl["status"] = "error";
        $responsecnsl["message"] = "Failed to update user profile";
    }
    //.....................
    $customerData = [
        "firstName" => $CusfirstName,
        "lastName" => $CuslastName,
        "email" => $userEmail,
        "shippingAddress1" => $userAddress,
        "shippingZip" => $userZip,
        "shippingCity" => $userCity,
        "shippingState" => $userState,
        "shippingCountry" => $userCountry,
        "billingSameAsShipping" => 1 // hardcoded as in your example
    ];
    $shippingDetailsJson = json_encode($customerData);
    $query1 = "UPDATE `beluga_order_info` SET `shippingDetails` = ? WHERE `email` = ?";
    $stmt1 = mysqli_prepare($con, $query1);
    if (!$stmt1) {
        echo json_encode(["status" => "error", "message" => "Query preparation failed"]);
        exit();
    }
    mysqli_stmt_bind_param($stmt1, "ss", $shippingDetailsJson, $userEmail);
    if (mysqli_stmt_execute($stmt1)) {
    } else {
    }
    echo json_encode($responsecnsl);
} elseif ($action == 44) {
    global $con;
    $selectedPrescriptionValue = isset($_POST["selectedPrescriptionValue"]) ? $_POST["selectedPrescriptionValue"] : "";
    if (!empty($selectedPrescriptionValue)) {
        $stmt = $con->prepare("SELECT `medication_name` FROM beluga_custom_pharmacy WHERE pharmacy_name = ?");
        $stmt->bind_param("s", $selectedPrescriptionValue);
        $stmt->execute();
        $stmt->bind_result($medicationName);
        $medications = [];
        while ($stmt->fetch()) {
            $medications[] = $medicationName;
        }
        $stmt->close();
        // Remove duplicates and reindex array
        $medications = array_values(array_unique($medications));
        // Return JSON
        //header('Content-Type: application/json');
        echo json_encode($medications);
    } else {
        echo json_encode([]);
    }
} elseif ($action == 45) {
    global $con;
    $medicationVal = isset($_POST["medicationVal"]) ? $_POST["medicationVal"] : ""; // medication
    $pharmacySelected = isset($_POST["pharmacySelected"]) ? $_POST["pharmacySelected"] : ""; //pharmacy
    //need to return matched strength

    $stmt = $con->prepare("SELECT `strength` FROM beluga_custom_pharmacy WHERE pharmacy_name = ? AND medication_name = ?");
    $stmt->bind_param("ss", $pharmacySelected,$medicationVal);
    $stmt->execute();
    $stmt->bind_result($strengthName);
    $strength = []; // Initialize array to hold results
    while ($stmt->fetch()) {
        $strength[] = $strengthName; // Add each result to the array
    }
    echo json_encode($strength);
    $stmt->close();
} elseif ($action == 46) {
    global $con;
    $medstatus = isset($_POST["medstatus"]) ? $_POST["medstatus"] : "";
    $prescription_mode_val = isset($_POST["prescription_mode_val"]) ? $_POST["prescription_mode_val"] : "";
    $medicationSelect_val = isset($_POST["medicationSelect_val"]) ? $_POST["medicationSelect_val"] : "";
    $strengthSelect_val = isset($_POST["strengthSelect_val"]) ? $_POST["strengthSelect_val"] : "";
    $quantity_mode_val = isset($_POST["quantity_mode_val"]) ? $_POST["quantity_mode_val"] : "";
    $usermedinstruction_val = isset($_POST["usermedinstruction_val"]) ? $_POST["usermedinstruction_val"] : "";
    $prescriptiondelivery_val = isset($_POST["prescriptiondelivery_val"]) ? $_POST["prescriptiondelivery_val"] : "";
    $currntPaitentID = isset($_POST["currntPaitentID"]) ? $_POST["currntPaitentID"] : "";
    $currntProviderID = isset($_POST["currntProviderID"]) ? $_POST["currntProviderID"] : "";
    $OrderId = isset($_POST["order_id"]) ? $_POST["order_id"] : "";
    $createdAt = date("Y-m-d H:i:s");

    $query = "INSERT INTO `beluga_prescribed_meds_custom` (`user_id`, `doc_id`, `orderid`, `pharmacy_name`,`medication_name`,`strength`,`quantity`,`notes`,`prescription_delivery`,`status`,`created_at`) VALUES (?, ?, ?, ?, ?,?,?,?,?,?,?)";
    $stmt = $con->prepare($query);
    if (!$stmt) {
        $responsecnsl["status"] = "error";
        $responsecnsl["message"] = "beluga_prescribed_meds_custom Query preparation failed";
        exit();
    }
    $stmt->bind_param(
        "sssssssssss",
        $currntPaitentID,
        $currntProviderID,
        $OrderId,
        $prescription_mode_val,
        $medicationSelect_val,
        $strengthSelect_val,
        $quantity_mode_val,
        $usermedinstruction_val,
        $prescriptiondelivery_val,
        $medstatus,
        $createdAt
    );
    // Execute the statement
    if ($stmt->execute()) {
        $responsecnsl["status"] = "success";
        $responsecnsl["message"] = "Data inserted successfully";
    } else {
        $responsecnsl["status"] = "error";
        $responsecnsl["message"] = "Insert failed: " . $stmt->error;
    }
    echo json_encode($responsecnsl);
} elseif ($action == 47) {
    global $con;
    $paitentId = isset($_POST["paitentId"]) ? $_POST["paitentId"] : "";
    $order_id = isset($_POST["order_id"]) ? $_POST["order_id"] : "";
    //$providerId = isset($_POST["providerId"]) ? $_POST["providerId"] : "";
    //.........

    //.........
    //$query = "SELECT * FROM `beluga_prescribed_meds_custom`  WHERE `user_id` = ? AND `doc_id` = ?";
    $query = "SELECT * FROM `beluga_prescribed_meds_custom`  WHERE `user_id` = ? and `orderid` = ?";
    $stmt = $con->prepare($query);
    $stmt->bind_param("ss", $paitentId, $order_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $rows = $result->fetch_all(MYSQLI_ASSOC);
    echo json_encode($rows);

} elseif ($action == 48) {

    global $con;

    $uid = isset($_POST["uid"]) ? $_POST["uid"] : "";
    $order_id = isset($_POST["order_id"]) ? $_POST["order_id"] : "";
    $approvedAt = date("Y-m-d H:i:s");

    // Input validation
    if (empty($uid)) {
        echo json_encode([
            "status" => "error",
            "message" => "Missing patient ID"
        ]);
        exit();
    }

       if (empty($order_id)) {
        echo json_encode([
            "status" => "error",
            "message" => "Missing Order ID"
        ]);
        exit();
    }

   
   $query = "UPDATE `beluga_prescribed_meds_custom` 
              SET `cs_approved` = '1', `cs_approved_timing` = ? 
              WHERE `orderid` = ? and `user_id` = ?";

    $stmt = $con->prepare($query);

    if (!$stmt) {
        echo json_encode([
            "status" => "error",
            "message" => "Query preparation failed: " . $con->error,
        ]);
        exit();
    }

    $stmt->bind_param("sss", $approvedAt, $order_id,$uid);

    if ($stmt->execute()) {
        echo json_encode([
            "status" => "success",
            "message" => "Prescription approved",
        ]);
    } else {
        echo json_encode([
            "status" => "error",
            "message" => "Something went wrong: " . $stmt->error,
        ]);
    }

    $stmt->close();



}
else {
    echo json_encode(["status" => "error", "message" => ""]);
}
//...common curl...........
function getCurlresponse($url)
{
    $curl = curl_init();
    curl_setopt_array($curl, [
        CURLOPT_URL => $url,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_ENCODING => "",
        CURLOPT_MAXREDIRS => 10,
        CURLOPT_TIMEOUT => 0,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
        CURLOPT_CUSTOMREQUEST => "POST",
    ]);
    $response = curl_exec($curl);
    curl_close($curl);
    return $response;
    $responseuserData = json_decode($response, true);
    echo $responseuserData;
}
function checkForExistingEmail($email)
{
    global $con;
    $query = "SELECT * FROM `user_info` WHERE `email` = '" . $email . "'";
    $res = mysqli_query($con, $query);
    if (mysqli_num_rows($res) > 0) {
        return true;
    }
    return false;
}
function returnUserProfile($email)
{
    global $con;
    // For fetching card details from konnective CRM..............................
    $currdate = date("m/d/y");
    $curl = curl_init();
    curl_setopt_array($curl, [
        CURLOPT_URL =>
            "https://api.konnektive.com/customer/query/?loginId=".$apiUser."&password=".$apiPass."&startDate=09/09/14&endDate=" .
            $currdate .
            "&emailAddress=" .
            $email,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_ENCODING => "",
        CURLOPT_MAXREDIRS => 10,
        CURLOPT_TIMEOUT => 0,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
        CURLOPT_CUSTOMREQUEST => "POST",
    ]);
    $response1 = curl_exec($curl);
    curl_close($curl);
    //echo $response1;
    $query = "SELECT * from `beluga_user_info` WHERE `email` = '" .$email ."'";
    $row = [];
    $res = mysqli_query($con, $query);
    while ($r = mysqli_fetch_assoc($res)) {
        $row["object"] = $r;
    }
    //unset($row['object']['password']);
    $row = json_encode($row);
    $result = json_encode(
        array_merge(
            json_decode($response1, true),
            json_decode($row, true)
        )
    );
    return $result;
}
function returnDoctorProfile()
{
    global $con;
    // For fetching card details from konnective CRM..............................
    $currdate = date("m/d/y");
    $query =
        "SELECT * from `user_info` WHERE `role` = 'doc' AND `email` = '" .
        $_SESSION["currentUserData"]["email"] .
        "'";
    $row = [];
    $res = mysqli_query($con, $query);
    while ($r = mysqli_fetch_assoc($res)) {
        $row["object"] = $r;
    }
    unset($row["object"]["password"]);
    $result = json_encode($row);
    return $result;
}
function updateUserProfile($firstName, $lastName, $dob, $uploadedIdPath)
{
    global $con; // Assuming $con is your database connection
    // Escape the input values to prevent SQL injection
    $firstName = mysqli_real_escape_string($con, $firstName);
    $lastName = mysqli_real_escape_string($con, $lastName);
    $dob = mysqli_real_escape_string($con, $dob);
    $uploadedIdPath = mysqli_real_escape_string($con, $uploadedIdPath);
    // Update the user_info table
    $email = $_SESSION["currentUserData"]["email"]; // Get the current user's email from the session
    $query =
        "UPDATE `user_info` SET `firstName` = '" .
        $firstName .
        "',`lastName` = '" .
        $lastName .
        "',`dateOfBirth` = '" .
        $dob .
        "', `uploadedId` = '" .
        $uploadedIdPath .
        "' WHERE `email` = '" .
        $email .
        "'";
    // Execute the query
    if (mysqli_query($con, $query)) {
        // Update the session data
        $_SESSION["currentUserData"]["firstName"] = $firstName;
        $_SESSION["currentUserData"]["lastName"] = $lastName;
        $_SESSION["currentUserData"]["dob"] = $dob;
        $_SESSION["currentUserData"]["uploadedId"] = $uploadedIdPath;
        return json_encode([
            "status" => "success",
            "filePath" => $_SESSION["currentUserData"]["uploadedId"],
            "message" => "User profile updated successfully",
        ]);
    } else {
        return json_encode([
            "status" => "error",
            "message" => "Failed to update user profile: " . mysqli_error($con),
        ]);
    }
}
function updateDoctorProfile($firstName, $lastName, $dob)
{
    global $con; // Assuming $con is your database connection
    // Escape the input values to prevent SQL injection
    $firstName = mysqli_real_escape_string($con, $firstName);
    $lastName = mysqli_real_escape_string($con, $lastName);
    $dob = mysqli_real_escape_string($con, $dob);
    // Update the user_info table
    $email = $_SESSION["currentUserData"]["email"]; // Get the current user's email from the session
    $query =
        "UPDATE `user_info` SET `firstName` = '" .
        $firstName .
        "', `lastName` = '" .
        $lastName .
        "', `dateOfBirth` = '" .
        $dob .
        "' WHERE `email` = '" .
        $email .
        "'";
    // Execute the query
    if (mysqli_query($con, $query)) {
        // Update the session data
        $_SESSION["currentUserData"]["firstName"] = $firstName;
        $_SESSION["currentUserData"]["lastName"] = $lastName;
        $_SESSION["currentUserData"]["dob"] = $dob;
        return json_encode([
            "status" => "success",
            "message" => "User profile updated successfully",
        ]);
    } else {
        return json_encode([
            "status" => "error",
            "message" => "Failed to update user profile: " . mysqli_error($con),
        ]);
    }
}
function updateDoctorAddress($state)
{
    global $con; // Assuming $con is your database connection
    // Escape the input values to prevent SQL injection
    $state = mysqli_real_escape_string($con, $state);
    // Update the user_info table
    $email = $_SESSION["currentUserData"]["email"]; // Get the current user's
    $query = "UPDATE `user_info` SET `state` = '$state' WHERE `email` = '$email'";
    // Execute the query
    if (mysqli_query($con, $query)) {
        // Update the session data
        $_SESSION["currentUserData"]["state"] = $state;
        //returnDoctorProfile();
        return json_encode([
            "status" => "success",
            "message" => "State updated successfully",
        ]);
    } else {
        return json_encode([
            "status" => "error",
            "message" => "Failed to update state: " . mysqli_error($con),
        ]);
    }
}
function updateUserAddress($shippingAddress)
{
    $curl = curl_init();
    $requestUrl =
        "https://demo.docusign.net/restapi/v2.1/accounts/" .
        $_SESSION["userAccountInfo"]["accounts"][0]["account_id"] .
        "/users/" .
        $_SESSION["userAccountInfo"]["sub"];
    curl_setopt_array($curl, [
        CURLOPT_URL => $requestUrl,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_ENCODING => "",
        CURLOPT_MAXREDIRS => 10,
        CURLOPT_TIMEOUT => 0,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
        CURLOPT_CUSTOMREQUEST => "PUT",
        CURLOPT_POSTFIELDS =>
            '{
            "workAddress": {
            "address1": "' .
            $shippingAddress .
            '"}
                }',
        CURLOPT_HTTPHEADER => [
            "Accept: application/json",
            "Authorization: Bearer " . $_SESSION["accessToken"],
            "Content-Type: application/json",
        ],
    ]);
    $response = curl_exec($curl);
    //echo $response;
    curl_close($curl);
    return $response;
}
function updateUserCardDetails($ccnum, $month, $year, $paysourceid)
{
    $curl = curl_init();
    $requestUrl =
        "https://api.konnektive.com/customer/cardupdate/?loginId=" .
        $_SESSION["apiUserName"] .
        "&password=" .
        $_SESSION["apiPassword"] .
        "&paySourceId=" .
        $paysourceid .
        "&cardNumber=" .
        $ccnum .
        "&cardMonth=" .
        $month .
        "&cardYear=" .
        $year;
    curl_setopt_array($curl, [
        CURLOPT_URL => $requestUrl,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_ENCODING => "",
        CURLOPT_MAXREDIRS => 10,
        CURLOPT_TIMEOUT => 0,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
        CURLOPT_CUSTOMREQUEST => "POST",
        CURLOPT_HTTPHEADER => [
            "Accept: application/json",
            "Authorization: Bearer " . $_SESSION["accessToken"],
            "Content-Type: application/json",
        ],
    ]);
    $response = curl_exec($curl);
    //echo $response;
    curl_close($curl);
    return $response;
}
function addNewUser($data)
{
    $data = [
        "email" => $_POST["email"],
        "firstName" => $_POST["fName"],
        "middleName" => "",
        "lastName" => $_POST["lName"],
        "password" => $_POST["password"],
        "userStatus" => "Active",
        "isAdmin" => "Yes",
        "userName" => $_POST["fName"] . " " . $_POST["lName"],
        "dob" => $_POST["dob"],
    ];
    // Adding the user in the database
    global $con;
    $query =
        "INSERT INTO user_info (firstName , lastName , password , email , status , dateOfBirth) VALUES('" .
        $data["firstName"] .
        "','" .
        $data["lastName"] .
        "','" .
        $data["password"] .
        "','" .
        $data["email"] .
        "','1' , '" .
        $data["dob"] .
        "')";
    if (!mysqli_query($con, $query)) {
        echo "Something went wrong while inserting the data " .
            mysqli_error($con);
        exit();
    }
    echo json_encode($data);
}
function getRandomString($length = 8)
{
    $characters =
        "0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ";
    $string = "";
    for ($i = 0; $i < $length; $i++) {
        $string .= $characters[mt_rand(0, strlen($characters) - 1)];
    }
    return $string;
}
