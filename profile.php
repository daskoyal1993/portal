<?php
   session_start();
   if(!isset($_SESSION['isLoggedIn']) || $_SESSION['isLoggedIn'] != true){
      $_SESSION['flashSession'] = json_encode(["type" => "error", "message" => "Please login first"]);
      header("Location: "."/new/login.php");
      exit();
   }

   if($_SESSION['currentUserData']['role'] == 'doc'){
      $_SESSION['flashSession'] = json_encode(["type" => "error", "message" => "Only client have the access."]);
      header("Location: "."/new/doctor.php");
      exit();
   }

   if ($_SESSION['currentUserData']['role'] == 'admin') {
        $_SESSION['flashSession'] = json_encode(["type" => "success", "message" => "Welcome back, Admin!"]);
        header("Location: /new/dashboard.php");
        print_r($_SESSION['currentUserData']);
        exit();
    }
      // echo "<h3 style='color:white'> <pre>";
      // print_r($_SESSION);
      // echo "</h3></pre>";
      // exit;
     $email = $_SESSION['currentUserData']['email'];
     $server = "###";
     $user   = "####";
     $pass   = "####";
     $db     = "####";

     $con = mysqli_connect($server,$user,$pass,$db);

     if(!$con){
      echo mysqli_error($con);
      exit;
     }
     $query="SELECT * FROM `user_info` WHERE `email`='".$email."'";
     $res = mysqli_fetch_assoc(mysqli_query($con,$query));
     $questionaire = json_decode($res['questionaire'],true);
     
     $currentUserState = $res["state"];
     $usersource = $res["source"];
     //...
      $docquery = "SELECT * FROM `user_info`
             WHERE `id` != ".$_SESSION['currentUserData']['id']."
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
     
// ?>
<!DOCTYPE html>
<html lang="en">
   <!--<![endif]-->
   <head data-hook="inside_head">
      <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
      <meta charset="utf-8">
      <title>My Account - Saxum Durum</title>
      <link rel="icon" type="image/png" href="images/favicon.png?v=2.43" />
      <meta content="text/html; charset=UTF-8" http-equiv="Content-Type" />
      <meta content="width=device-width, initial-scale=1.0, maximum-scale=1" name="viewport">
      <link rel="stylesheet" media="screen" href="css/all-763e2950b6538ba8e9ddd08c5b39517461914946967901c80b78ed18b1771f33.css" />
      <link rel="stylesheet" media="all" href="css/account_management-0bfb9ab6801ab6c543ec322899943d45d2e752d56e04440de3fa87c2d8fca7a5.css" />
      <link rel="stylesheet" media="screen" href="css/default.manifest-da80439264e6caad7bd5b45e19e8562a183832cacaded6d15f0052163ce56157.css?v=3.23" />
      <!-- <link rel="stylesheet" media="screen" href="css/awesome-bootstrap-checkbox-327c65b6a064499ce828b39b29f4987d36831e8117a159c72571ecb05a7d77c4.css" /> -->

      <link rel="stylesheet" media="screen" href="css/popup.css?v=13.23" />
      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">

      <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
      <script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.29.3/moment.min.js"></script>
   </head>
   <body class='one-col  users profile spree_users ' id="members-portal" data-hook="body">
      <style type="text/css">
        .loader{

          position: absolute;
          width: 72%;
          left: 183px;
          height: 89%;
          background: white;
          opacity: 0.7;
          z-index:9999;
        }

         input[type='text'], input[type='number'], select, input[type='email'], input[type='tel'], input[type='password'], textarea, input[type='date'] {
         padding-left: 3px;
         color: #333;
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


         /* The Modal (background) */
        .modal {
          display: none; /* Hidden by default */
          position: fixed; /* Stay in place */
          z-index: 1; /* Sit on top */
          left: 0;
          top: 0;
          width: 100%; /* Full width */
          height: 100%; /* Full height */
          overflow: auto; /* Enable scroll if needed */
          background-color: rgb(0,0,0); /* Fallback color */
          background-color: rgba(0,0,0,0.4); /* Black w/ opacity */
        }

        /* Modal Content/Box */
        .modal-content {
          background-color: #fefefe;
          margin: 15% auto; /* 15% from the top and centered */
          padding: 20px;
          border: 1px solid #888;
          width: 80%; /* Could be more or less, depending on screen size */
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

        .chatModal{
          display: none;
        }
        #members-portal .compose-message-modal .modal-body{
         border-top: 0!important;
         border-bottom: 0!important;
        }
        @media (max-width: 1024px){
         #members-portal .compose-message-modal__close {

                top: 0;
            }
            #members-portal #cancelSurveyModal.userSurveyModal .close.x{
               top: 0;
            right: 0;
            }
            .loader{
               left: 0;
               width: 100%;
            }
        }

        @media (max-width: 360px) {
         .progress-bar-steps, .refill-bar{
            justify-content: space-around;
         }
         ul.refill-bar li {
                font-size: 8px;
            }
        }

        @media (max-width: 992px){
         .field-row{
            flex-flow: column;
         }
         .field-row div{
            text-align: left!important;
         }

        }

        /*.members-portal-progress-bar-indicator{
         width: 66%;
         background: rgb(49, 152, 246);
        }*/

        @media screen and (min-width:768px) and (max-width:1090px)  {
         #members-portal .account_mgmt_navbar .main-header{
            display: block;
            position: relative;
            padding-top: 20px;
         }
         .members-portal-progress-bar{
            width: 100%;
         }
         .show-t{
            right: 0;
            top: 11%;
            position: absolute!important;
            width: auto!important;
         }
         .show-t a {
            text-align: right!important;
         }
         .navbar-header div img.logo-p {
                max-width: 100px;
            }

            #members-portal .account_mgmt_navbar
            .main-header .nav.navbar-nav.navbar-right .nav-link{
               font-size: 15px;
            }
            .navbar-header{
               margin-bottom: 20px;
            }

        }

        @media(max-width:767px){

             #snackbar{
                 left:0;
                 right:0;
                 margin:0 auto;
                 width:100%;
                 max-width:300px;
             }

         }
         #CCMonthYear, #dobvalue{
               -webkit-appearance: none;
            }
      </style>
      <div class="loaderContainer" style="display: none;">

            <div style="background: #000;position: fixed ; top : 0 ; left:0 ; width : 100vw;height : 100vh;z-index:999999;justify-content: center;align-items: center;display:flex;">
                  <img src="./images/sine_up_logo.png?v=1.6" height="1000" width="1000" style="width:150px;height:auto;">
            </div>
      </div>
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
                              <img class="logo-p" src="images/sine_up_logo.png" alt="logo">
                              <div class="nav-header-mobile flex-align-center">
                                 <img style="max-width: 100px;margin-left:1px;" class="logo-p-mobile" src="images/sine_up_logo.png" alt="logo">
                              </div>
                           </div>
                        </div>
                        <div class="row pb">
                           <div class="members-portal-progress-bar">
                              <div class="members-portal-progress-bar-location">
                                 <input type="hidden" name="members-progress" id="progress-bar-refill" />
                                 <div class="progress-status refill">
                                    <ul class="refill-bar">
                                       <li class="steps" id="step1">
                                          Order Processed
                                          <img class="blue-check-mark" src="images/progress-bar-check.svg?v=1" style="position: absolute;top: -40px;display: block;right: 35%;z-index: 20;display:none;">
                                       </li>

                                       <li class="steps" id="step2" style="display:none">
                                          <!-- <img class="red-check-mark" src="images/denied_circle.svg" alt="red-check-mark" style="display:none" data-toggle="tooltip" title="Your payment was declined. Please update your payment information by clicking on your Profile tab."> -->

                                       Order Processed</li>

                                       <li class="steps" id="step3">
                                          Order Filled & Shipped
                                          <img class="blue-check-mark" src="images/progress-bar-check.svg?v=1" style="position: absolute;top: -40px;display: block;right: 35%;z-index: 20;display:none;">
                                       </li>

                                       <li class="steps" id="step4">Delivered

                                          <img class="blue-check-mark" src="images/progress-bar-check.svg?v=1" style="position: absolute;top: -40px;display: block;right: 35%;z-index: 20;display:none;">
                                       </li>

                                       <li class="steps" id="step5" style="display:none" >


                                       Delivered
                                       </li>
                                       
                                    </ul>
                                 </div>
                                 <div class="members-portal-progress-bar-indicator">
                                 </div>
                              </div>
                           </div>
                        </div>
                        <div class="collapse navbar-collapse" id="AmNavbar">
                           <ul class="nav navbar-nav navbar-right">
                              <li>
                                 <a class="nav-link" href="/">Home</a>
                              </li>
                              <li class="show-t">
                                 <a class="nav-link" rel="nofollow" data-method="delete" href="/new/logout.php">Sign Out</a>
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
                                 <a class="tab active" data-remote="true" href="javascript:void(0)" data-redirecttab=".tab1" data-tab="subscription" id="mySubscription">
                                 <span class="tab__text"> My Subscription</span>
                                 </a>
                                 <a class="tab" data-tab="inbox" data-remote="true" href="javascript:void(0)" data-redirecttab=".tab2" id="inboxTab">
                                    <span class="tab__text">
                                       Inbox
                                    </span>
                                 </a>
                                 <a class="tab" data-tab="profile" data-remote="true" href="javascript:void(0)" data-redirecttab=".tab3" id='profileTab'>
                                 <span class="tab__text">Profile</span>
                                 </a>
                                 <a class="tab" data-tab="order_history" data-remote="true" href="javascript:void(0)" data-redirecttab=".tab4" id="orderHistoryTab">
                                 <span class="tab__text">Order History</span>
                                 </a>
                              </nav>
                              <div class="mobile-nav">
                                 <div class="select__container">
                                    <select name="tabs" id="tabs" class="select__input" data-url="/users/95959/tab">
                                       <option value="subscription">My Subscription</option>
                                       <option value="inbox">Inbox</option>
                                       <option value="profile">Profile</option>
                                       <option value="order_history">Order History</option>
                                    </select>
                                    <div class="select__icon">
                                       <img src="images/chevron-down.png" alt="chevron-down" />
                                    </div>
                                 </div>
                              </div>
                              <div class="loader" style="display: none"></div>
                              <div class="member-information__content tab1 uniqueTabClass" >
                                 <div class="member-information__top subscription-tab">
                                    <div class="member-information__left">
                                       <h2 class="title-2 mb--small">
                                          Current Medication and Strength
                                       </h2>
                                       <h3 class="title-3 text--bold text--uppercase  mb--large lastOrderProductName">
                                          Loading...
                                       </h3>
                                       <h2 class="title-2 mb--small" style="display: none">
                                          Shipping Plan
                                       </h2>
                                       <h3 class="title-3 text--bold text--uppercase" style="display: none">
                                          Loading...
                                       </h3>
                                    </div>
                                    <div class="member-information__right regular_order ">
                                       <a class="order-product-btn button text--uppercase mb--small" data-order-summary-path="/tooltips/order_summary" data-order-validation-path="/tooltips/order_validation" data-valid="false" href="/checkout">ORDER NOW</a>
                                       <p class="credits body text--bold">
                                          <!-- Credits: +$0.00 -->
                                       <div class="mb-tooltip question grey" style="display: none">
                                          <div class="mb-tooltip__message">
                                             <p class="mb-tooltip__text">Error with order, please contact customer service.</p>
                                          </div>
                                       </div>
                                       </p>
                                    </div>
                                 </div>
                                 <div class="member-information__bottom subscription-tab ">
                                    <div class="member-information__left">
                                       <h2 class="title-2 mb--small " >
                                          <span class="translation_missing" title="translation missing: en.spree.subscription_tab.recent_order">Recent Order</span>:
                                       </h2>
                                       <h3 class="title-3 text--bold text--uppercase mb--large">
                                          Date Processed: <span class="lastOrderDate">Loading...</span> <br>
                                          Order Total: <span class="lastOrderTotal">$0.00</span>
                                       </h3>
                                       <div class="member-information__mobile-order mb--small false">
                                          <h3 class="title-1 text--bold text--small text--uppercase mb--small">
                                             My subscription actions:
                                          </h3>
                                          <a class="order-product-btn button text--uppercase mb--small"  href="https://na4.docusign.net/Member/PowerFormSigning.aspx?PowerFormId=a3705499-4237-47d4-a935-b75f14dec7fe&env=na4&acct=ed548cb7-f050-4152-b2eb-6e9622c5b561&v=2">ORDER NOW</a>
                                       </div>
                                    </div>
                                    <div class="member-information__right ">
                                       <a data-remote="true" href="javascript:void(0)" id="requestPrescription">
                                          <div class="icon-with-text mb--regular">
                                             <div class="icon">
                                                <img class="request" src="images/change.svg" alt="change" />
                                             </div>
                                             <span>Request Prescription Change</span>
                                          </div>
                                       </a>
                                       <div id="resume-subscription" class="icon-with-text mb--regular" data-url="/tooltips/resume_subscription" style="display: none">
                                          <div class="icon">
                                             <img class="resume" src="images/resume.svg" alt="pause" />
                                          </div>
                                          <span>
                                          Resume Subscription
                                          </span>
                                       </div>
                                       <a href="javascript:void(0)" class="viewInvoice">
                                          <div class="icon-with-text">
                                             <div class="icon">
                                                <img class="eye" src="images/eye.svg" alt="view" />
                                             </div>
                                             <span><span class="translation_missing" title="translation missing: en.spree.subscription_tab.view_receipt">View Receipt</span></span>
                                          </div>
                                       </a>
                                    </div>
                                 </div>
                              </div>
                              <div class="member-information__content tab2 uniqueTabClass" style="display:none">
                                 <div class="member-information__top inbox-tab">
                                    <div class="member-information__left">
                                       <h2 class="title-1 uppercase text--bold">
                                          secure message archive
                                          <!-- <span class="inbox-badge ml">1</span> -->
                                       </h2>
                                       <div class="table-container">
                                          <table class="table border-lightgray">
                                             <tbody id='chatResponse'>
                                             </tbody>
                                          </table>
                                       </div>
                                    </div>
                                    <div class="member-information__right">
                                       <button id="compose-message-btn" class="modal-btn button uppercase" data-url="/tooltips/compose_message">
                                       compose message
                                       </button>
                                       <p class="body">
                                          Responses from your doctor will show up in your secure member’s portal.
                                       </p>
                                       <br>
                                       <p class="body">
                                          Responses from Customer Care will go to your email address on file.
                                       </p>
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
                                       <button id="showId" type="button" class="btn btn-primary btn-sm" style="width: auto;"><span class="ui-button-text">Show ID</span></button>
                                       <div class="profile-tab__image" style="display: none">
                                        <?php
                                          if(!$_SESSION['currentUserData']['uploadedId'] || empty($_SESSION['currentUserData']['uploadedId'])):
                                        ?>
                                          <p>No ID found. Please try again later</p>
                                        <?php else:
                                        ?>
                                          <img class="profile-tab__user-id img-responsive" id="profId" src="./uploads/<?=$_SESSION['currentUserData']['uploadedId'];?>" alt="Photo1" style="display: block">
                                        <?php endif;?>
                                       </div>
                                       <div class="profile-tab__updateID mb--regular">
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
                                                Shipping Address
                                             </h4>
                                             <p class="profile-tab__info-body" id="shipAddress">
                                                402 kalye court<br>
                                                mount juliet Tennessee, 37122
                                             </p>
                                          </div>
                                          <div class="profile-tab__info-item desktop" style="display: none">
                                             <a class="link shippingAddressEdit" data-remote="true" href="javascript:void(0)">Edit</a>
                                          </div>
                                          <div class="profile-tab__info-item prescription mobile">
                                             <h4 class="title-4 text--bold uppercase">
                                                Your Prescription
                                             </h4>
                                             <p class="body mb--small expireDate">
                                                Expires: 04/05/2023
                                             </p>
                                          </div>
                                          <div class="profile-tab__info-item questionnaire mobile">
                                             <a href="javascript:void(0)" class="view_questionaire">
                                                <div class="icon-with-text">
                                                   <div class="icon">
                                                      <img class="eye" src="images/eye.svg" alt="eye">
                                                   </div>
                                                   <span class="text--small">View My Questionnaire</span>
                                                </div>
                                             </a>
                                          </div>
                                       </div>
                                    </div>
                                    <div class="profile-tab__payment-info">
                                       <div class="profile-tab__header">
                                          <h2 class="title-1 text--bold uppercase">Payment Info</h2>
                                          <a class="link ccEdit" data-remote="true" href="javascript:void(0)">Edit</a>
                                       </div>
                                       <div class="profile-tab__card-list mb--regular">
                                          <h4 class="title-4 text--bold uppercase mb--regular">
                                             Card
                                          </h4>
                                          <label for="credit_card" class="checkbox__label mb--regular">
                                          <span>
                                          XXXX-XXXX-XXXX-<span id="last4">3776</span><br>
                                          <span id="cardmonth">4</span>/<span id="cardyear">2023</span> <span id="postalCode1" style="display: none !important">37122</span>
                                          </span>
                                          </label>
                                       </div>
                                       <h4 class="title-4 text--bold uppercase">
                                          Your Prescription
                                       </h4>
                                       <p class="body mb--small expireDate">
                                          Expires: 04/05/2023
                                       </p>
                                       <a  href="javascript:void(0)" class="view_questionaire" >
                                          <div class="icon-with-text">
                                             <div class="icon">
                                                <img class="eye" src="images/eye.svg" alt="eye">
                                             </div>
                                             <span class="text--small">View My Questionnaire</span>
                                          </div>
                                       </a>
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
                                             <input type="hidden" value="94711" name="user[user_demographic_attributes][id]" id="user_user_demographic_attributes_id">                <input type="hidden" name="skip_address_lookup[true]" id="skip_address_lookup_true">
                                          </form>
                                       </div>
                                       <a class="modal-btn link text--small mb--regular changePasswordBtn" data-remote="true" href="javascript:void(0)">Change Password</a>
                                       <a class="link text--small" data-toggle="modal" data-target="#cancelSurveyModal" href="javascript:;">Cancel Account</a>
                                    </div>
                                 </div>
                                 <div class="modal fade userSurveyModal in" id="cancelSurveyModal" tabindex="-1" role="dialog" style="display: none; z-index:9999999999999999999999999999">
                                            <div class="modal-dialog modal-lg" role="document">
                                              <div class="modal-content">
                                                <div class="form-container">
                                                  <button class="close x closeModal" data-dismiss="modal">×</button>
                                                  <h1 class="title-1 text--bold">    Please let us know why you are cancelling your account</h1>
                                                  <p class="subtitle">Choose one</p>

                                                  <form action="/users/deactivate" accept-charset="UTF-8" method="post"><input name="utf8" type="hidden" value="✓"><input type="hidden" name="authenticity_token" value="w8qZjF0wHytmwT69BkozB/bO6BSQGsRXy8OL+p4NeOdgswJKngZBs4W1xkWfAFDqPULL93XxU6Xl4kPRPhOuKQ==">
                                                    <input type="hidden" id="reasonValue" value="">
                                                      <div class="modal-body">
                                                        <div class="mr-top-10">
                                                          <b class="sub-question">Saxum Durum Ready™ works great, but...</b>
                                                              <div class="">
                                                                <input type="radio" name="cancellation_reason" id="cancellation_reason_165" value="Product works but infrequent sex" required="required" class="non_commentable checkbox__input reasonBox">
                                                                <label for="cancellation_reason_165" class="checkbox__label">Sex is infrequent for a subscription right now</label>
                                                              </div>
                                                              <div class="">
                                                                <input type="radio" name="cancellation_reason" id="cancellation_reason_166" value="Product works but too expensive " required="required" class="non_commentable checkbox__input reasonBox">
                                                                <label for="cancellation_reason_166" class="checkbox__label">It's too expensive for a subscription</label>
                                                              </div>
                                                              <div class="parentContainer">
                                                                <input type="radio" name="cancellation_reason" id="cancellation_reason_167" value="Product works great other" required="required" class="non_commentable checkbox__input hasChild reasonBox">
                                                                <label for="cancellation_reason_167" class="checkbox__label">Other; I'll subscribe when my situation changes</label>
                                                                <textarea class="childText textboxChild" placeholder="Type your reason" style="width: 100%;display: none"></textarea>
                                                              </div>
                                                              <b class="sub-question">I will not order again because...</b>
                                                              <div class="parentContainer">
                                                                <input type="radio" name="cancellation_reason" id="cancellation_reason_168" value="Product didn't work, side effects" required="required" class="non_commentable checkbox__input reasonBox">
                                                                <label for="cancellation_reason_168" class="checkbox__label">I had some side effects and don't want to continue with this medication</label>
                                                              </div>
                                                              <div class="parentContainer">
                                                                <input type="radio" name="cancellation_reason" id="cancellation_reason_169" value="Product didn't work, didn't speak to Doctor" required="required" class="non_commentable checkbox__input">
                                                                <label for="cancellation_reason_169" class="checkbox__label reasonBox">It didn't work; I've already messaged my Saxum Durum doctor to try a different strength/formulation</label>
                                                              </div>
                                                              <div class="parentContainer">
                                                                <input type="radio" name="cancellation_reason" id="cancellation_reason_170" value="Product didn't work, didn't speak to Customer Care" required="required" class="non_commentable checkbox__input reasonBox">
                                                                <label for="cancellation_reason_170" class="checkbox__label">It didn't work; I was not contacted by Customer Care</label>
                                                              </div>
                                                              <div class="parentContainer">
                                                                <input type="radio" name="cancellation_reason" id="cancellation_reason_171" value="Not satisfied with Doctor" required="required" class="commentable checkbox__input reasonBox hasChild">
                                                                <label for="cancellation_reason_171" class="checkbox__label">I am not satisfied with the service provided by my Saxum Durum doctor</label>
                                                                  <div class="mr-top-10 commentable_field hidden">
                                                                    <label class="commentable_label" for="cancellation_reason_comment">Please explain</label>
                                                                    <textarea name="cancellation_reason_comment" id="cancellation_reason_comment" class="form-control required textboxChild" required="required" rows="2" maxlength="200" disabled=""></textarea>
                                                                  </div>
                                                              </div>
                                                              <div class="parentContainer">
                                                                <input type="radio" name="cancellation_reason" id="cancellation_reason_172" value="Didn't like taste" required="required" class="non_commentable checkbox__input reasonBox">
                                                                <label for="cancellation_reason_172" class="checkbox__label">I didn't like the taste</label>
                                                              </div>
                                                              <div class="parentContainer">
                                                                <input type="radio" name="cancellation_reason" id="cancellation_reason_173" value="Didn't like sublingual medication" required="required" class="non_commentable checkbox__input reasonBox">
                                                                <label for="cancellation_reason_173" class="checkbox__label">Sublingual medication is not for me</label>
                                                              </div>
                                                              <div class="parentContainer">
                                                                <input type="radio" name="cancellation_reason" id="cancellation_reason_267" value="Won't order again for other reasons" required="required" class="commentable checkbox__input reasonBox hasChild">
                                                                <label for="cancellation_reason_267" class="checkbox__label">Other reasons</label>
                                                                  <div class="mr-top-10 commentable_field textboxChild" style="display: none">
                                                                    <label class="commentable_label" for="cancellation_reason_comment">Please explain</label>
                                                                    <textarea name="cancellation_reason_comment" id="cancellation_reason_comment_1" class="form-control required " required="required" rows="2" maxlength="200" disabled=""></textarea>
                                                                  </div>
                                                              </div>
                                                              <b class="sub-question">It's my first order, I have not yet tried Saxum Durum Ready…</b>
                                                              <div class="">
                                                                <input type="radio" name="cancellation_reason" id="cancellation_reason_366" value="Has not yet tried product" required="required" class="non_commentable checkbox__input reasonBox">
                                                                <label for="cancellation_reason_366" class="checkbox__label">I would like to see if Saxum Durum Ready works for me before I continue with my subscription</label>
                                                              </div>
                                                        </div>
                                                    </div>

                                                    <div class="modal-footer">
                                                      <button type="submit" class="btn btn-primary" data-disable-with="Sending..." id="submitReview">Submit</button>
                                                    </div>
                                        </form>
                                                <div class="form-actions">
                                                    <p class="hint text--small">Have any questions? Call us <span><a class="link text--bold" href="tel:+8555819620">(855) 581-9620</a></span></p>
                                                </div>

                                                </div>


                                              </div>
                                            </div>
                                          </div>
                              </div>
                              <div class="member-information__content tab4 uniqueTabClass" style="display:none">
                                 <div class="member-information__top order-history-tab">
                                    <div class="member-information__left">
                                       <div class="member-information__left-header">
                                          <h2 class="title-1 uppercase text--bold">
                                             Order History
                                          </h2>
                                          <p>
                                             Click on order number for more information
                                          </p>
                                       </div>
                                       <div class="table-container">
                                          <table class="table border-lightgray">
                                             <thead class="member-information__table-header">
                                                <tr>
                                                   <th>Date</th>
                                                   <th>Product</th>
                                                   <th><span class="translation_missing" title="translation missing: en.spree.history_tab.order">Order</span></th>
                                                   <th>Tracking</th>
                                                   <th>Status</th>
                                                   <th>Total</th>
                                                </tr>
                                             </thead>
                                             <tbody class="containerorder">
                                                
                                             </tbody>
                                          </table>
                                       </div>
                                    </div>
                                    <div class="member-information__right">
                                       <h2 class="title-1 uppercase text--bold">
                                          Recent Receipt
                                       </h2>
                                       <p class="member-information__process-date body text--bold">
                                          Date Processed: <span class="lastOrderDate">04/07/2022</span><br>
                                       </p>
                                       <div class="member-information__invoice-history">
                                        <div id="appendLastOrderDetails">

                                        </div>

                                          <div class="member-information__invoice-total body text--bold">
                                             <p class="body alt text--bold">
                                                Order Total:
                                             </p>
                                             <p class="body alt text--bold lastOrderTotal">
                                                $0.00
                                             </p>
                                          </div>
                                       </div>
                                       <a href="javascript:void(0)" class="viewInvoice" id="lastOrderId" data-orderid = "">
                                          <div class="icon-with-text">
                                             <div class="icon">
                                                <img class="eye" src="images/eye.svg" alt="view">
                                             </div>
                                             <span>View Detailed Receipt</span>
                                          </div>
                                       </a>
                                    </div>
                                 </div>
                              </div>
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

      <div id="snackbar" style="font-size : 12px;"><span class="innerIcon"></span> <span class="innerText">Show Snackbar</span></div>

      <!-- popup -->
      <!-- The Modal -->
         <div id="myModal" class="modal_n">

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
                    <input type="text"  id="lastNameValue" />
                  </label>
                  <label>
                    DOB
                    <input type="date" id="dobvalue" min="1930-05-11" />
                  </label>
                  </div>
                  <div class="field-row">
                  <label>
                      Upload Image or Document
                      <input type="file" id="fileUploader" accept=".jpg,.jpeg,.png,.pdf" />
                  </label>
                </div>
             <div class="su_btn">
                  <input type="button" value="Update" id="updateUserName" />
            </div>
           </div>

         </div>
      <!-- ends -->


      <div id="myModal2" class="modal_n">

           <!-- Modal content -->
           <div class="modal-content_n">
             <span class="close_n close_n2">&times;</span>
                <div class="field-row">
                 <label>
                   Shipping Address
                   <textarea name="shippingAddress" id="shippingAddress" cols="30" rows="10" placeholder="Shipping Address"></textarea>
                 </label>
                </div>
             <div class="su_btn">
                  <input type="button" value="Update" id="updateUserAddress" />
            </div>
           </div>

         </div>


          <div id="myModal3" class="modal_n">

           <!-- Modal content -->
           <div class="modal-content_n">
             <span class="close_n">&times;</span>
                <div class="field-row">
                 <label>
                   Credit Card Number
                   <input type="text" id="ccnum" name="ccnum" placeholder="XXXX-XXXX-XXXX-XXXX" maxlength="19" minlength="19" />
                 </label>
                 <label>
                  Month and Year
                  <input type="month"  id="CCMonthYear" style="padding: 15px 20px !important;border:1px solid #000;background-color:#fff!important;" value="" />
                  <input type="hidden"  id="paySourceId" name="paySourceId" value="" />
                </label>
                </div>
             <div class="su_btn">
                  <input type="button" value="Update" id="updateCC" />
            </div>
           </div>
         </div>
      <!-- ends -->


      <!-- Change Password Modal -->
       <div id="changePasswordModal" class="modal_n">

           <!-- Modal content -->
           <div class="modal-content_n">
             <span class="close_n">&times;</span>
                <div class="field-row">
                 <label>
                   Old Password
                   <input type="password" name="oldPassword" id = "oldPassword" placeholder="Old Password" autocomplete="false" />
                 </label>
                 <label>
                  New Password
                  <input type="password" name="newPassword" id = "newPassword" placeholder="New Password" />
                </label>
                <label>
                  Confirm Password
                  <input type="password" name="newPassword" id = "confirmPassword" placeholder="Confirm Password" />
                </label>
                </div>
             <div class="su_btn">
                  <input type="button" value="Update Password" id="updatePassword" />
            </div>
           </div>
         </div>

      <!-- The Modal -->
      <div id="orderModal" class="modal_n">
           <!-- Modal content -->
           <div class="modal-content_n">
             <!--<span class="close_n">&times;</span>-->
                <div class="field-row">
                  <div style="width : 50% ; float: left">
                     <label>
                       Order Id  : <span id="orderPlaceholder"></span>
                     </label>
                  </div>
                  <div style="width : 50% ; float: right;text-align: right">
                     <label>
                       Order Date  : <span id="orderDatePlaceholder"></span>
                     </label>
                  </div>
                </div>
                <hr>
                <div style="clear: both"></div>
                <h2><center>Customer Details</center></h2>
                <div class="field-row">
                  <div style="width : 50% ; float: left">
                     <label>
                       Customer Name  : <span id="customerNamePlaceholder"></span>
                     </label>
                  </div>
                  <div style="width : 50% ; float: right;text-align: right">
                     <label>
                       Phone Number  : <span id="phoneNumberPlaceholder"></span>
                     </label>
                  </div>
                </div>
                <div class="field-row">
                  <div style="width : 100% ; float: left">
                     <label>
                       Address  : <span id="addressPlaceholder"></span>
                     </label>
                  </div>
                </div>
                <div style="clear: both"></div><hr>
                <h2><center>Order Details</center></h2>
                <div class="field-row">
                  <div  style="width : 50% ; float: left" id="productNamePlaceholder">

                  </div>
                  <div style="width : 50% ; float: right;text-align: right" id="productPricePlaceholder">

                  </div>
                </div>
             <div class="su_btn">
                  <input type="button" value="Close" id="closeModal" />
            </div>
           </div>
         </div>

         <!-- Chat Modal Goes Here  -->
          <div class="modal-backdrop fade in chatModal"></div>
              <div
                class="modal fade in modal-form compose-message-modal chatModal"
                tabindex="-1"
                style="display: none;z-index: 99999999999999999999"
              >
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
                        aria-label="Close"
                      >
                        <span aria-hidden="true">×</span>
                      </button>
                      <h5 class="modal-title"><small></small></h5>
                    </div>
                    <div>
                      <div
                        style="position: relative; word-wrap: break-word"
                        class="modal-body"
                      >
                        <button
                          class="compose-message-modal__close x closeChat"
                          data-dismiss="modal"
                        >
                          ×
                        </button>

                        <div class="modal_logo text-center">
                           <img src="images/sine_up_logo_blk.png" alt="dark" style="display: block;margin:0 auto;margin-bottom:40px;" />
                        </div>

                        <h1 class="modal_head" style="padding: 10px 0px;">Compose Message</h1>
                        <form accept-charset="UTF-8" method="post">
                          <input name="utf8" type="hidden" value="✓" /><input
                            type="hidden"
                            name="authenticity_token"
                          />
                          <input
                            value="customerservice"
                            type="hidden"
                            name="comment[reason_key]"
                            id="comment_reason_key"
                          />

                          <div class="select__container margin" style="width: 100%">
                            <select
                              class="select__input"
                              name="comment[comment_type_id]"
                              id="comment_comment_type_id"
                            >
                              <!-- <option value="doctor" selected>Speak to the Doctor</option> -->
                              <option value="customer_service">Speak to Customer Service</option>
                              <?php foreach ($allDocs as $allDoc) { ?>
                                 <option value="doctor" id="<?php echo $allDoc['id'];?>" selected><?php echo $allDoc['name'];?></option>
                             <?php  }?>
                            </select>
                            <div class="select__icon" >
                              <img style="display:block!important;" src="images/chevron-down.png" alt="chevron-down" />
                            </div>
                          </div>
                          <br />
                          <textarea
                            rows="5"
                            class="compose-message-modal__textarea form-control required messageBox"
                            placeholder="Write your message here…"
                            name="comment[comment]"
                            id="comment_comment"
                          ></textarea>
                          <div class="form-buttons filter-actions actions mr-top-20">
                            <div class="compose-message-modal__footer">
                              <p class="hint">
                                Responses from your doctor will show up in your secure
                                member’s portal.
                              </p>
                              <button
                                type="submit"
                                id="submit_comment"
                                class="btn btn-success btn-lg sendMessage"
                                data-disable-with="Sending..."
                                name="submit"
                              >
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

              <!-- Prescription modal -->
              <div class="modal fade fullscreen in confirm-prescription-change-modal" tabindex="-1" style="display: none; padding-right: 17px;z-index:999999999999999" id="prescriptionModal">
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
                           <button type="button" class="x close closeModal" data-dismiss="modal" aria-label="Close">
                             <span aria-hidden="true">×</span>
                           </button>
                           <h5 class="modal-title">Prescription Change <small></small>
                           </h5>
                         </div>
                         <div>
                           <div style="position:relative;word-wrap:break-word;" class="modal-body">
                             <button class="x custom-close closeModal">
                               <span class="close-text">Cancel</span>
                               <span class="close-icon">
                                 X
                               </span>
                             </button>
                             <p class="text-center"> Prescription changes must be reviewed and approved by your Saxum Durum Doctor. Please message your doctor with the strength change or dosage amount you prefer. </p>
                             <a id="request-change" data-remote="true" href="/users/95959/tab?modal=true&amp;partial=spree%2Fusers%2Finbox_tab&amp;tab=inbox">
                               <button class="btn btn-strong-blue closeModal" data-dismiss="modal"> Ok </button>
                             </a>
                           </div>
                           <div class="modal-footer" id="eFooter"></div>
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

      <script type="text/javascript">
         $(".loaderContainer").show();
         var ignoreProducts = ['3213','3214'];

         function fetchLastOrderIdDetails(id){
            $.ajax({
              url : "ajax.php",
              method : "POST",
              data : {
                action : 8,
                orderId : id
              },
              success : function(res){

                res = JSON.parse(res);


                 let html = ``;
                 let total = 0.00;
                 html += ``;

                 let orderDate = res.message.data[0].dateCreated.split(" ");
                 orderDate     = orderDate[0];
                 $(".lastOrderDate").text(orderDate.replace(/-/g, "/"));
                 for(var x in res.message.data[0].items){
                  html += `
                    <span class="member-information__invoice-item body text--bold">
                                             <p class="member-information__invoice-description">
                                                ${res.message.data[0].items[x].name}
                                             </p>
                                             <p class="member-information__invoice-price lastOrderTotal subTotalPrice" >
                                                $${res.message.data[0].items[x].price}
                                             </p>
                                          </span>
                  `;

                  total += parseInt(res.message.data[0].items[x].price);
                 }

                 $(".lastOrderTotal").html("$"+total.toFixed(2));
                 $("#appendLastOrderDetails").html(html);
              }
            })
        }
        $(document).ready(function(){

              $("#dobvalue").change(function(){
                if(moment().diff(moment($(this).val()),'years') < 18)
                {
                  $(this).val('');
                  myFunction("Must be atleast 18 years old");
                }
              })

              // let max_date = moment().subtract(18, 'years');
              // $("#dobvalue").attr("max",(max_date.format('YYYY-MM-DD')));

             // For setting up the user id
             $.ajax({
                     url : "ajax.php",
                     method : "POST",
                     data : {
                        action : 3,
                        requestFor : 'profile'
                     },
                     success : function(res){
                        console.log("profile responce");
                        console.log(res);
                        res = JSON.parse(res);
                        if(res.message === "No customers matching those parameters could be found"){
                          $(".lastOrderProductName").text("Order is not placed yet.");
                          $(".lastOrderDate").text("Order is not placed yet.");
                          setTimeout(function(){
                            myFunction("You haven't made any order yet");
                          },1800);
                          // setTimeout(function(){
                          //   window.location.href = "https://saxumdurum.com/logout.php";
                          // },8500);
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

                          let apipassword = 'CRMPass';
                          let apiuser = 'CRMAPIUsername';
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

                          let apipassword = 'CRMAPIPass';
                          let apiuser = 'CRMAPIUSername';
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
            console.log(res);
            console.log(res.status_code);
            res.object.shippingDetails = (JSON.parse(res.object.shippingDetails));
            if(res.status_code == 'tkn_exp'){
                          snackbarIcon.html(error);
                          snackbarText.text(res.message);
                          myFunction(res.message);
                          setTimeout(function(){

                              window.location.href="/logout.php";
                          },2000)
                        }
                        else {
                           //console.log("")

                          $(".loader").fadeOut();

                            let address = `${res.object.shippingDetails.shippingAddress1}  , ${res.object.shippingDetails.shippingCity} , ${res.object.shippingDetails.shippingState} , ${res.object.shippingDetails.shippingZip} ,  ${res.object.shippingDetails.shippingCountry} `;
                            let tempAddress = address.trim();
                            tempAddress = tempAddress.replace("null ,", '');
                            tempAddress = tempAddress.replace(" ","");
                          $("#shipAddress").html(`${tempAddress.length == 0 ? 'N/A' : tempAddress}`);
                          let fullName = null, companyName = null;
                          // res.message.data.forEach(function(item){
                          //     if(item.firstName != "" &&  isNaN(item.firstName) == true){
                          //       fullName = item.firstName + " "+item.lastName;
                          //     }
                          // });




                          // $("#profName").html(fullName == null ? 'N/A' : fullName);
                          $("#profName").html(res.object.firstName + " "+res.object.lastName);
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

      $(".sendMessage").click(function(e){
          e.preventDefault();
          let messageType = $('#comment_comment_type_id option:selected').val();
          let docId = $('#comment_comment_type_id option:selected').attr('id');
          if($(".messageBox").val() == ""){
            $(".alertBox").text("Please type something to send.");
            $(".alertBox").fadeIn();
            setTimeout(function(){
              $(".alertBox").fadeOut();
            })
          }
          else if(messageType === "doctor"){
            console.log("Sending message to doctor");
            $.ajax({
              url : "ajax.php",
              method : "POST",
              data : {
                text : $("#comment_comment").val(),
                action : 9,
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
                action : 18
              },
              success : function(res){
                if(res.search('success')){
                  $("#comment_comment").val('')
                  $(".alertBox").text("Mail has been sent.");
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
          var mS = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'June', 'July', 'Aug', 'Sept', 'Oct', 'Nov', 'Dec'];
          $.ajax({
            url : 'ajax.php',
            method : "POST",
            data   : {
              action : 10
            },
            success : function(res){
              let chat = ``;
              res = JSON.parse(res);
              if(res.length == 0){
                chat += `<tr class="chatRow">
                         <td>
                            Chat is empty.
                         </td>
                      </tr>`;

              }


              res.forEach(function(item){
                let chatDate = item.date.split(' ');
                let month    = parseInt(chatDate[0].split('-')[1]);
                month        = mS[month-1];
                let year     = chatDate[0].split('-')[0];
                if(item.textedBy != 'Doctor'){
                    chat += `
                      <tr class="chatRow">
                         <td>
                            <div class="pl-5">
                               ${item.textedBy}
                            </div>
                         </td>
                         <td>${item.message}</td>
                         <td class="text-right" style="min-width: 80px;">${month} , ${year}</td>
                         <td><i class="fa fa-trash deleteChat" style="font-size:21px;color:tomato;cursor:pointer" data-id="${item.id}"></i></td>
                      </tr>
                    `;
                }
                else {
                    chat += `
                      <tr style="background-color:lightgray" class="chatRow">
                         <td>
                            <div class="pl-5">
                               ${item.textedBy}
                            </div>
                         </td>
                         <td>${item.message}</td>
                         <td class="text-right" style="min-width: 80px;">${month} , ${year}</td>
                         <td></td>
                      </tr>
                    `;
                }
              });
              $("#chatResponse").html(chat);
            }
          })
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
      </script>
   </body>
</html>