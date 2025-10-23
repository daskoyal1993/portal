<?php

// Start the session
session_start();
// Check if the user is logged in
if (!isset($_SESSION['isLoggedIn']) || $_SESSION['isLoggedIn'] != true) {
    $_SESSION['flashSession'] = json_encode(["type" => "error", "message" => "Please login first"]);
    header("Location: /login.php");
    exit();
}
// Check user role, redirect if role is 'doc'
if ($_SESSION['currentUserData']['role'] == 'doc') {
    $_SESSION['flashSession'] = json_encode(["type" => "error", "message" => "Only client has access."]);
    header("Location: /doctor.php");
    exit();
}

require_once 'config/config.php';

$currentPage = 'dashboard'; // or 'about', set dynamically

// Load meta tags
$title       = $siteSettings['pages'][$currentPage]['title'] ?? $siteSettings['defaultMeta']['title'];
$description = $siteSettings['pages'][$currentPage]['description'] ?? $siteSettings['defaultMeta']['description'];
$keywords    = $siteSettings['pages'][$currentPage]['keywords'] ?? $siteSettings['defaultMeta']['keywords'];
$siteName    = $siteSettings['siteName'];
$logo        = $siteSettings['logo'];
$favicon     = $siteSettings['favicon'];

// Handle AJAX deletion
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'delete_user') {
    $user_id = intval($_POST['user_id']);
    $response = [];
    // SQL to delete the user
    $sql = "DELETE FROM beluga_user_info WHERE id = ?";
    $stmt = $con->prepare($sql);
    $stmt->bind_param('i', $user_id);
    if ($stmt->execute()) {
        $response['success'] = true;
        $response['message'] = "User deleted successfully.";
    } else {
        $response['success'] = false;
        $response['message'] = "Failed to delete the user.";
    }
    echo json_encode($response);
    exit;
}


$result = $con->query("SELECT
    u.id,
    u.firstName AS patientFirstName,
    u.lastName AS patientLastName,
    u.password,
    u.docName,
    u.email,
    u.questionaire,
    u.state,
    u.visitId,
    u.userType,
    u.role,
    u.is_reviewed,
    u.updatesShippingAddress,
    u.beluga_submitted,
    u.nad_submitted,
    u.ed_submitted,
    u.source,
    ANY_VALUE(d.firstName) AS doctorFirstName,
    ANY_VALUE(d.lastName) AS doctorLastName,
    CONCAT(ANY_VALUE(d.firstName), ' ', ANY_VALUE(d.lastName)) AS assignedDoctor,
    GROUP_CONCAT(DISTINCT c.message ORDER BY c.createdAt DESC SEPARATOR ' || ') AS messages,
    GROUP_CONCAT(DISTINCT o.orderid ORDER BY o.orderid DESC SEPARATOR ', ') AS order_ids,
    -- Disqualified status and reasons
    CASE 
        WHEN da.email IS NOT NULL THEN 'Yes'
        ELSE 'No'
    END AS is_disqualified,
    ANY_VALUE(da.disqualified_reasons) AS disqualified_reasons
FROM
    beluga_user_info u
LEFT JOIN
    beluga_doctor_patient_assignments dpa ON u.id = dpa.patient_id
LEFT JOIN
    beluga_user_info d ON dpa.doctor_id = d.id
LEFT JOIN
    beluga_custom_doctor_chat c ON u.id = c.user_id
LEFT JOIN
    beluga_order_info o ON u.email = o.email
LEFT JOIN
    beluga_disqualify_answers da ON u.email = da.email
WHERE
    u.role = 'user'
GROUP BY
    u.id
ORDER BY
    u.updated_at DESC;
");
// id="user-row-<?php echo $res['id']; "
//....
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
?>
<!DOCTYPE html>
<html lang="en">
   <!--<![endif]-->
   <head data-hook="inside_head">
      <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
      <meta charset="utf-8">
      <title><?= htmlspecialchars($title) ?></title>
      <link rel="icon" type="image/png" href="<?= $favicon ?>" />
      <meta content="text/html; charset=UTF-8" http-equiv="Content-Type" />
      <meta content="width=device-width, initial-scale=1.0, maximum-scale=1" name="viewport">
      <link rel="stylesheet" media="screen" href="css/all-763e2950b6538ba8e9ddd08c5b39517461914946967901c80b78ed18b1771f33.css" />
      <link rel="stylesheet" media="all" href="css/account_management-0bfb9ab6801ab6c543ec322899943d45d2e752d56e04440de3fa87c2d8fca7a5.css" />
      <link rel="stylesheet" media="screen" href="css/default.manifest-da80439264e6caad7bd5b45e19e8562a183832cacaded6d15f0052163ce56157.css?v=3.23" />
      <!-- <link rel="stylesheet" media="screen" href="css/awesome-bootstrap-checkbox-327c65b6a064499ce828b39b29f4987d36831e8117a159c72571ecb05a7d77c4.css" /> -->
      <link rel="stylesheet" media="screen" href="css/popup.css?v=13.23" />
      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
      <!-- ✅ 1. jQuery (must be first) -->
<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<!-- ✅ 2. DataTables CSS -->
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.1/css/buttons.dataTables.min.css">
<!-- ✅ 3. DataTables JS -->
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<!-- ✅ 4. Buttons Extension -->
<script src="https://cdn.datatables.net/buttons/2.4.1/js/dataTables.buttons.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.html5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.print.min.js"></script>
<!-- ✅ 5. Export dependencies -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/pdfmake.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/vfs_fonts.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js"></script>
      <link rel="stylesheet" href="css/universal.css?29432359.32">
      <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">

      <!-- SweetAlert2 CDN -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
      <style>

       .toolbar-wrapper {
        display: flex;
        justify-content: center;  /* Center everything in the wrapper */
        align-items: center;
        flex-wrap: wrap;
        gap: 20px; /* Optional spacing between elements */
        }

        div.dataTables_filter {
        order: 2;
        }

        div.dt-buttons {
        order: 1;
        }

        div.dataTables_paginate {
        order: 3;
        }

        div.dataTables_wrapper .top {
        margin-bottom: 10px;
        }

        div.dataTables_wrapper .bottom {
        margin-top: 10px;
        }


        div.dataTables_length {
            order: 3;
        }


                /* Make the top bar flex */
        div.dataTables_wrapper .top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
        }

        /* Force the search box to appear before pagination */
        div.dataTables_wrapper .dataTables_filter {
            order: 1;
            margin-right: auto;
        }

        div.dataTables_wrapper .dataTables_length {
            order: 2;
            margin-left: 20px;
        }

        /* Optional: tidy up spacing */
        div.dataTables_wrapper .dataTables_filter label,
        div.dataTables_wrapper .dataTables_length label {
            margin-bottom: 0;
            white-space: nowrap;
        }



       .close-btn {
        position: absolute;
        top: 10px;
        right: 15px;
        font-size: 24px;
        color: #666;
        cursor: pointer;
        transition: color 0.3s ease;
        }

        .close-btn:hover {
        color: #e74c3c;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }
        table, th, td {
            border: 1px solid black;
        }
        th, td {
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #f2f2f2;
        }
        #members-portal .container,#members-portal{
            background: #fff !important;
        }
        #members-portal .account_mgmt_navbar .main-header {
            padding: 20px 0 20px!important;
        }
        .message { color: green; margin-bottom: 10px; }
        .error { color: red; margin-bottom: 10px; }
        .delete-btn { background-color: red; color: white; border: none; cursor: pointer; }
         .approve-btn { background-color: green; color: white; border: none; cursor: pointer; }
        #members-portal select{
          font-weight: normal;
        }
        @media(min-width: 768px){
          input[type='text'], input[type='email'], input[type='password'], input[type='tel'], input[type='url'], input[type='search'], input[type='date'], input[type='number'], textarea, select, option{
            padding: 5px 5px !important;
          }
        }
        @media(max-width:767px){
            .for-mobile-design{
                width: 100%;
                max-width: 90%;
                overflow: scroll;
                margin: 0 auto;
            }
            #members-portal .account_mgmt_navbar .main-header .nav.navbar-nav.navbar-right .nav-link{
            	color:#fff!important;
            }
            #members-portal .account_mgmt_navbar .main-header .navbar-toggle .icon-bar{
            	/*background: #fff;*/
            }
        }
        @media screen and (max-width: 640px) {
          .dataTables_wrapper .dataTables_length, .dataTables_wrapper .dataTables_filter{
            text-align: left !important;
          }
        }
        /* Modal container */
        /* Modal container */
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
        /* Modal content */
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
        /* Optional: Style the close button */
            #questionaireModal button,#orderModal button,#imageModal button {
            display: block;
            margin: 10px auto;
        }
        .prescription-img {
        max-width: 200px;
        border: 1px solid #ddd;
        border-radius: 5px;
        box-shadow: 2px 2px 5px rgba(0, 0, 0, 0.2);
        }
                    /* Modal Styling */
            .modalimg {
                display: none;
                position: fixed;
                z-index: 1000;
                left: 0;
                top: 0;
                width: 100%;
                height: 100%;
                background-color: rgba(0,0,0,0.7);
            }
            .modalimg-content {
                position: absolute;
                top: 50%;
                left: 50%;
                transform: translate(-50%, -50%);
                background: white;
                padding: 15px;
                border-radius: 10px;
            }
            .zoom-img {
                width: 100%;
                max-width: 500px;
                transition: transform 0.3s ease;
            }
            .zoom-img:hover {
                transform: scale(1.2);
            }
            .close {
                position: absolute;
                top: 10px;
                right: 15px;
                font-size: 20px;
                cursor: pointer;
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
            z-index: 1; /* Add a z-index if needed */
            left: 50%; /* Center the snackbar */
            bottom: 30px; /* 30px from the bottom */
        }
        /* Show the snackbar when clicking on a button (class added with JavaScript) */
        #snackbar.show {
            visibility: visible; /* Show the snackbar */
            /* Add animation: Take 0.5 seconds to fade in and out the snackbar.
            However, delay the fade out process for 2.5 seconds */
            -webkit-animation: fadein 0.5s, fadeout 0.5s 2.5s;
            animation: fadein 0.5s, fadeout 0.5s 2.5s;
        }
        #orderModal{
            flex-flow:column;
        }
        #loaderorder{
            justify-content: center;
            display: flex;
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
        /* #members-portal .member-information{
          overflow: scroll;
        } */
        /* General table styling */
        /* Container for the table */
        .table-container {
            /* overflow-x: hidden; */ /* Prevent horizontal scrolling */
            padding: 15px;
            margin: 20px 0;
            /*border: 1px solid #ddd;
             box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1); */
            background-color: #fff;
            border-radius: 5px;
        }
        /* Table styling */
        #userTable {
           width: auto !important; /* Ensure the table fits within the container */
            border-collapse: collapse;
            font-size: 9px;
            text-align: left;
            table-layout: auto !important;
        }
        /* Table headers and cells */
        #userTable th, #userTable td {
            padding: 9px;
            border: 1px solid #ddd;
            overflow: hidden;  /*Prevent content from overflowing */
            text-overflow: ellipsis;  /*Add ellipsis for overflowing text */
            white-space: wrap; /* Prevent text wrapping */
            padding-left: 6px;
            padding-right: 6px;
            font-size: 9px;
        }
        [data-label] button {
            background-color: none;
            border: none;
            background-color: #39A6FF;
            color: #fff;
            }
            .delete-btn {
            background-color: red !important;
            }
        #userTable_length + #userTable_paginate{
            margin-bottom: 10px;
        }
        /* Enable text wrapping for the 3rd column (email column) */
        #userTable td:nth-child(3) {
            white-space: normal; /* Allow text to wrap */
            word-wrap: break-word; /* Break long words if needed */
            word-break: break-word; /* Ensure long words break to fit the cell */
        }
        #userTable th {
            background-color: #f1f1f1;
            color: #333;
        }
        /* Responsive adjustments */
        @media screen and (max-width: 768px) {
            #userTable {
                font-size: 12px;
            }
            #userTable th, #userTable td {
                padding: 10px;
                white-space: normal; /* Allow text wrapping on smaller screens */
            }
        }
        /* Centered Loader Image */
        #loader {
            display: none; /* Hidden by default */
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            z-index: 9999;
            text-align: center;
        }
        .loader-img {
            width: 60px; /* Adjust the size of the loader */
            height: 60px;
        }
        .loader-text {
            font-size: 16px;
            color: #3498db;
            margin-top: 15px;
            font-weight: bold;
        }
        #members-portal .account_mgmt_navbar .main-header .navbar-toggle .icon-bar{
          background:#000;
        }
        .table-container{
        	overflow-y:scroll;
        }
    .table-container {
    display: block;
    justify-content: center;
    overflow-x: auto; /* Enables scroll if needed */
    margin: 0 auto;
    max-width: max-content; /* ensures it fits the content */
    -webkit-overflow-scrolling: touch; /* smooth scrolling on mobile */
        }
/* Optional: Make scrollbars smaller and cleaner */
.table-container::-webkit-scrollbar {
    height: 6px;
}
.table-container::-webkit-scrollbar-thumb {
    background: #888;
    border-radius: 4px;
}
.table-container::-webkit-scrollbar-thumb:hover {
    background: #555;
}
/*#userTable th, #userTable td {*/
/*    padding: 8px 12px;*/
/*    text-align: left;*/
/*    white-space: nowrap; */
/*}*/
#userTable tbody tr:hover {
    background-color: #dfd8f7;  /* You can change this to any color */
}
#members-portal .member-information{
    width: 100%;
    max-width: 1250px;
}
.table-container{
    padding:0;
}
#chatModal {
  display: none;
  position: fixed;
  max-height: 90vh;  /* Limit the height to 90% of the viewport */
overflow-y: auto;
  left: 0;
  top: 0;
  width: 100%;
  height: 100%;
  overflow: auto;
  background-color: rgba(0,0,0,0.6);
}
#chatModal-content {
  background-color: #fff;
  margin: 10% auto;
  padding: 20px 30px;
  border-radius: 10px;
  width: 90%;
  max-width: 600px;
  box-shadow: 0 5px 15px rgba(0,0,0,0.3);
  position: relative;
}
#ClosechatModal {
  color: #aaa;
  position: absolute;
  top: 10px;
  right: 15px;
  font-size: 24px;
  font-weight: bold;
  cursor: pointer;
}
#ClosechatModal:hover {
  color: #000;
}
.chat-table {
  width: 50%;
  border-collapse: collapse;
  margin-top: 15px;
}
.chat-table th,
.chat-table td {
  padding: 10px;
  border-bottom: 1px solid #ddd;
  text-align: left;
}
.chat-table th {
  background-color: #f2f2f2;
}
.note-input {
  width: 100%;
  padding: 6px;
  border: 1px solid #ccc;
  border-radius: 4px;
}
button.edit-note, button.save-note, button.cancel-note {
  margin-top: 4px;
  padding: 4px 8px;
  cursor: pointer;
}
 #chatModal .modal-content{
    max-width: 450px;
    margin-left: auto;
    margin-right: auto;
    height: 300px!important;
    margin-top: 0;
    min-height: auto!important;
    top:10%;
}
#chatModal{
    max-height: 100%;
}
#notesModal .modal-content{
    width: 100%;
    max-width:450px;
    margin: 10% auto;
    padding: 20px;
     background: #fff;
     border-radius: 10px;
     margin-top:0;
     top:10%;
     height: 300px!important;
     min-height: auto!important;
}
#notesModal {
  background: #000000a8;
}
.button-section button {
  background: none;
  border: none;
  background-color: #39A6FF;
  color: #fff;
}
.button-section{
    margin-top:10px;
}
#chatModal .table-responsive .chat-table{width:100%;    border: 0px;}
#chatModal .table-responsive .chat-table thead th{
    position: sticky;
    top: 0;
    z-index: 1;    border: 0px;
}
#notesModal .modal-content.flexx-columoff{height:400px !important; }
.modal-content.flexx-columoff{    flex-direction: inherit !important; }
.modal-content.flexx-columoff h3 {
    width: 100%;
    text-align: center;
}
#chatModal .modal-content {
    flex-wrap: inherit;
    max-width: 552px;
    padding-bottom: 9px;
}
#chatModal .modal-content{         max-width: 552px;   flex-wrap: inherit;}
@media screen and (min-width: 320px) and (max-width:1023px) {
 .modal-content.flexx-columoff{    flex-direction:column !important;}
#chatModal .modal-content .table-responsive{
        overflow-y: scroll;}
}
.custom-select {
    padding: 6px 12px;
    font-size: 14px;
    line-height: 1.5;
    color: #495057;
    background-color: #fff;
    border: 1px solid #ced4da;
    border-radius: 4px;
    outline: none;
    transition: border-color 0.2s ease-in-out, box-shadow 0.2s ease-in-out;
}
.custom-select:focus {
    border-color: #80bdff;
    box-shadow: 0 0 0 2px rgba(0, 123, 255, 0.25);
}

 .therapy-card {
    display: flex;
    align-items: flex-start;
    gap: 15px;
    margin-bottom: 15px;
    border: 1px solid #ddd;
    border-radius: 8px;
    padding: 10px;
    max-width: 100%; /* Prevents unnecessary stretching */
    box-sizing: border-box;
}

.therapy-image {
    width: 100px;
    height: auto;
    flex-shrink: 0;
    border-radius: 6px;
}

.therapy-details {
    flex: 1;
    min-width: 0; /* Allow text to shrink to fit available space */
}

/* .therapy-price {
    min-width: auto;
    max-width: 80px;
    text-align: right;
    white-space: nowrap;
} */


/* Responsive */
@media (max-width: 600px) {
    .therapy-card {
        flex-direction: column;
        align-items: flex-start;
    }

    .therapy-price {
        text-align: left;
        margin-top: 10px;
    }
}
      </style>
   </head>
<body class='one-col  users profile spree_users ' id="members-portal" data-hook="body">
<div class="for-sticky-footer">
         <div>
            <header id="header" data-hook>
               <style>
                  #header, #spree-header {
                    margin: 0px!important;
                    padding: 0px!important;
                  }
                  #spree-header {
                    margin-bottom: 20px!important;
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
                              <img class="logo-p" src="<?= $logo ?>" alt="logo" style="max-width:150px;">
                              <div class="nav-header-mobile flex-align-center">
                                 <img style="max-width: 100px;margin-left:1px;" class="logo-p-mobile" src="<?= $logo ?>" alt="logo">
                              </div>
                           </div>
                        </div>
                        <div class="collapse navbar-collapse" id="AmNavbar">
                           <ul class="nav navbar-nav navbar-right">
                              <li>
                                 <!-- <a class="nav-link" href="/new">Home</a> -->
                              </li>
                              <li class="show-t">
                                 <a class="nav-link" rel="nofollow" href="/sign-up-user.php">Add New User</a>
                              </li>
                              <li class="show-t">
                                 <a class="nav-link" rel="nofollow" href="/sign-up-provider.php">Add New Provider</a>
                              </li>
                              <li class="show-t">
                                 <a class="nav-link" rel="nofollow" href="/admin_dashboard.php">Assign Provider</a>
                                    <!--<a class="nav-link" rel="nofollow" href="javascript:void(0)">Assign Doctor</a>-->
                              </li>
                                <li class="show-t">
                                 <a class="nav-link" rel="nofollow" href="/provider_list.php">Provider List</a>
                              </li>
                                <li class="show-t">
                                 <a class="nav-link" rel="nofollow" href="/manage_medications.php">Manage Medication</a>
                              </li>
                              <li class="show-t">
                                 <a class="nav-link" rel="nofollow" href="/dashboard.php">User Details</a>
                              </li>
                              <li class="show-t">
                                 <a class="nav-link" rel="nofollow" data-method="delete" href="/logout.php">Sign Out</a>
                              </li>
                           </ul>
                        </div>
                     </div>
                  </div>
               </nav>
            </header>
            <h1 style="text-align:center;margin-bottom:20px;margin-top:30px;">User Details</h1>
            <div class="container" style="margin-top:20px;">
               <div class="row row-sm-no-padding for-mobile-design" data-hook>
                  <div id="content" class='col-sm-12 ' data-hook>
                     <div class="alert alert-success" style="display:none">Logged in successfully</div>
                     <div class="members-portal user-profile">
                        <section class="grid">
                           <div class="member-information">
                            <!-- <div style="margin-bottom: 15px;">
                                <label for="statusFilter" style="font-weight: 600; margin-right: 8px;">Filter Status:</label>
                                <select id="statusFilter">
                                    <option value="">All</option>
                                    <option value="Disqualified">Disqualified</option>
                                    <option value="Qualified">Qualified</option>
                                </select>
                            </div> -->
                                <div id="message" class="message"></div>
                                <?php if ($result->num_rows > 0): ?>
                           <div style="text-align: center;">
                                    <div class="table-container">
                                        <!-- <button onclick="exportToExcel()">Export to Excel</button> -->
                                        <table id="userTable">
                                            <thead>
                                                <tr>
                                                    <th>First Name</th>
                                                    <th>Last Name</th>
                                                    <th>Email</th>
                                                    <th>Status
                                                    <br>
                                                            <select id="statusFilter" style="margin-top: 5px;">
                                                            <option value="">All</option>
                                                            <option value="Disqualified">Disqualified</option>
                                                            <option value="Qualified">Qualified</option>
                                                            <option value="Incomplete">Incomplete</option>
                                                            </select>
                                                    </th>
                                                    <th>Order Ids</th>
                                                     <th>Order Type</th>
                                                    <th>Beluga Visitor Id</th>
                                                    <th>Questionnaire</th>
                                                    <th>Chat History</th>
                                                    <th>User Profile</th>
                                                    <th>Assigned Provider</th>
                                                    <!-- <th>Tracking Status</th> -->
                                                    <!-- <th>Shipment Information</th> -->
                                                    <th>Role</th>
                                                    <th>State</th>
                                                    <th>Note</th>
                                                    <!-- <th>Is Signup</th> -->
                                                    <th>Actions</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                            <?php while ($res = $result->fetch_assoc()):


                                            $orderIdsRaw = $res['order_ids'];
                                            $orderIds = array_filter(array_map('trim', explode(',', $orderIdsRaw))); // handles both single & multiple

                                            $allFulfillmentInfo = [];

                                            


                                                 $fullStateName = ($stateMap[($res['state'])]) ? $stateMap[($res['state'])] : "Unknown State";
                                                    // Decode the questionaire field (assuming it's JSON)
                                                    $questionaire = json_decode($res['questionaire'], true);
                                                    if (!empty($res['patientFirstName']) || !empty($res['patientLastName']) || !empty($res['email']) || !empty($res['docName']) || !empty($res['state'])) {
                                                        if($res['role'] != 'admin'){
                                                            // Set docName to "Dr. John" if it is "custom doctor"
            // if (trim(strtolower($res['docName'])) == 'custom doctor') {
            //     $res['docName'] = 'Dr. John';
            // }
                                               //$userstat = ($res['is_disqualified'] == 'Yes') ? 'Disqualified' : 'Qualified';
                                                if ($res['is_disqualified'] === 'Yes') {
                                                    $userstat = 'Disqualified';
                                                }  elseif (
                                                ($res['source'] === 'belugaquiz' && $res['beluga_submitted'] != 1) ||
                                                ($res['source'] === 'nadquiz' && $res['nad_submitted'] != 1) ||
                                                ($res['source'] === 'edquiz' && $res['ed_submitted'] != 1)
                                            ) {
                                                $userstat = 'Incomplete';
                                            } else {
                                                    $userstat = 'Qualified';
                                                }
                                                 $bgColor = 'transparent';
                                                $textColor = '#000000';
                                                if ($userstat == 'Disqualified') {
                                                    $bgColor = '#ff4d4d';
                                                    $textColor = '#ffffff';
                                                } elseif ($userstat == 'Incomplete') {
                                                    $bgColor = '#ffd966'; // light yellow
                                                    $textColor = '#000000';
                                                }
                                                $orderstat = ($res['source'] == 'belugaquiz') ? 'Weightloss' :
             (($res['source'] == 'edquiz') ? 'ED' : 'NAD');

                                            ?>
                                                <tr style="font-color:#fff;" id="user-row-<?php echo $res['id']; ?>" class="eachclssrow">
                                                    <td data-label="First Name"><?php echo $res['patientFirstName']; ?></td>
                                                    <td data-label="Last Name"><?php echo $res['patientLastName']; ?></td>
                                                    <td data-label="Email"><?php echo $res['email']; ?></td>
                                                   <td data-label="Status"
                                                    style="background-color: <?php echo $bgColor; ?>; color: <?php echo $textColor; ?>;">
                                                    <?php echo $userstat; ?>
                                                    <?php if ($userstat == 'Disqualified'): ?>
                                                        <button onclick="showReasonModal(`<?php echo htmlspecialchars($res['disqualified_reasons'], ENT_QUOTES); ?>`)"
                                                                style="margin-left: 10px; padding: 3px 8px; background: #ffffff; color: #ff4d4d; border: none; border-radius: 4px; cursor: pointer;">
                                                            View Reason
                                                        </button>
                                                        <span class="hidden-reason" style="display: none;"><?php echo htmlspecialchars($res['disqualified_reasons']); ?></span>
                                                    <?php endif; ?>
                                                </td>
                                                     <td data-label="Order Ids"><?php echo $res['order_ids']; ?>
                                                    <button onclick="fetchorder('<?=$res['id'] ?>', '<?=$res['email'] ?>')">View </button>
                                                    </td>
                                                    <td data-label="Order Type"><?php echo $orderstat; ?>
                                                    </td>
                                                    <td data-label="Beluga Visitor Id"><?php echo $res['visitId']; ?></td>
                                                    <td data-label="Questionnaire">
                                                        <?php if($res['role'] == 'user'){ ?>
                                                            <button onclick="fetchQuestionnaire('<?=$res['id'] ?>', '<?=$res['email'] ?>')">View </button>
                                                        <?php } ?>
                                                    </td>
                                                    <td data-label="Chat History">
                                                         <?php //if (!empty($res['messages'])){ ?>
                                                         <button onclick="openChatModal('<?= $res['email'] ?>', '<?= $res['userType'] ?>')">View Chat</button>
                                                        <?php //} ?>
                                                </td>
                                            <td data-label="pprofile">
                                             <?php if($res['role'] == 'user'){ ?>
                                                <button onclick="window.open('userdetails.php?ID=<?= $res['id'] ?>', '_blank')">
                                                    View
                                                </button>
                                             <?php } ?>
                                          </td>
                                                     <td data-label="Assigned Doctor"><?php echo $res['assignedDoctor']; ?></td>
                                                    
                                                    <!-- <td>
                                                    <?php if (!empty($allFulfillmentInfo)): ?>
                                                        <?php foreach ($allFulfillmentInfo as $info): ?>
                                                            <div class="shipment-block" style="margin-bottom: 10px;">
                                                                <strong>Order #<?= htmlspecialchars($info['orderId']) ?></strong><br>
                                                                Carrier: <?= htmlspecialchars($info['carrier']) ?><br>
                                                                Tracking #: <?= htmlspecialchars($info['trackingNumber']) ?><br>
                                                                Shipped: <?= !empty($info['shipDate']) && $info['shipDate'] !== 'Not Available'
                                                                    ? date('M d, Y', strtotime($info['shipDate']))
                                                                    : 'Not Available' ?>
                                                            </div>
                                                        <?php endforeach; ?>
                                                    <?php else: ?>
                                                        <em>No shipment data available</em>
                                                    <?php endif; ?>
                                                </td> -->

                                                    <td data-label="Role"><?php echo $res['role']; ?></td>
                                                    <td data-label="State"><?php echo $fullStateName; ?></td>
                                                   <td data-label="Notes">
                                                    <button onclick="viewNotes(<?= $res['id'] ?>)">📝 View/Add Notes</button>
                                                    </td>
                                                    <!-- <td data-label="Is Signup"><?php if($res['password'] == '') echo "No"; else echo "Yes"; ?></td> -->
                                                    <td data-label="Actions">
                                                        <?php if($res['role'] != 'admin'){ ?>
                                                            <!-- Delete User Button -->
                                                            <button class="delete-btn" onclick="deleteUser(<?php echo $res['id']; ?>)">Delete</button>
                                                        <?php } ?>
                                                    </td>
                                                </tr>
                                            <?php } }
                                            endwhile; ?>
                                            </tbody>
                                        </table>
                                    </div>
                                    </div>
                                    <!-- Pagination links -->
                                    <div style="margin-top: 20px;">
                                        <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                                            <a href="admin_dashboard.php?page=<?php echo $i; ?>" style="margin-right: 5px;"><?php echo $i; ?></a>
                                        <?php endfor; ?>
                                    </div>
                                <?php endif; ?>
                            </div>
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
                     <a href="privacy-policy.php" target="_blank">Privacy Policy</a>
                     <a href="terms-and-conditions.php" target="_blank">Terms &amp; Conditions</a>
                     <a href="faqs.php" target="_blank">FAQS</a>
                  </div>
               </div>
            </div>
         </div>
      </div>
<div class="regiet" style="display:none;position: fixed , top:0 , width : 100vw;z-index:99999999999">
   <section class="relative regiet_sec">
      <header class="header_top relative">
         <div class="header_in">
            <img alt="logo" class="logo_black" src="images/sine_up_logo_black.png" style="width:100px">
            <img alt="close" class="block cursor-pointer self-end closeQuestionaire" src="images/close_modal-d611ff7b10fcf836208f5d8ec34b49d3aa266922890ea14c9a6e9403c224a7af.svg">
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
            <?php if($usersource == 'sdalpha') { ?>
                 <?php echo " <tbody>";
                        echo "<tr><th>Question</th><th>Answer</th></tr>";
                        foreach ($questionaire as $questions) {
                            foreach ($questions as $question => $answer) {
                                echo "<tr>";
                                echo "<td>{$question}</td>";
                                echo "<td>";
                                if (is_array($answer)) {
                                    echo implode(', ', $answer);
                                } else {
                                    echo $answer;
                                }
                                echo "</td>";
                                echo "</tr>";
                            }
                        }
                        echo " <tbody>";
                  ?>
            <?php } else { ?>
                  <tbody>
                    <?php
                      $counter = 1;
                      foreach($questionaire as $key => $eachQuestion):
                        if($key == 'q1') continue;
                        $className = $counter % 2 == 1 ? 'bg-gray-100' : 'bg-white';
                        for($x = 1 ; $x <= 10 ; $x++):
                          if(!$eachQuestion['question'.$x]) {continue;}
                          $possibleAnswers = isset($eachQuestion['possibleAnswers'.$x]) && $eachQuestion['possibleAnswers'.$x] != '' ? explode("@@",$eachQuestion['possibleAnswers'.$x]) : [];
                    ?>
                         <tr class="<?=$className;?>">
                            <td width="40%" class="px-6 py-3 align-left align-top">
                               <?=$eachQuestion['question'.$x];?>
                            </td>
                            <td width="60%" class="px-6 py-3 align-left align-top">
                              <?php if((count($possibleAnswers) == 0 || $possibleAnswers == '') && !$eachQuestion['specificAnswer'.$x]): continue; ?>
                              <?php elseif((count($possibleAnswers) == 0 || $possibleAnswers == '') && $eachQuestion['specificAnswer'.$x]):
                              ?>
                              <h4 class="font-medium text-lg mb-2">Your answer</h4>
                               <ul class="list-disc pl-10 mb-2">
                                    <li><?=$eachQuestion['specificAnswer'.$x];?></li>
                               </ul>
                              <?php else:?>
                               <h4 class="font-medium text-lg mb-2">Answer Options</h4>
                               <ul class="list-disc pl-10 mb-2">
                                  <?php
                                  foreach($possibleAnswers as $k => $eachPossibleAnswer):
                                          if($eachPossibleAnswer != ''):
                                  ?>
                                    <li><?=$eachPossibleAnswer;?></li>
                                  <?php endif; endforeach;?>
                               </ul>
                              <?php endif;?>
                              <?php if($key == 'q8'):?>
                                <?php print_r($eachQuestion['specificAnswer1']);?>
                              <?php endif;?>
                              <?php if(count($possibleAnswers) != 0):?>
                               <h4 class="font-medium text-lg mb-2">Your Answer(s)</h4>
                               <ul class="list-disc pl-10">
                                  <?php $selectedAnswer =  $eachQuestion['selectedAnswer'.$x];
                                        $needle   = '@@';
                                        if (strpos($selectedAnswer, $needle) !== false):
                                            $selectedAnswer = explode("@@",$selectedAnswer);
                                        foreach($selectedAnswer as $eachSelection):
                                          if($eachSelection != ''):
                                  ?>
                                        <li>
                                           <?=$eachSelection;?>
                                        </li>
                                <?php
                                          endif;
                                        endforeach;
                                        else:
                                  ?>
                                  <li>
                                     <?=$eachQuestion['selectedAnswer'.$x] != '' ? $eachQuestion['selectedAnswer'.$x]: '';?>
                                  </li>
                                <?php endif;?>
                                <?php
                                for($specificCounter = 1; $specificCounter<=10 ; $specificCounter++):
                                          if($eachQuestion['specificAnswer'.$specificCounter] && $eachQuestion['specificAnswer'.$specificCounter] != ''):
                                ?>
                                            . <?=$eachQuestion['specificAnswer'.$specificCounter];?>
                                <?php
                                          endif;
                                        endfor;
                                  ?>
                               </ul>
                             <?php endif;?>
                            </td>
                         </tr>
                     <?php endfor;?>
                     <?php $counter++;endforeach;?>
                  </tbody>
            <?php } ?>
         </table>
      </div>
   </section>
</div>
   <?php
include('footer.php');
?>
    <div id="questionaireModal" style="display:none;">
        <!-- Loader -->
            <div id="loader">
                <div class="loader-container">
                    <div class="loader"></div>
                </div>
                <img class="loader-img" src="images/loading-buffering.gif" alt="Loading...">
                <!-- <div class="loader-text">Loading...</div> -->
            </div>
        <div>
            <h2>Questionnaire</h2>
            <div id="questionaireContent">
                <!-- The questionnaire data will be loaded here -->
            </div>
            <button onclick="closeModal()">Close</button>
        </div>

        <!-- Image Modal (Place it outside the questionnaireContent but inside the main modal) -->
            <div id="imageModal" class="modalimg">
                <div class="modal-content">
                <button onclick="closeModalImg()">Close</button>
                    <img id="modalImg" src="" alt="Prescription Image" class="zoom-img">
                </div>
            </div>
    </div>
    <!-- order status -->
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

<!-- Chat Modal -->
<div id="chatModal" class="modal">
  <div class="modal-content">
    <span id="ClosechatModal" class="close-btn material-icons" onclick="closeChatModal()">close</span>
    <h3>Chat History</h3>
    <div class="table-responsive">
    <table class="chat-table">
      <thead>
        <tr>
          <th>From</th>
          <th>Message</th>
          <th>Date</th>
        </tr>
      </thead>
      <tbody id="chatResponse">
      </tbody>
    </table>
</div>
  </div>
</div>
<div id="notesModal" class="modal" style="display:none;">
  <div class="modal-content flexx-columoff" style="">
    <h3>User Notes</h3>
    <div id="note-history" style="max-height: 300px; overflow-y: auto; margin-bottom: 10px;"></div>
    <textarea id="new-note-input" placeholder="Write a new note..." style="width:100%; height: 80px;"></textarea><br>
    <div class="button-section">
        <button onclick="saveUserNote()">💾 Save</button>
         <button onclick="closeNoteModal()">✖ Close</button>
    </div>
    <input type="hidden" id="current-user-id" />
  </div>
</div>
<!-- The actual snackbar -->
    <div id="snackbar"><span class="innerIcon"></span> <span class="innerText">Show Snackbar</span></div>
    <?php $con->close(); ?>
    <?php include("sessionFlash.php");?>
<script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.29.3/moment.min.js"></script>
<link rel="stylesheet" href="https://cdn.datatables.net/fixedheader/3.4.0/css/fixedHeader.dataTables.min.css">
<script src="https://cdn.datatables.net/fixedheader/3.4.0/js/dataTables.fixedHeader.min.js"></script>
<script>
function exportToExcel() {
    const wb = XLSX.utils.book_new();
    // Grab your table
    const ws = XLSX.utils.table_to_sheet(document.getElementById('userTable'), {
        raw: true
    });
    // Example: Bold headers + add style to each cell
    const range = XLSX.utils.decode_range(ws['!ref']);
    for (let C = range.s.c; C <= range.e.c; ++C) {
        const cell_address = { c: C, r: 0 }; // First row
        const cell_ref = XLSX.utils.encode_cell(cell_address);
        if (!ws[cell_ref]) continue;
        ws[cell_ref].s = {
            font: { bold: true, color: { rgb: "FFFFFF" } },
            fill: { fgColor: { rgb: "4472C4" } },
            alignment: { horizontal: "center" },
            border: {
                top: { style: "thin", color: { rgb: "000000" } },
                bottom: { style: "thin", color: { rgb: "000000" } },
                left: { style: "thin", color: { rgb: "000000" } },
                right: { style: "thin", color: { rgb: "000000" } },
            }
        };
    }
    // Add sheet and export
    XLSX.utils.book_append_sheet(wb, ws, "User Data");
    XLSX.writeFile(wb, "Portal_User_Data.xlsx");
}
</script>
<script>


function showReasonModal(reasonJson) {
    let formattedHtml = '';
    try {
        let reasons = JSON.parse(reasonJson);

        // Convert object to array if needed
        if (!Array.isArray(reasons)) {
            reasons = Object.values(reasons);
        }

        formattedHtml = '<div class="accordion" id="disqualifyAccordion" style="text-align: left;">';
        reasons.forEach((item, index) => {
            formattedHtml += `
                <div class="accordion-item" style="border: 1px solid #ddd; margin-bottom: 5px; border-radius: 5px;">
                    <h2 class="accordion-header" id="heading${index}">
                        <button class="accordion-button" type="button" style="background: #f1f1f1; font-weight: bold;"
                            data-bs-toggle="collapse" data-bs-target="#collapse${index}" aria-expanded="true" aria-controls="collapse${index}">
                            Q${index + 1}: ${item.question}
                        </button>
                    </h2>
                    <div id="collapse${index}" class="accordion-collapse collapse" aria-labelledby="heading${index}" data-bs-parent="#disqualifyAccordion">
                        <div class="accordion-body">
                            <strong style="display: block; font-size: 16px; margin-bottom: 4px;">Answer:</strong>
                            <span style="font-weight: bold; font-size: 17px;">${item.answer}</span>
                        </div>
                    </div>
                </div>
            `;
        });
        formattedHtml += '</div>';
    } catch (e) {
        formattedHtml = '<p style="color:red;">Invalid format for disqualification reason.</p>';
    }

    Swal.fire({
        title: 'Disqualification Reason',
        html: formattedHtml,
        icon: 'info',
        width: '600px',
        confirmButtonText: 'Close',
        confirmButtonColor: '#ff4d4d',
        didOpen: () => {
            document.querySelectorAll('.accordion-button').forEach(btn => {
                btn.addEventListener('click', function () {
                    const target = document.querySelector(this.dataset.bsTarget);
                    const expanded = this.getAttribute('aria-expanded') === 'true';
                    this.setAttribute('aria-expanded', !expanded);
                    target.classList.toggle('show');
                });
            });
        }
    });
}


document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.view-messages-btn').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var messages = this.getAttribute('data-messages');
            var user = this.getAttribute('data-user');
            document.getElementById('modalUserName').textContent = "Messages for " + user;
            document.getElementById('modalMessages').textContent = messages;
            document.getElementById('messageModal').style.display = 'block';
        });
    });
});

 function viewNotes(userId) {
    document.getElementById("current-user-id").value = userId;

                fetch('ajax.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                    body: `action=get_user_notes_cs&user_id=${userId}`
                })
                .then(res => res.json())
                .then(data => {
                    const historyDiv = document.getElementById("note-history");
                    historyDiv.innerHTML = data.length
                        ? data.map(note => {
                            const dateObj = new Date(note.created_at);
                            const month = String(dateObj.getMonth() + 1).padStart(2, '0');
                            const day = String(dateObj.getDate()).padStart(2, '0');
                            const year = dateObj.getFullYear();
                            const dateOnly = `${month}-${day}-${year}`;
                            const timeOnly = dateObj.toTimeString().split(':').slice(0, 2).join(':'); // HH:MM

                            return `
                                <div style="border-bottom: 1px solid #ccc; margin-bottom: 5px;">
                                    <strong>${note.added_by || 'Support'}:</strong> ${note.note}<br>
                                    <small>${dateOnly} ${timeOnly}</small>
                                </div>
                            `;
                        }).join('')
                        : '<p>No notes yet.</p>';

                    document.getElementById("notesModal").style.display = 'block';
                });
            }
function saveUserNote() {
  const userId = document.getElementById("current-user-id").value;
  const note = document.getElementById("new-note-input").value.trim();
  if (!note) return alert("Note cannot be empty.");
  fetch('ajax.php', {
    method: 'POST',
    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
    body: `action=save_user_note&user_id=${userId}&note=${encodeURIComponent(note)}`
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
$(document).ready(function() {
     if ($.fn.DataTable.isDataTable('#userTable')) {
        // $('#userTable').DataTable().clear().destroy();
    }
   var table = $('#userTable').DataTable({
    autoWidth: false,
    //scrollX: true,
    ordering: false,
    paging: true,
    // dom: 'B<"top"flp>rt<"bottom"ip><"clear">', // Corrected DOM layout
    dom: 'B<"top toolbar-wrapper"fp>rt<"bottom"pi><"clear">',


    buttons: [
        'copy', 'csv', 'pdf',
          {
                  text: 'Excel',     // Your custom button label
                  className: 'custom-excel-btn',
                  action: function (e, dt, node, config) {
                        exportToExcel();        // Call your custom export function
                  }
               }
    ],
         //scrollX: true,
         //fixedHeader: true,
        // responsive: true,
       initComplete: function () {
    this.api().columns([5, 10, 12]).every(function () {
        var column = this;
        var select = $('<br><select><option value="">All</option></select>')
            .appendTo($(column.header()))
            .on('change', function () {
                var val = $.fn.dataTable.util.escapeRegex($(this).val());
                column.search(val ? '^' + val + '$' : '', true, false).draw();
            });
        // Use column().data().each but remove HTML tags and hidden spans
        column.nodes().to$().each(function () {
            var textOnly = $(this).clone()        // clone the element
                .find('.hidden-reason').remove().end()  // remove the span with hidden reason
                .text().trim();                    // get only visible text
            if (textOnly && select.find('option[value="' + textOnly + '"]').length === 0) {
                select.append('<option value="' + textOnly + '">' + textOnly + '</option>');
            }
        });
    });
},
        "columnDefs": [
            { "orderable": false, "targets": [2, 3, 4, 5, 6, 7, 8] } // Disable sorting for the specified columns
        ]
    });
$.fn.dataTable.ext.search.push(function(settings, rowData, dataIndex){
  if (settings.nTable.id !== 'userTable') return true;
  const selected = $('#statusFilter').val().toLowerCase().trim();
  if (!selected) return true;
  const cellNode = table.cell(dataIndex, 3).node();
  // ✅ Extract only the pure status text, ignoring child elements like buttons
  const statusText = $(cellNode).clone()        // clone the <td>
                            .children()          // select all children
                            .remove()            // remove them
                            .end()               // go back to the <td>
                            .text().toLowerCase().trim();  // get only the visible text
  return statusText === selected;
});
// 3. Redraw the table whenever the dropdown changes
$('#statusFilter').on('change', function(){
  table.draw();
});
    //....order popup close...#orderpopclose
    $("#orderpopclose").click(function(){
       document.getElementById("orderModal").style.display = 'none';
    });
});
</script>
<script>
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
                   const productName = (item.name || "").toLowerCase();
                    const excludedTerms = ["membership", "mwl"];
                    if (excludedTerms.some(term => productName.includes(term))) {
                        return; // Skip excluded items
                    }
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

  function fetchQuestionnaire(userId, email) {
    $('#loader').show();
    $('#questionaireContent').hide();
    openModal();

    $.ajax({
        url: 'ajax.php',
        type: 'POST',
        dataType: 'json',
        data: {
            action: 20,
            userId: userId,
            email: email
        },
        success: function(response) {
            if (response.status === 'success') {
                console.log(response);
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
                $('#tableContainer').html(tableHtml);
                $('#loader').hide();
                $('#questionaireContent').show();
                $('#questionaireContent').html(tableHtml);

                let hideModalTimeout;
                $(document).on('mouseenter', '.hover-image', function () {
                    let imgSrc = $(this).data('image');
                    if (imgSrc) {
                        clearTimeout(hideModalTimeout);
                        $('#modalImg').attr('src', imgSrc).stop(true, true).css({
                            opacity: 0,
                            top: '50px'
                        }).show().animate({
                            opacity: 1,
                            top: '60px'
                        }, 300);
                    }
                });

                $(document).on('mouseleave', '.hover-image', function () {
                    hideModalTimeout = setTimeout(function () {
                        $('#imageModal').animate({
                            opacity: 0,
                            top: '70px'
                        }, 300, function () {
                            $(this).hide();
                        });
                    }, 5000);
                });

                $(document).on('click', '.close', function () {
                    clearTimeout(hideModalTimeout);
                    $('#imageModal').stop(true, true).hide();
                });

                openModal();
            } else {
                alert(response.message);
                $('#loader').hide();
            }
        },
        error: function(xhr, status, error) {
            $('#loader').hide();
            alert("An error occurred while fetching the questionnaire. Please try again.");
            console.error("AJAX Error:", status, error);
            console.log("Raw response:", xhr.responseText);
        }
    });
}
function openChatModal(email, role) {
    // Clear old chat
    // $("#chatResponse").html(`<tr><td colspan="4">Loading...</td></tr>`);
    // Show the modal
    document.getElementById('chatModal').style.display = 'block';
    // Determine user type
    const userType = (role === "customuser") ? "customuser" : "belugauser";
    fetchChats(email, userType); // pass email to fetchChats
}
function closeChatModal() {
    document.getElementById('chatModal').style.display = 'none';
}
function fetchChats(email, userType){
          var mS = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'June', 'July', 'Aug', 'Sept', 'Oct', 'Nov', 'Dec'];
           if (userType === "customuser") {
               console.log(userType);
            $.ajax({
              url: 'ajax.php',
              method: "POST",
              data: { action: 45, email: email },
              success: function(res) {
                renderChats(JSON.parse(res), mS, 'Custom');
              }
            });
          }
            if (userType === "belugauser") {
                $.ajax({
                  url: 'ajax.php',
                  method: "POST",
                  data: { action: 46 },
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
    $("#chatResponse").html(`<tr><td>No chats available</td></tr>`);
  }
                  }
                });
              }
         }
         function renderChats(res, monthStrings, sourceType) {
            // Remove all previously rendered chat rows (including "Chat is empty")
                $("#chatResponse .chatRow").remove();
              let chat = ``;
              if (res.length === 0) {
            // If chat is empty and no previous chat rows exist, show empty message
            if ($("#chatResponse").children().length === 0) {
              chat += `<tr class="chatRow chat-empty"><td>Chat is empty (${sourceType}).</td></tr>`;
            }
          }
            else {
              res.forEach(function(item) {
                

                let dateObj = new Date(item.date);
                let month = String(dateObj.getMonth() + 1).padStart(2, '0');
                let day = String(dateObj.getDate()).padStart(2, '0');
                let year = dateObj.getFullYear();
                let hours = String(dateObj.getHours()).padStart(2, '0');
                let minutes = String(dateObj.getMinutes()).padStart(2, '0');

                let formattedDateTime = `${month}-${day}-${year} ${hours}:${minutes}`;


                if (item.textedBy !== 'Doctor') {
                  chat += `
                    <tr class="chatRow">
                       <td><div class="pl-5">${item.sentBy}</div></td>
                       <td>${item.message}</td>
                       <td class="text-right" style="min-width: 80px;">${formattedDateTime}</td>
                    </tr>`;
                } else {
                  chat += `
                    <tr style="background-color:lightgray" class="chatRow" id="${item.id}">
                       <td><div class="pl-5">${item.sentBy}</div></td>
                       <td>${item.message}</td>
                       <td class="text-right" style="min-width: 80px;">${formattedDateTime}</td>
                    </tr>`;
                }
              });
            }
              $("#chatResponse").append(chat); // append for both sets, or use .html() to replace
            }
    function openModal() {
        document.getElementById("questionaireModal").style.display = 'flex';  // Show the modal
    }
    function closeModal() {
        document.getElementById("questionaireModal").style.display = 'none';  // Hide the modal
        $('#questionaireContent').html('');
    }
    function closeModalImg() {
        let hideModalTimeout; // global timer variable
        document.getElementById("imageModal").style.display = 'none';  // Hide the modal
        clearTimeout(hideModalTimeout); // cancel any scheduled hide
    }
    // Close modal if clicked outside the modal content (optional)
    window.onclick = function(event) {
        var modal = document.getElementById('questionaireModal');
        if (event.target === modal) {
            closeModal();
        }
    }
    $('.navbar-toggle').click(function(){
    	$('#AmNavbar').toggleClass('collapse')
    })
     let success = '<i class="fa fa-check-circle successColor"></i>';
                     let error   = '<i class="fa fa-times-circle errorColor"></i>';
                     let snackbar = $('#snackbar');
                     let snackbarText = $("#snackbar").find(".innerText");
                     let snackbarIcon = $("#snackbar").find(".innerIcon");
                      function myFunction() {
                       // Get the snackbar DIV
                       var x = document.getElementById("snackbar");
                       // Add the "show" class to DIV
                       x.className = "show";
                       // After 3 seconds, remove the show class from DIV
                       setTimeout(function(){ x.className = x.className.replace("show", ""); }, 3000);
                     }
    function deleteUser(userId) {
            if (confirm("Are you sure you want to delete this user?")) {
                $.ajax({
                    url: 'dashboard.php',
                    type: 'POST',
                    data: { action: 'delete_user', user_id: userId },
                    success: function(response) {
                        const res = JSON.parse(response);
                        if (res.success) {
                            // Display success message
                            snackbarText.text(res.message);
                            snackbarIcon.html(success);
                            myFunction();
                            //$("#message").text(res.message).removeClass("error").addClass("message");
                            // Remove the row dynamically
                            $(`#user-row-${userId}`).remove();
                        } else {
                            // Display error message
                            snackbarText.text(res.message);
                            snackbarIcon.html(error);
                            myFunction();
                            //$("#message").text(res.message).removeClass("message").addClass("error");
                        }
                    },
                    error: function() {
                        $("#message").text("An error occurred. Please try again.").removeClass("message").addClass("error");
                    }
                });
            }
        }
                function approveAddress(button) {
                  const userEmail = button.getAttribute('data-id');
                  const shippingAddress = button.getAttribute('data-address');
                    var addressParts = shippingAddress.split(',');
                   var street = addressParts[0].trim();
                   var city = addressParts[1].trim();
                   var state = addressParts[2].trim();
                   var zip = addressParts[3].trim();
                   var country = addressParts[4].trim();
                  if (!confirm("Are you sure you want to approve this address?")) return;
                  $.ajax({
                    url : "ajax.php",
                    method : "POST",
                    data : {
                        action: 38,
                        requestFor: 'adressupdate',
                        street: street,
                        city: city,
                        state: state,
                        country: country,
                        zip: zip,
                        email:userEmail
                    },
                    success : function(res){
                       console.log(res);
                       button.disabled = true;
                     button.innerText = "Approved";
                    }
                 });
                }
    

</script>
</body>
</html>
