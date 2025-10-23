<?php session_start();?>
<!DOCTYPE html>
               <head data-hook="inside_head">
                  
                  <meta charset="utf-8">
                  <title>RX Health</title>
                  <link rel="icon" type="image/png" href="images/favicon.png?v=2.43" />
                  <meta content="width=device-width, initial-scale=1.0, maximum-scale=1" name="viewport">
                  <link rel="stylesheet" type="text/css" href="css/all-763e2950b6538ba8e9ddd08c5b39517461914946967901c80b78ed18b1771f33.css">
                  <link rel="stylesheet" media="screen" href="css/default.manifest-da80439264e6caad7bd5b45e19e8562a183832cacaded6d15f0052163ce56157.css?v=2.23" />
                  <link rel="stylesheet" href="css/universal.css?9989">

                  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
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
                        .panel.panel-default{
                           padding: 10px;
                               background: #F9F7ED;
                           }
                           .form-control{
                            border-radius: 10px!important;
                           }
                           
                  </style>
               </head>
               <body class='one-col  user_passwords new spree_user_passwords   pace-done' id="default" data-hook="body">
                  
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
                           <div class="global-header">
                              <div class="row">
                                 <div class="col-md-12">
                                    <div class="text-center h1">
                                        <img src="images/logo2.png" style="max-width: 150px;">
                                    </div>
                                </div>
                              </div>
                           </div>
                        </header>
                        
                        <div class="container">
   <div class="row row-sm-no-padding" data-hook="">
      <div id="content" class="col-sm-12 " data-hook="">
         <div class="col-md-6 col-md-offset-3" id="forgot-password">
            <div class="panel panel-default">
               <div class="panel-heading">
                  <h3 class="panel-title">Forgot Password?</h3>
               </div>
               <div class="panel-body">
                  <p>Enter your email and we’ll help you reset your password.</p>
                  <form class="new_spree_user" id="new_spree_user" action="/password/recover" accept-charset="UTF-8" method="post">
                     <input name="utf8" type="hidden" value="✓"><input type="hidden" name="authenticity_token" value="0YgCggV5FB7ijyMpMoNlaGwhLIpOhGdsTI9DordnvkATY0WmCDdvx7jfe3QI8cNQVeQVozbvS/PTrXh4/I7ouw==">
                     <input value="1" type="hidden" name="spree_user[store_id]" id="spree_user_store_id">
                     <p>
                        <label for="spree_user_email">Email</label>
                        <input class="form-control" type="email" name="spree_user[email]" id="spree_user_email">
                     </p>
                     <p>
                        <input type="submit" name="commit" value="Reset my password" class="btn btn-block btn-site-blue" data-disable-with="Reset my password" id="resetBtn">
                     </p>
                  </form>
               </div>
            </div>
         </div>
      </div>
   </div>
</div>
                     </div>
                     <div>
                     </div>
                   
                         <div style="margin-top: 40px;"></div> <!-- Adds vertical space -->
                           <?php
                  include('footer.php');
                  ?>
                  </div>
                  </div>
                  <div id="snackbar"><span class="innerIcon"></span> <span class="innerText">Show Snackbar</span></div>

                  
                  <script type="text/javascript">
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

                     $("#resetBtn").click(function(e){
                        e.preventDefault();
                        let errorCount = 0;
                        let email = $("#spree_user_email");
                        const re =
  /^(([^<>()[\]\.,;:\s@\"]+(\.[^<>()[\]\.,;:\s@\"]+)*)|(\".+\"))@(([^<>()[\]\.,;:\s@\"]+\.)+[^<>()[\]\.,;:\s@\"]{2,})$/i;
                        if(email.val() == '' || re.test(email.val()) == false){
                           snackbarText.text("Please fill out a valid email address");
                           snackbarIcon.html(error);
                           errorCount += 1;
                        }

                        if(errorCount > 0){
                           myFunction();
                        }
                        else {
                              let btn = $(this);
                              btn.attr("disabled","disabled");
                              $.ajax({
                                 url : "ajax.php",
                                 method : "POST",
                                 data : {
                                    email : email.val(),
                                    action : 2
                                 },
                               success: function(res) {
                              try {
                                 const json = JSON.parse(res);
                                 if (json.status === "success") {
                                       snackbarText.text("A mail has been sent for password reset");
                                       snackbarIcon.html(success); // Make sure `success` is an icon/string
                                 } else {
                                       snackbarText.text(json.message || "Failed to send reset mail");
                                       snackbarIcon.html(error); // use your error icon
                                 }
                              } catch (e) {
                                 snackbarText.text("Unexpected server response");
                                 snackbarIcon.html(error);
                              }

                              myFunction();
                              btn.removeAttr('disabled');
                              email.val('');
                           }

                              })
                        }
                     });          
                  </script> 
                  <?php include("sessionFlash.php");?>     
               </body>
            </html>
           