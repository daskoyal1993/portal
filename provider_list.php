<?php
// ini_set('display_errors', 1);
// error_reporting(E_ALL);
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

$currentPage = 'provider list'; // or 'about', set dynamically

// Load meta tags
$title       = $siteSettings['pages'][$currentPage]['title'] ?? $siteSettings['defaultMeta']['title'];
$description = $siteSettings['pages'][$currentPage]['description'] ?? $siteSettings['defaultMeta']['description'];
$keywords    = $siteSettings['pages'][$currentPage]['keywords'] ?? $siteSettings['defaultMeta']['keywords'];
$siteName    = $siteSettings['siteName'];
$logo        = $siteSettings['logo'];
$favicon     = $siteSettings['favicon'];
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
      <link rel="stylesheet" href="css/universal.css?99.87976">
      <!-- SweetAlert2 CDN -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
 
      <style>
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
        #doctorsTable {
           width: auto !important; /* Ensure the table fits within the container */
            border-collapse: collapse;
            font-size: 9px;
            text-align: left;
            table-layout: auto !important;
        }
        /* Table headers and cells */
        #doctorsTable th, #doctorsTable td {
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
        #doctorsTable_length + #doctorsTable_paginate{
            margin-bottom: 10px;
        }
        /* Enable text wrapping for the 3rd column (email column) */
        #doctorsTable td:nth-child(3) {
            white-space: normal; /* Allow text to wrap */
            word-wrap: break-word; /* Break long words if needed */
            word-break: break-word; /* Ensure long words break to fit the cell */
        }
    /* Enable text wrapping for the 3rd column (email column) */
        #doctorsTable td:nth-child(4) {
            white-space: normal; /* Allow text to wrap */
            word-wrap: break-word; /* Break long words if needed */
            word-break: break-word; /* Ensure long words break to fit the cell */
        }
        #doctorsTable th {
            background-color: #f1f1f1;
            color: #333;
        }
        /* Responsive adjustments */
        @media screen and (max-width: 768px) {
            #doctorsTable {
                font-size: 12px;
            }
            #doctorsTable th, #doctorsTable td {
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
#doctorsTable tbody tr:hover {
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
#editStatesModal .modal-content {
    position: fixed;
    top: 0;
    width: auto;
    height: auto;
    margin-left: auto;
    margin-right: auto;
    left: 0;
    right: 0;
    max-width: 300px;
    margin-top: 10%;
    padding: 10px;
    min-height: auto!important;
}
div#editStatesModal h2 {
    margin-top: 5px;
}
div#editStatesModal {
    background: #000000b0;
}
button#cancelStatesBtn,button#saveStatesBtn {
    border: None;
    background: #3498db;
    color: #fff;
    padding: 5px 10px 5px 10px;
    margin-top: 10px;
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
            <h1 class="primary-text">Provider Details</h1>
             <div class="table-container">
<table id="doctorsTable" class="display">
    <thead>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Assigned States</th>
            <th>Assigned Users</th>
            <th>Priority</th> <!-- New Column -->
            <th>Limit</th> <!-- New Column -->
            <th>Action</th> <!-- New Column -->
        </tr>
    </thead>
</table>
 </div>
<!-- Optional: Add some basic styling -->
<!--State Modal HTML -->
<div id="editStatesModal" class="modal" style="display: none;">
        <div class="modal-content">
            <h2>Edit States</h2>
            <form id="editStatesForm">
                <label for="statesSelect">Select States:</label>
                <select id="statesSelect" name="states" multiple="multiple" style="width: 100%;">
                    <!-- Options will be populated dynamically by JavaScript -->
                </select>
                <div class="modal-actions">
                    <button type="button" id="cancelStatesBtn">Cancel</button>
                    <button type="button" id="saveStatesBtn">Save</button>
                </div>
            </form>
        </div>
    </div>
   <?php
include('footer.php');
?>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<!-- SweetAlert2 CDN -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<!-- ✅ Replace with reliable Select2 CDN -->
<link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/css/select2.min.css" rel="stylesheet" />
<script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/js/select2.min.js"></script>
<script>
$(document).ready(function() {
    $('#doctorsTable').DataTable({
         autoWidth: false,
    //scrollX: true,
    ordering: false,
    paging: true,
    dom: 'B<"top"flp>rt<"bottom"ip><"clear">', // Corrected DOM layout
        "ajax": "ajax-doctors.php",
        "columns": [
            { "title": "ID" },
            { "title": "Name" },
            { "title": "Email" },
            { "title": "Assigned States" },
            { "title": "Assigned Users" },
             { "title": "Priority" },
             { "title": "Limit" }, 
             { "title": "Action" }
        ],
        drawCallback: function(settings) {
            // Re-bind the blur event after each redraw (pagination, sorting, etc.)
            $('.priority-input').off('blur').on('blur', function() {
                const doctorId = $(this).data('id');
                const newPriority = $(this).val();
                $.ajax({
                    url: 'update-priority.php',
                    type: 'POST',
                    data: { id: doctorId, priority: newPriority },
                    success: function(response) {
                        console.log(`Priority updated for doctor ID ${doctorId}`);
                    Swal.fire({
                      title: 'Success!',
                      text: 'Priority added successfully.',
                      icon: 'success',
                      confirmButtonText: 'OK'
                    }).then(() => {
                    location.reload(); // Refresh the page after clicking OK
                  });
                    },
                    error: function() {
                        alert('Failed to update priority.');
                    }
                });
            });
              $('.cap-input').off('blur').on('blur', function() {
                const doctorId = $(this).data('id');
                const newCap = $(this).val();
                $.ajax({
                    url: 'update-cap.php',
                    type: 'POST',
                    data: { id: doctorId, cap: newCap },
                    success: function(response) {
                        console.log(`Limit updated for doctor ID ${doctorId}`);
                    Swal.fire({
                      title: 'Success!',
                      text: 'Limit added successfully.',
                      icon: 'success',
                      confirmButtonText: 'OK'
                    }).then(() => {
                    location.reload(); // Refresh the page after clicking OK
                  });
                    },
                    error: function() {
                        alert('Failed to update priority.');
                    }
                });
            });
        // Handle assigned user count click (SweetAlert)
        $('.assigned-count').off('click').on('click', function() {
            const names = $(this).data('names');
            const formattedNames = names 
                ? `<div style="max-height:300px; overflow-y:auto; text-align:left; padding-right:10px;">
                    ${names.replace(/, /g, '<br>')}
                </div>`
                : 'No patients assigned.';
            Swal.fire({
                title: 'Assigned Patients',
                html: formattedNames,
                icon: 'info',
                width: 600  // Optional: Increase width for better readability
            });
        });
        }
    });
  $(document).on('click', '.delete-doctor', function () {
                        const $btn = $(this);
                        const doctorId = $btn.data('id');
                        if (!confirm("Are you sure you want to delete this provider? This action cannot be undone.")) {
                            return;
                        }
                        $.post('delete_doctor.php', { id: doctorId }, function (response) {
                            const res = JSON.parse(response);
                            if (res.status === 'success') {
                                $btn.closest('tr').remove(); // Remove the row from the table
                            } else {
                                alert('Failed to delete provider: ' + res.message);
                            }
                        }).fail(function () {
                            alert('Error deleting provider.');
                        });
                    });
 // Show input and save/cancel buttons when Edit is clicked
                        $(document).on('click', '.edit-email', function () {
                            const $td = $(this).closest('td');
                            $td.find('.email-text').hide();
                            $td.find('.edit-email').hide();
                            $td.find('.email-input, .save-email, .cancel-email').show();
                        });
                        // Cancel editing
                        $(document).on('click', '.cancel-email', function () {
                            const $td = $(this).closest('td');
                            const original = $td.find('.email-text').text().trim();
                            $td.find('.email-input').val(original);
                            $td.find('.email-text, .edit-email').show();
                            $td.find('.email-input, .save-email, .cancel-email').hide();
                        });
                        // Save editing
                        $(document).on('click', '.save-email', function () {
                            const $td = $(this).closest('td');
                            const newValue = $td.find('.email-input').val().trim();
                            const rowId = $td.closest('tr').data('id');
                             // Debug log
                        console.log('Saving email:', newValue, 'for doctor ID:', rowId);
                            $.post('update_doctor_field.php', {
                                id: rowId,
                                field: 'email',
                                value: newValue
                            }, function (response) {
                                $td.find('.email-text').text(newValue).show();
                                $td.find('.edit-email').show();
                                $td.find('.email-input, .save-email, .cancel-email').hide();
                                 if (response.status === "success") {
            location.reload(); // ✅ refresh page after update
        }
                            }).fail(function () {
                                alert('Failed to save email.');
                            });
                        });
                        // Edit name
                        $(document).on('click', '.edit-name', function () {
                            const $td = $(this).closest('td');
                            $td.find('.name-text').hide();
                            $td.find('.edit-name').hide();
                            $td.find('.name-input, .save-name, .cancel-name').show();
                        });
                        // Cancel name edit
                        $(document).on('click', '.cancel-name', function () {
                            const $td = $(this).closest('td');
                            const original = $td.find('.name-text').text().trim();
                            $td.find('.name-input').val(original);
                            $td.find('.name-text, .edit-name').show();
                            $td.find('.name-input, .save-name, .cancel-name').hide();
                        });
                        // Save name edit
                        $(document).on('click', '.save-name', function () {
                            const $td = $(this).closest('td');
                            const newName = $td.find('.name-input').val().trim();
                            const rowId = $td.closest('tr').data('id');
                            console.log (rowId);
                            $.post('update_doctor_field.php', {
                                id: rowId,
                                field: 'name',
                                value: newName
                            }, function (response) {
                                $td.find('.name-text').text(newName).show();
                                $td.find('.edit-name').show();
                                $td.find('.name-input, .save-name, .cancel-name').hide();
                                 if (response.status === "success") {
            location.reload(); // ✅ refresh page after update
        }
                            }).fail(function () {
                                alert('Failed to save name.');
                            });
                        });
                        //For State editing
                   const usStates = {
                    "AL": "Alabama", "AK": "Alaska", "AZ": "Arizona", "AR": "Arkansas",
                    "CA": "California", "CO": "Colorado", "CT": "Connecticut", "DE": "Delaware",
                    "FL": "Florida", "GA": "Georgia", "HI": "Hawaii", "ID": "Idaho",
                    "IL": "Illinois", "IN": "Indiana", "IA": "Iowa", "KS": "Kansas",
                    "KY": "Kentucky", "LA": "Louisiana", "ME": "Maine", "MD": "Maryland",
                    "MA": "Massachusetts", "MI": "Michigan", "MN": "Minnesota", "MS": "Mississippi",
                    "MO": "Missouri", "MT": "Montana", "NE": "Nebraska", "NV": "Nevada",
                    "NH": "New Hampshire", "NJ": "New Jersey", "NM": "New Mexico", "NY": "New York",
                    "NC": "North Carolina", "ND": "North Dakota", "OH": "Ohio", "OK": "Oklahoma",
                    "OR": "Oregon", "PA": "Pennsylvania", "RI": "Rhode Island", "SC": "South Carolina",
                    "SD": "South Dakota", "TN": "Tennessee", "TX": "Texas", "UT": "Utah",
                    "VT": "Vermont", "VA": "Virginia", "WA": "Washington", "WV": "West Virginia",
                    "WI": "Wisconsin", "WY": "Wyoming"
                };
                let selectedDoctorId = null;
               $(document).on('click', '.edit-states-btn', function () {
                selectedDoctorId = $(this).data('id');
                const currentStates = $(this).data('states')
                    .split(',')
                    .map(s => s.trim().toUpperCase());

                const $select = $('#statesSelect');
                $select.empty(); // Clear previous options

                for (const [abbr, name] of Object.entries(usStates)) {
                    const selected = currentStates.includes(abbr) ? 'selected' : '';
                    $select.append(`<option value="${abbr}" ${selected}>${name}</option>`);
                }

                // ✅ Destroy any existing Select2 instance first (important for repeated uses)
                if ($select.hasClass("select2-hidden-accessible")) {
                    $select.select2('destroy');
                }

                // ✅ Initialize Select2 only when modal is triggered
                $select.select2({
                    width: '100%',
                    placeholder: 'Select assigned states',
                    allowClear: true
                });

                $select.val(currentStates).trigger('change');

                $('#editStatesModal').show();
            });

                // Close the modal when cancel is clicked
                $('#cancelStatesBtn').on('click', function () {
                    $('#editStatesModal').hide();
                });
                // Save the updated states when save is clicked
                $('#saveStatesBtn').on('click', function () {
                    const newStates = $('#statesSelect').val(); // Array like ['NY', 'TX']
                    if (!selectedDoctorId || !newStates) return;
                    $.post('update_doctor_field.php', {
                        id: selectedDoctorId,
                        field: 'states',
                        value: newStates.join(',') // Send as comma-separated string
                    }, function (response) {
                        location.reload(); // Or update the table row manually
                    }).fail(function () {
                        alert('Failed to update states.');
                    });
                    // Hide the modal after saving
                    $('#editStatesModal').hide();
                });
});
</script>
</body>
</html>
