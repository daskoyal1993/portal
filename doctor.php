<?php

 // Database credentials
   require_once 'config/config.php';

$currentPage = 'doctor dashboard'; // or 'about', set dynamically

// Load meta tags
$title       = $siteSettings['pages'][$currentPage]['title'] ?? $siteSettings['defaultMeta']['title'];
$description = $siteSettings['pages'][$currentPage]['description'] ?? $siteSettings['defaultMeta']['description'];
$keywords    = $siteSettings['pages'][$currentPage]['keywords'] ?? $siteSettings['defaultMeta']['keywords'];
$siteName    = $siteSettings['siteName'];
$logo        = $siteSettings['logo'];
$favicon     = $siteSettings['favicon'];


session_start();
if (!isset($_SESSION['isLoggedIn']) || $_SESSION['isLoggedIn'] != true) {
   $_SESSION['flashSession'] = json_encode(["type" => "error", "message" => "Please login first"]);
   header("Location: " . "/login.php");
   exit();
}
if ($_SESSION['currentUserData']['role'] == 'user') {
   $_SESSION['flashSession'] = json_encode(["type" => "error", "message" => "Only doctor have the access."]);
   header("Location: " . "/profile.php");
   exit();
}
// echo "<h3 style='color:white'> <pre>";
// print_r($_SESSION);
// echo "</h3></pre>";
$email = $_SESSION['currentUserData']['email'];
$docid = $_SESSION['currentUserData']['id'];
$query = "SELECT * FROM `beluga_user_info` WHERE `email`='" . $email . "'";
$res = mysqli_fetch_assoc(mysqli_query($con, $query));
//$questionaire = json_decode($res['questionaire'],true);
$currentDocState = $res["state"];
$usersource = $res["source"];
$userName = $res['firstName'] . " " . $res['lastName'] . "," . $res['credential'];
$docquery = "SELECT * FROM `beluga_user_info`
WHERE `id` != " . $_SESSION['currentUserData']['id'] . "
AND `role` = 'user'
AND `state` = '" . $currentDocState . "'
AND `state` != ''";
$resdoc = mysqli_query($con, $docquery);
$allDocs = [];
while ($row = mysqli_fetch_assoc($resdoc)) {
   $user = [
      'id' => $row['id'],
      'name' => $row['firstName'] . " " . $row['lastName'] . "," . $row['credential'],
      'email' => $row['email']
   ];
   array_push($allDocs, $user);
}

// New logic to fetch Assigned users only not state specific
$customUser = [];
$query = " SELECT bu.* FROM beluga_doctor_patient_assignments AS bdpa
JOIN
beluga_user_info AS bu ON bdpa.patient_id = bu.id
WHERE bdpa.doctor_id = $docid ORDER BY
    bu.updated_at DESC";
$res = mysqli_query($con, $query);
while ($row = mysqli_fetch_assoc($res)) {
   $fullname = $row['firstName'] . " " . $row['lastName'] . "," . $row['credential'];
   array_push($customUser, [
      'email' => $row['email'],
      'name' => $fullname,
      'state' => $row['state'],
      'id' => $row['id'],
      'fullBodyImage' => $row['fullBodyImage'],
      'identityVerificationImage' => $row['  identityVerificationImage'],
      'prescriptionImage' => $row['prescriptionImage'],
      'prescriptionApproved' => $row['prescriptionApproved'],
      'represcriptionImage' => $row['represcriptionImage'],
      'doc_reviewed_notification' => $row['doc_reviewed_notification'],
      'dob' => $row['dob'],
   ]);
}
// echo "<pre>";
// print_r($customUser);
// echo "</pre>";
?>
<!DOCTYPE html>
<html lang="en">
<!--<![endif]-->
   <head data-hook="inside_head">
      <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
      <meta charset="utf-8">
      <title>My Account - RX Health</title>
      <link rel="icon" type="image/png" href="images/favicon.png?v=2.43" />
      <meta content="text/html; charset=UTF-8" http-equiv="Content-Type" />
      <meta content="width=device-width, initial-scale=1.0, maximum-scale=1" name="viewport">
      <link rel="stylesheet" media="screen" href="css/all-763e2950b6538ba8e9ddd08c5b39517461914946967901c80b78ed18b1771f33.css" />
      <link rel="stylesheet" media="all" href="css/account_management-0bfb9ab6801ab6c543ec322899943d45d2e752d56e04440de3fa87c2d8fca7a5.css" />
      <link rel="stylesheet" media="screen" href="css/default.manifest-da80439264e6caad7bd5b45e19e8562a183832cacaded6d15f0052163ce56157.css?v=146.32" />
      <!-- <link rel="stylesheet" media="screen" href="css/awesome-bootstrap-checkbox-327c65b6a064499ce828b39b29f4987d36831e8117a159c72571ecb05a7d77c4.css" /> -->
      <link rel="stylesheet" media="screen" href="css/popup.css?v=3.23" />
      <!-- <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css"> -->
      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.11.2/css/all.min.css?var=6777">
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<!-- Select2 CSS -->
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<!-- Select2 JS -->
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
  <!-- SweetAlert2 CDN -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
   </head>
   <style type="text/css">
      #members-portal .grid {
         display: flex;
      }
      .member-information {
         flex: 0 0 60%;
      }
      .user-info-details {
         flex: 0 0 40%;
         margin-left: 2%;
         background: white;
         border-radius: 15px !important;
         padding: 20px
      }
      .user-info-details h2 {
         color: black;
         font-size: 22px;
         font-weight: bold;
         border-bottom: 1px solid #ccc;
         padding-bottom: 10px;
      }
      .user-info-details ul {
         padding: 0;
         margin: 0
      }
      .user-info-details ul li {
         position: relative;
         color: black;
         list-style: none;
         margin-top: 20px;
         border-bottom: 1px solid #ccc;
         padding-bottom: 10px;
      }
      .user-info-details ul li h4 {
         font-size: 16px
      }
      .user-info-details ul li h4,
      .user-info-details ul li p {
         color: black;
         margin: 0;
      }
      .user-info-details ul li span {
         position: absolute;
         right: 0;
         top: 0;
         font-size: 18px;
         color: white;
         background: green;
         border-radius: 50px !important;
         text-align: center;
         width: 30px;
         height: 30px;
      }
      @-webkit-keyframes bounce {
         0%,
         10%,
         100%,
         20%,
         50%,
         80% {
            -webkit-transform: translateY(0);
            transform: translateY(0)
         }
         40% {
            -webkit-transform: translateY(-10px);
            transform: translateY(-10px)
         }
         60% {
            -webkit-transform: translateY(-10px);
            transform: translateY(-10px)
         }
      }
      @keyframes bounce {
         0%,
         10%,
         100%,
         20%,
         50%,
         80% {
            -webkit-transform: translateY(0);
            transform: translateY(0)
         }
         40% {
            -webkit-transform: translateY(-10px);
            transform: translateY(-10px)
         }
         60% {
            -webkit-transform: translateY(-10px);
            transform: translateY(-10px)
         }
      }
      .faa-bounce.animated,
      .faa-bounce.animated-hover:hover,
      .faa-parent.animated-hover:hover>.faa-bounce {
         -webkit-animation: bounce 2s ease infinite;
         animation: bounce 2s ease infinite
      }
      @media screen and (max-width:1000px) {
         #members-portal .grid {
            flex-direction: column;
         }
         .user-info-details {
            border-radius: 0px !important;
            margin-top: 14px;
         }
         #members-portal p {
            max-width: 90%;
         }
      }
      #chatbox {
    position: fixed;
    bottom: 20px;
    right: 20px;
    width: 300px;
    background: white;
    box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.2);
    border-radius: 10px;
    overflow: hidden;
}
#chat-header {
    background: #1877f2;
    color: white;
    padding: 10px;
    font-size: 16px;
    display: flex;
    /* justify-content: space-between; */
    justify-content: flex-end;
    align-items: center;
    cursor: pointer;
}
#chat-header span:first-child {
    width: 100%;
}
#chat-header button {
    background: none;
    border: none;
    color: white;
    font-size: 18px;
    cursor: pointer;
}
#chat-content {
    height: 300px;
    overflow-y: auto;
    padding: 10px;
    border-bottom: 1px solid #ddd;
}
#chat-input-container {
    display: flex;
    padding: 8px;
    background: #f9f9f9;
    justify-content: space-between;
}


#chatboxnew {
    /* Remove fixed positioning */
    position: relative; /* or just remove 'position' completely */
    bottom: auto;
    right: auto;

    width: 100%; /* take full width of container */
    background: white;
    box-shadow: 0px 2px 6px rgba(0, 0, 0, 0.1); /* softer shadow */
    border-radius: 10px;
    overflow: hidden;
    margin-top: 20px; /* some spacing from top content */
}

#chat-contentnew {
    height: auto;           /* adjust based on content */
    max-height: 600px;      /* limit max height */
    overflow-y: auto;
    padding: 10px;
    border-bottom: 1px solid #ddd;
}



   </style>
   <body class='one-col  users profile spree_users ' id="members-portal" data-hook="body">
      <style type="text/css">
         .loader {
            left: 0;
            position: absolute;
            width: 72%;
            left: 183px;
            height: 89%;
            background: white;
            opacity: 0.7;
            z-index: 9999;
         }
         
        input[type='text'],
        input[type='number'],
        select,
        input[type='email'],
        input[type='tel'],
        input[type='password'],
        textarea,
        input[type='date'] {
         padding-left: 3px;
         color: #333;
      }
      /* The snackbar - position it at the bottom and in the middle of the screen */
      #snackbar {
         visibility: hidden;
         /* Hidden by default. Visible on click */
         min-width: 250px;
         /* Set a default minimum width */
         margin-left: -125px;
         /* Divide value of min-width by 2 */
         background-color: #333;
         /* Black background color */
         color: #fff;
         /* White text color */
         text-align: center;
         /* Centered text */
         border-radius: 2px;
         /* Rounded borders */
         padding: 16px;
         /* Padding */
         position: fixed;
         /* Sit on top of the screen */
         z-index: 999999999999999999999999;
         /* Add a z-index if needed */
         left: 50%;
         /* Center the snackbar */
         bottom: 30px;
         /* 30px from the bottom */
         opacity: 1;
      }
      /* Show the snackbar when clicking on a button (class added with JavaScript) */
      #snackbar.show {
         visibility: visible;
         /* Show the snackbar */
         /* Add animation: Take 0.5 seconds to fade in and out the snackbar.
           However, delay the fade out process for 2.5 seconds */
           -webkit-animation: fadein 0.5s, fadeout 0.5s 2.5s;
           animation: fadein 0.5s, fadeout 0.5s 2.5s;
        }
        /* Animations to fade the snackbar in and out */
        @-webkit-keyframes fadein {
         from {
            bottom: 0;
            opacity: 0;
         }
         to {
            bottom: 30px;
            opacity: 1;
         }
      }
      @keyframes fadein {
         from {
            bottom: 0;
            opacity: 0;
         }
         to {
            bottom: 30px;
            opacity: 1;
         }
      }
      @-webkit-keyframes fadeout {
         from {
            bottom: 30px;
            opacity: 1;
         }
         to {
            bottom: 0;
            opacity: 0;
         }
      }
      @keyframes fadeout {
         from {
            bottom: 30px;
            opacity: 1;
         }
         to {
            bottom: 0;
            opacity: 0;
         }
      }
      .successColor,
      .errorColor {
         font-weight: bolder;
      }
      .successColor {
         color: limegreen;
      }
      .errorColor {
         color: tomato;
      }
      .viewInvoice:hover {
         cursor: pointer !important;
      }
      /* The Modal (background) */
      .modal {
         display: none;
         /* Hidden by default */
         position: fixed;
         /* Stay in place */
         z-index: 1;
         /* Sit on top */
         left: 0;
         top: 0;
         width: 100%;
         /* Full width */
         height: 100%;
         /* Full height */
         overflow: auto;
         /* Enable scroll if needed */
         background-color: rgb(0, 0, 0);
         /* Fallback color */
         background-color: rgba(0, 0, 0, 0.4);
         /* Black w/ opacity */
      }
      /* Modal Content/Box */
      .modal-content {
         background-color: #fefefe;
         margin: 15% auto;
         /* 15% from the top and centered */
         padding: 20px;
         border: 1px solid #888;
         width: 80%;
         /* Could be more or less, depending on screen size */
      }
      /* The Close Button */
      .close {
         color: #aaa;
         float: right;
         font-size: 28px;
         font-weight: bold;
      }
      .close:hover,
      .close:focus {
         color: black;
         text-decoration: none;
         cursor: pointer;
      }
      .chatModal {
         display: none;
      }
      .deletedSelected {
         background: red;
         color: white !important;
         border-radius: 12px;
         transition: all .5s ease;
      }
      #deletionModal label:hover {
         cursor: pointer;
      }
      div#appendAllUsers label {
         font-size: 12px;
         vertical-align: top;
      }
      #members-portal .compose-message-modal .modal-body {
         border-top: none;
         border-bottom: none;
      }
      select {
         /* height:45px!important;
          padding-top: 0 !important;
          padding-bottom: 0!important;*/
       }
       .modal_n {
         top: 0px !important;
         padding-top: 10%;
      }
      .field-row label input {
         display: flex;
      }
      @media(max-width:1024px) {
         #members-portal .member-information__top.profile-tab .profile-tab__info-list {
            display: grid !important;
            grid-template-columns: repeat(2, 126px) 30px;
         }
      }
      /*    image section     */
      .quick-start-cards>div>img {
         height: 300px;
         width: auto;
         object-fit: contain;
         display: block;
      }
      @media(max-width:1400px) {
         #members-portal .grid {
            flex-wrap: wrap;
         }
         .user-info-details {
            margin-left: 0;
            width: 95%;
            max-width: 818px;
            margin-top: 20px;
            flex: 0 0 100%;
            margin-left: auto;
            margin-right: auto;
         }
         #members-portal .member-information {
            min-width: auto;
            max-width: 95%;
            margin-left: auto;
            margin-right: auto;
         }
      }
      @media (max-width: 767.99px) {
         .quick-start-cards>div>img {
            height: 250px;
         }
         .row.pb {
            text-align: center;
         }
      }
.btn-submit1
{
    margin-top: 10px;
}
         #notesModal .modal-content{transform: translate(0%, -15%);
    margin-top: 40px !important;
      min-height: 442px !important;
    min-height: 200px;
     top: 31%;}
         .btn-submit1 button{color:#fff;    background: #008dff;
    border: 0px;
    padding: 7px 20px;}
    #notesModal .modal-content.flexx-columoff{    min-height: 432px !important;height: auto; }
.modal-content.flexx-columoff{    flex-direction: inherit !important; }
.modal-content.flexx-columoff h3 {
    width: 100%;
    text-align: center;
}
  @media(max-width:767px){
    #notesModal .modal-content{width:90% !important;}
  }
  @media screen and (min-width: 320px) and (max-width:1023px) {
 .modal-content.flexx-columoff{    flex-direction:column !important;}
}

 #orderModal{
            flex-flow:column;
        }

         #questionaireModal button,#orderModal button,#imageModal button {
            display: block;
            margin: 10px auto;
        }

          #questionaireModal > div, #orderModal > div{
            background-color: white;
            padding: 20px;
            border-radius: 8px;
            max-width: 600px;
            width: 100%;
            max-height: 90vh;  /* Limit the height to 90% of the viewport */
            overflow-y: auto;  /* Enable scrolling if content exceeds max height */
            box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.2);
        }
          #questionaireModal,#orderModal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100vw;
            height: 100vh;
            background: rgba(0, 0, 0, 0.5);  /* Transparent overlay */
            z-index: 99999999999;
            justify-content: center;
            align-items: center;
            overflow: hidden;  /* Prevents body scroll while modal is open */
        }

   </style>
   <div class="loaderContainer" style="display: none;">
      <div style="background: #000;position: fixed ; top : 0 ; left:0 ; width : 100vw;height : 100vh;z-index:999999;justify-content: center;align-items: center;display:flex;">
         <img src="images/sine_up_logo.png?v=1.6" height="1000" width="1000" style="width:150px;height:auto;">
      </div>
   </div>
   <div class="for-sticky-footer">
      <div>
         <!-- Questionaire Section Goes Here -->
         <div class="regiet" style="display:none;position: fixed , top:0 , width : 100vw;z-index:99999999999">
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
                     <div class="header_in">
                        <img class="logo-p" src="images/sine_up_logo.png?v=9.8" alt="logo" style="max-width:150px;">
                        <img alt="close" class="block cursor-pointer self-end closeQuestionaire" src="images/close_modal-d611ff7b10fcf836208f5d8ec34b49d3aa266922890ea14c9a6e9403c224a7af.svg">
                     </div>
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
            <header id="header" data-hook>
               <style>
                  #header,
                  #spree-header {
                     margin: 0px !important;
                     padding: 0px !important;
                  }
                  #spree-header {
                     margin-bottom: 20px !important;
                  }
               </style>
               <nav class="account_mgmt_navbar navbar navbar-default">
                  <div class="container-fluid" style="max-width: 960px;">
                     <div class="main-header">
                        <div class="navbar-header">
                           <button type="button" class="navbar-toggle" data-toggle="collapse" data-target="#AmNavbar">
                              <span class="icon-bar"></span>
                              <span class="icon-bar"></span>
                              <span class="icon-bar"></span>
                           </button>
                           <div>
                              <img style="max-width: 150px;" class="saxumdurum-logo" src="images/sine_up_logo.png" alt="logo">
                              <div class="nav-header-mobile flex-align-center">
                                 <!-- <img class="saxumdurum-logo-mobile" src="images/sine_up_logo.png" alt="logo"> -->
                              </div>
                           </div>
                        </div>
                        <div class="row pb">
                           <h2 class="tab-header-user" style="color: white;"><span id="username"><?php echo $userName; ?></span></h2>
                        
                     </div>
                     <div class="collapse navbar-collapse" id="AmNavbar">
                        <ul class="nav navbar-nav navbar-right">
                           <li>
                           </li>
                           <li>
                              <a class="nav-link" rel="nofollow" data-method="delete" href="/logout.php">Sign Out</a>
                           </li>
                        </ul>
                     </div>
                  </div>
               </div>
            </nav>
         </header>
         <div class="container">
            <div class="row row-sm-no-padding" data-hook>
               <div id="content" class='col-sm-12 ' data-hook>
                  <div class="alert alert-success" style="display:none">Logged in successfully</div>
                  <div class="members-portal user-profile">
                     <section class="grid">
                        <div class="member-information">
                           <nav class="tabs">
                              <a class="tab" data-tab="inbox" data-remote="true" href="javascript:void(0)" data-redirecttab=".tab2" id="inboxTab">
                                 <span class="tab__text">
                                    Inbox
                                 </span>
                              </a>
                              <a class="tab" data-tab="New Patients" data-remote="true" href="javascript:void(0)" data-redirecttab=".tab4" id='newpatientTab'>
                     <span class="tab__text">New Patients</span>
                              </a>
                                 <a class="tab active" data-tab="Assigned Users" data-remote="true" href="javascript:void(0)" data-redirecttab=".tab5" id="assignedUsersTab">
                                 <span class="tab__text">Assigned Patients</span>
                              </a>

                                 <!-- <a class="tab" data-tab="New Patients" data-remote="true" href="javascript:void(0)" data-redirecttab=".tab4" id='newpatientTab'>
                                    <span class="tab__text">New Patients</span>
                                 </a> -->
                              </nav>
                              <div class="mobile-nav">
                                 <div class="select__container">
                                    <select name="tabs" id="tabs" class="select__input" data-url="/users/95959/tab">
                                       <option value="inbox">Inbox</option>
                                       <option value="New Patients">New Patients</option>
                                       <option value="Assigned Users">Assigned Patients</option>
                                    </select>
                                    <div class="select__icon">
                                    </div>
                                 </div>
                              </div>
                              <!-- <div class="loader" style="display: none"></div> -->
                              <div class="member-information__content tab2 uniqueTabClass" style="display:none">
                                 <div class="member-information__top inbox-tab">
                                    <div class="member-information__left">
                                       <h2 class="title-1 uppercase text--bold">
                                          secure message portal
                                          <!-- <span class="inbox-badge ml">1</span> -->
                                       </h2>
                                       <div class="table-container">
                                          <table class="table border-lightgray">
                                             <tbody id='chatResponse'>
                                                <tr>
                                                   <td>Choose a user to reply / message</td>
                                                </tr>
                                             </tbody>
                                          </table>
                                       </div>
                                    </div>
                                    <div class="member-information__right">
                                       <select id="appendUsers" style="width:100%">
                                          <option selected value="">Select a user</option>
                                       </select>
                                       <br>
                                       <br>
                                       <button id="compose-message-btn" class="modal-btn button uppercase" data-url="/tooltips/compose_message">
                                          compose message
                                       </button>
                                       <a id="deleteUserBtn" class="modal-btn button uppercase" href="javascript:void(0)" style="background: tomato !important">
                                          Delete user Chats
                                       </a>
                                       <a id="viewQuestionaire" class="modal-btn button uppercase" href="javascript:void(0)" style="background: limegreen !important; display: none">
                                          Questionaires
                                       </a>
                                        <a id="viewNotes" class="modal-btn button uppercase" href="javascript:void(0)" style="background: limegreen !important; display: none">
                                          View/Add Notes
                                       </a>
                                    </div>
                                 </div>
                              </div>
                              <div class="member-information__content tab3 uniqueTabClass" style="display:none">
                                 <div class="member-information__top profile-tab">
                                    <div class="profile-tab__personal-info">
                                       <div class="profile-tab__header">
                                          <h2 class="title-1 text--bold uppercase">Personal Info</h2>
                                          <a class="link modal-btn mobile editName" data-url="/tooltips/edit_personal_info" data-type="general" href="javascript:void(0);">Edit</a>
                                       </div>
                                       <div class="profile-tab__info-list">
                                          <div class="profile-tab__info-item mb--regular">
                                             <h4 class="title-4 text--bold">
                                                Name
                                             </h4>
                                             <p class="profile-tab__info-body" id="profName">
                                                Kevin,kumar Persaud
                                             </p>
                                          </div>
                                          <div class="profile-tab__info-item mb--regular">
                                             <h4 class="title-4 text--bold">
                                                DOB
                                             </h4>
                                             <p class="profile-tab__info-body" id="dob">
                                                11/29/1985
                                             </p>
                                          </div>
                                          <div class="profile-tab__info-item desktop">
                                             <a class="link editName" data-remote="true" href="javascript:void(0)">Edit</a>
                                          </div>
                                          <div class="profile-tab__info-item address">
                                             <h4 class="title-4 text--bold">
                                                State
                                             </h4>
                                             <p class="profile-tab__info-body" id="shipAddress">
                                                AL<br>
                                             </p>
                                          </div>
                                          <div class="profile-tab__info-item desktop">
                                             <a class="link shippingAddressEdit" data-remote="true" href="javascript:void(0)">Edit</a>
                                          </div>
                                       
                                       </div>
                                    </div>
                                 
                                    <div class="profile-tab__personal-options">
                                       <div class="profile-tab__header" style="display: none">
                                          <h2 class="title-1 text--bold uppercase">Personal Options</h2>
                                       </div>
                                       <div class="profile-tab__sms-optin mb--regular" style="display: none;">
                                          <h4 class="title-4 text--bold uppercase mb--regular">
                                             SMS opt-in messaging
                                          </h4>
                                          <form class="edit_user" id="edit_user_95959" action="/users/95959/update_profile" accept-charset="UTF-8" method="post"><input name="utf8" type="hidden" value="✓"><input type="hidden" name="_method" value="put"><input type="hidden" name="authenticity_token" value="///nt37UCnbTUvnYqdhH3KUmFLNhw9AOdFPswfTQXCAzocdoZv8WpJyn2+LPfFRaShqAfHwIS92kGESDcG+y2A==">
                                             <input name="user[user_demographic_attributes][sms_notification]" type="hidden" value="0"><input id="sms_notification" class="checkbox__input on-sms-change" type="checkbox" value="true" name="user[user_demographic_attributes][sms_notification]">
                                             <label for="sms_notification" class="checkbox__label mb--regular">
                                                <span>
                                                   Receive SMS updates for all account alerts, promotions, and other updates
                                                </span>
                                             </label>
                                             <input type="hidden" value="94711" name="user[user_demographic_attributes][id]" id="user_user_demographic_attributes_id"> <input type="hidden" name="skip_address_lookup[true]" id="skip_address_lookup_true">
                                          </form>
                                       </div>
                                       <a class="modal-btn link text--small mb--regular changePasswordBtn" data-remote="true" href="javascript:void(0)">Change Password</a>
                                       <a class="link text--small" data-toggle="modal" data-target="#cancelSurveyModal" href="javascript:;">Cancel Account</a>
                                    </div>
                                 </div>
                              </div>


<div class="member-information__content tab4 uniqueTabClass" style="display:none">
   <div class="member-information__top new-patients-tab">
      <h2 class="title-1 uppercase text--bold">New Patients Section</h2>
   </div>

   <div class="user-info-details">
      <div id="chatboxnew">
         <!-- Chat Header -->
         <div id="chat-header">
            <span>Notifications</span>
            <button id="toggle-chat">▲</button>
         </div>
         <!-- Chat Content -->
         <div id="chat-contentnew">
            <table class="table border-lightgray" style="border: 0;">
               <tbody id="chatNotificationContainer"></tbody>
            </table>
         </div>
      </div>
   </div>
</div>




                                 <div class="member-information__content tab5 uniqueTabClass">
   <div class="member-information__top assigned-users-tab">
      <!-- Paste your existing user-info-details content here -->
      <div class="user-info-details">
         <h2>Assigned Patients <small>(Click to view details)</small></h2>

         <input type="text" id="userSearch" placeholder="Search by name or email..."
            style="width:100%; padding:8px; margin-bottom:10px; border:1px solid #ccc; border-radius:4px;">
         <div id="userSearchLoader" style="display:none; text-align:center; margin-bottom:10px;">
            <i class="fa fa-spinner fa-spin"></i> Searching...
         </div>
         <?php
// Assume $customUser is already populated from your database
$totalUsers = count($customUser);
$perPage = 10;
$totalPages = ceil($totalUsers / $perPage);
$currentPage = isset($_GET['page']) ? (int)$_GET['page'] : 1;
if ($currentPage < 1) $currentPage = 1;
if ($currentPage > $totalPages) $currentPage = $totalPages;
$startIndex = ($currentPage - 1) * $perPage;
$paginatedUsers = array_slice($customUser, $startIndex, $perPage);
?>

         <ul id="userList">
            <?php foreach ($paginatedUsers as $eachuser): ?>
               <?php
               $fullBodyImage = $eachuser['fullBodyImage'];
               $identityVerificationImage = $eachuser['identityVerificationImage'];
               $prescriptionImage = $eachuser['prescriptionImage'];
               $represcriptionImage = $eachuser['represcriptionImage'];
               $prescriptionApproved = $eachuser['prescriptionApproved'];
               $doc_reviewed_notification = $eachuser['doc_reviewed_notification'];
               $dob = $eachuser['dob'];
               ?>
               <li>
                  <h4>NAME: 
                     <a href="userdetails.php?ID=<?php echo $eachuser['id']; ?>" target="_blank">
                        <?php echo $eachuser['name']; ?>
                     </a>
                  </h4>
                  <p>Email: <?php echo $eachuser['email']; ?> , State: <?php echo $eachuser['state']; ?></p>
                  <p>DOB: <?php echo $eachuser['dob']; ?></p>
                  <?php if (!empty($fullBodyImage) || !empty($identityVerificationImage) || !empty($prescriptionImage) || !empty($prescriptionApproved) || !empty($represcriptionImage)): ?>
                     <?php if ($doc_reviewed_notification != '1'): ?>
                        <span class="faa-bounce animated bellIcon" data-uid="<?php echo $eachuser['id']; ?>">
                           <i class="fa fa-bell"></i>
                        </span>
                     <?php endif; ?>
                  <?php endif; ?>
               </li>
            <?php endforeach; ?>
         </ul>

         <?php if ($totalPages > 1): ?>
            <div class="pagination" style="margin-top: 15px; text-align: center;">
               <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                  <a href="?page=<?php echo $i; ?>"
                     style="margin: 0 5px; padding: 5px 10px; text-decoration: none; border: 1px solid #ccc; border-radius: 4px;
                     <?php echo ($i === $currentPage) ? 'background-color: #0d6efd; color: #fff;' : ''; ?>">
                     <?php echo $i; ?>
                  </a>
               <?php endfor; ?>
            </div>
         <?php endif; ?>
      </div>
   </div>
</div>


                           </div>
<?php
// Assume $customUser is already populated from your database
$totalUsers = count($customUser);
$perPage = 10;
$totalPages = ceil($totalUsers / $perPage);
$currentPage = isset($_GET['page']) ? (int)$_GET['page'] : 1;
if ($currentPage < 1) $currentPage = 1;
if ($currentPage > $totalPages) $currentPage = $totalPages;
$startIndex = ($currentPage - 1) * $perPage;
$paginatedUsers = array_slice($customUser, $startIndex, $perPage);
?>
<!-- <div class="user-info-details">
   <h2>Assigned Users <small>(Click to view details)</small></h2>
   
   <input type="text" id="userSearch" placeholder="Search by name or email..."
      style="width:100%; padding:8px; margin-bottom:10px; border:1px solid #ccc; border-radius:4px;">
   <div id="userSearchLoader" style="display:none; text-align:center; margin-bottom:10px;">
      <i class="fa fa-spinner fa-spin"></i> Searching...
   </div>
   
   <ul id="userList">
      <?php foreach ($paginatedUsers as $eachuser): ?>
         <?php
         $fullBodyImage = $eachuser['fullBodyImage'];
         $identityVerificationImage = $eachuser['identityVerificationImage'];
         $prescriptionImage = $eachuser['prescriptionImage'];
         $represcriptionImage = $eachuser['represcriptionImage'];
         $prescriptionApproved = $eachuser['prescriptionApproved'];
         $doc_reviewed_notification = $eachuser['doc_reviewed_notification'];
         ?>
         <li>
            <h4>
               <a href="userdetails.php?ID=<?php echo $eachuser['id']; ?>" target="_blank">
                  <?php echo $eachuser['name']; ?>
               </a>
            </h4>
            <p><?php echo $eachuser['email']; ?> / <?php echo $eachuser['state']; ?></p>
            <?php if (!empty($fullBodyImage) || !empty($identityVerificationImage) || !empty($prescriptionImage) || !empty($prescriptionApproved) || !empty($represcriptionImage)): ?>
               <?php if ($doc_reviewed_notification != '1'): ?>
                  <span class="faa-bounce animated bellIcon" data-uid="<?php echo $eachuser['id']; ?>">
                     <i class="fa fa-bell"></i>
                  </span>
               <?php endif; ?>
            <?php endif; ?>
         </li>
      <?php endforeach; ?>
   </ul>
   
   <?php if ($totalPages > 1): ?>
      <div class="pagination" style="margin-top: 15px; text-align: center;">
         <?php for ($i = 1; $i <= $totalPages; $i++): ?>
            <a href="?page=<?php echo $i; ?>"
               style="margin: 0 5px; padding: 5px 10px; text-decoration: none; border: 1px solid #ccc; border-radius: 4px;
               <?php echo ($i === $currentPage) ? 'background-color: #0d6efd; color: #fff;' : ''; ?>">
               <?php echo $i; ?>
            </a>
         <?php endfor; ?>
      </div>
   <?php endif; ?>
</div> -->
                        </section>
                     </div>
                  </div>
               </div>
            </div>
         </div>
         <div>
         </div>
         <div>
            <div class="container">
               <div class="row account_management_footer">
                  <div class="footer-links">
                  </div>
               </div>
            </div>
         </div>
      </div>
      <div id="snackbar"><span class="innerIcon"></span> <span class="innerText">Show Snackbar</span></div>
      <!-- popup -->
      <!-- The Modal -->
      <div id="myModal" class="modal_n" style="top : 145px">
         <!-- Modal content -->
         <div class="modal-content_n">
            <span class="close_n">&times;</span>
            <div class="field-row">
               <label>
                  First Name
                  <input type="text" id="firstNameValue" />
               </label>
               <label>
                  Last Name
                  <input type="text" id="lastNameValue" />
               </label>
               <label>
                  DOB
                  <input type="date" id="dobvalue" min="1930-05-11" max="2002-01-01" />
               </label>
            </div>
            <div class="su_btn">
               <input type="button" value="Update" id="updateDoctorName" />
            </div>
         </div>
      </div>
      <!-- ends -->
      <div id="myModal2" class="modal_n" style="top : 145px">
         <!-- Modal content -->
         <div class="modal-content_n">
            <span class="close_n close_n2">&times;</span>
            <div class="form-group">
               <label
               class="control-label "
               for="spree_user_last_name">State</label>
               <select id="state" name="state[]" class="form-control form-control-select" multiple size="7">
                  <option value="" disabled>Select State(s)</option>
                  <option value="AL">Alabama</option>
                  <option value="AK">Alaska</option>
                  <option value="AS">American Samoa</option>
                  <option value="AZ">Arizona</option>
                  <option value="AR">Arkansas</option>
                  <option value="CA">California</option>
                  <option value="CO">Colorado</option>
                  <option value="CT">Connecticut</option>
                  <option value="DE">Delaware</option>
                  <option value="DC">District of Columbia</option>
                  <option value="FM">Federated States of Micronesia</option>
                  <option value="FL">Florida</option>
                  <option value="GA">Georgia</option>
                  <option value="GU">Guam</option>
                  <option value="HI">Hawaii</option>
                  <option value="ID">Idaho</option>
                  <option value="IL">Illinois</option>
                  <option value="IN">Indiana</option>
                  <option value="IA">Iowa</option>
                  <option value="KS">Kansas</option>
                  <option value="KY">Kentucky</option>
                  <option value="LA">Louisiana</option>
                  <option value="ME">Maine</option>
                  <option value="MD">Maryland</option>
                  <option value="MA">Massachusetts</option>
                  <option value="MI">Michigan</option>
                  <option value="MN">Minnesota</option>
                  <option value="MS">Mississippi</option>
                  <option value="MO">Missouri</option>
                  <option value="MT">Montana</option>
                  <option value="NE">Nebraska</option>
                  <option value="NV">Nevada</option>
                  <option value="NH">New Hampshire</option>
                  <option value="NJ">New Jersey</option>
                  <option value="NM">New Mexico</option>
                  <option value="NY">New York</option>
                  <option value="NC">North Carolina</option>
                  <option value="ND">North Dakota</option>
                  <option value="MP">Northern Mariana Islands</option>
                  <option value="OH">Ohio</option>
                  <option value="OK">Oklahoma</option>
                  <option value="OR">Oregon</option>
                  <option value="PA">Pennsylvania</option>
                  <option value="PR">Puerto Rico</option>
                  <option value="MH">Republic of Marshall Islands</option>
                  <option value="RI">Rhode Island</option>
                  <option value="SC">South Carolina</option>
                  <option value="SD">South Dakota</option>
                  <option value="TN">Tennessee</option>
                  <option value="TX">Texas</option>
                  <option value="UT">Utah</option>
                  <option value="VT">Vermont</option>
                  <option value="VI">Virgin Islands of the U.S.</option>
                  <option value="VA">Virginia</option>
                  <option value="WA">Washington</option>
                  <option value="WV">West Virginia</option>
                  <option value="WI">Wisconsin</option>
                  <option value="WY">Wyoming</option>
               </select>
               <span class="errorcommen" id="stt"> </span>
            </div>
         <!-- <div class="field-row">
                 <label>
                   State
                   <textarea name="shippingAddress" id="shippingAddress" cols="30" rows="10" placeholder="Shipping Address"></textarea>
                 </label>
                </div> -->
                <div class="su_btn">
                  <input type="button" value="Update" id="updateUserAddress" />
               </div>
            </div>
         </div>
         <!-- Chat Modal Goes Here  -->
         <div class="modal-backdrop fade in chatModal"></div>
         <div
         class="modal fade in modal-form compose-message-modal chatModal"
         tabindex="-1"
         style="display: none;z-index: 99999999999999999999">
         <style>
            .modal-xl {
               width: 96%;
            }
            .modal-body {
               max-height: calc(100vh - 145px);
               overflow-y: auto;
            }
         </style>
         <div class="modal-dialog">
            <div class="modal-content">
               <div class="modal-header">
                  <button
                  type="button"
                  class="x close"
                  data-dismiss="modal"
                  aria-label="Close">
                  <span aria-hidden="true">×</span>
               </button>
               <h5 class="modal-title"><small></small></h5>
            </div>
            <div>
               <div
               style="position: relative; word-wrap: break-word"
               class="modal-body">
               <button
               class="compose-message-modal__close x closeChat"
               data-dismiss="modal">
               ×
            </button>
            <img class="cmsgimg" style="max-width: 150px;display: block;margin:0 auto;margin-bottom:40px;" src="images/sine_up_logo.png" alt="saxumdurum-dark" />
            <h1 class="modal_head">Compose Message</h1>
            <form accept-charset="UTF-8" method="post">
               <input name="utf8" type="hidden" value="✓" /><input
               type="hidden"
               name="authenticity_token" />
               <input
               value="customerservice"
               type="hidden"
               name="comment[reason_key]"
               id="comment_reason_key" />
               <div class="select__container margin" style="width: 100%">
                  <div class="select__icon">
                     <!-- <img src="/images/chevron-down.png" alt="chevron-down" /> -->
                  </div>
               </div>
               <br />
               <textarea
               rows="5"
               class="compose-message-modal__textarea form-control required messageBox"
               placeholder="Write your message here…"
               name="comment[comment]"
               id="comment_comment"></textarea>
               <div class="form-buttons filter-actions actions mr-top-20">
                  <div class="compose-message-modal__footer">
                     <!-- <p class="hint">
                        Responses from your doctor will show up in your secure
                        member’s portal.
                     </p> -->
                     <button
                     type="submit"
                     id="submit_comment"
                     class="btn btn-success btn-lg sendMessage"
                     data-disable-with="Sending..."
                     name="submit">
                     SEND
                  </button>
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
      <div class="modal-footer" id="eFooter"></div>
   </div>
</div>
</div>
</div>
<div id="deletionModal" class="modal_n" style="top : 145px">
   <!-- Modal content -->
   <div class="modal-content_n">
      <span class="close_n closeDeletion">&times;</span>
      <div class="field-row">
         <h3>Select the user(s) that you want to delete</h3>
      </div>
      <div class="field-row">
         <p style="font-weight: bolder;font-style: italic;background: yellow">Note : Deleting a user , will delete all of its chats as well.</p>
      </div>
      <hr>
      <div id="appendAllUsers" style="padding : 10px;border-radius: 10px;border:1px solid lightgray;background: #d1d0d0">
      </div>
      <div class="su_btn">
         <input type="button" value="Delete" id="deleteSelectedUsers" style="background: tomato;color:white" />
      </div>
   </div>
</div>
 <div id="notesModal" class="modal" style="display:none;">
      <div class="modal-content flexx-columoff" style="width: 500px; margin: 10% auto; padding: 20px; background: #fff; border-radius: 10px;">
         <h3>User Notes</h3>
         <div id="note-history" style="max-height: 300px; overflow-y: auto; margin-bottom: 10px;"></div>
         <textarea id="new-note-input" placeholder="Write a new note..." style="width:100%; height: 80px;"></textarea><br>
           <div class="btn-submit1">
         <button onclick="saveUserNote()">💾 Save</button>
         <button onclick="closeNoteModal()">✖ Close</button>
         <input type="hidden" id="current-user-id" />
      </div>
      </div>
      </div>


       <div id="orderModal" style="display:none;">
        <!-- Loader -->
            <div id="loaderorder" style="display:none;">
                <div class="loader-container">
                    <div class="loader"></div>
                </div>
                <img class="loader-img" src="images/loading-buffering.gif" alt="Loading...">
            </div>
        <div>
            <div id="quizContent">
            </div>
            <button id="orderpopclose">Close</button>
        </div>
    </div>


<audio id="notificationSound" src="/audio/arpeggio-467.mp3" preload="auto"></audio>
<?php include("sessionFlash.php"); ?>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.mask/1.14.16/jquery.mask.js"></script>
<!-- Inject all users into JavaScript for client-side search -->
<script>
const allUsers = <?php echo json_encode($customUser); ?>;
</script>
<script>
document.addEventListener("DOMContentLoaded", function () {

   const mobileTabs = document.getElementById("tabs");

   if (mobileTabs) {
      mobileTabs.addEventListener("change", function () {
         // Hide all tabs first
         document.querySelectorAll(".uniqueTabClass").forEach(tab => tab.style.display = "none");

         // Show the selected tab content
         switch (this.value) {
            case "inbox":
               document.querySelector(".tab2").style.display = "block";
               break;
            case "New Patients":
               document.querySelector(".tab4").style.display = "block";
               break;
            case "Assigned Users":
               document.querySelector(".tab5").style.display = "block";
               break;
         }
      });
   }



 const newPatientTab = document.getElementById("newpatientTab");
    const chatBox = document.getElementById("chatboxnew");

    newPatientTab.addEventListener("click", function () {
      // Hide all tabs
      document.querySelectorAll(".uniqueTabClass").forEach(el => el.style.display = "none");

      // Show the .tab4 container if it exists
      const tab4 = document.querySelector(".tab4");
      if (tab4) {
        tab4.style.display = "block";
      }

      // Show chatbox if it exists
      if (chatBox) {
        chatBox.style.display = "block";
      }
    });

    const toggleBtn = document.getElementById("toggle-chat");
    if (toggleBtn) {
      toggleBtn.addEventListener("click", function () {
        const chatContent = document.getElementById("chat-contentnew");
        if (chatContent.style.display === "none") {
          chatContent.style.display = "block";
          this.innerText = "▲";
        } else {
          chatContent.style.display = "none";
          this.innerText = "▼";
        }
      });
    }



   document.querySelectorAll(".tabs .tab").forEach(tab => {
      tab.addEventListener("click", function () {
         // Hide all content tabs
         document.querySelectorAll(".uniqueTabClass").forEach(el => el.style.display = "none");

         // Remove active class from all tabs
         document.querySelectorAll(".tabs .tab").forEach(t => t.classList.remove("active"));

         // Activate current tab
         this.classList.add("active");

         // Show the corresponding tab content
         const targetTabSelector = this.getAttribute("data-redirecttab");
         const targetTab = document.querySelector(targetTabSelector);
         if (targetTab) {
            targetTab.style.display = "block";
         }
      });
   });
});





const userSearchInput = document.getElementById('userSearch');
const userSearchLoader = document.getElementById('userSearchLoader');
const userList = document.getElementById('userList');
const pagination = document.querySelector('.pagination'); // existing pagination block
userSearchInput.addEventListener('input', function () {
   const query = this.value.trim().toLowerCase();
   if (query === '') {
      // Restore original paginated view if search is cleared
      location.reload();
      return;
   }
   userSearchLoader.style.display = 'block';
   setTimeout(() => {
      const filtered = allUsers.filter(user =>
         user.name.toLowerCase().includes(query) ||
         user.email.toLowerCase().includes(query)
      );
      userList.innerHTML = '';
      pagination.style.display = 'none';
      if (filtered.length === 0) {
         userList.innerHTML = '<li>No users found.</li>';
      } else {
         filtered.forEach(user => {
            let bell = '';
            if ((user.fullBodyImage || user.identityVerificationImage || user.prescriptionImage || user.prescriptionApproved || user.represcriptionImage) && user.doc_reviewed_notification != '1') {
               bell = `<span class="faa-bounce animated bellIcon" data-uid="${user.id}"><i class="fa fa-bell"></i></span>`;
            }
            const html = `
               <li>
                  <h4>NAME: <a href="userdetails.php?ID=${user.id}" target="_blank">${user.name}</a></h4>
                  <p>Email: ${user.email} , State: ${user.state}</p>
                   <p>DOB: ${user.dob}</p>
                  ${bell}
               </li>`;
            userList.insertAdjacentHTML('beforeend', html);
         });
      }
      userSearchLoader.style.display = 'none';
   }, 200);
});
</script>
<script type="text/javascript">

function fetchorder(userId, email) {
    document.getElementById("orderModal").style.display = 'flex';

    $.ajax({
        url: 'ajax.php',
        type: 'POST',
        dataType: 'json',
        data: {
            action: 41,
            userId: userId,
            email: email
        },
        beforeSend: function () {
            $("#loaderorder").show();
        },
        success: function (response) {
            $("#loaderorder").hide();
            let html = ``;

            if (!response || Object.keys(response).length === 0) {
                console.log("Response is blank.");
                $("#quizContent").html("<p>No orders found.</p>");
                return;
            }

            Object.keys(response).forEach(orderKey => {
                const order = response[orderKey];

                if (order.result === "ERROR" || !order.message || !Array.isArray(order.message.data) || order.message.data.length === 0) {
                    console.warn("Invalid order data for:", orderKey);
                    return;
                }

                const orderData = order.message.data[0];
                const orderStatus = orderData.orderStatus || "Unknown";
                const fulfillments = orderData.fulfillments || [];
                const latestFulfillment = fulfillments[0] || {};

                const trackingNumber = latestFulfillment.trackingNumber || '';
                const company = latestFulfillment.shipCarrier || '';
                const status = latestFulfillment.status || '';
                const shipDate = latestFulfillment.dateShipped || '';

                const items = orderData.items || {};
                const fallbackImage = order.imageurl;

                Object.keys(items).forEach(itemKey => {
                    const item = items[itemKey];
                    let imageSrc = "images/default-image.jpg";
                    let altText = "Medication";

                    if (fallbackImage) {
                        imageSrc = fallbackImage;
                        altText = item.name || "Medication";
                    } else {
                        if (item.name.includes("Tirzepatide") && item.name.includes("Oral")) {
                            imageSrc = "images/oral-vial-tirz-sml-img.png";
                            altText = "Tirzepatide Oral";
                        } else if (item.name.includes("Tirzepatide")) {
                            imageSrc = "images/tirzepatide-injectable-image.png";
                            altText = "Tirzepatide";
                        } else if (item.name.includes("Semaglutide") && item.name.includes("Oral")) {
                            imageSrc = "images/oral-vial-sema-sml-img.png";
                            altText = "Semaglutide Oral";
                        } else if (item.name.includes("Semaglutide")) {
                            imageSrc = "images/sema-injectable-image.png";
                            altText = "Semaglutide";
                        }
                    }

                    // Subscription status
                    let subscriptionStatus = "Unknown";
                    if (item.purchaseStatus === "ACTIVE") {
                        subscriptionStatus = item.cancellationScheduled === "1" ? "Cancellation Scheduled" : "Active";
                    } else if (
                        item.purchaseStatus === "INACTIVE" ||
                        item.purchaseStatus === "CANCELLED" ||
                        item.cancellationScheduled === "1"
                    ) {
                        subscriptionStatus = "Cancelled";
                    } else {
                        subscriptionStatus = item.purchaseStatus || "Unknown";
                    }

                    // Billing countdown
                    let billedDaysText = '';
                    if (item.nextBillDate) {
                        const today = new Date();
                        const nextBill = new Date(item.nextBillDate);
                        const diffDays = Math.ceil((nextBill - today) / (1000 * 60 * 60 * 24));
                        billedDaysText = `<small>Billing in ${diffDays} day${diffDays !== 1 ? 's' : ''}</small>`;
                    }

                    html += `
                        <h2>Order Details</h2>
                        <div class="current-therapies">
                            <div class="therapy-card">
                                <img src="${imageSrc}" alt="${altText}" class="therapy-image" style="width: 100px; height: auto;" onerror="this.onerror=null; this.src='images/default-image.jpg';">
                                <div class="therapy-details">
                                    <strong>${item.name}</strong><br>
                                    <strong>Order ID: ${orderData.orderId}</strong><br>
                                    <strong>Order Status: ${orderStatus}</strong><br>
                                    <strong>Price: $${item.price}</strong><br>
                                    ${item.nextBillDate ? `<small>Next Payment: ${item.nextBillDate}</small><br>` : ""}
                                    ${trackingNumber ? `<small>Tracking Number: ${trackingNumber}</small><br>` : ""}
                                    ${company ? `<small>Carrier: ${company}</small><br>` : ""}
                                    ${status ? `<small>Status: ${status}</small><br>` : ""}
                                    <small><strong>Subscription:</strong> 
                                        <span style="font-weight: bold; color: ${subscriptionStatus === 'Cancelled' ? 'red' : subscriptionStatus === 'Cancellation Scheduled' ? 'orange' : 'green'}">
                                            ${subscriptionStatus}
                                        </span>
                                    </small><br>
                                    ${shipDate ? `<small>Shipped On: ${shipDate}</small><br>` : ""}
                                </div>
                                <div class="therapy-price">
                                    ${billedDaysText}
                                </div>
                            </div>
                        </div>
                    `;
                });
            });

            $("#quizContent").html(html);
        },
        error: function (xhr, status, error) {
            $("#loaderorder").hide();
            console.error("AJAX Error:", status, error);
            $("#quizContent").html("<p>Something went wrong while fetching the order.</p>");
        }
    });
}






function checkNotificationStatus() {
    $.ajax({
        url: 'notification_handler.php',
        method: 'GET',
        data: { action: 'check_dismissed' },
        dataType: 'json',
        success: function(response) {
            if (response.dismissed !== true) {
                $("#chatNotification").fadeIn();
            }
        },
        error: function(xhr, status, error) {
            console.error('Error checking notification status:', error);
            // Fallback: show notification if there's an error
            $("#chatNotification").fadeIn();
        }
    });
}
function dismissNotification() {
    $.ajax({
        url: 'notification_handler.php',
        method: 'POST',
        data: { action: 'dismiss' },
        dataType: 'json',
        success: function(response) {
            if (response.success) {
                console.log('Notification dismissed successfully');
            } else {
                console.error('Failed to dismiss notification:', response.error);
            }
        },
        error: function(xhr, status, error) {
            console.error('Error dismissing notification:', error);
        }
    });
}
function showNewMessageNotification(userName, count) {
   let box = $("#chatNotification");
   box.text(`${count} new message${count > 1 ? 's' : ''} from ${userName}`);
   box.fadeIn(300);
   setTimeout(() => {
      box.fadeOut(500);
   }, 4000);
}
   document.addEventListener("DOMContentLoaded", function () {
    const bellIcons = document.querySelectorAll('.bellIcon');
    bellIcons.forEach(function(bell) {
        bell.addEventListener('click', function () {
            const userId = this.dataset.uid; 
            this.classList.remove('animated');
            $.ajax({
                url: "ajax.php",
                method: "POST",
                data: {
                    action: 46,
                    userId: userId // send UID to the server
                },
                success: function(res) {
                    console.log("Server response:", res);
                    res = JSON.parse(res);
                    console.log(res.status);
                    if(res.status) {
                       window.location.reload();
                    }
                }
            });
        });
    });
});
 // Debounce function
  function debounce(func, delay) {
    let timeout;
    return function () {
      const context = this;
      const args = arguments;
      clearTimeout(timeout);
      timeout = setTimeout(() => func.apply(context, args), delay);
    };
  }
  // Search filter function with loader
  function filterUsers() {
    const loader = document.getElementById('userSearchLoader');
    loader.style.display = 'block';
    setTimeout(() => {
      const query = document.getElementById('userSearch').value.toLowerCase();
      const users = document.querySelectorAll('.user-info-details ul li');
      users.forEach(function (li) {
        const name = li.querySelector('h4').textContent.toLowerCase();
        const email = li.querySelector('p').textContent.toLowerCase();
        if (name.includes(query) || email.includes(query)) {
          li.style.display = '';
        } else {
          li.style.display = 'none';
        }
      });
      loader.style.display = 'none';
    }, 100); // simulate a tiny delay for smooth UX
  }
  // Attach debounced version to input event
  document.getElementById('userSearch').addEventListener('input', debounce(filterUsers, 300));
   $('.navbar-toggle').click(function() {
      $('.navbar-collapse').toggleClass('collapse');
   })
   let success = '<i class="fa fa-check-circle successColor"></i>';
   let error = '<i class="fa fa-times-circle errorColor"></i>';
   let snackbar = $('#snackbar');
   let snackbarText = $("#snackbar").find(".innerText");
   let snackbarIcon = $("#snackbar").find(".innerIcon");
   //$(".loaderContainer").show();
   Swal.fire({
   title: 'Profile loading...',
   allowOutsideClick: false,
   didOpen: () => {
      Swal.showLoading();
   }
});
   $(document).ready(function() {


       $("#orderpopclose").click(function(){
       document.getElementById("orderModal").style.display = 'none';
    });

     //...Close chatbox...........
                 $(document).on("click", "#close-chat", function (e) {
                     $("#chatboxnew").hide();
                 });
               document.getElementById("toggle-chat").addEventListener("click", function () {
               let chatContent = document.getElementById("chat-content");
               let chatInputContainer = document.getElementById("chat-input-container");
               if (chatContent.style.display === "none") {
                  chatContent.style.display = "block";
                  if (chatInputContainer) chatInputContainer.style.display = "flex";
                  this.textContent = "▲"; // Chat expanded
               } else {
                  chatContent.style.display = "none";
                  if (chatInputContainer) chatInputContainer.style.display = "none";
                  this.textContent = "▼"; // Chat collapsed
               }
            });
      checkForNewMessages();
     function checkForNewMessages() {
   $.ajax({
      url: 'ajax.php',
      method: "POST",
      data: { action: 99 },
      success: function (res) {
         try {
            res = JSON.parse(res);
         } catch (e) {
            console.error("Invalid JSON response:", res);
            return;
         }
         $("#chatNotificationContainer").empty(); // clear old notifications
         let hasNotifications = false;
         if (res.length > 0) {
            const audio = document.getElementById("notificationSound");
            if (audio) audio.play(); // 🔊 play sound
         }
         res.forEach(msgData => {
            if (msgData.is_dismissed === null || msgData.is_dismissed === 0) {
               let notif;
               // 🟢 Chat message notification
               if (msgData.type === 'chat') {
                  notif = $(`
                     <div class="chatNotification"
                          data-message="${msgData.message}"
                          data-user-id="${msgData.user_id}"
                          data-message-id="${msgData.id}"
                          style="background-color:#17a2b8; color:white; padding:10px 14px; margin-bottom:8px; border-radius:6px; cursor:pointer; font-size:14px;">
                        🟢 Message from <strong>Name: ${msgData.user_name}</strong>
                     </div>
                  `);
               }
               // 📋 Assignment notification
               else if (msgData.type === 'assignment') {
                  notif = $(`
                     <div class="assignmentNotification"
                          data-message="${msgData.message}"
                          data-user-id="${msgData.user_id}"
                          data-message-id="${msgData.id}"
                          style="background-color:#ffc107; color:#212529; padding:10px 14px; margin-bottom:8px; border-radius:6px; cursor:pointer; font-size:14px;">
                        📋 New Patient Assigned: <strong>Name: ${msgData.user_name}</strong>
                     </div>
                  `);
               }

               else if (msgData.type === 'purchase') {
                  notif = $(`
                     <div class="purchaseNotification"
                        data-message="${msgData.message}"
                        data-user-id="${msgData.user_id}"
                        data-message-id="${msgData.id}"
                        data-user-email="${msgData.email}" 
                        style="background-color:#dc3545; color:white; padding:10px 14px; margin-bottom:8px; border-radius:6px; cursor:pointer; font-size:14px;">
                     🛒 Repeat Purchase: <strong>Name: ${msgData.user_name}</strong>
                     </div>
                  `);
               }

               if (notif) {
                  notif.on("click", function () {
                     const user = $(this).data("user-id");
                     const messageId = $(this).data("message-id");
                     const msg = $(this).data("message");
                      const email = $(this).data("user-email");
                     Swal.fire({
                        title: msgData.type === 'chat'
         ? 'New Message'
         : msgData.type === 'assignment'
         ? 'Patient Assignment'
         : 'Repeat Purchase',
                        text: msg,
                        icon: msgData.type === 'chat'
         ? 'info'
         : msgData.type === 'assignment'
         ? 'success'
         : 'warning',
                        confirmButtonText: msgData.type === 'chat'
         ? 'View Chat'
         : msgData.type === 'assignment'
         ? 'OK'
         : 'View All Orders',
                        showCancelButton: false
                     }).then(result => {
                        $(this).fadeOut();
                        if (msgData.type === 'chat' && result.isConfirmed) {
                            $('#inboxTab').trigger('click'); // ✅ Switch to Inbox tab
                           $("#appendUsers").val(user).trigger("change");
                        }

                        if (msgData.type === 'purchase' && result.isConfirmed) {
                           fetchorder(user, email); // ✅ call the order modal
                        }

                         if (msgData.type === 'assignment' && result.isConfirmed) {
                           $('#assignedUsersTab').trigger('click'); // ✅ Switch to Assigned Patients tab
                        }

                        // AJAX dismiss
                        $.post("ajax.php", {
                           action: "dismiss_notification",
                           user_id: user,
                           message_id: messageId
                        });
                     });
                  });
                  $("#chatNotificationContainer").append(notif);
                  hasNotifications = true;
               }
            }
         });
         // 👁 Show chatbox only if there were notifications
         if (hasNotifications) {
            //$("#chatbox").show();
            $("#chatboxnew").show();
         }
      },
      error: function () {
         console.error("Failed to fetch notifications.");
      }
   });
}


// On click show full message (e.g. in modal or alert)
$("#chatNotification").on("click", function () {
   const msg = $(this).data("message");
   const user = $(this).data("userId");
   Swal.fire({
      title: 'New Message',
      text: msg,
      icon: 'info',
      confirmButtonText: 'View Chat',
      showCancelButton: true,
      allowOutsideClick: false,  // ✅ Prevent closing when clicking outside
      allowEscapeKey: false
   }).then(result => {
      if (result.isConfirmed) {
         // Optionally scroll to or load full chat UI
         $("#appendUsers").val(user).trigger("change"); // simulate selecting user
         //$("#chatNotification").fadeOut();
      }
// Hide notification and set localStorage flag
         $("#chatNotification").fadeOut();
         localStorage.setItem("notificationDismissed", "1");
         //dismissNotification();
     // Call backend to update MySQL
        const messageId = $(this).data("messageId"); // ✅ get from DOM
            $.post("ajax.php", {
               action: "dismiss_notification",
               user_id: user,
               message_id: messageId
            }, function (res) {
               console.log("Notification dismissed in DB:", res);
            });
   });
});
      // $(".loaderContainer").fadeIn();
      Swal.fire({
      title: 'Profile loading...',
      allowOutsideClick: false,
      didOpen: () => {
         Swal.showLoading();
      }
   });
      $.ajax({
         url: "ajax.php",
         method: "POST",
         data: {
            action: 12,
         },
         success: function(res) {
           console.log(res);
           res = JSON.parse(res);
           let html = `<option value="">Select the user</option>`;
           let appendUserForDeletion = ``;
           res.forEach(function(item) {
            html += `<option value='${item.id}'>${item.name} (${item.email})</option>`;
            appendUserForDeletion += `<label style="font-weight:bolder"><input type="checkbox" value="${item.id}" class="deleteUser"> ${item.email} &nbsp;&nbsp;</label>`
         })
           $("#appendUsers").html(html);
             // Initialize Select2 with search
               $("#appendUsers").select2({
                  placeholder: "Select a user",
                  allowClear: true,
                  width: '100%'
               });
           $("#appendAllUsers").html(appendUserForDeletion);
           Swal.close();
        }
     })
     
   });
   $("#updateUserAddress").click(function() {
      snackbarIcon.html(success);
      snackbarText.text("In progress");
      myFunction("In progress");
         let states = $('#state').val(); // This will be an array if multiple states are selected
         console.log(states);
         if (!states || states.length === 0) {
            myFunction("Please select at least one state.");
            return;
         }
         // Convert the array to a comma-separated string
         let statesString = states.join(',');
         $.ajax({
            url: "ajax.php",
            method: "POST",
            data: {
               action: 25,
               requestFor: 'profileUpdateAddress',
               state: statesString
            },
            success: function(res) {
               console.log(res);
               $("#myModal2").hide();
               snackbarText.text("Your state has been updated.");
               myFunction("Your state has been updated");
               // Update the displayed state information (assuming a placeholder element exists)
               $("#shipAddress").text(states.join(', '));
            },
            error: function() {
               myFunction("An error occurred while updating the state.");
            }
         });
      });
let previousChatCount = 0;
   $(document).on("change", "#appendUsers", function() {
      if ($(this).val()) {
         $("#viewNotes").fadeIn();
      } else {
         $("#viewNotes").fadeOut();
      }
      myFunction("Please wait");
      var mS = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'June', 'July', 'Aug', 'Sept', 'Oct', 'Nov', 'Dec'];
      var selectedUser = $("#appendUsers option:selected");
       var userName = selectedUser.text().trim();
      $.ajax({
         url: 'ajax.php',
         method: "POST",
         data: {
            action: 13,
            userId: $("#appendUsers option:selected").val()
         },
         success: function(res) {
            let chat = ``;
            res = JSON.parse(res);
            console.log(res);
            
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
   });
   function myFunction(msg) {
         // Get the snackbar DIV
      var x = document.getElementById("snackbar");
      if (msg) {
         $("#snackbar").text(msg);
      }
         // Add the "show" class to DIV
      x.className = "show";
         // After 3 seconds, remove the show class from DIV
      setTimeout(function() {
         x.className = x.className.replace("show", "");
      }, 3000);
   }
      // For showing the Chat modal :-
 $(document).on('click', '#compose-message-btn', function () {
    const selectedUser = $("#appendUsers").val();
    console.log("Selected user:", selectedUser);
    if (!selectedUser) {
        Swal.fire({
        icon: 'warning',
        title: 'No user selected',
        text: 'Please select a user before starting a chat.'
    });
    return;
    }
    $(".chatModal").slideDown();
});
   $(".closeChat").click(function() {
      $(".chatModal").slideUp();
   })
   $(".sendMessage").click(function(e) {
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
               userId: $("#appendUsers option:selected").val(),
               docid: '<?php echo $docid; ?>',
               action: 14
            },
            success: function(res) {
               res = JSON.parse(res);
               console.log("send message to user");
               console.log(res);
               if (res.status == 'success') {
                  $("#comment_comment").val('')
                  fetchChats();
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
               fetchChats($("#appendUsers option:selected").val());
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
            userId: $("#appendUsers option:selected").val()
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
   $(document).on("click", ".deleteChat", function() {
      var confirmed = confirm("Are you sure want to delete this text ? ");
      if (confirmed) {
         let id = $(this).attr('data-id');
         let self = $(this);
         myFunction("Please wait");
         $.ajax({
            url: "ajax.php",
            method: "POST",
            data: {
               action: 11,
               id: id
            },
            success: function(res) {
               self.parents(".chatRow").remove();
            }
         })
      }
   });

   $("#deleteUserBtn").click(function() {
      $("#deletionModal").slideDown();
   });
   $(document).on("click", ".deleteUser", function() {
      if ($(this).prop('checked')) {
         $(this).parent("label").addClass('deletedSelected');
      } else {
         $(this).parent("label").removeClass("deletedSelected");
      }
   });
   $(".closeDeletion").click(function() {
      $(this).parents(".modal_n").slideUp();
   });
   $("#deleteSelectedUsers").click(function() {
      let allDeletUsers = [];
      $(".deleteUser:checked").each(function() {
         allDeletUsers.push($(this).val());
      });
      if (allDeletUsers.length === 0) {
         myFunction("Must select atleast one user to delete.");
      } else {
         var conf = window.confirm("Are you sure want to delete ?\nOnce deleted , cannot be undone!");
         if (conf) {
            myFunction("Please wait...");
            $.ajax({
               url: "ajax.php",
               method: "POST",
               data: {
                  users: JSON.stringify(allDeletUsers),
                  docid: '<?php echo $docid; ?>',
                  action: 19
               },
               success: function(res) {
                  res = JSON.parse(res);
                  if (res.status == 'success') {
                     myFunction("Deleted!. Please wait...");
                     setTimeout(function() {
                        window.location.reload();
                     }, 1500);
                  } else {
                     myFunction(res.message);
                  }
                  console.log(res);
               }
            })
         }
      }
   });
     
   $("#viewQuestionaire").click(function() {
      $('#loader').show();
      console.log("questionaire");
      if (!$("#appendUsers").val()) {
         myFunction("Must select a user");
         return;
      }
      myFunction("Please wait...");
      let userId = $("#appendUsers option:selected").val();
      let oldText = $("#viewQuestionaire").text();
      let source = "<?php echo $usersource; ?>";
      console.log("source " + source);
         //$("#viewQuestionaire").text("Loading...");
      $.ajax({
         url: "ajax.php",
         method: "POST",
         data: {
            userId: userId,
            action: 20
         },
         success: function(response) {
               //User Data
            if (response.status === 'success') {
               var userHtml = '';
               if (response.message.message !== "No orders matching those parameters could be found") {
                  let html = ``;
                  let total = 0.00;
                  html += ``;
                  let orderDate = response.message.message.data[0].dateCreated.split(" ");
                  orderDate = orderDate[0];
                  $(".lastOrderDate").text(orderDate.replace(/-/g, "/"));
                  for (var x in response.message.message.data[0].items) {
                     html += `
                           <h3 class="title-3 text--bold text--uppercase  mb--large lastOrderProductName">
                                    Name: ${response.message.message.data[0].items[x].name}
                                 </h3>
                                 <h3 class="title-3 text--bold text--uppercase mb--large">
                                    Price: <span class="lastOrderTotal subTotalPrice">$${response.message.message.data[0].items[x].price}</span>
                                 </h3>
                     `;
                        //total += parseInt(response.message.message.data[0].items[x].price);
                  }
                     //$(".lastOrderTotal").html("$"+total.toFixed(2));
                  $("#appendLastOrderDetails").html(html);
               } else {
                     //$(".lastOrderProductName").text("Order is not placed yet.");
                  $(".lastOrderDate").text("Order is not placed yet.");
               }
               userHtml += `<p>Name: ${response.firstName} ${response.lastName}</p>`;
               userHtml += `<p>Email: ${response.email}</p>`;
               userHtml += `<p>Date Of Birth : ${response.dateOfBirth}</p>`;
               $('#userDetails').html(userHtml);
               if (response.uploadedId) {
                     // $('#user_id_img').attr('src', './uploads/' + response.uploadedId).show();
                     //  $('#user_id_img').attr('src', response.uploadedId).show();
                     // Fallback img src url
                  $('#user_id_img')
                  .attr('src', response.uploadedId)
                  .attr('onerror', "this.onerror=null;this.src='./api/uploads/' + this.src.split('/').pop();")
                  .show();
                     $('.errmsg').text('').hide(); // Ensure the h3 is hidden
                  } else {
                     console.log("No uploaded ID detected.");
                     $('#user_id_img').attr('src', '').hide(); // Hide the image
                     $('.errmsg').text('No ID uploaded').show(); // Set text and show the h3 element
                  }
                  // Start building the table HTML
                  var tableHtml = '<table class="styled-table"><thead><tr><th>Question</th><th>Answer</th></tr></thead><tbody>';
                            // Iterate over the data (outer keys are like 'q1', 'q2', etc.)
              
                //New logic to be implemented once everything is final
                  $.each(response.data, function(key, value) {
    // First block: Match question keys like Q1, Q2, Q3, etc.
                    let questionMatch = key.match(/^Q(\d+)$/);
                    if (questionMatch) {
        let questionNumber = questionMatch[1]; // Extract the question number
        let questionText = value; // The actual question text
        let answerKey = "A" + questionNumber; // Get corresponding answer key (e.g., "A1")
        let answer = response.data[answerKey] || "No answer provided"; // Get answer or default
        tableHtml += '<tr>';
        tableHtml += `<td>${questionText}</td>`;
        // Special check for Q17 (prescription image)
        if (questionText.includes("Do you have a picture of your current prescription?") && answer === "Yes") {
            let imageUrl = response.prescriptionImage || ""; // Ensure image is not undefined
            console.log("Final Image URL Used:", imageUrl);
            tableHtml += '<td class="hover-image" data-image="' + imageUrl +
            '" style="cursor: pointer; color: blue;">Yes</td>';
         } else {
            tableHtml += `<td>${answer}</td>`;
         }
         tableHtml += '</tr>';
      } else {
        // Second block: Check for q1, q2, q3, etc., with nested question objects
       let questionMatchNested = key.match(/^q(\d+)$/);
       if (questionMatchNested) {
            let questionNumber = questionMatchNested[1]; // Extract question number
            let questionText = Object.keys(value)[0]; // The actual question text (from nested object)
            let answer = value[questionText]; // The corresponding answer
            tableHtml += '<tr>';
            tableHtml += `<td>${questionText}</td>`;
            tableHtml += `<td>${answer}</td>`;
            tableHtml += '</tr>';
         }
      }
   });
// After looping through the data, append the table to the container
$('#appendQuestionaire').html(tableHtml); // Assuming you have a container for the table
tableHtml += '</tbody></table>';
                 // $('#appendQuestionaire').html(tableHtml);
                  // Open the modal once content is loaded
                  //openModal();
$('#loader').hide();
$(".regiet").slideDown();
} else {
                  alert(response.message); // Display the error message if no questionnaire is found
               }
            },
            error: function(xhr, status, error) {
               // Handle any AJAX errors
               alert("An error occurred while fetching the questionnaire. Please try again.");
               console.error("AJAX Error:", status, error);
            }
         });
   });
$(".closeQuestionaire").click(function() {
   $(".regiet").slideUp();
});
$("#updateDoctorName").click(function() {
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
   let dobval = new Date($("#dobvalue").val());
   let today = new Date();
   let age = today.getFullYear() - dobval.getFullYear();
   let monthDiff = today.getMonth() - dobval.getMonth();
   let dayDiff = today.getDate() - dobval.getDate();
         // Adjust age if the birthday hasn't occurred yet this year
   if (monthDiff < 0 || (monthDiff === 0 && dayDiff < 0)) {
      age--;
   }
   if (age < 18) {
      myFunction("Must be at least 18 years old");
      return false;
   }
        
   let name = $("#profName").text().split(" ");
   let firstName = $('#firstNameValue').val();
   let lastName = $('#lastNameValue').val();
   let dob = $('#dobvalue').val();
   let tempDob = dob;
   dob = new Date(dob);
   let month = dob.getMonth() + 1;
   if (month < 10)
   {
      month = month.toString();
      month = '0' + month;
   }
   let date = dob.getDate();
   if (date < 10)
   {
      date = date.toString();
      date = '0' + date;
   }
   dob = [dob.getFullYear(), month, date].join('-');
   console.log(firstName);
   $.ajax({
      url: "ajax.php",
      method: "POST",
      data: {
         action: 26,
         requestFor: 'profileUpdateName',
         firstName: firstName,
         lastName: lastName,
         dob: tempDob
      },
      success: function(res) {
         $("#myModal").hide();
         snackbarText.text("Your name and dob has been updated.");
         myFunction("Your name and dob has been updated.");
         let name = $("#profName").text(firstName + ' ' + lastName);
         let dobupdatedval = $("#dob").text(dob);
      }
   });
});
     
$(document).ready(function() {
   $(".tab").click(function() {
      $('.loader').fadeIn();
      $(".tab").each(function() {
         $(this).removeClass("active");
      });
      $(".uniqueTabClass").each(function() {
         $(this).hide();
      })
      $(this).addClass("active");
      $($(this).attr("data-redirecttab")).show();
            /* if($(this).attr("data-tab") == 'subscription'){
                        $(".loader").fadeOut();
                        snackbarIcon.html(success);
            } */
      if ($(this).attr('data-tab') == 'inbox') {
         $(".loader").fadeOut();
         snackbarIcon.html(success);
         snackbarText.text("Please wait");
         fetchChats();
      } else if ($(this).attr("data-tab") == "inbox") {
         $(".loader").fadeOut();
         snackbarIcon.html(success);
         snackbarText.text("In progress");
      }
           
   })
});
function setCustomerId(res) {
   console.log(res);
         //console.log(res.status_code);
         //res.object.shippingDetails = (JSON.parse(res.object.shippingDetails));
   if (res.status_code == 'tkn_exp') {
      snackbarIcon.html(error);
      snackbarText.text(res.message);
      myFunction(res.message);
      setTimeout(function() {
         window.location.href = "/logout.php";
      }, 2000)
   } else {
            //console.log("")
      $(".loader").fadeOut();
      let state = `${res.object.state}`;
      let tempAddress = state.trim();
      tempAddress = tempAddress.replace("null ,", '');
      tempAddress = tempAddress.replace(" ", "");
      $("#shipAddress").html(`${tempAddress.length == 0 ? 'N/A' : tempAddress}`);
      let fullName = null,
      companyName = null;
            
      $("#profName").html(res.object.firstName + " " + res.object.lastName);
            // $("#dob").html("<?= date("d/m/Y", strtotime($_SESSION['currentUserData']['dob'])); ?>");
      $("#dob").html(res.object.dateOfBirth);
   }
}
$(document).on("click", "#viewNotes", function() {
   const userId = $("#appendUsers").val(); // Get selected user ID
   if (userId) {
      viewNotes(userId); // Pass it to your function
   } else {
      alert("Please select a user first.");
   }
});
function viewNotes(userId) {
    document.getElementById("current-user-id").value = userId;
    fetch('ajax.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: `action=get_user_notes_doc&user_id=${userId}`
    })
    .then(res => res.json())
    .then(data => {
        const historyDiv = document.getElementById("note-history");
        const formatDate = (datetimeStr) => {
            const date = new Date(datetimeStr);
            const pad = (n) => n.toString().padStart(2, '0');
            const mm = pad(date.getMonth() + 1);
            const dd = pad(date.getDate());
            const yyyy = date.getFullYear();
            const hh = pad(date.getHours());
            const min = pad(date.getMinutes());
            return `${mm}:${dd}:${yyyy} ${hh}:${min}`;
        };
        historyDiv.innerHTML = data.length
            ? data.map(note => `
                <div style="border-bottom: 1px solid #ccc; margin-bottom: 5px;">
                    <strong>${note.added_by || 'Doctor'}:</strong> ${note.note}<br>
                    <small>${formatDate(note.created_at)}</small>
                </div>
            `).join('')
            : '<p>No notes yet.</p>';
        document.getElementById("notesModal").style.display = 'block';
    });
}
         function saveUserNote() {
         const userId = document.getElementById("current-user-id").value;
         const note = document.getElementById("new-note-input").value.trim();
         if (!note) {
    Swal.fire({
        icon: 'warning',
        title: 'Empty Note',
        text: 'Note cannot be empty.'
    });
    return;
}
         fetch('ajax.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: `action=save_user_note_doc&user_id=${userId}&note=${encodeURIComponent(note)}`
         })
         .then(res => res.text())
         .then(() => {
            document.getElementById("new-note-input").value = '';
            viewNotes(userId); // refresh notes
         });
         }
         function closeNoteModal() {
        document.getElementById("notesModal").style.display = 'none';
  document.getElementById("note-history").innerHTML = '';
document.getElementById("new-note-input").value = '';
         }
</script>
</body>
</html>