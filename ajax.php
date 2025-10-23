<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
ini_set("display_errors", 1);
ini_set("display_startup_errors", 1);
error_reporting(E_ALL);
require_once "./vendor/autoload.php";
require_once "dbConfig.php";
require "PHPMailer-master/src/Exception.php";
require "PHPMailer-master/src/PHPMailer.php";
require "PHPMailer-master/src/SMTP.php";
use Firebase\JWT\JWT;
use Firebase\JWT\Key;
session_start();
$action = $_POST["action"];
$tableName = "beluga_user_info";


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
       // print_r ($result);
        $currentUserData = [
            "email" => "",
            "firstName" => "",
            "lastName" => "",
            "role" => "",
        ];
        if ($row = $result->fetch_assoc()) {
            //print_r($row);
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
                   // "message" => "",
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
        $subject = "Invigorate (Reset Your Password)";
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
                        <h4 style="margin-bottom: 0px;padding: 0 10px;font-size: 14px;">Please click this <a href="https://yourdomain.com/checkToken.php?token=' .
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
        // $mail = new PHPMailer(true);
        // $mail->isSMTP(); // Set mailer to use SMTP
        // $mail->Host = "smtp.gmail.com";
        // $mail->SMTPAuth = false;
        // $mail->Username = "clientcare@yourdomain.com";
        // $mail->Password = "sprrzdpawcjnyvkw";
        // $mail->Port = 465;
        // $mail->setFrom($from);
        // $mail->addAddress($to);
        // $mail->isHTML(true); // Set email format to HTML
        // $mail->Subject = $subject;
        // $mail->Body = $message;
        // $mail->SMTPOptions = [
        //     "ssl" => [
        //         "verify_peer" => false,
        //         "verify_peer_name" => false,
        //         "allow_self_signed" => true,
        //     ],
        // ];
        // $mail->SMTPDebug = 3; // Full debug output
        // $mail->Debugoutput = function ($str, $level) {
        //     echo "Debug level $level: $str\n";
        // };
        $mail = new PHPMailer(true);
        $mail->SMTPDebug = 2;                                       // Enable verbose debug output
        $mail->isSMTP();                                           // Set mailer to use SMTP
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'clientcare@yourdomain.com';
        $mail->Password   = 'mtgcclqjsmdyibsw';
        $mail->SMTPSecure = 'tls'; //ssl
        $mail->Port       = 587; //487
        $mail->setFrom($from);
        $mail->addAddress($to);
        
        $mail->isHTML(true);                                  // Set email format to HTML
        $mail->Subject = $subject;
        $mail->Body    = $message;
 
        //echo  $mail->send();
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
    echo returnUserProfile();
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
    /* } else {
        echo json_encode([
            "status" => "error",
            "message" => "Token Expired! Please login again",
            "status_code" => "tkn_exp",
        ]);
    } */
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
    // $token = requestNewJWTToken();
    // $_SESSION["accessToken"] = returnNewAccessToken($token);
    // First checking if the user is already exists
    if (checkForExistingEmail($_POST["email"]) == true) {
        echo json_encode([
            "status" => "failed",
            "message" => "The email already exists",
        ]);
        return false;
    }
    $_SESSION["userData"] = $data;
    $_SESSION["currentUserData"] = $data;
    $apiKey = "pk_920b7cf4cd28e4eb1d82dd33168b5b7660";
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
    //array_push($orderIds,'3CC337635E');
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
    $apiKeyBeluga = "XkhK4Po5OSw8M58RZNPE";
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
   $fetchChat = "SELECT * FROM `beluga_doctor_chat_data` WHERE `masterId` = '" . mysqli_real_escape_string($con, $mstrid) . "' ORDER BY created_at DESC";
    $chatResult = mysqli_query($con, $fetchChat);
    if (!$chatResult) {
    echo json_encode(["error" => mysqli_error($con)]); // Send error to JS
    exit;
}
    while ($row = mysqli_fetch_assoc($chatResult)) {
        // Construct full name
    $fullName = $row["firstName"] . ' ' . $row["lastName"];
    // Prefix with "DR." if event is DOCTOR_CHAT
    if ($row["event"] == "DOCTOR_CHAT") {
        $fullName = "DR. " . $fullName;
    }
        $data = [
            "id" => $row["id"],
            "message" => $row["content"],
            "sentBy" => $fullName,
            "event" => $row["event"],
            "date" => $row["createdAt"],
        ];
        // if ($row["textedBy"] == "client") {
        //     $data["textedBy"] =
        //         $_SESSION["currentUserData"]["firstName"] .
        //         " " .
        //         $_SESSION["currentUserData"]["lastName"];
        // } else {
        //     $data["textedBy"] = "Doctor";
        // }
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
    $querys = "SELECT * FROM `beluga_user_info` WHERE `email` = '" . $email . "'";
    $resstate = mysqli_fetch_assoc(mysqli_query($con, $querys));
    //print_r($resstate);
    $currentDocStates = $resstate["state"]; // This is a comma-separated string of states for the doctor
    $doctor_id = $resstate['id'];
   
// New Logic to fetch patients as per assigned doctor
$query = " SELECT bu.id, bu.firstName, bu.lastName, bu.email FROM beluga_doctor_patient_assignments AS bdpa
    JOIN
    beluga_user_info AS bu ON bdpa.patient_id = bu.id
    WHERE bdpa.doctor_id = $doctor_id ORDER BY
    bu.updated_at DESC";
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
} elseif ($action == 13) { //in doctor page when select any user show old chat
    $allChats = [];
    $user_id = $_POST["userId"];
    $user_name = "SELECT * FROM `beluga_user_info` WHERE `id`=" . $user_id;
    $res = mysqli_query($con, $user_name);
    while ($row = mysqli_fetch_assoc($res)) {
        $user_name = $row["firstName"] . " " . $row["lastName"];
    }
    //$fetchChat = "SELECT * FROM `beluga_custom_doctor_chat` WHERE `user_id` =  ".$user_id ." ORDER BY createdAt DESC";
    $fetchChat = "SELECT * FROM `beluga_custom_doctor_chat` WHERE `user_id` =  ".$user_id ." OR `inresponce` = ".$user_id ." ORDER BY createdAt ASC";
    $chatResult = mysqli_query($con, $fetchChat);
    while ($row = mysqli_fetch_assoc($chatResult)) {
        $data = [
            "id" => $row["id"],
            "message" => $row["message"],
            "textedBy" => $row["textedBy"],
            "date" => $row["createdAt"],
        ];
        array_push($allChats, $data);
    }
    echo json_encode($allChats);
} elseif ($action == 14) {
    $id = $_POST["userId"];
    $docid = $_POST["docid"];
    $text = mysqli_real_escape_string($con, $_POST["text"]);
    $createdAt = date("Y-m-d H:i:s");
    $seen = "Yes";
   // $name = "DR. John";
    //New logic to fetch assigned doc name and update chat table
     $docquery="SELECT * FROM `beluga_user_info` WHERE `id`='".$docid."'";
        $res = mysqli_fetch_assoc(mysqli_query($con,$docquery));
        $doc_name = $res["firstName"] . " " . $res["lastName"];
     $query = "INSERT INTO `beluga_custom_doctor_chat` (`user_id`,`message`, `createdAt`, `seen`,`textedBy`,`inresponce`,`doc_id`) VALUES (?, ?, ?, ?, ?, ?, ?)";
        $stmt = $con->prepare($query);
        if (!$stmt) {
            $responsecnsl["status"] = "error";
            $responsecnsl["message"] = "customer_chat Query preparation failed";
            exit();
        }
        $stmt->bind_param(
            "sssssss",
            $docid,
            $text,
            $createdAt,
            $seen,
            $doc_name,
            $id,
            $docid
        );
        // Execute the statement
        if ($stmt->execute()) {
            $responsecnsl["status"] = "success";
            $responsecnsl["message"] = "Data inserted successfully";
        } else {
            $responsecnsl["status"] = "error";
            $responsecnsl["message"] = "Insert failed: " . $stmt->error;
        }
        //........second update..
        $query = "
          UPDATE `beluga_custom_doctor_chat`
          SET `seen` = ?
          WHERE `id` = (
            SELECT id FROM (
              SELECT id FROM `beluga_custom_doctor_chat`
              WHERE `user_id` = ?
              ORDER BY `id` DESC
              LIMIT 1
            ) as sub
          )
        ";
        $stmt = $con->prepare($query);
        $stmt->bind_param("si", $seen, $id); // "s" = string, "i" = integer
        $stmt->execute();
        if ($stmt->affected_rows > 0) {
            //echo "Row(s) updated successfully.";
        } else {
            //echo "No rows updated or user not found.";
        }
        $stmt->close();
        echo json_encode($responsecnsl);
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
        "https://api.konnektive.com/order/cancel/?loginId=allum-dev.api&password=C!SPL20!7&orderId=" .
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
    // $query = "UPDATE `user_info` SET `status`='0' ,`reason`='".$reason."' WHERE `email` = '".$_SESSION['currentUserData']['email']."'";
    // if(mysqli_query($con,$query)){
    //     echo json_encode(['result'=>'success']);
    // }
    // else {
    //     echo json_encode(['result'=>'Something went wrong']);
    // }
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
    $subject = "Saxumdurum (Contact Form)";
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
    //$mail->Username   = 'support@callsupport247.com';
    $mail->Username = "info@yourdomain.com";
    //$mail->Password   = 'puxgkxdkesokkvvn';
    $mail->Password = "jwebgsuevmhsugsc";
    $mail->SMTPSecure = "ssl";
    $mail->Port = 465;
    $mail->setFrom($from);
    $mail->addAddress($to);
    $mail->isHTML(true); // Set email format to HTML
    $mail->Subject = $subject;
    $mail->Body = $message;
    // if ($mail->send()) {
    //     echo json_encode([
    //         "status" => "success",
    //         "message" => "Mail has been sent.",
    //     ]);
    // } else {
    //     echo json_encode(["status" => "error"]);
    // }
} elseif ($action == 19) {
    $allUsers = json_decode($_POST["users"], true);
    if (!is_array($allUsers)) {
        echo json_encode([
            "status" => "error",
            "message" => "Invalid user data",
        ]);
        exit;
    }
    $docid = intval($_POST["docid"]);
    foreach ($allUsers as $user) {
        // $query = "DELETE FROM `beluga_custom_doctor_chat` WHERE `user_id` = '" . $user . "' and  `doc_id` = '" . $docid . "'";
        $query = "DELETE FROM `beluga_custom_doctor_chat` WHERE (`user_id` = '" . $user . "' OR `inresponce` = '" . $user . "') AND `doc_id` = '" . $docid . "'";
        // $deleteUser = "DELETE FROM `beluga_user_info` WHERE `id` = '" . $user . "'";
        if (!mysqli_query($con, $query)) {
        // if (!mysqli_query($con, $query) || !mysqli_query($con, $deleteUser)) {
            echo json_encode([
                "status" => "error",
                "message" => "Something went wrong while deletion",
            ]);
            exit;
        }
    }
    echo json_encode([
        "status" => "success",
        "message" => "Selected user(s) deleted successfully!",
    ]);
} 
elseif ($action == 20) {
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
     $_SESSION["apiUserName"] = $apiUser;
        $_SESSION["apiPassword"] = $apiPass;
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
        $prescriptionImage = !empty($result["prescriptionImage"]) ? "https://yourdomain.com/images/" . $result["prescriptionImage"] : "";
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
}


elseif ($action == 21) {
    $query = "SELECT * FROM `user_info` WHERE `id` = '" . $_POST["email"] . "'";
    $result = mysqli_fetch_assoc(mysqli_query($con, $query));
    if ($result && $result["is_reviewed"] == 0) {
        $to = "doctor@yourdomain.com";
        $subject = "Saxumdurum Patient Review Notification";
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
        //$mail->Username   = 'support@callsupport247.com';
        $mail->Username = "info@yourdomain.com";
        //$mail->Password   = 'puxgkxdkesokkvvn';
        $mail->Password = "jwebgsuevmhsugsc";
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
    $stateMap = [
        "AL" => "ALABAMA",
        "AK" => "ALASKA",
        "AS" => "AMERICAN SAMOA",
        "AZ" => "ARIZONA",
        "AR" => "ARKANSAS",
        "CA" => "CALIFORNIA",
        "CO" => "COLORADO",
        "CT" => "CONNECTICUT",
        "DE" => "DELAWARE",
        "DC" => "DISTRICT OF COLUMBIA",
        "FL" => "FLORIDA",
        "GA" => "GEORGIA",
        "GU" => "GUAM",
        "HI" => "HAWAII",
        "ID" => "IDAHO",
        "IL" => "ILLINOIS",
        "IN" => "INDIANA",
        "IA" => "IOWA",
        "KS" => "KANSAS",
        "KY" => "KENTUCKY",
        "LA" => "LOUISIANA",
        "ME" => "MAINE",
        "MD" => "MARYLAND",
        "MA" => "MASSACHUSETTS",
        "MI" => "MICHIGAN",
        "MN" => "MINNESOTA",
        "MS" => "MISSISSIPPI",
        "MO" => "MISSOURI",
        "MT" => "MONTANA",
        "NE" => "NEBRASKA",
        "NV" => "NEVADA",
        "NH" => "NEW HAMPSHIRE",
        "NJ" => "NEW JERSEY",
        "NM" => "NEW MEXICO",
        "NY" => "NEW YORK",
        "NC" => "NORTH CAROLINA",
        "ND" => "NORTH DAKOTA",
        "MP" => "NORTHERN MARIANA ISLANDS",
        "OH" => "OHIO",
        "OK" => "OKLAHOMA",
        "OR" => "OREGON",
        "PA" => "PENNSYLVANIA",
        "PR" => "PUERTO RICO",
        "RI" => "RHODE ISLAND",
        "SC" => "SOUTH CAROLINA",
        "SD" => "SOUTH DAKOTA",
        "TN" => "TENNESSEE",
        "TX" => "TEXAS",
        "UT" => "UTAH",
        "VT" => "VERMONT",
        "VA" => "VIRGINIA",
        "VI" => "VIRGIN ISLANDS",
        "WA" => "WASHINGTON",
        "WV" => "WEST VIRGINIA",
        "WI" => "WISCONSIN",
        "WY" => "WYOMING"
    ];
    $fullStateName = isset($stateMap[$state]) ? $stateMap[$state] : "Unknown State";
    //$email = $_SESSION['currentUserData']['email'];
                    // Fetch default doctor ID from table
$defaultDoctorId = null;
// Now fetch default doctor name using that ID
$defaultDoctorName = "Default Provider";
$defaultDoctorQuery = "SELECT id, firstName, lastName, email, state, credential, priority, cap FROM beluga_user_info WHERE FIND_IN_SET('$state', state) AND role = 'doc'";
$defaultDoctorResult = $con->query($defaultDoctorQuery);
$outputdclist = "<h2 style='text-align: center; color: #2c3e50; margin-bottom: 20px; font-family: Arial, sans-serif; font-size: 24px;'>Providers in {$fullStateName}</h2>
<table id='doctorTable' border='1' cellpadding='8' cellspacing='0'
    style='width:100%; border-collapse: collapse; font-family: Arial, sans-serif; background-color: #eaf6ff; color: #003f5c;'>
    <thead style='background-color: #0077b6; color: black;'>
        <tr>
            
            <th>Name</th>
             <th>Assigned Users <small>(click to view user list)</small></th>
             <th>Limit</th>
        </tr>
    </thead>
    <tbody>";
if ($defaultDoctorResult && $defaultDoctorResult->num_rows > 0) {
    while ($doc = $defaultDoctorResult->fetch_assoc()) {
        $defaultDoctorId = $doc['id'];
        $defaultDoctorCred = $doc['credential'];
        $defaultDoctorPriority = $doc['priority'];
        $defaultDoctorCap = $doc['cap'];
        $defaultDoctorNameedit = $doc['firstName'] . ' ' . $doc['lastName'];
        $defaultDoctorName = $doc['firstName'] . ' ' . $doc['lastName'] . ',' . $doc['credential'];
        $defaultDoctoremail = $doc['email'];
        $defaultDoctorstateabbr = $doc['state'];
    // Fetch assigned patients for this doctor
    $assignedpatientQuery = "SELECT u.firstName, u.lastName FROM beluga_doctor_patient_assignments AS a JOIN beluga_user_info AS u ON a.patient_id = u.id WHERE a.doctor_id = {$defaultDoctorId}";
    $assignedpatientResult = $con->query($assignedpatientQuery);
    $assignedpatientNames = [];
    $assignedpatientCount = 0;
    if ($assignedpatientResult && $assignedpatientResult->num_rows > 0) {
        while ($pat = $assignedpatientResult->fetch_assoc()) {
            $assignedpatientNames[] = $pat['firstName'] . ' ' . $pat['lastName'];
        }
        $assignedpatientCount = count($assignedpatientNames);
    }
    //$assignedpatientCountStyled = "<span style='font-weight: bold; font-size: 16px; color: #d62828;' title='" . htmlspecialchars(implode(', ', $assignedpatientNames)) . "'>{$assignedpatientCount}</span>";
    //$defaultDoctorassignedUsers = $assignedpatientCountStyled;
    // $assignedpatientNamesList = htmlspecialchars(implode(', ', $assignedpatientNames));
     // Create the assigned patients list as a bulleted list
        $assignedpatientNamesList = '<ul>';
        foreach ($assignedpatientNames as $patientName) {
            $assignedpatientNamesList .= "<li>" . htmlspecialchars($patientName) . "</li>";
        }
        $assignedpatientNamesList .= '</ul>';
    //this one for on mouse hover tooltip
    // $defaultDoctorassignedUsers = "
    // <div style='position: relative; display: inline-block; cursor: pointer;'
    //      onmouseover=\"this.children[1].style.visibility='visible'; this.children[1].style.opacity='1';\"
    //      onmouseout=\"this.children[1].style.visibility='hidden'; this.children[1].style.opacity='0';\">
    //     <span style='font-weight: bold; font-size: 16px; color: #d62828;'>{$assignedpatientCount}</span>
    //     <div style='
    //         visibility: hidden;
    //         opacity: 0;
    //         width: 250px;
    //         max-height: 150px;
    //         overflow-y: auto;
    //         background-color: #f0f8ff;
    //         color: #333;
    //         border: 1px solid #ccc;
    //         text-align: left;
    //         border-radius: 12px;
    //         padding: 10px;
    //         position: absolute;
    //         z-index: 10;
    //         bottom: 140%;
    //         left: 50%;
    //         transform: translateX(-50%);
    //         transition: opacity 0.3s;
    //         font-size: 13px;
    //         box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.2);
    //         white-space: normal;
    //     '
    //     onmouseover=\"this.style.visibility='visible'; this.style.opacity='1';\"
    //     onmouseout=\"this.style.visibility='hidden'; this.style.opacity='0';\">
    //         {$assignedpatientNamesList}
    //         <div style=\"
    //             position: absolute;
    //             top: 100%;
    //             left: 50%;
    //             margin-left: -6px;
    //             width: 0;
    //             height: 0;
    //             border-left: 6px solid transparent;
    //             border-right: 6px solid transparent;
    //             border-top: 6px solid #f0f8ff;
    //         \"></div>
    //     </div>
    // </div>";
     //this one for on mouse click tooltip
    // $defaultDoctorassignedUsers = "
    // <div class='tooltip-container' style='position: relative; display: inline-block; cursor: pointer;'>
    //     <span class='assigned-count' style='font-weight: bold; font-size: 16px; color: #d62828;'>
    //         {$assignedpatientCount}
    //     </span>
    //     <div class='patient-tooltip' style='
    //         display: none;
    //         width: 250px;
    //         max-height: 150px;
    //         overflow-y: auto;
    //         background-color: #f0f8ff;
    //         color: #333;
    //         border: 1px solid #ccc;
    //         text-align: left;
    //         border-radius: 12px;
    //         padding: 10px;
    //         position: absolute;
    //         z-index: 10;
    //         bottom: 140%;
    //         left: 50%;
    //         transform: translateX(-50%);
    //         font-size: 13px;
    //         box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.2);
    //         white-space: normal;
    //     '>
    //         {$assignedpatientNamesList}
    //         <div style=\"
    //             position: absolute;
    //             top: 100%;
    //             left: 50%;
    //             margin-left: -6px;
    //             width: 0;
    //             height: 0;
    //             border-left: 6px solid transparent;
    //             border-right: 6px solid transparent;
    //             border-top: 6px solid #f0f8ff;
    //         \"></div>
    //     </div>
    // </div>";
    $defaultDoctorassignedUsers = "
    <div class='tooltip-container show-patient-list' 
         data-names=\"" . htmlspecialchars($assignedpatientNamesList, ENT_QUOTES, 'UTF-8') . "\"
         style='position: relative; display: inline-block; cursor: pointer;'>
        <span class='assigned-count' style='font-weight: bold; font-size: 16px; color: #d62828;'>
            {$assignedpatientCount}
        </span>
    </div>";
         // Convert state abbreviations to full names
         $stateAbbreviations = explode(',', $defaultDoctorstateabbr);
         $fullStates = [];
         foreach ($stateAbbreviations as $abbr) {
             $abbr = trim($abbr);
             $fullStates[] = $stateMap[$abbr] ?? $abbr;
         }
         $defaultDoctorstate = implode(', ', $fullStates);
        $outputdclist .= "<tr data-id='{$defaultDoctorId}'>
                        <td>{$defaultDoctorName}</td>
                         <td>{$defaultDoctorassignedUsers}</td>
                         <td>{$defaultDoctorCap}</td>
                    </tr>";
    }
//     $defaultDoctorId = $row['id'];
// $defaultDoctorName = $row['firstName'] . " " . $row['lastName'];
}
$outputdclist .= "</tbody></table>";
//echo $outputdclist;
    // Fetch patients from the selected state
    $patientsQuery = "SELECT id, firstName, lastName, email FROM beluga_user_info WHERE state = '$state' AND role = 'user'";
    $patientsResult = $con->query($patientsQuery);
    if (!$patientsResult) {
        echo json_encode([
            "status" => "error",
            "message" => "Error fetching patients.",
        ]);
        exit();
    }
    $output = "<h2 style='text-align: center; color: #2c3e50; margin-bottom: 20px; font-family: Arial, sans-serif; font-size: 24px;'>Patients from {$fullStateName}</h2>
                    <table id='patientsTable' class='display' border='1' cellpadding='5' cellspacing='0' style='border-collapse: collapse; width: 100%;'>
                    <thead>
                        <tr><th>Patient Name</th><th>Email</th><th>Assigned Provider</th><th>Action</th></tr>
                    </thead>
                    <tbody>";
    while ($patient = $patientsResult->fetch_assoc()) {
        $patientName = $patient["firstName"] . " " . $patient["lastName"];
        $patientId = $patient["id"];
        $patientEmail = $patient["email"];
        // Check if the patient already has an assigned doctor in chat_history
        // $assignmentQuery =
        //     "SELECT `user_id` FROM `beluga_custom_doctor_chat` WHERE `inresponce` = " .
        //     $patientId .
        //     " AND LOWER(`textedBy`) LIKE 'dr%' ORDER BY createdAt DESC";
        // $assignmentResult = $con->query($assignmentQuery);
                // Check if the patient already has an assigned doctor in doctor patient assignment table
          $assignmentQuery =
            "SELECT `doctor_id` FROM `beluga_doctor_patient_assignments` WHERE `patient_id` = " .
            $patientId .
            " ORDER BY assigned_at DESC";
        $assignmentResult = $con->query($assignmentQuery);
        $output .= "<tr>
                            <td>{$patientName}</td>
                            <td>{$patientEmail}</td>
                            <td>";
    //     if ($assignmentResult->num_rows > 0) {
    //       $assignmentData = $assignmentResult->fetch_assoc();
    // $doctorId = (int)$assignmentData["doctor_id"];
    // // Fetch all doctors in the same state
    // $doctorQuery = "SELECT `id`, `firstName`, `lastName` FROM `beluga_user_info` WHERE FIND_IN_SET('$state', state) AND `role` = 'doc'";
    // $doctorResult = $con->query($doctorQuery);
    // if ($doctorResult && $doctorResult->num_rows > 0) {
    //     // Also fetch assigned doctor name to display outside dropdown
    //     $assignedDoctorName = "Unknown Doctor";
    //     foreach ($doctorResult as $row) {
    //         if ($row['id'] == $doctorId) {
    //             $assignedDoctorName = $row['firstName'] . " " . $row['lastName'];
    //             break;
    //         }
    //     }
    //     $output .= $assignedDoctorName;
    //     // Now render the dropdown
    //     $output .= "<select class='doctorSelect'>";
    //     foreach ($doctorResult as $doctor) {
    //         $id = $doctor["id"];
    //         $name = $doctor["firstName"] . " " . $doctor["lastName"];
    //         $selectedLabel = ($id == $doctorId) ? " (Current)" : "";
    //         $output .= "<option value='{$id}'>{$name}{$selectedLabel}</option>";
    //     }
    //     $output .= "</select>";
    // } else {
    //     $output .= "Doctor Not Found";
    // }
    //     }
    if ($assignmentResult->num_rows > 0) {
    $assignmentData = $assignmentResult->fetch_assoc();
    $doctorId = (int)$assignmentData["doctor_id"];
    // Fetch all doctors in the same state
    $doctorQuery = "SELECT `id`, `firstName`, `lastName`, `credential` FROM `beluga_user_info` WHERE FIND_IN_SET('$state', state) AND `role` = 'doc'";
    $doctorResult = $con->query($doctorQuery);
    if ($doctorResult && $doctorResult->num_rows > 0) {
        $assignedDoctorName = "Unknown Provider";
        $output .= "<div>Assigned Provider:<br> ";
        // Display assigned doctor name
        foreach ($doctorResult as $row) {
            if ($row['id'] == $doctorId) {
                $assignedDoctorName = $row['firstName'] . " " . $row['lastName']. "," . $row['credential'];
                break;
            }
        }
        $output .= "<span style='background-color: #d9fdd3; font-weight: bold; padding: 2px 4px; border-radius: 3px;'>$assignedDoctorName</span></div>";
        // Now render the dropdown excluding current doctor
        $output .= "<select class='doctorSelect'>";
        foreach ($doctorResult as $doctor) {
            if ($doctor["id"] == $doctorId) continue; // Skip current doctor
            $id = $doctor["id"];
            $name = $doctor["firstName"] . " " . $doctor["lastName"] . "," . $doctor["credential"];
            $output .= "<option value='{$id}'>{$name}</option>";
        }
        $output .= "</select>";
        $output .= "</td>
        <td>
            <button class='assignDoctorBtn' data-patient-id='{$patientId}'>Assign/Change Provider</button>
        </td>
    </tr>";
    } else {
        $output .= "Provider Not Found";
        $output .= "</td>
                    <td>
                    </td>
                </tr>";
    }
}
        else {
            // No doctor assigned in chat_history
 $output .= "<span style='background-color: #f59593; font-weight: bold; padding: 2px 4px; border-radius: 3px;'>No Provider Assigned</span>";
            // Check for available doctors in the same state
            $doctorQuery = "SELECT `id`, `firstName`, `lastName`, `credential` FROM `beluga_user_info` WHERE FIND_IN_SET('$state', state) AND `role` = 'doc'";
            $doctorResult = $con->query($doctorQuery);
            if ($doctorResult->num_rows > 0) {
                // Fetch doctors from the same state
                $output .= "<select class='doctorSelect'>
                                    <option value=''>Select Provider</option>";
                while ($doctor = $doctorResult->fetch_assoc()) {
                    $doctorName =
                        $doctor["firstName"] . " " . $doctor["lastName"] . "," . $doctor["credential"];
                    $output .= "<option value='{$doctor["id"]}'>{$doctorName}</option>";
                }
                // Always include the common doctor
                //$output .= "<option value='8'>Doctor Erwin</option>";
                $output .= "</select>";
                 // Action to assign or change doctor
                    $output .= "</td>
                    <td>
                        <button class='assignDoctorBtn' data-patient-id='{$patientId}'>Assign/Change Provider</button>
                    </td>
                </tr>";
            } else {
                // If no doctor is available, assign the common doctor with ID 8
                $output .= "<div class='no-doctor-msg'>No providers registered</div>";
                 // Close the current row without the button
                $output .= "</td>
                <td></td>
            </tr>";
            }
        }
    }
    $output .= "</tbody></table>";
    echo "
    <div style='display: flex; flex-wrap: wrap; gap: 20px; align-items: flex-start;'>
        <div style='flex: 1; min-width: 400px;'>
            {$outputdclist}
        </div>
        <div style='flex: 1; min-width: 400px;'>
            {$output}
        </div>
    </div>
    ";
   // echo $output;
    exit();
} elseif ($action == 23) {
    //$email = $_SESSION['currentUserData']['email'];
$patientId = (int) $_POST["patient_id"];
$doctorId = (int) $_POST["doctor_id"];
    // Fetch the doctor's full name from user_info
    $doctorQuery = "SELECT firstName, lastName FROM beluga_user_info WHERE id = '$doctorId'";
    $doctorResult = $con->query($doctorQuery);
    if ($doctorResult->num_rows > 0) {
        $doctorData = $doctorResult->fetch_assoc();
        $doctorName = $doctorData["firstName"] . " " . $doctorData["lastName"];
        // Construct the message with the doctor's name
        $message = "Doctor $doctorName has been assigned to this patient.";
        $createdAt = date("Y-m-d H:i:s");
        // Insert the assignment into chat_history
        // $insertQuery =
        //     "INSERT INTO `beluga_custom_doctor_chat` (`user_id`, `message`, `textedBy`, `doc_id`)
        //                     VALUES (" .
        //     $doctorId .
        //     ", '" .
        //     $message .
        //     "', '" .
        //     $doctorName .
        //     "', " .
        //     $doctorId .
        //     ")";
                    // Insert the assignment into doctor patient assignment table
            //   $insertQuery =
            // "INSERT INTO `beluga_doctor_patient_assignments` (`patient_id`, `doctor_id`)
            //                 VALUES (" .
            // $patientId .
            // ",  " .
            // $doctorId .
            // ")";
            // Check if patient is already assigned
        $checkQuery = "SELECT id FROM beluga_doctor_patient_assignments WHERE patient_id = ?";
        $stmt_check = $con->prepare($checkQuery);
        $stmt_check->bind_param("i", $patientId);
        $stmt_check->execute();
        $result_check = $stmt_check->get_result();
            if ($result_check->num_rows > 0) {
             // Update the assignment in doctor_patient_assignments table
    $updateQuery = "UPDATE `beluga_doctor_patient_assignments`
                    SET `doctor_id` = ?
                    WHERE `patient_id` = ?";
    $stmt_update = $con->prepare($updateQuery);
       
         if (!$stmt_update) {
        echo json_encode([
            "status" => "error",
            "message" => "Update query preparation failed: " . $con->error,
        ]);
        exit;
    }
    // Bind parameters (assuming both patient_id and doctor_id are integers)
    $stmt_update->bind_param("ii", $doctorId, $patientId);
         if ($stmt_update->execute()) {
        echo json_encode([
            "status" => "success",
            "message" => "Doctor updated successfully.",
        ]);
    } else {
        echo json_encode([
            "status" => "error",
            "message" => "Error updating " . $stmt_update->error,
        ]);
    }
    $stmt_update->close();
    } else {
    // No assignment exists — insert new
    $insertQuery = "INSERT INTO beluga_doctor_patient_assignments (patient_id, doctor_id) VALUES (?, ?)";
    $stmt_insert = $con->prepare($insertQuery);
    if ($stmt_insert) {
        $stmt_insert->bind_param("ii", $patientId, $doctorId);
        if ($stmt_insert->execute()) {
            echo json_encode([
                "status" => "success",
                "message" => "Doctor assigned successfully.",
            ]);
        } else {
            echo json_encode([
                "status" => "error",
                "message" => "Insert failed: " . $stmt_insert->error,
            ]);
        }
        $stmt_insert->close();
    } else {
        echo json_encode([
            "status" => "error",
            "message" => "Insert statement preparation failed: " . $con->error,
        ]);
    }
}
    }else {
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
    /* if (checkIfTokenIsAlive() == 1) {
    } else {
        echo json_encode([
            "status" => "error",
            "message" => "Token Expired! Please login again",
            "status_code" => "tkn_exp",
        ]);
    } */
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
        // echo json_encode([
        //     "status" => "error",
        //     "message" => "Query preparation failed: " . mysqli_error($con),
        // ]);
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
            // echo json_encode([
            //     "status" => "error",
            //     "message" =>
            //         "Failed to encode shipping details: " .
            //         json_last_error_msg(),
            // ]);
            exit();
        }
        $updatedQuizData = json_encode($quizDataArray, JSON_UNESCAPED_SLASHES);
        if ($updatedQuizData === false) {
            $responsecnsl["status"] = "error";
            $responsecnsl["message"] = "Failed to encode quiz details";
            // echo json_encode([
            //     "status" => "error",
            //     "message" =>
            //         "Failed to encode quiz details: " . json_last_error_msg(),
            // ]);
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
        // echo json_encode([
        //     "status" => "error",
        //     "message" => "Query preparation failed: " . mysqli_error($con),
        // ]);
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
        // echo json_encode([
        //     "status" => "success",
        //     "message" => "User profile and questionnaire updated successfully",
        // ]);
    } else {
        $responsecnsl["status"] = "error";
        $responsecnsl["message"] = "Failed to update user profile";
        // echo json_encode([
        //     "status" => "error",
        //     "message" =>
        //         "Failed to update user profile: " . mysqli_stmt_error($stmt),
        // ]);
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
        // echo json_encode([
        //     "status" => "error",
        //     "message" => "Query smt2 preparation failed: " . mysqli_error($con),
        // ]);
        exit();
    }
    mysqli_stmt_bind_param($stmt2, "ssss", $fname, $lname, $phone, $useremail);
    //...........
    if (mysqli_stmt_execute($stmt2)) {
        $responsecnsl["status"] = "success";
        $responsecnsl["message"] =
            "User profile and questionnaire updated at user_info successfully";
        // echo json_encode([
        //     "status" => "success",
        //     "message" =>
        //         "User profile and questionnaire updated at user_info successfully",
        // ]);
        //New addition to update firstname lastname in Beluga
        // Prepare API request data
        $apiUrl = "https://api-staging.belugahealth.com/external/patientName";
        $api_key = "XkhK4Po5OSw8M58RZNPE";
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
            // echo json_encode([
            //     "status" => "success",
            //     "message" => "Beluga API updated successfully",
            //     "response" => json_decode($apiResponse, true)
            // ]);
        } else {
            $responsecnsl["status"] = "error";
            $responsecnsl["message"] = "Failed to update Beluga API";
            $responsecnsl["response"] = $apiResponse;
            // echo json_encode([
            //     "status" => "error",
            //     "message" => "Failed to update Beluga API",
            //     "response" => $apiResponse
            // ]);
        }
        // Close cURL session
        curl_close($ch);
    } else {
        $responsecnsl["status"] = "error";
        $responsecnsl["message"] = "Failed to update user profile at user_info";
        // echo json_encode([
        //     "status" => "error",
        //     "message" =>
        //         "Failed to update user profile at user_info: " .
        //         mysqli_stmt_error($stmt),
        // ]);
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
    // Prepare the update query
    // $query =
    //     "UPDATE `beluga_order_info` SET `shippingDetails` = ? WHERE `email` = ?";
    // $stmt = mysqli_prepare($con, $query);
    // if (!$stmt) {
    //     echo json_encode([
    //         "status" => "error",
    //         "message" => "Query preparation failed: " . mysqli_error($con),
    //     ]);
    //     exit();
    // }
    // // Bind parameters
    // mysqli_stmt_bind_param($stmt, "ss", $updatedShipData, $email);
    // // Execute the statement
    // if (mysqli_stmt_execute($stmt)) {
    //     echo json_encode([
    //         "status" => "success",
    //         "message" => "address updated successfully",
    //     ]);
    // } else {
    //     echo json_encode([
    //         "status" => "error",
    //         "message" =>
    //             "Failed to update user address: " . mysqli_stmt_error($stmt),
    //     ]);
    // }
    // //.........
    // //.... UPDATE beluga_user_info table..
    // $query2 =
    //     "UPDATE `beluga_user_info` SET `address` = ?, `city` = ?, `state` = ?, `zip` = ? WHERE `email` = ?";
    // $stmt2 = mysqli_prepare($con, $query2);
    // if (!$stmt2) {
    //     echo json_encode([
    //         "status" => "error",
    //         "message" => "Query smt2 preparation failed: " . mysqli_error($con),
    //     ]);
    //     exit();
    // }
    // mysqli_stmt_bind_param(
    //     $stmt2,
    //     "sssss",
    //     $street,
    //     $city,
    //     $state,
    //     $zip,
    //     $email
    // );
    // //...........
    // if (mysqli_stmt_execute($stmt2)) {
    //     echo json_encode([
    //         "status" => "success",
    //         "message" =>
    //             "User profile and questionnaire updated at user_info successfully",
    //     ]);
    // } else {
    //     echo json_encode([
    //         "status" => "error",
    //         "message" =>
    //             "Failed to update user profile at user_info: " .
    //             mysqli_stmt_error($stmt),
    //     ]);
    // }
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
    $loginId = $apiUser;
    $password = $apiPass;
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
    // Properly close the query string
    //$query = "SELECT * FROM `beluga_customer_chat` WHERE `user_id` = '" . $fetchUserId . "' AND `inresponce` =". $fetchUserId;
    $query =
        "SELECT * FROM `beluga_customer_chat` WHERE `user_id` = '" .
        $fetchUserId .
        "' OR `inresponce` = '" .
        $fetchUserId .
        "'";
    $result = mysqli_query($con, $query);
    $supportchatdata = [];
    if ($result && mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
            $supportchatdata[] = $row;
        }
    } else {
        $supportchatdata = [];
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
    // Output as JSON
    header("Content-Type: application/json");
    echo json_encode($response);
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
        $allChats = [];
        $email = $_SESSION['currentUserData']['email'];
        //....Fetching chat from beluga_customer_chat table(supportchat)...
        $query = "SELECT * FROM `beluga_user_info` WHERE `email` = '".$email."' limit 1";
        $result = mysqli_query($con,$query);
        $row   = mysqli_fetch_assoc($result);
        $user_id = $row['id'];
        //...user sent message to CS
        $fetchChat = "SELECT * FROM `beluga_customer_chat` WHERE `user_id` =  ".$user_id ." OR `inresponce` = ".$user_id ." ORDER BY createdAt ASC";
        $chatResult = mysqli_query($con,$fetchChat);
        while($row = mysqli_fetch_assoc($chatResult)){

            $textedBy = strtolower(trim($row['textedBy']));
            $isSupport = ($textedBy === 'support');
            $data = [
                'id'      => $row['id'],
                'message' => $row['message'],
                'sentBy'  => $row['textedBy'],
                'date'    => $row['createdAt'],
                'event'   => 'SUPPORT_CHAT',
                'senderType' => $isSupport ? 'support' : 'user'
            ];
            array_push($allChats, $data);
        }
        //...CS to user sent message...
        $fetchdocChat1 = "SELECT * FROM `beluga_custom_doctor_chat` WHERE `user_id` =  ".$user_id ." OR `inresponce` = ".$user_id ." ORDER BY createdAt ASC";
        $docchatResult1 = mysqli_query($con, $fetchdocChat1);
        while ($rowdoc1 = mysqli_fetch_assoc($docchatResult1)) {
            $data2 = [
                "id" => $rowdoc1["id"],
                "message" => $rowdoc1["message"],
                "sentBy" => $rowdoc1["textedBy"],
                "date" => $rowdoc1["createdAt"],
                "event"   => "DOCTOR_CHAT"
            ];
            array_push($allChats, $data2);
        }
        //......
        echo json_encode($allChats);
} elseif ($action == 41) { //tracking number on admin dashboard...
    global $con;
    $id = $_POST["userId"];
    $email = $_POST["email"];
    $orderID = [];
         $query = "SELECT * FROM `beluga_order_info` WHERE `email` = ?";
         $stmt = $con->prepare($query);
         $stmt->bind_param("s", $email);
         $stmt->execute();
         $result = $stmt->get_result();
         if ($result->num_rows > 0) {
              $rows = $result->fetch_all(MYSQLI_ASSOC); // Fetch all rows
            //   foreach ($rows as $row) {
            //       $orderID[] = $row['orderid']; // Store each order ID
            //   }
              foreach ($rows as $row) {
                $orderID[] = [
                    'orderid' => $row['orderid'],
                    'imageurl' => $row['imageUrl'] ?? ''
                ];
            }  // store order id and image
         }
         //..after fetching orders of the customer...
         $results = [];
        
                foreach ($orderID as $orderData) {
            $orderId = $orderData['orderid'];
            $imageUrl = $orderData['imageurl'];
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
            $decodedResponse = json_decode($response, true);
            if (
                !isset($decodedResponse["result"]) ||
                $decodedResponse["result"] !== "ERROR"
            ) {
              // Inject image URL into each item
            $items = &$decodedResponse['message']['data'][0]['items'];
            if (!empty($items) && is_array($items)) {
                // Convert items from object to array if keys are productIds
                $items = array_values($items); // <--- KEY FIX
                foreach ($items as &$item) {
                    $item['imageurl'] = $imageUrl;
                }
                // Reassign back
                $decodedResponse['message']['data'][0]['items'] = $items;
            }

            // 2. Fetch fulfillment info
        $fulCurl = curl_init();
        curl_setopt_array($fulCurl, [
            CURLOPT_URL => "https://api.konnektive.com/fulfillment/query/?loginId=".$apiUser."&password=".$apiPass."&orderId=" . urlencode($orderId),
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_CUSTOMREQUEST => "GET"
        ]);
        $fulfillmentResponse = curl_exec($fulCurl);
        curl_close($fulCurl);
        $fulfillmentData = json_decode($fulfillmentResponse, true);

        // 3. Attach fulfillment info
        if (!empty($fulfillmentData['result']) && $fulfillmentData['result'] === 'SUCCESS') {
            $decodedResponse['fulfillment'] = $fulfillmentData['message']['data'][0]['shipments'][0] ?? [];
        }


    // $results[$orderId] = [
    //     'apiResponse' => $decodedResponse,
    //     'imageurl' => $imageUrl
    // ];
    $decodedResponse['imageurl'] = $imageUrl;
    $results[$orderId] = $decodedResponse;
            }
        }
        // Return JSON response
        echo json_encode($results, JSON_PRETTY_PRINT);
} elseif ($action == 42) {
            global $con;
            $resultarr = [];
            if (isset($_POST['chooseorderId'])) {
                $orderIds = $_POST['chooseorderId'];
                $chssedemail = $_POST['chssedemail'];
                // Fetch order status
                $curl = curl_init();
                curl_setopt_array($curl, [
                    CURLOPT_URL => "https://api.konnektive.com/order/query/?loginId=".$apiUser."&password=".$apiPass."&orderId=" . $orderIds,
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
                $data = json_decode($response, true);
                //echo json_encode($data, JSON_PRETTY_PRINT); exit(); 
                if (!empty($data['message']['data'][0]['orderStatus'])) {
                    $orderStatus = $data['message']['data'][0]['orderStatus'];
                    $resultarr['orderStatus'] = $orderStatus; // ✅ Add to result array
                }
                    //new logic to fetch product
                    
                    $items = $data['message']['data'][0]['items'] ?? [];

                    $queryimg = "SELECT `imageUrl`, `imageUrlUpsell` FROM `beluga_order_info` WHERE `orderid` = '" . $orderIds . "' LIMIT 1";
                    $resAlt = mysqli_fetch_assoc(mysqli_query($con, $queryimg));

                    $imageUrl = $resAlt['imageUrl'] ?? null;
                    $imageUrlUpsell = $resAlt['imageUrlUpsell'] ?? null;

                    $resultarr = []; // initialize

                    if (!empty($items) && is_array($items)) {
                        $i = 0;
                        $resultarr['itemNames'] = []; // create array under key 'itemNames'

                        foreach ($items as $item) {
                            if (!empty($item['name'])) {
                                $resultarr['itemNames'][] = [
                                    'itemName' => $item['name'],
                                    'imageUrl' => ($i == 0) ? $imageUrl : $imageUrlUpsell
                                ];
                                $i++;
                            }
                        }
                    }


                    //echo json_encode($resultarr['itemNames'], JSON_PRETTY_PRINT); exit();


                // STEP 2: Fulfillment API for tracking
                        $fulfillmentCurl = curl_init();
                        curl_setopt_array($fulfillmentCurl, [
                            CURLOPT_URL => "https://api.konnektive.com/fulfillment/query/",
                            CURLOPT_RETURNTRANSFER => true,
                            CURLOPT_ENCODING => "",
                            CURLOPT_MAXREDIRS => 10,
                            CURLOPT_TIMEOUT => 0,
                            CURLOPT_FOLLOWLOCATION => true,
                            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                            CURLOPT_CUSTOMREQUEST => "POST",
                            CURLOPT_POSTFIELDS => http_build_query([
                                'loginId' => '".$apiUser."',
                                'password' => '".$apiPass."',
                                'orderId' => $orderIds
                            ]),
                        ]);
                        $fulfillmentResponse = curl_exec($fulfillmentCurl);
                        curl_close($fulfillmentCurl);
                        $fulfillmentData = json_decode($fulfillmentResponse, true);

                        if (!empty($fulfillmentData['result']) && $fulfillmentData['result'] === 'SUCCESS') {
                            $shipmentInfo = $fulfillmentData['orders'][0] ?? [];

                            $resultarr['trackingNumber'] = $shipmentInfo['trackingNumber'] ?? '';
                            $resultarr['shippingCarrier'] = $shipmentInfo['shipCarrier'] ?? '';
                            $resultarr['fulfillmentStatus'] = $shipmentInfo['status'] ?? '';
                            $resultarr['shippedDate'] = $shipmentInfo['shippedDate'] ?? null;
                        }






                // Check questionnaire
                $query = "SELECT * FROM `beluga_user_info` WHERE `email`='" . $chssedemail . "'";
                $res = mysqli_fetch_assoc(mysqli_query($con, $query));
                $questionaire = json_decode($res['questionaire'], true);
                if (empty($questionaire)) {
                    $queryAlt = "SELECT `questionaire` FROM `beluga_order_info` WHERE `email`='" . $chssedemail . "' LIMIT 1";
                    $resAlt = mysqli_fetch_assoc(mysqli_query($con, $queryAlt));
                    $altQuestionaire = (!empty($resAlt['questionaire'])) ? json_decode($resAlt['questionaire'], true) : null;
                }
                $isCompleted = !empty($questionaire) || !empty($altQuestionaire);
                $resultarr['isCompleted'] = $isCompleted;
               

                //...............
             $querypres = "SELECT MAX(status) as max_status, MAX(cs_approved) as cs_approved  FROM beluga_prescribed_meds_custom WHERE orderid = '$orderIds'";
            $resAlt = mysqli_fetch_assoc(mysqli_query($con, $querypres));
            $status = $resAlt['max_status'];
            $csApproved = $resAlt['cs_approved'] ?? 0;
            if (is_null($status)) {
                $resultarr['statusLabel'] = 'Pending'; // No record found
            } else {
                $resultarr['statusLabel'] = ($status == 1) ? 'Approved' : 'Rejected';
            }
            $resultarr['csApproved'] = (int)$csApproved;
            } else {
                $resultarr['error'] = "No order IDs received.";
            }
echo json_encode($resultarr, JSON_PRETTY_PRINT);
} elseif ($action == 43) {
    global $con;
    $email = $_SESSION["currentUserData"]["email"];
    $id = $_SESSION["currentUserData"]["id"];
    $name = $_SESSION["currentUserData"]["firstName"]." ".$_SESSION["currentUserData"]["lastName"];
    $text = isset($_POST["text"]) ? $_POST["text"] : "";
    $docId = isset($_POST["docId"]) ? $_POST["docId"] : "";
    $createdAt = date("Y-m-d H:i:s");
    $seen = "No";
    $query = "INSERT INTO `beluga_custom_doctor_chat` (`user_id`, `message`, `createdAt`, `seen`,`textedBy`, `doc_id`) VALUES (?, ?, ?, ?, ?, ?)";
    $stmt = $con->prepare($query);
    if (!$stmt) {
        $responsecnsl["status"] = "error";
        $responsecnsl["message"] = "custom_doctor_chat Query preparation failed";
        exit();
    }
    $stmt->bind_param("ssssss", $id, $text, $createdAt, $seen, $name, $docId);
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
} elseif ($action == 44) {  //Order tab..
   // global $con;
   //  $email = $_SESSION["currentUserData"]["email"];
   //  $id = $_SESSION["currentUserData"]["id"];
   //  $name = $_SESSION["currentUserData"]["firstName"]." ".$_SESSION["currentUserData"]["lastName"];
   //  $chooseorderId = isset($_POST["chooseorderId"]) ? $_POST["chooseorderId"] : "";
}
elseif ($action == 45) {
        $allChats = [];
        $email = $_POST['email'];
        //....Fetching chat from beluga_customer_chat table(supportchat)...
        $query = "SELECT * FROM `beluga_user_info` WHERE `email` = '".$email."' limit 1";
        $result = mysqli_query($con,$query);
        $row   = mysqli_fetch_assoc($result);
        $user_id = $row['id'];
        //...user sent message to CS
        $fetchChat = "SELECT * FROM `beluga_customer_chat` WHERE `user_id` =  ".$user_id ." OR `inresponce` = ".$user_id ." ORDER BY createdAt ASC";
        $chatResult = mysqli_query($con,$fetchChat);
        while($row = mysqli_fetch_assoc($chatResult)){
            $data = [
                'id'      => $row['id'],
                'message' => $row['message'],
                'sentBy'  => $row['textedBy'],
                'date'    => $row['createdAt']
            ];
            array_push($allChats, $data);
        }
        //...CS to user sent message...
        $fetchdocChat1 = "SELECT * FROM `beluga_custom_doctor_chat` WHERE `user_id` =  ".$user_id ." OR `inresponce` = ".$user_id ." ORDER BY createdAt ASC";
        $docchatResult1 = mysqli_query($con, $fetchdocChat1);
        while ($rowdoc1 = mysqli_fetch_assoc($docchatResult1)) {
            $data2 = [
                "id" => $rowdoc1["id"],
                "message" => $rowdoc1["message"],
                "sentBy" => $rowdoc1["textedBy"],
                "date" => $rowdoc1["createdAt"],
            ];
            array_push($allChats, $data2);
        }
        //......
        echo json_encode($allChats);
} elseif ($action == 46) {
        global $con;
        $userId = isset($_POST["userId"]) ? intval($_POST["userId"]) : 0; // Sanitize input
        $review = '1';
        $responsecnsl = []; // Initialize response array
        if ($userId <= 0) {
            $responsecnsl["status"] = "error";
            $responsecnsl["message"] = "Invalid user ID";
            echo json_encode($responsecnsl);
            exit();
        }
        $query = "UPDATE `beluga_user_info` SET `doc_reviewed_notification` = ? WHERE `id` = ?";
        $stmt = $con->prepare($query);
        if (!$stmt) {
            $responsecnsl["status"] = "error";
            $responsecnsl["message"] = "Query preparation failed: " . $con->error;
            echo json_encode($responsecnsl);
            exit();
        }
        $stmt->bind_param("si", $review, $userId);
        if ($stmt->execute()) {
            $responsecnsl["status"] = "success";
            $responsecnsl["message"] = "Data updated successfully";
        } else {
            $responsecnsl["status"] = "error";
            $responsecnsl["message"] = "Update failed: " . $stmt->error;
        }
        $stmt->close();
        echo json_encode($responsecnsl);
}

elseif ($action == 99) {


   $email = $_SESSION['currentUserData']['email'];
$userFname = $_SESSION['currentUserData']['firstName'] . " " . $_SESSION['currentUserData']['lastName'];
$userID = $_SESSION['currentUserData']['id'];
$response = [];

// 🔹 1. Fetch undismissed chat messages
$chatSql = "
    SELECT c.*, u.firstName, u.lastName 
    FROM beluga_custom_doctor_chat c 
    JOIN beluga_user_info u ON c.user_id = u.id 
    WHERE c.textedBy != ? AND c.doc_id = ? 
      AND (c.is_dismissed IS NULL OR c.is_dismissed = 0)
    ORDER BY c.createdAt DESC
";

$stmt = mysqli_prepare($con, $chatSql);
mysqli_stmt_bind_param($stmt, "si", $userFname, $userID);
mysqli_stmt_execute($stmt);
$chatResult = mysqli_stmt_get_result($stmt);

while ($row = mysqli_fetch_assoc($chatResult)) {
    $response[] = [
        "id" => $row["id"],
        "message" => $row["message"],
        "user_id" => $row["user_id"],
        "user_name" => $row["firstName"] . " " . $row["lastName"],
        "is_dismissed" => $row["is_dismissed"],
        "type" => "chat"
    ];
}
mysqli_stmt_close($stmt);

// 🔹 2. Fetch NEW assignments where notified = 0
$assignSql = "
    SELECT a.id AS assign_id, a.patient_id, u.firstName, u.lastName 
    FROM beluga_doctor_patient_assignments a 
    JOIN beluga_user_info u ON a.patient_id = u.id 
    WHERE a.doctor_id = ? AND a.notified = 0
    ORDER BY a.assigned_at DESC
";

$stmtAssign = mysqli_prepare($con, $assignSql);
mysqli_stmt_bind_param($stmtAssign, "i", $userID);
mysqli_stmt_execute($stmtAssign);
$assignResult = mysqli_stmt_get_result($stmtAssign);

$assignIds = []; // Track IDs to update later

while ($row = mysqli_fetch_assoc($assignResult)) {
    $assignId = $row["assign_id"];
    $assignIds[] = $assignId;

    $response[] = [
        "id" => "assign_" . $assignId,
        "message" => "New patient assigned: " . $row["firstName"] . " " . $row["lastName"],
        "user_id" => $row["patient_id"],
        "user_name" => $row["firstName"] . " " . $row["lastName"],
        "is_dismissed" => 0,
        "type" => "assignment"
    ];
}
mysqli_stmt_close($stmtAssign);


// $newPurchaseSql = "
//     SELECT 
//     boi1.email, 
//     ANY_VALUE(boi1.purchaseCamPID) AS purchaseCamPID,
//     ANY_VALUE(boi1.customerid) AS customerid, 
//     ANY_VALUE(u.firstName) AS firstName, 
//     ANY_VALUE(u.lastName) AS lastName
// FROM beluga_order_info boi1
// JOIN beluga_user_info u ON boi1.email = u.email
// WHERE boi1.source = 'belugaquiz' AND boi1.purchase_notified = 0
//   AND EXISTS (
//       SELECT 1 FROM beluga_order_info boi2
//       WHERE boi2.email = boi1.email
//         AND boi2.purchaseCamPID != boi1.purchaseCamPID
//         AND boi2.source = 'belugaquiz'
//   )
// GROUP BY boi1.email;
// ";

$newPurchaseSql = "
    SELECT 
    boi1.email, 
    ANY_VALUE(boi1.purchaseCamPID) AS purchaseCamPID,
    ANY_VALUE(boi1.customerid) AS customerid, 
    ANY_VALUE(u.firstName) AS firstName, 
    ANY_VALUE(u.lastName) AS lastName
FROM beluga_order_info boi1
JOIN beluga_user_info u ON boi1.email = u.email
WHERE boi1.purchase_notified = 0
  AND EXISTS (
      SELECT 1 FROM beluga_order_info boi2
      WHERE boi2.email = boi1.email
        AND boi2.purchaseCamPID != boi1.purchaseCamPID
  )
GROUP BY boi1.email;
";



$purchaseResult = mysqli_query($con, $newPurchaseSql);
if ($purchaseResult && mysqli_num_rows($purchaseResult) > 0) {
    $purchaseIds = [];
    while ($row = mysqli_fetch_assoc($purchaseResult)) {
        $response[] = [
            "id" => "purchase_" . $row["customerid"] . "_" . $row["purchaseCamPID"],
            "message" => "Patient " . $row["firstName"] . " " . $row["lastName"] . " purchased another product.",
            "user_id" => $row["customerid"],
            "user_name" => $row["firstName"] . " " . $row["lastName"],
            "email" => $row["email"],
            "is_dismissed" => 0,
            "type" => "purchase"
        ];

        $purchaseIds[] = $row["purchaseCamPID"];
    }
}






// 🔹 3. Mark assignments as notified so they don't repeat
if (!empty($assignIds)) {
    $placeholders = implode(',', array_fill(0, count($assignIds), '?'));
    $types = str_repeat('i', count($assignIds));
    $updateSql = "UPDATE beluga_doctor_patient_assignments SET notified = 1 WHERE id IN ($placeholders)";
    $stmtUpdate = mysqli_prepare($con, $updateSql);
    mysqli_stmt_bind_param($stmtUpdate, $types, ...$assignIds);
    mysqli_stmt_execute($stmtUpdate);
    mysqli_stmt_close($stmtUpdate);
}


if (!empty($purchaseIds)) {
    $placeholders = implode(',', array_fill(0, count($purchaseIds), '?'));
    $types = str_repeat('s', count($purchaseIds));
    $updateSql = "UPDATE beluga_order_info SET purchase_notified = 1 WHERE purchaseCamPID IN ($placeholders)";
    $stmtUpdate = mysqli_prepare($con, $updateSql);
    mysqli_stmt_bind_param($stmtUpdate, $types, ...$purchaseIds);
    mysqli_stmt_execute($stmtUpdate);
    mysqli_stmt_close($stmtUpdate);
}





// 🔚 Final response
echo json_encode($response);
exit;




    // $email = $_SESSION['currentUserData']['email'];
    // $userFname = $_SESSION['currentUserData']['firstName']." ".$_SESSION['currentUserData']['lastName'];
    // $userID = $_SESSION['currentUserData']['id'];
    // $response = [];

    // // Fetch all undismissed user messages
    // $sql = "SELECT c.*, u.firstName, u.lastName 
    //         FROM beluga_custom_doctor_chat c 
    //         JOIN beluga_user_info u ON c.user_id = u.id 
    //         WHERE c.textedBy != '$userFname' AND c.doc_id = '$userID'
    //           AND (c.is_dismissed IS NULL OR c.is_dismissed = 0)
    //         ORDER BY c.createdAt DESC";

    // $result = mysqli_query($con, $sql);
    // while ($row = mysqli_fetch_assoc($result)) {
    //     $response[] = [
    //         "id" => $row["id"],
    //         "message" => $row["message"],
    //         "user_id" => $row["user_id"],
    //         "user_name" => $row["firstName"] . " " . $row["lastName"],
    //         "is_dismissed" => $row["is_dismissed"]
    //     ];
    // }

    // echo json_encode($response);
    // exit;
}


elseif ($action == "dismiss_notification") {
    $userId = intval($_POST['user_id']);
    $messageId = intval($_POST['message_id']); // ✅ get message ID

    $stmt = $con->prepare("UPDATE beluga_custom_doctor_chat SET is_dismissed = 1 WHERE id = ? AND user_id = ?");
    $stmt->bind_param("ii", $messageId, $userId);
    $stmt->execute();

    echo json_encode(["success" => true]);
    exit;
}

else if ($_POST['action'] == 'get_user_notes') {
    $userId = intval($_POST['user_id']);
    $notes = [];
    $sql = "SELECT note, added_by, created_at FROM beluga_user_notes WHERE user_id = ? ORDER BY created_at DESC";
    $stmt = $con->prepare($sql);
    $stmt->bind_param("i", $userId);
    $stmt->execute();
    $result = $stmt->get_result();
    while ($row = $result->fetch_assoc()) {
        $notes[] = $row;
    }
    echo json_encode($notes);
    exit;
}
else if ($_POST['action'] == 'save_user_note') {
    $userId = intval($_POST['user_id']);
    $note = trim($_POST['note']);
    $addedBy = 'Admin'; // Or fetch current session admin name/email
    $sql = "INSERT INTO beluga_user_notes (user_id, note, added_by) VALUES (?, ?, ?)";
    $stmt = $con->prepare($sql);
    $stmt->bind_param("iss", $userId, $note, $addedBy);
    $stmt->execute();
    echo "Note added";
    exit;
}
else if ($_POST['action'] == 'get_user_notes_cs') {
    $userId = intval($_POST['user_id']);
    $notes = [];
    $sql = "SELECT note, added_by, created_at FROM beluga_user_notes WHERE user_id = ? ORDER BY created_at DESC";
    $stmt = $con->prepare($sql);
    $stmt->bind_param("i", $userId);
    $stmt->execute();
    $result = $stmt->get_result();
    while ($row = $result->fetch_assoc()) {
        $notes[] = $row;
    }
    echo json_encode($notes);
    exit;
}
else if ($_POST['action'] == 'save_user_note_cs') {
    $userId = intval($_POST['user_id']);
    $note = trim($_POST['note']);
    $addedBy = 'Support'; // Or fetch current session admin name/email
    $sql = "INSERT INTO beluga_user_notes (user_id, note, added_by) VALUES (?, ?, ?)";
    $stmt = $con->prepare($sql);
    $stmt->bind_param("iss", $userId, $note, $addedBy);
    $stmt->execute();
    echo "Note added";
    exit;
}
else if ($_POST['action'] == 'get_user_notes_doc') {
    $userId = intval($_POST['user_id']);
    $notes = [];
    $sql = "SELECT note, added_by, created_at FROM beluga_user_notes WHERE user_id = ? ORDER BY created_at DESC";
    $stmt = $con->prepare($sql);
    $stmt->bind_param("i", $userId);
    $stmt->execute();
    $result = $stmt->get_result();
    while ($row = $result->fetch_assoc()) {
        $notes[] = $row;
    }
    echo json_encode($notes);
    exit;
}
else if ($_POST['action'] == 'save_user_note_doc') {
    $userId = intval($_POST['user_id']);
    $note = trim($_POST['note']);
     $email = $_SESSION["currentUserData"]["email"];
    $querys = "SELECT * FROM `beluga_user_info` WHERE `email` = '" . $email . "'";
    $resstate = mysqli_fetch_assoc(mysqli_query($con, $querys));
    //print_r($resstate);
    $doctor_id = $resstate['id'];
    $doctorName = $resstate["firstName"] . " " . $resstate["lastName"];
    $addedBy = $doctorName; // Or fetch current session admin name/email
    $sql = "INSERT INTO beluga_user_notes (user_id, note, added_by) VALUES (?, ?, ?)";
    $stmt = $con->prepare($sql);
    $stmt->bind_param("iss", $userId, $note, $addedBy);
    $stmt->execute();
    echo "Note added";
    exit;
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
function returnUserProfile()
{
    global $con;
    // For fetching card details from konnective CRM..............................
    $currdate = date("m/d/y");
    $curl = curl_init();
    curl_setopt_array($curl, [
        CURLOPT_URL =>
            "https://api.konnektive.com/customer/query/?loginId=".".$apiUser."."&password=$apiPass&startDate=09/09/14&endDate=" .
            $currdate ."&emailAddress=" .$_SESSION["currentUserData"]["email"],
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
    //....Query Urder API....
    //... get customer info from DB...
    $query ="SELECT * from `beluga_user_info` WHERE `email` = '" .$_SESSION["currentUserData"]["email"] ."'";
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
