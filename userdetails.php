<?php
   session_start();
     $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? "https://" : "http://";
     $host = $_SERVER['HTTP_HOST'];
     $scriptDir = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\');
     $baseURL = $protocol . $host . $scriptDir . '/';
     $baseURLimg = $protocol . $host . $scriptDir . '/api/';
   $userLoggedInRole = $_SESSION['currentUserData']['role'];
   if(!isset($_SESSION['isLoggedIn']) || $_SESSION['isLoggedIn'] != true){
      $_SESSION['flashSession'] = json_encode(["type" => "error", "message" => "Please login first"]);
      header("Location: "."/login.php");
      exit();
   }
  
    include_once('dbConfig.php');
    include_once('kkconf.php');
     //...........
     $currentUser_id = $_GET['ID']; // from the url
     $docid = $_SESSION['currentUserData']['id'];
     //echo $docid;
     $urlquery="SELECT * FROM `beluga_user_info` WHERE `id`='".$currentUser_id."'";
     $urlres = mysqli_fetch_assoc(mysqli_query($con,$urlquery));
     $firstName = $urlres["firstName"];
     $lastName = $urlres["lastName"];
     $email = $urlres["email"];
     //...image part...
     $prescriptionImage = $urlres["prescriptionImage"];
     $represcriptionImage = $urlres["represcriptionImage"];
     $identityVerificationImage = $urlres["identityVerificationImage"];
     $fullBodyImage = $urlres["fullBodyImage"];
     $prescriptionApproved = $urlres["prescriptionApproved"];
     $shippingAddress1 = $urlres['address'] ?? "";
               $shippingCity = $urlres['city'] ?? "";
                  $shippingState = $urlres['state'] ?? "";
                  $shippingCountry = "US";
               $shippingZip = $urlres['zip'] ?? "";
                 $shipAddress = "$shippingAddress1, $shippingCity, $shippingState, $shippingCountry, $shippingZip";
     //...............
     $userID = $currentUser_id; //ID from the beluga_user_info table
     $userFname = $firstName." ".$lastName; //ID from the beluga_user_info table
//....get orderID.........
         $orderID = [];
         $shipData = null;
        // $shipAddress = null;
         $query = "SELECT * FROM `beluga_order_info` WHERE `email` = ?";
         $stmt = $con->prepare($query);
         $stmt->bind_param("s", $email);
         $stmt->execute();
         $result = $stmt->get_result();
        $validOrders = []; // Will hold only orders with a valid orderStatus
       // $shipAddress = '';
         if ($result->num_rows > 0) {
          $rows = $result->fetch_all(MYSQLI_ASSOC); // Fetch all rows
          foreach ($rows as $row) {
              $orderId = $row['orderid']; // ✅ Assign current order ID
                $orderID[] = $orderId;      // Still keep for other use if needed
             
              // Call Konnektive API
        $curl = curl_init();
        curl_setopt_array($curl, [
            CURLOPT_URL => "https://api.konnektive.com/order/query/?loginId=".$apiUser."&password=".$apiPass."&includeCustomFields=1&orderId=" . $orderId,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_CUSTOMREQUEST => "POST"
        ]);
        $response = curl_exec($curl);

        curl_close($curl);
        $data = json_decode($response, true);
        $dataenc = json_encode($data);
             
            if (!empty($data['message']['data'][0]['orderStatus'])) {
                $orderData = $data['message']['data'][0];
                // Extract item names
                $itemNames = [];
                foreach ($orderData['items'] as $item) {
                    $itemNames[] = $item['name'];
                }


                //....Custom fields...
                $customFieldsNames = [];
                if (!empty($orderData['customFields']['frequency'])) {
                    $customFieldsNames[] = $orderData['customFields']['frequency'];
                }
                 // Determine subscription status
             $subscriptionStatus = 'UNKNOWN';

                  foreach ($orderData['items'] as $item) {
        $purchaseStatus = $item['purchaseStatus'] ?? '';
        $cancellationScheduled = $item['cancellationScheduled'] ?? '0';

        if ($purchaseStatus === 'ACTIVE' && $cancellationScheduled === '1') {
            $subscriptionStatus = 'Scheduled for Cancellation';
        } elseif ($purchaseStatus === 'ACTIVE') {
            $subscriptionStatus = 'Active';
        } elseif ($purchaseStatus === 'CANCELLED' || $purchaseStatus === 'INACTIVE') {
            $subscriptionStatus = 'Cancelled';
        } else {
            $subscriptionStatus = $purchaseStatus ?: 'UNKNOWN';
        }

        break; // Only use the first item for now
    }

                $validOrders[] = [
                    'orderId' => $orderData['orderId'],
                    'items' => $itemNames,
                    'frequency' => $customFieldsNames,
                    'orderStatus' => $subscriptionStatus
                ];
            }
             
          }
         }
     //...........
     $query="SELECT * FROM `beluga_user_info` WHERE `email`='".$email."'";
     $res = mysqli_fetch_assoc(mysqli_query($con,$query));
     $questionaire = json_decode($res['questionaire'],true);
     //echo "<pre>";
     //print_r($res);
     //echo "</pre>";
     $currentUserState = $res["state"];
     $usersource = $res["source"];
     $belugasubmt = $res["beluga_submitted"];
     $nadsubmit = $res["nad_submitted"];
     $edsubmit = $res["ed_submitted"];
   
     //...
      $docquery = "SELECT * FROM `beluga_user_info`
             WHERE `id` != ".$currentUser_id."
             AND `role` = 'doc'
             AND (FIND_IN_SET('".$currentUserState."', `state`) OR `state` = '')";
      $resdoc = mysqli_query($con,$docquery);
      $allDocs = [];
       while($row = mysqli_fetch_assoc($resdoc)){
           $user = [
               'id'=>$row['id'],
               'name'=>$row['firstName']." ".$row['lastName'],
               'email'=> $row['email']
           ];
           array_push($allDocs,$user);
       }
       //....get orderID.........
         $orderID = [];
         
         $query = "SELECT * FROM `beluga_order_info` WHERE `email` = ?";
         $stmt = $con->prepare($query);
         $stmt->bind_param("s", $email);
         $stmt->execute();
         $result = $stmt->get_result();
         if ($result->num_rows > 0) {
          $rows = $result->fetch_all(MYSQLI_ASSOC); // Fetch all rows
          foreach ($rows as $row) {
              $orderID[] = $row['orderid']; // Store each order ID
              
          }
         }
    ?>
<!DOCTYPE html>
<html lang="en">
   <head>
      <meta name="viewport" content="width=device-width,initial-scale=1,maximum-scale=1,user-scalable=no" />
      <title>Account Management Page - RX Health</title>
      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.css" integrity="sha512-5A8nwdMOWrSz20fDsjczgUidUBR8liPYU+WymTZP1lmY9G6Oc7HlZv156XqnsgNUzTyMefFTcsFH/tnJE/+xBg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
      <link href="css/tabs.css?v=768" rel="stylesheet" />
      <link rel="preconnect" href="https://fonts.googleapis.com">
      <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
      <link href="https://fonts.googleapis.com/css2?family=Open+Sans:ital,wght@0,300..800;1,300..800&display=swap"
         rel="stylesheet">
      <link rel="stylesheet" href="css/universal.css?65.56">
      <link rel="stylesheet" href="css/popup.css?650.50296">
      <link rel="stylesheet" href="css/lightbox.min.css">
      <link rel="shortcut icon" type="image/x-icon" href="images/favicon.png">
      <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
      <!-- Select2 CSS -->
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<!-- Select2 JS -->
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
      <style type="text/css">
         /* The snackbar - position it at the bottom and in the middle of the screen */
         #snackbar {
           visibility: hidden; /* Hidden by default. Visible on click */
           min-width: 250px; /* Set a default minimum width */
           margin-left: -125px; /* Divide value of min-width by 2 */
           background-color: #333; /* Black background color */
           color: #fff; /* White text color */
           text-align: center; /* Centered text */
           border-radius: 2px; /* Rounded borders */
           padding: 16px; /* Padding */
           position: fixed; /* Sit on top of the screen */
           z-index: 999999999999999999999999; /* Add a z-index if needed */
           left: 50%; /* Center the snackbar */
           bottom: 30px; /* 30px from the bottom */
           opacity: 1;
         }
         /* Show the snackbar when clicking on a button (class added with JavaScript) */
         #snackbar.show {
           visibility: visible; /* Show the snackbar */
           /* Add animation: Take 0.5 seconds to fade in and out the snackbar.
           However, delay the fade out process for 2.5 seconds */
           -webkit-animation: fadein 0.5s, fadeout 0.5s 2.5s;
           animation: fadein 0.5s, fadeout 0.5s 2.5s;
         }
         /* Animations to fade the snackbar in and out */
         @-webkit-keyframes fadein {
           from {bottom: 0; opacity: 0;}
           to {bottom: 30px; opacity: 1;}
         }
         @keyframes fadein {
           from {bottom: 0; opacity: 0;}
           to {bottom: 30px; opacity: 1;}
         }
         @-webkit-keyframes fadeout {
           from {bottom: 30px; opacity: 1;}
           to {bottom: 0; opacity: 0;}
         }
         @keyframes fadeout {
           from {bottom: 30px; opacity: 1;}
           to {bottom: 0; opacity: 0;}
         }
         .successColor,.errorColor {
            font-weight: bolder;
         }
         .successColor{
            color : limegreen;
         }
         .errorColor {
            color : tomato;
         }
         .viewInvoice:hover{
          cursor : pointer !important;
         }
          /*         */
          .quick-start-cards div img {
                max-width: 300px !important;
                height: 300px !important;
                object-fit: contain !important;
                display: block !important;
                margin-left:auto;
                margin-right:auto;
            }
            .quick-start-cards{
              display: grid;
              grid-template-columns: 1fr 1fr;
              width: 100%;
              max-width: 500px;
              margin-left: auto;
              margin-right: auto;
            }
            span#presresponce{
              font-size:18px;
            }
            @media (max-width: 490px) {
              .tabs{
                justify-content: flex-start;
              }
              .quick-start-cards div img{
                max-width: 100%!important;
                height: auto!important;
              }
              .quick-start-container{
                padding-left:0;
                padding-right:0;
              }
         }
         .feetninches.ship-address-modify {
              flex-flow: column;
          }
         .feetninches.ship-address-modify a {
            text-decoration: none;
            color: #000;
            background: #2e9bf4;
            color: #fff;
            display: inline-block;
            width: 180px;
            text-align: center;
            padding-top: 5px;
            padding-bottom: 5px;
            border-radius: 8px;
        }
        #updateadress {
            text-decoration: none;
            background: #2e9bf4;
            color: #fff;
            padding: 6px 10px 6px 10px;
            display: inline-block;
            border-radius: 5px;
            }
            #questionnaire .regiet{
               position:relative;
               background: #f9f9f9;
            }
            #questionnaire .regiet_sec{
               height: auto;
               padding-top:0;
            }
            #questionnaire .regiet_sec .header_top {
               border-top: 1px solid #ddd;
               }
               .form-group.instructionpart.medpresSec {
                  flex-flow: column;
               }
               .full100.d-flex {
                  display: flex;
                  column-gap: 15px;
                  }
                  #approvedmed,#rejectmed {
                  text-decoration: none;
                  display: inline-block;
                  background: green;
                  color: #fff;
                  padding: 8px 12px 8px 12px;
                  border-radius: 8px;
                  }
                  #rejectmed{
                     background: red;
                  }
            #orderquery {
            border-radius: 8px;
            padding: 6px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            }
            .table-responsive {
    display: block;
    width: 100%;
    overflow-x: auto;
    -webkit-overflow-scrolling: touch;
    -ms-overflow-style: -ms-autohiding-scrollbar;
    max-height: 600px;
}
.table-responsive table {
    width: 100%;
    max-width: 100%;
    margin-bottom: 1rem;
    background-color: transparent;
}
 .table-responsive table th:nth-child(1) {  border-left: 2px solid #a4a4a4;}
.table-responsive table  thead{position: -webkit-sticky;
    position: sticky;background: #fff;
    top: 0;
    z-index: 9;}
    .disabled-link {
  pointer-events: none;
  opacity: 0.5;
  cursor: not-allowed;
}
      </style>
   </head>
   <body>
      <header>
         <div class="header-wrapper">
            <div class="w-48">
               <img src="images/sine_up_logo.png?v=9.8" alt="" class="top_logo" />
            </div>
            <!-- <div class="w-48 align-right">
               <a href="/logout.php" class="logout-txt">LOGOUT</a>
            </div> -->
         </div>
      </header>
      <div class="tab-wrapper">
         <h2 class="tab-header-user">Profile Details Of <span id="username"></span></h2>
         <div class="tabs">
            <!--<div class="tab active" onclick="showSection('orders')">Orders</div> -->
            <div class="tab" onclick="showSection('profile')" id="profltab">Profile</div>
            <?php if(($userLoggedInRole == 'customersupport') || ($userLoggedInRole == 'admin')) { ?>
            <div class="tab" onclick="showSection('billing')">Billing</div>
           <?php } ?>
            <?php if(($userLoggedInRole == 'doc') ||  ($userLoggedInRole == 'customersupport') || ($userLoggedInRole == 'admin')){ ?>
            <div class="tab" onclick="showSection('quick-start')">Images</div>
            <?php } ?>
            <?php if($userLoggedInRole == 'doc') { ?>
            <div class="tab" onclick="showSection('questionnaire')">Questionnaire</div>
             <div class="tab" onclick="showSection('chat')">Chat</div>
            <?php } ?>
         </div>
         <div id="orders" class="section active" style="display:none;">
            <div class="orders-tab">
               <h2>Order & Status Updates</h2>
               <p>Use this page to check the status of all your prescriptions & supplements</p>
               <div class="order-card">
                  <div class="product-image">
                     <img src="./images/small-vial-image.jpg?v=1.6" alt="Product Image">
                  </div>
                  <div class="order-content">
                     <div class="order-header">
                        <h3>Semaglutide</h3>
                        <span class="status">Processing</span>
                     </div>
                     <div class="timeline">
                        <div class="timeline-item">
                           <div class="status-icon completed">✔</div>
                           <div class="timeline-content">
                              <h4>Successful Payment</h4>
                              <p>Complete payment for your medication.</p>
                           </div>
                        </div>
                        <div class="timeline-item">
                           <div class="status-icon completed">✔</div>
                           <div class="timeline-content">
                              <h4>Medical Questionnaire</h4>
                              <p>This will be reviewed by our doctor in order to prescribe your medication.</p>
                           </div>
                        </div>
                        <div class="timeline-item">
                           <div class="status-icon pending">⚠</div>
                           <div class="timeline-content">
                              <h4>Final Doctor Approval</h4>
                              <p>Your doctor is reviewing your records. Please allow 24-48 hours.</p>
                              <a href="#">Re-Upload Images ❗ Only When Requested ❗ →</a>
                           </div>
                        </div>
                        <div class="timeline-item">
                           <div class="status-icon not-started"></div>
                           <div class="timeline-content">
                              <h4>Prescription Approved</h4>
                              <p>Your prescription has been approved by the doctor.</p>
                           </div>
                        </div>
                        <div class="timeline-item">
                           <div class="status-icon not-started"></div>
                           <div class="timeline-content">
                              <h4>Pharmacy is Fulfilling the order</h4>
                              <p>This usually takes 24 business hours to complete. Except on Sundays and recognized holidays.</p>
                           </div>
                        </div>
                        <div class="timeline-item">
                           <div class="status-icon not-started"></div>
                           <div class="timeline-content">
                              <h4>Medication has shipped</h4>
                              <p>Packages are sent 2 Day Express. Except on Sundays and recognized holidays.</p>
                           </div>
                        </div>
                        <div class="timeline-item">
                           <div class="status-icon not-started"></div>
                           <div class="timeline-content">
                              <h4>Medication Delivered </h4>
                              <p>Your medication was successfully delivered to your home.</p>
                           </div>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
         </div>
         <div id="profile" class="section">
            <h1>Manage Account</h1>
            <div class="divider"></div>
            <h2>Patient’s Profile</h2>
            <form>
               <div class="manage-profile-wrapper">
                  <div class="form-group">
                     <div class="half">
                        <label>First Name</label>
                        <input type="text" value="" id="fname" readonly>
                     </div>
                     <div class="half">
                        <label>Last Name</label>
                        <input type="text" value="" id="lname" readonly>
                     </div>
                  </div>
                  <div class="form-group">
                     <div class="half">
                        <label>Email</label>
                        <input type="email" value="" id="useremail" readonly>
                     </div>
                     <div class="half">
                        <label>Phone Number</label>
                        <div class="phone-input">
                           <input type="text" value="" maxlength="3" id="phno1" readonly>
                           <input type="text" value="" maxlength="3" id="phno2" readonly>
                           <input type="text" value="" maxlength="4" id="phno3" readonly>
                        </div>
                     </div>
                  </div>
                  <div class="checkbox-group">
                     <input type="checkbox">
                     <label>Text me with news and offers</label>
                  </div>
                  <div class="form-group">
                     <div class="half">
                        <label>Gender at Birth</label>
                        <select id=gender style="pointer-events: none; background-color: #e9ecef;">
                           <option value="male">Male</option>
                           <option value="female">Female</option>
                        </select>
                     </div>
                     <div class="half">
                        <label>Weight in Pounds (Lbs.)</label>
                        <input type="text" value="" id="userweight" readonly>
                     </div>
                  </div>
                  <div class="form-group">
                     <div class="full100">
                        <label>Height in Feet & Inches</label>
                        <div class="feetninches">
                           <input type="text" value="" id="userfeet" readonly>
                           <input type="text" value="" id="userinch" readonly>
                        </div>
                     </div>
                  </div>
               </div>
               <div class="manage-shipping-address">
                  <?php if($userLoggedInRole == 'customersupport') { ?>
                      <h2>Shipping Address</h2>
                  <div class="form-group">
                     <div class="half">
                        <label>Address</label>
                        <input type="text" value="<?php echo $shipAddress; ?>" id="useradress">
                     </div>
                     <div class="half">
                        <label>City</label>
                        <input type="text" value="<?php echo $shippingCity; ?>" id="usercity">
                     </div>
                  </div>
                  <div class="form-group">
                     <div class="half">
                        <label>State</label>
                        <input type="text" value="<?php echo $shippingState; ?>" id="userstate">
                     </div>
                     <div class="half">
                        <label>Zip</label>
                        <input type="text" value="<?php echo $shippingZip; ?>" id="userzip">
                     </div>
                  </div>
                  <div class="form-group">
                     <div class="full100">
                        <label>Country:</label>
                        <div class="feetninches ship-address-modify">
                           <input type="text" value="<?php echo $shippingCountry;?>" id=usercuntry>
                        </div>
                     </div>
                  </div>
                             <a href="javascript:void(0)" data-fname="<?php echo $firstName; ?>" data-lname="<?php echo $lastName; ?>" data-userid="<?php echo $currentUser_id; ?>" data-email="<?php echo $email; ?>" class="" id="updateadress">
                                 Modify</a>
                  <?php } else { ?>
                  
                 <?php } ?>
               </div>
          <?php if (!empty($validOrders)) {  ?>
         <div id="order-list" style="text-align:center; margin: 20px 0;">
            <!-- <label for="orderquery" style="display:block; margin-bottom: 8px; font-weight: bold; font-size: 16px;">
               Select an Order
            </label> -->
            <!-- <select id="orderquery" style="width: 50%; max-width: 400px;">
               <option value="" disabled selected>Select Order</option>
               <?php //foreach ($validOrders as $validOrderId) { ?>
               <option value="<?php //echo htmlspecialchars($validOrderId); ?>">
                  <?php //echo htmlspecialchars($validOrderId); ?>
               </option>
               <?php //} ?>
            </select> -->
            <select id="orderquery" style="width: 50%; max-width: 400px;">
                <option value="" disabled selected>Select Order</option>
                <?php foreach ($validOrders as $validOrder) { ?>
                    <option value="<?php echo htmlspecialchars($validOrder['orderId']); ?>" data-frequency="<?php echo htmlspecialchars(implode(', ', $validOrder['frequency'])); ?>" data-status="<?php echo htmlspecialchars($validOrder['orderStatus']); ?>">
                        <?php echo htmlspecialchars(implode(', ', $validOrder['items'])); ?>
                    </option>
                <?php } ?>
            </select>
         </div>
         <?php } ?>
               <div><h2>Prescription:</h2></div>
               <?php if($userLoggedInRole == 'doc') { ?>
               <div class="manage-prescription form-group medpresSec">
                  <div id="customerPrescription">
                    <select id="prescription_mode" class="form-select">
                     <option disabled selected>Select Pharmacy</option>
                     <?php
                     $pharmacies = $con->query("SELECT DISTINCT pharmacy_name FROM beluga_custom_pharmacy WHERE pharmacy_name IS NOT NULL AND pharmacy_name != '' and medication_name IS NOT NULL AND medication_name != '' ORDER BY pharmacy_name ASC");
                     while ($row = $pharmacies->fetch_assoc()) {
                        echo '<option value="' . htmlspecialchars($row['pharmacy_name']) . '">' . htmlspecialchars($row['pharmacy_name']) . '</option>';
                     }
                     ?>
                  </select>
                  </div>
               </div>
               <div class="manage-prescription form-group medpresSec">
                  <div id="customerMedication"></div>
               </div>
               <div class="manage-prescription form-group medpresSec">
                  <div id="customerStrength"></div>
               </div>
               <div class="manage-quantity form-group medpresSec" style="display:none;">
                  <div id="customerPrescription">
                     <label>Quantity:</label>
                     <select id="quantity_mode">
                       <option disabled selected>Select a Quantity</option>
                       <?php
                          for($q=1;$q<=10;$q++) {
                       ?>
                       <option value="<?= $q;?>"><?= $q;?></option>
                       <?php } ?>
                     </select>
                  </div>
               </div>
               <div class="form-group instructionpart medpresSec" style="display:none;">
                        <div class="full100">
                           <label>INSTRUCTIONS:</label>
                           <div class="feetninches ship-address-modify">
                              <input type="text" value="" id="usermedinstruction">
                           </div>
                        </div>
                <div class="form-group prescriptiondelivery medpresSec" id="customerPrescriptiondel" style="display:none;">
                     <select id="prescription_delivery">
                       <option disabled selected>Select Delivery process</option>
                       <option value="Manual Entry">Manual Entry</option>
                       <option value="API ">API </option>
                       <option value="SureScript ">SureScript </option>
                     </select>
                  </div>

                    <?php

               $canApprove = 
                  ($usersource === 'belugaquiz' && $belugasubmt == 1) || 
                  ($usersource === 'nadquiz' && $nadsubmit == 1) || 
                  ($usersource === 'edquiz' && $edsubmit == 1);
               
               ?>

                          <div class="full100 d-flex">
                           <div class="">
                              <a href="javascript:void(0)" 
   data-status="1" 
   id="approvedmed" 
   title="<?= !$canApprove ? 'Complete questionnaire to enable' : '' ?>" 
   class="statusmed <?= !$canApprove ? 'disabled-link' : '' ?>" 
   style="padding: 5px; display: inline-block;">
   <i style="display: none;" class="fa fa-check" aria-hidden="true"></i>
   APPROVE
</a>
                           </div>
                           <div class="">
                              <a href="javascript:void(0)"
   data-status="0"
   id="rejectmed"
   title="<?= !$canApprove ? 'Complete questionnaire to enable' : '' ?>"
   class="statusmed <?= !$canApprove ? 'disabled-link' : '' ?>"
   style="display: inline-block; padding: 4px;">
   <i style="display: none;" class="fa fa-times" aria-hidden="true"></i>
   REJECT
</a>

                           </div>
                           </div>
                  </div>
               <?php } ?>
               <!-- show prescription DIV -->
                <h2 id="preshst" align=center>Prescription History</h2>
               <div class="form-group">
                  <div id="medsTableContainer" class="table-responsive"></div>
               </div>
               
               <div class="manage-password">
                  <div id="customerInfoTable">
                  </div>
               </div>
            </form>
         </div>
         <div id="billing" class="section">
            <div class="divider"></div>
            <div class="billing-container-main-wrapper">
               <div class="billing-container" style="flex-flow: column;">
                  <h3 style="margin:0;margin-bottom: 10px;">Current Therapies</h3>
                  <div class="current-therapies current-therapies-wrapper">
                  </div>
               </div>
            </div>
         </div>
         <div id="quick-start" class="section">
            <div class="quick-start-container">
               <!-- <h1>Details shared by the <span id="username"></span> </h1> -->
               <div class="quick-start-cards">
                  <?php if($prescriptionImage) {
                      $cacheBust = time();
                       // Determine if $identityVerificationImage is already a full URL
                  if (preg_match('/^https?:\/\//', $prescriptionImage)) {
                     $primaryPath = $prescriptionImage;
                     $fallbackPath = $prescriptionImage; // fallback same as primary if full URL
                  } else {
                     $imageName = basename($prescriptionImage); // extract just the filename
                     $primaryPath = $baseURL . 'uploads/' . $imageName;
                     $fallbackPath = $baseURL . 'api/uploads/' . $imageName;
                  }
                  ?>
                     <div id="prescription">
                        <p class="card-title">Prescription</p>
                        <!-- <img src="<?php echo $baseURL.$prescriptionImage; ?>" data-lightbox="data1"> -->
                        <a href="<?php echo $primaryPath; ?>" data-lightbox="userInfo">
                        <img src="<?php echo $primaryPath . '?v=' . $cacheBust; ?>" data-fallback="<?php echo $fallbackPath . '?v=' . $cacheBust; ?>" alt="Prescription Image" onerror="handleFallback(this)">
                        </a>
             <?php if($userLoggedInRole == 'doc') { ?>
                        <input type="radio" id="approve" name="choice" value="1" <?php if ($prescriptionApproved == '1') echo 'checked'; ?>>
                        <label for="approve">Approve</label>
                        <input type="radio" id="reject" name="choice" value="0" <?php if ($prescriptionApproved == '0') echo 'checked'; ?>>
                        <label for="reject">Reject</label><br>
                        <span id="presresponce"></span>
                         <?php } ?>
                     </div>
                  <?php } else {?>
                       <div id="prescription">
                        <p class="card-title">The user has not updated the prescription.</p>
                       </div>
                  <?php } ?>
                   <?php if($represcriptionImage) {
                     $cacheBust = time();
                    // Determine if $identityVerificationImage is already a full URL
                  if (preg_match('/^https?:\/\//', $represcriptionImage)) {
                     $primaryPath = $represcriptionImage;
                     $fallbackPath = $represcriptionImage; // fallback same as primary if full URL
                  } else {
                     $imageName = basename($represcriptionImage); // extract just the filename
                     $primaryPath = $baseURL . 'uploads/' . $imageName;
                     $fallbackPath = $baseURL . 'api/uploads/' . $imageName;
                  }
                   ?>
                     <div id="prescription">
                        <p class="card-title">Reupload Prescription</p>
                        <a href="<?php echo $primaryPath; ?>" data-lightbox="userInfo">
                        <img src="<?php echo $primaryPath . '?v=' . $cacheBust; ?>" data-fallback="<?php echo $fallbackPath . '?v=' . $cacheBust; ?>" alt="Reupload Prescription Image" onerror="handleFallback(this)">
                        </a>
                     </div>
                  <?php } ?>
                  <?php if($identityVerificationImage ) {
                     $cacheBust = time();
                 // Determine if $identityVerificationImage is already a full URL
                  if (preg_match('/^https?:\/\//', $identityVerificationImage)) {
                     $primaryPath = $identityVerificationImage;
                     $fallbackPath = $identityVerificationImage; // fallback same as primary if full URL
                  } else {
                     $imageName = basename($identityVerificationImage); // extract just the filename
                     $primaryPath = $baseURL . 'uploads/' . $imageName;
                     $fallbackPath = $baseURL . 'api/uploads/' . $imageName;
                  }
                  ?>
                     <div id="idimg">
                        <p class="card-title">ID</p>
                       <a href="<?php echo $primaryPath; ?>" data-lightbox="userInfo">
                        <img src="<?php echo $primaryPath . '?v=' . $cacheBust; ?>" data-fallback="<?php echo $fallbackPath . '?v=' . $cacheBust; ?>" alt="ID Image" onerror="handleFallback(this)">
                        </a>
                      </div>
                  <?php } else { ?>
                        <div id="idimg">
                        <p class="card-title">The user has not updated the ID.</p>
                      </div>
                  <?php } ?>
                  <?php if($fullBodyImage) {
                   $cacheBust = time();
                  if (preg_match('/^https?:\/\//', $fullBodyImage)) {
                     $primaryPath = $fullBodyImage;
                     $fallbackPath = $fullBodyImage; // fallback same as primary if full URL
                  } else {
                     $imageName = basename($fullBodyImage); // extract just the filename
                     $primaryPath = $baseURL . 'uploads/' . $imageName;
                     $fallbackPath = $baseURL . 'api/uploads/' . $imageName;
                  }
                  ?>
                     <div id="fullbodyimg">
                        <p class="card-title">Full Body Image</p>
                        <a href="<?php echo $primaryPath; ?>" data-lightbox="userInfo">
                        <img src="<?php echo $primaryPath . '?v=' . $cacheBust; ?>" data-fallback="<?php echo $fallbackPath . '?v=' . $cacheBust; ?>" alt="ID Image" onerror="handleFallback(this)">
                        </a>
                     </div>
                  <?php } else {?>
                     <div id="fullbodyimg">
                        <p class="card-title">The user has not updated the Full Body Image.</p>
                     </div>
                  <?php } ?>
               </div>
            </div>
         </div>
         <div id="questionnaire" class="section">
            <div class="regiet" >
               <section class="relative regiet_sec">
                  <!-- Loader -->
                  <div id="loader">
                     <div class="loader-container">
                        <div class="loader"></div>
                     </div>
                     <img class="loader-img" src="images/loading-buffering.gif" alt="Loading...">
                     <!-- <div class="loader-text">Loading...</div> -->
                  </div>
                  <header class="header_top relative">
                     
                     <div class="user_details">
                        <h2>User details</h2>
                        <div class="user_box_sec">
                           <div class="user_box_left" id="userDetails">
                           </div>
                           <div class="user_box_right">
                              <img src="" id="user_id_img">
                              <h3 class="font-medium mb-4 errmsg">No ID uploaded</h3>
                           </div>
                        </div>
                        <div class="user_box_sec">
                           <div class="user_box_left">
                              <h2>Last Order details</h2>
                              
                              <h3 class="title-3 text--bold text--uppercase mb--large">
                                 Date Processed: <span class="lastOrderDate">Loading...</span> <br>
                                 <!-- Order Total: <span class="lastOrderTotal">$0.00</span> -->
                              </h3>
                              <div id="appendLastOrderDetails">
                              </div>
                           </div>
                        </div>
                     </div>
                     <div class="mb-6 title-and-subtitle mx-4">
                        <h1 class="text-mb-heading font-bold tracking-wider pl-2">Your Medical Questionnaire</h1>
                     </div>
                  </header>
                  <h4 class="font-medium mb-4"></h4>
                  <div class="th_sec">
                     <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-black text-white">
                           <tr>
                              <th width="40%" class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider">Medical Questionnaire Questions</th>
                              <th width="60%" class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider">Your Response</th>
                           </tr>
                        </thead>
                        <tbody id="appendQuestionaire">
                        </tbody>
                     </table>
                  </div>
               </section>
            </div>
         </div>
         <div id="chat" class="section">
            <div class="chat-section-header">
               
            </div>
            <div clss="chat-section-wrapper">
               <p>Secure Message Portal</p>
               <div class="chat-section-row">
                  <div class="chat-section-left-column">
                     <div class="chat-container">
                        <table class="table border-lightgray">
                                             <tbody id='chatResponse'>
                                                <tr>
                                                   <td></td>
                                                </tr>
                                             </tbody>
                                          </table>
                     </div>
                  </div>
                  <div class="chat-section-right-column">
                     <div class="chat-button-container">
                        <button id="compose-message-btn" class="modal-btn button uppercase">
                                          Compose Message
                        </button>
                     </div>
                  </div>
               </div>
            </div>
         </div>
      </div>
      <p> </p>
       <?php
include('footer.php');
?>
      <div class="compose-msg-modal chatModal" style="display: none;">
         <div class="compose-msg-wrapper">
            <button class="closeChat" data-dismiss="modal">×</button>
            <img src="images/sine_up_logo.png?v=9.8" alt="" class="compose-msg-logo">
            <div class="compose-msg-inner-wrapper">
               <h2 class="ompose-msg-header">
                  Compose Message
               </h2>
               <form accept-charset="UTF-8" method="post">
               <div>
                  <select class="select__input" name="comment[comment_type_id]"
                     id="comment_comment_type_id">
                     
                     <option value="user" id="<?php echo $userID;?>" selected><?php echo $userFname;?></option>
                     
                  </select>
               </div>
               <textarea rows="5" class="compose-message-modal__textarea messageBox required" placeholder="Write your message here…" name="comment[comment]" id="comment_comment"></textarea>
               <div class="compose-message-modal__footer">
                  <!--<p class="hint">
                     Responses from your doctor will show up in your secure member’s portal.
                  </p>-->
                  <div class="send-msg-btn-wrapper">
                     <button type="submit"  class="sendMessage-btn" data-disable-with="Sending..." name="submit" id="sendMessage">
                     SEND
                     </button>
                  </div>
                  <br>
                  <p id="hippa-note" class="warning-text">
                     DO NOT provide any personal health information.
                  </p>
                  <br>
               </div>
            <div class="alertBox" style="display: none;background: tomato;padding: 20px;width: 100%;font-weight: bolder;text-align: center">
           </div>
            </div>
              </form>
         </div>
      </div>
       <div id="snackbar" style="font-size : 12px;"><span class="innerIcon"></span> <span class="innerText">Show Snackbar</span></div>
      <!-- update card popup ends-->
      <!-- modify subscription-->
      <div class="update-credit-card-popuprr">
         <input type="hidden" name="" id="updatePurchaseVal">
          <div class="credit-card-popup-wrapper">
              <span class="close-btn-popup">X</span>
              <p class="update-txt">Update Subscription</p>
              <div class="cc-form">
                  <input type="tel" class="cc-number-field" placeholder="Product ID" id="pID" onkeyup="javascript: this.value = this.value.replace(/[^0-9]/g,'');" />
                  <span class="piderror" style="display:none; color: red;"></span>
              </div>
              <p class="update-txt nxt-bill-date">Next Bill Date</p>
              <div class="cc-form cc-form-flex next-bill-date-section">
                    <select class="cc-month-field" data-error-message="Please select a valid expiry month!" id="billmnth" name="billmnth">
                      <option value="">Month</option>
                       <option value="01">(01) January</option>
                       <option value="02">(02) February</option>
                       <option value="03">(03) March</option>
                       <option value="04">(04) April</option>
                       <option value="05">(05) May</option>
                       <option value="06">(06) June</option>
                       <option value="07">(07) July</option>
                       <option value="08">(08) August</option>
                       <option value="09">(09) September</option>
                       <option value="10">(10) October</option>
                       <option value="11">(11) November</option>
                       <option value="12">(12) December</option>
                    </select>
                    <select name="billday" class="select form-control form-control-lg" id="billday">
                         <option disabled="" selected="" value="">Day</option>
                         <?php for ($x = 1; $x <= 31; $x++) { ?>
                         <option value="<?php echo $x;?>"><?php echo $x;?></option>
                         <?php } ?>
                    </select>
                    <?php
                       $currentYear = date("Y");
                       $endYear = $currentYear + 19;
                    ?>
                    <select name="cardyear" class="cc-year-field" data-error-message="Please select a valid expiry year!" id="billyear">
                        <option value="">Select Year</option>
                        <?php for ($year = $currentYear; $year <= $endYear; $year++): ?>
                            <option value="<?= substr($year, -2); ?>"><?= $year; ?></option>
                        <?php endfor; ?>
                    </select>
              </div>
              <div class="cc-form cc-form-flex">
                  <input type="text" class="cc-month-field" name="daysinterval" id="daysinterval" placeholder="Billing Interval Days"/>
                  <input type="text" class="cc-month-field" name="billprice" id="billprice" placeholder="Billing price"/>
              </div>
              <div class="cc-form cc-form-flex">
                  <input type="text" class="cc-month-field" name="shippingPrice" id="shippingPrice" placeholder="Shipping Price" style="ddisplay:none;width:100%;" />
              </div>
              <div class="cc-form">
                  <button type="button" class="update-now-btn" id="updatesubscp" data-clientid="" data-paySourceId="">Update Now</button>
              </div>
          </div>
        </div>
      <!-- loading popup -->
        <div class="loading-popup">
          <div class="loading-popup-wrapper">
              <div class="loading-img">
                  <img src="images/loading-img.gif?90" alt="loading image" class="loading-image" />
              </div>
              <p>Loading Please Wait!</p>
          </div>
        </div>
      <!-- loading ends -->
      <script src="js/lazyload.min.js"></script>
      <script>
            function handleFallback(img) {
                const fallbackSrc = img.getAttribute('data-fallback');
                if (!fallbackSrc) return;
                img.onerror = null; // Prevent infinite loop
                img.src = fallbackSrc;
                const link = img.closest('a');
                if (link) {
                    link.href = fallbackSrc;
                }
                console.log('Fallback image set to:', fallbackSrc);
            }
        let callUSerId = '<?php echo $currentUser_id; ?>';
         let orderID = <?php echo isset($orderID) ? json_encode($orderID) : 'null'; ?>;
         function showSection(sectionId) {
            let orderID = <?php echo isset($orderID) ? json_encode($orderID) : 'null'; ?>;
             console.log("orderID from PHP: ", orderID);
             //console.log(typeof fetchLastOrderIdDetails);
               if (sectionId === 'billing' && orderID) {
                 fetchLastOrderIdDetails(orderID);
               }
               if (sectionId === 'questionnaire') {
                 fetchQuestionnaire(callUSerId,orderID);
               }
             const sections = document.querySelectorAll('.section');
             const tabs = document.querySelectorAll('.tab');
             sections.forEach(section => section.classList.remove('active'));
             tabs.forEach(tab => tab.classList.remove('active'));
             document.getElementById(sectionId).classList.add('active');
             document.querySelector(`.tab[onclick="showSection('${sectionId}')"]`).classList.add('active');
         }
      </script>
      <script src="js/lightbox.js"></script>
      <script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.29.3/moment.min.js"></script>
      <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.mask/1.14.16/jquery.mask.js"
         integrity="sha256-yE5LLp5HSQ/z+hJeCqkz9hdjNkk1jaiGG0tDCraumnA="
         crossorigin="anonymous"></script>
      <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
      <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
      <script type="text/javascript">
               function formatDateTime(dateTimeStr) {
                   const dateObj = new Date(dateTimeStr);
                   const day = String(dateObj.getDate()).padStart(2, '0');
                   const month = String(dateObj.getMonth() + 1).padStart(2, '0');
                   const year = dateObj.getFullYear();
                   let hours = dateObj.getHours();
                   const minutes = String(dateObj.getMinutes()).padStart(2, '0');
                   const ampm = hours >= 12 ? 'PM' : 'AM';
                   hours = (hours % 12) || 12; // Convert 0 to 12 for 12-hour format
                   //return `${day}-${month}-${year} ${hours}.${minutes} ${ampm}`;
                   return `${month}-${day}-${year} ${hours}:${minutes} ${ampm}`;
               }
               function formatDateTimePlus90(dateTimeStr) {
                   const dateObj = new Date(dateTimeStr);
                   // Add 90 days
                   dateObj.setDate(dateObj.getDate() + 90);
                   const day = String(dateObj.getDate()).padStart(2, '0');
                   const month = String(dateObj.getMonth() + 1).padStart(2, '0');
                   const year = dateObj.getFullYear();
                   let hours = dateObj.getHours();
                   const minutes = String(dateObj.getMinutes()).padStart(2, '0');
                   const ampm = hours >= 12 ? 'PM' : 'AM';
                   hours = (hours % 12) || 12;
                   //return `${day}-${month}-${year} ${hours}.${minutes} ${ampm}`;
                   return `${month}-${day}-${year} ${hours}:${minutes} ${ampm}`;
               }
               //....doctor profile...
            
               function fetchQuestionnaire(userId, orderID) {
    $.ajax({
        url: "ajax.php",
        method: "POST",
        data: {
            userId: userId,
            action: 20
        },
        success: function (response) {
            console.log(response);
            if (response.status === 'success') {
                let userHtml = '';
                if (response.message.message !== "No orders matching those parameters could be found") {
                    let orders = response.message.message.data;
                    let matchedOrders = orders.filter(order =>
                        Array.isArray(orderID)
                            ? orderID.map(id => String(id).trim()).includes(String(order.orderId).trim())
                            : String(order.orderId).trim() === String(orderID).trim()
                    );
                    matchedOrders.sort((a, b) => new Date(b.dateCreated) - new Date(a.dateCreated));
                    let matchedOrder = matchedOrders[0];

                    if (!matchedOrder) {
                        $("#appendLastOrderDetails").html("<p>No matching order found.</p>");
                        $(".lastOrderDate").text("Order not found.");
                        return;
                    }

                    let html = '';
                    if (matchedOrder?.dateCreated) {
                        let orderDate = matchedOrder.dateCreated.split(" ")[0].replace(/-/g, "/");
                        $(".lastOrderDate").text(orderDate);
                    }

                    let items = [];
                    if (matchedOrder.jsonItems) {
                        try {
                            items = JSON.parse(matchedOrder.jsonItems);
                        } catch (e) {
                            console.error("Failed to parse jsonItems", e);
                        }
                    }

                    if (Array.isArray(items) && items.length > 0) {
                        let total = 0;
                        for (let item of items) {
                            let price = parseFloat(item.price) || 0;
                            total += price;
                            html += `
                                <h3 class="title-3 text--bold text--uppercase mb--large lastOrderProductName">
                                    Name: ${item.name}
                                </h3>
                                <h3 class="title-3 text--bold text--uppercase mb--large">
                                    Price: <span class="lastOrderTotal subTotalPrice">$${price.toFixed(2)}</span>
                                </h3>
                            `;
                        }
                        html += `
                            <h3 class="title-3 text--bold text--uppercase mb--large">
                                Total: <span class="lastOrderTotal grandTotalPrice">$${total.toFixed(2)}</span>
                            </h3>
                        `;
                    }

                    $("#appendLastOrderDetails").html(html);
                } else {
                    $(".lastOrderDate").text("Order is not placed yet.");
                }

                userHtml += `<p>Name: ${response.firstName} ${response.lastName}</p>`;
                userHtml += `<p>Email: ${response.email}</p>`;
                userHtml += `<p>Date Of Birth : ${response.dateOfBirth}</p>`;
                $('#userDetails').html(userHtml);

                if (response.uploadedId) {
                    $('#user_id_img')
                        .attr('src', response.uploadedId)
                        .attr('onerror', "this.onerror=null;this.src='./api/uploads/' + this.src.split('/').pop();")
                        .show();
                    $('.errmsg').text('').hide();
                } else {
                    $('#user_id_img').attr('src', '').hide();
                    $('.errmsg').text('No ID uploaded').show();
                }

              let allOptions = response.allOptions || {};
                let tableHtml = '<table class="styled-table"><thead><tr><th>Question</th><th>Answer</th></tr></thead><tbody>';

                $.each(response.data, function(key, value) {
                    let questionMatch = key.match(/^Q(\d+)$/);
                    if (questionMatch) {
                        let questionNumber = questionMatch[1];
                        let questionText = value;
                        let answerKey = "A" + questionNumber;
                        let answer = response.data[answerKey] || "No answer provided";

                        tableHtml += '<tr><td>' + questionText + '</td>';

                        let answerCellHtml = '';

                        if (questionText.includes("Do you have a picture of your current prescription?") && answer === "Yes") {
                            let imageUrl = response.prescriptionImage || "";
                            answerCellHtml += '<div class="hover-image" data-image="' + imageUrl + '" style="cursor: pointer; color: blue;">Yes</div>';
                        } else if (typeof answer === 'object' && answer !== null && 'feet' in answer && 'inch' in answer) {
                            answerCellHtml += `<div>${answer.feet} ft ${answer.inch} in</div>`;
                        } else {
                            answerCellHtml += `<div>${answer}</div>`;
                        }

                        // Normalize allOptions to array
                        if (allOptions[questionText]) {
                            let options = allOptions[questionText];
                            let optionsArray = Array.isArray(options)
                                ? options
                                : typeof options === 'object'
                                    ? Object.values(options)
                                    : [];

                            let optionsList = optionsArray.map(opt => `<li>${opt}</li>`).join('');
                            answerCellHtml += `
                                <details style="margin-top:5px;">
                                    <summary style="cursor:pointer; color:blue;">View all options</summary>
                                    <ul style="margin-left: 15px;">${optionsList}</ul>
                                </details>`;
                        }

                        tableHtml += `<td>${answerCellHtml}</td></tr>`;
                    } else {
                        let questionMatchNested = key.match(/^q(\d+)$/);
                        if (questionMatchNested) {
                            let questionText = Object.keys(value)[0];
                            let answer = value[questionText];

                            if (typeof answer === 'object' && answer !== null) {
                                if ('feet' in answer && 'inch' in answer) {
                                    answer = `${answer.feet} ft ${answer.inch} in`;
                                } else {
                                    answer = JSON.stringify(answer);
                                }
                            }

                            if (questionText === "Lab Result Image" && typeof answer === 'string' && answer.trim() !== '') {
                                answer = `<a href="${answer}" target="_blank">View Image</a>`;
                            }

                            let answerCellHtml = `<div>${answer}</div>`;

                            // Normalize and display allOptions
                            if (allOptions[questionText]) {
                                let options = allOptions[questionText];
                                let optionsArray = Array.isArray(options)
                                    ? options
                                    : typeof options === 'object'
                                        ? Object.values(options)
                                        : [];

                                let optionsList = optionsArray.map(opt => `<li>${opt}</li>`).join('');
                                answerCellHtml += `
                                    <details style="margin-top:5px;">
                                        <summary style="cursor:pointer; color:blue;">View all options</summary>
                                        <ul style="margin-left: 15px;">${optionsList}</ul>
                                    </details>`;
                            }

                            tableHtml += `<tr><td>${questionText}</td><td>${answerCellHtml}</td></tr>`;
                        }
                    }
                });

                tableHtml += '</tbody></table>';
                $('#appendQuestionaire').html(tableHtml);
            } else {
                Swal.fire({
                    icon: 'info',
                    title: 'No Questionnaire Found',
                    text: response.message
                });
            }
        },
        error: function (xhr, status, error) {
            Swal.fire({
                icon: 'error',
                title: 'No Questionnaire Found',
                text: 'No Questionnaire Found for this user.',
                footer: '<small>' + error + '</small>'
            });
            console.error("AJAX Error:", status, error);
        }
    });
}



               //.......showcase the prescription...........
               function prescribedMedsCustom(orderId, prescription_mode_val, medicationSelect_val, strengthSelect_val, quantity_mode_val, usermedinstruction_val, statusshow, color, created_at) {
                     const formatted = formatDateTime(created_at);
                     const formatted90 = formatDateTimePlus90(created_at);
                   var row = `<tr>
                       <td>${prescription_mode_val}</td>
                       <td>${medicationSelect_val}</td>
                       <td>${strengthSelect_val}</td>
                       <td>${quantity_mode_val}</td>
                       <td>${usermedinstruction_val}</td>
                       <td style="color:${color};"><strong>${statusshow}</strong></td>
                       <td>${formatted}</td>
                       <td id="nextReviewDateColumn_${orderId}">${formatted90}</td>
                   </tr>`;
                   return row;
               }
               //.......Prescription change..........
               $('#prescription_mode').on('change', function () {
                var selectedPrescriptionValue = $(this).val();
                $.ajax({
                  url: 'customerajax.php',
                  method: 'POST',
                  data: {
                     action: 44,
                     selectedPrescriptionValue: selectedPrescriptionValue,
                   },
                  success: function (response) {
                    console.log('Success:', response);
                     try {
                         var medications = JSON.parse(response);
                         var selectHTML = '<select id="medicationSelect"><option disabled="" selected="">Select an Medication</option>';
                         medications.forEach(function (med) {
                             selectHTML += '<option value="' + med + '">' + med + '</option>';
                         });
                         selectHTML += '</select>';
                         $('#customerMedication').html(selectHTML);
                     } catch (e) {
                         console.error("Invalid JSON:", e);
                     }
                  },
                  error: function (xhr, status, error) {
                    console.error('Error:', error);
                  }
                });
              });
            //... on change medication...
               $(document).on('change', '#medicationSelect', function () {
                 const medicationVal = $(this).val();
                 const pharmacySelected = $('#prescription_mode').val();
                 console.log('medicationVal:', medicationVal);
                 console.log('pharmacySelected:', pharmacySelected);
                    $.ajax({
                     url: 'customerajax.php',
                     method: 'POST',
                     data: {
                        action: 45,
                        medicationVal: medicationVal,
                        pharmacySelected: pharmacySelected,
                      },
                     success: function (response) {
                       console.log('Success:', response);
                       try {
                         var strengths = JSON.parse(response);
                         var selectHTML = '<select id="strengthSelect"><option disabled="" selected="">Select an Strength</option>';
                         strengths.forEach(function (strength) {
                             selectHTML += '<option value="' + strength + '">' + strength + '</option>';
                         });
                         selectHTML += '</select>';
                         $('#customerStrength').html(selectHTML);
                         $(".instructionpart").show();
                         $(".manage-quantity").show();
                     } catch (e) {
                         console.error("Invalid JSON:", e);
                     }
                     },
                     error: function (xhr, status, error) {
                       console.error('Error:', error);
                     }
                   });
               });
             let userdetailsId = '<?php echo $currentUser_id; ?>';
            //... medicine approve / reject....
               $(document).on('click', '.statusmed', function (e) {
                 e.preventDefault();
                 let medstatus = $(this).attr('data-status');
                 let prescription_mode_val = $("#prescription_mode").val();
                 let medicationSelect_val = $("#medicationSelect").val();
                 let strengthSelect_val = $("#strengthSelect").val();
                 let quantity_mode_val = $("#quantity_mode").val();
                 let usermedinstruction_val = $("#usermedinstruction").val();
                  let prescriptiondelivery_val = $("#prescription_delivery").val();
                 let currntPaitentID = '<?php echo $currentUser_id; ?>';
                 let currntProviderID = '<?php echo $_SESSION['currentUserData']['id']; ?>';
                 let selectedOrderId = $('#orderquery').val(); // get selected order ID
               // SweetAlert validation logic
                  if (!prescription_mode_val || prescription_mode_val === "Select Pharmacy") {
                     Swal.fire("Missing Field", "Please select a pharmacy.", "warning");
                     return;
                  }
                  if (!medicationSelect_val || medicationSelect_val === "Select Medication") {
                     Swal.fire("Missing Field", "Please select a medication.", "warning");
                     return;
                  }
                  if (!strengthSelect_val || strengthSelect_val === "Select Strength") {
                     Swal.fire("Missing Field", "Please select a strength.", "warning");
                     return;
                  }
                  if (!quantity_mode_val || quantity_mode_val === "Select a Quantity") {
                     Swal.fire("Missing Field", "Please select a quantity.", "warning");
                     return;
                  }
                  if (usermedinstruction_val === "") {
                     Swal.fire("Missing Field", "Please enter medication instructions.", "warning");
                     return;
                  }
                   if (!prescriptiondelivery_val || prescriptiondelivery_val === "Select Delivery process") {
                     Swal.fire("Missing Field", "Please select a Delivery process.", "warning");
                     return;
                  }

                  //loader show
                  Swal.fire({
                  title: 'Processing...',
                  text: 'Please wait while we process your request.',
                  allowOutsideClick: false,
                  didOpen: () => {
                     Swal.showLoading();
                  }
                  });

                    $.ajax({
                     url: 'customerajax.php',
                     method: 'POST',
                     data: {
                        action: 46,
                        medstatus: medstatus,
                        prescription_mode_val: prescription_mode_val,
                        medicationSelect_val: medicationSelect_val,
                        strengthSelect_val: strengthSelect_val,
                        quantity_mode_val: quantity_mode_val,
                        usermedinstruction_val: usermedinstruction_val,
                        prescriptiondelivery_val: prescriptiondelivery_val,
                        currntPaitentID: currntPaitentID,
                        currntProviderID: currntProviderID,
                        order_id: selectedOrderId
                      },
                     success: function (response) {
                        Swal.close();
                       console.log('Success:', response);
                       try {
                                          try {
                  var appRespon = JSON.parse(response);
                  console.log("Parsed JSON:", appRespon);
                  } catch (e) {
                  console.error("JSON Parse Error:", e.message);
                  console.log("Response content for debugging:", response);
                  }
                         console.log("db status:",appRespon.status);
                         let statusshow;
                         let color;
                         if(appRespon.status == 'success') {
                            if(medstatus == 1){
                               statusshow = 'Approved';
                               color = 'green';
                               //...hide all selectbox as approved.........
                               $(".medpresSec").hide();
                                 $('#approvedmed').html('<i class="fa fa-check" aria-hidden="true"></i> APPROVED');
                                //var tableHtml = prescribedMedsCustom(prescription_mode_val, medicationSelect_val, strengthSelect_val, quantity_mode_val, usermedinstruction_val,statusshow,color);
                                //$('#medsTableContainer').html(tableHtml);
                                 fetchAllPrescrition(userdetailsId, selectedOrderId);
                            } else {
                              statusshow = 'Rejected';
                              color = 'red';
                              //var tableHtml = prescribedMedsCustom(prescription_mode_val, medicationSelect_val, strengthSelect_val, quantity_mode_val, usermedinstruction_val,statusshow,color);
                                //$('#medsTableContainer').html(tableHtml);
                              //...set blank the selectbox..
                              $("#prescription_mode")[0].selectedIndex = 0;
                              $("#medicationSelect")[0].selectedIndex = 0;
                              $("#strengthSelect")[0].selectedIndex = 0;
                              $("#quantity_mode")[0].selectedIndex = 0;
                              $("#usermedinstruction")[0].selectedIndex = 0;
                                  $('#rejectmed').html('<i class="fa fa-times" aria-hidden="true"></i> REJECTED');
                              fetchAllPrescrition(userdetailsId, selectedOrderId);
                            }
                         }
                        } catch (e) {
                            console.error("Invalid JSON:", e);
                        }
                     },
                     error: function (xhr, status, error) {
                        Swal.close();
                       console.error('Error:', error);
                     }
                   });
               });
            //..............
               document.getElementById("gender").addEventListener("change", function(event) {
                event.preventDefault();
                this.value = this.getAttribute("data-original");
               });
            document.addEventListener("DOMContentLoaded", function() {
                let select = document.getElementById("gender");
                select.setAttribute("data-original", select.value);
            });
          //....prescription approve..
            $(document).on('change', 'input[name="choice"]', function () {
                 let selectedapprovedValue = $(this).val();
                 let choosedUserEmail = '<?php echo $email; ?>';
                 console.log("selectedapprovedValue: ",selectedapprovedValue);
                 // AJAX request
                 $.ajax({
                   url: 'customerajax.php',
                   type: 'POST',
                   data: {
                     action: 41,
                     selectedapprovedValue: selectedapprovedValue,
                     choosedUserEmail:choosedUserEmail
                   },
                   success: function (response) {
                     let resp = JSON.parse(response);
                     console.log(resp.status);
                     var retrn = resp.message;
                     if(retrn == 1){
                        $("#presresponce").text("Prescription Approved.");
                     } else if(retrn == 0) {
                        $("#presresponce").text("Prescription Rejected.");
                     }
                   },
                   error: function () {
                     console.error('AJAX error');
                   }
                 });
            });
         //....Customer support address update...
            $(document).on("click", "#updateadress", function (e) {
               let userID = $(this).attr('data-userid');
               let userEmail = $(this).attr('data-email');
               let CusfirstName = $(this).attr('data-fname');
               let CuslastName = $(this).attr('data-lname');
               //........
               let useradress = $("#useradress").val();
               let usercity = $("#usercity").val();
               let userstate = $("#userstate").val();
               let userzip = $("#userzip").val();
               let usercuntry = $("#usercuntry").val();
               CustomersupportAdressUpdate(userID,userEmail,useradress,usercity,userstate,userzip,usercuntry,CusfirstName,CuslastName);
            });
            function CustomersupportAdressUpdate(userID,userEmail,useradress,usercity,userstate,userzip,usercuntry,CusfirstName,CuslastName) {
                  $.ajax({
                            url: "customerajax.php",
                            method: "POST",
                            data: {
                                action: 43,
                                requestFor: 'UserAddressUpdate',
                                userID: userID,
                                userEmail:userEmail,
                                useradress:useradress,
                                usercity:usercity,
                                userstate:userstate,
                                userzip:userzip,
                                usercuntry:usercuntry,
                                CusfirstName:CusfirstName,
                                CuslastName:CuslastName
                            },
                            success: function(res) {
                              let response = JSON.parse(res);
                              console.log("sub res: ",response.result);
                              if (response.status === "success") {
                                       myFunction("Updated successfully");
                                        //$('.update-credit-card-popuprr').css('display','none');
                                    } else {
                                        console.error("Error:", response.message);
                                    }
                            },
                            error: function(xhr, status, error) {
                                console.error("AJAX Error:", status, error);
                            }
                     });
            }
         //popup close..
         $(document).on("click", ".close-btn-popup", function (e) {
            $('.update-credit-card-popup').css('display','none');
         });
         //.....updatecard..
         // $("#ccnum").on("input", function() {
         //      $(".carderror").hide();
         // });
         //......
         $("#cardmnth").on("change", function() {
              console.log($(this).val());
              if ($(this).val() !== "") {
                 $(".mntherror").hide();
              } else {
                  $(".mntherror").show().text("Please select a valid expiry month!");
              }
          });
         //.........
         $("#cardyear").on("change", function() {
              if ($(this).val() !== "") {
                  $(".yearerror").hide();
              } else {
                  $(".yearerror").show().text("Please select a valid expiry year!");
              }
          });
         //......update card button click...........
         //......update subscription...........
         $(document).on("click", "#updatesubscp", function (e) {
               
               let camPID = $("#pID").val();
               let billmnth = $("#billmnth").val();
               let billday = $("#billday").val();
               let billyear = $("#billyear").val();
               let daysinterval = $("#daysinterval").val();
               let billprice = $("#billprice").val();
               let shippingPrice = $("#shippingPrice").val();
               let updatePurchaseVal = $("#updatePurchaseVal").val();
               //if (subscrpArray.length == 0) {
                   let clientID = $(this).data("clientid");
                   let paySourceId = $(this).data("paysourceid");
                   $.ajax({
                            url: "customerajax.php",
                            method: "POST",
                            data: {
                                action: 40,
                                requestFor: 'UserSubscpUpdate',
                                camPID: camPID,
                                billmnth:billmnth,
                                billday:billday,
                                billyear:billyear,
                                daysinterval:daysinterval,
                                billprice:billprice,
                                shippingPrice:shippingPrice,
                                updatePurchaseVal:updatePurchaseVal
                            },
                            success: function(res) {
                              let response = JSON.parse(res);
                              console.log("sub res: ",response.result);
                              if (response.result === "SUCCESS") {
                                       myFunction("Updated successfully");
                                        $('.update-credit-card-popuprr').css('display','none');
                                    } else {
                                        console.error("Error:", response.message);
                                    }
                            },
                            error: function(xhr, status, error) {
                                console.error("AJAX Error:", status, error);
                            }
                     });
               //}
         });
         $(".loaderContainer").show();
         var ignoreProducts = ['3213','3214'];
         function fetchLastOrderIdDetails(orderID){
            console.log("in fetch function");
            $.ajax({
                       url : "customerajax.php",
                       method : "POST",
                       data : {
                         action : 8,
                         orderId : orderID
                       },
                        beforeSend: function () {
                             console.log("Request is about to be sent...");
                             document.querySelector('.loading-popup').style.display = 'flex';
                         },
                       success : function(response){
                        document.querySelector('.loading-popup').style.display = 'none';
                           let html = ``;
                           let total = 0.00;
                           html += ``;
                           let res = JSON.parse(response);
                           console.log("order ress: ",res);
                           if (res && Object.keys(res).length > 0) {
                                    Object.keys(res).forEach(orderKey => {
                                          let result = res[orderKey].result;
                                          let orderMessage = res[orderKey].message;
                                          if (result === "ERROR") {
                                              //html = "<p>No order details found.</p>";
                                          } else {
                                                   let orderData = res[orderKey].message.data[0];
                                                    let imageURL = res[orderKey].imageUrl || './images/default-image.jpg';
                                                    let imageUrlUpsell = res[orderKey].imageUrlUpsell || './images/default-image.jpg';

                                                   console.log("imageUrlUpsell: ",imageUrlUpsell);
                                                   let orderstatus = orderData.orderStatus;
                                                   if(orderstatus != 'CANCELLED') {
                                                       // Fulfillment tracking info
                                                       if (Array.isArray(orderData.fulfillments)) {
                                                           orderData.fulfillments.forEach((fulfillment, index) => {
                                                              // console.log(`Fulfillment #${index + 1}:`, fulfillment);
                                                               if (Array.isArray(fulfillment.items)) {
                                                                   trackingNumber = fulfillment.trackingNumber;
                                                                   company = fulfillment.company;
                                                                   status = fulfillment.status;
                                                               }
                                                           });
                                                       }
                                                       // Subscription items
                                                       let index = 0;

                                                       Object.keys(orderData.items).forEach(itemKey => {
                                                            let item = orderData.items[itemKey];
                                                              const productName = (item.name || "").toLowerCase();
                                                               const excludedTerms = ["membership", "mwl"];
                                                               if (excludedTerms.some(term => productName.includes(term))) {
                                                                  return; // Skip excluded items
                                                               }
                                                                   // Choose image based on index
                                                            const imgSrc = index === 0 ? imageURL : imageUrlUpsell;
                                                            html += `
                                                                  <div class="current-therapies">
                                                                      <div class="therapy-card">
                                                                          <img src="${imgSrc}" alt="Semaglutide" class="therapy-image">
                                                                          <div class="therapy-details">
                                                                              <strong>${item.name}</strong><br>
                                                                              ${item.nextBillDate ? `<small>Next Payment: ${item.nextBillDate}</small>` : ""}
                                                                          </div>
                                                                          <div class="therapy-price">
                                                                              <strong>$${item.price}</strong><br>
                                                                              <small>Billed monthly</small>
                                                                          </div>
                                                                      </div>
                                                                      <div class="therapy-actions">
                                                                              ${item.nextBillDate ?
                                                                               `<a href="javascript:void(0)"
                                                                                   data-orderid="${orderData.orderId}"
                                                                                   data-clientid="${orderData.customerId}"
                                                                                   data-purchaseId="${item.purchaseId}"
                                                                                   class="cancel-link" id="cnclsub">
                                                                                   Cancel Subscription
                                                                               </a>`
                                                                               :
                                                                               `<span class="subscription-cancelled">Subscription Cancelled</span>`}
                                                                      </div>
                                                                        <div class="therapy-actions">
                                                                              <a href="javascript:void(0)"
                                                                                   data-orderid="${orderData.orderId}"
                                                                                   data-clientid="${orderData.customerId}"
                                                                                   data-purchaseId="${item.purchaseId}"
                                                                                   class="cancel-link" id="modifysub">
                                                                                   Modify Subscription
                                                                               </a>
                                                                        </div>
                                                                  </div>
                                                            `;
                                                   });
                                                   }
                                          }
                                    });
                                    $(".current-therapies").html(html);
                           } else {
                               console.log("Response is blank.");
                           }
                       }
                  })
         }
         //.....subscription cancell....
         
      $(document).on("click", "#cnclsub", function (e) {
    e.preventDefault();

    let mainorderID = <?php echo isset($orderID) ? json_encode($orderID) : 'null'; ?>;
    let customerId = $(this).data("clientid");
    let orderid = $(this).data("orderid");
    let purchaseId = $(this).data("purchaseid");

    Swal.fire({
        title: 'Are you sure?',
        text: "This will cancel the subscription for this customer.",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Yes, cancel it!',
        cancelButtonText: 'No, keep it'
    }).then((result) => {
        if (result.isConfirmed) {
            // Proceed with cancellation
            $.ajax({
                url: "customerajax.php",
                type: "POST",
                data: {
                    action: 30,
                    customerId: customerId,
                    orderid: orderid,
                    purchaseId: purchaseId
                },
                dataType: "json",
                success: function (response) {
                    console.log(response);
                    if (response.status === "success") {
                        Swal.fire({
                            icon: 'success',
                            title: 'Cancelled!',
                            text: 'The subscription has been successfully cancelled.',
                            confirmButtonColor: '#3085d6'
                        }).then(() => {
                            fetchLastOrderIdDetails(mainorderID);
                        });
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Failed',
                            text: response.message || 'Unable to cancel the subscription. Please try again.',
                            confirmButtonColor: '#d33'
                        });
                    }
                },
                error: function () {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'An error occurred while canceling the subscription.',
                        confirmButtonColor: '#d33'
                    });
                }
            });
        }
    });
});


         //.....subscription modify....
         $(document).on("click", "#modifysub", function (e) {
            let modPurchaseID = $(this).attr('data-purchaseid');
            $("#updatePurchaseVal").val(modPurchaseID);
            $('.update-credit-card-popuprr').css('display', 'flex');
         });
         //..close subscription popup..
         $(document).on("click", ".close-btn-popup", function (e) {
            $('.update-credit-card-popuprr').css('display', 'none');
         });
         function fetchAllPrescrition(puserId, orderId) {
            console.log("Fetching prescriptions for user:", puserId, "order:", orderId);
                           $.ajax({
                              url: "customerajax.php",
                              method: "POST",
                              data: {
                                 action: 47,
                                 paitentId: puserId,
                                 order_id: orderId
                                 //providerId: loadDocID,
                              },
                              success: function (response) {
                                  try {
                                      var appRespon = JSON.parse(response);
                                      console.log("appRespon: ",appRespon);
                                      //if (appRespon.status === 'success') {
                                          let allRows = '';
                                          let color, statusshow;
                                          appRespon.forEach(item => {
                                              if (item.status == 1) {
                                                  statusshow = 'Approved';
                                                  color = 'green';
                                                  $(".medpresSec").hide();
                                                  $('#approvedmed').html('<i class="fa fa-check" aria-hidden="true"></i> APPROVED');
                                              } else {
                                                  statusshow = 'Rejected';
                                                  color = 'red';
                                                  $('#rejectmed').html('<i class="fa fa-times" aria-hidden="true"></i> REJECTED');
                                              }
                                              allRows += prescribedMedsCustom(
                                                   orderId,
                                                  item.pharmacy_name,
                                                  item.medication_name,
                                                  item.strength,
                                                  item.quantity,
                                                  item.notes,
                                                  statusshow,
                                                  color,
                                                  item.created_at
                                              );
                                          });
                                          // Build table only once
                                          var table = $('<table border="1" cellpadding="5" cellspacing="0"></table>');
                                          var thead = $('<thead><tr><th>PHARMACY</th><th>MEDICATION</th><th>STRENGTH</th><th>QUANTITY</th><th>INSTRUCTIONS</th><th>STATUS</th><th>PRESCRIPTION DATE</th><th>NEXT REVIEW DATE</th></tr></thead>');
                                          var tbody = $('<tbody></tbody>').html(allRows);
                                          table.append(thead).append(tbody);
                                          $('#medsTableContainer').html(table);
                                          // If order is CANCELLED or SCHEDULED FOR CANCELLATION, override the review date text
let orderStatus = $("#orderquery").find(":selected").attr("data-status");
if (orderStatus && (orderStatus.toUpperCase() === 'CANCELLED' || orderStatus.toUpperCase() === 'SCHEDULED FOR CANCELLATION')) {
    $("#nextReviewDateColumn_" + orderId).text("Cancelled");
}
                                      //}
                                  } catch (e) {
                                      console.error("Invalid JSON:", e);
                                  }
                              },
                              error: function (xhr, status, error) {
                                 console.error("AJAX Error:", status, error);
                              }
                           });
         }
         
         $(document).ready(function(){
            fetchChats('<?php echo $userID; ?>');
            //....Trigger click profile button..
            document.getElementById('profltab').click();
         $('#orderquery').select2({
            placeholder: "Select an Order",
            allowClear: true,
            width: 'resolve' // uses the select's width
         });
               // Initially hide prescription sections
               $(".medpresSec").hide();
               $("#medsTableContainer").hide();
               $("#preshst").hide();
               // Show them when an order is selected
               $("#orderquery").on("change", function() {
                  let selectedOrderId = $(this).val();
                  let targetTd = $("#nextReviewDateColumn_" + selectedOrderId);
                  let selectedOption = $(this).find(":selected");
                  let selectedfrequency = selectedOption.attr('data-frequency');
                   let orderStatus = selectedOption.attr('data-status');
                  let userId = '<?php echo $currentUser_id; ?>'; // Or get from hidden input if needed
                  console.log("selectedfrequency",selectedfrequency);
                  console.log("orderStatus",orderStatus);
                  let fqencyval;
                  if(selectedfrequency == 'monthly') {
                      fqencyval = 1;
                  } else if(selectedfrequency == '3 month') {
                      fqencyval = 3;
                  } else if(selectedfrequency == '6 month') {
                      fqencyval = 6;
                  } else {
                      fqencyval = '';
                  }
                  $("#quantity_mode").val(fqencyval).trigger("change");
                  if (selectedOrderId) {
                     $(".medpresSec").slideDown();
                     $("#medsTableContainer").slideDown();
                     $('#preshst').fadeIn(); // or .show() for instant reveal
                     // Call fetchAllPrescrition with userId and selected orderId

         // Show 'Cancelled' in review column if applicable
        if (orderStatus && (orderStatus.toUpperCase() === 'CANCELLED' || orderStatus.toUpperCase() === 'SCHEDULED FOR CANCELLATION')) {
            targetTd.text("Cancelled");
        } else {
            targetTd.text("");  // Clear if not cancelled — you can calculate date here
        }

                     fetchAllPrescrition(userId, selectedOrderId);
                  } else {
                     $(".medpresSec").slideUp();
                     $("#medsTableContainer").slideUp();
                     $('#preshst').fadeOut();
                  }
               });
                    let puserId = '<?php echo $currentUser_id; ?>';
                    let pemail = '<?php echo $email;?>';
                    let loadDocID = '<?php echo $_SESSION['currentUserData']['id'] ;?>';
                     let selectedOrderId = $('#orderquery').val(); // get selected order ID
                    //...On page load get the details if the provider has already prescribed medication...
                        fetchAllPrescrition(puserId, selectedOrderId);
                        let profileuserID = <?php echo isset($orderID) ? json_encode($orderID) : 'null'; ?>;
                     //... on load user transaction..
                       $.ajax({
                              url: 'customerajax.php',
                              type: 'POST',
                              dataType: 'json',  // Expect JSON response
                              data: {
                                  action: 36,
                                  puserId: puserId,
                                  pemail: pemail,
                                  profileuserID:profileuserID
                              },
                              beforeSend: function () {
                                 $('#loader').show();
                              },
                              success: function(response) {
                                    $('#loader').hide();
                                     let tableHtml = '';
                                     console.log("order res:",response.allorder.result);
                                       if (response.allorder.result === 'SUCCESS') {
                                              const transactions = response.allorder.message.data;
                                              let tableHtml = '';
                                              transactions.forEach(transaction => {
                                                  if (transaction.items && typeof transaction.items === 'object') {
                                                      Object.values(transaction.items).forEach(item => {
                                                          const productName = (item.name || '').toLowerCase();
                                                      const excludedTerms = ['membership', 'mwl'];

                                                      // Skip excluded items
                                                      if (excludedTerms.some(term => productName.includes(term))) {
                                                         return;
                                                      }
                                                         const frequency = transaction.customFields?.frequency || '';
                                                         const shippingAddress = `${transaction.shipAddress1 || ''}, ${transaction.shipCity || ''}, ${transaction.shipState || ''}, ${transaction.shipCountry || ''}, ${transaction.shipPostalCode || ''}`;
                                                          tableHtml += `
                                                              <h2>Item Info</h2>
                                                              <div class="form-group">
                                                                  <div class="half">
                                                                      <label>Product</label>
                                                                      <input type="text" value="${item.name || ''}" readonly>
                                                                  </div>
                                                                    <div class="half">
                                                                      <label>Frequency</label>
                                                                      <input type="text" value="${frequency}" readonly>
                                                                    </div>
                                                              </div>
                                                              <div class="form-group">
                                                              <div class="half">
                                                            <label>Shipping Address</label>
                                                            <input type="text" value="${shippingAddress}" readonly>
                                                            </div>
                                                         </div>
                                                          `;
                                                      });
                                                  }
                                                  tableHtml += `<br>`;
                                              });
                                              // document.getElementById('customerInfoTable').innerHTML = tableHtml;
                                              function getTrackingNumber(transaction, purchaseId) {
                                                  const fulfillments = transaction.fulfillments || [];
                                                  for (const fulfillment of fulfillments) {
                                                      if (Array.isArray(fulfillment.items)) {
                                                          for (const item of fulfillment.items) {
                                                              if (item.purchaseId === purchaseId) {
                                                                  return item.trackingNumber || '';
                                                              }
                                                          }
                                                      }
                                                  }
                                                  return '';
                                              }
                                              if (!response.customer && !response.transactions) {
                                         tableHtml = '<p>No customer data found.</p>';
                                     }
                                     $('#customerInfoTable').html(tableHtml);
                                       }
                              },
                              error: function (xhr, status, error) {
                                 // Show SweetAlert2 popup instead of alert()
                                 Swal.fire({
                                    icon: 'error',
                                    title: 'No Item Info Found',
                                    text: 'No Item Info found for this user.'
                                    //footer: '<small>' + error + '</small>'
                                 });

                                 // Also log details in the console
                                 console.error("AJAX Error:", status, error);
                              }
                       });
                        //...On page load get the customer ID for update CC information...
                        let customeremail = '<?php echo $email; ?>';
                        $.ajax({
                                     url: "customerajax.php",
                                     method: "POST",
                                     data: {
                                         action: 31,
                                         requestFor: 'customerinformation',
                                         customeremail: customeremail
                                     },
                                     success: function(res) {
                                       let response = JSON.parse(res);
                                       console.log(response);
                                       var customerIDD = response.message.data[0].customerId;
                                       var paySourceId = response.message.data[0].paySources[0].paySourceId;
                                       
                                     },
                                     error: function(xhr, status, error) {
                                         console.error("AJAX Error:", status, error);
                                     }
                              });
           
            
            //......updatepass..........
            $('#updatepass').on('click', function () {
               var updatedPass = $('#setpass').val();
               var updatedConfPass = $('#setconfirmpass').val();
               var email = '<?php echo $email; ?>';
               $.ajax({
                         url: "ajax.php",
                         method: "POST",
                         data: {
                             action: 29,
                             requestFor: 'passwordupdate',
                             updatedPass: updatedPass,
                             updatedConfPass: updatedConfPass,
                             email:email
                         },
                         success: function(res) {
                           let response = JSON.parse(res);
                           console.log(response);
                             try {
                                 let response = JSON.parse(res);
                                 if (response.status === "success") {
                                    //myFunction("User profile and questionnaire updated successfully");
                                     console.log("Profile updated:", response.message);
                                     document.getElementById("setpass").value = "";
                                     document.getElementById("setconfirmpass").value = "";
                                     //.........
                                     document.getElementsByClassName("passerror")[0].style.display = 'block';
                                     document.getElementsByClassName("passerror")[0].innerText = "Password updated.";
                                 } else {
                                     console.error("Error:", response.message);
                                     document.getElementsByClassName("passerror")[0].style.display = 'block';
                                     document.getElementsByClassName("passerror")[0].innerText = "Password and Confirm Password should match.";
                                 }
                             } catch (error) {
                                 console.error("Invalid JSON response:", error, res);
                             }
                         },
                         error: function(xhr, status, error) {
                             console.error("AJAX Error:", status, error);
                         }
                  });
            });
            //........................
              $("#dobvalue").change(function(){
                if(moment().diff(moment($(this).val()),'years') < 18)
                {
                  $(this).val('');
                  myFunction("Must be atleast 18 years old");
                }
              });
             // For setting up the user id
              var curntemail = '<?php echo $email;?>';
              console.log("curntemail:"+curntemail);
             $.ajax({
                     url : "customerajax.php",
                     method : "POST",
                     data : {
                        action : 3,
                        curntemail : curntemail,
                        requestFor : 'profile'
                     },
                     beforeSend: function () {
                        document.querySelector('.loading-popup').style.display = 'flex';
                     },
                     success : function(res){
                        document.querySelector('.loading-popup').style.display = 'none';
                        console.log("profile responce");
                        console.log(res);
                        res = JSON.parse(res);
                        if(res.message === "No customers matching those parameters could be found"){
                          $(".lastOrderProductName").text("Order is not placed yet.");
                          $(".lastOrderDate").text("Order is not placed yet.");
                          setTimeout(function(){
                            //myFunction("You haven't made any order yet");
                          },1800);
                        }
                        setCustomerId(res);
                         GetOrderHistory = async (custId, apiuser, apipassword) => {
                              try
                              {
                                    let response;
                                    let endDate   = new Date();
                                        endDate   =  (endDate.getMonth()+1)+ "-" +(endDate.getDate())  + "-"+endDate.getFullYear();
                                    let endpoint = 'https://api.konnektive.com/order/query/?loginId='+apiuser+'&password='+apipassword+'&emailAddress='+custId+"&campaignId=404&startDate=01-01-2019&endDate="+endDate;
                                    response = await fetch(endpoint, {
                                    method: 'POST',
                                 });
                                 if(!response.ok)
                                 {
                                    const message = `An error has occured: ${response.status}`;
                                    throw new Error(message);
                                 }
                                 //waiting until the request is completed....................................
                                 return await response.json();
                              }
                              catch(err)
                              {
                                 console.log(err);
                              }
                          }
                          let apipassword = <?php echo json_encode($apiUser); ?>;
                          let apiuser = <?php echo json_encode($apiPass); ?>;
                          let custId = sessionStorage.getItem("custEmail");
                          // console.log(apipassword, apiuser, custId);
                          GetOrderHistory(custId, apiuser, apipassword).then(res => {
                            console.log(res);
                           let html = '';
                           // For the recent order details
                           let lastOrder = null;
                           res.message.data.forEach(user => {
                              $("#lastOrderId").attr("data-orderid",user.orderId);
                              $(".viewInvoice").attr("data-orderid",user.orderId);
                              for(var x in user.items){
                                if(((user.items[x].currentPrice && user.items[x].currentPrice != '') || (user.items[x].price && user.items[x].price != '')) && ignoreProducts.includes(x) === false){
                                  // console.log(user.items[x]);
                                  lastOrder = user.items[x];
                                  lastOrder.orderId = x;
                                  lastOrder.dateCreated = user.dateCreated;
                                  lastOrder.totalBilled = user.totalAmount;
                                  let orderdate = `${user.dateCreated}`.split("-");
                                  sessionStorage.setItem("orderId",user.clientOrderId);
                                  let yeardate = orderdate[0];
                                  let monthdate = orderdate[1];
                                  let dateorder = orderdate[2].split(" ");
                                  let orderdate1 = dateorder[0];
                                  let orderHistoryhtml = `<tr class="order-tr">
                                                              <td>${monthdate}/${orderdate1}/${yeardate}</td>
                                                              <td>${user.items[x].currentProduct == null || user.items[x].currentProduct == '' ? (user.items[x].name != '' ? user.items[x].name :  'N/A') : user.items[x].currentProduct}</td>
                                                              <td><a class="viewInvoice" data-orderid="${user.clientOrderId}">${user.clientOrderId}</a></td>
                                                              <td>
                                                                <a target="_blank" href="https://wwwapps.ups.com/WebTracking?HTMLVersion=5.0&amp;Requester=NES&amp;AgreeToTermsAndConditions=yes&amp;loc=en_US&amp;tracknum=${user.fulfillments == null || user.fulfillments.length == 0 || !user.fulfillments  ? 'N/A' : user.fulfillments[0].trackingNumber}" class="tracklink">NA</a>
                                                             </td>
                                                             <td class="text-capitalize">
                                                              <i class="fa ${user.items[x].purchaseStatus == 'ACTIVE' || user.items[x].purchaseStatus == '' ? 'fa-check' : 'fa-close'}" style="color:${user.items[x].purchaseStatus == 'ACTIVE' || user.items[x].purchaseStatus == '' ? 'limegreen' : 'tomato'}"></i>
                                                              <!--
                                                                <div class="mb-tooltip success" style="display:inline-block">
                                                                   <div class="mb-tooltip__message">
                                                                      <p class="mb-tooltip__text">
                                                                          <i class="fa " style="color:"></i>
                                                                      </p>
                                                                   </div>
                                                                </div>
                                                                -->
                                                             </td>
                                                             <td>${user.items[x].price}</td>
                                                          </tr>`;
                                                          html += orderHistoryhtml;
                              }
                            }
                          });
                            if(lastOrder.nextBillDate == ''){
                              let tempDate = lastOrder.dateCreated.split(" ");
                              tempDate = tempDate[0];
                              let expirationDate = moment(tempDate,"YYYY-MM-DD");
                              $(".expireDate").text("Expires: "+expirationDate.calendar());
                            }else{
                              let expirationDate = moment(lastOrder.nextBillDate,'YYYY-MM-DD');
                              $(".expireDate").text("Expires: "+expirationDate.subtract(1, 'day').calendar());
                            }
                            fetchLastOrderIdDetails($("#lastOrderId").attr('data-orderid'));
                           // obj['90'].forEach(function(item){
                           //      if(parseInt(lastOrder.productId) == parseInt(item.productId)){
                           //        let orderDate = lastOrder.dateCreated.split(" ");
                           //        orderDate     = orderDate[0];
                           //        $(".lastOrderDate").text(orderDate.replace(/-/g, "/"));
                           //        $(".lastOrderTotal").text("$"+lastOrder.totalBilled);
                           //        if(item.shipping != false){
                           //          $(".lastOrderShipping").text("$30.00");
                           //        }
                           //        else{
                           //           $(".lastOrderShipping").text("$0.00");
                           //        }
                           //        // console.log("SAVINGS : "+item.savings);
                           //        if(item.savings != false){
                           //          $(".lastOrderSavingText").text(item.savings[1]);
                           //          $(".lastOrderSavingPrice").text("-$"+(item.savings[0].toFixed(2).toString()).replace("-",""));
                           //          $(".lastOrderSavingContainer").fadeIn();
                           //        }
                           //        else {
                           //          $(".lastOrderSavingContainer").fadeOut();
                           //        }
                           //      }
                           // });
                           // obj['30'].forEach(function(item){
                           //      if(parseInt(lastOrder.productId) == item.productId){
                           //        let orderDate = lastOrder.dateCreated.split(" ");
                           //        orderDate     = orderDate[0];
                           //        $(".lastOrderDate").text(orderDate.replace(/-/g, "/"));
                           //        $(".lastOrderTotal").text("$"+lastOrder.totalBilled);
                           //        if(item.shipping != false){
                           //          $(".lastOrderShipping").text("$30.00");
                           //        }
                           //        else{
                           //           $(".lastOrderShipping").text("$0.00");
                           //        }
                           //        // console.log("SAVINGS : "+item.savings);
                           //        if(item.savings != false){
                           //          $(".lastOrderSavingText").text(item.savings[1]);
                           //          $(".lastOrderSavingPrice").text("-$"+(item.savings[0].toFixed(2).toString()).replace("-",""));
                           //          $(".lastOrderSavingContainer").fadeIn();
                           //        }
                           //        else {
                           //          $(".lastOrderSavingContainer").fadeOut();
                           //        }
                           //      }
                           // });
                           //  obj['1'].forEach(function(item){
                           //      if(parseInt(lastOrder.productId) == item.productId){
                           //        let orderDate = lastOrder.dateCreated.split(" ");
                           //        orderDate     = orderDate[0];
                           //        $(".lastOrderDate").text(orderDate.replace(/-/g, "/"));
                           //        $(".lastOrderTotal").text("$"+lastOrder.totalBilled);
                           //        if(item.shipping != false){
                           //          $(".lastOrderShipping").text("$30.00");
                           //        }
                           //        else{
                           //           $(".lastOrderShipping").text("$0.00");
                           //        }
                           //        if(item.savings != false){
                           //          $(".lastOrderSavingText").text(item.savings[1]);
                           //          $(".lastOrderSavingPrice").text("-$"+(item.savings[0].toFixed(2).toString()).replace("-",""));
                           //          $(".lastOrderSavingContainer").fadeIn();
                           //        }
                           //        else {
                           //          $(".lastOrderSavingContainer").fadeOut();
                           //        }
                           //      }
                           // });
                           $(".lastOrderProductName").text(lastOrder.currentProduct == "" ? lastOrder.name : lastOrder.currentProduct);
                           let container = document.querySelector('.containerorder');
                           container.innerHTML = html;
                          }).catch(error => {
                           console.log("Error response:", error.message);
                          });
                     }
              });
            setTimeout(function(){
              $(".loaderContainer").fadeOut();
            },3000);
         });
          function myFunction(msg) {
           // Get the snackbar DIV
           var x = document.getElementById("snackbar");
           if(msg){
            $("#snackbar").text(msg);
           }
           // Add the "show" class to DIV
           x.className = "show";
           // After 3 seconds, remove the show class from DIV
           setTimeout(function(){ x.className = x.className.replace("show", ""); }, 3000);
         }
         let success = '<i class="fa fa-check-circle successColor"></i>';
         let error   = '<i class="fa fa-times-circle errorColor"></i>';
         let snackbar = $('#snackbar');
         let snackbarText = $("#snackbar").find(".innerText");
         let snackbarIcon = $("#snackbar").find(".innerIcon");
         $(document).ready(function(){
            $(".tab").click(function(){
                $('.loader').fadeIn();
               $(".tab").each(function(){
                  $(this).removeClass("active");
               });
               $(".uniqueTabClass").each(function(){
                  $(this).hide();
               })
               $(this).addClass("active");
               $($(this).attr("data-redirecttab")).show();
               if($(this).attr("data-tab") == 'subscription'){
                          $(".loader").fadeOut();
                          snackbarIcon.html(success);
               }
               else if($(this).attr('data-tab') == 'inbox'){
                  $(".loader").fadeOut();
                  snackbarIcon.html(success);
                  snackbarText.text("Please wait");
                  fetchChats();
               }
               else if($(this).attr("data-tab") == "inbox"){
                          $(".loader").fadeOut();
                          snackbarIcon.html(success);
                          snackbarText.text("In progress");
               }
               else if($(this).attr("data-tab") == 'order_history'){
                          $(".loader").fadeOut();
                          snackbarIcon.html(success);
                          snackbarText.text("In progress");
                          // myFunction();
                          // Fetching order history from CRM.................................................................
                          GetOrderHistory = async (custId, apiuser, apipassword) => {
                              try
                              {
                                    let response;
                                    let endDate   = new Date();
                                        endDate   =  (endDate.getMonth()+1)+ "-" +(endDate.getDate())  + "-"+endDate.getFullYear();
                                    let endpoint = 'https://api.konnektive.com/order/query/?loginId='+apiuser+'&password='+apipassword+'&emailAddress='+custId+"&campaignId=404&startDate=01-01-2019&endDate="+endDate;
                                    response = await fetch(endpoint, {
                                    method: 'POST',
                                 });
                                 if(!response.ok)
                                 {
                                    const message = `An error has occured: ${response.status}`;
                                    throw new Error(message);
                                 }
                                 //waiting until the request is completed....................................
                                 return await response.json();
                              }
                              catch(err)
                              {
                                 console.log(err);
                              }
                          }
                          let apipassword = <?php echo json_encode($apiUser); ?>;;
                          let apiuser = <?php echo json_encode($apiPass); ?>;
                          let custId = sessionStorage.getItem("custEmail");
                          // console.log(apipassword, apiuser, custId);
                          GetOrderHistory(custId, apiuser, apipassword).then(res => {
                           let html = '';
                           // For the recent order details
                           let lastOrder = null;
                           res.message.data.forEach(user => {
                              $("#lastOrderId").attr("data-orderid",user.orderId);
                              $(".viewInvoice").attr("data-orderid",user.orderId);
                              for(var x in user.items){
                                if(((user.items[x].currentPrice && user.items[x].currentPrice != '') || (user.items[x].price && user.items[x].price != '')) && ignoreProducts.includes(x) === false){
                                  // console.log(user.items[x]);
                                  lastOrder = user.items[x];
                                  lastOrder.dateCreated = user.dateCreated;
                                  lastOrder.totalBilled = user.totalAmount;
                                  let orderdate = `${user.dateCreated}`.split("-");
                                  sessionStorage.setItem("orderId",user.clientOrderId);
                                  let yeardate = orderdate[0];
                                  let monthdate = orderdate[1];
                                  let dateorder = orderdate[2].split(" ");
                                  let orderdate1 = dateorder[0];
                                 let orderHistoryhtml = `<tr class="order-tr">
                                                              <td>${monthdate}/${orderdate1}/${yeardate}</td>
                                                              <td>${user.items[x].currentProduct == null || user.items[x].currentProduct == '' ? (user.items[x].name != '' ? user.items[x].name :  'N/A') : user.items[x].currentProduct}</td>
                                                              <td><a class="viewInvoice" data-orderid="${user.clientOrderId}">${user.clientOrderId}</a></td>
                                                              <td>
                                                                <a target="_blank" href="https://wwwapps.ups.com/WebTracking?HTMLVersion=5.0&amp;Requester=NES&amp;AgreeToTermsAndConditions=yes&amp;loc=en_US&amp;tracknum=${user.fulfillments == null || user.fulfillments.length == 0 || !user.fulfillments  ? 'N/A' : user.fulfillments[0].trackingNumber}" class="tracklink">NA</a>
                                                             </td>
                                                             <td class="text-capitalize">
                                                              <i class="fa ${user.items[x].purchaseStatus == 'ACTIVE' || user.items[x].purchaseStatus == '' ? 'fa-check' : 'fa-close'}" style="color:${user.items[x].purchaseStatus == 'ACTIVE' || user.items[x].purchaseStatus == '' ? 'limegreen' : 'tomato'}"></i>
                                                              <!--
                                                                <div class="mb-tooltip success" style="display:inline-block">
                                                                   <div class="mb-tooltip__message">
                                                                      <p class="mb-tooltip__text">
                                                                          <i class="fa " style="color:"></i>
                                                                      </p>
                                                                   </div>
                                                                </div>
                                                                -->
                                                             </td>
                                                             <td>${user.items[x].price}</td>
                                                          </tr>`;
                                                          html += orderHistoryhtml;
                              }
                            }
                          });
                            fetchLastOrderIdDetails($("#lastOrderId").attr('data-orderid'));
                           $(".lastOrderProductName").text(lastOrder.currentProduct == "" ? lastOrder.name : lastOrder.currentProduct);
                           let container = document.querySelector('.containerorder');
                           container.innerHTML = html;
                          }).catch(error => {
                           console.log("Error response:", error.message);
                          });
               }
               else if($(this).attr('data-tab') == 'profile'){
                  $.ajax({
                     url : "ajax.php",
                     method : "POST",
                     data : {
                        action : 3,
                        requestFor : 'profile'
                     },
                     success : function(res){
                        res = JSON.parse(res);
                        setCustomerId(res);
                     }
                  })
               }
            })
         });
          function setCustomerId(res){
            console.log("show customer");
            console.log(res);
            if(res.status_code == 'tkn_exp'){
                          snackbarIcon.html(error);
                          snackbarText.text(res.message);
                          myFunction(res.message);
                          setTimeout(function(){
                              window.location.href="/logout.php";
                          },2000)
                        }
                        else {
                           console.log("in else responce");
                           console.log(res.object);
                          $(".loader").fadeOut();
                          $("#fname").val(res.object.firstName);
                          $("#lname").val(res.object.lastName);
                          var fullName = res.object.firstName + " " + res.object.lastName;
                          $('#username').text(res.object.firstName);
                          $("#useremail").val(res.object.email);
                          $("#userweight").val(res.object.weight);
                          $("#userfeet").val(res.object.heightft);
                          $("#userinch").val(res.object.heightinch);
                          let phoneNumber = res.object.phone;
                          let phoneParts = phoneNumber.split("-");
                          if (phoneParts.length === 3) {
                              let phn1 = phoneParts[0];
                              let phn2 = phoneParts[1];
                              let phn3 = phoneParts[2];
                              $("#phno1").val(phn1);
                              $("#phno2").val(phn2);
                              $("#phno3").val(phn3);
                          }
                          let sex = res.object.sex;
                          $("#gender").val(sex.toLowerCase());
                          // $("#dob").html("<?=date("d/m/Y", strtotime($_SESSION['currentUserData']['dob']));?>");
                          $("#dob").html(res.object.dateOfBirth);
                          let yearcc = 0;
                          let monthcc = 0;
                          $("#last4").html(`${res.object.shippingDetails.cardNumber.slice(-4)}`);
                          $("#cardyear").html(`${res.object.shippingDetails.cardExpiryYear}`);
                          $("#cardmonth").html(`${res.object.shippingDetails.cardExpiryMonth}`);
                          // $("#postalCode1").html(`${singleCustomer.postalCode}`);
                          yearcc = `${res.object.shippingDetails.cardExpiryYear}`;
                          monthcc = `${res.object.shippingDetails.cardExpiryMonth}`;
                          // let custId = `${singleCustomer.customerId}`;
                          // let custEmail = `${singleCustomer.emailAddress}`;
                          // sessionStorage.setItem("custId", custId);
                          // sessionStorage.setItem("custEmail" , custEmail);
                          let CCMonthYear = "20"+yearcc + '-' + monthcc;
                          // console.log("CCMonthYear" , CCMonthYear);
                          $('#CCMonthYear').val(CCMonthYear);
                          res.message.data.forEach(function(singleCustomer){
                            if(singleCustomer.paySources.length != 0){
                                  // $("#last4").html(`${singleCustomer.paySources[0].cardLast4}`);
                                  // $("#cardyear").html(`${singleCustomer.paySources[0].cardYear}`);
                                  // $("#cardmonth").html(`${singleCustomer.paySources[0].cardMonth}`);
                                  // $("#cardyear").html(`${singleCustomer.paySources[0].cardYear}`);
                                  // $("#cardmonth").html(`${singleCustomer.paySources[0].cardMonth}`);
                                  // $("#postalCode1").html(`${singleCustomer.postalCode}`);
                                  // yearcc = `${singleCustomer.paySources[0].cardYear}`;
                                  // monthcc = `${singleCustomer.paySources[0].cardMonth}`;
                                  // console.log(yearcc+"-"+monthcc);
                                  $('#paySourceId').val(`${singleCustomer.paySourceId}`);
                                  let custId = `${singleCustomer.customerId}`;
                                  let custEmail = `${singleCustomer.emailAddress}`;
                                  sessionStorage.setItem("custId", custId);
                                  sessionStorage.setItem("custEmail" , custEmail);
                                  // let CCMonthYear = yearcc + '-' + monthcc;
                                  // $('#CCMonthYear').val(CCMonthYear);
                                  return;
                            }
                          })
                        }
          }
         $("#showId").click(function(){
              if($(this).text() == 'Show ID'){
                  $(this).text('Hide ID');
                  console.log("HIDE")
                  $(this).siblings(".profile-tab__image").slideToggle();
              }
              else {
                  console.log("SHOW");
                  $(this).text('Show ID');
                  $(this).siblings(".profile-tab__image").slideToggle();
              }
         });
            $(".editName").click(function(){
                let name = $("#profName").text().split(" ");
                let dob = $("#dob").text().trim();
               let output = dob.replace(/(\d\d)\/(\d\d)\/(\d{4})/, "$3-$1-$2");
                $("#firstNameValue").val(name[0]);
                $("#lastNameValue").val(name[1]);
                $("#dobvalue").val(output);
                $("#myModal").show();
            });
            $(".shippingAddressEdit").click(function(){
                let address = $("#shipAddress").text();
                //alert(address);
                $("#shippingAddress").val(address);
                $("#myModal2").show();
            });
            $(".ccEdit").click(function(){
                 $("#ccnum").val('XXXX-XXXX-XXXX-' + $('#last4').html());
                $("#myModal3").show();
            });
            $(".close_n").click(function(){
              $("#myModal").hide();
              $("#myModal2").hide();
              $("#myModal3").hide();
              $(".modal_n").hide();
            })
            $(".close_n2").click(function(){
              $("#myModal2").hide();
            })
         /*
            $("#updateUserName").click(function(){
                snackbarIcon.html(success);
                snackbarText.text("In progress");
                myFunction("In progress");
                if($("#profName").text() == ""){
                  myFunction("Must provide your name");
                  return false;
                }
                if($("#dobvalue").val() == ""){
                  myFunction("Must provide your date of birth");
                  return false;
                }
                if(moment().diff(moment($("#dobvalue").val()) , 'years') < 18){
                  myFunction("Must be atleast 18 years old");
                  return false;
                }
                let name = $("#profName").text().split(" ");
                let firstName = $('#firstNameValue').val();
                let lastName = $('#lastNameValue').val();
                let dob = $('#dobvalue').val();
                let tempDob = dob;
                dob = new Date(dob);
                let month = dob.getMonth() + 1;
                if(month < 10)
                {
                  month = month.toString();
                  month = '0' + month;
                }
                let date = dob.getDate();
                if(date < 10)
                {
                  date = date.toString();
                  date = '0' + date;
                }
                dob = [dob.getFullYear() , month, date].join('-');
                //console.log(firstName);
                $.ajax({
                     url : "ajax.php",
                     method : "POST",
                     data : {
                        action : 4,
                        requestFor : 'profileUpdateName',
                        firstName: firstName,
                        lastName: lastName,
                        dob: tempDob
                     },
                     success : function(res){
                        $("#myModal").hide();
                        snackbarText.text("Your name and dob has been updated.");
                        myFunction("Your name and dob has been updated.");
                        let name = $("#profName").text(firstName + ' ' + lastName);
                        let dobupdatedval = $("#dob").text(dob);
                     }
                  });
            });
         */
            $("#updateUserName").click(function() {
              snackbarIcon.html(success);
              snackbarText.text("In progress");
              myFunction("In progress");
              if ($("#profName").text() == "") {
                  myFunction("Must provide your name");
                  return false;
              }
              if ($("#dobvalue").val() == "") {
                  myFunction("Must provide your date of birth");
                  return false;
              }
              if (moment().diff(moment($("#dobvalue").val()), 'years') < 18) {
                  myFunction("Must be at least 18 years old");
                  return false;
              }
              let fileInput = document.getElementById('fileUploader');
              let file = fileInput.files[0];
              let formData = new FormData();
              if (file) {
                  let allowedTypes = ['image/jpeg', 'image/png', 'application/pdf'];
                  if (!allowedTypes.includes(file.type)) {
                      myFunction("Invalid file type. Only JPG, PNG, and PDF are allowed.");
                      return false;
                  }
                  if (file.size > 5 * 1024 * 1024) {
                      myFunction("File size exceeds 5 MB. Please upload a smaller file.");
                      return false;
                  }
                  formData.append('file', file);
              }
              let firstName = $('#firstNameValue').val();
              let lastName = $('#lastNameValue').val();
              let dob = $('#dobvalue').val();
              formData.append('action', 4);
              formData.append('requestFor', 'profileUpdateName');
              formData.append('firstName', firstName);
              formData.append('lastName', lastName);
              formData.append('dob', dob);
              $.ajax({
                  url: "ajax.php",
                  method: "POST",
                  data: formData,
                  processData: false,
                  contentType: false,
                  success: function(res) {
                      $("#myModal").hide();
                      snackbarText.text("Your name, DOB and ID have been updated.");
                      myFunction("Your name, DOB and ID have been updated.");
                      $("#profName").text(firstName + ' ' + lastName);
                      $("#dob").text(dob);
                      if (res.filePath) {
                          $("#user_id_img").attr('src', './uploads/' + res.filePath);
                      }
                      //$("#profId").attr('src', './uploads/' + res.filePath);
                  }
              });
          });
            $("#updateUserAddress").click(function(){
                snackbarIcon.html(success);
                snackbarText.text("In progress");
                myFunction("In progress");
                let shippingAddress = $('#shippingAddress').val();
                //console.log(firstName);
                $.ajax({
                     url : "ajax.php",
                     method : "POST",
                     data : {
                        action : 5,
                        requestFor : 'profileUpdateAddress',
                        shippingAddress: shippingAddress
                     },
                     success : function(res){
                        console.log(res);
                        $("#myModal2").hide();
                        snackbarText.text("Your address has been updated.");
                        myFunction("Your address has been updated");
                        let name = $("#shipAddress").text(shippingAddress);
                     }
                  });
            });
            // Update Credit Card details for the user currently logged in............................................................
            $("#updateCC").click(function(){
                snackbarIcon.html(success);
                snackbarText.text("In progress");
                myFunction("In progress");
                let ccnum = $('#ccnum').val();
                let CCMonthYear = $('#CCMonthYear').val();
                let monthyear = CCMonthYear.split("-");
                let year = monthyear[0];
                let month = monthyear[1];
                let paySourceId = $('#paySourceId').val();
                // console.log("Month: ", month);
                // console.log("Year: ", year);
                 // console.log("paySourceId: ", paySourceId);
                 // return false;
                // console.log(firstName);
                ccnum = ccnum.replace(/-/g, "");
                let ccnum1 = ccnum.slice(ccnum.length - 4);
                $("#last4").html(ccnum1);
                $("#cardmonth").html(month);
                $("#cardyear").html(year);
                // console.log(ccnum);
                // return false;
                $.ajax({
                     url : "ajax.php",
                     method : "POST",
                     data : {
                        action : 6,
                        requestFor : 'profileUpdateCC',
                        ccnum: ccnum,
                        month: month,
                        year: year,
                        paysourceid: paySourceId
                     },
                     success : function(res){
                        console.log(res);
                        $("#myModal3").hide();
                        snackbarText.text("Your card details has been updated.");
                        myFunction("Your card details has been updated.");
                        // let name = $("#shipAddress").text(shippingAddress);
                     }
                  });
            });
            $(".shippingAddressEdit").click(function(){
              console.log("Changing the shipping address");
            });
            $(document).on('click', '.tracklink', function(e) {
               e.preventDefault();
            })
              // Global Object , for the products
         let obj = {
         90: [{
          title: "MAX STRENGTH $140",
          description: "Si 110mg + Ta 22mg + APO 3mg",
          shipping: false,
          doctor_fee: false,
          campaign_id: 9,
          productId : 3209,
          price: 140,
          total: 350.00,
          monthly_subtotal: 140.00,
          subtotal: [420.00, 'x Three months supply'],
          savings: [-70, '90 day membership savings'],
          quantity: [{
            name: "18 doses",
            quantity: 1
          }, {
            name: "36 doses",
            quantity: 2
          }, {
            name: "54 doses",
            quantity: 3
          }, {
            name: "72 doses",
            quantity: 4
          }, ]
         }, {
          title: "MOST POPULAR $120",
          description: "Si 80mg + Ta 22mg + APO 3mg",
          shipping: false,
          doctor_fee: false,
          productId : 3210,
          campaign_id: 10,
          price: 120,
          total: 290.00,
          monthly_subtotal: 120.00,
          subtotal: [360.00, 'x Three months supply'],
          savings: [-70, '90 day membership savings'],
          quantity: [{
            name: "18 doses",
            quantity: 1
          }, {
            name: "36 doses",
            quantity: 2
          }, {
            name: "54 doses",
            quantity: 3
          }, {
            name: "72 doses",
            quantity: 4
          }, ]
         }, {
          title: "MEDIUM STRENGTH $100",
          description: "Si 65mg + Ta 22mg + APO 2mg",
          shipping: false,
          doctor_fee: false,
          productId : 3211,
          campaign_id: 11,
          total: 230.00,
          price: 100,
          monthly_subtotal: 100.00,
          subtotal: [300.00, 'x Three months supply'],
          savings: [-70, '90 day membership savings'],
          quantity: [{
            name: "18 doses",
            quantity: 1
          }, {
            name: "36 doses",
            quantity: 2
          }, {
            name: "54 doses",
            quantity: 3
          }, {
            name: "72 doses",
            quantity: 4
          }, ]
         }, {
          title: "LOW STRENGTH $80",
          description: "Si 65mg + Ta 22mg + APO 2mg",
          shipping: false,
          doctor_fee: false,
          campaign_id: 12,
          total: 170.00,
          productId : 3212,
          price: 80,
          monthly_subtotal: 80.00,
          subtotal: [240.00, 'x Three months supply'],
          savings: [-70, '90 day membership savings'],
          quantity: [{
            name: "18 doses",
            quantity: 1
          }, {
            name: "36 doses",
            quantity: 2
          }, {
            name: "54 doses",
            quantity: 3
          }, {
            name: "72 doses",
            quantity: 4
          }, ]
         }, ],
         30: [{
          title: "MAX STRENGTH $140",
          description: "Si 110mg + Ta 22mg + APO 3mg",
          shipping: true,
          doctor_fee: true,
          total: 140.00,
          price: 140,
          productId : 3205,
          monthly_subtotal: 140.00,
          subtotal: false,
          savings: [-30.00, '30 day membership savings'],
          campaign_id: 5,
          quantity: [{
            name: "6 doses",
            quantity: 1
          }, {
            name: "12 doses",
            quantity: 2
          }, {
            name: "18 doses",
            quantity: 3
          }, {
            name: "24 doses",
            quantity: 4
          }, ]
         }, {
          title: "MOST POPULAR $120",
          description: "Si 80mg + Ta 22mg + APO 3mg",
          shipping: true,
          doctor_fee: true,
          total: 120.00,
          price: 120,
          productId : 3206,
          monthly_subtotal: 120.00,
          subtotal: false,
          savings: [-30.00, '30 day membership savings'],
          campaign_id: 6,
          quantity: [{
            name: "6 doses",
            quantity: 1
          }, {
            name: "12 doses",
            quantity: 2
          }, {
            name: "18 doses",
            quantity: 3
          }, {
            name: "24 doses",
            quantity: 4
          }, ]
         }, {
          title: "MEDIUM STRENGTH $100",
          description: "Si 65mg + Ta 22mg + APO 2mg",
          shipping: true,
          doctor_fee: true,
          total: 100.00,
          price: 100,
          productId : 3207,
          monthly_subtotal: 100.00,
          subtotal: false,
          savings: [-30.00, '30 day membership savings'],
          campaign_id: 7,
          quantity: [{
            name: "6 doses",
            quantity: 1
          }, {
            name: "12 doses",
            quantity: 2
          }, {
            name: "18 doses",
            quantity: 3
          }, {
            name: "24 doses",
            quantity: 4
          }, ]
         }, {
          title: "LOW STRENGTH $80",
          description: "Si 40mg + Ta 14mg + APO 2mg",
          shipping: true,
          doctor_fee: true,
          productId : 3208,
          total: 80.00,
          price: 80,
          monthly_subtotal: 80.00,
          subtotal: false,
          savings: [-30.00, '30 day membership savings'],
          campaign_id: 8,
          quantity: [{
            name: "6 doses",
            quantity: 1
          }, {
            name: "12 doses",
            quantity: 2
          }, {
            name: "18 doses",
            quantity: 3
          }, {
            name: "24 doses",
            quantity: 4
          }, ]
         }, ],
         1: [{
          title: "MAX STRENGTH $140",
          description: "Si 110mg + Ta 22mg + APO 3mg",
          shipping: true,
          doctor_fee: true,
          total: 170.00,
          price: 140,
          monthly_subtotal: 140.00,
          subtotal: false,
          savings: false,
          campaign_id: 1,
          productId : 3201,
          quantity: [{
            name: "6 doses",
            quantity: 1
          }, {
            name: "12 doses",
            quantity: 2
          }, {
            name: "18 doses",
            quantity: 3
          }, {
            name: "24 doses",
            quantity: 4
          }, ]
         }, {
          title: "MOST POPULAR $120",
          description: "Si 80mg + Ta 22mg + APO 3mg",
          shipping: true,
          doctor_fee: true,
          total: 120.00,
          price: 120,
          monthly_subtotal: 120.00,
          productId : 3202,
          subtotal: false,
          savings: false,
          campaign_id: 2,
          quantity: [{
            name: "6 doses",
            quantity: 1
          }, {
            name: "12 doses",
            quantity: 2
          }, {
            name: "18 doses",
            quantity: 3
          }, {
            name: "24 doses",
            quantity: 4
          }, ]
         }, {
          title: "MEDIUM STRENGTH $100",
          description: "Si 65mg + Ta 22mg + APO 2mg",
          shipping: true,
          doctor_fee: true,
          total: 100.00,
          productId : 3203,
          price: 100,
          monthly_subtotal: 100.00,
          subtotal: false,
          savings: false,
          campaign_id: 3,
          quantity: [{
            name: "6 doses",
            quantity: 1
          }, {
            name: "12 doses",
            quantity: 2
          }, {
            name: "18 doses",
            quantity: 3
          }, {
            name: "24 doses",
            quantity: 4
          }, ]
         }, {
          title: "LOW STRENGTH $80",
          description: "Si 40mg + Ta 14mg + APO 2mg",
          shipping: true,
          doctor_fee: true,
          total: 80.00,
          productId : 3204,
          price: 80,
          monthly_subtotal: 80.00,
          subtotal: false,
          savings: false,
          campaign_id: 4,
          quantity: [{
            name: "6 doses",
            quantity: 1
          }, {
            name: "12 doses",
            quantity: 2
          }, {
            name: "18 doses",
            quantity: 3
          }, {
            name: "24 doses",
            quantity: 4
          }, ]
         }, ]
         };
         document.addEventListener("DOMContentLoaded",function(){
         //  For viewing the invoice
         $(document).on("click",".viewInvoice",function(e){
            let orderId = $(this).attr("data-orderId");
            myFunction("Please wait...");
            $.ajax({
              url : "ajax.php",
              method : "POST",
              data : {
                action : 8,
                orderId : orderId
              },
              success : function(res){
                res = JSON.parse(res);
                 let html = ``;
                 html += `
                   <div style="width : 100%">
                     <h2 style="width : 50%; text-align : left">Order Id : ${res.message.data[0].orderId}</h2>
                     <h2 style="width : 50%; text-align : right">Order Date : ${res.message.data[0].dateCreated.split(" ")[0]}</h2>
                   </div>
                 `;
                 let productNameDetails = ``;
                 let productPriceDetails = ``;
                 $("#orderPlaceholder").text(res.message.data[0].orderId);
                 $("#orderDatePlaceholder").text(res.message.data[0].dateCreated.split(" ")[0]);
                 $("#customerNamePlaceholder").text(res.message.data[0].shipFirstName+" "+res.message.data[0].shipLastName);
                 $("#phoneNumberPlaceholder").text(res.message.data[0].phoneNumber);
                 $("#addressPlaceholder").text(res.message.data[0].shipAddress1+ " , "+res.message.data[0].shipCity+ " , "+res.message.data[0].shipState+ " , "+res.message.data[0].shipPostalCode);
                 for(var x in res.message.data[0].items){
                    productNameDetails += `
                      <label>
                       Product Name  : <span class="namePlaceholder">${res.message.data[0].items[x].name}</span>
                     </label>
                    `;
                    productPriceDetails += `
                      <label>
                        Product Price  : <span class="pricePlaceholder">$${res.message.data[0].items[x].price}</span>
                      </label><br/>
                    `;
                 }
                 $("#productNamePlaceholder").html(productNameDetails);
                 $("#productPricePlaceholder").html(productPriceDetails);
                $("#orderModal .modal-content").html(html);
                $("#orderModal").fadeIn();
              }
            })
         });
         $("#closeModal").click(function(){
          $("#orderModal").fadeOut();
         })
         });
         // For showing the Chat modal :-
         $("#compose-message-btn").click(function(){
         $(".chatModal").slideDown();
         });
         $(".closeChat").click(function(){
         $(".chatModal").slideUp();
         })
         
//new chat functionality
             $("#sendMessage").click(function(e) {
               console.log('clicked');
      e.preventDefault();
      if ($(".messageBox").val().trim() === "") {
         $(".alertBox").text("Please type something to send.");
         $(".alertBox").fadeIn();
         setTimeout(function() {
            $(".alertBox").fadeOut();
         },2000)
      } else {
         $.ajax({
            url: "ajax.php",
            method: "POST",
            data: {
               text: $("#comment_comment").val(),
               userId: '<?php echo $userID;?>',
               docid: '<?php echo $docid; ?>',
               action: 14
            },
            success: function(res) {
               res = JSON.parse(res);
               console.log("send message to user");
               console.log(res);
               if (res.status == 'success') {
                  $("#comment_comment").val('')
                  const userId = '<?php echo $userID; ?>';
                  fetchChats(userId);
                  $(".alertBox").text("Message Sent.");
                  $(".alertBox").fadeIn();
                  setTimeout(function() {
                     $(".alertBox").fadeOut();
                  }, 4000);
               } else {
                  $(".alertBox").text("Something went wrong.");
                  $(".alertBox").fadeIn();
                  setTimeout(function() {
                     $(".alertBox").fadeOut();
                  }, 4000);
               }
            }
         });
      }
   });
   function fetchChats(userId) {
      var mS = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'June', 'July', 'Aug', 'Sept', 'Oct', 'Nov', 'Dec'];
      $.ajax({
         url: 'ajax.php',
         method: "POST",
         data: {
            action: 13,
            userId: '<?php echo $userID;?>'
         },
         success: function(res) {
            let chat = ``;
            res = JSON.parse(res);
            if (res.length == 0) {
               chat += `<tr class="chatRow">
                           <td>
                              Chat is empty.
                           </td>
               </tr>`;
            }
            res.forEach(function(item) {
              let chatDateTime = item.date.split(' ');
               let datePart = chatDateTime[0]; // "2025-06-25"
               let timePart = chatDateTime[1]; // "13:45:00"
               let [year, month, day] = datePart.split('-');
               let [hour, minute] = timePart.split(':');
               // Format final date string: MM:DD:YYYY HH:MM
               let formattedDate = `${month}:${day}:${year} ${hour}:${minute}`;
               if (item.textedBy != 'Doctor') {
                  chat += `
                        <tr class="chatRow" style="background-color:lightgray">
                           <td>
                              <div class="pl-5">
                                 ${item.textedBy}
                              </div>
                           </td>
                           <td>${item.message}</td>
                           <td class="text-right" style="min-width: 80px;">${formattedDate}</td>
                           <td></td>
                        </tr>
                  `;
               } else {
                  chat += `
                        <tr class="chatRow">
                           <td>
                              <div class="pl-5">
                                 ${item.textedBy}
                              </div>
                           </td>
                           <td>${item.message}</td>
                           <td class="text-right" style="min-width: 80px;">${formattedDate}</td>
                           <td><i class="fa fa-trash deleteChat" style="font-size:21px;color:tomato;cursor:pointer" data-id="${item.id}"></i></td>
                        </tr>
                  `;
               }
            });
            $("#chatResponse").html(chat);
         }
      });
   }



         $(document).on("click",".deleteChat",function(){
          var confirmed = confirm("Are you sure want to delete this text ? ");
          if(confirmed){
            let id = $(this).attr('data-id');
            let self = $(this);
            myFunction("Please wait");
            $.ajax({
              url : "ajax.php",
              method : "POST",
              data : {
                action : 11,
                id : id
              },
              success : function(res){
                self.parents(".chatRow").remove();
              }
            })
          }
         });
         $(".changePasswordBtn").click(function(){
         $("#oldPassword").val('');
         $("#newPassword").val('');
         $("#confirmPassword").val('');
         $("#changePasswordModal").fadeIn();
         });
         $("#updatePassword").click(function(){
         let passReg = /^(?=.*?[A-Z])(?=.*?[a-z])(?=.*?[0-9])(?=.*?[#?!@$%^&*-]).{8,}$/g;
         let confirmReg = /^(?=.*?[A-Z])(?=.*?[a-z])(?=.*?[0-9])(?=.*?[#?!@$%^&*-]).{8,}$/g;
         if($("#oldPassword").val() == '' || $("#newPassword").val() == '' || $("#confirmPassword").val() == '')   {
          myFunction("All fields are required");
         }
         else if(passReg.test($("#newPassword").val()) == false){
          myFunction("must contains letters,special characters and digits");
          return false;
         }
         else if(confirmReg.test($("#confirmPassword").val()) == false){
          myFunction("must contains letters,special characters and digits");
          return false;
         }
         else if($("#newPassword").val() != $("#confirmPassword").val()){
          myFunction("New password must match with confirm password");
         }
         else {
          $.ajax({
            url : "ajax.php",
            method : "POST",
            data : {
              action : 15,
              oldPassword : $("#oldPassword").val(),
              newPassword : $("#newPassword").val()
            },
            success : function(res){
              res = JSON.parse(res);
              if(res.status == 'success'){
                $("#oldPassword").val('');
                $("#newPassword").val('');
                $("#confirmPassword").val('');
                myFunction(res.message);
              }else{
                myFunction(res.message);
              }
            }
          })
         }
         });
         $("#requestPrescription").click(function(){
         $("#prescriptionModal").slideDown();
         });
         $(".closeModal").click(function(){
          $(".modal").slideUp();
         });
         $(".reasonBox").click(function(){
          $(".textboxChild").fadeOut();
          let reason = '';
          if($(this).hasClass("hasChild")){
            console.log("Has Child");
            $(this).parents(".parentContainer").find('.textboxChild').fadeIn();
            reason = $(this).parents(".parentContainer").find('.textboxChild').val();
          }
          else {
            console.log("Dont have child");
            reason = $(this).val();
          }
          $("#reasonValue").val(reason);
         });
         $(".textboxChild").blur(function(){
          $("#reasonValue").val($(this).val());
         });
         $("#submitReview").click(function(e){
         e.preventDefault();
         if($("#reasonValue").val() == ''){
          myFunction("Please select a valid reason");
         }
         else{
          $.ajax({
            url : "ajax.php",
            method : "POST",
            data : {
              action : 16,
              reason : $("#reasonValue").val(),
              orderId : $("#lastOrderId").attr("data-orderid")
            },
            success : function(res){
              res = JSON.parse(res);
              if(res.result == 'SUCCESS'){
                myFunction("The order has been cancelled");
                $("#prescriptionModal").slideUp();
              }
              else {
                myFunction(res.message);
              }
            }
          })
         }
         });
      </script>
      <?php include("sessionFlash.php");?>
      <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.mask/1.14.16/jquery.mask.js"
         integrity="sha256-yE5LLp5HSQ/z+hJeCqkz9hdjNkk1jaiGG0tDCraumnA="
         crossorigin="anonymous"></script>
      <script type="text/javascript">
         $('input[name="ccnum"]').mask('0000-0000-0000-0000');
         $(".select__input").change(function(){
            let selectedTab = $(this).val()
            $(".tab").each(function(){
              if(selectedTab == $(this).attr('data-tab')){
                $(this).trigger("click");
              }
            })
         })
         $(".view_questionaire").click(function(){
            $('.regiet').slideDown();
         })
         $(".closeQuestionaire").click(function(){
          $(".regiet").slideUp();
         })
         $('.compose-msg-btn').click(function(){
            $('.compose-msg-modal').show();
         });
         $('.closeChat').click(function(){
            $(this).parent().parent().hide();
         })
         $('.img1').click(function(){
            console.log('hello')
         })
      </script>
   </body>
</html>