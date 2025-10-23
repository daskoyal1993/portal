<?php
   session_start();
   include 'kkconf.php';
 
   require_once 'config/config.php';


   $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? "https://" : "http://";
     $host = $_SERVER['HTTP_HOST'];
     $scriptDir = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\');
     $baseURL = $protocol . $host . $scriptDir . '/';
   if(!isset($_SESSION['isLoggedIn']) || $_SESSION['isLoggedIn'] != true){
      $_SESSION['flashSession'] = json_encode(["type" => "error", "message" => "Please login first"]);
      header("Location: "."/login.php");
      exit();
   }
   if($_SESSION['currentUserData']['role'] == 'doc'){
      $_SESSION['flashSession'] = json_encode(["type" => "error", "message" => "Only client have the access."]);
      header("Location: "."/doctor.php");
      exit();
   }
   if ($_SESSION['currentUserData']['role'] == 'admin') {
        $_SESSION['flashSession'] = json_encode(["type" => "success", "message" => "Welcome back, Admin!"]);
        header("Location: /dashboard.php");
        print_r($_SESSION['currentUserData']);
        exit();
    }
    if($_SESSION['currentUserData']['role'] == 'customersupport'){
      $_SESSION['flashSession'] = json_encode(["type" => "error", "message" => "Only client have the access."]);
      header("Location: "."/customer_support_dashboard.php");
      exit();
   }

     $email = $_SESSION['currentUserData']['email'];
     $userID = $_SESSION['currentUserData']['id']; //ID from the beluga_user_info table
     $userFname = $_SESSION['currentUserData']['firstName']." ".$_SESSION['currentUserData']['lastName']; //ID from the beluga_user_info table

      

      $currentPage = 'user profile'; // or 'about', set dynamically

      // Load meta tags
      $title       = $siteSettings['pages'][$currentPage]['title'] ?? $siteSettings['defaultMeta']['title'];
      $description = $siteSettings['pages'][$currentPage]['description'] ?? $siteSettings['defaultMeta']['description'];
      $keywords    = $siteSettings['pages'][$currentPage]['keywords'] ?? $siteSettings['defaultMeta']['keywords'];
      $siteName    = $siteSettings['siteName'];
      $logo        = $siteSettings['logo'];
      $favicon     = $siteSettings['favicon'];


      $query="SELECT * FROM `beluga_order_info` WHERE `email`='".$email."'";
      $res = mysqli_fetch_assoc(mysqli_query($con,$query));
      //$questionaireJson = $res['questionaire'];
      $questionaireJson = !empty($res['questionaire']) ? $res['questionaire'] : 'null';



      $questionaire = json_encode($res['questionaire'],true);
     
     $queryuserdata="SELECT * FROM `beluga_user_info` WHERE `email`='".$email."'";
      $resuser = mysqli_fetch_assoc(mysqli_query($con,$queryuserdata));

     $currentUserState = $resuser["state"];
     $usersource = $resuser["source"];
     $offersource = $resuser["offersrced"];
     //..prescription status...
     $prescriptionApproved = $resuser["prescriptionApproved"];
     $represcriptionImage = $resuser["represcriptionImage"];
     $prescriptionImage = $resuser["prescriptionImage"];
     // echo htmlspecialchars($baseURL.$prescriptionImage);
     //echo $prescriptionImage;
     $identityVerificationImage = $resuser["identityVerificationImage"];
     $fullBodyImage = $resuser["fullBodyImage"];
     //....User type custom or beluga user..
     $userType = $resuser["userType"];
               $shippingAddress1 = $resuser['address'] ?? "";
               $shippingCity = $resuser['city'] ?? "";
                  $shippingState = $resuser['state'] ?? "";
                  $shippingCountry = "US";
               $shippingZip = $resuser['zip'] ?? "";
                 $shipAddress = "$shippingAddress1, $shippingCity, $shippingState, $shippingCountry, $shippingZip";


     //...

             $docquery = "SELECT DISTINCT u.id, u.firstName, u.lastName, u.email
             FROM `beluga_user_info` AS u
             JOIN `beluga_doctor_patient_assignments` AS da ON u.id = da.doctor_id
             WHERE da.patient_id = ".$_SESSION['currentUserData']['id']."
             AND u.role = 'doc'";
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
         $shipData = null;
        // $shipAddress = null;
         $query = "SELECT * FROM `beluga_order_info` WHERE `email` = ?";
         $stmt = $con->prepare($query);
         $stmt->bind_param("s", $email);
         $stmt->execute();
         $result = $stmt->get_result();
        $validOrders = []; // Will hold only orders with a valid orderStatus
        //$shipAddress = '';
        //...............
        $shipadress = "";
        $shipcity = "";
        $shipstte = "";
        $shipcountry = "";
        $shipzip = "";
        //...............
         if ($result->num_rows > 0) {
          $rows = $result->fetch_all(MYSQLI_ASSOC); // Fetch all rows
          foreach ($rows as $row) {
              $orderId = $row['orderid']; // ✅ Assign current order ID
                $orderID[] = $orderId;      // Still keep for other use if needed
              
        $curl = curl_init();
        curl_setopt_array($curl, [
            CURLOPT_URL => "https://api.konnektive.com/order/query/?loginId=".$apiUser."&password=".$apiPass."&orderId=" . $orderId,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_CUSTOMREQUEST => "POST"
        ]);
        $response = curl_exec($curl);
        curl_close($curl);
        $data = json_decode($response, true);
        $dataenc = json_encode($data);
         //echo json_encode($dataenc, JSON_PRETTY_PRINT);
        // Only keep orderId if orderStatus exists and is not empty
        if (!empty($data['message']['data'][0]['orderStatus'])) {
            $validOrders[] = $orderId;
        }
          }
         }
         
         $query_order = "SELECT * FROM `beluga_order_info` WHERE `email` = '" . $email . "' ORDER BY `id` DESC LIMIT 1";
         $ress = mysqli_fetch_assoc(mysqli_query($con, $query_order));
         $lastorderid = $ress['orderid'];
         
         $customUserFlag = true;
         //......pending beluga complition check.....
         
         $belugaSubmitted;
         $nadSubmitted;
         $edSubmitted;
         //....Check User type...

         $querysource = "SELECT `source` FROM `beluga_user_info` WHERE `email`='" . $email . "' LIMIT 1";
         $ressource = mysqli_fetch_assoc(mysqli_query($con, $querysource));
         $usersource = $ressource['source'];
         if($usersource == 'belugaquiz') {
            $queryghltag = "SELECT `beluga_submitted` FROM `beluga_user_info` WHERE `email`='" . $email . "' LIMIT 1";
            $resghltag = mysqli_fetch_assoc(mysqli_query($con, $queryghltag));

                if ($resghltag && !empty($resghltag['beluga_submitted'])) {
                    $belugaSubmitted = 1;
                 } else {
                    $belugaSubmitted = 0;
                 }

         } else if ($usersource == 'nadquiz') {
                $querynad = "SELECT `nad_submitted` FROM `beluga_user_info` WHERE `email`='" . $email . "' LIMIT 1";
                $resnad = mysqli_fetch_assoc(mysqli_query($con, $querynad));
                $usernadSubmit = $resnad['nad_submitted'];

                if ($resnad && !empty($resnad['nad_submitted'])) {
                    $nadSubmitted = 1;
                } else {
                   $nadSubmitted = 0;
                }

         }
         else{

             $queryed = "SELECT `ed_submitted` FROM `beluga_user_info` WHERE `email`='" . $email . "' LIMIT 1";
                $resed = mysqli_fetch_assoc(mysqli_query($con, $queryed));
                $useredSubmit = $resed['ed_submitted'];

                if ($resed && !empty($resed['ed_submitted'])) {
                    $edSubmitted = 1;
                } else {
                   $edSubmitted = 0;
                }

         }


         

         //....Check user language....
         $querylang = "SELECT `lang` FROM `beluga_user_info` WHERE `email`='" . $email . "' LIMIT 1";
         $reslang = mysqli_fetch_assoc(mysqli_query($con, $querylang));
         $userLang = $reslang['lang'];
    ?>
<!DOCTYPE html>
<html lang="en">
   <head>
      <meta name="viewport" content="width=device-width,initial-scale=1,maximum-scale=1,user-scalable=no" />
      <title><?= htmlspecialchars($title) ?></title>
      <link href="css/tabs.css?v=87.98" rel="stylesheet" />
      <link rel="preconnect" href="https://fonts.googleapis.com">
      <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
      <link href="https://fonts.googleapis.com/css2?family=Open+Sans:ital,wght@0,300..800;1,300..800&display=swap"
         rel="stylesheet">
      <link rel="stylesheet" href="css/universal.css?65.56">
      <link rel="shortcut icon" type="image/x-icon" href="<?= $favicon ?>">
      <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>

          <!-- Select2 CSS -->
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<!-- Select2 JS -->
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<!-- SweetAlert2 CSS -->
<link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet">

<!-- SweetAlert2 JS -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

      <style type="text/css">
                     .btn-logout {
            display: inline-block;
            padding: 8px 18px;
            background: #007bff;
            color: #fff;
            text-decoration: none;
            border-radius: 6px;
            font-weight: 500;
            font-size: 14px;
            transition: 0.3s;
            }
            .btn-logout:hover {
            background: #0056b3;
            }

         .inbox-header {
         text-transform: capitalize;
         margin-bottom: 15px;
         }

         .nav-tabs .nav-link {
  font-weight: bold;
  background-color: #fff;
  color: #000;
  border: 1px solid transparent;
}

.nav-tabs .nav-link.active {
  font-weight: bold;
  background-color: #0d6efd;
  color: #fff;
  border-color: #dee2e6 #dee2e6 #fff;
}


         .tab-content {
         max-height: 400px;
         overflow-y: auto;
         background: #fff;
         border-radius: 8px;
         }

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
         .form-group.flex-col {-webkit-box-orient: vertical;-webkit-box-direction: normal;-ms-flex-direction: column;flex-direction: column;}
         select#orderquery {
      width: 50%;
      padding: 8px;
      border: 1px solid #ccc;
      border-radius: 5px;
      box-sizing: border-box;
      outline: none;
      color: #525151;
      height: 45px;
      margin-top: 10px;
      margin-bottom: 20px;
      font-size: 16px;
  }
/* #orderimgg {*/
/*    max-width: 100%;*/
/*    height: auto;*/
/*}*/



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

    .passerror {
               color: red;
               font-weight: bold;
               margin-top: 8px;
               display: none;
               animation: fadeIn 0.5s ease-in-out;
            }
 
            .passerror::before {
               content: "⚠️ ";
               margin-right: 5px;
            }
 
            @keyframes fadeIn {
               from { opacity: 0; }
               to { opacity: 1; }
            }

            .order-card{
               flex-flow:Column;
               gap:4px;
            }
            .product-name {
               text-align: left;
               width: 50%;
            }
            .product-row{
               display: flex;
               justify-content: space-between;
               width: 100%;
               align-items: center;
               width:55%;
            }

      </style>
   </head>
   <body>
      <header>
         <div class="header-wrapper">
            <div class="w-48">
               <img src="<?= $logo ?>" alt="" class="top_logo" />
            </div>
            <div class="w-48 align-right">
               <a href="/logout.php" class="btn-logout logout-txt">LOGOUT</a>
            </div>
         </div>
      </header>
      <div class="tab-wrapper">
         <h2 class="tab-header-user">Hi, <span id="username"></span></h2>
         <div class="tabs">
            <div class="tab active" onclick="showSection('orders')">Orders</div>
            <div class="tab" onclick="showSection('profile')">Profile</div>
            <div class="tab" onclick="showSection('billing')">Billing</div>
            <div class="tab" onclick="showSection('quick-start')">Quick Start</div>
            <div class="tab" onclick="showSection('inbox-section')">Inbox</div>
            <?php 
               if($usersource == 'nadquiz') { 
                    if($nadSubmitted == 0) { ?>
                      <div class="tab" onclick="showSection('pending-completion')">Pending Completion</div> 
                    <?php }  ?>

               <?php } else if($usersource == 'belugaquiz') { 
                  if($belugaSubmitted == 0) {  ?>
                    <div class="tab" onclick="showSection('pending-completion')">Pending Completion</div> 
                    <?php }  ?>
               <?php }  else if($usersource == 'edquiz') { 
                  if($edSubmitted == 0) {  ?>
                    <div class="tab" onclick="showSection('pending-completion')">Pending Completion</div> 
                    <?php }  ?>
               <?php }  ?>
            
         </div>
         <div id="orders" class="section active">
            <div class="orders-tab">
              <?php if (!empty($validOrders)) { ?>
                <div id="order-list">
                    <select id="orderquery">
                        <option value="" disabled selected>Select Order</option>
                        <?php foreach ($validOrders as $validOrderId) { ?>
                            <option value="<?php echo htmlspecialchars($validOrderId); ?>">
                                <?php echo htmlspecialchars($validOrderId); ?>
                            </option>
                        <?php } ?>
                    </select>
                </div>
            <?php } ?>
               <h2>Order & Status Updates</h2>
               <p>Use this page to check the status of all your prescriptions & supplements</p>
               <div class="order-card" style="display:none;" id="orderstatus">
                    <div id="product_data">
                        <!-- <div class="product-row">
                          <div class="product-image">
                            <img src="./images/small-vial-image.jpg?v=1.6" alt="Product Image" id="orderimgg">
                         </div>
                         <div class="product-name">Tirzepatide</div>
                        </div> -->
                       
                   </div>
                  
                  
                  <div class="order-content">
                     <div class="order-header">
                        <h3 id="productorder" class="product-names" style="display:none;">
                           <span>Tirzepatide</span>
                           

                        </h3>
                        <span class="status">Processing</span>
                     </div>
                     <div class="timeline">
                        <div class="timeline-item completed">
                           <div class="status-icon">✔</div>
                           <div class="timeline-content">
                              <h4>Successful Payment</h4>
                              <p>Complete payment for your medication.</p>
                           </div>
                        </div>
                      <div class="timeline-item <?php if($nadSubmitted == 1 || $belugaSubmitted == 1|| $edSubmitted == 1) { echo "completed"; } ?>" id="qstinr">

                           <div class="status-icon">✔
                           </div>
                           <div class="timeline-content">
                              <h4>Medical Questionnaire</h4>
                              <p>This will be reviewed by our doctor in order to prescribe your medication.</p>
                              <?php if($usersource == 'nadquiz') {
                              if($nadSubmitted == 0) {  ?>
                                <a href="" class="nadbelugaLinkk">Click here to complete your Intake Questionnaire</a>
                              <?php } }else if($usersource == 'belugaquiz') {
                                if($belugaSubmitted == 0) { ?>
                              <a href="" id="belugaLink">Click here to complete your Intake Questionnaire</a>
                              <?php }  }else if($usersource == 'edquiz') {
                                if($edSubmitted == 0) { ?>
                              <a href="" class="edLinkk">Click here to complete your Intake Questionnaire</a>
                              <?php }  } ?>
                              
                           </div>
                        </div>
                        <div class="timeline-item" id="docappr">
                           <div class="status-icon pending">⚠</div>
                           <div class="timeline-content">
                              <h4>Final Doctor Approval</h4>
                              <p>Your doctor is reviewing your records. Please allow 24-48 hours.</p>
                              <!-- <a href="#">Re-Upload Images ❗ Only When Requested ❗ →</a> -->
                           </div>
                        </div>
                        <div class="timeline-item" id="presappr">
                           <div class="status-icon"></div>
                           <div class="timeline-content">
                              <h4>Prescription Approved</h4>
                              <p>Your prescription has been approved by the doctor.</p>
                           </div>
                        </div>
                        <div class="timeline-item" id="pharma">
                           <div class="status-icon not-started"></div>
                           <div class="timeline-content">
                              <h4>Pharmacy is Fulfilling the order</h4>
                              <p>This usually takes 24 business hours to complete. Except on Sundays and recognized holidays.</p>
                           </div>
                        </div>
                        <div class="timeline-item" id="medship">
                           <div class="status-icon not-started"></div>
                           <div class="timeline-content">
                              <h4>Medication has shipped</h4>
                              <p>Packages are sent 2 Day Express. Except on Sundays and recognized holidays.</p>
                           </div>
                        </div>
                        <div class="timeline-item" id="meddelivered">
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
            <h2>Your Profile</h2>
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
                  <!-- <button type="button" class="update-btn" id="pinfoupdate">Update</button> -->
               </div>
               <div class="divider divider-bold"></div>
               <div class="manage-shipping-address">
                  <h2>Shipping Address</h2>
                  <div class="form-group">
                     <div class="full100">
                        <label>Your Shipping Address:</label>
                        <div class="feetninches">
                           <input type="text" value="<?php echo $shipAddress;?>" id=usershipaddress readonly>
                        </div>
                     </div>
                  </div>
                  <!-- <button type="button" class="update-btn" id="address-update">Update Address</button> -->
               </div>
               <div class="divider divider-bold"></div>
               <div class="manage-password">
                  <h2>Update Password</h2>
                  <div class="form-group">
                     <div class="half">
                        <label>New Password</label>
                        <input type="text" value="" id="setpass">
                     </div>
                     <div class="half">
                        <label>Reenter Password</label>
                        <input type="text" value="" id="setconfirmpass">
                     </div>
                  </div>
                  <span class="passerror"></span>
                  <button type="button" class="update-btn" id="updatepass">Update Password</button>
               </div>
               <?php if($customUserFlag == true) { ?>
                  <div class="divider divider-bold"></div>
                  <h2>Update Images</h2>
                     <div class="form-group flex-col">
                           <div class="full100">
                              <?php //echo $identityVerificationImage;
                              if($prescriptionApproved == '') { ?>
                                 <label class="label mt-20px" for="prescription">Please upload a picture of the prescription or bottle of your current GLP-1/GIP medication</label>
                                 <!-- to show the uploaded prescription image -->
                                 <input type="file" class="input shadow-none focus:border-black phoneMasking" name="prescription" id="prescription" style="padding: 0;">
                              <?php }  elseif ($prescriptionApproved == 0) { ?>
                                 <?php if($represcriptionImage) { ?>
                                    <img src="<?php echo htmlspecialchars($baseURL.$represcriptionImage); ?>" alt="Identity Verification" style="max-width: 200px; margin-bottom: 10px;">
                                 <?php } else { ?>
                                    <label class="label mt-20px" for="prescription" style="color: red; font-weight: bold;">
                                   Your prescription has been rejected by our doctor. Please reupload the prescription.
                                 </label>
                                    <?php } ?>
                                 <input type="file" class="input shadow-none focus:border-black phoneMasking" name="reuploadprescription" id="reuploadprescription" style="padding: 0;">
                              <?php } else {?>
                                 <label class="label mt-20px" for="prescription" style="font-weight: bold;">
                                   Your prescription approval has been in progress.
                                 </label>
                              <?php } ?>
                        <?php if (!empty($prescriptionImage)) : ?>
                               <div>
                                   <label class="label">Uploaded Prescription:</label><br>
                                   <img src="<?php echo htmlspecialchars($baseURL.$prescriptionImage); ?>" alt="prescription" style="max-width: 200px; margin-bottom: 10px;">
                               </div>
                              <?php endif; ?>
                           </div>
                           <div class="full100">
                              <label class="label mt-20px" for="identity_verification">Identity Verification</label>
                              <p class="common-text mb-15">
                                 Upload a photo of a valid government-issued photo ID such as a driver’s license or passport which has your picture, name and date of birth clearly visible.  If applicable, upload a photo of the front and the back especially when using a military ID as your date of birth is on the back of the card.  Make sure the photo is clear and legible.
                              </p>
                              <?php if (!empty($identityVerificationImage)) : ?>
                                  <?php
                                    // Check if the value already contains a full URL (starts with http:// or https://)
                                    if (preg_match('/^https?:\/\//', $identityVerificationImage)) {
                                          $imageSrc = $identityVerificationImage;
                                    } else {
                                          $imageSrc = $baseURL . $identityVerificationImage;
                                    }
                                 ?>
                               <div>
                                   <label class="label">Uploaded Identity Verification:</label><br>
                                   <img src="<?php echo htmlspecialchars($imageSrc); ?>" alt="Identity Verification" style="max-width: 200px; margin-bottom: 10px;">
                               </div>
                              <?php endif; ?>
                           <input type="file" class="input shadow-none focus:border-black phoneMasking" name="identity_verification" id="identity_verification" style="padding: 0;" required>
                           </div>
                           <div class="full100">
                              <label class="label mt-20px" for="full_body_image">Full Body Image</label>
                              <p class="common-text mb-15">
                                 To ensure the highest quality of care during your telemedicine consultation, we kindly request your assistance in providing a full-body clothed photo of yourself (please remain clothed but avoid wearing baggy apparel).  The image should include your face to help facilitate verification of your identity. Please be assured that these images will remain private and will not be shared. The physician will use the picture solely for assessment purposes to better understand your health condition. Thank you for your cooperation and understanding in helping to provide comprehensive care remotely. (Tip: using a full length mirror can help you capture this image)
                              </p>
                              <?php if (!empty($fullBodyImage)) : ?>
                               <div>
                                   <label class="label">Uploaded Full Body Image:</label><br>
                                   <img src="<?php echo htmlspecialchars($baseURL.$fullBodyImage); ?>" alt="full_body_image" style="max-width: 200px; margin-bottom: 10px;">
                               </div>
                              <?php endif; ?>
                              <input type="file" class="input shadow-none focus:border-black phoneMasking" name="full_body_image" id="full_body_image" style="padding: 0;" required="">
                           </div>
                     <button type="button" class="update-btn" id="updateimage">Update</button>
                  </div>
               <?php } ?>

             <?php if (!empty($validOrders)) { ?>
                     <div id="order-list" style="text-align:center; margin: 20px 0;">
                        <!-- <label for="orderquery" style="display:block; margin-bottom: 8px; font-weight: bold; font-size: 16px;">
                           Select an Order
                        </label> -->
                        <select id="orderquery2" style="width: 50%; max-width: 400px;">
                           <option value="" disabled selected>Select Order</option>
                           <?php foreach ($validOrders as $validOrderId) { ?>
                           <option value="<?php echo htmlspecialchars($validOrderId); ?>">
                              <?php echo htmlspecialchars($validOrderId); ?>
                           </option>
                           <?php } ?>
                        </select>
                     </div>
                     <?php } ?>


               <div>
                  <h2 id="preshst">Prescription History</h2>
                  <div id="medsTableContainer" class="table-responsive"></div>
               </div>
            </form>
         </div>
         <!-- profile tab ends here -->
         <div id="billing" class="section">
            <div class="divider"></div>
            <div class="billing-container-main-wrapper">
               <div class="billing-container" style="flex-flow: column;">
                  <h3 style="margin:0;margin-bottom: 10px;">Current Therapies</h3>
                  <div class="current-therapies current-therapies-wrapper">
                  </div>
                  <button class="update-card-btn" style="margin-bottom:15px;">Update Credit Card</button>
               </div>
               <div class="past-payments">
                  <div class="past-payments-inner-wrapper">
                     <h3>All Payments</h3>
                     <!-- <p>$99.97 - success - 2025-01-28 <a href="#" class="download-receipt" data-customerid="">Download Receipt</a></p> -->
                     <p><a href="javascript:void(0)" class="download-receipt" data-customerid="">Download Receipt</a></p>
                  </div>
               </div>
            </div>
         </div>
         <div id="quick-start" class="section">
            <div class="quick-start-container">
               <h1>Getting Started Guide</h1>
               <p class="subheading">The Science behind our Meds</p>
               <div class="quick-start-cards">
                  <a href="#" class="quick-start-card">
                     <p class="card-title">The Science Behind GLP Compounds →</p>
                  </a>
                  <a href="#" class="quick-start-card">
                     <p class="card-title">Step 1: How to Reconstitute the Medication →</p>
                  </a>
                  <a href="#" class="quick-start-card">
                     <p class="card-title">Step 2: How to Inject The Medication →</p>
                  </a>
               </div>
            </div>
         </div>
         <div id="inbox-section" class="section">
            <div class="quick-start-container p0">
               <div class="member-inforamtion-inbox-wrapper">

                    <div class="member-inforamtion-inbox-left">
                  <h2 class="inbox-header">Secure Message Portal</h2>

                  <!-- Compose Button (Right-Aligned) -->
               <div class="d-flex justify-content-end mb-3">
                  <button class="compose-msg-btn btn btn-primary btn-sm">
                     Compose Message
                  </button>
                   <!-- <p class="right-txt">Responses from your doctor will show up in your secure member’s portal.</p>
                     <p class="right-txt">Responses from Customer Care will go to your email address on file.</p> -->
               </div>

               <ul class="nav nav-tabs" id="chatTabs" role="tablist">
               <li class="nav-item" role="presentation">
                  <button class="nav-link active" id="support-tab" data-bs-toggle="tab" data-bs-target="#supportChat" type="button" role="tab">Customer Service</button>
               </li>
               <li class="nav-item" role="presentation">
                  <button class="nav-link" id="doctor-tab" data-bs-toggle="tab" data-bs-target="#doctorChat" type="button" role="tab">Medical</button>
               </li>
            </ul>

            <div class="tab-content border p-3" id="chatTabsContent">
               <div class="tab-pane fade show active" id="supportChat" role="tabpanel">
                  <table class="table table-bordered">
                     <tbody id="supportChatBody"></tbody>
                  </table>
               </div>
               <div class="tab-pane fade" id="doctorChat" role="tabpanel">
                  <table class="table table-bordered">
                     <tbody id="doctorChatBody"></tbody>
                  </table>
               </div>
            </div>


               </div>
                  
               </div>
            </div>
         </div>
         <?php 
         if($usersource == 'nadquiz') { 
            if($nadSubmitted == 0) { ?>
            <div id="pending-completion" class="section">  
                        <h4>Medical Questionnaire</h4>
                        <p>This will be reviewed by our doctor in order to prescribe your medication.</p>
                        <a href="" class="nadbelugaLinkk">Click here to complete your Intake Questionnaire</a>
                    </div> 
        <?php } ?>

         <?php } else if($usersource == 'belugaquiz') {
              if($belugaSubmitted == 0) { ?>
                    <div id="pending-completion" class="section">  
                        <h4>Medical Questionnaire</h4>
                        <p>This will be reviewed by our doctor in order to prescribe your medication.</p>
                        <a href="" id="belugaLinkk">Click here to complete your Intake Questionnaire</a>
                    </div> 
         <?php } } else if($usersource == 'edquiz') {
              if($edSubmitted == 0) { ?>
                    <div id="pending-completion" class="section">  
                        <h4>Medical Questionnaire</h4>
                        <p>This will be reviewed by our doctor in order to prescribe your medication.</p>
                        <a href="" class="edLinkk">Click here to complete your Intake Questionnaire</a>
                    </div> 
         <?php } }?>
      </div>
      <div style="margin-top: 40px;"></div> <!-- Adds vertical space -->
          <?php
include('footer.php');
?>
      <div class="compose-msg-modal" style="display: none;">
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
                     <option value="customer_service">Customer Service</option>
                     <?php echo $userType;
                        if($userType == 'customuser') { echo "custom";?>
                        <?php foreach ($allDocs as $allDoc) { print_r($allDoc); ?>
                        <!--<option value="doctor" id="<?php //echo $allDoc['id'];?>" selected><?php //echo $allDoc['name'];?></option> -->
                        <option value="doctor" id="<?php echo $allDoc['id'];?>" selected>Medical</option>
                        <?php  }?>
                     <?php } ?>
                  </select>
               </div>
               <textarea rows="5" class="compose-message-modal__textarea messageBox required" placeholder="Write your message here…" name="comment[comment]" id="comment_comment"></textarea>
               <div class="compose-message-modal__footer">
                  <p class="hint">
                     <!-- Responses from your doctor will show up in your secure member’s portal. -->
                  </p>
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
      <!-- update card popup -->
        <div class="update-credit-card-popup">
          <div class="credit-card-popup-wrapper">
              <span class="close-btn-popup">X</span>
              <p class="update-txt">Update Card Details</p>
              <div class="cc-form">
                  <input type="tel" class="cc-number-field" placeholder="Card Number" id="ccnum" maxlength="16" data-error-message="Please enter a valid credit card number!" onkeyup="javascript: this.value = this.value.replace(/[^0-9]/g,'');" />
                  <span class="carderror" style="display:none; color: red;"></span>
              </div>
              <div class="cc-form cc-form-flex">
                    <select class="cc-month-field" data-error-message="Please select a valid expiry month!" id="cardmnth">
                      <option value="">Select Month</option>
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
                    <?php
                       $currentYear = date("Y");
                       $endYear = $currentYear + 19;
                    ?>
                    <select name="expyear" class="cc-year-field" data-error-message="Please select a valid expiry year!" id="cardyear">
                        <option value="">Select Year</option>
                        <?php for ($year = $currentYear; $year <= $endYear; $year++): ?>
                            <option value="<?= substr($year, -2); ?>"><?= $year; ?></option>
                        <?php endfor; ?>
                    </select>
              </div>
              <div class="cc-form cc-form-flex">
                 <span class="mntherror" style="display:none; color: red; "></span>
                 <span class="yearerror" style="display:none; color: red;"></span>
                  <input type="text" class="cc-month-field" placeholder="CVV" style="display:none;" />
              </div>
              <div class="cc-form">
                  <button type="button" class="update-now-btn" id="updatecard" data-clientid="" data-paySourceId="">Update Now</button>
              </div>
          </div>
        </div>
      <!-- update card popup ends-->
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
      <script>
      var userType = "<?php echo $resuser['userType']; ?>";
         function showSection(sectionId) {
            console.log("✅ showsection was called");
            let orderID = <?php echo isset($orderID) ? json_encode($orderID) : 'null'; ?>;
             //console.log("orderID from PHP: ", orderID);
             //console.log(typeof fetchLastOrderIdDetails);
               if (sectionId === 'billing' && orderID) {
                 fetchLastOrderIdDetails(orderID);
               }
               if (sectionId === 'inbox-section') {
                 fetchChats();
               }
             const sections = document.querySelectorAll('.section');
             const tabs = document.querySelectorAll('.tab');
             sections.forEach(section => section.classList.remove('active'));
             tabs.forEach(tab => tab.classList.remove('active'));
             document.getElementById(sectionId).classList.add('active');
             document.querySelector(`.tab[onclick="showSection('${sectionId}')"]`).classList.add('active');
         }
      </script>
      <script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.29.3/moment.min.js"></script>
      <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.mask/1.14.16/jquery.mask.js"
         integrity="sha256-yE5LLp5HSQ/z+hJeCqkz9hdjNkk1jaiGG0tDCraumnA="
         crossorigin="anonymous"></script>
      <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
      <script type="text/javascript">
         let sexx,weightt;
         let params = {
            firstName: '<?php echo $_SESSION['currentUserData']['firstName'];?>',
            lastName: '<?php echo $_SESSION['currentUserData']['lastName'];?>',
            email: '<?php echo $_SESSION['currentUserData']['email'];?>',
            phone: '<?php echo $_SESSION['currentUserData']['phone'];?>',
            dob: '<?php echo $_SESSION['currentUserData']['dob'];?>',
            shippingAddress1: '<?php echo $shipadress;?>',
            shippingCity: '<?php echo $shipcity;?>',
            shippingState: '<?php echo $shipstte;?>',
            shippingZip: '<?php echo $shipzip;?>',
            quizDt: <?php echo $questionaireJson; ?>,
            //productName: product_name,
         };
         

         console.log("params",params);  
         

         //let encodedParams = btoa(JSON.stringify(params));
         let encodedParams = btoa(unescape(encodeURIComponent(JSON.stringify(params))));
         console.log("Encoded Params:", encodedParams);

         var emaill = '<?php echo $_SESSION['currentUserData']['email'];?>';

           <?php 
         if(($usersource == 'edquiz') && ($offersource == 'sdalpha')) { 
            if($edSubmitted == 0) { ?>
                document.querySelectorAll('a.edLinkk').forEach(function(link) {
                    link.href = `https://inv-health.com/sdalpha/questionnaire.php?email=${emaill}`;
                    //link.href = `restore_session.php?email=${emaill}`;
                });


            <?php } ?>

         <?php 
         } else  if(($usersource == 'edquiz') && ($offersource == 'sdgen')) { 
              if($edSubmitted == 0) { ?>
                document.querySelectorAll('a.edLinkk').forEach(function(link) {
                    link.href = `https://inv-health.com/sd/gen/questionnaire.php?email=${emaill}`;
                    //link.href = `restore_session.php?email=${emaill}`;
                });


            <?php } ?>
          <?php 
         } else if($usersource == 'nadquiz') { 
            if($nadSubmitted == 0) { ?>
                document.querySelectorAll('a.nadbelugaLinkk').forEach(function(link) {
                    link.href = `https://inv-health.com/nad/v2-new/health-history.php?email=${emaill}`;
                    //link.href = `restore_session.php?email=${emaill}`;
                });


            <?php } ?>
         <?php } else { 
         if($belugaSubmitted == 0) { 
             if($userLang == 'ES') { ?>
                document.querySelector('a#belugaLink').href = `/spanish/questionaire_beluga.php?data=${encodedParams}`;
                document.querySelector('a#belugaLinkk').href = `/spanish/questionaire_beluga.php?data=${encodedParams}`;
             <?php  } else { ?>
                document.querySelector('a#belugaLink').href = `/questionaire_beluga.php?data=${encodedParams}`;
                document.querySelector('a#belugaLinkk').href = `/questionaire_beluga.php?data=${encodedParams}`;
             <?php    } ?>
         <?php } } ?>

            document.getElementById("gender").addEventListener("change", function(event) {
                event.preventDefault();
                this.value = this.getAttribute("data-original");
            });
            document.addEventListener("DOMContentLoaded", function() {
                let select = document.getElementById("gender");
                select.setAttribute("data-original", select.value);
            });
          //$('.update-card-btn').click(function(){
         $(document).on("click", ".update-card-btn", function (e) {
            $('.update-credit-card-popup').css('display','flex');
         });
         //popup close..
         $(document).on("click", ".close-btn-popup", function (e) {
            $('.update-credit-card-popup').css('display','none');
            // 🧹 Reset validation errors
         $(".carderror, .mntherror, .yearerror").text("").hide();
         });
         //.....updatecard..
         $("#ccnum").on("input", function() {
              $(".carderror").hide();
         });
         //......
         $("#cardmnth").on("change", function() {
              //console.log($(this).val());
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
         $(document).on("click", "#updatecard", function (e) {
            let cardArray = [];
            //.....Card number.......
            let errorMessage = $("#ccnum").data("error-message");
            let inputValue = $("#ccnum").val();
            let errorSpan = $(".carderror");
               if (inputValue.trim() === "") {
                   errorSpan.text(errorMessage).show();
                   cardArray.push("blank credit card");
               } else {
                   errorSpan.hide();
                   let index = cardArray.indexOf("blank credit card");
                   if (index !== -1) {
                         cardArray.splice(index, 1);
                   }
               }
            //......Card Month.....
            let mntherrorMessage = $("#cardmnth").data("error-message");
            let mnthselectedValue = $("#cardmnth").val();
            let mntherrorSpan = $(".mntherror");
            if (mnthselectedValue.trim() === "") {
               mntherrorSpan.text(mntherrorMessage).show();
               cardArray.push("blank credit card month");
            } else {
               mntherrorSpan.hide();
               let index = cardArray.indexOf("blank credit card month");
                   if (index !== -1) {
                         cardArray.splice(index, 1);
                   }
            }
            //...card Year.......
            let yearerrorMessage = $("#cardyear").data("error-message");
            let yearselectedValue = $("#cardyear").val();
            let yearerrorSpan = $(".yearerror");
            if (yearselectedValue.trim() === "") {
               yearerrorSpan.text(yearerrorMessage).show();
               cardArray.push("blank credit card year");
            } else {
               yearerrorSpan.hide();
               let index = cardArray.indexOf("blank credit card year");
                   if (index !== -1) {
                         cardArray.splice(index, 1);
                   }
            }
            //console.log(cardArray);
            if (cardArray.length == 0) {
                let clientID = $(this).data("clientid");
                let paySourceId = $(this).data("paysourceid");
                $.ajax({
                         url: "ajax.php",
                         method: "POST",
                         data: {
                             action: 32,
                             requestFor: 'customerCCupdate',
                             clientID: clientID,
                             cardinputValue:inputValue,
                             mnthselectedValue:mnthselectedValue,
                             yearselectedValue:yearselectedValue,
                             paySourceId:paySourceId
                         },
                         success: function(res) {
                           let response = JSON.parse(res);
                           if (response.result === "SUCCESS") {
                                    myFunction("Card updated successfully");
                                     $('.update-credit-card-popup').css('display','none');
                                 } else {
                                     console.error("Error:", response.message);
                                 }
                         },
                         error: function(xhr, status, error) {
                             console.error("AJAX Error:", status, error);
                         }
                  });
            }
         });
         //... Update image...
         var loggedinUserEmail = "<?php echo $email; ?>";
         
          const prescriptionApproved = "<?php echo $prescriptionApproved; ?>";
         $('#updateimage').on('click', function () {
    const identityFile = $('#identity_verification')[0]?.files[0];
    const fullBodyFile = $('#full_body_image')[0]?.files[0];
    const prescription = $('#prescription')[0]?.files[0];
    const reuploadprescription = $('#reuploadprescription')[0]?.files[0];

    const missingFields = [];

    if (!identityFile) missingFields.push('Identity Verification');
    if (!fullBodyFile) missingFields.push('Full Body Image');
   //  if (!prescription) missingFields.push('Prescription');
   //  if (!reuploadprescription) missingFields.push('Reupload Prescription');
    // ✅ Case 1: First-time upload (no approval yet)
    if (prescriptionApproved === '' && !prescription) {
        missingFields.push('Prescription');
    }

     // ✅ Case 2: Rejected prescription, ask for reupload only
    if (prescriptionApproved === '0' && !reuploadprescription) {
        missingFields.push('Reupload Prescription');
    }
     // ✅ Case 3: Approved (do not ask for any prescription uploads)
    if (prescriptionApproved === '1') {
        // No validation needed
    }

    if (missingFields.length > 0) {
        Swal.fire({
            icon: 'warning',
            title: 'Missing Required Fields',
            html: 'Please upload the following:<br><b>' + missingFields.join('</b><br><b>') + '</b>',
            confirmButtonText: 'OK'
        });
        return;
    }

    // ✅ All fields present, proceed with upload
    const formData = new FormData();
    formData.append('identity_verification', identityFile);
    formData.append('full_body_image', fullBodyFile);
    formData.append('prescription', prescription);
    formData.append('reuploadprescription', reuploadprescription);
    formData.append('email', loggedinUserEmail);

    $.ajax({
        url: 'upload_custom_user_imageid.php',
        type: 'POST',
        data: formData,
        contentType: false,
        processData: false,
        success: function (response) {
            Swal.fire({
                icon: 'success',
                title: 'Upload Successful',
                text: response
            });
            $('#identity_verification').val('');
            $('#full_body_image').val('');
            $('#prescription').val('');
            $('#reuploadprescription').val('');
        },
        error: function () {
            Swal.fire({
                icon: 'error',
                title: 'Upload Failed',
                text: 'There was an issue uploading the files.'
            });
        }
    });
});

         $(".loaderContainer").show();
         var ignoreProducts = ['3213','3214'];
         function fetchLastOrderIdDetails(orderID){
            //console.log("in fetch function");
            $.ajax({
                       url : "ajax.php",
                       method : "POST",
                       data : {
                         action : 8,
                         orderId : orderID
                       },
                        beforeSend: function () {
                             //console.log("Request is about to be sent...");
                             document.querySelector('.loading-popup').style.display = 'flex';
                        },
                       success : function(response){
                           //$(".loading-popup").hide();
                        document.querySelector('.loading-popup').style.display = 'none';
                           let html = ``;
                           let total = 0.00;
                           html += ``;
                           let res = JSON.parse(response);
                           //console.log("order ress: ",res);
                           if (res && Object.keys(res).length > 0) {
                                    Object.keys(res).forEach(orderKey => {
                                          let result = res[orderKey].result;
                                          let orderMessage = res[orderKey].message;
                                          if (result === "ERROR") {
                                              //html = "<p>No order details found.</p>";
                                          } else {
                                                   let trackingNumber, company, status;
                                                   let orderData = res[orderKey].message.data[0];
                                                   

                                                   let imageURL = res[orderKey].imageUrl || './images/default-image.jpg';
                                                    let imageUrlUpsell = res[orderKey].imageUrlUpsell || './images/default-image.jpg';

                                                   console.log("imageUrlUpsell: ",imageUrlUpsell);
                                                   let orderstatus = orderData.orderStatus;
                                                   if (orderstatus != 'CANCELLED') {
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

                                                             // 🚫 Skip membership products
                                                            const productName = (item.name || "").trim().toLowerCase();
                                                            const excludedTerms = ["membership", "mwl"];
                                                           if (excludedTerms.some(term => productName.includes(term))) {
                                                                  return;
                                                               }
                                                            // Choose image based on index
                                                            const imgSrc = index === 0 ? imageURL : imageUrlUpsell;

                                                            html += `
                                                                <div class="current-therapies">
                                                                    <div class="therapy-card">
                                                                        <img src="${imgSrc}" alt="Semaglutide" class="therapy-image">
                                                                        <div class="therapy-details">
                                                                            <strong>${item.name}</strong><br>
                                                                            ${item.nextBillDate ? `<small>Next Payment: ${item.nextBillDate}</small><br>` : ""}
                                                                            ${trackingNumber ? `<small>Tracking Number: ${trackingNumber}</small><br>` : ""}
                                                                            ${company ? `<small>Carrier: ${company}</small><br>` : ""}
                                                                            ${status ? `<small>Status: ${status}</small><br>` : ""}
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
                                                                            `<span class="subscription-cancelled">Subscription Cancelled</span>`
                                                                        }
                                                                    </div>
                                                                </div>
                                                            `;

                                                            index++; // increment the counter
                                                        });

                                                   }
                                          }
                                    });
                                    $(".current-therapies").html(html);
                           } else {
                               //console.log("Response is blank.");
                           }
                       }
                  })
         }
         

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



         function formatDateTime(dateTimeStr) {
                   const dateObj = new Date(dateTimeStr);
                   const day = String(dateObj.getDate()).padStart(2, '0');
                   const month = String(dateObj.getMonth() + 1).padStart(2, '0');
                   const year = dateObj.getFullYear();
                   let hours = dateObj.getHours();
                   const minutes = String(dateObj.getMinutes()).padStart(2, '0');
                   const ampm = hours >= 12 ? 'PM' : 'AM';
                   hours = (hours % 12) || 12; // Convert 0 to 12 for 12-hour format
                  // return `${day}-${month}-${year} ${hours}.${minutes} ${ampm}`;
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
                  // return `${day}-${month}-${year} ${hours}.${minutes} ${ampm}`;
                    return `${month}-${day}-${year} ${hours}:${minutes} ${ampm}`;
               }
         function prescribedMedsCustom(prescription_mode_val, medicationSelect_val, strengthSelect_val, quantity_mode_val, usermedinstruction_val, statusshow, color, created_at) {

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
                       <td>${formatted90}</td>

                   </tr>`;
                   return row;
               }
        function fetchAllPrescrition(puserId, orderId) {
   $.ajax({
      url: "customerajax.php",
      method: "POST",
      data: {
         action: 47,
         paitentId: puserId,
         order_id: orderId
      },
      success: function (response) {
         try {
            var appRespon = JSON.parse(response);

            // Check if there's at least one prescription
            if (Array.isArray(appRespon) && appRespon.length > 0) {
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

               // Build table
               var table = $('<table border="1" cellpadding="5" cellspacing="0"></table>');
               var thead = $('<thead><tr><th>PHARMACY</th><th>MEDICATION</th><th>STRENGTH</th><th>QUANTITY</th><th>INSTRUCTIONS</th><th>STATUS</th><th>PRESCRIPTION DATE</th><th>NEXT REVIEW DATE</th></tr></thead>');
               var tbody = $('<tbody></tbody>').html(allRows);
               table.append(thead).append(tbody);

               $('#medsTableContainer').html(table);

               // ✅ Show only if there's data
               $('#medsTableContainer').slideDown();
               $('#preshst').fadeIn();

            } else {
               // ❌ No data – hide containers
               $('#medsTableContainer').slideUp().empty();
               $('#preshst').fadeOut();
            }

         } catch (e) {
            console.error("Invalid JSON:", e);
            $('#medsTableContainer').slideUp().empty();
            $('#preshst').fadeOut();
         }
      },
      error: function (xhr, status, error) {
         console.error("AJAX Error:", status, error);
         $('#medsTableContainer').slideUp().empty();
         $('#preshst').fadeOut();
      }
   });
}

         $(document).ready(function(){

             $('#orderquery2').select2({
            placeholder: "Select an Order",
            allowClear: true,
            width: 'resolve' // uses the select's width
         });

          $('#orderquery').select2({
            placeholder: "Select an Order",
            allowClear: true,
            width: 'resolve' // uses the select's width
         });


               // Initially hide prescription sections
               $("#medsTableContainer").hide();
               $("#preshst").hide();

 // Show them when an order is selected
               $("#orderquery2").on("change", function() {
                  let selectedOrderId = $(this).val();

                  if (selectedOrderId) {
                     $("#medsTableContainer").slideDown();
                     $('#preshst').fadeIn(); // or .show() for instant reveal

                     // Call fetchAllPrescrition with userId and selected orderId
                     fetchAllPrescrition('<?php echo $userID; ?>', selectedOrderId);
                  } else {
                     $("#medsTableContainer").slideUp();
                     $('#preshst').fadeOut();
                  }
               });



           // fetchAllPrescrition('<?php echo $userID; ?>');
            //......Selct box order change ajax 44....
            $('#orderquery').on('change', function() {
                 var chooseorderId = $(this).val();
                 let chssedemail = '<?php echo $email; ?>';
                 if(chooseorderId) {
                      $.ajax({
                        url: 'ajax.php',
                        method: 'POST',
                        data : {
                           action : 42,
                           chooseorderId : chooseorderId,
                           chssedemail:chssedemail
                        },
                        beforeSend: function () {
                           document.querySelector('.loading-popup').style.display = 'flex';
                         },
                      success: function(response) {
                        document.querySelector('.loading-popup').style.display = 'none';
                        $("#orderstatus").show();
                        let responsestt = JSON.parse(response);
                        console.log(responsestt);
                         //console.log(responsestt.orderStatus);
                         console.log(typeof responsestt.itemNames);
                         console.log(responsestt.itemNames);

                         
                        if (responsestt.itemNames && Array.isArray(responsestt.itemNames)) {
                            // ✅ Clear old items before adding new ones
                              $('#product_data').empty();
                            responsestt.itemNames.forEach(function(item) {
                                const name = item.itemName || "";
                                // ❌ Skip items that include "membership" (case-insensitive)
                                    if (name.toLowerCase().includes("membership")) {
                                          return;
                                    }
                                const imgSrc = item.imageUrl || "./images/default-image.jpg?v=1.6";

                                const imageDiv = imgSrc
                                    ? `<div class="product-image">
                                            <img src="${imgSrc}" alt="Product Image" class="orderimgg">
                                       </div>`
                                    : "";

                                const html = `
                                    <div class="product-row">
                                        ${imageDiv}
                                        <div class="product-name">${name}</div>
                                    </div>
                                `;

                                $('#product_data').append(html);
                            });
                        }




                         var imgURL = responsestt.imageUrl;
                         var productName = responsestt.itemName;
                         var approvestat = responsestt.statusLabel;
                          var csApproved = responsestt.csApproved;


                       // Fulfillment-related fields
                        const fulfillmentStatus = responsestt.fulfillmentStatus?.toUpperCase() || '';
                        const trackingNumber = responsestt.trackingNumber || 'N/A';
                        const carrier = responsestt.shippingCarrier || 'Unknown Carrier';
                        const shippedDateRaw = responsestt.shippedDate;
                        const shippedDate = shippedDateRaw ? new Date(shippedDateRaw).toLocaleDateString('en-US', {
                        year: 'numeric', month: 'short', day: 'numeric'
                        }) : 'Not yet shipped';

                        // Timeline element references
                        const $shipIcon = $('#medship .status-icon');
                        const $deliverIcon = $('#meddelivered .status-icon');

                        // Reset icons and content
                        $shipIcon.removeClass('not-started pending completed').addClass('not-started').html('');
                        $deliverIcon.removeClass('not-started pending completed').addClass('not-started').html('');

                        // Default content
                        $('#medship h4').text('Medication has shipped');
                        $('#medship p').text('Packages are sent 2 Day Express. Except on Sundays and recognized holidays.');

                        $('#meddelivered h4').text('Medication Delivered');
                        $('#meddelivered p').text('Your medication was successfully delivered to your home.');

                        // Update UI based on fulfillment status
                        if (fulfillmentStatus === 'SHIPPED' || fulfillmentStatus === 'DELIVERED') {
                        $shipIcon.removeClass('not-started').addClass('completed').html('✔');
                        $('#medship h4').text(`Shipped via ${carrier}`);
                        $('#medship p').html(`Tracking #: ${trackingNumber}<br>Shipped on: ${shippedDate}`);
                        }

                        if (fulfillmentStatus === 'DELIVERED') {
                        $deliverIcon.removeClass('not-started').addClass('completed').html('✔');
                        $('#meddelivered h4').text(`Delivered`);
                        $('#meddelivered p').html(`Tracking #: ${trackingNumber}<br>Your medication was delivered successfully.`);
                        } else if (fulfillmentStatus === 'SHIPPED') {
                        $deliverIcon.removeClass('not-started').addClass('pending').html('⚠');
                        $('#meddelivered h4').text('Out for Delivery');
                        $('#meddelivered p').text('Your medication is on the way. Please check your tracking number.');
                        } else {
                        // No shipping yet
                        $shipIcon.addClass('pending').html('⚠');
                        $('#medship h4').text('Awaiting Shipment');
                        $('#medship p').text('Packages are sent 2 Day Express. Except on Sundays and recognized holidays.');
                        }


 
                     // Clear any existing status-related classes
                   // Clear existing classes
                  $('#presappr')
                     .removeClass('approved rejected completed')  // remove all possible status classes
                    // .addClass(approvestat.toLowerCase());        // add 'approved' or 'rejected'
 
                  // Update content and conditionally add 'completed'
                  if (approvestat === 'Approved') {
                    if (approvestat === 'Approved') {
                     $('#presappr h4').text('Prescription Approved');
                     $('#presappr p').text('Your prescription has been approved by the doctor.');
                     $('#presappr').addClass('completed');
                     $('#presappr .status-icon').addClass('completed').html('✔');
                  }
 
                     
                  } else if (approvestat === 'Rejected') {
                     $('#presappr h4').text('Prescription Rejected');
                     $('#presappr p').text('Your prescription was rejected. Please contact support or your doctor.');
                  } else {
                     $('#presappr h4').text('Prescription Status');
                     $('#presappr p').text('Your prescription is under review.');
                  }
 

                  $('#docappr')
                  .removeClass('approved rejected completed');  // remove all possible status classes

                  if (approvestat === 'Approved') {
                  $('#docappr h4').text('Final Doctor Approval');
                  $('#docappr p').text('Your doctor is reviewing your records. Please allow 24-48 hours.');
                  $('#docappr').addClass('completed');
                  $('#docappr .status-icon').addClass('completed').html('✔');
                  
                  } else if (approvestat === 'Rejected') {
                  $('#docappr h4').text('Doctor Rejected');
                  $('#docappr p').text('Your records were not approved. Please contact support or re-upload if requested.');
                  $('#docappr .status-icon').addClass('rejected').html('✖');

                  } else {
                  $('#docappr h4').text('Final Doctor Approval');
                  $('#docappr p').text('Your doctor is reviewing your records. Please allow 24-48 hours.');
                  $('#docappr .status-icon').removeClass('completed rejected').addClass('pending').html('⚠');
                  }



 
                                    // ✅ Update CS Approval Indicator on Pharma Timeline
                     if (csApproved === 1) {
                        $('#pharma')
                        .removeClass('not-started pending') // remove old classes if present
                        .addClass('completed');
                         $('#pharma .status-icon')
                        .removeClass('not-started pending') // remove gray styles
                        .addClass('completed')
                        .html('✔'); // insert checkmark
                     } else {
                        $('#pharma .status-icon')
                              .removeClass('completed')
                              .addClass('pending')
                              .html('⚠'); // optional warning or placeholder
                     }
 
 
                    // Use a default/fallback image if imgURL is null, empty, or blank
                    if (!imgURL || imgURL.trim() === "") {
                        imgURL = "images/default-image.jpg"; // replace with your fallback image path
                        //console.log (imgURL);
                        $("#orderimgg").attr('alt', 'Product image missing');
                    } else {
                        $("#orderimgg").attr('alt', productName || 'Medication');
                    }
                         if(responsestt.orderStatus == 'COMPLETE') {
                           $(".processing").addClass('completed');
                         }
                         //...responsestt.isCompleted...
                         let isCompleted = responsestt.isCompleted;
                           //$('#qstinr').removeClass('completed').toggleClass('completed', isCompleted);
                          // Update status-icon class and symbol
                          //$('#qstinr .status-icon').removeClass('completed pending')..addClass(isCompleted ? 'completed' : 'pending').text(isCompleted ? '✔' : '⚠');
 
 
                          $("#orderimgg").attr('src',imgURL);
                           //$("#productorder").text(productName);
                      },
                      error: function() {
                        $('#orderData').html('<p>Error fetching order data.</p>');
                      }
                    });
                 }
            });
             //...Order tab details..........
            
            //...On page load get the customer ID for update CC information...
            let customeremail = '<?php echo $email; ?>';
            $.ajax({
                         url: "ajax.php",
                         method: "POST",
                         data: {
                             action: 31,
                             requestFor: 'customerinformation',
                             customeremail: customeremail
                         },
                         success: function(res) {
                           let response = JSON.parse(res);
                           //console.log(response);
                           var customerIDD = response.message.data[0].customerId;
                           var paySourceId = response.message.data[0].paySources[0].paySourceId;
                           document.getElementById("updatecard").setAttribute("data-clientid", customerIDD);
                           document.getElementById("updatecard").setAttribute("data-paySourceId", paySourceId);
                           //......download receipt........
                            document.querySelector('.download-receipt').setAttribute("data-customerid", customerIDD);
                           //console.log(customerIDD);
                         },
                         error: function(xhr, status, error) {
                             console.error("AJAX Error:", status, error);
                         }
                  });
            //...Past Payments.....
            $(document).on("click", ".download-receipt", function (e) {
                      let customerid = $(this).data("customerid");
                      $.ajax({
                               url: "ajax.php",
                               method: "POST",
                               data: {
                                   action: 33,
                                   requestFor: 'pastpayments',
                                   customerid: customerid,
                                   customeremail: customeremail
                               },
                               beforeSend: function () {
                                   document.querySelector('.loading-popup').style.display = 'flex';
                               },
                               success: function(res) {
                                 // Include jsPDF library (via CDN or npm)
                                 //console.log(res);
                                 document.querySelector('.loading-popup').style.display = 'none';
                                 const { jsPDF } = window.jspdf;
                                 try {
                                           let response = JSON.parse(res);
                                           //console.log(response);
                                           let transactions = [];
                                           // Ensure response has the correct structure
                                           if (response && Array.isArray(response)) {
                                                       response.forEach(entry => {
                                                           if (entry?.message?.data && Array.isArray(entry.message.data)) {
                                                               entry.message.data.forEach(transaction => {
                                                                   let transactionDetails = {
                                                                       orderId: transaction.orderId ?? "N/A",
                                                                       totalAmount: transaction.totalAmount ?? "0.00",
                                                                       dateCreated: transaction.dateCreated ?? "N/A",
                                                                       firstName: transaction.firstName ?? "N/A",
                                                                       lastName: transaction.lastName ?? "N/A",
                                                                       address1: transaction.address1 ?? "N/A",
                                                                       city: transaction.city ?? "N/A",
                                                                       state: transaction.state ?? "N/A",
                                                                       country: transaction.country ?? "N/A",
                                                                       postalCode: transaction.postalCode ?? "N/A",
                                                                       items: []
                                                                   };
                                                                   // Extract transaction items
                                                                   if (transaction.items && Array.isArray(transaction.items)) {
                                                                       transaction.items.forEach(item => {
                                                                           transactionDetails.items.push({
                                                                               productId: item.productId ?? "N/A",
                                                                               productName: item.product ?? "Unknown Product",
                                                                               price: item.price ?? "0.00",
                                                                               shipping: item.shipping ?? "0.00"
                                                                           });
                                                                       });
                                                                   }
                                                                   transactions.push(transactionDetails);
                                                               });
                                                           }
                                                       });
                                                       // Generate PDF
                                                       const doc = new jsPDF();
                                                       doc.setFontSize(14);
                                                       doc.text("Transaction Report", 10, 10);
                                                       let y = 20;
                                                       transactions.forEach((txn, index) => {
                                                           if (y > 270) {
                                                               doc.addPage();
                                                               y = 20; // Reset position on new page
                                                           }
                                                           const fullName = `${txn.firstName} ${txn.lastName}`;
                                                           const addressParts = [
                                                               txn.address1,
                                                               txn.city,
                                                               txn.state,
                                                               txn.country,
                                                               txn.postalCode
                                                           ].filter(part => part !== "N/A").join(", ");
                                                           doc.setFontSize(12);
                                                           doc.text(`Full Name: ${fullName}`, 10, y);
                                                           doc.text(`Order ID: ${txn.orderId}`, 10, y + 6);
                                                           const wrappedAddress = doc.splitTextToSize(`Address: ${addressParts}`, 180);
                                                           doc.text(wrappedAddress, 10, y + 12);
                                                           // Adjust y position based on the address height
                                                           let addressHeight = (wrappedAddress.length - 1) * 6;
                                                           let newY = y + 18 + addressHeight;
                                                           doc.text(`Total Amount: $${txn.totalAmount}`, 10, newY);
                                                           doc.text(`Date Created: ${txn.dateCreated}`, 10, newY + 6);
                                                           y = newY + 12;
                                                           if (txn.items.length > 0) {
                                                               txn.items.forEach(item => {
                                                                   doc.text(`- Product ID: ${item.productId}, Product: ${item.productName}, Price: $${item.price}, Shipping: $${item.shipping}`, 15, y);
                                                                   y += 6;
                                                               });
                                                           } else {
                                                               doc.text("- No items found", 15, y);
                                                               y += 6;
                                                           }
                                                           y += 12; // Extra spacing for readability
                                                       });
                                                       // Download the PDF file
                                                       doc.save("Transaction_Report.pdf");
                                           } else {
                                               console.error("Invalid response format or missing 'data' array.");
                                           }
                                 } catch (error) {
                                     console.error("Error parsing JSON:", error);
                                 }
                               },
                               error: function(xhr, status, error) {
                                   console.error("AJAX Error:", status, error);
                               }
                        });
            });
            $('#address-update').on('click', function () {
               var usershipaddress = $('#usershipaddress').val();
               var addressParts = usershipaddress.split(',');
               var street = addressParts[0].trim();
               var city = addressParts[1].trim();
               var state = addressParts[2].trim();
               var country = addressParts[3].trim();
               var zip = addressParts[4].trim();
               var email = '<?php echo $email; ?>';
               $.ajax({
                         url: "ajax.php",
                         method: "POST",
                         data: {
                             action: 28,
                             requestFor: 'adressupdate',
                             street: street,
                             city: city,
                             state: state,
                             country: country,
                             zip: zip,
                             email:email
                         },
                         success: function(res) {
                           let response = JSON.parse(res);
                           //console.log(response);
                             try {
                                 let response = JSON.parse(res);
                                 if (response.status === "success") {
                                    myFunction("User profile and questionnaire updated successfully");
                                     //console.log("Profile updated:", response.message);
                                 } else {
                                     console.error("Error:", response.message);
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
            //personal info update...
            $('#pinfoupdate').on('click', function () {
                 var fname = $('#fname').val();
                 var lname = $('#lname').val();
                 var useremail = $('#useremail').val();
                 var phno1 = $('#phno1').val();
                 var phno2 = $('#phno2').val();
                 var phno3 = $('#phno3').val();
                 var gender = $('#gender').val();
                 var userweight = $('#userweight').val();
                 var userfeet = $('#userfeet').val();
                 var userinch = $('#userinch').val();
                  $.ajax({
                         url: "ajax.php",
                         method: "POST",
                         data: {
                             action: 27,
                             requestFor: 'profileupdate',
                             fname: fname,
                             lname: lname,
                             useremail: useremail,
                             phno1: phno1,
                             phno2: phno2,
                             phno3: phno3,
                             gender: gender,
                             userweight: userweight,
                             userfeet: userfeet,
                             userinch: userinch
                         },
                         success: function(res) {
                           let response = JSON.parse(res);
                           //console.log(response);
                             try {
                                 let response = JSON.parse(res);
                                 if (response.status === "success") {
                                    myFunction("User profile and questionnaire updated successfully");
                                     //console.log("Profile updated:", response.message);
                                 } else {
                                     console.error("Error:", response.message);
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
            //......updatepass..........
            $('#updatepass').on('click', function () {
               var updatedPass = $('#setpass').val().trim();
               var updatedConfPass = $('#setconfirmpass').val().trim();
               var email = '<?php echo $email; ?>';
 
            // ✅ Check for empty fields
               if (updatedPass === "" || updatedConfPass === "") {
                  $(".passerror").text("Password fields cannot be empty..").fadeIn();
 
                  setTimeout(() => {
                     $(".passerror").fadeOut();
                  }, 2000);
 
                  return;
               }
 
               // ✅ Check if passwords match
               if (updatedPass !== updatedConfPass) {
                  $(".passerror").text("Password and Confirm Password should match.").fadeIn();
 
                  setTimeout(() => {
                     $(".passerror").fadeOut();
                  }, 2000);
 
                  return;
               }
 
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
                           //console.log(response);
                             try {
                                 let response = JSON.parse(res);
                                 if (response.status === "success") {
                                    //myFunction("User profile and questionnaire updated successfully");
                                     //console.log("Profile updated:", response.message);
                                     document.getElementById("setpass").value = "";
                                     document.getElementById("setconfirmpass").value = "";
                                     //.........
                                     document.getElementsByClassName("passerror")[0].style.display = 'block';
                                     document.getElementsByClassName("passerror")[0].innerText = "Password updated.";
                                     myFunction("Password updated.");
                                 } else {
                                     console.error("Error:", response.message);
                                    //  document.getElementsByClassName("passerror")[0].style.display = 'block';
                                    //  document.getElementsByClassName("passerror")[0].innerText = "Password and Confirm Password should match.";
                                 $(".passerror").text("Password and Confirm Password should match.").fadeIn();
 
                              setTimeout(() => {
                                 $(".passerror").fadeOut();
                              }, 3000);
 
                                 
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
             $.ajax({
                     url : "ajax.php",
                     method : "POST",
                     data : {
                        action : 3,
                        requestFor : 'profile'
                     },
                     success : function(res){
                        //console.log("profile responce");
                        //console.log(res);
                        res = JSON.parse(res);
                        if(res.message === "No customers matching those parameters could be found"){
                          $(".lastOrderProductName").text("Order is not placed yet.");
                          $(".lastOrderDate").text("Order is not placed yet.");
                          setTimeout(function(){
                           // myFunction("You haven't made any order yet");
                          },1800);
                        }
                        setCustomerId(res);
                         GetOrderHistory = async (custId, apiuser, apipassword) => {
                            let apiuser = <?php echo json_encode($apiUser); ?>;
                            let apipassword = <?php echo json_encode($apiPass); ?>;

                              try
                              {
                                    let response;
                                    let endDate   = new Date();
                                        endDate   =  (endDate.getMonth()+1)+ "-" +(endDate.getDate())  + "-"+endDate.getFullYear();
                                    //let endpoint = 'https://api.konnektive.com/order/query/?loginId='+apiuser+'&password='+apipassword+'&emailAddress='+custId+"&campaignId=404&startDate=01-01-2019&endDate="+endDate;

                                    let endpoint = 'https://api.konnektive.com/order/query/?loginId=' + encodeURIComponent(apiuser) +
               '&password=' + encodeURIComponent(apipassword) +
               '&emailAddress=' + encodeURIComponent(custId) +
               '&campaignId=404' +
               '&startDate=01-01-2019' +
               '&endDate=' + encodeURIComponent(endDate);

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
                                 //console.log(err);
                              }
                          }
                          let apipassword = <?php echo json_encode($apiUser); ?>;
                          let apiuser = <?php echo json_encode($apiPass); ?>;
                          let custId = sessionStorage.getItem("custEmail");
                          // console.log(apipassword, apiuser, custId);
                          GetOrderHistory(custId, apiuser, apipassword).then(res => {
                            //console.log(res);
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
                          let apipassword = <?php echo json_encode($apiUser); ?>;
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
                           //console.log("Error response:", error.message);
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
            //console.log("show customer");
            //console.log(res);
            if(res.status_code == 'tkn_exp'){
                          snackbarIcon.html(error);
                          snackbarText.text(res.message);
                          myFunction(res.message);
                          setTimeout(function(){
                              window.location.href="/logout.php";
                          },2000)
                        }
                        else {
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
                          sexx = sex;
                          weightt = res.object.weight;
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
                  //console.log("HIDE")
                  $(this).siblings(".profile-tab__image").slideToggle();
              }
              else {
                  //console.log("SHOW");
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
                  //to exclude membership product
                   const item = res.message.data[0].items[x];
                  const productName = item.name || "";
                  // ❌ Skip membership items
                 const excludedKeywords = ['membership', 'mw membership', 'mwl'];
               if (excludedKeywords.some(keyword => productName.toLowerCase().includes(keyword))) {
                  continue;
               }



                    productNameDetails += `
                      <label>
                       Product Name  : <span class="namePlaceholder">${productName}</span>
                     </label>
                    `;
                    productPriceDetails += `
                      <label>
                        Product Price  : <span class="pricePlaceholder">$${item.price}</span>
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
         $("#comment_comment").val(""); // Clears the textarea
         })
         $("#sendMessage").click(function(e){
          e.preventDefault();
          //console.log("Hello clicked");
          let messageType = $('#comment_comment_type_id option:selected').val();
          let docId = $('#comment_comment_type_id option:selected').attr('id');
          if ($(".messageBox").val().trim() === "") {
          console.log("Hello clicked");
            $(".alertBox").text("Please type something to send.");
            $(".alertBox").fadeIn();
            setTimeout(function(){
              $(".alertBox").fadeOut();
            },2000)
          }
          else if(messageType === "doctor"){
            console.log("Sending message to doctor"); 
            $.ajax({
              url : "ajax.php",
              method : "POST",
              data : {
                text : $("#comment_comment").val(),
                action : 43,
                docId: docId
              },
              success : function(res){
                if(res.search('success')){
                  $("#comment_comment").val('')
                  fetchChats();
                  $(".alertBox").text("Message Sent.");
                  $(".alertBox").fadeIn();
                  setTimeout(function(){
                    $(".alertBox").fadeOut();
                  },4000);
                }
                else{
                  $(".alertBox").text("Something went wrong.");
                  $(".alertBox").fadeIn();
                  setTimeout(function(){
                    $(".alertBox").fadeOut();
                  },4000);
                }
              }
            });
          }
          else {
            $.ajax({
              url : "ajax.php",
              method : "POST",
              data : {
                text : $("#comment_comment").val(),
                action : 18,
                ID: '<?php echo $userID;?>',
                name:'<?php echo $userFname;?>'
              },
              success : function(res){
               console.log("hello");
               console.log(res);
                if(res.search('success')){
                  $("#comment_comment").val('')
                  fetchChats();
                  $(".alertBox").text("Message has been sent.");
                  $(".alertBox").fadeIn();
                  setTimeout(function(){
                    $(".alertBox").fadeOut();
                  },4000);
                }
                else{
                  $(".alertBox").text("Something went wrong.");
                  $(".alertBox").fadeIn();
                  setTimeout(function(){
                    $(".alertBox").fadeOut();
                  },4000);
                }
              }
            });
          }
         });
         function fetchChats(){
            console.log("✅ fetchChats was called");
          var mS = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'June', 'July', 'Aug', 'Sept', 'Oct', 'Nov', 'Dec'];
          if (userType === "customuser") {
               console.log(userType);
               $.ajax({
               url: 'ajax.php',
               method: "POST",
               data: { action: 40 },
               success: function(res) {
                  try {
                     console.log("Raw response for customuser:", res);
                     const parsed = JSON.parse(res);
                     renderChats(parsed, mS, 'Custom');
                  } catch (e) {
                     console.error("❌ Failed to parse response from action 40:", e, res);
                     $("#chatResponse").html(`<tr><td>No response</td></tr>`);
                  }
               }
               });
            }

            if (userType === "belugauser") {
                $.ajax({
                  url: 'ajax.php',
                  method: "POST",
                  data: { action: 10 },
                  success: function(res) {
                    try {
    res = JSON.parse(res);
    if (res.error) {
      console.error("Query error:", res.error);
      $("#chatResponse").html(`<tr><td>Error: ${res.error}</td></tr>`);
      return;
    }
    renderChats(res, mS, 'Beluga');
  } catch (e) {
    console.error("Invalid JSON from server:", e, res);
    $("#chatResponse").html(`<tr><td>Invalid server response</td></tr>`);
  }
                  }
                });
              }
         }


         function renderChats(res, monthStrings, sourceType) {
   console.log("✅ renderChats was called");
   let supportChats = '';
   let doctorChats = {};

   const userFname = <?= json_encode($userFname) ?>;
   $("#supportChatBody, #userChatBody, #doctorChatBody").empty();

   if (res.length === 0) {
      // $("#supportChatBody").html(`<tr class="chatRow chat-empty"><td>Chat is empty (${sourceType}).</td></tr>`);
      // $("#doctorChatBody").html(`<tr class="chatRow chat-empty"><td>Chat is empty (${sourceType}).</td></tr>`);
      $("#supportChatBody").html(`<tr class="chatRow chat-empty"><td>Chat is empty.</td></tr>`);
      $("#doctorChatBody").html(`<tr class="chatRow chat-empty"><td>Chat is empty.</td></tr>`);
      return;
   }

   res.forEach(function (item) {
      // let chatDate = item.date.split(' ');
      // let datePart = chatDate[0]; // YYYY-MM-DD
      // let timePart = chatDate[1] ? chatDate[1].slice(0, 5) : ''; // hh:mm
      // let month = parseInt(chatDate[0].split('-')[1]);
      // month = monthStrings[month - 1];
      // let year = chatDate[0].split('-')[0];
      // let formattedDate = `${month}, ${year}`;
      let dateObj = new Date(item.date);
      let month = String(dateObj.getMonth() + 1).padStart(2, '0');
      let day = String(dateObj.getDate()).padStart(2, '0');
      let year = dateObj.getFullYear();
      let hours = String(dateObj.getHours()).padStart(2, '0');
      let minutes = String(dateObj.getMinutes()).padStart(2, '0');
      let formattedDateTime = `${month}-${day}-${year} ${hours}:${minutes}`;


      let isUser = item.sentBy === userFname;

      let row = `
         <tr class="chatRow" ${!isUser && item.event === 'DOCTOR_CHAT' ? `style="background-color:lightgray"` : ''}>
            <td><div class="pl-5">${item.sentBy}</div></td>
            <td>${item.message}</td>
            <td class="text-right" style="min-width: 80px;">${formattedDateTime}</td>
            <td>
               ${isUser
                  ? `<i class="fa fa-trash deleteChat" style="font-size:21px;color:tomato;cursor:pointer" data-id="${item.id}"></i>`
                  : ''}
            </td>
         </tr>`;

      if (item.event === 'SUPPORT_CHAT') {
         supportChats += row;
      } else if (item.event === 'DOCTOR_CHAT') {
         let doctor = item.sentBy.includes("DR.") ? item.sentBy : ""; // Group under DR. name if present
         if (!doctorChats[doctor]) doctorChats[doctor] = '';
         doctorChats[doctor] += row;
      }
   });

   $("#supportChatBody").html(supportChats || `<tr><td>No messages from Customer Service</td></tr>`);

   // Group doctor chats
   let combinedDoctorHTML = '';
   for (let doctor in doctorChats) {
      combinedDoctorHTML += `
         <tr>
           
         </tr>`;
      combinedDoctorHTML += doctorChats[doctor];
   }

   $("#doctorChatBody").html(combinedDoctorHTML || `<tr><td>No messages from Medical</td></tr>`);
}


         // function renderChats(res, monthStrings, sourceType) {
         //       console.log("✅ renderchats was called");
         //       let supportChats = '';
         //       let userChats = '';
         //       let doctorChats = {}; // key: doctor name, value: string of chats
         //       const userFname = <?= json_encode($userFname) ?>;

         //       $("#supportChatBody, #userChatBody, #doctorChatBody").empty();

         //       if (res.length === 0) {
         //          $("#supportChatBody").html(`<tr class="chatRow chat-empty"><td>Chat is empty (${sourceType}).</td></tr>`);
         //          $("#userChatBody").html(`<tr class="chatRow chat-empty"><td>Chat is empty (${sourceType}).</td></tr>`);
         //          $("#doctorChatBody").html(`<tr class="chatRow chat-empty"><td>Chat is empty (${sourceType}).</td></tr>`);
         //          return;
         //       }

         //       res.forEach(function (item) {
         //          let chatDate = item.date.split(' ');
         //          let month = parseInt(chatDate[0].split('-')[1]);
         //          month = monthStrings[month - 1];
         //          let year = chatDate[0].split('-')[0];
         //          let formattedDate = `${month}, ${year}`;

         //          let row = `
         //             <tr class="chatRow" ${item.sentBy !== userFname && item.sentBy !== 'Support' ? `style="background-color:lightgray"` : ''}>
         //                <td><div class="pl-5">${item.sentBy}</div></td>
         //                <td>${item.message}</td>
         //                <td class="text-right" style="min-width: 80px;">${chatDate[0]}</td>
         //                <td>
         //                   ${item.sentBy === userFname || item.sentBy === 'Support' 
         //                      ? `<i class="fa fa-trash deleteChat" style="font-size:21px;color:tomato;cursor:pointer" data-id="${item.id}"></i>` 
         //                      : ''}
         //                </td>
         //             </tr>`;

         //          if (item.sentBy === 'Support') {
         //             supportChats += row;
         //          } else if (item.sentBy === userFname) {
         //             userChats += row;
         //          } else {
         //             if (!doctorChats[item.sentBy]) doctorChats[item.sentBy] = '';
         //             doctorChats[item.sentBy] += row;
         //          }
         //       });

         //       // Append to support and user tabs
         //       $("#supportChatBody").html(supportChats || `<tr><td>No messages from Customer Service</td></tr>`);
         //       $("#userChatBody").html(userChats || `<tr><td>No messages from you</td></tr>`);

         //       // Group doctor chats into one table
         //       let combinedDoctorHTML = '';
         //       for (let doctor in doctorChats) {
         //          combinedDoctorHTML += `
         //             <tr>
         //                <td colspan="4" style="background-color:#fbe4d5; text-align:center; font-weight:bold;">
         //                   ${doctor}
         //                </td>
         //             </tr>
         //          `;
         //          combinedDoctorHTML += doctorChats[doctor];
         //       }

         //       $("#doctorChatBody").html(combinedDoctorHTML || `<tr><td>No messages from Medical</td></tr>`);
         //    }



         // function renderChats(res, monthStrings, sourceType) {
         //    console.log("✅ renderchats was called");
         //    let supportChats = '';
         //    let userChats = '';
         //    let doctorChats = {}; // key: doctor name, value: string of chats
         //    let chatHTML = ''; 
         // const userFname = <?= json_encode($userFname) ?>;
         //    // Remove all previously rendered chat rows (including "Chat is empty")
         //        $("#chatResponse .chatRow").remove();
         //      let chat = ``;
         //      if (res.length === 0) {
         //    // If chat is empty and no previous chat rows exist, show empty message
         //    if ($("#chatResponse").children().length === 0) {
         //      chat += `<tr class="chatRow chat-empty"><td>Chat is empty (${sourceType}).</td></tr>`;
         //    }
         //  }
         //    else {
         //       res.forEach(function (item) {
         //       let chatDate = item.date.split(' ');
         //       let month = parseInt(chatDate[0].split('-')[1]);
         //       month = monthStrings[month - 1];
         //       let year = chatDate[0].split('-')[0];
         //       let formattedDate = `${month}, ${year}`;

         //       let row = `
         //          <tr class="chatRow" ${item.sentBy !== userFname && item.sentBy !== 'Support' ? `style="background-color:lightgray"` : ''}>
         //             <td><div class="pl-5">${item.sentBy}</div></td>
         //             <td>${item.message}</td>
         //             <td class="text-right" style="min-width: 80px;">${chatDate[0]}</td>
         //             <td>
         //                ${item.sentBy === userFname || item.sentBy === 'Support' 
         //                ? `<i class="fa fa-trash deleteChat" style="font-size:21px;color:tomato;cursor:pointer" data-id="${item.id}"></i>` 
         //                : ''}
         //             </td>
         //          </tr>`;

         //       if (item.sentBy === 'Support') {
         //          supportChats += row;
         //       } else if (item.sentBy === userFname) {
         //          userChats += row;
         //       } else {
         //          if (!doctorChats[item.sentBy]) {
         //             doctorChats[item.sentBy] = '';
         //          }
         //          doctorChats[item.sentBy] += row;
         //       }
         //       });

         //       // Start constructing the full HTML
         //       //let chatHTML = '';

         //       // Add Support Chat section if exists
         //     if (supportChats) {
         //       chatHTML += `<tr>
         //          <td colspan="4" style="background-color:#e0f3ff; text-align:center; font-weight:bold; font-size:16px; padding:10px; border-radius:6px;">
         //             Support Chat
         //          </td>
         //       </tr>`;
         //       chatHTML += supportChats;
         //       }

         //       if (userChats) {
         //       chatHTML += `<tr>
         //          <td colspan="4" style="background-color:#d4f4dd; text-align:center; font-weight:bold; font-size:16px; padding:10px; border-radius:6px;">
         //             My Chat
         //          </td>
         //       </tr>`;
         //       chatHTML += userChats;
         //       }

         //       for (let doctor in doctorChats) {
         //       chatHTML += `<tr>
         //          <td colspan="4" style="background-color:#fbe4d5; text-align:center; font-weight:bold; font-size:16px; padding:10px; border-radius:6px;">
         //             ${doctor}
         //          </td>
         //       </tr>`;
         //       chatHTML += doctorChats[doctor];
         //       }

         //    }
         //      $("#chatResponse").html(chatHTML); // append for both sets, or use .html() to replace
         //    }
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
            $("#comment_comment").val(""); // Clears the textarea
         })
      </script>
   </body>
</html>